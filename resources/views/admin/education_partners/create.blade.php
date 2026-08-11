@extends('layouts.admin')

@section('title', 'Thêm Đối tác Đào tạo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Thêm Đối tác Đào tạo</h1>
        <p class="text-muted small mb-0">Điền thông tin trường / đối tác hợp tác mới</p>
    </div>
    <a href="{{ route('admin.education-partners.index') }}" class="btn btn-tech-outline">
        <i class="fas fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

<form action="{{ route('admin.education-partners.store') }}" method="POST">
    @csrf
    @include('admin.education_partners._form', ['partner' => null])
</form>
@endsection
