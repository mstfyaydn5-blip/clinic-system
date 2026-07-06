@extends('layouts.app')

@section('content')

<!-- =========================
        Page Header
========================= -->

<div class="page-title mb-4">

    <div>

        <h2 class="fw-bold mb-2">

            <i class="bi bi-grid-1x2-fill text-primary"></i>

            لوحة التحكم

        </h2>

        <p class="text-secondary mb-0">

            أهلاً بك في نظام إدارة العيادات 👋

            <br>

            تابع الإحصائيات والعمليات اليومية من مكان واحد.

        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('patients.create') }}"
           class="btn btn-primary rounded-4 px-4">

            <i class="bi bi-person-plus-fill"></i>

            مريض جديد

        </a>

        <a href="{{ route('appointments.create') }}"
           class="btn btn-success rounded-4 px-4">

            <i class="bi bi-calendar-plus-fill"></i>

            موعد جديد

        </a>

        <button class="btn btn-light border rounded-4 px-4">

            <i class="bi bi-download"></i>

            تصدير

        </button>

    </div>

</div>

<!-- =========================
        Statistics Cards
========================= -->

<div class="row g-4 mb-4">

    <!-- المرضى -->

    <div class="col-xl-4 col-md-6">

        <a href="{{ route('patients.index') }}"
           class="text-decoration-none">

            <div class="card-box h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-secondary">

                            إجمالي المرضى

                        </div>

                        <h2 class="fw-bold mt-2">

                            {{ number_format($patientsCount) }}

                        </h2>

                        <small class="text-success">

                            <i class="bi bi-arrow-up-short"></i>

                            جميع المرضى المسجلين

                        </small>

                    </div>

                    <div class="card-icon bg-primary text-white">

                        <i class="bi bi-people-fill"></i>

                    </div>

                </div>

            </div>

        </a>

    </div>

    <!-- المواعيد -->

    <div class="col-xl-4 col-md-6">

        <a href="{{ route('appointments.index') }}"
           class="text-decoration-none">

            <div class="card-box h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-secondary">

                            المواعيد

                        </div>

                        <h2 class="fw-bold mt-2">

                            {{ number_format($appointmentsCount) }}

                        </h2>

                        <small class="text-primary">

                            <i class="bi bi-calendar2-check-fill"></i>

                            جميع المواعيد

                        </small>

                    </div>

                    <div class="card-icon bg-success text-white">

                        <i class="bi bi-calendar-event-fill"></i>

                    </div>

                </div>

            </div>

        </a>

    </div>

    <!-- الإيرادات -->

    <div class="col-xl-4 col-md-6">

        <a href="{{ route('payments.index') }}"
           class="text-decoration-none">

            <div class="card-box h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-secondary">

                            إجمالي الإيرادات

                        </div>

                        <h2 class="fw-bold mt-2 text-success">

                            {{ number_format($totalRevenue,2) }}

                        </h2>

                        <small class="text-success">

                            <i class="bi bi-cash-stack"></i>

                            المدفوع فقط

                        </small>

                    </div>

                    <div class="card-icon bg-warning text-white">

                        <i class="bi bi-wallet2"></i>

                    </div>

                </div>

            </div>

        </a>

    </div>

</div>

<div class="row g-4 mb-4">

    <!-- السجلات الطبية -->

    <div class="col-xl-4 col-md-6">

        <a href="{{ route('medical-records.index') }}"
           class="text-decoration-none">

            <div class="card-box h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-secondary">

                            السجلات الطبية

                        </div>

                        <h2 class="fw-bold mt-2">

                            {{ number_format($recordsCount) }}

                        </h2>

                        <small class="text-danger">

                            <i class="bi bi-heart-pulse-fill"></i>

                            جميع السجلات

                        </small>

                    </div>

                    <div class="card-icon bg-danger text-white">

                        <i class="bi bi-file-earmark-medical-fill"></i>

                    </div>

                </div>

            </div>

        </a>

    </div>

    <!-- مواعيد اليوم -->

    <div class="col-xl-4 col-md-6">

        <a href="{{ route('appointments.index') }}"
           class="text-decoration-none">

            <div class="card-box h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-secondary">

                            مواعيد اليوم

                        </div>

                        <h2 class="fw-bold mt-2 text-primary">

                            {{ $todayAppointments->count() }}

                        </h2>

                        <small class="text-primary">

                            <i class="bi bi-calendar-check-fill"></i>

                            حسب تاريخ اليوم

                        </small>

                    </div>

                    <div class="card-icon bg-info text-white">

                        <i class="bi bi-calendar-week-fill"></i>

                    </div>

                </div>

            </div>

        </a>

    </div>

    <!-- المدفوعات المعلقة -->

    <div class="col-xl-4 col-md-6">

        <a href="{{ route('payments.index') }}"
           class="text-decoration-none">

            <div class="card-box h-100">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-secondary">

                            المدفوعات المعلقة

                        </div>

                        <h2 class="fw-bold mt-2 text-warning">

                            {{ $pendingPayments }}

                        </h2>

                        <small class="text-warning">

                            <i class="bi bi-exclamation-circle-fill"></i>

                            تحتاج متابعة

                        </small>

                    </div>

                    <div class="card-icon bg-warning text-white">

                        <i class="bi bi-hourglass-split"></i>

                    </div>

                </div>

            </div>

        </a>

    </div>

