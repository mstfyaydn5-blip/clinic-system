@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            <i class="bi bi-person-vcard text-primary"></i>
            ملف المريض
        </h4>

        <a href="{{ route('patients.index') }}" class="btn btn-light border rounded-3">
            <i class="bi bi-arrow-left"></i>
            رجوع
        </a>

    </div>

    <div class="card-body">

        <div class="row g-4">

            {{-- LEFT SIDE --}}
            <div class="col-md-4 text-center">

                <div class="bg-light rounded-4 p-4">

                    <div class="display-5 fw-bold text-primary">
                        {{ mb_substr($patient->full_name, 0, 1) }}
                    </div>

                    <h4 class="mt-2">{{ $patient->full_name }}</h4>

                    <p class="text-muted mb-2">
                        #{{ $patient->file_number }}
                    </p>

                    <span class="badge bg-{{ $patient->status=='active' ? 'success' : ($patient->status=='inactive' ? 'warning text-dark' : 'secondary') }}">
                        {{ $patient->status }}
                    </span>

                </div>

            </div>

            {{-- RIGHT SIDE --}}
            <div class="col-md-8">

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted">الجنس</small>
                            <div class="fw-bold">
                                {{ $patient->gender ?? '--' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted">العمر</small>
                            <div class="fw-bold">
                                {{ $patient->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->age.' سنة' : '--' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted">الهاتف</small>
                            <div class="fw-bold">
                                {{ $patient->phone ?? '--' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted">فصيلة الدم</small>
                            <div class="fw-bold">
                                {{ $patient->blood_group ?? '--' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted">العنوان</small>
                            <div class="fw-bold">
                                {{ $patient->address ?? '--' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted">تاريخ التسجيل</small>
                            <div class="fw-bold">
                                {{ $patient->created_at->format('Y-m-d') }}
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection