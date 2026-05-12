<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;

class IncidentController extends Controller
{
    public function create()
    {
        return view('incident.report'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'description' => 'required|string',
            'location' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        Incident::create([
            'user_id' => auth()->id(), 
            'type' => $request->type,
            'description' => $request->description,
            'location' => $request->location, 
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => 'Pending', 
        ]);

        return redirect()->route('dashboard')->with('success', 'Incident reported successfully! The Barangay has been notified.');
    }
}