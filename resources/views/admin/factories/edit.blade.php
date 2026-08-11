@extends('layouts.admin')

@section('title', 'Chỉnh sửa nhà máy')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Chỉnh sửa nhà máy</h1>
        <p class="mb-0 text-muted small">Cập nhật thông tin nhà máy đối tác</p>
    </div>
    <a href="{{ ($factory->type ?? '') === 'xuất khẩu' ? route('admin.factories.export_index') : route('admin.factories.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
        <i class="fas fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #4066d5 0%, #2e4bb0 100%); padding: 20px 25px;">
        <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
            <i class="fas fa-industry me-2 bg-white bg-opacity-25 rounded-circle p-2"
               style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
            Thông tin nhà máy: {{ $factory->name }}
        </h6>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('admin.factories.update', $factory) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-bold">Tên nhà máy <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $factory->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="partner_code" class="form-label fw-bold">Mã đối tác</label>
                    <input type="text" class="form-control @error('partner_code') is-invalid @enderror" id="partner_code" name="partner_code" value="{{ old('partner_code', $factory->partner_code) }}">
                    @error('partner_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label fw-bold">Số điện thoại</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $factory->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="market" class="form-label fw-bold">Thị trường</label>
                    <input type="text" class="form-control @error('market') is-invalid @enderror" id="market" name="market" value="{{ old('market', $factory->market) }}">
                    @error('market')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <input type="hidden" name="type" value="{{ $factory->type }}">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label fw-bold">Địa chỉ</label>
                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address', $factory->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold">
                    <i class="fas fa-save me-1"></i> Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
