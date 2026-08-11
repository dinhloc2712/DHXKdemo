@extends('layouts.admin')

@section('title', 'Thêm phòng KTX mới')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Thêm phòng KTX mới</h1>
            <p class="mb-0 text-muted small">Tạo phòng mới trong hệ thống ký túc xá</p>
        </div>
        <a href="{{ route('admin.dormitories.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.dormitories.store') }}" method="POST">
        @csrf
        @include('admin.dormitories._form')
    </form>
@endsection
