<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Patient;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('patient')
            ->latest()
            ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('appointments.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'reason' => 'nullable|string',
        ]);

        $data['status'] = 'scheduled';

        Appointment::create($data);

        return redirect()->route('appointments.index')
            ->with('success', 'تم إضافة الموعد');
    }

    public function show($id)
    {
        $appointment = Appointment::with('patient')->findOrFail($id);
        return view('appointments.show', compact('appointment'));
    }

    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);
        $patients = Patient::all();

        return view('appointments.edit', compact('appointment', 'patients'));
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'reason' => 'nullable|string',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);

        $appointment->update($data);

        return redirect()->route('appointments.index')
            ->with('success', 'تم تحديث الموعد');
    }

    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'تم حذف الموعد');
    }
}