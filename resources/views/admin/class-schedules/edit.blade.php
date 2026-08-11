@extends('layouts.admin')

@section('title', 'Sửa Lịch Khai Giảng')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <a href="{{ route('admin.class-schedules.index') }}"
                class="text-muted small text-decoration-none mb-1 d-inline-block">
                <i class="fas fa-chevron-left me-1"></i> Danh sách lịch
            </a>
            <h1 class="h3 mb-1 fw-bold text-dark">Sửa Lịch Khai Giảng</h1>
        </div>
    </div>

    <form action="{{ route('admin.class-schedules.update', $classSchedule) }}" method="POST">
        @csrf @method('PUT')
        @include('admin.class-schedules._form', ['classSchedule' => $classSchedule])
    </form>

@endsection
