@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>
        <h3>
            <i class="bi bi-pencil-square text-warning"></i>
            تعديل الموعد
        </h3>
        <p>
            تحديث بيانات موعد المريض
        </p>
    </div>

    <a href="{{ route('appointments.index') }}"
       class="btn btn-light rounded-4 border">
        <i class="bi bi-arrow-right"></i>
        رجوع
    </a>

</div>

<div class="box">

    <form action="{{ route('appointments.update',$appointment->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    المريض
                </label>

                <select name="patient_id" class="form-select">

                    @foreach($patients as $patient)

                        <option value="{{ $patient->id }}"
                            {{ $appointment->patient_id == $patient->id ? 'selected' : '' }}>

                            {{ $patient->full_name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <label class="form-label fw-bold">
                    تاريخ الموعد
                </label>

                <input
                    type="date"
                    name="appointment_date"
                    class="form-control"
                    value="{{ $appointment->appointment_date }}">

            </div>

            <div class="col-md-3">

                <label class="form-label fw-bold">
                    وقت الموعد
                </label>

                <input
                    type="time"
                    name="appointment_time"
                    class="form-control"
                    value="{{ $appointment->appointment_time }}">

            </div>

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    سبب الزيارة
                </label>

                <input
                    type="text"
                    name="reason"
                    class="form-control"
                    value="{{ $appointment->reason }}">

            </div>

            <div class="col-md-6">

                <label class="form-label fw-bold">
                    حالة الموعد
                </label>

                <select
                    name="status"
                    class="form-select">

                    <option value="scheduled"
                        {{ $appointment->status=='scheduled'?'selected':'' }}>
                        مجدول
                    </option>

                    <option value="completed"
                        {{ $appointment->status=='completed'?'selected':'' }}>
                        مكتمل
                    </option>

                    <option value="cancelled"
                        {{ $appointment->status=='cancelled'?'selected':'' }}>
                        ملغي
                    </option>

                </select>

            </div>

            <div class="col-12">

                <label class="form-label fw-bold">
                    ملاحظات
                </label>

                <textarea
                    name="notes"
                    rows="5"
                    class="form-control">{{ $appointment->notes }}</textarea>

            </div>

        </div>

        <div class="mt-4 d-flex justify-content-end gap-2">

            <a href="{{ route('appointments.index') }}"
               class="btn btn-light rounded-3 border">
                <i class="bi bi-arrow-right"></i>
                رجوع
            </a>

            <button
                type="reset"
                class="btn btn-secondary rounded-3">
                <i class="bi bi-arrow-counterclockwise"></i>
                إعادة
            </button>

            <button
                type="submit"
                class="btn btn-primary rounded-3 px-4">

                <i class="bi bi-check-circle-fill"></i>

                تحديث الموعد

            </button>

        </div>

    </form>

</div>

@endsection