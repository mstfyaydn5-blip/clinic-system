@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>

        <h3>

            <i class="bi bi-receipt-cutoff text-success"></i>

            تفاصيل الدفعة

        </h3>

        <p>

            عرض جميع معلومات عملية الدفع

        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('payments.index') }}"
           class="btn btn-light rounded-4 border">

            <i class="bi bi-arrow-right"></i>

            رجوع

        </a>

        <a href="{{ route('payments.edit',$payment) }}"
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

                {{ mb_substr($payment->patient->full_name,0,1) }}

            </div>

            <h4 class="fw-bold">

                {{ $payment->patient->full_name }}

            </h4>

            <p class="text-secondary">

                رقم الملف :
                {{ $payment->patient->file_number }}

            </p>

            <h2 class="text-success fw-bold mt-4">

                {{ number_format($payment->amount,2) }}

            </h2>

            <small class="text-secondary">

                قيمة الدفعة

            </small>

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

                        {{ $payment->patient->full_name }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-calendar-event-fill"></i>

                        الموعد

                    </label>

                    <div class="fw-bold">

                        {{ $payment->appointment->appointment_date }}

                        -

                        {{ $payment->appointment->appointment_time }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-credit-card"></i>

                        طريقة الدفع

                    </label>

                    <div class="fw-bold">

                        @if($payment->payment_method=='cash')
                            💵 نقداً
                        @elseif($payment->payment_method=='card')
                            💳 بطاقة
                        @else
                            🏦 تحويل
                        @endif

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-check-circle-fill"></i>

                        حالة الدفع

                    </label>

                    <div>

                        @if($payment->status=='paid')

                            <span class="badge bg-success">

                                مدفوعة

                            </span>

                        @elseif($payment->status=='pending')

                            <span class="badge bg-warning text-dark">

                                معلقة

                            </span>

                        @else

                            <span class="badge bg-danger">

                                فاشلة

                            </span>

                        @endif

                    </div>

                </div>

                                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-calendar-date-fill"></i>

                        تاريخ الدفع

                    </label>

                    <div class="fw-bold">

                        {{ $payment->paid_at ? $payment->paid_at->format('Y/m/d H:i') : 'لم يتم الدفع بعد' }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-currency-dollar"></i>

                        المبلغ

                    </label>

                    <div class="fw-bold text-success fs-5">

                        {{ number_format($payment->amount,2) }}

                    </div>

                </div>

                <div class="col-12">

                    <label class="text-secondary">

                        <i class="bi bi-chat-left-text-fill"></i>

                        الملاحظات

                    </label>

                    <div class="border rounded-4 p-3 bg-light">

                        {{ $payment->notes ?: 'لا توجد ملاحظات' }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-calendar-plus-fill"></i>

                        تاريخ الإنشاء

                    </label>

                    <div class="fw-bold">

                        {{ $payment->created_at->format('Y/m/d H:i') }}

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="text-secondary">

                        <i class="bi bi-clock-history"></i>

                        آخر تحديث

                    </label>

                    <div class="fw-bold">

                        {{ $payment->updated_at->format('Y/m/d H:i') }}

                    </div>

                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('payments.index') }}"
                   class="btn btn-light border rounded-4">

                    <i class="bi bi-arrow-right"></i>

                    رجوع

                </a>

                <a href="{{ route('payments.edit', $payment) }}"
                   class="btn btn-warning rounded-4 text-white">

                    <i class="bi bi-pencil-fill"></i>

                    تعديل

                </a>

            </div>

        </div>

    </div>

</div>

@endsection