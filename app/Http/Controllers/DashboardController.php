<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // الإحصائيات الرئيسية
        $patientsCount = Patient::count();

        $appointmentsCount = Appointment::count();

        $paymentsCount = Payment::count();

        $recordsCount = MedicalRecord::count();

        // إجمالي الإيرادات
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');

        // المدفوعات المعلقة
        $pendingPayments = Payment::where('status', 'pending')->count();

        // مواعيد اليوم
        $todayAppointments = Appointment::with('patient')
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_time')
            ->get();

        // آخر المرضى
        $latestPatients = Patient::latest()
            ->take(5)
            ->get();

        // آخر المدفوعات
        $latestPayments = Payment::with('patient')
            ->latest()
            ->take(5)
            ->get();

        // آخر السجلات الطبية
        $latestRecords = MedicalRecord::with('patient')
            ->latest()
            ->take(5)
            ->get();

        /*
        |---------------------------------------
        | بيانات الرسم البياني الشهري
        |---------------------------------------
        */

        $months = [];

        $patientsChart = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = Carbon::now()->subMonths($i);

            $months[] = $date->translatedFormat('M');

            $patientsChart[] = Patient::whereYear(
                'created_at',
                $date->year
            )
            ->whereMonth(
                'created_at',
                $date->month
            )
            ->count();
        }

        /*
        |---------------------------------------
        | حالات المواعيد
        |---------------------------------------
        */

        $completedAppointments = Appointment::where(
            'status',
            'completed'
        )->count();

        $scheduledAppointments = Appointment::where(
            'status',
            'scheduled'
        )->count();

        $cancelledAppointments = Appointment::where(
            'status',
            'cancelled'
        )->count();

        /*
        |---------------------------------------
        | إيرادات آخر 7 أيام
        |---------------------------------------
        */

        $weekLabels = [];

        $weekRevenue = [];

        for ($i = 6; $i >= 0; $i--) {

            $day = Carbon::today()->subDays($i);

            $weekLabels[] = $day->translatedFormat('D');

            $weekRevenue[] = Payment::whereDate(
                'paid_at',
                $day
            )
            ->where('status', 'paid')
            ->sum('amount');
        }

        return view('dashboard.index', compact(

            'patientsCount',
            'appointmentsCount',
            'paymentsCount',
            'recordsCount',

            'totalRevenue',
            'pendingPayments',

            'latestPatients',
            'latestPayments',
            'latestRecords',

            'todayAppointments',

            'months',
            'patientsChart',

            'completedAppointments',
            'scheduledAppointments',
            'cancelledAppointments',

            'weekLabels',
            'weekRevenue'

        ));
    }
}