@extends('layouts.admin')

@section('title', 'Quản lý kho')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Danh sách kho</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Hệ thống</a></li>
                        <li class="breadcrumb-item active">Quản lý kho</li>
                    </ol>
                </nav>
            </div>
            <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createWarehouseModal">
                <i class="fas fa-plus me-2"></i> Thêm kho mới
            </button>
        </div>

        <div class="row">
            @forelse($warehouses as $warehouse)
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden hover-shadow transition">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3">
                                    <i class="fas fa-warehouse fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">{{ $warehouse->name }}</h5>
                                    <span class="badge bg-light text-muted fw-normal">{{ $warehouse->records_count }} phiếu</span>
                                </div>
                            </div>
                            <p class="text-muted small mb-4">
                                {{ $warehouse->item_name ?: 'Chưa cấu hình loại hàng hóa' }}
                            </p>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.warehouses.show', $warehouse) }}" class="btn btn-outline-primary border-2 fw-bold rounded-pill flex-grow-1">
                                    Xem chi tiết <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                                <form action="{{ route('admin.warehouses.destroy', $warehouse) }}" method="POST" onsubmit="return confirm('Xóa kho này sẽ mất vĩnh viễn toàn bộ lịch sử nhập xuất? Bạn có chắc chắn?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger border-2 rounded-circle" title="Xóa kho">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                        <img src="{{ asset('img/empty-state.png') }}" alt="Empty" style="width: 150px; opacity: 0.5;">
                        <h5 class="mt-4 text-muted">Chưa có kho nào được tạo</h5>
                        <p class="text-muted small">Bắt đầu bằng cách thêm một kho mới để quản lý hàng hóa.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Create Warehouse Modal -->
    <div class="modal fade" id="createWarehouseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Thông tin kho mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.warehouses.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Tên kho <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0 p-3 rounded-3" placeholder="Vd: Kho Đồng Phục" required>
                        </div>
                        <p class="text-muted small">Lưu ý: Sau khi tạo, bạn có thể vào trang chi tiết để cấu hình loại hàng hóa và các kích thước (size) tương ứng.</p>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-link link-secondary text-decoration-none" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Tạo kho</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0,0,0,.1) !important;
        }
        .transition {
            transition: all 0.3s ease;
        }
    </style>
@endsection
