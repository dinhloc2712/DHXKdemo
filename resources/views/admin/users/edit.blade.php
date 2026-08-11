@extends('layouts.admin')

@section('title', 'Chỉnh sửa tài khoản')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Chỉnh sửa tài khoản</h1>
            <p class="text-muted small mb-0">Cập nhật thông tin của: <strong>{{ $user->name }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            @can('view_media')
                <a href="{{ route('admin.media.index', ['folder' => 'user_documents/' . $user->id]) }}"
                    class="btn btn-tech-secondary">
                    <i class="fas fa-id-card me-1"></i> Giấy tờ
                </a>
            @endcan
            <a href="{{ route('admin.users.index') }}" class="btn btn-tech-outline">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.users._form')
    </form>
@endsection
