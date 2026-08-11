@extends('layouts.admin')

@section('title', 'Danh sách Ứng viên')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .inline-update {
            border-radius: 5px !important;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .inline-update:not(.status-select):focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1);
        }
        .status-select {
            border-radius: 50rem !important;
        }
        .status-select:focus {
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            outline: none;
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
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .check-item {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        /* Style for options to ensure text is readable */
        .status-select option {
            background-color: #fff !important;
            color: #333 !important;
        }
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

        .mt-n1 {
            margin-top: -0.4rem !important;
        }

        .me-n1 {
            margin-right: -0.4rem !important;
        }

        .border-dashed {
            border-style: dashed !important;
        }

        .excel-chip:hover {
            background-color: #f1f5f9 !important;
            transform: translateX(2px);
        }

        .mapping-slot:hover {
            border-color: #4e73df !important;
            bottom: 1px;
        }
    </style>
@endsection

@section('content')
    {{-- Breadcrumb Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Ứng viên</h1>
            <p class="mb-0 text-muted small">Danh sách hồ sơ ứng tuyển từ các chiến dịch</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @can('create_worker')
                <a href="{{ route('admin.applicants.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="fas fa-plus me-1"></i> Thêm ứng viên
                </a>
                <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#importModal">
                    <i class="fas fa-file-import me-1"></i> Nhập Excel
                </button>
                <button type="button" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#quickAddModal">
                    <i class="fas fa-bolt me-1"></i> Nhập nhanh
                </button>
            @endcan
            <a href="{{ route($exportRoute, request()->all()) }}"
                class="btn btn-info text-white rounded-pill px-4 fw-bold shadow-sm">
                <i class="fas fa-file-export me-1"></i> Xuất Excel
            </a>
            <a href="{{ route($indexRoute, ['unassigned' => 1]) }}"
                class="btn btn-warning fw-bold rounded-pill px-4 shadow-sm">
                <i class="fas fa-user-plus me-1"></i> Phân công
            </a>
            <a href="{{ route($indexRoute, ['no_dept' => 1]) }}"
                class="btn btn-secondary fw-bold rounded-pill px-4 shadow-sm">
                <i class="fas fa-sitemap me-1"></i> Phân phòng
            </a>
        </div>
    </div>

    {{-- Quick Filter: Status --}}
    <div class="d-flex flex-wrap gap-2 mb-4 align-items-center">
        @php
            $statuses = [
                'chưa liên hệ',
                'Đang chăm sóc',
                'Hẹn lịch phỏng vấn',
                'Tham gia phỏng vấn',
                'Phỏng vấn thành công',
                'Trúng tuyển',
                'Không trúng tuyển',
                'Từ chối',
                'Nhận việc',
                'Đang làm',
                'Nghỉ làm'
            ];

            // Check if there are active advanced filters to show a badge indicator
            $advancedActive = request()->filled([
                'recruiter_id',
                'user_id',
                'created_at_from',
                'created_at_to',
                'interview_time_from',
                'interview_time_to',
                'onboarding_date_from',
                'onboarding_date_to',
                'contact_date_from',
                'contact_date_to',
            ]);
        @endphp
        {{-- Desktop View Buttons --}}
        <div class="d-none d-md-flex flex-wrap gap-2">
            <a href="{{ route($indexRoute) }}"
                class="btn {{ !request('status') ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition: all 0.2s;">
                Tất cả
            </a>
            @foreach ($statuses as $st)
                <a href="{{ route($indexRoute, array_merge(request()->query(), ['status' => $st, 'page' => 1])) }}"
                    class="btn {{ request('status') == $st ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                    style="transition: all 0.2s;">
                    {{ $st }}
                </a>
            @endforeach
        </div>

        {{-- Mobile View Select --}}
        <div class="d-block d-md-none w-100">
            <select class="form-select border border-light text-dark fw-bold shadow-sm"
                onchange="window.location.href=this.value" style="border-radius: 2rem; padding: 0.5rem 1rem;">
                <option value="{{ route($indexRoute, request()->except('status', 'page')) }}"
                    {{ !request('status') ? 'selected' : '' }}>Tất cả trạng thái</option>
                @foreach ($statuses as $st)
                    <option
                        value="{{ route($indexRoute, array_merge(request()->query(), ['status' => $st, 'page' => 1])) }}"
                        {{ request('status') == $st ? 'selected' : '' }}>
                        {{ $st }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="ms-md-auto mt-2 mt-md-0 d-flex justify-content-end w-100" style="max-width: fit-content;">
            @if (request()->except(['page', 'status', 'evaluation', 'search', 'sort_by', 'sort_order', 'per_page']))
                <a href="{{ route($indexRoute, ['status' => request('status'), 'evaluation' => request('evaluation')]) }}"
                    class="btn btn-link text-danger text-decoration-none small fw-bold me-2">
                    <i class="fas fa-times me-1"></i> Xóa lọc
                </a>
            @endif
            <button type="button"
                class="btn btn-light border text-primary rounded-pill px-4 fw-bold shadow-sm position-relative"
                data-bs-toggle="collapse" data-bs-target="#advancedFilterCollapse"
                aria-expanded="{{ $advancedActive ? 'true' : 'false' }}">
                <i class="fas fa-filter me-1"></i> Lọc nâng cao
                @if (request()->except(['page', 'status', 'evaluation', 'source', 'search', 'sort_by', 'sort_order', 'per_page']))
                    <span
                        class="position-absolute top-0 start-100 translate-middle p-2 bg-danger border border-light rounded-circle"></span>
                @endif
            </button>
        </div>
    </div>

    {{-- Quick Filter: Evaluation --}}
    @php $evaluations = ['Data chất lượng', 'Data không chất lượng', 'Data khác']; @endphp
    <div class="d-flex flex-wrap gap-2 mb-4 align-items-center">
        {{-- Desktop --}}
        <div class="d-none d-md-flex flex-wrap gap-2 align-items-center">
            <span class="text-muted small fw-bold me-1">Đánh giá:</span>
            <a href="{{ route($indexRoute, request()->except('evaluation', 'page')) }}"
                class="btn {{ !request('evaluation') ? 'btn-warning' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition: all 0.2s;">
                Tất cả
            </a>
            @foreach ($evaluations as $ev)
                <a href="{{ route($indexRoute, array_merge(request()->query(), ['evaluation' => $ev, 'page' => 1])) }}"
                    class="btn {{ request('evaluation') == $ev ? 'btn-warning' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                    style="transition: all 0.2s;">
                    {{ $ev }}
                </a>
            @endforeach
        </div>

        {{-- Mobile --}}
        <div class="d-block d-md-none w-100">
            <select class="form-select border border-light text-dark fw-bold shadow-sm"
                onchange="window.location.href=this.value" style="border-radius: 2rem; padding: 0.5rem 1rem;">
                <option value="{{ route($indexRoute, request()->except('evaluation', 'page')) }}"
                    {{ !request('evaluation') ? 'selected' : '' }}>Tất cả đánh giá</option>
                @foreach ($evaluations as $ev)
                    <option
                        value="{{ route($indexRoute, array_merge(request()->query(), ['evaluation' => $ev, 'page' => 1])) }}"
                        {{ request('evaluation') == $ev ? 'selected' : '' }}>
                        {{ $ev }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Quick Filter: Source --}}
    <div class="d-flex flex-wrap gap-2 mb-4 align-items-center">
        {{-- Desktop --}}
        <div class="d-none d-md-flex flex-wrap gap-2 align-items-center">
            <span class="text-muted small fw-bold me-1">Nguồn:</span>
            <a href="{{ route($indexRoute, request()->except('source', 'page')) }}"
                class="btn {{ !request('source') ? 'btn-info text-white' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition: all 0.2s;">
                Tất cả
            </a>
            @foreach ($sources as $src)
                <a href="{{ route($indexRoute, array_merge(request()->query(), ['source' => $src, 'page' => 1])) }}"
                    class="btn {{ request('source') == $src ? 'btn-info text-white' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                    style="transition: all 0.2s;">
                    {{ $src }}
                </a>
            @endforeach
        </div>

        {{-- Mobile --}}
        <div class="d-block d-md-none w-100">
            <select class="form-select border border-light text-dark fw-bold shadow-sm"
                onchange="window.location.href=this.value" style="border-radius: 2rem; padding: 0.5rem 1rem;">
                <option value="{{ route($indexRoute, request()->except('source', 'page')) }}"
                    {{ !request('source') ? 'selected' : '' }}>Tất cả nguồn</option>
                @foreach ($sources as $src)
                    <option
                        value="{{ route($indexRoute, array_merge(request()->query(), ['source' => $src, 'page' => 1])) }}"
                        {{ request('source') == $src ? 'selected' : '' }}>
                        {{ $src }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Advanced Filter Collapse -->
    <div class="collapse mb-4 {{ $advancedActive ? 'show' : '' }}" id="advancedFilterCollapse">
        <div class="card card-body border-0 shadow-sm rounded-4 p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-primary mb-0"><i class="fas fa-filter me-2"></i>Bộ lọc Nâng cao</h6>
                <button type="button" class="btn-close btn-sm" data-bs-toggle="collapse"
                    data-bs-target="#advancedFilterCollapse"></button>
            </div>

            <form id="advancedFilterForm" method="GET" action="{{ route($indexRoute) }}">
                <!-- Preserve other GET params -->
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if (request('per_page'))
                    <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                @endif

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Nhân viên phụ trách</label>
                        <select name="recruiter_id"
                            class="form-select form-select-sm border-0 bg-light rounded-3 shadow-sm tomselect-user">
                            <option value="">-- Tất cả --</option>
                            @foreach ($recruiters as $recruiter)
                                <option value="{{ $recruiter->id }}"
                                    {{ request('recruiter_id') == $recruiter->id ? 'selected' : '' }}>
                                    {{ $recruiter->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Người nhập liệu</label>
                        <select name="user_id" class="form-select form-select-sm border-0 bg-light rounded-3 shadow-sm tomselect-user">
                            <option value="">-- Tất cả --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted mb-1">Ngày nhập liệu (Từ - Đến)</label>
                        <div class="input-group input-group-sm shadow-sm rounded-3 overflow-hidden">
                            <input type="date" name="created_at_from" value="{{ request('created_at_from') }}"
                                class="form-control border-0 bg-light">
                            <span class="input-group-text border-0 bg-light px-2"><i class="fas fa-arrow-right text-muted"
                                    style="font-size:0.75rem;"></i></span>
                            <input type="date" name="created_at_to" value="{{ request('created_at_to') }}"
                                class="form-control border-0 bg-light">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted mb-1">Ngày phỏng vấn (Từ - Đến)</label>
                        <div class="input-group input-group-sm shadow-sm rounded-3 overflow-hidden">
                            <input type="date" name="interview_time_from"
                                value="{{ request('interview_time_from') }}" class="form-control border-0 bg-light">
                            <span class="input-group-text border-0 bg-light px-2"><i class="fas fa-arrow-right text-muted"
                                    style="font-size:0.75rem;"></i></span>
                            <input type="date" name="interview_time_to" value="{{ request('interview_time_to') }}"
                                class="form-control border-0 bg-light">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted mb-1">Ngày nhận việc (Từ - Đến)</label>
                        <div class="input-group input-group-sm shadow-sm rounded-3 overflow-hidden">
                            <input type="date" name="onboarding_date_from"
                                value="{{ request('onboarding_date_from') }}" class="form-control border-0 bg-light">
                            <span class="input-group-text border-0 bg-light px-2"><i class="fas fa-arrow-right text-muted"
                                    style="font-size:0.75rem;"></i></span>
                            <input type="date" name="onboarding_date_to" value="{{ request('onboarding_date_to') }}"
                                class="form-control border-0 bg-light">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted mb-1">Ngày liên hệ (Từ - Đến)</label>
                        <div class="input-group input-group-sm shadow-sm rounded-3 overflow-hidden">
                            <input type="date" name="contact_date_from" value="{{ request('contact_date_from') }}"
                                class="form-control border-0 bg-light">
                            <span class="input-group-text border-0 bg-light px-2"><i class="fas fa-arrow-right text-muted"
                                    style="font-size:0.75rem;"></i></span>
                            <input type="date" name="contact_date_to" value="{{ request('contact_date_to') }}"
                                class="form-control border-0 bg-light">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                    <button type="button" class="btn btn-sm btn-white border rounded-pill px-4 fw-bold shadow-sm"
                        data-bs-toggle="collapse" data-bs-target="#advancedFilterCollapse">Đóng</button>
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fas fa-search me-1"></i> Áp dụng Lọc
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header"
            style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-user-tie me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Ứng viên
                </h6>

                <form method="GET" action="{{ route($indexRoute) }}"
                    class="d-flex align-items-center flex-wrap gap-2">
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif



                    {{-- Search --}}
                    <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                style="z-index: 5;"></i>
                            <input type="text" name="search"
                                class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tên, Email, SĐT..." value="{{ request('search') }}">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Bulk Assignment Bar --}}
        @can('bulk_update_worker')
        <div id="bulk-assign-bar" class="animate__animated animate__fadeInDown">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary rounded-pill me-3 px-3 py-2" id="selected-count">0 ứng viên đã chọn</span>
                    
                    @if(count($subordinates) > 0)
                        <i class="fas fa-arrow-right text-muted me-3"></i>
                        <select id="bulk-recruiter-id" class="form-select form-select-sm border shadow-sm rounded-pill px-3 tomselect-user" style="width: 250px;">
                            <option value="">-- Phân công cho nhân viên --</option>
                            @foreach($subordinates as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-grip-lines-vertical text-muted mx-2"></i>
                    @endif
                    
                    <select id="bulk-department-id" class="form-select form-select-sm border shadow-sm rounded-pill px-3" style="width: 200px;">
                        <option value="">-- Phân vào Phòng ban --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>

                    <i class="fas fa-grip-lines-vertical text-muted mx-2"></i>

                    <select id="bulk-demand-id" class="form-select form-select-sm border shadow-sm rounded-pill px-3" style="width: 150px;">
                        <option value="">-- Chọn Nhu cầu --</option>
                        <option value="Việc làm trong nước">Việc làm trong nước</option>
                        <option value="Xuất khẩu">Xuất khẩu</option>
                        <option value="Du học">Du học</option>
                        <option value="Khóa học">Khóa học</option>
                    </select>

                    <i class="fas fa-grip-lines-vertical text-muted mx-2"></i>

                    <select id="bulk-job-posting-id" class="form-select form-select-sm border shadow-sm rounded-pill px-3" style="width: 200px;">
                        <option value="">-- Chọn Chiến dịch --</option>
                        @foreach($jobPostings as $jp)
                            <option value="{{ $jp->id }}">{{ $jp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="button" id="btn-cancel-assign" class="btn btn-sm btn-light border text-muted rounded-pill px-3 me-2">Hủy</button>
                    <button type="button" id="btn-execute-assign" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold shadow-sm me-1" title="Cập nhật nhân viên phụ trách">
                        <i class="fas fa-user-check me-1"></i> Phân công
                    </button>
                    <button type="button" id="btn-execute-assign-dept" class="btn btn-sm btn-info text-white rounded-pill px-3 fw-bold shadow-sm me-1" title="Cập nhật phòng ban">
                        <i class="fas fa-sitemap me-1"></i> Phân phòng
                    </button>
                    <button type="button" id="btn-execute-demand" class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm me-1" title="Cập nhật nhu cầu">
                        <i class="fas fa-tag me-1"></i> Nhu cầu
                    </button>
                    <button type="button" id="btn-execute-campaign" class="btn btn-sm btn-warning text-white rounded-pill px-3 fw-bold shadow-sm" title="Gán chiến dịch">
                        <i class="fas fa-bullhorn me-1"></i> Gán chiến dịch
                    </button>
                    @can('delete_worker')
                        <button type="button" onclick="bulkDeleteSelected()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold shadow-sm ms-2" title="Xóa các mục đã chọn">
                            <i class="fas fa-trash-alt me-1"></i> Xóa
                        </button>
                        <button type="button" onclick="bulkDeleteAll()" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm ms-1" title="Xóa tất cả (đã lọc)">
                            <i class="fas fa-bomb me-1"></i> Xóa tất cả
                        </button>
                    @endcan
                </div>
            </div>
        </div>
        @endcan

        {{-- Bulk Action Form --}}
        <form id="bulk-action-form" action="{{ route(str_replace('index', 'bulk-delete', $indexRoute), request()->all()) }}" method="POST" class="d-none">
            @csrf
            <input type="hidden" name="bulk_action_type" id="bulk-action-type">
        </form>

        <div class="card-body p-0">
            <div class="px-4 py-3 border-bottom bg-white">
                <span class="text-muted small">
                    Tổng số: <strong>{{ $applicants->total() }}</strong> kết quả
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-modern mb-0 align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th class="ps-4">
                                <input type="checkbox" id="select-all" class="check-item form-check-input">
                            </th>
                            <th>STT</th>
                            <x-admin.table-header key="created_at" label="Ngày nhập liệu" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="name" label="Ứng viên" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="status" label="Trạng thái" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="demand" label="Nhu cầu" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="market" label="Thị trường" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th style="min-width:160px;">Địa chỉ</th>
                            <th style="min-width:180px;">Mô tả cuộc gọi</th>
                            <th style="min-width:180px;">Đánh giá</th>
                            <x-admin.table-header key="contact_date" label="Ngày liên hệ" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="interview_time" label="Ngày phỏng vấn" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="onboarding_date" label="Ngày nhận việc" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="recruiter_id" label="Nhân viên phụ trách" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="source" label="Nguồn" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th style="min-width:140px;">Nhà máy</th>
                            <th style="min-width:180px;">Chiến dịch</th>
                            <x-admin.table-header key="user_id" label="Người nhập liệu" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applicants as $applicant)
                            <tr data-id="{{ $applicant->id }}">
                                <td class="ps-4">
                                    <input type="checkbox" class="check-item item-checkbox form-check-input" value="{{ $applicant->id }}">
                                </td>
                                <td class="fw-bold text-muted">
                                    {{ $loop->iteration + ($applicants->currentPage() - 1) * $applicants->perPage() }}</td>
                                
                                {{-- 1. Ngày nhập liệu --}}
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $applicant->created_at->format('d/m/Y') }}</div>
                                    <div class="small" style="font-size: 0.7rem;">
                                        {{ $applicant->created_at->format('H:i') }}</div>
                                </td>

                                {{-- 2. Ứng viên --}}
                                <td>
                                    <div class="fw-bold text-dark">{{ $applicant->name }}</div>
                                    @if ($applicant->phone)
                                        <div class="small mt-1 text-muted"><i
                                                class="fas fa-phone-alt text-success me-1"></i>{{ $applicant->phone }}
                                        </div>
                                    @endif
                                    @if ($applicant->email)
                                        <div class="small mt-1 text-muted"><i
                                                class="fas fa-envelope me-1 text-info"></i>{{ $applicant->email }}</div>
                                    @endif
                                </td>

                                {{-- 3. Trạng thái --}}
                                <td>
                                    @can('update_worker')
                                        @php
                                            $applicantStatuses = [
                                                'chưa liên hệ', 'Đang chăm sóc', 'Hẹn lịch phỏng vấn', 'Tham gia phỏng vấn',
                                                'Phỏng vấn thành công', 'Trúng tuyển', 'Không trúng tuyển', 'Từ chối',
                                                'Nhận việc', 'Đang làm', 'Nghỉ làm'
                                            ];
                                            $badges = [
                                                'chưa liên hệ' => 'bg-secondary',
                                                'Đang chăm sóc' => 'bg-secondary',
                                                'Hẹn lịch phỏng vấn' => 'bg-warning',
                                                'Tham gia phỏng vấn' => 'bg-info',
                                                'Phỏng vấn thành công' => 'bg-success',
                                                'Trúng tuyển' => 'bg-success',
                                                'Không trúng tuyển' => 'bg-danger',
                                                'Từ chối' => 'bg-secondary',
                                                'Nhận việc' => 'bg-success',
                                                'Đang làm' => 'bg-primary',
                                                'Nghỉ làm' => 'bg-danger'
                                            ];
                                            $badgeClass = $badges[$applicant->status] ?? 'bg-primary';
                                        @endphp
                                        <select class="form-select form-select-sm border-0 fw-bold inline-update status-select text-white {{ $badgeClass }}" 
                                            data-id="{{ $applicant->id }}" data-field="status" 
                                            onchange="this.className = 'form-select form-select-sm border-0 fw-bold inline-update status-select text-white ' + (this.options[this.selectedIndex].getAttribute('data-bg') || 'bg-primary')"
                                            style="width: auto; font-size: 0.7rem; cursor: pointer; appearance: none; -webkit-appearance: none; padding-left: 1rem; padding-right: 1.5rem;">
                                            @foreach($applicantStatuses as $st)
                                                <option value="{{ $st }}" {{ $applicant->status == $st ? 'selected' : '' }} data-bg="{{ $badges[$st] ?? 'bg-primary' }}">
                                                    {{ $st }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        @php
                                            $badges = [
                                                'chưa liên hệ' => 'bg-secondary bg-opacity-10 text-secondary',
                                                'Đang chăm sóc' => 'bg-secondary bg-opacity-10 text-secondary',
                                                'Hẹn lịch phỏng vấn' => 'bg-warning bg-opacity-10 text-warning',
                                                'Tham gia phỏng vấn' => 'bg-info bg-opacity-10 text-info',
                                                'Phỏng vấn thành công' => 'bg-success bg-opacity-10 text-success',
                                                'Trúng tuyển' => 'bg-success bg-opacity-10 text-success',
                                                'Không trúng tuyển' => 'bg-danger bg-opacity-10 text-danger',
                                                'Từ chối' => 'bg-secondary bg-opacity-10 text-secondary',
                                                'Nhận việc' => 'bg-success bg-opacity-10 text-success',
                                                'Đang làm' => 'bg-primary bg-opacity-10 text-primary',
                                                'Nghỉ làm' => 'bg-danger bg-opacity-10 text-danger'
                                            ];
                                            $badgeClass = $badges[$applicant->status] ?? 'bg-primary bg-opacity-10 text-primary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 fw-bold"
                                            style="font-size: 0.75rem;">{{ $applicant->status }}</span>
                                    @endcan
                                </td>

                                {{-- 3.5. Nhu cầu --}}
                                <td>
                                    @can('update_worker')
                                        <select class="form-select form-select-sm border-0 bg-light inline-update small" 
                                            data-id="{{ $applicant->id }}" data-field="demand" 
                                            style="width: auto; font-size: 0.75rem; min-width: 140px;">
                                            <option value="">-- Chọn Nhu cầu --</option>
                                            <option value="Việc làm trong nước" {{ $applicant->demand == 'Việc làm trong nước' ? 'selected' : '' }}>Việc làm trong nước</option>
                                            <option value="Xuất khẩu" {{ $applicant->demand == 'Xuất khẩu' ? 'selected' : '' }}>Xuất khẩu</option>
                                            <option value="Du học" {{ $applicant->demand == 'Du học' ? 'selected' : '' }}>Du học</option>
                                            <option value="Khóa học" {{ $applicant->demand == 'Khóa học' ? 'selected' : '' }}>Khóa học</option>
                                        </select>
                                    @else
                                        <div class="small text-muted">
                                            {{ $applicant->demand ?: '—' }}
                                        </div>
                                    @endcan
                                </td>

                                {{-- 3.6. Thị trường --}}
                                <td>
                                    <div class="small text-muted">
                                        {{ $applicant->market ?: '—' }}
                                    </div>
                                </td>

                                {{-- 4. Địa chỉ --}}
                                <td>
                                    <div class="small text-muted">
                                        {{ $applicant->address ?: '—' }}
                                    </div>
                                </td>

                                {{-- 5. Mô tả cuộc gọi --}}
                                <td>
                                    <div class="small text-muted" style="max-width:200px; white-space:normal;">
                                        {{ $applicant->call_description ?: '—' }}
                                    </div>
                                </td>

                                {{-- 6. Đánh giá --}}
                                <td>
                                    @can('update_worker')
                                        <select class="form-select form-select-sm border-0 bg-light inline-update small" 
                                            data-id="{{ $applicant->id }}" data-field="evaluation" 
                                            style="width: auto; font-size: 0.75rem; min-width: 140px;">
                                            <option value="">-- Chưa đánh giá --</option>
                                            <option value="Data chất lượng" {{ $applicant->evaluation == 'Data chất lượng' ? 'selected' : '' }}>Data chất lượng</option>
                                            <option value="Data không chất lượng" {{ $applicant->evaluation == 'Data không chất lượng' ? 'selected' : '' }}>Data không chất lượng</option>
                                            <option value="Data khác" {{ $applicant->evaluation == 'Data khác' ? 'selected' : '' }}>Data khác</option>
                                        </select>
                                    @else
                                        <div class="small text-muted" style="max-width:200px; white-space:normal;">
                                            {{ $applicant->evaluation ?: '—' }}
                                        </div>
                                    @endcan
                                </td>

                                {{-- 7. Ngày liên hệ --}}
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $applicant->contact_date ? \Carbon\Carbon::parse($applicant->contact_date)->format('d/m/Y') : '—' }}
                                    </div>
                                </td>

                                {{-- 8. Ngày phỏng vấn --}}
                                <td>
                                    @if ($applicant->interview_time)
                                        <div class="small fw-bold text-dark"><i
                                                class="fas fa-calendar-alt text-warning me-1"></i>{{ \Carbon\Carbon::parse($applicant->interview_time)->format('d/m/Y') }}
                                        </div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>

                                {{-- 9. Ngày nhận việc --}}
                                <td>
                                    @if ($applicant->onboarding_date)
                                        <div class="small fw-bold text-success"><i
                                                class="fas fa-check-circle me-1"></i>{{ \Carbon\Carbon::parse($applicant->onboarding_date)->format('d/m/Y') }}
                                        </div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>

                                {{-- 10. Nhân viên phụ trách --}}
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $applicant->recruiter ? $applicant->recruiter->name : '—' }}
                                    </div>
                                </td>

                                {{-- 11. Nguồn --}}
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $applicant->source ?: '—' }}
                                    </div>
                                </td>

                                {{-- 12. Nhà máy --}}
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $applicant->factory ? $applicant->factory->name : '—' }}
                                    </div>
                                </td>

                                {{-- 13. Chiến dịch --}}
                                <td>
                                    @can('update_worker')
                                        <select class="form-select form-select-sm border-0 bg-light inline-update text-primary fw-bold" 
                                            data-id="{{ $applicant->id }}" data-field="job_posting_id" style="width: auto; max-width: 200px; font-size: 0.75rem;">
                                            <option value="">-- Trống --</option>
                                            @foreach($jobPostings as $jp)
                                                <option value="{{ $jp->id }}" {{ $applicant->job_posting_id == $jp->id ? 'selected' : '' }}>
                                                    {{ $jp->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        @if ($applicant->jobPosting)
                                            <div class="small fw-bold text-primary text-wrap" style="max-width:200px;"><i
                                                    class="fas fa-briefcase me-1"></i>{{ $applicant->jobPosting->name }}</div>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    @endcan
                                </td>

                                {{-- 14. Người nhập liệu --}}
                                <td>
                                    <div class="small text-muted fw-semibold">
                                        {{ $applicant->user ? $applicant->user->name : '—' }}
                                    </div>
                                </td>


                                {{-- 16. Hành động --}}
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if ($applicant->cv_file)
                                            <a href="{{ asset('storage/' . $applicant->cv_file) }}" target="_blank"
                                                class="btn btn-sm btn-light border text-info rounded-circle shadow-sm view-hover transition-all d-inline-flex align-items-center justify-content-center"
                                                style="width:30px;height:30px;"
                                                title="Xem CV">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        @endif

                                        @can('update_worker')
                                            <a href="{{ route('admin.applicants.edit', $applicant) }}"
                                                class="btn btn-sm btn-light border text-primary rounded-circle shadow-sm view-hover transition-all d-inline-flex align-items-center justify-content-center"
                                                style="width:30px;height:30px;"
                                                title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan

                                        @can('delete_worker')
                                            <form action="{{ route('admin.workers.destroy', $applicant) }}" method="POST"
                                                class="d-inline-flex"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa ứng viên này?');">
                                                @csrf @method('DELETE')
                                                <button
                                                    class="btn btn-sm btn-light border text-danger rounded-circle shadow-sm view-hover transition-all d-inline-flex align-items-center justify-content-center"
                                                    style="width:30px;height:30px;"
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
                                <td colspan="7" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <i class="fas fa-user-slash fs-1 text-muted mb-3 opacity-50"></i>
                                        <h6 class="fw-bold text-dark">Chưa có ứng viên</h6>
                                        <p class="text-muted small mb-3">Hiện chưa có ứng viên nào phù hợp với bộ lọc tìm
                                            kiếm của bạn.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($applicants->hasPages())
                <div class="px-4 py-3 border-top bg-light">
                    {{ $applicants->links('pagination::bootstrap-5') }}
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

        /* Force table layout on mobile to enable horizontal scrolling instead of stacked grid */
        @media (max-width: 991.98px) {
            table.table-modern {
                display: table !important;
                min-width: max-content !important;
            }

            table.table-modern thead {
                display: table-header-group !important;
            }

            table.table-modern tbody {
                display: table-row-group !important;
            }

            table.table-modern tr {
                display: table-row !important;
            }

            table.table-modern th,
            table.table-modern td {
                display: table-cell !important;
                width: auto !important;
                text-align: left !important;
                border-bottom: 1px solid #e9ecef !important;
            }
        }
    </style>

    {{-- Flash Messages with Swal2 --}}
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    html: `
                        <div class="text-start">
                            <p class="mb-2">{!! session('success') !!}</p>
                        </div>
                    `,
                    confirmButtonColor: '#4e73df'
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Đồng bộ thất bại',
                    html: `
                        <div class="text-start">
                            <p class="mb-2">{!! session('error') !!}</p>
                        </div>
                    `,
                    confirmButtonColor: '#e74a3b'
                });
            });
        </script>
    @endif

    <!-- Quick Add Modal -->
    <div class="modal fade" id="quickAddModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-bottom px-4 py-3 bg-light">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-25 p-2 rounded-circle me-3">
                            <i class="fas fa-bolt text-warning fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0">Nhập nhanh Ứng viên</h5>
                            <p class="text-muted small mb-0">Thêm nhiều hồ sơ ứng viên cùng lúc vào hệ thống</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive" style="max-height: calc(100vh - 180px);">
                        <table class="table table-hover align-middle mb-0" id="quick-add-table">
                            <thead class="bg-light sticky-top" style="z-index: 10;">
                                <tr class="text-muted small fw-bold text-uppercase">
                                    <th class="ps-4 py-3" style="width: 50px;">#</th>
                                    <th class="py-3" style="min-width: 200px;">Họ và tên <span class="text-danger">*</span></th>
                                    <th class="py-3" style="min-width: 150px;">Số điện thoại <span class="text-danger">*</span></th>
                                    @if($defaultDemand === null)
                                    <th class="py-3" style="min-width: 150px;">Nhu cầu <span class="text-danger">*</span></th>
                                    @endif
                                    <th class="py-3" style="min-width: 250px;">Chiến dịch <span class="text-danger">*</span></th>
                                    <th class="py-3" style="min-width: 200px;">Phòng ban phụ trách <span class="text-danger">*</span></th>
                                    <th class="py-3" style="min-width: 150px;">Nguồn <span class="text-danger">*</span></th>
                                    <th class="py-3" style="min-width: 150px;">Thị trường</th>
                                    <th class="py-3" style="min-width: 200px;">Mô tả cuộc gọi</th>
                                    <th class="pe-4 py-3 text-end" style="width: 60px;"></th>
                                </tr>
                            </thead>
                            <tbody id="quick-add-tbody">
                                <!-- Rows will be added here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3 d-flex justify-content-between">
                    <div>
                        <button type="button" class="btn btn-outline-primary fw-bold rounded-pill px-4" id="btn-add-quick-row">
                            <i class="fas fa-plus me-1"></i> Thêm dòng mới
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light border fw-bold rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-primary fw-bold rounded-pill px-5 shadow-sm" id="btn-submit-quick-add">
                            <i class="fas fa-save me-1"></i> Lưu tất cả
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Import Excel Modal (Initial Step) -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0 text-center d-block position-relative">
                    <i class="fas fa-file-excel fa-3x text-success mb-3 mt-3"></i>
                    <h5 class="modal-title fw-bold">Nhập Dữ liệu từ Excel</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-light border-0 rounded-4 mb-4 small text-muted shadow-sm">
                        <i class="fas fa-magic me-1 text-primary"></i> <strong>Tính năng mới:</strong> Kéo thả các cột vào
                        đúng vị trí sau khi chọn file Excel.
                    </div>

                    <div class="mb-0 text-center p-5 border-2 border-dashed rounded-4 bg-light cursor-pointer shadow-sm transition"
                        onclick="document.getElementById('applicantExcelInput').click()"
                        onmouseover="this.style.borderColor='#4e73df'; this.style.backgroundColor='#f0f4ff'"
                        onmouseout="this.style.borderColor='#dee2e6'; this.style.backgroundColor='#f8f9fa'"
                        style="border-color: #dee2e6; transition: all 0.2s;">
                        <i class="fas fa-cloud-upload-alt fa-2x text-secondary mb-2"></i>
                        <p class="mb-0 fw-bold">Click để chọn file Excel</p>
                        <p class="small text-muted mb-0">Hỗ trợ .xlsx, .xls, .csv</p>
                        <input type="file" id="applicantExcelInput" accept=".xlsx, .xls, .csv" style="display: none;"
                            onchange="handleApplicantExcel(this)">
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center pb-4">
                    <a href="{{ route($exportRoute, ['template' => 1]) }}"
                        class="text-decoration-none small text-primary fw-bold">
                        <i class="fas fa-download me-1"></i> Tải file mẫu chuẩn
                    </a>
                </div>
            </div>
        </div>
    </div>

    @include('admin.applicants.partials.mapper_modal', [
        'importId' => 'confirmApplicantImportBtn',
        'confirmAction' => 'executeApplicantImport()',
    ])

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.tomselect-user').forEach(el => {
                new TomSelect(el, {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    }
                });
            });

            // --- Inline Update Script ---
            const inputs = document.querySelectorAll('.inline-update');

            inputs.forEach(input => {
                const handleChange = function() {
                    const id = this.getAttribute('data-id');
                    const field = this.getAttribute('data-field');
                    const value = this.value;
                    const originalValue = this.defaultValue;

                    if (this.tagName === 'INPUT' && value === originalValue) return;

                    this.style.opacity = '0.5';
                    this.disabled = true;

                    fetch(`{{ url('admin/applicants') }}/${id}/update-field`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                field: field,
                                value: value
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            this.style.opacity = '1';
                            this.disabled = false;
                            
                            if (data.success) {
                                if (this.tagName === 'INPUT') this.defaultValue = value;
                                const toast = Swal.mixin({
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true
                                });
                                toast.fire({
                                    icon: 'success',
                                    title: 'Đã lưu thay đổi'
                                });
                            } else {
                                Swal.fire('Lỗi', data.message || 'Không thể cập nhật', 'error').then(() => {
                                    if (this.tagName === 'SELECT') {
                                        location.reload();
                                    }
                                });
                            }
                        })
                        .catch(error => {
                            this.style.opacity = '1';
                            this.disabled = false;
                            console.error('Error:', error);
                            Swal.fire('Lỗi', 'Có lỗi xảy ra khi gửi yêu cầu', 'error').then(() => {
                                if (this.tagName === 'SELECT') {
                                    location.reload();
                                }
                            });
                        });
                };

                if (input.tagName === 'SELECT') {
                    input.addEventListener('change', handleChange);
                } else if (input.tagName === 'INPUT') {
                    input.addEventListener('blur', handleChange);
                    input.addEventListener('keypress', function(e) {
                        if (e.key === 'Enter') {
                            this.blur();
                        }
                    });
                }
            });

            // --- Quick Add Script ---
            const quickAddModal = document.getElementById('quickAddModal');
            const quickAddTbody = document.getElementById('quick-add-tbody');
            const btnAddRow = document.getElementById('btn-add-quick-row');
            const btnSubmit = document.getElementById('btn-submit-quick-add');
            
            const jobPostings = @json($jobPostings);
            const departments = @json($departments);
            const isMarketing = @json($defaultDemand === null);

            function createRow() {
                const rowCount = quickAddTbody.rows.length + 1;
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="ps-4 text-muted small">${rowCount}</td>
                    <td><input type="text" class="form-control form-control-sm qa-name" placeholder="Họ và tên..." required></td>
                    <td><input type="text" class="form-control form-control-sm qa-phone" placeholder="Số điện thoại..." required></td>
                    ${isMarketing ? `
                    <td>
                        <select class="form-select form-select-sm qa-demand">
                            <option value="">-- Chọn nhu cầu --</option>
                            <option value="Việc làm trong nước">Việc làm trong nước</option>
                            <option value="Xuất khẩu">Xuất khẩu</option>
                            <option value="Du học">Du học</option>
                            <option value="Khóa học">Khóa học</option>
                        </select>
                    </td>
                    ` : ''}
                    <td>
                        <select class="form-select form-select-sm qa-job-posting">
                            <option value="">-- Chọn chiến dịch --</option>
                            ${jobPostings.map(jp => `<option value="${jp.id}">${jp.name}</option>`).join('')}
                        </select>
                    </td>
                    <td>
                        <select class="form-select form-select-sm qa-department">
                            <option value="">-- Chọn phòng ban --</option>
                            ${departments.map(d => `<option value="${d.id}">${d.name}</option>`).join('')}
                        </select>
                    </td>
                    <td><input type="text" class="form-control form-control-sm qa-source" placeholder="Nguồn (FB, Zalo...)" required></td>
                    <td><input type="text" class="form-control form-control-sm qa-market" placeholder="Thị trường..."></td>
                    <td><input type="text" class="form-control form-control-sm qa-call-description" placeholder="Mô tả cuộc gọi..."></td>
                    <td class="pe-4 text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle btn-remove-row">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                `;
                
                tr.querySelector('.btn-remove-row').addEventListener('click', function() {
                    if (quickAddTbody.rows.length > 1) {
                        tr.remove();
                        updateRowNumbers();
                    } else {
                        tr.querySelectorAll('input').forEach(i => i.value = '');
                        tr.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
                    }
                });
                
                quickAddTbody.appendChild(tr);
            }

            function updateRowNumbers() {
                Array.from(quickAddTbody.rows).forEach((row, idx) => {
                    row.cells[0].innerText = idx + 1;
                });
            }

            if (btnAddRow) btnAddRow.addEventListener('click', createRow);

            if (quickAddModal) {
                quickAddModal.addEventListener('show.bs.modal', function () {
                    if (quickAddTbody.rows.length === 0) {
                        for(let i=0; i<5; i++) createRow();
                    }
                });
            }

            if (btnSubmit) {
                btnSubmit.addEventListener('click', async function() {
                    const records = [];
                    let hasError = false;

                    Array.from(quickAddTbody.rows).forEach(row => {
                        const name = row.querySelector('.qa-name').value.trim();
                        const phone = row.querySelector('.qa-phone').value.trim();
                        const source = row.querySelector('.qa-source').value.trim();
                        const market = row.querySelector('.qa-market').value.trim();
                        const call_description = row.querySelector('.qa-call-description').value.trim();
                        const job_posting_id = row.querySelector('.qa-job-posting').value;
                        const department_id = row.querySelector('.qa-department').value;
                        const status = 'chưa liên hệ';
                        const demand = isMarketing ? row.querySelector('.qa-demand').value : null;

                        if (name || phone) {
                            if (!name || !phone || !job_posting_id || !department_id || !source || (isMarketing && !demand)) {
                                hasError = true;
                                row.classList.add('table-danger');
                            } else {
                                row.classList.remove('table-danger');
                                records.push({
                                    name, phone, source, market, call_description, job_posting_id, department_id, status, demand
                                });
                            }
                        }
                    });

                    if (hasError) {
                        return Swal.fire('Lỗi', 'Vui lòng điền đầy đủ các thông tin bắt buộc cho các dòng đã nhập (Họ tên, SĐT, Chiến dịch, Phòng ban, Nguồn' + (isMarketing ? ', Nhu cầu' : '') + ')', 'error');
                    }

                    if (records.length === 0) {
                        return Swal.fire('Thông báo', 'Vui lòng nhập ít nhất một ứng viên', 'info');
                    }

                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang lưu...';

                    try {
                        const response = await fetch(IMPORT_JSON_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                records,
                                demand: isMarketing ? null : 'Việc làm trong nước'
                            })
                        });
                        const result = await response.json();

                        if (result.success) {
                            showImportResult(result);
                        } else {
                            Swal.fire('Lỗi', result.message, 'error');
                            btnSubmit.disabled = false;
                            btnSubmit.innerHTML = '<i class="fas fa-save me-1"></i> Lưu tất cả';
                        }
                    } catch (err) {
                        Swal.fire('Lỗi', 'Có lỗi kết nối máy chủ.', 'error');
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = '<i class="fas fa-save me-1"></i> Lưu tất cả';
                    }
                });
            }

            // --- Shared Import Result Handler ---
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



            // --- Bulk Assignment Logic ---
            const checkAll = document.getElementById('select-all');
            const itemCheckboxes = document.querySelectorAll('.item-checkbox');
            const bulkBar = document.getElementById('bulk-assign-bar');
            const selectedCountDiv = document.getElementById('selected-count');
            const btnExecuteAssign = document.getElementById('btn-execute-assign');
            const btnExecuteAssignDept = document.getElementById('btn-execute-assign-dept');
            const btnCancelAssign = document.getElementById('btn-cancel-assign');
            const bulkRecruiterSelect = document.getElementById('bulk-recruiter-id');
            const bulkDeptSelect = document.getElementById('bulk-department-id');
            const bulkDemandSelect = document.getElementById('bulk-demand-id');
            const bulkJobPostingSelect = document.getElementById('bulk-job-posting-id');
            const btnExecuteDemand = document.getElementById('btn-execute-demand');
            const btnExecuteCampaign = document.getElementById('btn-execute-campaign');

            function updateBulkBar() {
                const checkedCount = document.querySelectorAll('.item-checkbox:checked').length;
                const totalCount = document.querySelectorAll('.item-checkbox').length;
                if (!bulkBar) return;

                if (checkedCount > 0) {
                    bulkBar.style.display = 'block';
                    selectedCountDiv.innerText = `${checkedCount} ứng viên đã chọn`;
                } else {
                    bulkBar.style.display = 'none';
                }
            }

            if (checkAll) {
                checkAll.addEventListener('change', function() {
                    itemCheckboxes.forEach(cb => {
                        cb.checked = this.checked;
                        const row = cb.closest('tr');
                        if (this.checked) row.classList.add('bg-light');
                        else row.classList.remove('bg-light');
                    });
                    updateBulkBar();
                });
            }

            itemCheckboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const row = this.closest('tr');
                    if (this.checked) row.classList.add('bg-light');
                    else row.classList.remove('bg-light');
                    
                    updateBulkBar();
                    
                    // Check if all are checked
                    if (checkAll) {
                        checkAll.checked = (document.querySelectorAll('.applicant-checkbox:checked').length === itemCheckboxes.length);
                    }
                });
            });

            if (btnCancelAssign) {
                btnCancelAssign.addEventListener('click', function() {
                    itemCheckboxes.forEach(cb => {
                        cb.checked = false;
                        cb.closest('tr').classList.remove('bg-light');
                    });
                    if (checkAll) checkAll.checked = false;
                    updateBulkBar();
                });
            }

            if (btnExecuteAssign) {
                btnExecuteAssign.addEventListener('click', function() {
                    const recruiterId = bulkRecruiterSelect.value;
                    if (!recruiterId) {
                        Swal.fire('Chú ý', 'Vui lòng chọn nhân viên để phân công', 'warning');
                        return;
                    }

                    const selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(cb => cb.value);

                    Swal.fire({
                        title: 'Xác nhận phân công?',
                        text: `Bạn đang phân công ${selectedIds.length} ứng viên cho nhân viên đã chọn.`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Đồng ý',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            btnExecuteAssign.disabled = true;
                            btnExecuteAssign.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang xử lý...';

                            fetch(`{{ route('admin.applicants.bulk-assign') }}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    ids: selectedIds,
                                    recruiter_id: recruiterId
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                btnExecuteAssign.disabled = false;
                                btnExecuteAssign.innerHTML = '<i class="fas fa-user-check me-1"></i> Phân công';

                                if (data.success) {
                                    Swal.fire('Thành công', data.message, 'success').then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra', 'error');
                                }
                            })
                            .catch(error => {
                                btnExecuteAssign.disabled = false;
                                btnExecuteAssign.innerHTML = '<i class="fas fa-user-check me-1"></i> Phân công';
                                console.error('Error:', error);
                                Swal.fire('Lỗi', 'Không thể kết nối với máy chủ', 'error');
                            });
                        }
                    });
                });
            }

            if (btnExecuteAssignDept) {
                btnExecuteAssignDept.addEventListener('click', function() {
                    const deptId = bulkDeptSelect.value;
                    if (!deptId) {
                        Swal.fire('Chú ý', 'Vui lòng chọn Phòng ban để gán', 'warning');
                        return;
                    }

                    const selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(cb => cb.value);

                    Swal.fire({
                        title: 'Xác nhận gán phòng ban?',
                        text: `Bạn đang gán ${selectedIds.length} ứng viên vào phòng ban đã chọn.`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Đồng ý',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            btnExecuteAssignDept.disabled = true;
                            btnExecuteAssignDept.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang xử lý...';

                            fetch(`{{ route('admin.applicants.bulk-assign-dept') }}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    ids: selectedIds,
                                    department_id: deptId
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                btnExecuteAssignDept.disabled = false;
                                btnExecuteAssignDept.innerHTML = '<i class="fas fa-sitemap me-1"></i> Phân phòng';

                                if (data.success) {
                                    Swal.fire('Thành công', data.message, 'success').then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra', 'error');
                                }
                            })
                            .catch(error => {
                                btnExecuteAssignDept.disabled = false;
                                btnExecuteAssignDept.innerHTML = '<i class="fas fa-sitemap me-1"></i> Phân phòng';
                                console.error('Error:', error);
                                Swal.fire('Lỗi', 'Không thể kết nối với máy chủ', 'error');
                            });
                        }
                    });
                });
            }

            if (btnExecuteDemand) {
                btnExecuteDemand.addEventListener('click', function() {
                    const demand = bulkDemandSelect.value;
                    if (!demand) {
                        Swal.fire('Chú ý', 'Vui lòng chọn Nhu cầu', 'warning');
                        return;
                    }

                    const selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(cb => cb.value);

                    Swal.fire({
                        title: 'Xác nhận cập nhật nhu cầu?',
                        text: `Bạn đang cập nhật nhu cầu cho ${selectedIds.length} ứng viên thành "${demand}".`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Đồng ý',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            btnExecuteDemand.disabled = true;
                            btnExecuteDemand.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang xử lý...';

                            fetch(`{{ route('admin.applicants.bulk-demand') }}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    ids: selectedIds,
                                    demand: demand
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                btnExecuteDemand.disabled = false;
                                btnExecuteDemand.innerHTML = '<i class="fas fa-tag me-1"></i> Nhu cầu';

                                if (data.success) {
                                    Swal.fire('Thành công', data.message, 'success').then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra', 'error');
                                }
                            })
                            .catch(error => {
                                btnExecuteDemand.disabled = false;
                                btnExecuteDemand.innerHTML = '<i class="fas fa-tag me-1"></i> Nhu cầu';
                                console.error('Error:', error);
                                Swal.fire('Lỗi', 'Không thể kết nối với máy chủ', 'error');
                            });
                        }
                    });
                });
            }

            if (btnExecuteCampaign) {
                btnExecuteCampaign.addEventListener('click', function() {
                    const jobPostingId = bulkJobPostingSelect.value;
                    if (!jobPostingId) {
                        Swal.fire('Chú ý', 'Vui lòng chọn Chiến dịch', 'warning');
                        return;
                    }

                    const selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(cb => cb.value);

                    Swal.fire({
                        title: 'Xác nhận gán chiến dịch?',
                        text: `Bạn đang gán ${selectedIds.length} ứng viên vào chiến dịch đã chọn.`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Đồng ý',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            btnExecuteCampaign.disabled = true;
                            btnExecuteCampaign.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang xử lý...';

                            fetch(`{{ route('admin.applicants.bulk-campaign') }}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    ids: selectedIds,
                                    job_posting_id: jobPostingId
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                btnExecuteCampaign.disabled = false;
                                btnExecuteCampaign.innerHTML = '<i class="fas fa-bullhorn me-1"></i> Gán chiến dịch';

                                if (data.success) {
                                    Swal.fire('Thành công', data.message, 'success').then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra', 'error');
                                }
                            })
                            .catch(error => {
                                btnExecuteCampaign.disabled = false;
                                btnExecuteCampaign.innerHTML = '<i class="fas fa-bullhorn me-1"></i> Gán chiến dịch';
                                console.error('Error:', error);
                                Swal.fire('Lỗi', 'Không thể kết nối với máy chủ', 'error');
                            });
                        }
                    });
                });
            }



        });
    </script>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <script>
        const IMPORT_JSON_URL = "{{ route('admin.applicants.import-json') }}";
        const DEFAULT_DEMAND = @json($defaultDemand ?? null);

        const GENERAL_FIELDS = [{
                key: 'name',
                label: 'Họ tên',
                aliases: ['ho ten', 'name', 'ten', 'ho va ten']
            },
            {
                key: 'phone',
                label: 'SĐT',
                aliases: ['sdt', 'phone', 'dien thoai', 'so dien thoai']
            },
            {
                key: 'email',
                label: 'Email',
                aliases: ['email', 'thu dien tu']
            },
            {
                key: 'job_posting',
                label: 'Tin tuyển dụng',
                aliases: ['tin tuyen dung', 'job', 'vi tri']
            },
            {
                key: 'status',
                label: 'Trạng thái',
                aliases: ['trang thai', 'status']
            },
            {
                key: 'source',
                label: 'Nguồn',
                aliases: ['nguon', 'source']
            },
            {
                key: 'market',
                label: 'Thị trường',
                aliases: ['thi truong', 'market']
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
            },
        ];

        const DATE_FIELDS = [{
                key: 'interview_time',
                label: 'Ngày phỏng vấn',
                aliases: ['ngay phong van', 'phong van', 'interview']
            },
            {
                key: 'onboarding_date',
                label: 'Ngày nhận việc',
                aliases: ['ngay nhan viec', 'nhan viec', 'onboarding']
            },
            {
                key: 'contact_date',
                label: 'Ngày liên hệ',
                aliases: ['ngay lien he', 'lien he', 'contact']
            },
        ];

        const ALL_FIELDS = [...GENERAL_FIELDS, ...DATE_FIELDS];

        let _excelData = [];
        let _excelHeader = [];
        let _mappings = {};

        function handleApplicantExcel(input) {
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

                    // Xử lý Merged Cells nếu có
                    const merges = ws['!merges'] || [];
                    merges.forEach(m => {
                        const val = (rawRows[m.s.r] ? rawRows[m.s.r][m.s.c] : null);
                        for (let r = m.s.r; r <= m.e.r; r++) {
                            if (!rawRows[r]) rawRows[r] = [];
                            for (let c = m.s.c; c <= m.e.c; c++) {
                                if (rawRows[r][c] === undefined || rawRows[r][c] === null || rawRows[r][c] ===
                                    '') {
                                    rawRows[r][c] = val;
                                }
                            }
                        }
                    });

                    // Tìm dòng tiêu đề thực sự (bỏ qua các dòng tiêu đề chung/merged ở trên cùng)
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

                    let headerRows = headerRowIdx + 1; // Dữ liệu sẽ bắt đầu từ dòng kế tiếp

                    const maxCols = rawRows[headerRowIdx] ? rawRows[headerRowIdx].length : 0;

                    _excelHeader = [];
                    for (let c = 0; c < maxCols; c++) {
                        // Chỉ lấy tên cột ở dòng tiêu đề chính xác, tránh lấy cả tên "Cập nhật theo dõi phỏng vấn..."
                        let val = (rawRows[headerRowIdx] ? String(rawRows[headerRowIdx][c] || '').trim() : '');
                        if (val) {
                            _excelHeader.push({
                                idx: c,
                                label: val
                            });
                        }
                    }

                    _excelData = rawRows.slice(headerRows).filter(r => r.some(c => c));

                    Swal.close();
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('importModal')).hide();
                    initApplicantMapper();
                    new bootstrap.Modal(document.getElementById('applicantMapperModal')).show();
                } catch (err) {
                    console.error(err);
                    Swal.fire('Lỗi', 'Không thể xử lý file Excel: ' + err.message, 'error');
                }
                input.value = '';
            };
            reader.readAsArrayBuffer(file);
        }

        function initApplicantMapper() {
            _mappings = {};
            const normalize = s => (s || '').toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(
                /[^a-z0-9]/g, "");

            ALL_FIELDS.forEach(f => {
                _mappings[f.key] = null;
                const aliases = f.aliases || [normalize(f.label || '')].filter(x => x);

                let match = _excelHeader.find(h => {
                    const hNorm = normalize(h.label || '');
                    return aliases.some(a => hNorm === a || hNorm.includes(a));
                });

                if (match) _mappings[f.key] = match.idx;
            });

            renderApplicantMapper();
        }

        function renderApplicantMapper() {
            const mappedIdxs = new Set(Object.values(_mappings).filter(v => v !== null));

            const srcContainer = document.getElementById('excelColsSource');
            srcContainer.innerHTML = '';
            _excelHeader.forEach(h => {
                if (mappedIdxs.has(h.idx)) return;
                srcContainer.appendChild(createExcelChip(h));
            });

            renderTargetFields('generalFieldsTarget', GENERAL_FIELDS, 'col-md-4');
            renderTargetFields('dateFieldsTarget', DATE_FIELDS.map(f => ({
                ...f,
                color: '#f0fdf4'
            })), 'col-md-4');

            document.getElementById('importStatus').innerHTML =
                `<i class="fas fa-list me-1"></i> Tổng cộng <strong>${_excelData.length}</strong> dòng dữ liệu sẵn sàng.`;
        }

        function renderTargetFields(containerId, fields, colClass) {
            const container = document.getElementById(containerId);
            container.innerHTML = '';
            fields.forEach(f => {
                const mappedHeader = _excelHeader.find(h => h.idx === _mappings[f.key]);
                const div = document.createElement('div');
                div.className = colClass;
                div.innerHTML = `
                    <div class="mapping-slot p-2 border rounded-3 position-relative transition-all" 
                         style="background: ${f.color || '#fff'}; min-height: 65px; border-style: ${mappedHeader ? 'solid' : 'dashed'} !important;"
                         ondragover="event.preventDefault(); this.style.borderColor='#4e73df'; this.style.backgroundColor='#eff6ff';"
                         ondragleave="this.style.borderColor='#dee2e6'; this.style.backgroundColor='${f.color || '#fff'}';"
                         ondrop="handleDrop(event, '${f.key}')">
                        <div class="small fw-bold text-muted mb-1" style="font-size: 0.65rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${f.label}">${f.label}</div>
                        <div class="slot-content">
                            ${mappedHeader ? `
                                                        <div class="badge bg-primary text-wrap w-100 p-2 position-relative d-flex align-items-center justify-content-center shadow-sm" style="font-size:0.75rem; min-height: 28px;">
                                                            ${mappedHeader.label}
                                                            <i class="fas fa-times-circle position-absolute top-0 end-0 mt-n1 me-n1 cursor-pointer bg-white rounded-circle text-danger shadow-sm" 
                                                               onclick="unmapField('${f.key}')" style="font-size: 0.9rem;"></i>
                                                        </div>
                                                    ` : `
                                                        <div class="text-muted small opacity-50 py-1" style="font-size:0.7rem;">Kéo thả vào</div>
                                                    `}
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
        }

        function createExcelChip(h) {
            const div = document.createElement('div');
            div.className =
                'excel-chip badge bg-white text-dark shadow-sm border p-2 text-start cursor-grab w-100 mb-1 d-flex align-items-center';
            div.innerHTML =
                `<i class="fas fa-grip-vertical me-2 text-muted opacity-50"></i><span class="text-truncate">${h.label}</span>`;
            div.draggable = true;
            div.ondragstart = (e) => {
                e.dataTransfer.setData('colIdx', h.idx);
            };
            div.onmouseover = () => {
                div.style.borderColor = '#4e73df';
            };
            div.onmouseout = () => {
                div.style.borderColor = '#dee2e6';
            };
            return div;
        }

        function handleDrop(e, fieldKey) {
            e.preventDefault();
            const idx = parseInt(e.dataTransfer.getData('colIdx'));
            if (isNaN(idx)) return;

            Object.keys(_mappings).forEach(k => {
                if (_mappings[k] === idx) _mappings[k] = null;
            });
            _mappings[fieldKey] = idx;
            renderApplicantMapper();
        }

        function unmapField(k) {
            _mappings[k] = null;
            renderApplicantMapper();
        }

        function dropBackToSource(e) {
            e.preventDefault();
            const idx = parseInt(e.dataTransfer.getData('colIdx'));
            if (isNaN(idx)) return;
            Object.keys(_mappings).forEach(k => {
                if (_mappings[k] === idx) _mappings[k] = null;
            });
            renderApplicantMapper();
        }

        async function executeApplicantImport() {
            const records = _excelData.map(row => {
                const obj = {};
                Object.keys(_mappings).forEach(k => {
                    if (_mappings[k] !== null) obj[k] = row[_mappings[k]];
                });
                return obj;
            });

            if (records.length === 0) return Swal.fire('Thông báo', 'Không có dữ liệu để nhập.', 'info');

            Swal.fire({
                title: 'Hệ thống đang nhập dữ liệu...',
                html: `Đang xử lý <b>${records.length}</b> bản ghi. Vui lòng chờ trong giây lát.`,
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                const response = await fetch(IMPORT_JSON_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        records,
                        demand: DEFAULT_DEMAND
                    })
                });
                const result = await response.json();

                if (result.success) {
                    showImportResultGlobal(result);
                } else {
                    Swal.fire('Lỗi', result.message, 'error');
                }
            } catch (err) {
                Swal.fire('Lỗi', 'Có lỗi kết nối máy chủ khi nhập dữ liệu.', 'error');
            }
        }

        function showImportResultGlobal(res) {
            const dups = res.duplicates || [];
            if (dups.length === 0) {
                return Swal.fire('Đã nhập', res.message, 'success').then(() => location.reload());
            }
            const maxShow = 5;
            let html = '';
            if (res.count > 0) {
                html += `<div class="alert alert-success py-2 mb-3 text-start"><i class="fas fa-check-circle me-1"></i> Nhập thành công <strong>${res.count}</strong> bản ghi.</div>`;
            }
            html += `<div class="alert alert-warning py-2 mb-2 text-start"><i class="fas fa-exclamation-triangle me-1"></i> Có <strong>${dups.length}</strong> dòng bị trùng lặp và đã bỏ qua:</div>`;
            html += '<div id="dupListShortG" style="max-height:250px;overflow-y:auto;">';
            dups.slice(0, maxShow).forEach((d, i) => {
                html += `<div class="border rounded p-2 mb-1 text-start bg-light" style="font-size:0.8rem;">`
                    + `<strong>${i+1}. ${d.name}</strong>${d.phone ? ` <span class="text-muted">(${d.phone})</span>` : ''}`
                    + `<div class="text-muted mt-1" style="font-size:0.75rem;">${d.detail}</div>`
                    + `</div>`;
            });
            html += '</div>';
            if (dups.length > maxShow) {
                html += `<div id="dupListMoreG" style="display:none;max-height:250px;overflow-y:auto;">`;
                dups.slice(maxShow).forEach((d, i) => {
                    html += `<div class="border rounded p-2 mb-1 text-start bg-light" style="font-size:0.8rem;">`
                        + `<strong>${maxShow+i+1}. ${d.name}</strong>${d.phone ? ` <span class="text-muted">(${d.phone})</span>` : ''}`
                        + `<div class="text-muted mt-1" style="font-size:0.75rem;">${d.detail}</div>`
                        + `</div>`;
                });
                html += '</div>';
                html += `<button class="btn btn-sm btn-outline-secondary mt-2 w-100" onclick="document.getElementById('dupListMoreG').style.display='block';this.style.display='none';">`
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
    </script>

@endpush
@include('admin.partials.bulk_action_js')
