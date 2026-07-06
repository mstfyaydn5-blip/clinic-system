@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>

        <h3>

            <i class="bi bi-journal-medical text-primary"></i>

            تفاصيل السجل الطبي

        </h3>

        <p>

            عرض جميع معلومات السجل الطبي

        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('medical-records.index') }}"
           class="btn btn-light rounded-4 border">

            <i class="bi bi-arrow-right"></i>

            رجوع

        </a>

        <a href="{{ route('medical-records.edit',$medicalRecord) }}"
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

                {{ mb_substr($medicalRecord->patient->full_name,0,1) }}

            </div>

            <h4 class="fw-bold">

                {{ $medicalRecord->patient->full_name }}

            </h4>

            <p class="text-secondary">

                رقم الملف :
                {{ $medicalRecord->patient->file_number }}

            </p>

            <span class="badge bg-primary px-3 py-2">

                <i class="bi bi-calendar-check-fill"></i>

                {{ \Carbon\Carbon::parse($medicalRecord->visit_date)->format('Y/m/d') }}

            </span>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="box">

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-person-fill"></i>

                        المريض

                    </label>

                    <div class="fw-bold fs-5">

                        {{ $medicalRecord->patient->full_name }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-calendar-event-fill"></i>

                        الموعد

                    </label>

                    <div class="fw-bold">

                        {{ $medicalRecord->appointment->appointment_date }}

                        -

                        {{ $medicalRecord->appointment->appointment_time }}

                    </div>

                </div>

                <div class="col-12">

                    <label class="text-secondary">

                        <i class="bi bi-heart-pulse-fill"></i>

                        التشخيص

                    </label>

                    <div class="border rounded-4 p-3 bg-light">

                        {{ $medicalRecord->diagnosis }}

                    </div>

                </div>

                                <div class="col-12">

                    <label class="text-secondary">

                        <i class="bi bi-bandaid-fill"></i>

                        العلاج

                    </label>

                    <div class="border rounded-4 p-3 bg-light">

                        {{ $medicalRecord->treatment ?: 'لا يوجد علاج مسجل' }}

                    </div>

                </div>

                <div class="col-12">

                    <label class="text-secondary">

                        <i class="bi bi-capsule-pill"></i>

                        الوصفة الطبية

                    </label>

                    <div class="border rounded-4 p-3 bg-light">

                        {{ $medicalRecord->prescription ?: 'لا توجد وصفة طبية' }}

                    </div>

                </div>

                <div class="col-12">

                    <label class="text-secondary">

                        <i class="bi bi-journal-text"></i>

                        ملاحظات الطبيب

                    </label>

                    <div class="border rounded-4 p-3 bg-light">

                        {{ $medicalRecord->doctor_notes ?: 'لا توجد ملاحظات' }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-calendar-plus-fill"></i>

                        تاريخ إنشاء السجل

                    </label>

                    <div class="fw-bold">

                        {{ $medicalRecord->created_at->format('Y/m/d H:i') }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-clock-history"></i>

                        آخر تحديث

                    </label>

                    <div class="fw-bold">

                        {{ $medicalRecord->updated_at->format('Y/m/d H:i') }}

                    </div>

                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('medical-records.index') }}"
                   class="btn btn-light border rounded-4">

                    <i class="bi bi-arrow-right"></i>

                    رجوع

                </a>

                <a href="{{ route('medical-records.edit', $medicalRecord) }}"
                   class="btn btn-warning rounded-4 text-white">

                    <i class="bi bi-pencil-fill"></i>

                    تعديل

                </a>

            </div>

        </div>

    </div>

</div>

@endsection