<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{

    public function index()
{
    $appointments = \App\Models\Appointment::latest()->get();
    return view('admin.appointments', compact('appointments'));
}

public function destroy($id)
{
    $appointment = \App\Models\Appointment::findOrFail($id);
    $appointment->delete();

    return redirect()->route('admin.appointments')->with('success', 'Appointment Deleted Successfully!');
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'service' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|string',
        ]);

        Appointment::create($request->all());

        return redirect()->back()->with('success', 'Appointment Booked Successfully!');
    }
}
