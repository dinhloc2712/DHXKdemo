@extends('layouts.admin')

@section('title', 'Chỉnh sửa phòng ban')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Chỉnh sửa phòng ban</h1>
            <p class="mb-0 text-muted small">{{ $department->name }}</p>
        </div>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.departments.update', $department) }}" method="POST">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-lg-8">
                <div class="tech-card mb-4">
                    <div class="tech-header"
                        style="background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%); padding: 16px 20px;">
                        <h6 class="mb-0 fw-bold text-white"><i class="fas fa-sitemap me-2"></i> Thông tin phòng ban</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold small text-uppercase text-muted">Tên phòng ban <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $department->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-uppercase text-muted">Mã phòng ban</label>
                                <input type="text" name="code"
                                    class="form-control @error('code') is-invalid @enderror"
                                    value="{{ old('code', $department->code) }}">
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold small text-uppercase text-muted">Chi nhánh</label>
                                <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                    <option value="">-- Không thuộc chi nhánh --</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('branch_id', $department->branch_id) == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                        value="1" {{ old('is_active', $department->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="is_active">Đang hoạt động</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase text-muted">Trưởng phòng</label>
                                <select name="manager_id" id="manager_select"
                                    class="form-select @error('manager_id') is-invalid @enderror">
                                    <option value="">— Chưa chọn —</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('manager_id', $department->manager_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @error('manager_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase text-muted">Ghi chú</label>
                                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $department->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="tech-card mb-4">
                    <div class="card-body p-4">
                        <button type="submit" class="btn btn-primary fw-bold w-100 mb-2">
                            <i class="fas fa-save me-1"></i> Cập nhật phòng ban
                        </button>
                        <a href="{{ route('admin.departments.index') }}" class="btn btn-light w-100">Hủy bỏ</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new TomSelect('#manager_select', {
                allowEmptyOption: true,
                placeholder: '— Chưa chọn —',
                maxItems: 1,
            });
        });
    </script>
@endsection
