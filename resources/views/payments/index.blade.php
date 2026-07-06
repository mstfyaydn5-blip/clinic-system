@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>

        <h3>

            <i class="bi bi-cash-coin text-success"></i>

            إدارة المدفوعات

        </h3>

        <p>

            إدارة جميع مدفوعات المرضى داخل النظام

        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('payments.create') }}"
           class="btn btn-primary rounded-4">

            <i class="bi bi-plus-circle-fill"></i>

            إضافة دفعة

        </a>

        <button class="btn btn-light border rounded-4">

            <i class="bi bi-download"></i>

            تصدير

        </button>

    </div>

</div>

<div class="row mb-4">

    <div class="col-md-3">

        <div class="card-box">

            <div class="card-icon">

                <i class="bi bi-wallet2"></i>

            </div>

            <div class="card-number">

                {{ number_format(\App\Models\Payment::sum('amount'),2) }}

            </div>

            <div class="card-text">

                إجمالي الإيرادات

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="card-icon">

                <i class="bi bi-cash-stack"></i>

            </div>

            <div class="card-number">

                {{ \App\Models\Payment::count() }}

            </div>

            <div class="card-text">

                عدد الدفعات

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="card-icon">

                <i class="bi bi-check-circle-fill"></i>

            </div>

            <div class="card-number">

                {{ \App\Models\Payment::where('status','paid')->count() }}

            </div>

            <div class="card-text">

                دفعات مكتملة

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="card-icon">

                <i class="bi bi-hourglass-split"></i>

            </div>

            <div class="card-number">

                {{ \App\Models\Payment::where('status','pending')->count() }}

            </div>

            <div class="card-text">

                دفعات معلقة

            </div>

        </div>

    </div>

</div>

<div class="box">

<form method="GET">

<div class="row g-3">

<div class="col-lg-4">

<input
type="text"
name="search"
value="{{ request('search') }}"
class="form-control"
placeholder="ابحث باسم المريض أو رقم الملف">

</div>

<div class="col-lg-3">

<select
name="status"
class="form-select">

<option value="">كل الحالات</option>

<option value="paid">مدفوعة</option>

<option value="pending">معلقة</option>

<option value="failed">فاشلة</option>

</select>

</div>

<div class="col-lg-3">

<select
name="payment_method"
class="form-select">

<option value="">كل طرق الدفع</option>

<option value="cash">نقداً</option>

<option value="card">بطاقة</option>

<option value="transfer">تحويل</option>

</select>

</div>

<div class="col-lg-2">

<button class="btn btn-primary w-100">

<i class="bi bi-search"></i>

بحث

</button>

</div>

</div>

</form>

</div>

<div class="box mt-4">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>#</th>

<th>المريض</th>

<th>المبلغ</th>

<th>طريقة الدفع</th>

<th>الحالة</th>

<th>التاريخ</th>

<th class="text-center">الإجراءات</th>

</tr>

</thead>

<tbody>

@forelse($payments as $payment)

<tr>

    <td>

        {{ $payment->id }}

    </td>

    <td>

        <div class="d-flex align-items-center gap-3">

            <div class="avatar">

                {{ mb_substr($payment->patient->full_name,0,1) }}

            </div>

            <div>

                <div class="fw-bold">

                    {{ $payment->patient->full_name }}

                </div>

                <small class="text-secondary">

                    {{ $payment->patient->file_number }}

                </small>

            </div>

        </div>

    </td>

    <td>

        <span class="fw-bold text-success">

            {{ number_format($payment->amount,2) }}

        </span>

    </td>

    <td>

        @if($payment->payment_method=='cash')

            <span class="badge bg-success">

                <i class="bi bi-cash"></i>

                نقداً

            </span>

        @elseif($payment->payment_method=='card')

            <span class="badge bg-primary">

                <i class="bi bi-credit-card"></i>

                بطاقة

            </span>

        @else

            <span class="badge bg-info">

                <i class="bi bi-bank"></i>

                تحويل

            </span>

        @endif

    </td>

    <td>

        @if($payment->status=='paid')

            <span class="badge bg-success">

                <i class="bi bi-check-circle-fill"></i>

                مدفوعة

            </span>

        @elseif($payment->status=='pending')

            <span class="badge bg-warning text-dark">

                <i class="bi bi-hourglass-split"></i>

                معلقة

            </span>

        @else

            <span class="badge bg-danger">

                <i class="bi bi-x-circle-fill"></i>

                فاشلة

            </span>

        @endif

    </td>

    <td>

        {{ optional($payment->paid_at)->format('Y/m/d') ?? '--' }}

    </td>

    <td>

        <div class="d-flex justify-content-center gap-2">

            <a href="{{ route('payments.show',$payment) }}"
               class="btn btn-sm btn-outline-primary rounded-circle"
               title="عرض">

                <i class="bi bi-eye-fill"></i>

            </a>

            <a href="{{ route('payments.edit',$payment) }}"
               class="btn btn-sm btn-outline-warning rounded-circle"
               title="تعديل">

                <i class="bi bi-pencil-fill"></i>

            </a>

            <form
                action="{{ route('payments.destroy',$payment) }}"
                method="POST"
                onsubmit="return confirm('هل أنت متأكد من حذف هذه الدفعة؟')">

                @csrf
                @method('DELETE')

                <button
                    class="btn btn-sm btn-outline-danger rounded-circle"
                    title="حذف">

                    <i class="bi bi-trash-fill"></i>

                </button>

            </form>

        </div>

    </td>

</tr>

@empty

<tr>

    <td colspan="7" class="text-center py-5">

        <i class="bi bi-cash-stack display-4 text-secondary"></i>

        <br><br>

        لا توجد مدفوعات حالياً

    </td>

</tr>

@endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4 d-flex justify-content-center">

        {{ $payments->links() }}

    </div>

</div>

@endsection