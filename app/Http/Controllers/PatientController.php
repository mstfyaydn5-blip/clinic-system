<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
{
    $query = Patient::query();

    if ($request->search) {
        $query->where('full_name', 'like', '%' . $request->search . '%')
              ->orWhere('phone', 'like', '%' . $request->search . '%')
              ->orWhere('file_number', 'like', '%' . $request->search . '%');
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    if ($request->blood_group) {
        $query->where('blood_group', $request->blood_group);
    }

    $patients = $query->latest()->paginate(10);

    return view('patients.index', compact('patients'));
}

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'file_number' => 'required|unique:patients',

            'full_name' => 'required|max:255',

            'gender' => 'required|in:Male,Female',

            'date_of_birth' => 'required|date',

            'phone' => 'nullable|max:20',

            'address' => 'nullable',

            'blood_group' => 'nullable',

            'status' => 'required',

            'notes' => 'nullable',

        ]);

        Patient::create($data);

        return redirect()
            ->route('patients.index')
            ->with('success', 'تمت إضافة المريض بنجاح');
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([

            'file_number' => 'required|unique:patients,file_number,' . $patient->id,

            'full_name' => 'required|max:255',

            'gender' => 'required|in:Male,Female',

            'date_of_birth' => 'required|date',

            'phone' => 'nullable|max:20',

            'address' => 'nullable',

            'blood_group' => 'nullable',

            'status' => 'required',

            'notes' => 'nullable',

        ]);

        $patient->update($data);

        return redirect()
            ->route('patients.index')
            ->with('success', 'تم تحديث بيانات المريض');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'تم حذف المريض');
    }
}