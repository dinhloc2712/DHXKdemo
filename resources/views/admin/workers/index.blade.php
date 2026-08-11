@extends('layouts.admin')

@section('title', 'Quản lý Lao động')

@section('content')
    {{-- Breadcrumb Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Lao động</h1>
            <p class="mb-0 text-muted small">Danh sách hồ sơ lao động và thông tin ứng viên</p>
        </div>
    </div>

    {{-- Quick Filter: Status --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        @php
            $statuses = ['Đang làm', 'Đã nghỉ'];
        @endphp

        {{-- Status Filters --}}
        <div class="d-flex flex-wrap gap-2 align-items-center me-4">
            <span class="text-muted small fw-bold me-1">Trạng thái:</span>
            <a href="{{ route('admin.workers.index', request()->except('status', 'page')) }}"
                class="btn {{ !request('status') ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition: all 0.2s;">
                Tất cả
            </a>
            @foreach ($statuses as $st)
                <a href="{{ route('admin.workers.index', array_merge(request()->query(), ['status' => $st, 'page' => 1])) }}"
                    class="btn {{ request('status') == $st ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                    style="transition: all 0.2s;">
                    {{ $st }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-users-cog me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Lao động
                </h6>

                <form method="GET" action="{{ route('admin.workers.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif

                    {{-- Per Page --}}
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                        <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                        <select name="per_page"
                            class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                            <option value="20" {{ request('per_page', 15) == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>

                    {{-- Search --}}
                    <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                style="z-index: 5;"></i>
                            <input type="text" name="search"
                                class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tên, CCCD, SĐT..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Export Button --}}
                    <a href="{{ route('admin.workers.export', request()->query()) }}" 
                       class="btn btn-light rounded-pill px-3 py-2 fw-bold shadow-sm d-flex align-items-center ms-2 text-success">
                        <i class="fas fa-file-excel me-2"></i> Xuất Excel
                    </a>
                </form>
            </div>
        </div>

        {{-- Bulk Action Form --}}
        <form id="bulk-action-form" action="{{ route('admin.workers.bulk-delete', request()->all()) }}" method="POST" class="d-none">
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
                        @can('delete_worker')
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
                            <th style="width: 60px;">ID</th>
                            <x-admin.table-header key="name" label="Họ tên" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="phone" label="Liên hệ" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th style="min-width:180px;">Chiến dịch</th>
                            <x-admin.table-header key="onboarding_date" label="Ngày nhận việc" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="market" label="Thị trường" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="status" label="Trạng thái" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th style="min-width:150px;">Thời gian tính phí</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($workers as $worker)
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" class="form-check-input item-checkbox" value="{{ $worker->id }}">
                                </td>
                                <td class="fw-bold text-muted">#{{ $worker->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $worker->name }}</div>
                                    <small class="text-muted"><i
                                            class="fas {{ $worker->gender == 'nam' ? 'fa-male text-primary' : ($worker->gender == 'nữ' ? 'fa-female text-danger' : 'fa-user text-secondary') }} me-1"></i>{{ ucfirst($worker->gender ?? 'Khác') }}</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark"><i
                                            class="fas fa-phone-alt text-success me-1"></i> {{ $worker->phone ?: '—' }}
                                    </div>
                                    <div class="small mt-1 text-muted"><i class="fas fa-id-card me-1"></i>
                                        {{ $worker->id_card ?: '—' }}</div>
                                </td>
                                <td>
                                    @if ($worker->jobPosting)
                                        <div class="small fw-bold text-primary text-wrap" style="max-width:200px;"><i
                                                class="fas fa-briefcase me-1"></i>{{ $worker->jobPosting->name }}</div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($worker->onboarding_date)
                                        <div class="small fw-bold text-info"><i
                                                class="fas fa-calendar-check me-1"></i>{{ \Carbon\Carbon::parse($worker->onboarding_date)->format('d/m/Y') }}</div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $worker->market ?: '—' }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $badges = [
                                            'Đang làm' => 'bg-success bg-opacity-10 text-success',
                                            'Đã nghỉ' => 'bg-danger bg-opacity-10 text-danger',
                                            'Từ chối' => 'bg-secondary bg-opacity-10 text-secondary',
                                            'Đang chờ xử lý' => 'bg-warning bg-opacity-10 text-warning',
                                        ];
                                        $badgeClass = $badges[$worker->status] ?? 'bg-info bg-opacity-10 text-info';
                                    @endphp
                                    <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 fw-bold"
                                        style="font-size: 0.75rem;">{{ $worker->status }}</span>
                                </td>
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $worker->charge_time ?: '—' }}
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        @can('update_worker')
                                            <a href="{{ route('admin.workers.edit', $worker) }}"
                                                class="btn btn-sm btn-light border text-primary rounded-pill shadow-sm view-hover transition-all"
                                                title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan

                                        @can('delete_worker')
                                            <form action="{{ route('admin.workers.destroy', $worker) }}" method="POST"
                                                class="d-inline-block"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa hồ sơ này?');">
                                                @csrf @method('DELETE')
                                                <button
                                                    class="btn btn-sm btn-light border text-danger rounded-pill shadow-sm view-hover transition-all"
                                                    title="Xóa">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <i class="fas fa-user-slash fs-1 text-muted mb-3 opacity-50"></i>
                                        <h6 class="fw-bold text-dark">Chưa có hồ sơ lao động</h6>
                                        <p class="text-muted small mb-3">Hiện chưa có lao động nào phù hợp với bộ lọc tìm
                                            kiếm của bạn.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($workers->hasPages())
                <div class="px-4 py-3 border-top bg-light">
                    {{ $workers->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <style>
        .table-modern {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-modern thead th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem;
            border-bottom: 2px solid #e9ecef;
            border-top: none;
            white-space: nowrap;
        }

        .table-modern tbody tr {
            transition: all 0.2s ease;
        }

        .table-modern tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
        }

        .table-modern tbody tr:hover {
            background-color: #f1f3fc;
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        .view-hover:hover {
            transform: translateY(-2px);
        }
    </style>
@endsection

@section('scripts')
    @include('admin.partials.bulk_action_js')
@endsection

