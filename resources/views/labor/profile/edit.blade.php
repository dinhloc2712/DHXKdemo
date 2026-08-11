@extends('layouts.labor')

@section('title', 'Chỉnh sửa hồ sơ')

@section('content')
    <div class="container-fluid p-4">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold text-primary">
                            <i class="fas fa-edit me-2"></i>Chỉnh sửa hồ sơ cá nhân
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($worker)
                            <form action="{{ route('labor.profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold text-muted">Họ tên</label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name', $worker->name) }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold text-muted">Số điện thoại</label>
                                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $worker->phone) }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold text-muted">Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $worker->email) }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold text-muted">Giới tính</label>
                                        <select name="gender" class="form-select" required>
                                            <option value="">-- Chọn giới tính --</option>
                                            <option value="Nam" {{ old('gender', $worker->gender) == 'Nam' ? 'selected' : '' }}>Nam</option>
                                            <option value="Nữ" {{ old('gender', $worker->gender) == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                            <option value="Khác" {{ old('gender', $worker->gender) == 'Khác' ? 'selected' : '' }}>Khác</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold text-muted">Số căn cước công dân</label>
                                        <input type="text" name="cccd" class="form-control" value="{{ old('cccd', $worker->phone) }}" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold text-muted">Ngày nhận việc</label>
                                        <input type="date" name="onboarding_date" class="form-control" value="{{ old('onboarding_date', $worker->onboarding_date ? $worker->onboarding_date->format('Y-m-d') : '') }}">
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                                        <i class="fas fa-save me-2"></i>Lưu thay đổi
                                    </button>
                                    <a href="{{ route('labor.profile') }}" class="btn btn-secondary rounded-pill px-4">
                                        <i class="fas fa-times me-2"></i>Hủy
                                    </a>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-warning">
                                Không tìm thấy thông tin hồ sơ.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
