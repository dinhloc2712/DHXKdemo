@extends('layouts.admin')

@section('title', 'Tin Tức & Thông Báo')

@section('content')
{{-- Breadcrumb Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Tin tức & Thông báo</h1>
        <p class="mb-0 text-muted small">Danh sách các thông báo của hệ thống</p>
    </div>
</div>

<div class="tech-card h-100 mb-4">
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-bullhorn me-2 bg-white bg-opacity-25 rounded-circle p-2" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Danh sách Thông báo
            </h6>

            <form method="GET" action="{{ route('admin.news.index') }}" class="d-flex align-items-center flex-wrap gap-2">
                {{-- Per Page --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                    <select name="per_page" class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4" style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
                        <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                {{-- Search --}}
                <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3" style="z-index: 5;"></i>
                        <input type="text" name="search" class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2" placeholder="Tìm tiêu đề..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Add Button --}}
                @can('create_news')
                <a href="{{ route('admin.news.create') }}" class="btn btn-success fw-bold px-3 py-2 text-decoration-none d-flex align-items-center rounded-pill shadow-sm text-white">
                    <i class="fas fa-plus me-1"></i> Tạo thông báo
                </a>
                @endcan
            </form>
        </div>
    </div>

    {{-- Bulk Action Form --}}
    <form id="bulk-action-form" action="{{ route('admin.news.bulk-delete', request()->all()) }}" method="POST" class="d-none">
        @csrf
        <input type="hidden" name="bulk_action_type" id="bulk-action-type">
    </form>

    {{-- Bulk Action Toolbar --}}
    <div id="bulk-action-toolbar" class="d-none animate__animated animate__fadeInDown mx-3 mt-3">
        <div class="tech-card border-0 shadow-sm rounded-pill px-4 py-2 bg-white">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary rounded-pill me-3 px-3 py-2"><span id="selected-count">0</span> mục đã chọn</span>
                </div>
                <div>
                    @can('delete_news')
                    <button type="button" onclick="bulkDeleteSelected()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold shadow-sm me-1" title="Xóa các mục đã chọn">
                        <i class="fas fa-trash-alt me-1"></i> Xóa đã chọn
                    </button>
                    <button type="button" onclick="bulkDeleteAll()" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" title="Xóa tất cả (đã lọc)">
                        <i class="fas fa-bomb me-1"></i> Xóa tất cả
                    </button>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 40px;">
                            <input type="checkbox" id="select-all" class="form-check-input">
                        </th>
                        <th style="width: 40%;">Tiêu đề</th>
                        <th>Ngày gửi</th>
                        <th>Người gửi</th>
                        @if(auth()->user()->can('update_news') || auth()->user()->can('delete_news'))
                        <th>Đối tượng</th>
                        @else
                        <th>Trạng thái</th>
                        @endif
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $item)
                    @php
                        $isUnread = !$item->isReadBy(auth()->user());
                    @endphp
                    <tr class="{{ $isUnread ? 'table-light-blue fw-semibold' : '' }}" style="{{ $isUnread ? 'background-color: rgba(78, 115, 223, 0.05);' : '' }}">
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input item-checkbox" value="{{ $item->id }}">
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($isUnread)
                                    <span class="badge bg-primary rounded-circle p-1 animate__animated animate__pulse animate__infinite" style="width: 8px; height: 8px; min-width: 8px; display: inline-block;" title="Chưa đọc"></span>
                                @endif
                                @if($item->is_pinned)
                                    <i class="fas fa-thumbtack text-primary" title="Đã ghim lên đầu"></i>
                                @endif
                                <div class="{{ $isUnread ? 'fw-bold text-primary' : 'text-dark' }}">{{ $item->title }}</div>
                                @if($item->is_pinned)
                                    <span class="badge bg-primary bg-opacity-10 text-primary small fw-normal py-0 px-2" style="font-size: 0.7rem;">Đã ghim</span>
                                @endif
                            </div>
                            @if($item->attachment && is_array($item->attachment) && count($item->attachment) > 0)
                            <small class="text-muted"><i class="fas fa-paperclip"></i> Có đính kèm ({{ count($item->attachment) }})</small>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-sm bg-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    {{ strtoupper(substr($item->creator->name ?? 'S', 0, 1)) }}
                                </div>
                                <span>{{ $item->creator->name ?? 'Hệ thống' }}</span>
                            </div>
                        </td>
                        @if(auth()->user()->can('update_news') || auth()->user()->can('delete_news'))
                        <td>
                            @if($item->recipient_type === 'all')
                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded">Tất cả</span>
                            @elseif($item->recipient_type === 'role')
                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded">Chức vụ ({{ count((array)$item->recipient_ids) }})</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded">Cá nhân ({{ count((array)$item->recipient_ids) }})</span>
                            @endif
                        </td>
                        @else
                        <td>
                            @if($item->isReadBy(auth()->user()))
                                <span class="badge bg-light text-secondary border px-2 py-1 rounded">Đã xem</span>
                            @else
                                <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded">Mới</span>
                            @endif
                        </td>
                        @endif
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.news.show', $item) }}" class="btn btn-sm btn-outline-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                            @can('update_news')
                            <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Chỉnh sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('delete_news')
                            <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="d-inline-block" id="delete-form-{{ $item->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Xóa" onclick="confirmDelete({{ $item->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 text-light"></i>
                            <p class="mb-0">Chưa có thông báo nào.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($news->hasPages())
    <div class="card-footer bg-white border-0 mt-2">
        {{ $news->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Bạn có chắc chắn?',
            text: "Tin tức này sẽ bị xóa và không thể khôi phục!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Vâng, xóa nó!',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@include('admin.partials.bulk_action_js')
@endsection
