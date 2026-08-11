@extends('layouts.admin')
@section('title', $title)

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .cursor-grab {
            cursor: grab;
        }

        .cursor-grab:active {
            cursor: grabbing;
        }

        .transition-all {
            transition: all 0.2s;
        }

        .table-modern td {
            vertical-align: middle;
        }

        .text-wrap-truncate {
            white-space: normal;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            max-width: 200px;
        }

        /* Bulk Assign Bar */
        #bulk-assign-bar {
            display: none;
            position: sticky;
            top: 10px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid #e3e6f0;
            border-radius: 50rem;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
            padding: 10px 25px;
            margin-bottom: 20px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .check-item {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .status-select {
            border-radius: 50rem !important;
        }

        .status-select:focus {
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            outline: none;
        }

        .status-select option {
            background-color: #fff !important;
            color: #333 !important;
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ $title }}</h1>
            <p class="mb-0 text-muted small">Quản lý nâng cao cho danh mục {{ $demand }}</p>
        </div>

        {{-- Bulk Action Form --}}
        <form id="bulk-action-form" action="{{ route($routePrefix . '.bulk-delete', request()->all()) }}" method="POST" class="d-none">
            @csrf
            <input type="hidden" name="bulk_action_type" id="bulk-action-type">
        </form>

        <div class="d-flex gap-2 flex-wrap">
            @can('create_worker')
                <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="fas fa-plus me-1"></i> Thêm mới
                </a>
                <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#importModal">
                    <i class="fas fa-file-import me-1"></i> Nhập Excel
                </button>
            @endcan
            <a href="{{ route($routePrefix . '.export', request()->all()) }}"
                class="btn btn-info text-white rounded-pill px-4 fw-bold shadow-sm">
                <i class="fas fa-file-export me-1"></i> Xuất Excel
            </a>
            <a href="{{ route($routePrefix . '.index', ['unassigned' => 1]) }}"
                class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">
                <i class="fas fa-user-plus me-1"></i> Phân công
            </a>
        </div>
    </div>

    {{-- Filters Container --}}
    @php
        $advancedActive = request()->filled([
            'recruiter_id',
            'user_id',
            'created_at_from',
            'created_at_to',
            'interview_time_from',
            'interview_time_to',
            'contact_date_from',
            'contact_date_to',
        ]);
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
        {{-- Quick Filters (Left) --}}
        <div class="d-flex flex-column gap-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => 1]) }}"
                    class="btn btn-sm rounded-pill px-4 fw-bold shadow-sm {{ request('status') == '' ? 'btn-primary text-white' : 'btn-light border bg-white text-muted' }}">
                    Tất cả
                </a>
                @php
                    $quickStatuses = ['Đang chăm sóc', 'khách phát sinh', 'không có nhu cầu nữa', 'đã đăng kí'];
                    $statusLabels = [
                        'Đang chăm sóc' => 'Đang chăm sóc',
                        'khách phát sinh' => 'Khách phát sinh',
                        'không có nhu cầu nữa' => 'Không có nhu cầu',
                        'đã đăng kí' => 'Đã đăng ký',
                    ];
                @endphp
                @foreach ($quickStatuses as $st)
                    <a href="{{ request()->fullUrlWithQuery(['status' => $st, 'page' => 1]) }}"
                        class="btn btn-sm rounded-pill px-3 fw-bold shadow-sm {{ request('status') == $st ? 'btn-primary text-white' : 'btn-light border bg-white text-muted' }}">
                        {{ $statusLabels[$st] }}
                    </a>
                @endforeach
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="text-muted fw-bold small me-2">Đánh giá:</span>
                <a href="{{ request()->fullUrlWithQuery(['evaluation' => null, 'page' => 1]) }}"
                    class="btn btn-sm rounded-pill px-4 fw-bold shadow-sm {{ request('evaluation') == '' ? 'text-dark' : 'btn-light border bg-white text-muted' }}"
                    style="{{ request('evaluation') == '' ? 'background-color: #ffc107;' : '' }}">
                    Tất cả
                </a>
                @php
                    $quickEvaluations = ['Data chất lượng', 'Data không chất lượng', 'Data khác'];
                @endphp
                @foreach ($quickEvaluations as $ev)
                    <a href="{{ request()->fullUrlWithQuery(['evaluation' => $ev, 'page' => 1]) }}"
                        class="btn btn-sm rounded-pill px-3 fw-bold shadow-sm {{ request('evaluation') == $ev ? 'text-dark' : 'btn-light border bg-white text-muted' }}"
                        style="{{ request('evaluation') == $ev ? 'background-color: #ffc107;' : '' }}">
                        {{ $ev }}
                    </a>
                @endforeach
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                <span class="text-muted fw-bold small me-2">Nhu cầu:</span>
                <a href="{{ request()->fullUrlWithQuery(['demand' => null, 'page' => 1]) }}"
                    class="btn btn-sm rounded-pill px-4 fw-bold shadow-sm {{ request('demand') == '' ? 'btn-success text-white' : 'btn-light border bg-white text-muted' }}">
                    Tất cả
                </a>
                @php
                    $quickDemands = ['Du học', 'Xuất khẩu', 'Khóa học'];
                @endphp
                @foreach ($quickDemands as $dm)
                    <a href="{{ request()->fullUrlWithQuery(['demand' => $dm, 'page' => 1]) }}"
                        class="btn btn-sm rounded-pill px-3 fw-bold shadow-sm {{ request('demand') == $dm ? 'btn-success text-white' : 'btn-light border bg-white text-muted' }}">
                        {{ $dm }}
                    </a>
                @endforeach
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                <span class="text-muted fw-bold small me-2">Trường học:</span>
                <a href="{{ request()->fullUrlWithQuery(['school' => null, 'page' => 1]) }}"
                    class="btn btn-sm rounded-pill px-4 fw-bold shadow-sm {{ request('school') == '' ? 'btn-info text-white' : 'btn-light border bg-white text-muted' }}">
                    Tất cả
                </a>
                @foreach ($schools as $sch)
                    <a href="{{ request()->fullUrlWithQuery(['school' => $sch, 'page' => 1]) }}"
                        class="btn btn-sm rounded-pill px-3 fw-bold shadow-sm {{ request('school') == $sch ? 'btn-info text-white' : 'btn-light border bg-white text-muted' }}">
                        {{ $sch }}
                    </a>
                @endforeach
            </div>

            @if (request('school') && count($classes) > 0)
                <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                    <span class="text-muted fw-bold small me-2">Lớp học:</span>
                    <a href="{{ request()->fullUrlWithQuery(['class' => null, 'page' => 1]) }}"
                        class="btn btn-sm rounded-pill px-4 fw-bold shadow-sm {{ request('class') == '' ? 'btn-secondary text-white' : 'btn-light border bg-white text-muted' }}">
                        Tất cả
                    </a>
                    @foreach ($classes as $cl)
                        <a href="{{ request()->fullUrlWithQuery(['class' => $cl, 'page' => 1]) }}"
                            class="btn btn-sm rounded-pill px-3 fw-bold shadow-sm {{ request('class') == $cl ? 'btn-secondary text-white' : 'btn-light border bg-white text-muted' }}">
                            {{ $cl }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Advanced Filter Toggle & Clear Filters (Right) --}}
        <div class="d-flex flex-wrap gap-2 align-items-center">
            @if (request()->except([
                    'page',
                    'status',
                    'evaluation',
                    'source',
                    'school',
                    'demand',
                    'class',
                    'search',
                    'sort_by',
                    'sort_order',
                    'per_page',
                ]))
                <a href="{{ route($routePrefix . '.index', request()->only(['status', 'evaluation', 'source', 'school', 'demand', 'class'])) }}"
                    class="btn btn-link text-danger text-decoration-none small fw-bold">
                    <i class="fas fa-times me-1"></i> Xóa lọc
                </a>
            @endif
            <button type="button"
                class="btn btn-light border text-primary rounded-pill px-4 fw-bold shadow-sm position-relative"
                data-bs-toggle="collapse" data-bs-target="#advancedFilterCollapse">
                <i class="fas fa-filter me-1"></i> Lọc nâng cao
                @if ($advancedActive)
                    <span
                        class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                @endif
            </button>
        </div>
    </div>

    <!-- Advanced Filter Collapse -->
    <div class="collapse mb-4 {{ $advancedActive ? 'show' : '' }}" id="advancedFilterCollapse">
        <div class="card card-body border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <form id="advancedFilterForm" method="GET" action="{{ route($routePrefix . '.index') }}">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                <div class="row g-4">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Nhân viên phụ trách</label>
                        <select name="recruiter_id" class="form-select border-0 bg-light rounded-3 shadow-sm py-2 tomselect-user">
                            <option value="">-- Tất cả --</option>
                            @foreach ($recruiters as $recruiter)
                                <option value="{{ $recruiter->id }}"
                                    {{ request('recruiter_id') == $recruiter->id ? 'selected' : '' }}>
                                    {{ $recruiter->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Người nhập liệu</label>
                        <select name="user_id" class="form-select border-0 bg-light rounded-3 shadow-sm py-2 tomselect-user">
                            <option value="">-- Tất cả --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Chiến dịch</label>
                        <select name="job_posting_id" class="form-select border-0 bg-light rounded-3 shadow-sm py-2">
                            <option value="">-- Tất cả chiến dịch --</option>
                            @foreach ($jobPostings as $jp)
                                <option value="{{ $jp->id }}"
                                    {{ request('job_posting_id') == $jp->id ? 'selected' : '' }}>{{ $jp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Ngày nhập liệu</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <input type="date" name="created_at_from" value="{{ request('created_at_from') }}"
                                class="form-control border-0 bg-light py-2">
                            <span class="input-group-text border-0 bg-light px-3"><i
                                    class="fas fa-long-arrow-alt-right text-muted"></i></span>
                            <input type="date" name="created_at_to" value="{{ request('created_at_to') }}"
                                class="form-control border-0 bg-light py-2">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Ngày liên hệ</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <input type="date" name="contact_date_from" value="{{ request('contact_date_from') }}"
                                class="form-control border-0 bg-light py-2">
                            <span class="input-group-text border-0 bg-light px-3"><i
                                    class="fas fa-long-arrow-alt-right text-muted"></i></span>
                            <input type="date" name="contact_date_to" value="{{ request('contact_date_to') }}"
                                class="form-control border-0 bg-light py-2">
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm py-2">
                        <i class="fas fa-search me-1"></i> Tìm kiếm nâng cao
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header d-flex justify-content-between align-items-center flex-wrap gap-3"
            style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 25px 30px;">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-users me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Danh sách {{ $demand }}
            </h6>
            <form method="GET" action="{{ route($routePrefix . '.index') }}" class="d-flex align-items-center gap-2">
                <div class="bg-white rounded-pill shadow-sm" style="min-width: 250px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"></i>
                        <input type="text" name="search"
                            class="form-control border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                            placeholder="Tên, Email, SĐT..." value="{{ request('search') }}">
                    </div>
                </div>
            </form>
        </div>

        {{-- Bulk Assignment Bar --}}
        @can('bulk_update_worker')
            <div id="bulk-assign-bar" class="animate__animated animate__fadeInDown">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center">
                        <span class="badge bg-primary rounded-pill me-3 px-3 py-2" id="selected-count">0 ứng viên đã
                            chọn</span>

                        @if (isset($subordinates) && count($subordinates) > 0)
                            <i class="fas fa-arrow-right text-muted me-3"></i>
                            <select id="bulk-recruiter-id"
                                class="form-select form-select-sm border shadow-sm rounded-pill px-3" style="width: 250px;">
                                <option value="">-- Phân công cho nhân viên --</option>
                                @foreach ($subordinates as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-grip-lines-vertical text-muted mx-2"></i>
                        @endif

                        @if (isset($jobPostings))
                            <select id="bulk-job-posting-id"
                                class="form-select form-select-sm border shadow-sm rounded-pill px-3" style="width: 200px;">
                                <option value="">-- Chọn Chiến dịch --</option>
                                @foreach ($jobPostings as $jp)
                                    <option value="{{ $jp->id }}">{{ $jp->name }}</option>
                                @endforeach
                            </select>
                        @endif
                        <i class="fas fa-grip-lines-vertical text-muted mx-2"></i>
                        <select id="bulk-demand-id" class="form-select form-select-sm border shadow-sm rounded-pill px-3" style="width: 150px;">
                            <option value="">-- Chọn Nhu cầu --</option>
                            <option value="Việc làm trong nước">Việc làm trong nước</option>
                            <option value="Xuất khẩu">Xuất khẩu</option>
                            <option value="Du học">Du học</option>
                            <option value="Khóa học">Khóa học</option>
                        </select>
                    </div>
                    <div>
                        <button type="button" id="btn-cancel-assign"
                            class="btn btn-sm btn-light border text-muted rounded-pill px-3 me-2">Hủy</button>
                        <button type="button" id="btn-execute-assign"
                            class="btn btn-sm btn-primary rounded-pill px-3 fw-bold shadow-sm me-1"
                            title="Cập nhật nhân viên phụ trách">
                            <i class="fas fa-user-check me-1"></i> Phân công
                        </button>
                        <button type="button" id="btn-execute-demand" class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm me-1" title="Cập nhật nhu cầu">
                            <i class="fas fa-tag me-1"></i> Nhu cầu
                        </button>
                        <button type="button" id="btn-execute-campaign"
                            class="btn btn-sm btn-warning text-white rounded-pill px-3 fw-bold shadow-sm me-1"
                            title="Gán chiến dịch">
                            <i class="fas fa-bullhorn me-1"></i> Gán chiến dịch
                        </button>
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
        @endcan

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0 align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th class="ps-4">
                                <input type="checkbox" id="check-all" class="check-item">
                            </th>
                            <th>STT</th>
                            <x-admin.table-header key="name" label="Khách hàng" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th>Địa chỉ</th>
                            <th>Chiến dịch</th>
                            <th>Trạng thái</th>
                            <th>Nhân viên phụ trách</th>
                            <th>Ngày nhập liệu</th>
                            <th>Ngày liên hệ</th>
                            <th>Người nhập liệu</th>
                            <th>Trường học</th>
                            <th>Nhu cầu</th>
                            <th>Thị trường</th>
                            <th>Đánh giá</th>
                            <th>Mô tả cuộc gọi</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" class="check-item applicant-checkbox"
                                        value="{{ $record->id }}">
                                </td>
                                <td class="ps-4 fw-bold text-muted">
                                    {{ $loop->iteration + ($records->currentPage() - 1) * $records->perPage() }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $record->name }}</div>
                                    @if ($record->phone)
                                        <div class="small text-muted"><i
                                                class="fas fa-phone-alt me-1"></i>{{ $record->phone }}</div>
                                    @endif
                                    @if ($record->email)
                                        <div class="small text-muted"><i
                                                class="fas fa-envelope me-1"></i>{{ $record->email }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="small text-muted text-wrap-truncate">{{ $record->address ?: '—' }}</div>
                                </td>
                                <td>
                                    @can('update_worker')
                                        <select
                                            class="form-select form-select-sm border-0 bg-light inline-update text-primary fw-bold"
                                            data-id="{{ $record->id }}" data-field="job_posting_id"
                                            style="width: auto; max-width: 200px; font-size: 0.75rem;">
                                            <option value="">-- Trống --</option>
                                            @foreach ($jobPostings as $jp)
                                                <option value="{{ $jp->id }}"
                                                    {{ $record->job_posting_id == $jp->id ? 'selected' : '' }}>
                                                    {{ $jp->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        @if ($record->jobPosting)
                                            <div class="small fw-bold text-primary text-wrap-truncate"><i
                                                    class="fas fa-briefcase me-1"></i>{{ $record->jobPosting->name }}</div>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    @endcan
                                </td>
                                <td>
                                    @can('update_worker')
                                        @php
                                            $specStatuses = [
                                                'Đang chăm sóc',
                                                'khách phát sinh',
                                                'không có nhu cầu nữa',
                                                'đã đăng kí',
                                            ];
                                            $badges = [
                                                'Đang chăm sóc' => 'bg-info',
                                                'khách phát sinh' => 'bg-primary',
                                                'không có nhu cầu nữa' => 'bg-danger',
                                                'đã đăng kí' => 'bg-success',
                                            ];
                                            $badgeClass = $badges[$record->status] ?? 'bg-primary';
                                        @endphp
                                        <select
                                            class="form-select form-select-sm border-0 fw-bold inline-update status-select text-white {{ $badgeClass }}"
                                            data-id="{{ $record->id }}" data-field="status"
                                            onchange="this.className = 'form-select form-select-sm border-0 fw-bold inline-update status-select text-white ' + (this.options[this.selectedIndex].getAttribute('data-bg') || 'bg-primary')"
                                            style="width: auto; font-size: 0.7rem; cursor: pointer; appearance: none; -webkit-appearance: none; padding-left: 1rem; padding-right: 1.5rem;">
                                            @foreach ($specStatuses as $st)
                                                <option value="{{ $st }}"
                                                    {{ $record->status == $st ? 'selected' : '' }}
                                                    data-bg="{{ $badges[$st] ?? 'bg-primary' }}">
                                                    {{ $st }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        @php
                                            $badges = [
                                                'Đang chăm sóc' => 'bg-info bg-opacity-10 text-info',
                                                'khách phát sinh' => 'bg-primary bg-opacity-10 text-primary',
                                                'không có nhu cầu nữa' => 'bg-danger bg-opacity-10 text-danger',
                                                'đã đăng kí' => 'bg-success bg-opacity-10 text-success',
                                            ];
                                            $badgeClass =
                                                $badges[$record->status] ?? 'bg-primary bg-opacity-10 text-primary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 fw-bold"
                                            style="font-size: 0.75rem;">{{ $record->status }}</span>
                                    @endcan
                                </td>
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $record->recruiter ? $record->recruiter->name : '—' }}</div>
                                </td>
                                <td>
                                    <div class="small text-muted fw-semibold">{{ $record->created_at->format('d/m/Y') }}
                                    </div>
                                    <div class="small" style="font-size: 0.7rem;">
                                        {{ $record->created_at->format('H:i') }}</div>
                                </td>
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $record->contact_date ? \Carbon\Carbon::parse($record->contact_date)->format('d/m/Y') : '—' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $record->user ? $record->user->name : '—' }}</div>
                                </td>
                                <td>
                                    <div class="small text-muted fw-semibold">{{ $record->school ?: '—' }}</div>
                                </td>
                                <td>
                                    @can('update_worker')
                                        <select class="form-select form-select-sm border-0 bg-light inline-update small" 
                                            data-id="{{ $record->id }}" data-field="demand" 
                                            style="width: auto; font-size: 0.75rem; min-width: 140px;">
                                            <option value="">-- Chọn Nhu cầu --</option>
                                            <option value="Việc làm trong nước" {{ $record->demand == 'Việc làm trong nước' ? 'selected' : '' }}>Việc làm trong nước</option>
                                            <option value="Xuất khẩu" {{ $record->demand == 'Xuất khẩu' ? 'selected' : '' }}>Xuất khẩu</option>
                                            <option value="Du học" {{ $record->demand == 'Du học' ? 'selected' : '' }}>Du học</option>
                                            <option value="Khóa học" {{ $record->demand == 'Khóa học' ? 'selected' : '' }}>Khóa học</option>
                                        </select>
                                    @else
                                        <div class="small fw-bold text-success">{{ $record->demand ?: '—' }}</div>
                                    @endcan
                                </td>
                                <td>
                                    <div class="small text-muted fw-semibold">{{ $record->market ?: '—' }}</div>
                                </td>
                                <td>
                                    @if ($record->evaluation)
                                        <span
                                            class="small badge bg-light text-dark border fw-bold">{{ $record->evaluation }}</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small text-muted text-wrap-truncate">
                                        {{ $record->call_description ?: '—' }}</div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if($record->converted_to_student_id)
                                            <span class="badge bg-success rounded-pill d-flex align-items-center me-1" title="Đã chuyển hồ sơ" style="height: 31px; padding: 0 10px;">
                                                <i class="fas fa-check-circle me-1"></i> Đã chuyển
                                            </span>
                                        @elseif($record->status === 'đã đăng kí')
                                            <a href="{{ route('admin.processing.create', [
                                                'worker_id' => $record->id,
                                                'name' => $record->name,
                                                'phone' => $record->phone,
                                                'address' => $record->address,
                                                'parent_name' => $record->parent_name,
                                                'parent_phone' => $record->parent_phone,
                                                'consultant_id' => $record->user_id,
                                                'source' => $record->source,
                                            ]) }}"
                                                class="btn btn-sm btn-light border text-success rounded-pill shadow-sm" title="Chuyển đổi sang hệ thống xử lý hồ sơ"><i
                                                    class="fas fa-exchange-alt"></i></a>
                                        @endif
                                        @can('update_worker')
                                            <a href="{{ route($routePrefix . '.edit', $record) }}"
                                                class="btn btn-sm btn-light border text-primary rounded-pill shadow-sm"><i
                                                    class="fas fa-edit"></i></a>
                                        @endcan
                                        @can('delete_worker')
                                            <form action="{{ route('admin.workers.destroy', $record) }}" method="POST"
                                                class="d-inline-block" onsubmit="return confirm('Xóa bản ghi này?');">
                                                @csrf @method('DELETE')
                                                <button
                                                    class="btn btn-sm btn-light border text-danger rounded-pill shadow-sm"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="17" class="text-center py-5 text-muted">Chưa có dữ liệu</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($records->hasPages())
                <div class="px-4 py-3 border-top bg-light">{{ $records->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>

    <!-- Excel Modals -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0 text-center d-block position-relative">
                    <i class="fas fa-file-excel fa-4x text-success mb-3 mt-4"></i>
                    <h5 class="modal-title fw-bold">Nhập Dữ liệu {{ $demand }}</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-5">
                    <div class="p-5 border-2 border-dashed rounded-4 bg-light cursor-pointer shadow-sm transition hover-shadow"
                        onclick="document.getElementById('excelInput').click()">
                        <i class="fas fa-cloud-upload-alt fa-3x text-secondary mb-3"></i>
                        <p class="mb-0 fw-bold h6">Tải lên file Excel (.xlsx, .xls)</p>
                        <p class="small text-muted mb-0">Hệ thống tự động phát hiện các cột dữ liệu</p>
                        <input type="file" id="excelInput" accept=".xlsx, .xls, .csv" style="display: none;"
                            onchange="handleExcel(this)">
                    </div>
                    <div class="mt-4 text-center">
                        <a href="javascript:void(0)" onclick="downloadTemplate()"
                            class="btn btn-outline-success rounded-pill px-4 fw-bold">
                            <i class="fas fa-download me-2"></i> Tải file mẫu (.xlsx)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.applicants.partials.mapper_modal', [
        'importId' => 'specializedImport',
        'confirmAction' => 'executeSpecializedImport()',
    ])
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        const IMPORT_JSON_URL = "{{ route($routePrefix . '.import-json') }}";

        function downloadTemplate() {
            const headers = [
                ['STT', 'Nguồn cung cấp', 'Thị trường', 'Họ và tên', 'Số điện thoại', 'Giới tính', 'Địa chỉ', 'Lớp', 'phụ huynh',
                    'SĐT phụ huynh', 'Nhu cầu', 'Trường học', 'Trạng thái', 'Mô tả cuộc gọi', 'Note'
                ]
            ];
            const wb = XLSX.read(new Uint8Array(0), {
                type: 'array'
            });
            const ws = XLSX.utils.aoa_to_sheet(headers);
            const wscols = [{
                    wch: 5
                }, {
                    wch: 25
                }, {
                    wch: 25
                }, {
                    wch: 25
                }, {
                    wch: 15
                }, {
                    wch: 10
                }, {
                    wch: 30
                },
                {
                    wch: 10
                }, {
                    wch: 25
                }, {
                    wch: 15
                }, {
                    wch: 15
                }, {
                    wch: 30
                }, {
                    wch: 20
                }, {
                    wch: 30
                }, {
                    wch: 30
                }
            ];
            ws['!cols'] = wscols;
            const newWb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(newWb, ws, "Template");
            XLSX.writeFile(newWb, "Mau_Nhap_Du_Lieu_{{ $demand }}.xlsx");
        }

        function handleExcel(input) {
            const file = input.files[0];
            if (!file) return;
            Swal.fire({
                title: 'Đang đọc tập tin...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            const reader = new FileReader();
            reader.onload = (e) => {
                try {
                    const wb = XLSX.read(new Uint8Array(e.target.result), {
                        type: 'array',
                        cellDates: true
                    });
                    const ws = wb.Sheets[wb.SheetNames[0]];
                    let rawRows = XLSX.utils.sheet_to_json(ws, {
                        header: 1,
                        raw: false,
                        dateNF: 'YYYY-MM-DD'
                    });
                    const merges = ws['!merges'] || [];
                    merges.forEach(m => {
                        const val = (rawRows[m.s.r] ? rawRows[m.s.r][m.s.c] : null);
                        for (let r = m.s.r; r <= m.e.r; r++) {
                            if (!rawRows[r]) rawRows[r] = [];
                            for (let c = m.s.c; c <= m.e.c; c++) {
                                if (rawRows[r][c] === undefined || rawRows[r][c] === null || rawRows[r][c] ===
                                    '') rawRows[r][c] = val;
                            }
                        }
                    });
                    let headerRowIdx = 0;
                    for (let i = 0; i < Math.min(15, rawRows.length); i++) {
                        const rowStr = (rawRows[i] || []).map(c => String(c).toLowerCase().normalize("NFD").replace(
                            /[\u0300-\u036f]/g, "")).join(' ');
                        if (rowStr.includes('ho ten') || rowStr.includes('sdt') || rowStr.includes('stt') || rowStr
                            .includes('dien thoai') || rowStr.includes('email')) {
                            headerRowIdx = i;
                            break;
                        }
                    }
                    _excelHeader = (rawRows[headerRowIdx] || []).map(h => String(h || '').trim());
                    _excelData = rawRows.slice(headerRowIdx + 1).filter(r => r.some(c => c));
                    Swal.close();
                    bootstrap.Modal.getInstance(document.getElementById('importModal')).hide();
                    new bootstrap.Modal(document.getElementById('applicantMapperModal')).show();
                    renderMapper();
                } catch (err) {
                    console.error(err);
                    Swal.fire('Lỗi', 'Không thể xử lý file Excel: ' + err.message, 'error');
                }
                input.value = '';
            };
            reader.readAsArrayBuffer(file);
        }

        const GENERAL_FIELDS = [{
                key: 'name',
                label: 'Họ tên',
                aliases: ['ho ten', 'name', 'ten', 'khách hàng']
            },
            {
                key: 'phone',
                label: 'SĐT',
                aliases: ['sdt', 'phone', 'dien thoai']
            },
            {
                key: 'gender',
                label: 'Giới tính',
                aliases: ['gioi tinh', 'gender']
            },
            {
                key: 'address',
                label: 'Địa chỉ',
                aliases: ['dia chi', 'address', 'tinh', 'huyen']
            },
            {
                key: 'school',
                label: 'Trường học',
                aliases: ['truong hoc', 'school', 'truong']
            },
            {
                key: 'class',
                label: 'Lớp',
                aliases: ['lop', 'class']
            },
            {
                key: 'parent_name',
                label: 'Họ tên Phụ huynh',
                aliases: ['phu huynh', 'parent', 'ten bo', 'ten me']
            },
            {
                key: 'parent_phone',
                label: 'SĐT Phụ huynh',
                aliases: ['sdt phu huynh', 'parent phone', 'sdt bo', 'sdt me']
            },
            {
                key: 'source',
                label: 'Nguồn',
                aliases: ['nguon', 'nguon cung cap', 'source']
            },
            {
                key: 'market',
                label: 'Thị trường',
                aliases: ['thi truong', 'market']
            },
            {
                key: 'demand',
                label: 'Nhu cầu',
                aliases: ['nhu cau', 'demand']
            },
            {
                key: 'status',
                label: 'Trạng thái',
                aliases: ['trang thai', 'status']
            },
            {
                key: 'note',
                label: 'Ghi chú',
                aliases: ['ghi chu', 'note']
            },
            {
                key: 'call_description',
                label: 'Mô tả cuộc gọi',
                aliases: ['mo ta cuoc goi', 'call description', 'mo ta']
            }
        ];
        const DATE_FIELDS = [{
            key: 'contact_date',
            label: 'Ngày liên hệ',
            aliases: ['ngay lien he', 'lien he', 'contact']
        }];
        const ALL_FIELDS = [...GENERAL_FIELDS, ...DATE_FIELDS];
        let _excelHeader = [];
        let _excelData = [];
        let _mappings = {};

        function renderMapper() {
            _mappings = {};
            const normalize = s => (s || '').toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(
                /[^a-z0-9]/g, "");
            ALL_FIELDS.forEach(f => {
                const aliases = f.aliases || [normalize(f.label || '')].filter(x => x);
                let match = _excelHeader.find(h => {
                    const hNorm = normalize(h || '');
                    return aliases.some(a => hNorm === a || hNorm.includes(a));
                });
                if (match) {
                    const idx = _excelHeader.indexOf(match);
                    _mappings[f.key] = idx;
                }
            });
            updateMappingUI();
        }

        function updateMappingUI() {
            const mappedIdxs = new Set(Object.values(_mappings).filter(v => v !== null));
            const sourceCont = document.getElementById('excelColsSource');
            sourceCont.innerHTML = _excelHeader.map((h, i) => {
                if (mappedIdxs.has(i)) return '';
                return `<div class="excel-chip badge bg-white text-dark shadow-sm border p-2 text-start cursor-grab w-100 mb-1 d-flex align-items-center" draggable="true" ondragstart="event.dataTransfer.setData('colIdx', ${i})"><i class="fas fa-grip-vertical me-2 text-muted opacity-50"></i><span class="text-truncate">${h}</span></div>`;
            }).join('');
            renderTargetFields('generalFieldsTarget', GENERAL_FIELDS);
            renderTargetFields('dateFieldsTarget', DATE_FIELDS, '#f0fdf4');
            document.getElementById('importStatus').innerHTML =
                `<i class="fas fa-list me-1"></i> Tổng cộng <strong>${_excelData.length}</strong> dòng dữ liệu sẵn sàng.`;
        }

        function renderTargetFields(containerId, fields, bgColor = '#fff') {
            const container = document.getElementById(containerId);
            container.innerHTML = fields.map(f => {
                const idx = _mappings[f.key];
                const mappedName = idx !== undefined ? _excelHeader[idx] : null;
                return `<div class="col-md-4"><div class="mapping-slot p-2 border rounded-3 position-relative transition-all" style="background: ${bgColor}; min-height: 65px; border-style: ${mappedName ? 'solid' : 'dashed'} !important;" ondragover="event.preventDefault()" ondrop="handleDrop(event, '${f.key}')"><div class="small fw-bold text-muted mb-1" style="font-size: 0.65rem;">${f.label}</div><div class="slot-content">${mappedName ? `<div class="badge bg-primary text-wrap w-100 p-2 position-relative d-flex align-items-center justify-content-center shadow-sm" style="font-size:0.75rem;">${mappedName}<i class="fas fa-times-circle position-absolute top-0 end-0 mt-n1 me-n1 cursor-pointer bg-white rounded-circle text-danger shadow-sm" onclick="unmapField('${f.key}')" style="font-size: 0.9rem;"></i></div>` : `<div class="text-muted small opacity-50 py-1" style="font-size:0.7rem;">Kéo thả vào</div>`}</div></div></div>`;
            }).join('');
        }

        function handleDrop(e, key) {
            e.preventDefault();
            const idx = parseInt(e.dataTransfer.getData('colIdx'));
            _mappings[key] = idx;
            updateMappingUI();
        }

        function unmapField(key) {
            delete _mappings[key];
            updateMappingUI();
        }

        function dropBackToSource(e) {
            e.preventDefault();
            const idx = parseInt(e.dataTransfer.getData('colIdx'));
            Object.keys(_mappings).forEach(k => {
                if (_mappings[k] === idx) delete _mappings[k];
            });
            updateMappingUI();
        }

        function executeSpecializedImport() {
            if (_mappings.name === undefined) return Swal.fire('Lỗi', 'Cột Họ tên là bắt buộc', 'error');
            const records = _excelData.map(row => {
                const obj = {};
                for (let key in _mappings) obj[key] = row[_mappings[key]];
                return obj;
            }).filter(o => o.name);
            Swal.fire({
                title: 'Đang nhập dữ liệu...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            fetch(IMPORT_JSON_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    records
                })
            }).then(r => r.json()).then(res => {
                if (res.success) {
                    showImportResult(res);
                } else {
                    Swal.fire('Lỗi', res.message, 'error');
                }
            }).catch(() => Swal.fire('Lỗi', 'Kết nối máy chủ thất bại.', 'error'));
        }

        function showImportResult(res) {
            const dups = res.duplicates || [];
            if (dups.length === 0) {
                return Swal.fire('Đã nhập', res.message, 'success').then(() => location.reload());
            }
            const maxShow = 5;
            let html = '';
            if (res.count > 0) {
                html += `<div class="alert alert-success py-2 mb-3 text-start"><i class="fas fa-check-circle me-1"></i> Nhập thành công <strong>${res.count}</strong> bản ghi.</div>`;
            }
            html += `<div class="alert alert-warning py-2 mb-2 text-start"><i class="fas fa-exclamation-triangle me-1"></i> Có <strong>${dups.length}</strong> dòng bị trùng lập và đã bỏ qua:</div>`;
            html += '<div id="dupListShort" style="max-height:250px;overflow-y:auto;">';
            dups.slice(0, maxShow).forEach((d, i) => {
                html += `<div class="border rounded p-2 mb-1 text-start bg-light" style="font-size:0.8rem;">`
                    + `<strong>${i+1}. ${d.name}</strong>${d.phone ? ` <span class="text-muted">(${d.phone})</span>` : ''}`
                    + `<div class="text-muted mt-1" style="font-size:0.75rem;">${d.detail}</div>`
                    + `</div>`;
            });
            html += '</div>';
            if (dups.length > maxShow) {
                html += `<div id="dupListMore" style="display:none;max-height:250px;overflow-y:auto;">`;
                dups.slice(maxShow).forEach((d, i) => {
                    html += `<div class="border rounded p-2 mb-1 text-start bg-light" style="font-size:0.8rem;">`
                        + `<strong>${maxShow+i+1}. ${d.name}</strong>${d.phone ? ` <span class="text-muted">(${d.phone})</span>` : ''}`
                        + `<div class="text-muted mt-1" style="font-size:0.75rem;">${d.detail}</div>`
                        + `</div>`;
                });
                html += '</div>';
                html += `<button class="btn btn-sm btn-outline-secondary mt-2 w-100" onclick="document.getElementById('dupListMore').style.display='block';this.style.display='none';">`
                    + `<i class="fas fa-chevron-down me-1"></i> Xem thêm ${dups.length - maxShow} dòng trùng nữa`
                    + `</button>`;
            }
            Swal.fire({
                title: res.count > 0 ? 'Nhập một phần' : 'Tất cả bị trùng',
                html: html,
                icon: res.count > 0 ? 'warning' : 'error',
                confirmButtonText: 'Đóng và tải lại',
                width: 600,
            }).then(() => location.reload());
        }

        // Selection & Bulk Actions Logic
        document.addEventListener('DOMContentLoaded', function() {
            const checkAll = document.getElementById('check-all');
            const itemCheckboxes = document.querySelectorAll('.applicant-checkbox');
            const bulkBar = document.getElementById('bulk-assign-bar');
            const selectedCountLabel = document.getElementById('selected-count');
            const btnCancel = document.getElementById('btn-cancel-assign');

            function updateBulkBar() {
                const checked = document.querySelectorAll('.applicant-checkbox:checked');
                if (checked.length > 0) {
                    bulkBar.style.display = 'block';
                    selectedCountLabel.textContent = `${checked.length} ứng viên đã chọn`;
                } else {
                    bulkBar.style.display = 'none';
                }
            }

            if (checkAll) {
                checkAll.addEventListener('change', function() {
                    itemCheckboxes.forEach(cb => cb.checked = checkAll.checked);
                    updateBulkBar();
                });
            }

            itemCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateBulkBar);
            });

            if (btnCancel) {
                btnCancel.addEventListener('click', function() {
                    checkAll.checked = false;
                    itemCheckboxes.forEach(cb => cb.checked = false);
                    updateBulkBar();
                });
            }

            // Bulk Assign Recruiter
            const btnAssign = document.getElementById('btn-execute-assign');
            if (btnAssign) {
                btnAssign.addEventListener('click', function() {
                    const recruiterId = document.getElementById('bulk-recruiter-id').value;
                    if (!recruiterId) return Swal.fire('Thông báo', 'Vui lòng chọn nhân viên để phân công',
                        'warning');

                    const ids = Array.from(document.querySelectorAll('.applicant-checkbox:checked')).map(
                        cb => cb.value);

                    Swal.fire({
                        title: 'Xác nhận phân công',
                        text: `Bạn có chắc chắn muốn phân công ${ids.length} ứng viên này?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Đồng ý',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            performBulkAction('{{ route('admin.applicants.bulk-assign') }}', {
                                ids,
                                recruiter_id: recruiterId
                            });
                        }
                    });
                });
            }

            // Bulk Assign Campaign
            const btnAssignCampaign = document.getElementById('btn-execute-campaign');
            if (btnAssignCampaign) {
                btnAssignCampaign.addEventListener('click', function() {
                    const jobPostingId = document.getElementById('bulk-job-posting-id').value;
                    if (!jobPostingId) return Swal.fire('Thông báo', 'Vui lòng chọn chiến dịch để gán',
                        'warning');

                    const ids = Array.from(document.querySelectorAll('.applicant-checkbox:checked')).map(
                        cb => cb.value);

                    Swal.fire({
                        title: 'Xác nhận gán chiến dịch',
                        text: `Bạn có chắc chắn muốn gán ${ids.length} ứng viên vào chiến dịch này?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Đồng ý',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            performBulkAction('{{ route('admin.applicants.bulk-campaign') }}', {
                                ids,
                                job_posting_id: jobPostingId
                            });
                        }
                    });
                });
            }

            // Bulk Assign Demand
            const btnAssignDemand = document.getElementById('btn-execute-demand');
            if (btnAssignDemand) {
                btnAssignDemand.addEventListener('click', function() {
                    const demand = document.getElementById('bulk-demand-id').value;
                    if (!demand) return Swal.fire('Thông báo', 'Vui lòng chọn nhu cầu để cập nhật', 'warning');

                    const ids = Array.from(document.querySelectorAll('.applicant-checkbox:checked')).map(cb => cb.value);

                    Swal.fire({
                        title: 'Xác nhận cập nhật nhu cầu',
                        text: `Bạn có chắc chắn muốn cập nhật nhu cầu cho ${ids.length} ứng viên này?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Đồng ý',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            performBulkAction('{{ route("admin.applicants.bulk-demand") }}', { ids, demand: demand });
                        }
                    });
                });
            }

            function performBulkAction(url, data) {
                Swal.showLoading();
                fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(r => r.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire('Thành công', res.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Lỗi', res.message || 'Có lỗi xảy ra', 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire('Lỗi', 'Không thể kết nối đến máy chủ', 'error');
                    });
            }

            // Inline Update Handler
            document.querySelectorAll('.inline-update').forEach(select => {
                select.addEventListener('change', function() {
                    const id = this.getAttribute('data-id');
                    const field = this.getAttribute('data-field');
                    const value = this.value;
                    const originalValue = this.getAttribute('data-original-value');

                    fetch(`{{ url('admin/applicants') }}/${id}/update-field`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                field,
                                value
                            })
                        })
                        .then(r => r.json())
                        .then(res => {
                            if (res.success) {
                                const Toast = Swal.mixin({
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true
                                });
                                Toast.fire({
                                    icon: 'success',
                                    title: 'Đã cập nhật'
                                });
                                this.setAttribute('data-original-value', value);
                            } else {
                                Swal.fire('Lỗi', res.message, 'error');
                                this.value = originalValue;
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire('Lỗi', 'Không thể kết nối đến máy chủ', 'error');
                            this.value = originalValue;
                        });
                });

                // Store original value on focus
                select.addEventListener('focus', function() {
                    this.setAttribute('data-original-value', this.value);
                });
            });
        });

        function bulkDeleteSelected() {
            const ids = Array.from(document.querySelectorAll('.applicant-checkbox:checked')).map(cb => cb.value);
            if (ids.length === 0) return;

            Swal.fire({
                title: 'Xác nhận xóa',
                text: `Bạn có chắc chắn muốn xóa ${ids.length} mục đã chọn?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Xóa ngay',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('bulk-action-form');
                    const typeInput = document.getElementById('bulk-action-type');
                    
                    form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
                    ids.forEach(id => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = id;
                        form.appendChild(input);
                    });
                    
                    typeInput.value = 'selected';
                    form.submit();
                }
            });
        }

        function bulkDeleteAll() {
            Swal.fire({
                title: 'XÓA TẤT CẢ?',
                text: "Hành động này sẽ xóa TOÀN BỘ dữ liệu đang hiển thị theo bộ lọc hiện tại. Bạn có chắc chắn?",
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Vẫn xóa tất cả',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('bulk-action-form');
                    const typeInput = document.getElementById('bulk-action-type');
                    typeInput.value = 'all';
                    form.submit();
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.tomselect-user').forEach(function(el) {
                new TomSelect(el, {
                    create: false,
                    placeholder: '-- Tất cả --',
                    allowEmptyOption: true
                });
            });
        });
    </script>
@endpush
