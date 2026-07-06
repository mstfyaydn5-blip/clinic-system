@extends('layouts.app')

@section('content')

<div class="page-title mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h3>
            <i class="bi bi-gear-fill text-primary"></i>
            الإعدادات
        </h3>
        <p class="text-secondary mb-0">
            إعدادات العيادة العامة
        </p>
    </div>
</div>

<div class="box">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">

            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-hospital"></i>
                    اسم العيادة
                </label>

                <input
                    type="text"
                    name="clinic_name"
                    class="form-control"
                    value="{{ old('clinic_name', $settings->clinic_name ?? '') }}"
                >
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-telephone-fill"></i>
                    رقم الهاتف
                </label>

                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone', $settings->phone ?? '') }}"
                >
            </div>

            <div class="col-12">
                <label class="form-label">
                    <i class="bi bi-geo-alt-fill"></i>
                    العنوان
                </label>

                <input
                    type="text"
                    name="address"
                    class="form-control"
                    value="{{ old('address', $settings->address ?? '') }}"
                >
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-image-fill"></i>
                    شعار العيادة
                </label>

                <input
                    type="file"
                    name="logo"
                    class="form-control"
                >
            </div>

            <div class="col-md-6 text-center">

                @if(!empty($settings->logo))
                    <img
                        src="{{ asset($settings->logo) }}"
                        class="img-thumbnail rounded"
                        width="140"
                    >
                @else
                    <div class="border rounded p-4 text-secondary">
                        لا يوجد شعار
                    </div>
                @endif

            </div>

        </div>

        <hr class="my-4">

        <div class="text-end">
            <button class="btn btn-primary px-4 rounded-3">
                <i class="bi bi-save-fill"></i>
                حفظ الإعدادات
            </button>
        </div>

    </form>

</div>

@endsection