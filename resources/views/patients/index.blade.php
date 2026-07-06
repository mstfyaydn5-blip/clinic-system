@extends('layouts.app')

@section('content')

<div class="page-title">

<div>

<h3>

<i class="bi bi-people-fill text-primary"></i>

إدارة المرضى

</h3>

<p>

إدارة جميع بيانات المرضى داخل النظام

</p>

</div>

<div class="d-flex gap-2">

<a href="{{ route('patients.create') }}" class="btn btn-primary rounded-4">

<i class="bi bi-person-plus-fill"></i>

إضافة مريض

</a>

<button class="btn btn-light rounded-4 border">

<i class="bi bi-download"></i>

تصدير

</button>

</div>

</div>

<div class="row mb-4">

<div class="col-md-3">

<div class="card-box">

<div class="card-icon">

<i class="bi bi-people-fill"></i>

</div>

<div class="card-number">

{{ $patients->total() }}

</div>

<div class="card-text">

إجمالي المرضى

</div>

</div>

</div>

<div class="col-md-3">

<div class="card-box">

<div class="card-icon">

<i class="bi bi-person-check-fill"></i>

</div>

<div class="card-number">

{{ \App\Models\Patient::where('status','active')->count() }}

</div>

<div class="card-text">

المرضى النشطون

</div>

</div>

</div>

<div class="col-md-3">

<div class="card-box">

<div class="card-icon">

<i class="bi bi-person-x-fill"></i>

</div>

<div class="card-number">

{{ \App\Models\Patient::where('status','inactive')->count() }}

</div>

<div class="card-text">

غير النشطين

</div>

</div>

</div>

<div class="col-md-3">

<div class="card-box">

<div class="card-icon">

<i class="bi bi-archive-fill"></i>

</div>

<div class="card-number">

{{ \App\Models\Patient::where('status','archived')->count() }}

</div>

<div class="card-text">

المؤرشفون

</div>

</div>

</div>

</div>

<div class="box">

<form method="GET">

<div class="row g-3">

<div class="col-lg-4">

<input
name="search"
value="{{ request('search') }}"
class="form-control"
placeholder="ابحث بالاسم أو رقم الملف أو الهاتف">

</div>

<div class="col-lg-3">

<select
name="status"
class="form-select">

<option value="">كل الحالات</option>

<option value="active">نشط</option>

<option value="inactive">غير نشط</option>

<option value="archived">مؤرشف</option>

</select>

</div>

<div class="col-lg-3">

<select
name="blood_group"
class="form-select">

<option value="">كل الفصائل</option>

<option>O+</option>
<option>O-</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>AB+</option>
<option>AB-</option>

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

<th width="70">#</th>

<th>رقم الملف</th>

<th>اسم المريض</th>

<th>العمر</th>

<th>الجنس</th>

<th>الهاتف</th>

<th>فصيلة الدم</th>

<th>الحالة</th>

<th class="text-center" width="170">الإجراءات</th>

</tr>

</thead>

<tbody>

@forelse($patients as $patient)

<tr>

<td>{{ $patient->id }}</td>

<td>

<span class="badge bg-light text-dark">

{{ $patient->file_number }}

</span>

</td>

<td>

<div class="d-flex align-items-center gap-3">

<div class="avatar">

{{ mb_substr($patient->full_name,0,1) }}

</div>

<div>

<div class="fw-bold">

{{ $patient->full_name }}

</div>

<small class="text-secondary">

{{ $patient->created_at->format('Y/m/d') }}

</small>

</div>

</div>

</td>

<td>

{{ \Carbon\Carbon::parse($patient->date_of_birth)->age }}

سنة

</td>

<td>

@if($patient->gender=='Male')

ذكر

@else

أنثى

@endif

</td>

<td>

{{ $patient->phone ?? '--' }}

</td>

<td>

{{ $patient->blood_group ?? '--' }}

</td>

<td>

@if($patient->status=='active')

<span class="badge bg-success">

نشط

</span>

@elseif($patient->status=='inactive')

<span class="badge bg-warning text-dark">

غير نشط

</span>

@else

<span class="badge bg-secondary">

مؤرشف

</span>

@endif

</td>

<td>

<div class="d-flex justify-content-center gap-2">

<a href="{{ route('patients.show',$patient) }}"
class="btn btn-sm btn-outline-primary rounded-circle"
title="عرض">

<i class="bi bi-eye-fill"></i>

</a>

<a href="{{ route('patients.edit',$patient) }}"
class="btn btn-sm btn-outline-warning rounded-circle"
title="تعديل">

<i class="bi bi-pencil-fill"></i>

</a>

<form
action="{{ route('patients.destroy',$patient) }}"
method="POST"
onsubmit="return confirm('هل أنت متأكد من حذف المريض؟')">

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

<td colspan="9" class="text-center py-5">

<i class="bi bi-inbox display-4 text-secondary"></i>

<br><br>

لا يوجد مرضى حالياً

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-4 d-flex justify-content-center">

{{ $patients->links() }}

</div>

</div>

@endsection