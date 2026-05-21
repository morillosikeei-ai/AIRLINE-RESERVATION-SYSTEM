<?php
namespace App\Http\Controllers;

use App\Models\Aircraft;
use Illuminate\Http\Request;

class AircraftController extends Controller
{
    public function index()
    {
        return response()->json(Aircraft::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'model'    => 'required|string',
            'capacity' => 'required|integer|min:1',
        ]);
        return response()->json(Aircraft::create($data), 201);
    }

    public function show(Aircraft $aircraft)
    {
        return response()->json($aircraft);
    }

    public function update(Request $request, Aircraft $aircraft)
    {
        $aircraft->update($request->validate([
            'model'    => 'sometimes|string',
            'capacity' => 'sometimes|integer|min:1',
        ]));
        return response()->json($aircraft);
    }

    public function destroy(Aircraft $aircraft)
    {
        $aircraft->delete();
        return response()->json(['message' => 'Aircraft deleted']);
    }

    // POST /api/aircraft/{id}/maintenance/start
    public function startMaintenance(Request $request, Aircraft $aircraft)
    {
        $data = $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        $aircraft->update([
            'is_under_maintenance' => true,
            'maintenance_reason' => $data['reason'],
            'maintenance_start' => now(),
        ]);

        return response()->json([
            'message' => 'Maintenance started',
            'aircraft' => $aircraft
        ]);
    }

    // POST /api/aircraft/{id}/maintenance/end
    public function endMaintenance(Aircraft $aircraft)
    {
        $aircraft->update([
            'is_under_maintenance' => false,
            'maintenance_end' => now(),
        ]);

        return response()->json([
            'message' => 'Maintenance completed',
            'aircraft' => $aircraft
        ]);
    }
}
