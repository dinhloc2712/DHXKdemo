@extends('layouts.admin')

@section('title', 'Chỉnh sửa phòng KTX')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Chỉnh sửa phòng KTX</h1>
            <p class="mb-0 text-muted small">Cập nhật thông tin phòng {{ $dormitory->room_number }}</p>
        </div>
        <a href="{{ route('admin.dormitories.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.dormitories.update', $dormitory) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.dormitories._form')
    </form>
@endsection
