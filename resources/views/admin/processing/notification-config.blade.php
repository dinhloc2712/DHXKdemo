@extends('layouts.admin')

@section('title', 'Cấu hình phòng ban nhận thông báo')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Cấu hình Phòng ban nhận thông báo</h1>
            <p class="mb-0 text-muted small">Thiết lập các phòng ban sẽ nhận thông báo khi khởi tạo hồ sơ học viên mới</p>
        </div>
        <a href="{{ route('admin.processing.index') }}" class="btn btn-back rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i>Quay lại danh sách
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="tech-card h-100 mb-4">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-bell me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách phòng ban nhận thông báo
                </h6>
            </div>
        </div>

        <div class="card-body p-4">
            <p class="text-muted small mb-4">
                Chọn các phòng ban hệ thống sẽ gửi thông báo đến khi có hồ sơ học viên mới được thêm vào.
                Thông báo sẽ tự động được gửi tới <strong>cấp quản lý cao nhất</strong> (được xác định dựa trên sơ đồ báo cáo đệ quy) của phòng ban đó.
            </p>

            <form action="{{ route('admin.processing.notification-config.save') }}" method="POST">
                @csrf

                <div class="row g-3">
                    @forelse($departments as $dept)
                        <div class="col-md-6 col-lg-4">
                            <div class="border rounded p-3 bg-light d-flex align-items-start gap-3 h-100 shadow-sm">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="checkbox" name="notification_departments[]" 
                                        id="dept_{{ $dept->id }}" value="{{ $dept->id }}" 
                                        {{ in_array($dept->id, $selectedDeptIds) ? 'checked' : '' }}
                                        style="transform: scale(1.25); cursor: pointer;">
                                </div>
                                <div style="cursor: pointer;" onclick="const chk = document.getElementById('dept_{{ $dept->id }}'); chk.checked = !chk.checked;">
                                    <label class="form-check-label fw-bold text-dark d-block mb-1" style="cursor: pointer;" onclick="event.stopPropagation();">
                                        {{ $dept->name }}
                                    </label>
                                    <span class="small text-muted d-block">
                                        <i class="fas fa-user-tie me-1"></i>Quản lý trực tiếp: 
                                        <strong>{{ $dept->manager?->name ?? 'Chưa thiết lập' }}</strong>
                                    </span>
                                    @if($dept->code)
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary mt-2">{{ $dept->code }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning text-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>Không tìm thấy phòng ban nào đang hoạt động.
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="text-end mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">
                        <i class="fas fa-save me-2"></i> Lưu Cấu hình Nhận Thông báo
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
