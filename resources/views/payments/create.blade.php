@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>

        <h3>

            <i class="bi bi-cash-coin text-success"></i>

            إضافة دفعة جديدة

        </h3>

        <p>

            تسجيل عملية دفع جديدة للمريض

        </p>

    </div>

    <a href="{{ route('payments.index') }}"
       class="btn btn-light rounded-4 border">

        <i class="bi bi-arrow-right"></i>

        رجوع

    </a>

</div>

<div class="box">

<form method="POST"
      action="{{ route('payments.store') }}">

    @csrf

    <div class="row g-4">

        <div class="col-md-6">

            <label class="form-label fw-bold">

                <i class="bi bi-person-fill text-primary"></i>

                المريض

            </label>

            <select
                name="patient_id"
                class="form-select @error('patient_id') is-invalid @enderror">

                <option value="">اختر المريض</option>

                @foreach($patients as $patient)

                    <option
                        value="{{ $patient->id }}"
                        {{ old('patient_id')==$patient->id?'selected':'' }}>

                        {{ $patient->full_name }}
                        ({{ $patient->file_number }})

                    </option>

                @endforeach

            </select>

            @error('patient_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="col-md-6">

            <label class="form-label fw-bold">

                <i class="bi bi-calendar-event text-primary"></i>

                الموعد

            </label>

            <select
                name="appointment_id"
                class="form-select @error('appointment_id') is-invalid @enderror">

                <option value="">اختر الموعد</option>

                @foreach($appointments as $appointment)

                    <option
                        value="{{ $appointment->id }}"
                        {{ old('appointment_id')==$appointment->id?'selected':'' }}>

                        {{ $appointment->patient->full_name }}
                        -
                        {{ $appointment->appointment_date }}
                        -
                        {{ $appointment->appointment_time }}

                    </option>

                @endforeach

            </select>

            @error('appointment_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="col-md-4">

            <label class="form-label fw-bold">

                <i class="bi bi-currency-dollar text-success"></i>

                المبلغ

            </label>

           <input
               type="text"
               name="amount"
               value="{{ old('amount') }}"
               class="form-control @error('amount') is-invalid @enderror"
               placeholder="0.00"
               inputmode="decimal">

            @error('amount')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="col-md-4">

            <label class="form-label fw-bold">

                <i class="bi bi-credit-card text-primary"></i>

                طريقة الدفع

            </label>

            <select
                name="payment_method"
                class="form-select">

                <option value="cash">💵 نقداً</option>
                <option value="card">💳 بطاقة</option>
                <option value="transfer">🏦 تحويل</option>

            </select>

        </div>

        <div class="col-md-4">

            <label class="form-label fw-bold">

                <i class="bi bi-check-circle text-success"></i>

                حالة الدفع

            </label>

            <select
                name="status"
                class="form-select">

                <option value="paid">مدفوعة</option>
                <option value="pending">معلقة</option>
                <option value="failed">فاشلة</option>

            </select>

        </div>

                <div class="col-md-6">

            <label class="form-label fw-bold">

                <i class="bi bi-calendar-date text-primary"></i>

                تاريخ الدفع

            </label>

            <input
                type="datetime-local"
                name="paid_at"
                value="{{ old('paid_at') }}"
                class="form-control @error('paid_at') is-invalid @enderror">

            @error('paid_at')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="col-md-6">

            <label class="form-label fw-bold">

                <i class="bi bi-chat-left-text text-primary"></i>

                الملاحظات

            </label>

            <input
                type="text"
                name="notes"
                value="{{ old('notes') }}"
                class="form-control"
                placeholder="اكتب أي ملاحظات (اختياري)">

        </div>

    </div>

    <hr class="my-4">

    <div class="d-flex justify-content-end gap-2">

        <a href="{{ route('payments.index') }}"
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

            حفظ الدفعة

        </button>

    </div>

</form>

</div>

@endsection