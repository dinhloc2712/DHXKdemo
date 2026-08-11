@extends('layouts.admin')

@section('title', $title)

@section('content')
{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ $title }}</h1>
        <p class="mb-0 text-muted small">{{ $subTitle }}</p>
    </div>
</div>

<div class="tech-card h-100">
    {{-- Card Header --}}
    <div class="tech-header" style="background: linear-gradient(135deg, #4066d5 0%, #2e4bb0 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-industry me-2 bg-white bg-opacity-25 rounded-circle p-2"
                   style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Danh sách Nhà máy
            </h6>

            <form method="GET" action="{{ ($currentType ?? '') === 'xuất khẩu' ? route('admin.factories.export_index') : route('admin.factories.index') }}" class="d-flex align-items-center flex-wrap gap-2">
                {{-- Per Page --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                    <select name="per_page" class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                        <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>

                {{-- Search --}}
                <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3" style="z-index: 5;"></i>
                        <input type="text" name="search" class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                               placeholder="Tìm tên, mã, điện thoại, địa chỉ..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Add Button --}}
                <a href="{{ route('admin.factories.create', ['type' => $currentType ?? 'trong nước']) }}" class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                    <i class="fas fa-plus me-1"></i> Thêm mới
                </a>
            </form>
        </div>
    </div>

    {{-- Bulk Action Form --}}
    <form id="bulk-action-form" action="{{ route('admin.factories.bulk-delete', array_merge(request()->all(), ['factory_type' => $currentType ?? 'trong nước'])) }}" method="POST" class="d-none">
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
                    <button type="button" onclick="bulkDeleteSelected()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold shadow-sm me-1" title="Xóa các mục đã chọn">
                        <i class="fas fa-trash-alt me-1"></i> Xóa đã chọn
                    </button>
                    <button type="button" onclick="bulkDeleteAll()" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" title="Xóa tất cả (đã lọc)">
                        <i class="fas fa-bomb me-1"></i> Xóa tất cả
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 40px;">
                            <input type="checkbox" id="select-all" class="form-check-input">
                        </th>
                        <th style="width: 40px;">#</th>
                        <x-admin.table-header key="name"    label="Tên nhà máy" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header key="partner_code" label="Mã đối tác" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header key="phone"   label="Số điện thoại" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header key="market"  label="Thị trường" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header key="address" label="Địa chỉ" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <th class="text-end pe-4" style="width: 150px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($factories as $factory)
                    <tr>
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input item-checkbox" value="{{ $factory->id }}">
                        </td>
                        <td class="text-muted small">{{ $loop->iteration + ($factories->currentPage() - 1) * $factories->perPage() }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $factory->name }}</div>
                        </td>
                        <td><span class="badge bg-light text-primary border">{{ $factory->partner_code ?? '—' }}</span></td>
                        <td>{{ $factory->phone ?? '—' }}</td>
                        <td>{{ $factory->market ?? '—' }}</td>
                        <td>{{ $factory->address ?? '—' }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.factories.edit', $factory) }}"
                               class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                               style="width:32px;height:32px;" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.factories.destroy', $factory) }}"
                                  method="POST" class="d-inline-block" id="delete-form-{{ $factory->id }}">
                                @csrf @method('DELETE')
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width:32px;height:32px;" title="Xóa"
                                        onclick="confirmDelete({{ $factory->id }}, '{{ addslashes($factory->name) }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <div class="bg-light rounded-circle p-4 mb-3">
                                    <i class="fas fa-industry fa-3x text-secondary"></i>
                                </div>
                                <h6 class="text-muted fw-bold">Chưa có nhà máy nào</h6>
                                <p class="text-muted small mb-2">Thử thay đổi bộ lọc hoặc thêm nhà máy mới.</p>
                                <a href="{{ route('admin.factories.create', ['type' => $currentType ?? 'trong nước']) }}" class="btn btn-success btn-sm rounded-pill px-4">
                                    <i class="fas fa-plus me-1"></i> Thêm nhà máy
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $factories->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(id, name) {
    Swal.fire({
        title: 'Bạn có chắc chắn?',
        html: `Xóa nhà máy <strong>${name}</strong>? Hành động này không thể hoàn tác!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Vâng, xóa!',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@include('admin.partials.bulk_action_js')
@endsection
