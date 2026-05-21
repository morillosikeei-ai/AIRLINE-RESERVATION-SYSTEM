<?php
// app/Http/Controllers/FlightController.php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    // GET /api/flights  — used by landing page to show all flights
    public function index()
    {
        return response()->json(
            Flight::with('aircraft')->get()
        );
    }

    // GET /api/flights/{id}
    public function show(Flight $flight)
    {
        return response()->json($flight->load('aircraft'));
    }

    // POST /api/flights/search  — customer search with date and trip type
    public function search(Request $request)
    {
        $query = Flight::with(['aircraft', 'schedules']);

        if ($request->filled('from')) {
            $query->where('from_city', 'like', '%' . $request->from . '%');
        }
        if ($request->filled('to')) {
            $query->where('to_city', 'like', '%' . $request->to . '%');
        }
        if ($request->filled('passengers')) {
            $query->where('available_seats', '>=', (int)$request->passengers);
        }

        $flights = $query->get();

        // Filter out flights with aircraft under maintenance
        $flights = $flights->filter(function ($flight) {
            // If no aircraft assigned, show the flight
            if (!$flight->aircraft) return true;
            // Hide flights where aircraft is under maintenance
            return !$flight->aircraft->is_under_maintenance;
        })->values();

        // If departure date is provided, filter schedules by that date
        if ($request->filled('departure_date')) {
            $departureDate = $request->departure_date;
            $flights = $flights->map(function ($flight) use ($departureDate) {
                // Filter schedules to only those matching the departure date
                $flight->schedules = $flight->schedules->filter(function ($schedule) use ($departureDate) {
                    return $schedule->schedule_date->format('Y-m-d') === $departureDate;
                })->values();
                return $flight;
            })->filter(function ($flight) {
                // Keep only flights that have matching schedules
                return $flight->schedules->count() > 0;
            })->values();
        }

        // Return flights with their schedules
        return response()->json($flights);
    }

    // POST /api/flights  — admin add
    public function store(Request $request)
    {
        $data = $request->validate([
            'flight_number'  => 'required|string|unique:flights',
            'aircraft_id'    => 'nullable|exists:aircraft,id',
            'from_city'      => 'required|string',
            'to_city'        => 'required|string',
            'departure_time' => 'required|string',
            'arrival_time'   => 'required|string',
            'duration'       => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'available_seats'=> 'required|integer|min:0',
        ]);

        $flight = Flight::create($data);
        return response()->json($flight, 201);
    }

    // PUT /api/flights/{id}  — admin edit
    public function update(Request $request, Flight $flight)
    {
        $data = $request->validate([
            'flight_number'  => 'sometimes|string|unique:flights,flight_number,' . $flight->id,
            'aircraft_id'    => 'nullable|exists:aircraft,id',
            'from_city'      => 'sometimes|string',
            'to_city'        => 'sometimes|string',
            'departure_time' => 'sometimes|string',
            'arrival_time'   => 'sometimes|string',
            'duration'       => 'nullable|string',
            'price'          => 'sometimes|numeric|min:0',
            'available_seats'=> 'sometimes|integer|min:0',
        ]);

        $flight->update($data);
        return response()->json($flight);
    }

    // DELETE /api/flights/{id}  — admin delete
    public function destroy(Flight $flight)
    {
        $flight->delete();
        return response()->json(['message' => 'Flight deleted']);
    }

    // POST /api/flights/bulk-price  — admin 10% increase
    public function bulkPriceIncrease()
    {
        Flight::query()->update(['price' => \DB::raw('price * 1.10')]);
        return response()->json(['message' => '10% price increase applied']);
    }
}