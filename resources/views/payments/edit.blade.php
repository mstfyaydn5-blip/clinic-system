@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>

        <h3>

            <i class="bi bi-pencil-square text-warning"></i>

            تعديل الدفعة

        </h3>

        <p>

            تحديث بيانات عملية الدفع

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
      action="{{ route('payments.update',$payment) }}">

    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-md-6">

            <label class="form-label fw-bold">

                <i class="bi bi-person-fill text-primary"></i>

                المريض

            </label>

            <select name="patient_id" class="form-select">

                @foreach($patients as $patient)

                    <option
                        value="{{ $patient->id }}"
                        {{ $payment->patient_id == $patient->id ? 'selected' : '' }}>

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

            <select name="appointment_id" class="form-select">

                @foreach($appointments as $appointment)

                    <option
                        value="{{ $appointment->id }}"
                        {{ $payment->appointment_id == $appointment->id ? 'selected' : '' }}>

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

                <i class="bi bi-currency-dollar text-success"></i>

                المبلغ

            </label>

            <input
                type="number"
                step="0.01"
                name="amount"
                value="{{ $payment->amount }}"
                class="form-control">

        </div>

        <div class="col-md-4">

            <label class="form-label fw-bold">

                <i class="bi bi-credit-card text-primary"></i>

                طريقة الدفع

            </label>

            <select
                name="payment_method"
                class="form-select">

                <option value="cash"
                    {{ $payment->payment_method=='cash' ? 'selected' : '' }}>
                    💵 نقداً
                </option>

                <option value="card"
                    {{ $payment->payment_method=='card' ? 'selected' : '' }}>
                    💳 بطاقة
                </option>

                <option value="transfer"
                    {{ $payment->payment_method=='transfer' ? 'selected' : '' }}>
                    🏦 تحويل
                </option>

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

                <option value="paid"
                    {{ $payment->status=='paid' ? 'selected' : '' }}>
                    مدفوعة
                </option>

                <option value="pending"
                    {{ $payment->status=='pending' ? 'selected' : '' }}>
                    معلقة
                </option>

                <option value="failed"
                    {{ $payment->status=='failed' ? 'selected' : '' }}>
                    فاشلة
                </option>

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
                value="{{ $payment->paid_at ? $payment->paid_at->format('Y-m-d\TH:i') : '' }}"
                class="form-control">

        </div>

        <div class="col-md-6">

            <label class="form-label fw-bold">

                <i class="bi bi-chat-left-text text-primary"></i>

                الملاحظات

            </label>

            <input
                type="text"
                name="notes"
                value="{{ $payment->notes }}"
                class="form-control"
                placeholder="اكتب أي ملاحظات">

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

            تحديث الدفعة

        </button>

    </div>

</form>

</div>

@endsection