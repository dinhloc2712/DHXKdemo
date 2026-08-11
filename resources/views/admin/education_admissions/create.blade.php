@extends('layouts.admin')

@section('title', 'Thêm Đợt Tuyển Sinh')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Thêm Đợt Tuyển Sinh</h1>
        <p class="text-muted small mb-0">Tạo kỳ nhập học mới</p>
    </div>
    <a href="{{ route('admin.admissions.index') }}" class="btn btn-tech-outline">
        <i class="fas fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

<form action="{{ route('admin.admissions.store') }}" method="POST">
    @csrf
    @include('admin.education_admissions._form')
</form>
@endsection
