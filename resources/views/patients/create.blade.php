@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <h4 class="mb-0">
            <i class="bi bi-person-plus-fill text-primary"></i>
            إضافة مريض
        </h4>

        <a href="{{ route('patients.index') }}" class="btn btn-light border rounded-3">
            <i class="bi bi-arrow-left"></i>
            رجوع
        </a>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('patients.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">رقم الملف</label>
                    <input class="form-control" name="file_number" value="{{ old('file_number') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">الاسم الكامل</label>
                    <input class="form-control" name="full_name" value="{{ old('full_name') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">الجنس</label>
                    <select class="form-select" name="gender">
                        <option value="Male">ذكر</option>
                        <option value="Female">أنثى</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">تاريخ الميلاد</label>
                    <input type="date" class="form-control" name="date_of_birth" value="{{ old('date_of_birth') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">فصيلة الدم</label>
                    <select class="form-select" name="blood_group">
                        <option value="">اختر</option>
                        @foreach(['O+','O-','A+','A-','B+','B-','AB+','AB-'] as $bg)
                            <option value="{{ $bg }}">{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">الهاتف</label>
                    <input class="form-control" name="phone" value="{{ old('phone') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">العنوان</label>
                    <input class="form-control" name="address" value="{{ old('address') }}">
                </div>

                <div class="col-md-12">
                    <label class="form-label">الحالة</label>
                    <select class="form-select" name="status">
                        <option value="active">نشط</option>
                        <option value="inactive">غير نشط</option>
                        <option value="archived">مؤرشف</option>
                    </select>
                </div>

            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">

                <button type="reset" class="btn btn-light border rounded-3">
                    إعادة تعيين
                </button>

                <button type="submit" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-check-circle"></i>
                    حفظ المريض
                </button>

            </div>

        </form>

    </div>
</div>

@endsection