</div>

<!-- ==========================================
            Charts + Quick Actions
========================================== -->

<div class="row g-4 mb-4">

    <!-- الرسم البياني -->

    <div class="col-xl-8">

        <div class="box h-100">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h5 class="fw-bold mb-1">

                        <i class="bi bi-graph-up-arrow text-primary"></i>

                        إحصائيات المرضى

                    </h5>

                    <small class="text-secondary">

                        عدد المرضى خلال آخر 6 أشهر

                    </small>

                </div>

                <span class="badge bg-primary rounded-pill">

                    مباشر

                </span>

            </div>

            <canvas id="dashboardChart" height="115"></canvas>

        </div>

    </div>

    <!-- الوصول السريع -->

    <div class="col-xl-4">

        <div class="box h-100">

            <h5 class="fw-bold mb-4">

                <i class="bi bi-lightning-charge-fill text-warning"></i>

                الوصول السريع

            </h5>

            <div class="d-grid gap-3">

                <a href="{{ route('patients.create') }}"
                   class="btn btn-primary rounded-4 py-3">

                    <i class="bi bi-person-plus-fill me-2"></i>

                    إضافة مريض

                </a>

                <a href="{{ route('appointments.create') }}"
                   class="btn btn-success rounded-4 py-3">

                    <i class="bi bi-calendar-plus-fill me-2"></i>

                    إضافة موعد

                </a>

                <a href="{{ route('medical-records.create') }}"
                   class="btn btn-danger rounded-4 py-3">

                    <i class="bi bi-file-earmark-medical-fill me-2"></i>

                    إضافة سجل طبي

                </a>

                <a href="{{ route('payments.create') }}"
                   class="btn btn-warning rounded-4 py-3 text-dark">

                    <i class="bi bi-cash-coin me-2"></i>

                    إضافة دفعة

                </a>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
        Latest Data Sections
========================================== -->

<div class="row g-4 mb-4">

    <!-- آخر المرضى -->

    <div class="col-xl-6">

        <div class="box h-100">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold">

                    <i class="bi bi-people-fill text-primary"></i>

                    آخر المرضى

                </h5>

                <a href="{{ route('patients.index') }}"
                   class="text-decoration-none">

                    عرض الكل

                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>المريض</th>

                            <th>الهاتف</th>

                            <th>الفصيلة</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($latestPatients as $patient)

                            <tr>

                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="avatar bg-primary text-white">

                                            {{ mb_substr($patient->full_name,0,1) }}

                                        </div>

                                        <div>

                                            <div class="fw-bold">

                                                {{ $patient->full_name }}

                                            </div>

                                            <small class="text-secondary">

                                                {{ $patient->file_number }}

                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>{{ $patient->phone ?? '--' }}</td>

                                <td>{{ $patient->blood_group ?? '--' }}</td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center text-secondary">

                                    لا توجد بيانات

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- آخر المدفوعات -->

    <div class="col-xl-6">

        <div class="box h-100">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold">

                    <i class="bi bi-cash-coin text-warning"></i>

                    آخر المدفوعات

                </h5>

                <a href="{{ route('payments.index') }}"
                   class="text-decoration-none">

                    عرض الكل

                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>المريض</th>

                            <th>المبلغ</th>

                            <th>الحالة</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($latestPayments as $payment)

                            <tr>

                                <td>

                                    {{ $payment->patient->full_name }}

                                </td>

                                <td>

                                    {{ number_format($payment->amount,2) }}

                                </td>

                                <td>

                                    @if($payment->status == 'paid')

                                        <span class="badge bg-success">

                                            مدفوع

                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">

                                            معلق

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center text-secondary">

                                    لا توجد بيانات

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
        Second Row (Appointments + Records)
========================================== -->

