<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * عرض جميع الدفعات
     */
    public function index(Request $request)
    {
        $query = Payment::with(['patient', 'appointment']);

        // البحث باسم المريض أو رقم الملف
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('file_number', 'like', "%{$search}%");
            });
        }

        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة حسب طريقة الدفع
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->latest()->paginate(10);

        return view('payments.index', compact('payments'));
    }

    /**
     * صفحة إضافة دفعة
     */
    public function create()
    {
        $patients = Patient::orderBy('full_name')->get();
        $appointments = Appointment::orderByDesc('appointment_date')->get();

        return view('payments.create', compact('patients', 'appointments'));
    }

    /**
     * حفظ دفعة جديدة
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'      => 'required|exists:patients,id',
            'appointment_id'  => 'required|exists:appointments,id',
            'amount'          => 'required|numeric|min:0',
            'payment_method'  => 'required|in:cash,card,transfer',
            'status'          => 'required|in:paid,pending,failed',
            'paid_at'         => 'nullable|date',
            'notes'           => 'nullable|string',
        ]);

        Payment::create($data);

        return redirect()
            ->route('payments.index')
            ->with('success', 'تم تسجيل الدفعة بنجاح.');
    }

    /**
     * عرض دفعة
     */
    public function show(Payment $payment)
    {
        $payment->load(['patient', 'appointment']);

        return view('payments.show', compact('payment'));
    }

    /**
     * صفحة تعديل دفعة
     */
    public function edit(Payment $payment)
    {
        $patients = Patient::orderBy('full_name')->get();
        $appointments = Appointment::orderByDesc('appointment_date')->get();

        return view(
            'payments.edit',
            compact('payment', 'patients', 'appointments')
        );
    }

    /**
     * تحديث دفعة
     */
    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'patient_id'      => 'required|exists:patients,id',
            'appointment_id'  => 'required|exists:appointments,id',
            'amount'          => 'required|numeric|min:0',
            'payment_method'  => 'required|in:cash,card,transfer',
            'status'          => 'required|in:paid,pending,failed',
            'paid_at'         => 'nullable|date',
            'notes'           => 'nullable|string',
        ]);

        $payment->update($data);

        return redirect()
            ->route('payments.index')
            ->with('success', 'تم تحديث الدفعة بنجاح.');
    }

    /**
     * حذف دفعة
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()
            ->route('payments.index')
            ->with('success', 'تم حذف الدفعة بنجاح.');
    }
}