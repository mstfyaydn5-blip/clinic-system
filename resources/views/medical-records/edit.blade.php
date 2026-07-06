@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>

        <h3>

            <i class="bi bi-pencil-square text-warning"></i>

            تعديل السجل الطبي

        </h3>

        <p>

            تحديث بيانات السجل الطبي

        </p>

    </div>

    <a href="{{ route('medical-records.index') }}"
       class="btn btn-light rounded-4 border">

        <i class="bi bi-arrow-right"></i>

        رجوع

    </a>

</div>

<div class="box">

<form method="POST"
      action="{{ route('medical-records.update',$medicalRecord) }}">

    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-md-6">

            <label class="form-label fw-bold">

                <i class="bi bi-person-fill text-primary"></i>

                المريض

            </label>

            <select
                name="patient_id"
                class="form-select">

                @foreach($patients as $patient)

                    <option
                        value="{{ $patient->id }}"
                        {{ $medicalRecord->patient_id==$patient->id?'selected':'' }}>

                        {{ $patient->full_name }}

                        ({{ $patient->file_number }})

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-6">

            <label class="form-label fw-bold">

                <i class="bi bi-calendar-event text-primary"></i>

                الموعد

            </label>

            <select
                name="appointment_id"
                class="form-select">

                @foreach($appointments as $appointment)

                    <option
                        value="{{ $appointment->id }}"
                        {{ $medicalRecord->appointment_id==$appointment->id?'selected':'' }}>

                        {{ $appointment->patient->full_name }}

                        -

                        {{ $appointment->appointment_date }}

                        -

                        {{ $appointment->appointment_time }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-4">

            <label class="form-label fw-bold">

                تاريخ الزيارة

            </label>

            <input
                type="date"
                name="visit_date"
                class="form-control"
                value="{{ $medicalRecord->visit_date }}">

        </div>

        <div class="col-md-8">

            <label class="form-label fw-bold">

                التشخيص

            </label>

            <input
                type="text"
                name="diagnosis"
                class="form-control"
                value="{{ $medicalRecord->diagnosis }}">

        </div>

        <div class="col-12">

            <label class="form-label fw-bold">

                العلاج

            </label>

            <textarea
                name="treatment"
                rows="4"
                class="form-control">{{ $medicalRecord->treatment }}</textarea>

        </div>

                <div class="col-12">

            <label class="form-label fw-bold">

                <i class="bi bi-capsule-pill text-primary"></i>

                الوصفة الطبية

            </label>

            <textarea
                name="prescription"
                rows="4"
                class="form-control"
                placeholder="اكتب الوصفة الطبية">{{ $medicalRecord->prescription }}</textarea>

        </div>

        <div class="col-12">

            <label class="form-label fw-bold">

                <i class="bi bi-journal-text text-primary"></i>

                ملاحظات الطبيب

            </label>

            <textarea
                name="doctor_notes"
                rows="4"
                class="form-control"
                placeholder="أدخل أي ملاحظات للطبيب">{{ $medicalRecord->doctor_notes }}</textarea>

        </div>

    </div>

    <hr class="my-4">

    <div class="d-flex justify-content-end gap-2">

        <a href="{{ route('medical-records.index') }}"
           class="btn btn-light border rounded-4">

            <i class="bi bi-arrow-right"></i>

            رجوع

        </a>

        <button
            type="reset"
            class="btn btn-secondary rounded-4">

            <i class="bi bi-arrow-counterclockwise"></i>

            إعادة

        </button>

        <button
            type="submit"
            class="btn btn-primary rounded-4 px-4">

            <i class="bi bi-check-circle-fill"></i>

            تحديث السجل

        </button>

    </div>

</form>

</div>

@endsection