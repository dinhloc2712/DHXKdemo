@extends('layouts.admin')

@section('title', 'Chỉnh sửa Đối tác Đào tạo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Chỉnh sửa Đối tác</h1>
        <p class="text-muted small mb-0">{{ $educationPartner->name_vi }}</p>
    </div>
    <a href="{{ route('admin.education-partners.index') }}" class="btn btn-tech-outline">
        <i class="fas fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

<form action="{{ route('admin.education-partners.update', $educationPartner) }}" method="POST">
    @csrf @method('PUT')
    @include('admin.education_partners._form', ['partner' => $educationPartner])
</form>
@endsection
