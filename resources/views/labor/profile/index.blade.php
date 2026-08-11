@extends('layouts.labor')

@section('title', 'Hồ sơ cá nhân')

@section('content')
    <div class="container-fluid p-4">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold text-primary">
                            <i class="fas fa-user me-2"></i>Hồ sơ cá nhân
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($worker)
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted">Họ tên</label>
                                    <div class="form-control bg-light">{{ $worker->name ?? '-' }}</div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted">Số điện thoại</label>
                                    <div class="form-control bg-light">{{ $worker->phone ?? '-' }}</div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted">Email</label>
                                    <div class="form-control bg-light">{{ $worker->email ?? '-' }}</div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted">Giới tính</label>
                                    <div class="form-control bg-light">{{ $worker->gender ?? '-' }}</div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted">Số căn cước công dân</label>
                                    <div class="form-control bg-light">{{ $worker->phone ?? '-' }}</div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold text-muted">Ngày nhận việc</label>
                                    <div class="form-control bg-light">{{ $worker->onboarding_date ? $worker->onboarding_date->format('d/m/Y') : '-' }}</div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('labor.profile.edit') }}" class="btn btn-primary rounded-pill px-4">
                                    <i class="fas fa-edit me-2"></i>Chỉnh sửa
                                </a>
                            </div>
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
