@extends('layouts.admin')
@section('title', 'Telesale Workspace')

@section('styles')
    <style>
        /* ===== TELESALE SPLIT LAYOUT ===== */
        .telesale-wrap {
            height: calc(100vh - 240px);
            background: transparent;
        }


        /* ── LEFT PANEL ── */
        .ts-left {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            background: #fff;
            border-right: none;
            overflow: hidden;
            border-radius: 12px;
        }

        /* Tabs */
        .ts-tabs {
            display: flex;
            border-bottom: 2px solid #e3e6f0;
            background: #f8f9fc;
        }

        .ts-tab {
            flex: 1;
            text-align: center;
            padding: 11px 8px;
            font-size: 0.73rem;
            font-weight: 700;
            color: #858796;
            text-decoration: none;
            border-bottom: 2.5px solid transparent;
            transition: all .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            margin-bottom: -2px;
        }

        .ts-tab.active {
            color: #4e73df;
            border-bottom-color: #4e73df;
            background: #fff;
        }

        .ts-tab-badge {
            background: #e74a3b;
            color: #fff;
            font-size: 0.58rem;
            min-width: 15px;
            height: 15px;
            border-radius: 20px;
            padding: 0 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Search */
        .ts-search-wrap {
            padding: 10px 12px;
            border-bottom: 1px solid #e3e6f0;
            background: #f8f9fc;
        }

        .ts-search-inner {
            position: relative;
        }

        .ts-search-inner i {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #b7b9cc;
            font-size: .73rem;
        }

        .ts-search-input {
            width: 100%;
            padding: 7px 10px 7px 30px;
            border-radius: 50rem;
            border: 1.5px solid #d1d3e2;
            font-size: .78rem;
            background: #fff;
            outline: none;
            transition: border .15s;
        }

        .ts-search-input:focus {
            border-color: #4e73df;
        }

        /* Lead list */
        .ts-list {
            flex: 1;
            overflow-y: auto;
        }

        .ts-list::-webkit-scrollbar {
            width: 4px;
        }

        .ts-list::-webkit-scrollbar-thumb {
            background: #d1d3e2;
            border-radius: 4px;
        }

        .ts-list-label {
            padding: 8px 14px 4px;
            font-size: .63rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #b7b9cc;
            background: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }

        .ts-lead-item {
            display: block;
            padding: 11px 14px;
            cursor: pointer;
            border-left: 3px solid transparent;
            border-bottom: 1px solid #f0f1f8;
            text-decoration: none;
            transition: all .13s;
        }

        .ts-lead-item:hover {
            background: #eef0fb;
            border-left-color: #b6c1f1;
        }

        .ts-lead-item.selected {
            background: #eef0fb;
            border-left-color: #4e73df;
        }

        .lead-name {
            font-weight: 700;
            font-size: .82rem;
            color: #2e2f3e;
        }

        .lead-meta {
            font-size: .69rem;
            color: #b7b9cc;
            margin-top: 1px;
        }

        .lead-sub {
            font-size: .69rem;
            color: #858796;
            margin-top: 3px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ── RIGHT PANEL ── */
        .ts-right {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            background: #fff;
            overflow: hidden;
            border-radius: 12px;
        }

        .ts-detail-header {
            padding: 16px 22px 13px;
            border-bottom: 1px solid #e3e6f0;
            background: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .ts-detail-name {
            font-size: 1.15rem;
            font-weight: 800;
            color: #2e2f3e;
        }

        .ts-detail-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 3px;
        }

        .ts-detail-meta span {
            font-size: .75rem;
            color: #858796;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* History */
        .ts-history {
            flex: 1;
            overflow-y: auto;
            padding: 18px 22px;
        }

        .ts-history::-webkit-scrollbar {
            width: 4px;
        }

        .ts-history::-webkit-scrollbar-thumb {
            background: #d1d3e2;
            border-radius: 4px;
        }

        .ts-section-label {
            font-size: .63rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #b7b9cc;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e3e6f0;
        }

        .ts-log {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
        }

        .ts-log-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .65rem;
            font-weight: 800;
            color: #fff;
        }

        .ts-log-body {
            flex: 1;
            background: #fff;
            border-radius: 8px;
            padding: 8px 12px;
            border: 1px solid #e3e6f0;
        }

        .ts-log-status {
            font-size: .75rem;
            font-weight: 700;
            color: #2e2f3e;
        }

        .ts-log-note {
            font-size: .73rem;
            color: #858796;
            margin-top: 2px;
        }

        .ts-log-time {
            font-size: .64rem;
            color: #b7b9cc;
            margin-top: 4px;
        }

        /* Action Panel */
        .ts-action-panel {
            border-top: 1px solid #e3e6f0;
            background: #fff;
            padding: 14px 22px;
        }

        .ts-action-label {
            font-size: .63rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #b7b9cc;
            margin-bottom: 8px;
        }

        .ts-status-btns {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .ts-status-btn {
            font-size: .7rem;
            font-weight: 700;
            padding: 4px 13px;
            border-radius: 50rem;
            border: 1.5px solid #d1d3e2;
            cursor: pointer;
            background: #f8f9fc;
            color: #858796;
            transition: all .13s;
        }

        .ts-status-btn:hover,
        .ts-status-btn.selected {
            background: #4e73df;
            color: #fff;
            border-color: #4e73df;
        }

        .ts-status-btn[data-s="K.Nhu Cầu"]:hover,
        .ts-status-btn[data-s="K.Nhu Cầu"].selected {
            background: #e74a3b;
            border-color: #e74a3b;
        }

        .ts-status-btn[data-s="Hẹn PV"]:hover,
        .ts-status-btn[data-s="Hẹn PV"].selected {
            background: #6f42c1;
            border-color: #6f42c1;
        }

        .ts-status-btn[data-s="Đã PV"]:hover,
        .ts-status-btn[data-s="Đã PV"].selected {
            background: #1cc88a;
            border-color: #1cc88a;
        }

        .ts-status-btn[data-s="Quan tâm"]:hover,
        .ts-status-btn[data-s="Quan tâm"].selected {
            background: #f6c23e;
            border-color: #f6c23e;
            color: #212529;
        }

        .ts-bottom-row {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .ts-note-wrap {
            flex: 1;
        }

        .ts-note {
            width: 100%;
            border: 1.5px solid #d1d3e2;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: .8rem;
            resize: none;
            font-family: inherit;
            outline: none;
            transition: border .15s;
            color: #2e2f3e;
        }

        .ts-note:focus {
            border-color: #4e73df;
        }

        .ts-dt {
            border: 1.5px solid #d1d3e2;
            border-radius: 8px;
            padding: 7px 10px;
            font-size: .75rem;
            font-family: inherit;
        }

        /* Empty state */
        .ts-empty {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
    </style>
@endsection

@section('content')
    @php
        $callStatuses = ['Mới', 'Đã gọi', 'Quan tâm', 'K.Nhu Cầu', 'Hẹn PV', 'Đã PV', 'Đang cần nhắc'];
        $dotColors = [
            'Mới' => '#858796',
            'Đã gọi' => '#4e73df',
            'Quan tâm' => '#f6c23e',
            'K.Nhu Cầu' => '#e74a3b',
            'Hẹn PV' => '#6f42c1',
            'Đã PV' => '#1cc88a',
            'Đang cần nhắc' => '#fd7e14',
        ];
    @endphp

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Telesale Workspace</h1>
            <p class="mb-0 text-muted small">Không gian làm việc cho nhân viên Telesale tuyển dụng</p>
        </div>

        {{-- Bulk Action Form --}}
        <form id="bulk-action-form" action="{{ route('admin.telesale.bulk-delete', request()->all()) }}" method="POST" class="d-none">
            @csrf
            <input type="hidden" name="bulk_action_type" id="bulk-action-type">
        </form>

        {{-- Filter Pills --}}
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="{{ route('admin.telesale.index', array_merge(request()->except('domestic', 'worker_id'))) }}"
                class="btn {{ $filter == '' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition:all .2s">Tất cả</a>
            <a href="{{ route('admin.telesale.index', array_merge(request()->except('domestic', 'worker_id'), ['domestic' => 'domestic'])) }}"
                class="btn {{ $filter == 'domestic' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition:all .2s">Trong nước</a>
            <a href="{{ route('admin.telesale.index', array_merge(request()->except('domestic', 'worker_id'), ['domestic' => 'international'])) }}"
                class="btn {{ $filter == 'international' ? 'btn-danger' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition:all .2s">Ngoài nước</a>
        </div>
    </div>

    {{-- MAIN SPLIT VIEW --}}
    <div class="telesale-wrap">
        <div class="row h-100 g-4">
            {{-- ===== LEFT PANEL: LEAD LIST ===== --}}
            <div class="col-lg-3 h-100">
                <div class="ts-left tech-card shadow-sm border-0 h-100">
                    <div class="tech-header"
                        style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 15px 20px;">
                        <h6 class="mb-0 fw-bold text-white d-flex align-items-center" style="font-size: 0.9rem;">
                            <i class="fas fa-list-ul me-2"></i> Danh sách Lead
                        </h6>
                    </div>
                    {{-- Tabs --}}
                    <div class="ts-tabs">
                        <a href="{{ route('admin.telesale.index', array_merge(request()->except('tab', 'worker_id'), ['tab' => 'workspace'])) }}"
                            class="ts-tab {{ $tab == 'workspace' ? 'active' : '' }}">
                            <i class="fas fa-headset"></i> Workspace
                        </a>
                        <a href="{{ route('admin.telesale.index', array_merge(request()->except('tab', 'worker_id'), ['tab' => 'pool'])) }}"
                            class="ts-tab {{ $tab == 'pool' ? 'active' : '' }}">
                            <i class="fas fa-inbox"></i> Kho Lead
                            @php $pc = \App\Models\Worker::whereNull('recruiter_id')->count(); @endphp
                            @if ($pc > 0)
                                <span class="ts-tab-badge">{{ $pc }}</span>
                            @endif
                        </a>
                    </div>

                    {{-- Search --}}
                    <div class="ts-search-wrap">
                        <form method="GET" action="{{ route('admin.telesale.index') }}" class="ts-search-inner">
                            @foreach (request()->except('search', 'page') as $k => $v)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endforeach
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="ts-search-input" placeholder="Tìm tên, SĐT..."
                                value="{{ request('search') }}" autocomplete="off">
                        </form>
                    </div>

                    {{-- Lead Count --}}
                    <div class="ts-list-label d-flex justify-content-between align-items-center">
                        <span>TOÀN BỘ LEAD ({{ $workers->total() }})</span>
                        @can('delete_worker')
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="check-all" style="width: 13px; height: 13px;">
                            <label class="form-check-label" for="check-all" style="font-size: 0.6rem;">Chọn hết</label>
                        </div>
                        @endcan
                    </div>

                    {{-- Lead Items --}}
                    <div class="ts-list">
                        @forelse($workers as $w)
                            @php
                                $badgeCfg = match ($w->status) {
                                    'Đang làm' => ['bg-success bg-opacity-10 text-success', 'Đang làm'],
                                    'Từ chối' => ['bg-danger bg-opacity-10 text-danger', 'Từ chối'],
                                    'Đang chờ xử lý' => ['bg-warning bg-opacity-10 text-warning', 'Chờ xử lý'],
                                    default => ['bg-secondary bg-opacity-10 text-secondary', $w->status],
                                };
                            @endphp
                            <a href="{{ route('admin.telesale.index', array_merge(request()->all(), ['worker_id' => $w->id])) }}"
                                class="ts-lead-item {{ request('worker_id') == $w->id ? 'selected' : '' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1 me-2 overflow-hidden">
                                        <div class="d-flex align-items-center">
                                            @can('delete_worker')
                                            <input type="checkbox" class="applicant-checkbox me-2" value="{{ $w->id }}" onclick="event.stopPropagation()">
                                            @endcan
                                            <div class="lead-name text-truncate">{{ $w->name }}</div>
                                        </div>
                                        <div class="lead-meta">
                                            {{ ucfirst($w->gender ?? '—') }}
                                            @if ($w->phone)
                                                &bull; {{ Str::mask($w->phone, '*', 3, 4) }}
                                            @endif
                                        </div>
                                    </div>
                                    <span class="badge {{ $badgeCfg[0] }} rounded-pill px-2"
                                        style="font-size:.62rem; font-weight:700; white-space:nowrap">
                                        {{ $badgeCfg[1] }}
                                    </span>
                                </div>
                                @if ($w->recruiter)
                                    <div class="lead-sub"><i class="fas fa-headset" style="color:#b7b9cc;"></i>
                                        {{ $w->recruiter->name }}</div>
                                @endif
                                @if ($w->jobPosting)
                                    <div class="lead-sub"><i class="fas fa-briefcase" style="color:#b7b9cc;"></i>
                                        {{ Str::limit($w->jobPosting->name, 38) }}</div>
                                @endif
                            </a>
                        @empty
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-user-slash fa-2x mb-2 d-block opacity-25"></i>
                                <p class="small mb-0">Không có lead nào</p>
                            </div>
                        @endforelse
                    </div> {{-- .ts-list --}}
                </div> {{-- .ts-left --}}
            </div> {{-- .col-lg-3 --}}

            {{-- ===== RIGHT PANEL: DETAIL ===== --}}
            <div class="col-lg-9 h-100">
                <div class="ts-right tech-card shadow-sm border-0 h-100">
                    @if ($selected)
                        <div class="tech-header"
                            style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 15px 20px;">
                            <h6 class="mb-0 fw-bold text-white d-flex align-items-center" style="font-size: 0.9rem;">
                                <i class="fas fa-user-circle me-2"></i> Chi tiết & Tương tác
                            </h6>
                        </div>


                        {{-- Detail Header --}}
                        <div class="ts-detail-header">
                            <div>
                                <div class="ts-detail-name">{{ $selected->name }}</div>
                                <div class="ts-detail-meta">
                                    <span><i class="fas fa-phone-alt text-success"></i>
                                        {{ $selected->phone ?: '—' }}</span>
                                    @if ($selected->phone)
                                        <a href="tel:{{ $selected->phone }}" class="btn btn-xs btn-outline-success rounded-pill ms-2"
                                            title="Gọi qua điện thoại">
                                            <i class="fas fa-mobile-alt"></i>
                                        </a>
                                    @endif
                                    @if ($selected->gender)
                                        <span><i class="fas fa-venus-mars text-primary"></i>
                                            {{ ucfirst($selected->gender) }}</span>
                                    @endif
                                    @if ($selected->id_card)
                                        <span><i class="fas fa-id-card text-warning"></i> {{ $selected->id_card }}</span>
                                    @endif
                                    @if ($selected->factory)
                                        <span
                                            class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2 py-1">
                                            <i class="fas fa-industry me-1"></i> {{ $selected->factory->name }}
                                        </span>
                                    @endif
                                    @if ($selected->evaluation)
                                        @php
                                            $evalColor = match ($selected->evaluation) {
                                                'Data chất lượng' => 'text-success border-success',
                                                'Data không chất lượng' => 'text-danger border-danger',
                                                default => 'text-warning border-warning',
                                            };
                                        @endphp
                                        <span class="badge bg-light {{ $evalColor }} border px-2 py-1">
                                            <i class="fas fa-star me-1"></i> {{ $selected->evaluation }}
                                        </span>
                                    @endif
                                    @if ($selected->jobPosting)
                                        <span>
                                            <i
                                                class="fas {{ $selected->jobPosting->is_domestic ? 'fa-map-marker-alt text-primary' : 'fa-globe text-danger' }}"></i>
                                            {{ Str::limit($selected->jobPosting->name, 40) }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Phân bổ --}}
                            <form method="POST" action="{{ route('admin.telesale.assign', $selected) }}"
                                class="d-flex align-items-center gap-2">
                                @csrf
                                <div style="min-width: 180px;">
                                    <select name="recruiter_id" class="form-select form-select-sm tom-select">
                                        <option value="">— Chưa phân bổ —</option>
                                        @foreach (\App\Models\User::orderBy('name')->get(['id', 'name']) as $u)
                                            <option value="{{ $u->id }}"
                                                {{ $selected->recruiter_id == $u->id ? 'selected' : '' }}>
                                                {{ $u->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button class="btn btn-tech-primary btn-sm mb-1" type="submit">
                                    <i class="fas fa-user-check me-1"></i> Lead
                                </button>
                            </form>
                        </div>

                        {{-- Interaction History --}}
                        <div class="ts-history">
                            <div class="ts-section-label"><i class="fas fa-history me-1"></i> LỊCH SỬ TƯƠNG TÁC</div>

                            @forelse($selected->interactions as $log)
                                <div class="ts-log">
                                    <div class="ts-log-icon"
                                        style="background: {{ $dotColors[$log->call_status] ?? '#858796' }};">
                                        {{ strtoupper(substr($log->call_status, 0, 2)) }}
                                    </div>
                                    <div class="ts-log-body">
                                        <div class="ts-log-status">
                                            {{ $log->call_status }}
                                            @if ($log->user)
                                                <span class="fw-normal text-muted"> — {{ $log->user->name }}</span>
                                            @endif
                                        </div>
                                        @if ($log->note)
                                            <div class="ts-log-note">{{ $log->note }}</div>
                                        @endif
                                        @if ($log->scheduled_at)
                                            <div class="ts-log-note" style="color:#6f42c1;">
                                                <i class="fas fa-clock me-1"></i> Hẹn:
                                                {{ $log->scheduled_at->format('H:i d/m/Y') }}
                                            </div>
                                        @endif
                                        <div class="ts-log-time">{{ $log->created_at->format('H:i · d/m/Y') }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted" style="font-style:italic; font-size:.8rem;">
                                    Chưa có lịch sử tương tác nào
                                </div>
                            @endforelse

                            @if ($selected->call_description)
                                <div class="mt-4 p-3 bg-light rounded-3 border">
                                    <div class="small fw-bold text-muted text-uppercase mb-2"
                                        style="font-size: 0.65rem; letter-spacing: 0.05em;">
                                        <i class="fas fa-comment-dots me-1"></i> Mô tả cuộc gọi chuyên sâu
                                    </div>
                                    <div class="small text-dark">{{ $selected->call_description }}</div>
                                </div>
                            @endif
                        </div>

                        {{-- Worldfone Call History --}}
                        @if ($selected->phone)
                        <div class="ts-history" style="border-top: 1px solid #e3e6f0;">
                            <div class="ts-section-label">
                                <span><i class="fas fa-phone-volume me-1 text-primary"></i> LỊCH SỬ CUỘC GỌI WORLDFONE</span>
                            </div>
                            <div id="wf-call-list">
                                <div class="text-center py-3 text-muted" style="font-size:.78rem; font-style:italic;">
                                    <i class="fas fa-spinner fa-spin me-1"></i> Đang tải...
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Action Panel --}}
                        <div class="ts-action-panel">
                            <form method="POST" action="{{ route('admin.telesale.interaction', $selected) }}">
                                @csrf
                                <input type="hidden" name="call_status" id="selectedStatus" value="Đã gọi">

                                <div class="ts-action-label">CẬP NHẬT TRẠNG THÁI CUỘC GỌI</div>
                                <div class="ts-status-btns">
                                    @foreach ($callStatuses as $s)
                                        <button type="button"
                                            class="ts-status-btn {{ $s == 'Đã gọi' ? 'selected' : '' }}"
                                            data-s="{{ $s }}"
                                            onclick="selectStatus(this)">{{ $s }}</button>
                                    @endforeach
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-md-4">
                                        <label class="ts-action-label d-block mb-1">Đánh giá Data</label>
                                        <select name="evaluation" class="form-select form-select-sm">
                                            <option value="">— Chưa đánh giá —</option>
                                            <option value="Data chất lượng"
                                                {{ $selected->evaluation == 'Data chất lượng' ? 'selected' : '' }}>Chất
                                                lượng</option>
                                            <option value="Data không chất lượng"
                                                {{ $selected->evaluation == 'Data không chất lượng' ? 'selected' : '' }}>
                                                K.Chất lượng</option>
                                            <option value="Data khác"
                                                {{ $selected->evaluation == 'Data khác' ? 'selected' : '' }}>Khác</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="ts-action-label d-block mb-1">Nhà máy quan tâm</label>
                                        <select name="factory_id" class="form-select form-select-sm tom-select-mini">
                                            <option value="">— Chọn nhà máy —</option>
                                            @foreach ($factories as $f)
                                                <option value="{{ $f->id }}"
                                                    {{ $selected->factory_id == $f->id ? 'selected' : '' }}>
                                                    {{ $f->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="ts-action-label d-block mb-1">Tính phí</label>
                                        <select name="charge_time" class="form-select form-select-sm">
                                            <option value="">— Chưa xác định —</option>
                                            <option value="Đang tính phí"
                                                {{ $selected->charge_time == 'Đang tính phí' ? 'selected' : '' }}>Đang tính
                                            </option>
                                            <option value="Hết thời gian tính phí"
                                                {{ $selected->charge_time == 'Hết thời gian tính phí' ? 'selected' : '' }}>
                                                Dừng tính</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="ts-action-label">MÔ TẢ CUỘC GỌI (CHUYÊN SÂU)</div>
                                <div class="mb-3">
                                    <textarea class="ts-note" name="call_description" rows="2"
                                        placeholder="Tóm tắt tình trạng, nguyện vọng, cam kết của ứng viên...">{{ $selected->call_description }}</textarea>
                                </div>

                                <div class="ts-action-label">GHI CHÚ NHANH (LOG)</div>
                                <div class="ts-bottom-row">
                                    <div class="ts-note-wrap">
                                        <textarea class="ts-note" name="note" placeholder="Nhập ghi chú log cuộc gọi này..."></textarea>
                                    </div>
                                    <div class="d-flex flex-column gap-2 align-items-center">
                                        <input type="datetime-local" name="scheduled_at" class="ts-dt" id="dtInput"
                                            style="display:none;" title="Hẹn gọi lại">
                                        <button type="submit" class="btn btn-tech-primary">
                                            <i class="fas fa-paper-plane me-1"></i> Lưu
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="ts-empty text-center text-muted">
                            <i class="fas fa-hand-pointer fa-3x mb-3 opacity-25"></i>
                            <h6 class="fw-bold mb-1">Chọn một lead bên trái</h6>
                            <p class="small mb-0">Nhấn vào tên ứng viên để xem lịch sử và cập nhật trạng thái</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bulk Action Bar --}}
    @can('delete_worker')
    <div id="bulk-assign-bar" class="animate__animated animate__fadeInUp" style="display: none; position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); z-index: 1050; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid #e3e6f0; border-radius: 50rem; box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2); padding: 10px 25px; min-width: 400px;">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center">
                <span class="badge bg-primary rounded-pill me-3 px-3 py-2" id="selected-count-label">0 đã chọn</span>
            </div>
            <div class="d-flex gap-2">
                <button type="button" id="btn-cancel-bulk" class="btn btn-sm btn-light border text-muted rounded-pill px-3">Hủy</button>
                <button type="button" onclick="bulkDeleteSelected()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">
                    <i class="fas fa-trash-alt me-1"></i> Xóa đã chọn
                </button>
                <button type="button" onclick="bulkDeleteAll()" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold">
                    <i class="fas fa-bomb me-1"></i> Xóa tất cả
                </button>
            </div>
        </div>
    </div>
    @endcan
@endsection

@section('scripts')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.tom-select').forEach(el => {
                new TomSelect(el, {
                    allowEmptyOption: true,
                    placeholder: '— Chưa phân bổ —',
                    maxItems: 1
                });
            });

            document.querySelectorAll('.tom-select-mini').forEach(el => {
                new TomSelect(el, {
                    allowEmptyOption: true,
                    placeholder: '— Chọn —',
                    maxItems: 1,
                    controlInput: null, // Hide search if few items
                });
            });
        });

        function selectStatus(btn) {
            document.querySelectorAll('.ts-status-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            document.getElementById('selectedStatus').value = btn.dataset.s;
            const dt = document.getElementById('dtInput');
            if (dt) dt.style.display = btn.dataset.s === 'Hẹn PV' ? 'block' : 'none';
        }

        // Selection & Bulk Actions Logic
        document.addEventListener('DOMContentLoaded', function() {
            const checkAll = document.getElementById('check-all');
            const itemCheckboxes = document.querySelectorAll('.applicant-checkbox');
            const bulkBar = document.getElementById('bulk-assign-bar');
            const selectedCountLabel = document.getElementById('selected-count-label');
            const btnCancel = document.getElementById('btn-cancel-bulk');

            function updateBulkBar() {
                const checked = document.querySelectorAll('.applicant-checkbox:checked');
                if (checked.length > 0) {
                    if (bulkBar) bulkBar.style.display = 'block';
                    if (selectedCountLabel) selectedCountLabel.textContent = `${checked.length} lead đã chọn`;
                } else {
                    if (bulkBar) bulkBar.style.display = 'none';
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
                    if (checkAll) checkAll.checked = false;
                    itemCheckboxes.forEach(cb => cb.checked = false);
                    updateBulkBar();
                });
            }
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

        const WF_CALLS_URL = '{{ route('admin.worldfone.calls-for-phone') }}';

        function loadWfCalls(phone) {
            const container = document.getElementById('wf-call-list');
            if (!container || !phone) return;

            container.innerHTML = '<div class="text-center py-3 text-muted" style="font-size:.78rem;"><i class="fas fa-spinner fa-spin me-1"></i> Đang tải...</div>';

            fetch(`${WF_CALLS_URL}?phone=${phone}&days=60`, {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(r => {
                if (!r.ok) throw new Error(`HTTP ${r.status}`);
                return r.json();
            })
            .then(data => {
                if (data.error) {
                    container.innerHTML = `<div class="text-center py-3 text-danger" style="font-size:.78rem;"><i class="fas fa-exclamation-circle me-1"></i> ${data.error}</div>`;
                    return;
                }
                const calls = data.calls || [];
                if (calls.length === 0) {
                    const sc = data.scanned || 0, mp = data.max_page || '?', pf = data.pages_fetched || '?';
                    container.innerHTML = `<div class="text-center py-3 text-muted" style="font-size:.78rem; font-style:italic;">Không tìm thấy cuộc gọi nào trong 60 ngày qua<br><span style="font-size:.7rem;">Đã quét ${sc} bản ghi / ${pf} trang (tổng ${mp} trang)</span></div>`;
                    return;
                }
                const dispMap = { 'ANSWERED': ['#d1fae5','#065f46','Nghe máy'], 'NO ANSWER': ['#fee2e2','#991b1b','Không bắt'], 'BUSY': ['#fef3c7','#92400e','Bận'], 'FAILED': ['#fce7f3','#9d174d','Thất bại'] };
                let html = calls.map(c => {
                    const disp  = (c.disposition || 'UNKNOWN').toUpperCase();
                    const dm    = dispMap[disp] || ['#f3f4f6','#374151', disp];
                    const dir   = (c.direction || 'outbound') === 'outbound';
                    const arrow = dir ? '↑' : '↓';
                    const clr   = dir ? '#1e40af' : '#5b21b6';
                    const dt    = c.calldate ? c.calldate.substring(0, 16) : '';
                    const dur   = c.billsec ? Math.floor(c.billsec/60)+'p'+((c.billsec%60)+'').padStart(2,'0')+'s' : '—';
                    const uuid  = c.uniqueid || '';
                    const playBtn = (disp === 'ANSWERED' && uuid)
                        ? `<button class="btn btn-xs btn-light border text-primary rounded-pill shadow-sm ms-2" style="font-size:.65rem;padding:2px 8px;" onclick="toggleAudio(this, '{{ route('admin.worldfone.playback') }}?calluuid=${uuid}')"><i class="fas fa-play me-1"></i>Nghe</button><div class="audio-player-wrap mt-1" style="display:none;min-width:200px;"><audio controls style="width:100%;height:28px;" preload="none"><source src="" type="audio/mpeg"></audio></div>`
                        : '';
                    return `<div class="ts-log" style="padding:6px 12px;">
                        <div class="ts-log-icon" style="background:${dm[0]};color:${dm[1]};font-size:.6rem;width:26px;height:26px;flex-shrink:0;">
                            <span style="color:${clr};font-weight:bold;">${arrow}</span>
                        </div>
                        <div class="ts-log-body" style="font-size:.78rem;">
                            <div class="ts-log-status" style="font-size:.78rem;">
                                <span style="background:${dm[0]};color:${dm[1]};padding:1px 7px;border-radius:50px;font-size:.68rem;font-weight:600;">${dm[2]}</span>
                                <span class="text-muted ms-1">${c.dst || ''}</span>${playBtn}
                            </div>
                            <div class="ts-log-time">${dt} &bull; ${dur} &bull; ${c.carrier || ''}</div>
                        </div>
                    </div>`;
                }).join('');
                container.innerHTML = html;
            })
            .catch(() => {
                container.innerHTML = '<div class="text-center py-3 text-danger" style="font-size:.78rem;"><i class="fas fa-exclamation-circle me-1"></i> Lỗi kết nối Worldfone API</div>';
            });
        }

        // Auto-load call history when page loads if there's a selected worker
        document.addEventListener('DOMContentLoaded', function() {
            @if ($selected && $selected->phone)
                loadWfCalls('{{ preg_replace('/\D/', '', $selected->phone) }}');
            @endif
        });

        function toggleAudio(btn, url) {
            const wrap = btn.nextElementSibling;
            const isVisible = wrap.style.display !== 'none';

            document.querySelectorAll('.audio-player-wrap').forEach(w => {
                if (w !== wrap) {
                    w.style.display = 'none';
                    const a = w.querySelector('audio');
                    if (a) { a.pause(); a.currentTime = 0; }
                    const prevBtn = w.previousElementSibling;
                    if (prevBtn) prevBtn.innerHTML = '<i class="fas fa-play me-1"></i>Nghe';
                }
            });

            if (isVisible) {
                wrap.style.display = 'none';
                const audio = wrap.querySelector('audio');
                if (audio) { audio.pause(); audio.currentTime = 0; }
                btn.innerHTML = '<i class="fas fa-play me-1"></i>Nghe';
            } else {
                wrap.style.display = 'block';
                const audio = wrap.querySelector('audio');
                if (audio) {
                    const source = audio.querySelector('source');
                    if (!source.src || source.src === window.location.href) {
                        source.src = url;
                        audio.load();
                    }
                    audio.play();
                }
                btn.innerHTML = '<i class="fas fa-stop me-1"></i>Dừng';
            }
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
@endsection
