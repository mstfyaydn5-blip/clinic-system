@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>
        <h3>
            <i class="bi bi-calendar-event-fill text-primary"></i>
            تفاصيل الموعد
        </h3>
        <p class="text-muted">
            عرض جميع معلومات الموعد
        </p>
    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('appointments.index') }}"
           class="btn btn-light rounded-4 border">

            <i class="bi bi-arrow-right"></i>
            رجوع

        </a>

        <a href="{{ route('appointments.edit',$appointment) }}"
           class="btn btn-warning rounded-4 text-white">

            <i class="bi bi-pencil-fill"></i>
            تعديل

        </a>

    </div>

</div>


<div class="row">

    <div class="col-lg-4">

        <div class="box text-center">

            <div class="avatar mx-auto mb-3">

                <i class="bi bi-calendar2-week-fill fs-1"></i>

            </div>

            <h4 class="fw-bold">
                موعد رقم #{{ $appointment->id }}
            </h4>

            <p class="text-secondary">

                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y/m/d') }}

            </p>

            @if($appointment->status=='scheduled')

                <span class="badge bg-primary px-3 py-2">
                    <i class="bi bi-clock-fill"></i>
                    مجدول
                </span>

            @elseif($appointment->status=='completed')

                <span class="badge bg-success px-3 py-2">
                    <i class="bi bi-check-circle-fill"></i>
                    مكتمل
                </span>

            @else

                <span class="badge bg-danger px-3 py-2">
                    <i class="bi bi-x-circle-fill"></i>
                    ملغي
                </span>

            @endif

        </div>

    </div>

    <div class="col-lg-8">

        <div class="box">

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="text-secondary">
                        <i class="bi bi-person-fill"></i>
                        اسم المريض
                    </label>

                    <div class="fw-bold fs-5">

                        {{ $appointment->patient->full_name }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">
                        <i class="bi bi-hash"></i>
                        رقم الملف
                    </label>

                    <div class="fw-bold">

                        {{ $appointment->patient->file_number }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">
                        <i class="bi bi-calendar-date-fill"></i>
                        تاريخ الموعد
                    </label>

                    <div class="fw-bold">

                        {{ $appointment->appointment_date }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">
                        <i class="bi bi-clock-fill"></i>
                        وقت الموعد
                    </label>

                    <div class="fw-bold">

                        {{ $appointment->appointment_time }}

                    </div>

                </div>

                <div class="col-12">

                    <label class="text-secondary">
                        <i class="bi bi-chat-left-text-fill"></i>
                        سبب الزيارة
                    </label>

                    <div class="border rounded-4 p-3 bg-light">

                        {{ $appointment->reason ?: 'لا يوجد سبب مسجل' }}

                    </div>

                </div>

                <div class="col-12">

                    <label class="text-secondary">
                        <i class="bi bi-journal-text"></i>
                        الملاحظات
                    </label>

                    <div class="border rounded-4 p-3 bg-light">

                        {{ $appointment->notes ?: 'لا توجد ملاحظات' }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection