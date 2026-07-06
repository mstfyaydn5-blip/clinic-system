<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    /**
     * عرض جميع السجلات الطبية
     */
    public function index(Request $request)
    {
        $query = MedicalRecord::with(['patient', 'appointment']);

        // البحث
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('file_number', 'like', "%{$search}%");
            });
        }

        // فلترة حسب التاريخ
        if ($request->filled('visit_date')) {
            $query->whereDate('visit_date', $request->visit_date);
        }

        $records = $query->latest()->paginate(10);

        return view('medical-records.index', compact('records'));
    }

    /**
     * صفحة إضافة سجل طبي
     */
    public function create()
    {
        $patients = Patient::orderBy('full_name')->get();
        $appointments = Appointment::orderByDesc('appointment_date')->get();

        return view('medical-records.create', compact('patients', 'appointments'));
    }

    /**
     * حفظ سجل طبي
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'     => 'required|exists:patients,id',
            'appointment_id' => 'required|exists:appointments,id',
            'visit_date'     => 'required|date',
            'diagnosis'      => 'required|string',
            'treatment'      => 'nullable|string',
            'prescription'   => 'nullable|string',
            'doctor_notes'   => 'nullable|string',
        ]);

        MedicalRecord::create($data);

        return redirect()
            ->route('medical-records.index')
            ->with('success', 'تم إضافة السجل الطبي بنجاح.');
    }

    /**
     * عرض سجل طبي
     */
    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['patient', 'appointment']);

        return view('medical-records.show', compact('medicalRecord'));
    }

    /**
     * صفحة تعديل السجل
     */
    public function edit(MedicalRecord $medicalRecord)
    {
        $patients = Patient::orderBy('full_name')->get();
        $appointments = Appointment::orderByDesc('appointment_date')->get();

        return view(
            'medical-records.edit',
            compact('medicalRecord', 'patients', 'appointments')
        );
    }

    /**
     * تحديث السجل
     */
    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $data = $request->validate([
            'patient_id'     => 'required|exists:patients,id',
            'appointment_id' => 'required|exists:appointments,id',
            'visit_date'     => 'required|date',
            'diagnosis'      => 'required|string',
            'treatment'      => 'nullable|string',
            'prescription'   => 'nullable|string',
            'doctor_notes'   => 'nullable|string',
        ]);

        $medicalRecord->update($data);

        return redirect()
            ->route('medical-records.index')
            ->with('success', 'تم تحديث السجل الطبي.');
    }

    /**
     * حذف السجل
     */
    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();

        return redirect()
            ->route('medical-records.index')
            ->with('success', 'تم حذف السجل الطبي.');
    }
}