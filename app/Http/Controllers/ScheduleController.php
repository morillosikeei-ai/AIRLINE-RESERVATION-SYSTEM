<?php
namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        return response()->json(Schedule::with('flight')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'flight_id'      => 'required|exists:flights,id',
            'schedule_date'  => 'required|date',
            'departure_time' => 'required|string',
            'aircraft_model' => 'nullable|string',
        ]);
        return response()->json(Schedule::create($data), 201);
    }
}




