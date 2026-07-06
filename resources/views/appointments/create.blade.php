@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white border-0">

        <h4>
            <i class="bi bi-plus-circle text-success"></i>
            إضافة موعد جديد
        </h4>

    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('appointments.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">المريض</label>

                    <select name="patient_id" class="form-select">
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">التاريخ</label>
                    <input type="date" name="appointment_date" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">الوقت</label>
                    <input
    type="text"
    name="appointment_time"
    class="form-control"
    placeholder="مثال: 09:30"
    value="{{ old('appointment_time') }}"
>
                </div>

                <div class="col-md-12">
                    <label class="form-label">السبب</label>
                    <input type="text" name="reason" class="form-control" placeholder="سبب الموعد">
                </div>

            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">

                <button type="reset" class="btn btn-light border rounded-3">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    إعادة
                </button>

                <button type="submit" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-check-circle"></i>
                    حفظ الموعد
                </button>

            </div>

        </form>

    </div>

</div>

@endsection