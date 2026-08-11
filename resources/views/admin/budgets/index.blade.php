@extends('layouts.admin')

@section('title', 'Quản lý ngân sách Marketing')

@section('styles')
    <style>
        .budget-row:hover td {
            background-color: rgba(13, 110, 253, 0.04) !important;
        }

        .table> :not(caption)>*>* {
            padding: 1rem;
        }

        .transition-icon {
            transition: transform 0.2s ease;
        }

        .shadow-inner {
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .chart-card {
            background: #fff;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .chart-card:hover {
            box-shadow: 0 8px 24px rgba(13, 110, 253, 0.1) !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Ngân sách Marketing</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Hệ thống</a></li>
                        <li class="breadcrumb-item active">Marketing</li>
                        <li class="breadcrumb-item active">Ngân sách</li>
                    </ol>
                </nav>
            </div>
            <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal"
                data-bs-target="#createBudgetModal">
                <i class="fas fa-plus me-2"></i> Thêm ngân sách
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Overview Dashboard Section --}}
        {{-- Unified Dashboard Filters --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <div class="row g-3 align-items-end">
                    <div class="col-12 mb-3">
                        <label class="small fw-bold text-muted mb-1 d-block text-uppercase">Phạm vi thời gian</label>
                        <div class="input-group input-group-sm" style="max-width: 300px;">
                            <input type="date" id="dash-start-date" class="form-control border-0 bg-light rounded-start" value="{{ now()->subDays(13)->format('Y-m-d') }}">
                            <span class="input-group-text border-0 bg-light">-</span>
                            <input type="date" id="dash-end-date" class="form-control border-0 bg-light rounded-end" value="{{ now()->format('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="small fw-bold text-muted mb-2 d-block text-uppercase">Nguồn dữ liệu</label>
                        <div class="d-flex flex-wrap gap-2" id="dash-source-filters">
                            @foreach($workerSources as $src)
                                <div class="form-check form-check-inline m-0">
                                    <input class="btn-check dash-source-checkbox" type="checkbox" id="dash-src-{{ $loop->index }}" value="{{ $src }}" checked autocomplete="off">
                                    <label class="btn btn-xs btn-outline-primary rounded-pill px-3 py-1 fw-bold shadow-sm" for="dash-src-{{ $loop->index }}" style="font-size: 0.75rem;">
                                        {{ $src }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            {{-- Row 1: Source and Team --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="fas fa-wave-square me-2 text-primary"></i>Diễn biến theo Nguồn
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="overview-source-chart" style="min-height: 300px;"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="fas fa-chart-bar me-2 text-success"></i>Sản lượng Team
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="overview-team-chart" style="min-height: 300px;"></div>
                    </div>
                </div>
            </div>

            {{-- Row 2: Budget Trend and Campaign Distribution --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="fas fa-dollar-sign me-2 text-danger"></i>Biến động Ngân sách (VNĐ)
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="overview-budget-chart" style="min-height: 300px;"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="fas fa-chart-pie me-2 text-warning"></i>Phân bổ Chiến dịch
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="overview-campaign-dist-chart" style="min-height: 300px;"></div>
                    </div>
                </div>
            </div>

            {{-- Row 3: Employee Comparison --}}
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold mb-0 text-info">
                            <i class="fas fa-user-friends me-2"></i>So sánh hiệu suất Nhân viên
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="overview-employee-chart" style="min-height: 300px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center px-4">
                <h5 class="fw-bold mb-0">Danh sách ngân sách</h5>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#createBudgetModal">
                    <i class="fas fa-plus me-1"></i> Thêm mới
                </button>
            </div>
            <div class="card-body p-4 pt-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>STT</th>
                                <th>Tên ngân sách</th>
                                <th>Nguồn dữ liệu</th>
                                <th>Tổng ngân sách</th>
                                <th>Ngày áp dụng</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($budgets as $index => $budget)
                                <tr class="budget-row" data-id="{{ $budget->id }}" style="cursor: pointer;"
                                    title="Nhấn để xem chi tiết chiến dịch">
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $budget->name }}</div>
                                    </td>
                                    <td>
                                        @if($budget->source)
                                            <span class="badge rounded-pill" style="background-color:#e0f0ff; color:#0066cc; font-size:0.8rem;">
                                                <i class="fas fa-tag me-1"></i>{{ $budget->source }}
                                            </span>
                                        @else
                                            <span class="text-muted small">Chưa chọn</span>
                                        @endif
                                    <td>
                                        <div class="fw-bold text-success">
                                            {{ number_format($budget->total_amount, 0, ',', '.') }} VNĐ</div>
                                    </td>
                                    <td>
                                        @if ($budget->date)
                                            <div class="d-flex align-items-center text-muted small">
                                                <i class="far fa-calendar-alt me-2"></i>
                                                {{ \Carbon\Carbon::parse($budget->date)->format('d/m/Y') }}
                                            </div>
                                        @else
                                            <span class="badge bg-light text-secondary">Không xác định</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.budgets.export', $budget->id) }}"
                                            class="btn btn-sm btn-outline-success border-2 rounded-circle me-1"
                                            title="Xuất báo cáo Excel">
                                            <i class="fas fa-file-excel"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-primary border-2 rounded-circle me-1 edit-btn"
                                            data-bs-toggle="modal" data-bs-target="#editBudgetModal"
                                            data-id="{{ $budget->id }}" data-name="{{ $budget->name }}"
                                            data-source="{{ $budget->source }}"
                                            data-total_amount="{{ (int) $budget->total_amount }}"
                                            data-date="{{ $budget->date }}" title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                                {{-- Expandable Campaigns Row --}}
                                <tr id="campaigns-{{ $budget->id }}" class="campaigns-row d-none"
                                    style="background-color: #f8f9fa;">
                                    <td colspan="6" class="p-0 border-0">
                                        <div
                                            class="p-4 border-start border-4 border-primary m-2 shadow-sm rounded-end bg-white">
                                            
                                            {{-- Charts Dashboard Row 1 --}}
                                            <div class="row mb-4">
                                                <div class="col-lg-6 mb-3 mb-lg-0">
                                                    <div class="chart-card border p-3 h-100 shadow-sm">
                                                        <h6 class="fw-bold text-muted small text-uppercase mb-3">
                                                            <i class="fas fa-chart-pie me-2 text-primary"></i>Phân bổ ngân sách (VNĐ)
                                                        </h6>
                                                        <div id="allocation-chart-{{ $budget->id }}" style="min-height: 250px;"></div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="chart-card border p-3 h-100 shadow-sm">
                                                        <h6 class="fw-bold text-muted small text-uppercase mb-3">
                                                            <i class="fas fa-chart-bar me-2 text-success"></i>Hiệu quả CPA (VNĐ/Ứng viên)
                                                        </h6>
                                                        <div id="cpa-chart-{{ $budget->id }}" style="min-height: 250px;"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Charts Dashboard Row 2 (Trend & User Performance) --}}
                                            <div class="row mb-4">
                                                <div class="col-lg-12">
                                                    <div class="chart-card border p-3 h-100 shadow-sm">
                                                        <h6 class="fw-bold text-muted small text-uppercase mb-3">
                                                            <i class="fas fa-users me-2 text-warning"></i>Hiệu suất nhân viên nhập liệu
                                                        </h6>
                                                        <div id="user-chart-{{ $budget->id }}" style="min-height: 250px;"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="fw-bold text-primary mb-0"><i class="fas fa-bullhorn me-2"></i>Chi
                                                    tiết chiến dịch & ứng viên</h6>
                                                <button type="button" class="btn btn-sm btn-outline-primary shadow-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#allocateCampaignModal-{{ $budget->id }}">
                                                    <i class="fas fa-plus me-1"></i> Thêm chiến dịch
                                                </button>
                                            </div>
                                            <div class="alert alert-info py-2 px-3 mb-3 small d-flex align-middle">
                                                <i class="fas fa-info-circle me-2 mt-1"></i>
                                                <span>Số lượng ứng viên được tính theo <b>Nguồn dữ liệu</b> <span class="badge rounded-pill" style="background-color:#e0f0ff;color:#0066cc;">{{ $budget->source }}</span> và <b>Ngày áp dụng</b> <span class="badge rounded-pill bg-light text-dark">{{ $budget->date ? \Carbon\Carbon::parse($budget->date)->format('d/m/Y') : 'Không giới hạn' }}</span>.</span>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0 align-middle">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th class="small text-muted py-2">Tên chiến dịch</th>
                                                            <th class="small text-muted py-2 text-center" style="width: 100px;">Ứng viên</th>
                                                            <th class="small text-muted py-2" style="width: 120px;">Ngân sách (VNĐ)</th>
                                                            <th class="small text-muted py-2" style="width: 120px;">Đã tiêu (VNĐ)</th>
                                                            <th class="small text-muted py-2" style="width: 100px;">Tin nhắn</th>
                                                            <th class="small text-muted py-2">Hiệu quả</th>
                                                            <th class="small text-muted py-2 text-center" style="width: 80px;">Lưu</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($budget->jobPostings as $campaign)
                                                            @php
                                                                $allocated = $campaign->pivot->allocated_budget ?? 0;
                                                                $spent = $campaign->pivot->spent_budget ?? 0;
                                                                $messages = $campaign->pivot->message_count ?? 0;
                                                                $remaining = $allocated - $spent;
                                                                $stats = $budgetWorkerStats[$budget->id][$campaign->id] ?? null;
                                                                $totalWorkers = $stats['total'] ?? 0;
                                                                $cpa = $totalWorkers > 0 ? $spent / $totalWorkers : 0;
                                                                $cpm = $messages > 0 ? $spent / $messages : 0;
                                                                $uvtnRatio = $messages > 0 ? ($totalWorkers / $messages) * 100 : 0;
                                                            @endphp
                                                            <tr class="campaign-row" style="cursor: pointer;"
                                                                title="Nhấn để xem chi tiết ứng viên"
                                                                data-target="#stats-{{ $budget->id }}-{{ $campaign->id }}">
                                                                <td class="fw-bold text-dark"
                                                                    style="font-size: 0.9rem; vertical-align: middle;">
                                                                    <i class="fas fa-chevron-right me-1 small text-muted transition-icon"></i> {{ $campaign->name }}
                                                                </td>
                                                                <td class="text-center" style="vertical-align: middle;">
                                                                    <div class="fw-bold text-primary">{{ number_format($totalWorkers) }}</div>
                                                                    <div class="small text-muted" style="font-size: 0.7rem;">UV</div>
                                                                </td>
                                                                <td style="font-size: 0.9rem; vertical-align: middle;">
                                                                    <input type="number"
                                                                        form="update-campaign-{{ $budget->id }}-{{ $campaign->id }}"
                                                                        name="allocated_budget" value="{{ $allocated }}"
                                                                        class="form-control form-control-sm text-primary fw-bold"
                                                                        style="min-width: 100px" min="0" required>
                                                                </td>
                                                                <td style="font-size: 0.9rem; vertical-align: middle;">
                                                                    <input type="number"
                                                                        form="update-campaign-{{ $budget->id }}-{{ $campaign->id }}"
                                                                        name="spent_budget" value="{{ $spent }}"
                                                                        class="form-control form-control-sm text-danger fw-bold"
                                                                        style="min-width: 100px" min="0" required>
                                                                </td>
                                                                <td style="font-size: 0.9rem; vertical-align: middle;">
                                                                    <input type="number"
                                                                        form="update-campaign-{{ $budget->id }}-{{ $campaign->id }}"
                                                                        name="message_count" value="{{ $messages }}"
                                                                        class="form-control form-control-sm text-info fw-bold"
                                                                        style="min-width: 80px" min="0" required>
                                                                </td>
                                                                <td style="vertical-align: middle;">
                                                                    <div class="d-flex flex-column gap-1">
                                                                        @if($totalWorkers > 0)
                                                                            <span class="badge bg-light text-secondary border small text-start">
                                                                                CPA: {{ number_format($cpa, 0, ',', '.') }}đ
                                                                            </span>
                                                                        @endif
                                                                        @if($messages > 0)
                                                                            <span class="badge bg-light-subtle text-info border small text-start" style="background-color: #f0faff;">
                                                                                CPM: {{ number_format($cpm, 0, ',', '.') }}đ
                                                                            </span>
                                                                            <span class="badge bg-light-subtle text-success border small text-start" style="background-color: #f0fff4;">
                                                                                UV/TN: {{ number_format($uvtnRatio, 1) }}%
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                                <td class="text-center" style="vertical-align: middle;">
                                                                    <form
                                                                        id="update-campaign-{{ $budget->id }}-{{ $campaign->id }}"
                                                                        action="{{ route('admin.budgets.update-campaign', [$budget->id, $campaign->id]) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <button type="submit"
                                                                            class="btn btn-sm btn-primary shadow-sm"
                                                                            title="Lưu thông tin"><i
                                                                                class="fas fa-save"></i></button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <tr id="stats-{{ $budget->id }}-{{ $campaign->id }}" class="stats-row d-none">
                                                                <td colspan="7" class="p-0 border-0">
                                                                    <div class="bg-light p-3 border-bottom shadow-inner">
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <span class="badge bg-dark me-2">Phân tích trạng thái ứng viên</span>
                                                                            <span class="small text-muted">(Phòng ban ngân sách & Thời gian áp dụng)</span>
                                                                        </div>
                                                                        <div class="row g-2">
                                                                            @if($stats && !empty($stats['statuses']))
                                                                                @foreach($stats['statuses'] as $status => $count)
                                                                                    <div class="col-md-3">
                                                                                        <div class="bg-white p-2 rounded border-start border-3 border-info d-flex justify-content-between align-items-center shadow-sm">
                                                                                            <span class="small text-truncate me-2" title="{{ $status }}">{{ $status }}</span>
                                                                                            <span class="fw-bold text-primary">{{ number_format($count) }}</span>
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            @else
                                                                                <div class="col-12 py-2 text-center text-muted small">
                                                                                    <i class="fas fa-user-slash me-1"></i> Không có dữ liệu ứng viên phù hợp.
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="7"
                                                                    class="text-center text-muted py-3 small">Chưa có chiến
                                                                    dịch nào sử dụng ngân sách này.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="text-center py-5">
                                            <img src="{{ asset('img/empty-state.png') }}"
                                                onerror="this.src='https://icons.getbootstrap.com/assets/icons/inbox.svg';"
                                                alt="Empty" style="width: 80px; opacity: 0.2; margin-bottom: 1rem;">
                                            <h5 class="mt-4 text-muted">Chưa có ngân sách nào</h5>
                                            <p class="text-muted small">Hãy thêm ngân sách để bắt đầu phân bổ cho các chiến
                                                dịch marketing.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Create Budget -->
    <div class="modal fade" id="createBudgetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Thông tin ngân sách mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.budgets.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Tên ngân sách <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0 p-3 rounded-3"
                                placeholder="Vd: Tháng 4/2026, Chạy quảng cáo Tiktok..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Nguồn dữ liệu <span class="text-danger">*</span></label>
                            <select name="source" class="form-select bg-light border-0 p-3 rounded-3" required>
                                <option value="">-- Chọn nguồn dữ liệu --</option>
                                @foreach($workerSources as $src)
                                    <option value="{{ $src }}">{{ $src }}</option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted">Chỉ hiển thị các nguồn đã có dữ liệu trong hệ thống.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Tổng ngân sách (VNĐ) <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="create_total_amount_visible"
                                class="form-control bg-light border-0 p-3 rounded-3" placeholder="Vd: 5.000.000" required>
                            <input type="hidden" name="total_amount" id="create_total_amount">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Ngày áp dụng</label>
                            <input type="date" name="date"
                                class="form-control bg-light border-0 p-3 rounded-3">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-link link-secondary text-decoration-none"
                            data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Lưu ngân sách</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Budget -->
    <div class="modal fade" id="editBudgetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Cập nhật ngân sách</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editBudgetForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Tên ngân sách <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name"
                                class="form-control bg-light border-0 p-3 rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Nguồn dữ liệu <span class="text-danger">*</span></label>
                            <select name="source" id="edit_source" class="form-select bg-light border-0 p-3 rounded-3" required>
                                <option value="">-- Chọn nguồn dữ liệu --</option>
                                @foreach($workerSources as $src)
                                    <option value="{{ $src }}">{{ $src }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Tổng ngân sách (VNĐ) <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="edit_total_amount_visible"
                                class="form-control bg-light border-0 p-3 rounded-3" required>
                            <input type="hidden" name="total_amount" id="edit_total_amount">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Ngày áp dụng</label>
                            <input type="date" name="date" id="edit_date"
                                class="form-control bg-light border-0 p-3 rounded-3">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-link link-secondary text-decoration-none"
                            data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($budgets as $budget)
        <!-- Modal Allocate Campaign to Budget -->
        <div class="modal fade" id="allocateCampaignModal-{{ $budget->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Phân bổ ngân sách chiến dịch</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.budgets.allocate-campaign', $budget) }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Từ ngân sách <span
                                        class="text-primary">{{ $budget->name }}</span></label>
                                <p class="small text-muted mb-0">Còn lại khoảng: <b
                                        class="text-success">{{ number_format($budget->total_amount - $budget->jobPostings->sum('pivot.allocated_budget'), 0, ',', '.') }}
                                        VNĐ</b></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Chọn chiến dịch<span
                                        class="text-danger">*</span></label>
                                <select name="job_posting_id" class="form-select bg-light border-0 p-3 rounded-3"
                                    required>
                                    <option value="">-- Chọn chiến dịch cần chạy quảng cáo --</option>
                                    @foreach ($jobPostings as $jobPosting)
                                        <option value="{{ $jobPosting->id }}">{{ $jobPosting->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Ngân sách cấp (VNĐ) <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="allocated_budget"
                                    class="form-control bg-light border-0 p-3 rounded-3" placeholder="Vd: 2000000"
                                    min="0" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Số tin nhắn ban đầu</label>
                                <input type="number" name="message_count"
                                    class="form-control bg-light border-0 p-3 rounded-3" placeholder="Vd: 100"
                                    min="0" value="0">
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-link link-secondary text-decoration-none"
                                data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Phân bổ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @php
                $data = $budgets->mapWithKeys(function($b) use ($budgetWorkerStats, $budgetUserStats) {
                    $campaignsData = $b->jobPostings->map(function($jp) use ($b, $budgetWorkerStats) {
                        $stats = $budgetWorkerStats[$b->id][$jp->id] ?? null;
                        $total = $stats['total'] ?? 0;
                        $spent = $jp->pivot->spent_budget ?? 0;
                        $messages = $jp->pivot->message_count ?? 0;
                        return [
                            'name' => $jp->name,
                            'allocated' => (float)$jp->pivot->allocated_budget,
                            'spent' => (float)$spent,
                            'total_workers' => $total,
                            'messages' => (int)$messages,
                            'cpa' => $total > 0 ? (float)($spent / $total) : 0,
                            'cpm' => $messages > 0 ? (float)($spent / $messages) : 0
                        ];
                    });

                    // Aggregate user stats for all campaigns in this budget
                    $flatUsers = [];
                    foreach($b->jobPostings as $jp) {
                        $uStats = $budgetUserStats[$b->id][$jp->id] ?? [];
                        foreach($uStats as $u) {
                            $flatUsers[$u['name']] = ($flatUsers[$u['name']] ?? 0) + $u['count'];
                        }
                    }
                    arsort($flatUsers);
                    $userNames = array_keys($flatUsers);
                    $userCounts = array_values($flatUsers);

                    return [$b->id => [
                        'campaigns' => $campaignsData,
                        'users' => ['names' => $userNames, 'counts' => $userCounts]
                    ]];
                });
            @endphp
            const chartData = {!! json_encode($data) !!};

            const initializedCharts = new Set();

            // Handle row click to toggle campaigns detail row
            document.querySelectorAll('.budget-row').forEach(row => {
                row.addEventListener('click', function(e) {
                    // Ignore click if it's on a button, form, or edit button
                    if (e.target.closest('.edit-btn') || e.target.closest('form')) {
                        return;
                    }
                    const budgetId = this.dataset.id;
                    const targetRowId = 'campaigns-' + budgetId;
                    const targetRow = document.getElementById(targetRowId);

                    if (targetRow) {
                        if (targetRow.classList.contains('d-none')) {
                            // Collapse all open rows first for a cleaner look
                            document.querySelectorAll('.campaigns-row').forEach(r => r.classList
                                .add('d-none'));
                            // Open the target row
                            targetRow.classList.remove('d-none');

                            // Initialize charts if opening for the first time
                            if (!initializedCharts.has(budgetId)) {
                                initBudgetCharts(budgetId, chartData[budgetId]);
                                initializedCharts.add(budgetId);
                            }
                        } else {
                            targetRow.classList.add('d-none');
                        }
                    }
                });
            });

            function initBudgetCharts(budgetId, bData) {
                if (!bData || !bData.campaigns || bData.campaigns.length === 0) return;
                const campaignData = bData.campaigns;

                // 1. Allocation Donut Chart
                const allocationOptions = {
                    series: campaignData.map(c => c.allocated),
                    labels: campaignData.map(c => c.name),
                    chart: {
                        type: 'donut',
                        height: 250,
                        fontFamily: 'Inter, sans-serif'
                    },
                    colors: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6610f2', '#6f42c1', '#e83e8c', '#fd7e14'],
                    dataLabels: { enabled: false },
                    legend: { position: 'bottom', fontSize: '12px' },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return new Intl.NumberFormat('vi-VN').format(val) + ' đ';
                            }
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '65%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        label: 'Tổng cấp',
                                        formatter: function(w) {
                                            const total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                            return new Intl.NumberFormat('vi-VN').format(total) + 'đ';
                                        }
                                    }
                                }
                            }
                        }
                    }
                };
                new ApexCharts(document.querySelector(`#allocation-chart-${budgetId}`), allocationOptions).render();

                // 2. CPA Bar Chart
                const cpaOptions = {
                    series: [{
                        name: 'CPA',
                        data: campaignData.map(c => c.cpa)
                    }],
                    chart: {
                        type: 'bar',
                        height: 250,
                        toolbar: { show: false },
                        fontFamily: 'Inter, sans-serif'
                    },
                    colors: ['#20c997'],
                    plotOptions: {
                        bar: {
                            borderRadius: 6,
                            columnWidth: '40%',
                            dataLabels: { position: 'top' }
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function(val) {
                            return new Intl.NumberFormat('vi-VN').format(val);
                        },
                        offsetY: -20,
                        style: { fontSize: '10px', colors: ["#304758"] }
                    },
                    xaxis: {
                        categories: campaignData.map(c => c.name),
                        labels: { style: { fontSize: '10px' } }
                    },
                    yaxis: {
                        labels: {
                            formatter: function(val) {
                                return new Intl.NumberFormat('vi-VN').format(val);
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return new Intl.NumberFormat('vi-VN').format(val) + ' đ/v';
                            }
                        }
                    }
                };
                new ApexCharts(document.querySelector(`#cpa-chart-${budgetId}`), cpaOptions).render();



                // 4. User Performance Chart
                const userOptions = {
                    series: [{
                        name: 'Ứng viên nhập',
                        data: bData.users.counts
                    }],
                    chart: {
                        type: 'bar',
                        height: 250,
                        toolbar: { show: false },
                        fontFamily: 'Inter, sans-serif'
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 4,
                            barHeight: '60%'
                        }
                    },
                    colors: ['#ffc107'],
                    dataLabels: { enabled: true },
                    xaxis: {
                        categories: bData.users.names,
                        labels: { style: { fontSize: '10px' } }
                    }
                };
                new ApexCharts(document.querySelector(`#user-chart-${budgetId}`), userOptions).render();
            }

            const editBtns = document.querySelectorAll('.edit-btn');
            const editForm = document.getElementById('editBudgetForm');

            editBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const source = this.dataset.source;
                    const total = this.dataset.total_amount;
                    const date = this.dataset.date;

                    document.getElementById('edit_name').value = name;
                    document.getElementById('edit_total_amount').value = total;
                    if (typeof syncEditTotalAmount === 'function') syncEditTotalAmount();
                    document.getElementById('edit_date').value = date ? date : '';

                    // Set source select value
                    const sourceSelect = document.getElementById('edit_source');
                    if (sourceSelect) {
                        sourceSelect.value = source || '';
                    }

                    editForm.action = `/admin/budgets/${id}`;
                });
            });

            // Budget Thousand Separator Formatting JS
            const createTotalVis = document.getElementById('create_total_amount_visible');
            const createTotalRaw = document.getElementById('create_total_amount');
            const editTotalVis = document.getElementById('edit_total_amount_visible');
            const editTotalRaw = document.getElementById('edit_total_amount');

            function formatNumberString(val) {
                let clean = val.replace(/\D/g, '');
                if (clean === '') return '';
                let num = parseInt(clean, 10);
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function handleInput(visInput, rawInput) {
                let rawVal = visInput.value.replace(/\D/g, '');
                if (rawVal === '') rawVal = '0';
                rawInput.value = rawVal;

                let formatted = formatNumberString(visInput.value);
                if (document.activeElement === visInput) {
                    let cursorPosition = visInput.selectionStart;
                    let originalLength = visInput.value.length;
                    visInput.value = formatted;
                    let newLength = formatted.length;
                    let diff = newLength - originalLength;
                    let newCursorPosition = cursorPosition + diff;
                    visInput.setSelectionRange(newCursorPosition, newCursorPosition);
                } else {
                    visInput.value = formatted;
                }
            }

            if (createTotalVis && createTotalRaw) {
                createTotalVis.addEventListener('input', () => handleInput(createTotalVis, createTotalRaw));
                const createModalEl = document.getElementById('createBudgetModal');
                if (createModalEl) {
                    createModalEl.addEventListener('shown.bs.modal', function () {
                        createTotalVis.value = '';
                        createTotalRaw.value = '';
                        createTotalVis.focus();
                    });
                }
            }

            window.syncEditTotalAmount = function() {
                if (editTotalVis && editTotalRaw) {
                    editTotalVis.value = formatNumberString(editTotalRaw.value);
                }
            }

            if (editTotalVis && editTotalRaw) {
                editTotalVis.addEventListener('input', () => handleInput(editTotalVis, editTotalRaw));
            }

            // Handle campaign row click to toggle stats
            document.querySelectorAll('.campaign-row').forEach(row => {
                row.addEventListener('click', function(e) {
                    if (e.target.closest('input') || e.target.closest('button') || e.target.closest('form')) {
                        return;
                    }
                    const targetId = this.dataset.target;
                    const target = document.querySelector(targetId);
                    const icon = this.querySelector('.transition-icon');

                    if (target) {
                        target.classList.toggle('d-none');
                        if (icon) {
                            if (target.classList.contains('d-none')) {
                                icon.style.transform = 'rotate(0deg)';
                            } else {
                                icon.style.transform = 'rotate(90deg)';
                            }
                        }
                    }
                });
            });

            // --- OVERVIEW DASHBOARD LOGIC ---
            
            // --- OVERVIEW DASHBOARD LOGIC ---
            
            let sourceChart, teamChart, employeeChart, budgetChart, campaignDistChart;

            function initOverviewCharts() {
                const baseOptions = {
                    series: [],
                    chart: { toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    grid: { borderColor: '#f1f1f1' },
                    xaxis: { type: 'datetime', labels: { format: 'dd/MM' } },
                    noData: { 
                        text: 'Đang tải dữ liệu...',
                        align: 'center',
                        verticalAlign: 'middle',
                        style: { color: '#666', fontSize: '14px' }
                    }
                };

                // 1. Source Chart (Area)
                sourceChart = new ApexCharts(document.querySelector("#overview-source-chart"), {
                    ...baseOptions,
                    chart: { ...baseOptions.chart, type: 'area', height: 300 },
                    colors: ['#0d6efd', '#6610f2', '#6f42c1', '#e83e8c', '#fd7e14', '#ffc107', '#198754', '#20c997'],
                    fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.05 } }
                });
                sourceChart.render();

                // 2. Team Chart (Column)
                teamChart = new ApexCharts(document.querySelector("#overview-team-chart"), {
                    ...baseOptions,
                    chart: { ...baseOptions.chart, type: 'bar', height: 300 },
                    colors: ['#198754'],
                    plotOptions: { bar: { borderRadius: 4, columnWidth: '50%' } }
                });
                teamChart.render();

                // 3. Budget Chart (Column)
                budgetChart = new ApexCharts(document.querySelector("#overview-budget-chart"), {
                    ...baseOptions,
                    chart: { ...baseOptions.chart, type: 'bar', height: 300 },
                    colors: ['#dc3545'],
                    plotOptions: { bar: { borderRadius: 4, columnWidth: '50%' } },
                    yaxis: { labels: { formatter: (val) => new Intl.NumberFormat('vi-VN').format(val) + 'đ' } }
                });
                budgetChart.render();

                // 4. Campaign Distribution Chart (Donut)
                campaignDistChart = new ApexCharts(document.querySelector("#overview-campaign-dist-chart"), {
                    chart: { type: 'donut', height: 300, fontFamily: 'Inter, sans-serif' },
                    colors: ['#ffc107', '#0dcaf0', '#6610f2', '#fd7e14', '#198754', '#0d6efd'],
                    labels: [],
                    series: [],
                    legend: { position: 'bottom' },
                    plotOptions: { pie: { donut: { size: '65%' } } },
                    noData: baseOptions.noData
                });
                campaignDistChart.render();

                // 5. Employee Chart (Area)
                employeeChart = new ApexCharts(document.querySelector("#overview-employee-chart"), {
                    ...baseOptions,
                    chart: { ...baseOptions.chart, type: 'area', height: 300 },
                    stroke: { ...baseOptions.stroke, width: 3 },
                    fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.1 } }
                });
                employeeChart.render();

                updateAllOverviewCharts();
            }

            async function updateAllOverviewCharts() {
                const startDate = document.getElementById('dash-start-date').value;
                const endDate = document.getElementById('dash-end-date').value;
                const selectedSources = Array.from(document.querySelectorAll('.dash-source-checkbox:checked')).map(cb => cb.value);

                try {
                    const sourceParams = selectedSources.length ? selectedSources.map(s => `sources[]=${encodeURIComponent(s)}`).join('&') : 'sources[]=__none__';
                    const url = `{{ route('admin.budgets.overview-stats') }}?start_date=${startDate}&end_date=${endDate}&${sourceParams}`;
                    
                    const response = await fetch(url);
                    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                    const data = await response.json();
                    
                    // Update all charts
                    sourceChart.updateOptions({ xaxis: { categories: data.labels } });
                    sourceChart.updateSeries(data.source_stats || []);

                    teamChart.updateOptions({ xaxis: { categories: data.labels } });
                    teamChart.updateSeries(data.team_total_stats || []);

                    budgetChart.updateOptions({ xaxis: { categories: data.labels } });
                    budgetChart.updateSeries(data.budget_stats || []);

                    employeeChart.updateOptions({ xaxis: { categories: data.labels } });
                    employeeChart.updateSeries(data.employee_stats || []);

                    if (data.campaign_distribution) {
                        campaignDistChart.updateOptions({ labels: data.campaign_distribution.labels || [] });
                        campaignDistChart.updateSeries(data.campaign_distribution.series || []);
                    }

                } catch (error) {
                    console.error("Error updating dashboard charts:", error);
                }
            }

            // Event Listeners for Dashboard Filters
            document.getElementById('dash-start-date').addEventListener('change', updateAllOverviewCharts);
            document.getElementById('dash-end-date').addEventListener('change', updateAllOverviewCharts);
            document.querySelectorAll('.dash-source-checkbox').forEach(cb => {
                cb.addEventListener('change', updateAllOverviewCharts);
            });

            // Initialize on start
            initOverviewCharts();
        });
    </script>



@endsection
