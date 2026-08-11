@extends('layouts.admin')

@section('title', 'Chỉnh sửa Đợt Tuyển Sinh')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Chỉnh sửa Đợt Tuyển Sinh</h1>
        <p class="text-muted small mb-0">
            {{ $admission->market }} &nbsp;—&nbsp;{{ $admission->program_type }}
        </p>
    </div>
    <a href="{{ route('admin.admissions.index') }}" class="btn btn-tech-outline">
        <i class="fas fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

<form action="{{ route('admin.admissions.update', $admission) }}" method="POST">
    @csrf @method('PUT')
    @include('admin.education_admissions._form', ['admission' => $admission])
</form>
@endsection
