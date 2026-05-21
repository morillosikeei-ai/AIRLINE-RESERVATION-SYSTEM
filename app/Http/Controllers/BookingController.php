<?php
// app/Http/Controllers/BookingController.php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // GET /api/bookings  — admin/staff: all bookings
    public function index()
    {
        return response()->json(
            Booking::with(['flight','user'])->latest()->get()
        );
    }

    // GET /api/bookings/my  — customer: own bookings
    public function myBookings(Request $request)
    {
        return response()->json(
            Booking::with('flight')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }

    // GET /api/my-transactions  — customer: own transaction history
    public function myTransactions(Request $request)
    {
        return response()->json(
            Transaction::whereIn('booking_id', 
                Booking::where('user_id', $request->user()->id)->pluck('id')
            )->with('booking')->latest()->get()
        );
    }

    // POST /api/bookings  — customer/staff/guest: create booking
    public function store(Request $request)
    {
        $data = $request->validate([
            'flight_id'       => 'required|exists:flights,id',
            'passenger_name'  => 'required|string',
            'num_passengers'  => 'required|integer|min:1',
            'seat_preference' => 'nullable|string',
            'payment_method'  => 'required|string',
            'trip_type'       => 'nullable|in:one-way,round-trip',
            'departure_date'  => 'nullable|date',
            'return_date'     => 'nullable|date',
            'guest_email'     => 'nullable|email',
            'guest_phone'     => 'nullable|string',
        ]);

        $flight = Flight::findOrFail($data['flight_id']);

        if ($flight->available_seats < $data['num_passengers']) {
            return response()->json(['message' => 'Not enough seats available'], 422);
        }

        $amount = $flight->price * $data['num_passengers'];

        // For round-trip, double the amount
        if ($data['trip_type'] === 'round-trip') {
            $amount = $amount * 2;
        }

        $booking = Booking::create([
            'booking_code'    => 'BK' . strtoupper(Str::random(5)),
            'user_id'         => $request->user()?->id ?? null, // nullable for guests
            'flight_id'       => $flight->id,
            'passenger_name'  => $data['passenger_name'],
            'num_passengers'  => $data['num_passengers'],
            'amount'          => $amount,
            'seat_preference' => $data['seat_preference'] ?? 'Any',
            'payment_method'  => $data['payment_method'],
            'status'          => 'Pending Payment',
            'trip_type'       => $data['trip_type'] ?? 'one-way',
            'departure_date'  => $data['departure_date'] ?? null,
            'return_date'     => $data['return_date'] ?? null,
            'guest_email'     => $data['guest_email'] ?? null,
            'guest_phone'     => $data['guest_phone'] ?? null,
        ]);

        // Auto-confirm Pay on Arrival: assign seats immediately
        if ($data['payment_method'] === 'Pay on Arrival') {
            $this->doAssignSeats($booking, $flight);
            $booking->status = 'Confirmed (Pay on Arrival)';
            $booking->save();
        }

        return response()->json($booking->load('flight'), 201);
    }

    // POST /api/bookings/{id}/pay  — process payment
    public function pay(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking); // policy: own booking or staff/admin

        $data = $request->validate([
            'payment_method' => 'required|string',
            'reference'      => 'nullable|string',
        ]);

        // For wallet payments require a reference code
        if (in_array($data['payment_method'], ['GCash', 'PayMaya']) && empty($data['reference'])) {
            return response()->json(['message' => 'Reference is required for GCash/PayMaya payments'], 422);
        }

        $booking = Booking::with('flight')->findOrFail($booking->id);
        $booking->payment_method = $data['payment_method'];
        $flight = $booking->flight;

        if (! $flight) {
            return response()->json(['message' => 'Flight not found for this booking'], 422);
        }

        // Assign seats
        $seats = $this->doAssignSeats($booking, $flight);
        if (!$seats) {
            return response()->json(['message' => 'No seats available'], 422);
        }

        $booking->status  = 'Confirmed';
        $booking->e_ticket = base64_encode($this->generateETicketContent($booking));
        $booking->save();

        // Record transaction
        Transaction::create([
            'transaction_code' => 'TX' . strtoupper(Str::random(5)),
            'booking_id'       => $booking->id,
            'payment_method'   => $data['payment_method'],
            'amount'           => $booking->amount,
            'status'           => 'Success',
            'reference'        => $data['reference'] ?? null,
        ]);

        return response()->json($booking->load('flight'));
    }

    public function assignSeats(Request $request, Booking $booking)
    {
        // Fetch fresh from DB with relationships
        $booking = Booking::with('flight')->findOrFail($booking->id);
        $flight = $booking->flight;

        // Debug: Check if flight_id exists
        if (! $booking->flight_id) {
            return response()->json(['message' => 'Booking has no flight assigned'], 422);
        }

        if (! $flight) {
            \Log::error('Flight not found for booking', [
                'booking_id' => $booking->id,
                'flight_id' => $booking->flight_id,
            ]);
            return response()->json(['message' => 'Flight not found for this booking'], 422);
        }

        // Check if custom seats are provided
        $customSeats = $request->input('seats', null);

        if ($customSeats) {
            // Manual seat assignment
            $seats = $this->doManualSeatAssignment($booking, $flight, $customSeats);
        } else {
            // Automatic seat assignment
            $seats = $this->doAssignSeats($booking, $flight);
        }

        if (!$seats) {
            return response()->json(['message' => 'Seats not available'], 422);
        }

        $booking->status   = 'Confirmed';
        $booking->e_ticket = base64_encode($this->generateETicketContent($booking));
        $booking->save();

        return response()->json($booking);
    }

    // POST /api/bookings/{id}/mark-paid  — staff
    public function markPaid(Booking $booking)
    {
        // Fetch fresh from DB with relationships
        $booking = Booking::with('flight')->findOrFail($booking->id);
        $flight = $booking->flight;

        if (! $flight) {
            return response()->json(['message' => 'Flight not found for this booking'], 422);
        }

        $seats  = $this->doAssignSeats($booking, $flight);

        if (!$seats) {
            return response()->json(['message' => 'No seats available'], 422);
        }

        $booking->status   = 'Confirmed';
        $booking->e_ticket = base64_encode($this->generateETicketContent($booking));
        $booking->save();

        Transaction::create([
            'transaction_code' => 'TX' . strtoupper(Str::random(5)),
            'booking_id'       => $booking->id,
            'payment_method'   => $booking->payment_method,
            'amount'           => $booking->amount,
            'status'           => 'Recorded',
        ]);

        return response()->json($booking);
    }

    // POST /api/bookings/{id}/checkin  — staff
    public function checkIn(Booking $booking)
    {
        if (!$booking->assigned_seats) {
            return response()->json(['message' => 'Assign seats before check-in'], 422);
        }

        $booking->status        = 'Checked-in';
        $booking->checked_in_at = now();
        $booking->save();

        return response()->json($booking);
    }

    // POST /api/bookings/{id}/confirm  — admin
    public function confirm(Booking $booking)
    {
        // Fetch fresh from DB with relationships
        $booking = Booking::with('flight')->findOrFail($booking->id);
        $flight = $booking->flight;

        if (! $flight) {
            return response()->json(['message' => 'Flight not found for this booking'], 422);
        }

        $seats  = $this->doAssignSeats($booking, $flight);

        if (!$seats) {
            return response()->json(['message' => 'No seats available'], 422);
        }

        $booking->status   = 'Confirmed';
        $booking->e_ticket = base64_encode($this->generateETicketContent($booking));
        $booking->save();

        return response()->json($booking);
    }

    // POST /api/bookings/{id}/refund  — admin
    public function refund(Booking $booking)
    {
        $this->restoreSeats($booking);
        $booking->status = 'Refunded';
        $booking->save();

        return response()->json($booking);
    }

    // POST /api/bookings/{id}/cancel  — customer own / staff / admin
    public function cancel(Booking $booking)
    {
        $this->restoreSeats($booking);
        $booking->status = 'Cancelled';
        $booking->save();

        return response()->json($booking);
    }

    // DELETE /api/bookings/{id}  — admin hard delete
    public function destroy(Booking $booking)
    {
        $this->restoreSeats($booking);
        $booking->delete();
        return response()->json(['message' => 'Booking deleted']);
    }

    // GET /api/bookings/{id}/eticket
    public function eTicket(Request $request, Booking $booking)
    {
        if (!$booking->e_ticket) {
            return response()->json(['message' => 'E-ticket not available'], 404);
        }

        $content = base64_decode($booking->e_ticket);

        return response($content, 200, [
            'Content-Type'        => 'text/plain',
            'Content-Disposition' => 'attachment; filename="' . $booking->booking_code . '-eticket.txt"',
        ]);
    }

    // ─── Private helpers ──────────────────────────────────────────────

    private function doAssignSeats(Booking $booking, Flight $flight): ?array
    {
        if ($flight->available_seats < $booking->num_passengers) {
            return null;
        }

        $seats = [];
        for ($i = 1; $i <= $booking->num_passengers; $i++) {
            $seats[] = 'S' . ($flight->assigned_seats + $i);
        }

        $flight->assigned_seats  += $booking->num_passengers;
        $flight->available_seats -= $booking->num_passengers;
        $flight->save();

        $booking->assigned_seats = $seats;
        $booking->save();

        return $seats;
    }

    private function doManualSeatAssignment(Booking $booking, Flight $flight, array $requestedSeats): ?array
    {
        // Check if all requested seats are available
        $allBookings = Booking::where('flight_id', $flight->id)
            ->where('status', '!=', 'Cancelled')
            ->whereNotNull('assigned_seats')
            ->get();

        $takenSeats = [];
        foreach ($allBookings as $b) {
            if ($b->id !== $booking->id) { // Don't count current booking's seats
                $takenSeats = array_merge($takenSeats, $b->assigned_seats ?? []);
            }
        }

        // Check if any requested seats are already taken
        foreach ($requestedSeats as $seat) {
            if (in_array($seat, $takenSeats)) {
                return null; // Seat already taken
            }
        }

        // Check if we have enough seats requested for the passengers
        if (count($requestedSeats) !== $booking->num_passengers) {
            return null; // Wrong number of seats
        }

        // Assign the seats
        $booking->assigned_seats = $requestedSeats;
        $booking->save();

        // Update flight counters
        $flight->assigned_seats += count($requestedSeats);
        $flight->available_seats = max(0, $flight->available_seats - count($requestedSeats));
        $flight->save();

        return $requestedSeats;
    }

    private function restoreSeats(Booking $booking): void
    {
        if ($booking->assigned_seats && count($booking->assigned_seats)) {
            $flight = $booking->flight;
            if ($flight) {
                $flight->available_seats += $booking->num_passengers;
                $flight->assigned_seats  = max(0, $flight->assigned_seats - $booking->num_passengers);
                $flight->save();
            }
        }
    }

    private function generateETicketContent(Booking $booking): string
    {
        $seats = $booking->assigned_seats ? implode(', ', $booking->assigned_seats) : 'TBD';

        return "E-Ticket\n" .
               "Booking: {$booking->booking_code}\n" .
               "Passenger: {$booking->passenger_name}\n" .
               "Route: {$booking->flight->from_city} -> {$booking->flight->to_city}\n" .
               "Departure: {$booking->flight->departure_time}\n" .
               "Passengers: {$booking->num_passengers}\n" .
               "Seats: {$seats}\n" .
               "Amount: PHP {$booking->amount}\n" .
               "Payment: {$booking->payment_method}\n" .
               "Status: {$booking->status}";
    }
}