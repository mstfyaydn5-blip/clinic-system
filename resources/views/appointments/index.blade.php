@extends('layouts.app')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            <i class="bi bi-calendar-event text-primary"></i>
            إدارة المواعيد
        </h4>

        <a href="{{ route('appointments.create') }}" class="btn btn-primary rounded-3">
            <i class="bi bi-plus-circle"></i>
            إضافة موعد
        </a>

    </div>

    <div class="card-body">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>المريض</th>
                    <th>التاريخ</th>
                    <th>الوقت</th>
                    <th>الحالة</th>
                    <th class="text-center">الإجراءات</th>
                </tr>
            </thead>

            <tbody>

                @foreach($appointments as $app)

                <tr>

                    <td>{{ $app->id }}</td>

                    <td>
                        <i class="bi bi-person-circle text-primary"></i>
                        {{ $app->patient->full_name ?? '' }}
                    </td>

                    <td>
                        <span class="badge bg-light text-dark">
                            {{ $app->appointment_date }}
                        </span>
                    </td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ $app->appointment_time }}
                        </span>
                    </td>

                    <td>
                        @if($app->status == 'scheduled')
                            <span class="badge bg-primary">
                                <i class="bi bi-clock"></i> مجدول
                            </span>

                        @elseif($app->status == 'completed')
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> مكتمل
                            </span>

                        @else
                            <span class="badge bg-danger">
                                <i class="bi bi-x-circle"></i> ملغي
                            </span>
                        @endif
                    </td>

                    <td class="text-center">

                        <a href="{{ route('appointments.show',$app->id) }}"
                           class="btn btn-sm btn-outline-primary rounded-circle">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ route('appointments.edit',$app->id) }}"
                           class="btn btn-sm btn-outline-warning rounded-circle">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('appointments.destroy',$app->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('تأكيد الحذف؟')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger rounded-circle">
                                <i class="bi bi-trash"></i>
                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection