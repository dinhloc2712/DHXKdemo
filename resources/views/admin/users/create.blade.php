@extends('layouts.admin')

@section('title', 'Thêm mới tài khoản')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Thêm mới tài khoản</h1>
            <p class="text-muted small mb-0">Tạo tài khoản người dùng mới trong hệ thống</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-tech-outline">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.users._form')
    </form>
@endsection
