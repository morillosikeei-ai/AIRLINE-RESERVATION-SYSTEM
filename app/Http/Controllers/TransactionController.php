<?php
// ── app/Http/Controllers/TransactionController.php ──────────

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Booking;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // GET /api/transactions — admin/staff
    public function index()
    {
        return response()->json(
            Transaction::with('booking')->latest()->get()
        );
    }

    // GET /api/reports/summary — admin
    public function summary()
    {
        $confirmed = Booking::where('status', 'Confirmed')->get();
        $total     = $confirmed->sum('amount');

        return response()->json([
            'total_sales'    => $total,
            'total_bookings' => Booking::count(),
            'pending'        => Booking::where('status', 'like', 'Pending%')->count(),
            'confirmed'      => $confirmed->count(),
            'cancelled'      => Booking::where('status', 'Cancelled')->count(),
        ]);
    }
}