<div class="row g-4 mb-4">

    <!-- مواعيد اليوم -->

    <div class="col-xl-6">

        <div class="box h-100">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold">

                    <i class="bi bi-calendar-week-fill text-success"></i>

                    مواعيد اليوم

                </h5>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>الوقت</th>

                            <th>المريض</th>

                            <th>الحالة</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($todayAppointments as $appointment)

                            <tr>

                                <td>

                                    {{ $appointment->appointment_time }}

                                </td>

                                <td>

                                    {{ $appointment->patient->full_name }}

                                </td>

                                <td>

                                    @if($appointment->status == 'completed')

                                        <span class="badge bg-success">

                                            مكتمل

                                        </span>

                                    @elseif($appointment->status == 'scheduled')

                                        <span class="badge bg-primary">

                                            مجدول

                                        </span>

                                    @else

                                        <span class="badge bg-danger">

                                            ملغي

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center text-secondary">

                                    لا توجد مواعيد

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- آخر السجلات الطبية -->

    <div class="col-xl-6">

        <div class="box h-100">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold">

                    <i class="bi bi-file-earmark-medical-fill text-danger"></i>

                    آخر السجلات الطبية

                </h5>

                <a href="{{ route('medical-records.index') }}"
                   class="text-decoration-none">

                    عرض الكل

                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>المريض</th>

                            <th>التشخيص</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($latestRecords as $record)

                            <tr>

                                <td>

                                    {{ $record->patient->full_name }}

                                </td>

                                <td>

                                    {{ Str::limit($record->diagnosis, 40) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="2" class="text-center text-secondary">

                                    لا توجد سجلات

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
        Bottom Section (Clock + Alerts + Charts)
========================================== -->

<div class="row g-4 mb-4">

    <!-- الوقت الحالي -->

    <div class="col-xl-4">

        <div class="box text-center h-100">

            <h5 class="fw-bold mb-3">

                <i class="bi bi-clock-history text-primary"></i>

                الوقت الحالي

            </h5>

            <h2 id="clock" class="fw-bold"></h2>

            <p id="todayDate" class="text-secondary"></p>

        </div>

    </div>

    <!-- التنبيهات -->

    <div class="col-xl-4">

        <div class="box h-100">

            <h5 class="fw-bold mb-3">

                <i class="bi bi-bell-fill text-warning"></i>

                تنبيهات اليوم

            </h5>

            <div class="d-flex flex-column gap-3">

                <div class="d-flex justify-content-between">

                    <span>

                        <i class="bi bi-calendar-check text-success"></i>

                        مواعيد اليوم

                    </span>

                    <small>{{ $todayAppointments->count() }}</small>

                </div>

                <div class="d-flex justify-content-between">

                    <span>

                        <i class="bi bi-wallet2 text-primary"></i>

                        مدفوعات معلقة

                    </span>

                    <small>{{ $pendingPayments }}</small>

                </div>

                <div class="d-flex justify-content-between">

                    <span>

                        <i class="bi bi-person-plus-fill text-danger"></i>

                        مرضى جدد

                    </span>

                    <small>{{ $latestPatients->count() }}</small>

                </div>

            </div>

        </div>

    </div>

    <!-- نسبة إشغال -->

    <div class="col-xl-4">

        <div class="box text-center h-100">

            <h5 class="fw-bold mb-3">

                <i class="bi bi-pie-chart-fill text-success"></i>

                نسبة النشاط

            </h5>

            <canvas id="pieChart" height="180"></canvas>

        </div>

    </div>

</div>

<!-- ==========================================
            Charts Section
========================================== -->

<div class="row g-4 mb-4">

    <div class="col-xl-12">

        <div class="box">

            <h5 class="fw-bold mb-4">

                <i class="bi bi-graph-up-arrow text-primary"></i>

                إحصائيات النظام

            </h5>

            <canvas id="dashboardChart" height="100"></canvas>

        </div>

    </div>

</div>

<!-- ==========================================
            JavaScript Section
========================================== -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// ==========================
// Chart 1 - Overview
// ==========================

new Chart(document.getElementById('dashboardChart'), {

    type: 'line',

    data: {

        labels: ['مرضى', 'مواعيد', 'مدفوعات', 'سجلات'],

        datasets: [{

            label: 'إحصائيات عامة',

            data: [
                {{ $patientsCount }},
                {{ $appointmentsCount }},
                {{ $paymentsCount }},
                {{ $recordsCount }}
            ],

            borderWidth: 3,

            tension: 0.4

        }]

    }

});

// ==========================
// Chart 2 - Pie
// ==========================

new Chart(document.getElementById('pieChart'), {

    type: 'doughnut',

    data: {

        labels: ['مكتمل', 'مجدول', 'ملغي'],

        datasets: [{

            data: [
                {{ $completedAppointments }},
                {{ $scheduledAppointments }},
                {{ $cancelledAppointments }}
            ]

        }]

    }

});

// ==========================
// Clock
// ==========================

function updateClock() {

    const now = new Date();

    document.getElementById('clock').innerHTML =
        now.toLocaleTimeString('ar-IQ');

    document.getElementById('todayDate').innerHTML =
        now.toLocaleDateString('ar-IQ');

}

setInterval(updateClock, 1000);

updateClock();

</script>

@endsection