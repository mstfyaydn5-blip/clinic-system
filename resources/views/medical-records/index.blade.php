@extends('layouts.app')

@section('content')

<div class="page-title">

    <div>

        <h3>

            <i class="bi bi-journal-medical text-primary"></i>

            إدارة السجلات الطبية

        </h3>

        <p>

            إدارة جميع السجلات الطبية الخاصة بالمرضى

        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('medical-records.create') }}"
           class="btn btn-primary rounded-4">

            <i class="bi bi-plus-circle-fill"></i>

            إضافة سجل طبي

        </a>

        <button
            class="btn btn-light rounded-4 border">

            <i class="bi bi-download"></i>

            تصدير

        </button>

    </div>

</div>

<div class="row mb-4">

    <div class="col-md-3">

        <div class="card-box">

            <div class="card-icon">

                <i class="bi bi-journal-medical"></i>

            </div>

            <div class="card-number">

                {{ $records->total() }}

            </div>

            <div class="card-text">

                إجمالي السجلات

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="card-icon">

                <i class="bi bi-calendar-check"></i>

            </div>

            <div class="card-number">

                {{ \App\Models\MedicalRecord::whereDate('visit_date',today())->count() }}

            </div>

            <div class="card-text">

                سجلات اليوم

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="card-icon">

                <i class="bi bi-people-fill"></i>

            </div>

            <div class="card-number">

                {{ \App\Models\Patient::count() }}

            </div>

            <div class="card-text">

                المرضى

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="card-icon">

                <i class="bi bi-calendar-event"></i>

            </div>

            <div class="card-number">

                {{ \App\Models\Appointment::count() }}

            </div>

            <div class="card-text">

                المواعيد

            </div>

        </div>

    </div>

</div>

<div class="box">

    <form method="GET">

        <div class="row g-3">

            <div class="col-lg-5">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="ابحث باسم المريض أو رقم الملف">

            </div>

            <div class="col-lg-3">

                <input
                    type="date"
                    name="visit_date"
                    value="{{ request('visit_date') }}"
                    class="form-control">

            </div>

            <div class="col-lg-2">

                <button
                    class="btn btn-primary w-100">

                    <i class="bi bi-search"></i>

                    بحث

                </button>

            </div>

            <div class="col-lg-2">

                <a href="{{ route('medical-records.index') }}"
                   class="btn btn-light border w-100">

                    <i class="bi bi-arrow-clockwise"></i>

                    إعادة

                </a>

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

                    <th>تاريخ الزيارة</th>

                    <th>التشخيص</th>

                    <th class="text-center">
                        الإجراءات
                    </th>

                </tr>

            </thead>

            <tbody>
                @forelse($records as $record)

<tr>

    <td>

        {{ $record->id }}

    </td>

    <td>

        <div class="d-flex align-items-center gap-3">

            <div class="avatar">

                {{ mb_substr($record->patient->full_name,0,1) }}

            </div>

            <div>

                <div class="fw-bold">

                    {{ $record->patient->full_name }}

                </div>

                <small class="text-secondary">

                    {{ $record->patient->file_number }}

                </small>

            </div>

        </div>

    </td>

    <td>

        <span class="badge bg-light text-dark">

            {{ \Carbon\Carbon::parse($record->visit_date)->format('Y/m/d') }}

        </span>

    </td>

    <td>

        {{ \Illuminate\Support\Str::limit($record->diagnosis,60) }}

    </td>

    <td>

        <div class="d-flex justify-content-center gap-2">

            <a href="{{ route('medical-records.show',$record) }}"
               class="btn btn-sm btn-outline-primary rounded-circle"
               title="عرض">

                <i class="bi bi-eye-fill"></i>

            </a>

            <a href="{{ route('medical-records.edit',$record) }}"
               class="btn btn-sm btn-outline-warning rounded-circle"
               title="تعديل">

                <i class="bi bi-pencil-fill"></i>

            </a>

            <form
                action="{{ route('medical-records.destroy',$record) }}"
                method="POST"
                onsubmit="return confirm('هل أنت متأكد من حذف السجل الطبي؟')">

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

    <td colspan="5" class="text-center py-5">

        <i class="bi bi-journal-x display-4 text-secondary"></i>

        <br><br>

        لا توجد سجلات طبية حالياً

    </td>

</tr>

@endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4 d-flex justify-content-center">

        {{ $records->links() }}

    </div>

</div>

@endsection