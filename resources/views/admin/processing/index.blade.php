@extends('layouts.admin')

@section('title', 'Xử lý hồ sơ')

@section('styles')
@endsection

@section('content')
<div class="processing-index-page">
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Quy trình Xử lý Hồ sơ</h1>
        <p class="mb-0 text-muted small">Theo dõi tiến độ học viên theo pipeline, phụ trách và deadline thời gian thực.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.processing.id-card-config') }}" class="btn border-0 shadow-sm bg-white rounded-pill px-4 fw-bold text-secondary text-uppercase d-flex align-items-center" style="font-size: 0.8rem; letter-spacing: 0.5px;">
            <i class="fas fa-id-card me-2 text-info"></i>Cấu hình Thẻ
        </a>
        <button class="btn border-0 shadow-sm bg-white rounded-pill px-4 fw-bold text-secondary text-uppercase d-flex align-items-center" style="font-size: 0.8rem; letter-spacing: 0.5px;" data-bs-toggle="modal" data-bs-target="#filterModal">
            <i class="fas fa-filter me-2 text-primary"></i>Lọc danh sách
        </button>
        @can('create_student_processing')
        <a class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm d-flex align-items-center" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border: none;" href="{{ route('admin.processing.create') }}">
            <i class="fas fa-plus me-2"></i>Thêm hồ sơ
        </a>
        @endcan
    </div>
</div>

<!-- Bộ lọc loại hồ sơ dạng tab/pills -->
<div class="d-flex flex-wrap gap-2 mb-4 p-2 bg-white rounded-4 shadow-sm border" style="border-color: #f1f5f9 !important;">
    <a href="{{ route('admin.processing.index', request()->except('profile_type')) }}" 
       class="btn btn-sm rounded-pill px-3 fw-bold transition-all {{ !request()->filled('profile_type') ? 'btn-primary shadow-sm text-white' : 'btn-light text-secondary border border-light' }}" 
       style="font-size: 0.8rem; {{ !request()->filled('profile_type') ? 'background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border: none;' : '' }}">
        Tất cả
    </a>
    @foreach($profileTypes as $type => $meta)
        @php
            $isActive = request('profile_type') === $type;
            $btnBg = $isActive ? 'linear-gradient(135deg, #4e73df 0%, #224abe 100%)' : 'transparent';
        @endphp
        <a href="{{ route('admin.processing.index', array_merge(request()->query(), ['profile_type' => $type])) }}" 
           class="btn btn-sm rounded-pill px-3 fw-bold transition-all {{ $isActive ? 'btn-primary shadow-sm text-white' : 'btn-light text-secondary border border-light' }}"
           style="font-size: 0.8rem; {{ $isActive ? 'background: ' . $btnBg . '; border: none;' : '' }}">
            <i class="{{ $meta['icon'] }} me-1 {{ $isActive ? 'text-white' : 'text-' . $meta['color'] }}"></i>
            {{ $meta['label'] }}
        </a>
    @endforeach
</div>

@if(session('success'))
<div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger border-0 shadow-sm">
    <div class="fw-bold mb-1">Có lỗi khi lưu hồ sơ:</div>
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<style>
    .hover-shadow-up {
        z-index: 1;
    }
    .hover-shadow-up:hover,
    .hover-shadow-up:has(.dropdown-menu.show) {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
        z-index: 1050 !important;
    }
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 8px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(0,0,0,0.1);
        border-radius: 10px;
    }
    .kanban-board-wrapper {
        min-height: 70vh;
        cursor: grab;
    }
    .kanban-board-wrapper:active {
        cursor: grabbing;
    }
</style>

<div class="processing-wrap overflow-x-auto pb-4">
    <div class="d-flex gap-3 align-items-start" style="min-width: max-content; padding-right: 20px;">
        @foreach($boardStageOptions as $stage)
            @php
                $cards = $cardsByStage[$stage['value']] ?? collect();
                $stageIconClass = match ($stage['value']) {
                    'input'    => 'fas fa-file-alt',
                    'school'   => 'fas fa-school',
                    'embassy'  => 'fas fa-stamp',
                    'coe'      => 'fas fa-certificate',
                    'fail'     => 'fas fa-times-circle',
                    'on_hold'  => 'fas fa-pause-circle',
                    'visa'     => 'fas fa-plane-departure',
                    'departed' => 'fas fa-flag-checkered',
                    'withdrawn'=> 'fas fa-user-slash',
                    default    => 'fas fa-circle',
                };
                
                $gradient = match($stage['value']) {
                    'input'    => 'linear-gradient(135deg, #4e73df 0%, #224abe 100%)',  // Blue
                    'school'   => 'linear-gradient(135deg, #1cc88a 0%, #17a673 100%)',  // Green
                    'embassy'  => 'linear-gradient(135deg, #9b59b6 0%, #7d3c98 100%)',  // Purple
                    'coe'      => 'linear-gradient(135deg, #06b6d4 0%, #0891b2 100%)',  // Cyan
                    'fail'     => 'linear-gradient(135deg, #f39c12 0%, #d68910 100%)',  // Orange
                    'on_hold'  => 'linear-gradient(135deg, #f6c23e 0%, #dda20a 100%)',  // Yellow
                    'visa'     => 'linear-gradient(135deg, #36b9cc 0%, #2c9faf 100%)',  // Info
                    'departed' => 'linear-gradient(135deg, #20c997 0%, #17a589 100%)',  // Teal
                    'withdrawn'=> 'linear-gradient(135deg, #e74a3b 0%, #be2617 100%)',  // Red
                    default    => 'linear-gradient(135deg, #858796 0%, #60616f 100%)'   // Gray
                };
            @endphp
            <div class="tech-card border-0 shadow-sm mb-0" style="width: 340px; border-radius: 12px; background: #f8f9fc;">
                <div class="tech-header d-flex justify-content-between align-items-center" style="background: {{ $gradient }}; padding: 15px 20px; border-radius: 12px 12px 0 0;">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center" style="font-size: 0.95rem;">
                        <span class="bg-white bg-opacity-25 rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="{{ $stageIconClass }}"></i>
                        </span>
                        {{ $stage['label'] }}
                    </h6>
                    <span class="badge bg-white text-dark rounded-pill fw-bold shadow-sm" style="font-size: 0.85rem;">{{ $cards->count() }}</span>
                </div>
                
                <div class="card-body p-2 d-flex flex-column gap-2" style="min-height: 200px; max-height: calc(100vh - 250px); overflow-y: auto;">
                    @forelse($cards as $card)
                        @php
                            $countryClassBag = match (mb_strtolower((string) $card->program_country)) {
                                'nhật bản' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25',
                                'hàn quốc' => 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25',
                                'đài loan' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-25',
                                default => 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25',
                            };
                            $deadline = $card->upcomingDeadline;
                            $daysLeft = $deadline?->days_left;
                            $deadlineTitle = $deadline?->title ? \Illuminate\Support\Str::limit((string) $deadline->title, 28) : null;
                            $processorName = trim((string) ($card->processor->name ?? 'Chưa phân công'));
                            $processorInitials = collect(explode(' ', $processorName))
                                ->filter()
                                ->take(2)
                                ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                                
                            $isWithdrawn = (string) $card->status === 'Đã phát sinh, rút hồ sơ';
                            $isVisaStage = $card->stage?->value === \App\Enums\StudentProcessingStage::Visa->value;
                            $isArchived = (string) $card->status === 'Đã xuất cảnh và lưu hồ sơ';
                            
                            $deadlineColorBadge = 'bg-light text-muted';
                            if ($deadline) {
                                if ($daysLeft < 0) {
                                    $deadlineColorBadge = 'bg-danger bg-opacity-10 text-danger border-danger border border-opacity-25';
                                } elseif ($daysLeft === 0) {
                                    $deadlineColorBadge = 'bg-warning bg-opacity-10 text-warning-emphasis border-warning border border-opacity-50';
                                } elseif ($daysLeft <= 2) {
                                    $deadlineColorBadge = 'bg-danger bg-opacity-10 text-danger border-danger border border-opacity-25';
                                } elseif ($daysLeft <= 7) {
                                    $deadlineColorBadge = 'bg-warning bg-opacity-10 text-warning-emphasis border-warning border border-opacity-50';
                                } elseif ($daysLeft <= 14) {
                                    $deadlineColorBadge = 'bg-info bg-opacity-10 text-info border-info border border-opacity-50';
                                } else {
                                    $deadlineColorBadge = 'bg-success bg-opacity-10 text-success border-success border border-opacity-25';
                                }
                            }
                        @endphp
                        
                        <div class="bg-white rounded-3 p-3 shadow-sm border position-relative transition-all hover-shadow-up {{ $isWithdrawn ? 'opacity-75 bg-light' : '' }}" style="transition: all 0.2s; border-color: #e2e8f0 !important; cursor: pointer;" onclick="window.location='{{ route('admin.processing.show', $card) }}'">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge rounded-pill fw-bold text-uppercase px-2 py-1 {{ $countryClassBag }}" style="font-size: 0.65rem; letter-spacing: 0.5px;">{{ $card->program_country ?: 'Khác' }}</span>
                                <div class="dropdown" onclick="event.stopPropagation()">
                                    <button class="btn btn-sm text-muted p-0 border-0" data-bs-toggle="dropdown" type="button" title="Tác vụ">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius: 12px; font-size: 0.85rem;" onclick="event.stopPropagation()">
                                        @can('update_student_processing')
                                        <li>
                                            <a class="dropdown-item py-2 fw-semibold" href="{{ route('admin.processing.show', $card) }}">
                                                <i class="fas fa-edit me-2 text-primary"></i>Xem / cập nhật
                                            </a>
                                        </li>
                                        @if(!$isWithdrawn)
                                        <li><hr class="dropdown-divider"></li>
                                        <li><h6 class="dropdown-header text-uppercase text-muted" style="font-size: 0.65rem;">Chuyển Giai Đoạn</h6></li>
                                        @foreach($stageOptions as $moveStage)
                                        <li>
                                            <form method="POST" action="{{ route('admin.processing.update-stage', $card) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="stage" value="{{ $moveStage['value'] }}">
                                                <button type="submit" class="dropdown-item py-2 {{ $card->stage?->value === $moveStage['value'] ? 'text-primary fw-bold bg-primary bg-opacity-10' : '' }}">
                                                    <i class="fas fa-arrow-right me-2 opacity-50"></i>{{ $moveStage['label'] }}
                                                </button>
                                            </form>
                                        </li>
                                        @endforeach
                                        @if($isVisaStage && !$isArchived)
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.processing.save-dossier', $card) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="dropdown-item py-2 text-success fw-semibold">
                                                    <i class="fas fa-archive me-2"></i>Lưu hồ sơ
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item py-2 text-info fw-semibold" type="button" data-bs-toggle="modal" data-bs-target="#deadlineModal"
                                                data-student-id="{{ $card->id }}" data-student-name="{{ $card->full_name }}">
                                                <i class="fas fa-calendar-plus me-2"></i>Thêm deadline
                                            </button>
                                        </li>
                                        @else
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.processing.update-incident', $card) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="incident_status" value="processing">
                                                <button type="submit" class="dropdown-item py-2 text-warning fw-bold">
                                                    <i class="fas fa-undo me-2"></i>Mở lại xử lý phát sinh
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @endcan
                                    </ul>
                                </div>
                            </div>

                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;">{{ $card->full_name }}</h6>
                            <div class="small fw-semibold text-muted mb-2 opacity-75" style="font-size: 0.75rem;">Mã HS: <span class="text-dark">{{ $card->student_code }}</span></div>

                            @if($card->issue_note)
                            <div class="small rounded-3 p-2 mb-2 bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 lh-sm" title="{{ $card->issue_note }}">
                                <i class="fas fa-exclamation-triangle me-1"></i><span class="fw-semibold">{{ \Illuminate\Support\Str::limit($card->issue_note, 56) }}</span>
                            </div>
                            @endif

                            <div class="mt-3 small rounded-3 px-2 py-1 {{ $deadlineColorBadge }} d-inline-flex align-items-center w-100" style="font-size: 0.75rem;">
                                @if($deadline)
                                    <div class="text-truncate fw-semibold w-100">
                                        <i class="fas fa-calendar-day me-1"></i>
                                        <span>{{ $deadlineTitle }}</span>
                                        <span class="mx-1 opacity-50">|</span>
                                        @if($daysLeft < 0)
                                            <span class="fw-bold">Hết hạn {{ abs($daysLeft) }} ngày</span>
                                        @elseif($daysLeft === 0)
                                            <span class="fw-bold">Tới hạn hôm nay</span>
                                        @elseif($daysLeft <= 2)
                                            <span class="fw-bold">Còn {{ $daysLeft }} ngày (mốc 2 ngày)</span>
                                        @elseif($daysLeft <= 7)
                                            <span>Còn {{ $daysLeft }} ngày (mốc 7 ngày)</span>
                                        @elseif($daysLeft <= 14)
                                            <span>Còn {{ $daysLeft }} ngày (mốc 14 ngày)</span>
                                        @else
                                            <span>Còn {{ $daysLeft }} ngày</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="opacity-75">
                                        <i class="fas fa-calendar-check me-1"></i>Chưa có deadline
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top border-light">
                                <div class="small fw-semibold text-muted d-flex align-items-center gap-2" title="{{ $processorName }}">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold border border-primary border-opacity-25" style="width: 24px; height: 24px; font-size: 0.6rem;">
                                        {{ $processorInitials ?: '--' }}
                                    </div>
                                    <span class="text-truncate" style="max-width: 120px; font-size: 0.75rem;">{{ explode(' ', $processorName)[count(explode(' ', $processorName)) - 1] ?? '--' }}</span>
                                </div>
                                <div class="small fw-semibold text-secondary opacity-75" style="font-size: 0.7rem;">
                                    @if($card->updated_at)
                                    {{ $card->updated_at->format('d/m/Y') }}
                                    @else
                                    --
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        @can('create_student_processing')
                        <a class="bg-white rounded-3 p-3 shadow-sm border text-decoration-none text-center d-block w-100 hover-shadow-up" href="{{ route('admin.processing.create') }}" style="border-style: dashed !important; border-color: #cbd5e1 !important;">
                            <i class="fas fa-plus-circle text-primary mb-1 fs-5 opacity-75"></i><br>
                            <span class="small fw-bold text-muted">Thêm mới</span>
                        </a>
                        @else
                        <div class="text-center py-4 text-muted small fw-bold">
                            <i class="fas fa-inbox fa-2x mb-2 opacity-25"></i><br>
                            <span class="opacity-50">Trống</span>
                        </div>
                        @endcan
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="deadlineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content tech-card border-0" id="deadlineForm" method="POST" action="#">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Thêm deadline</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">Học viên: <strong id="deadlineStudentName">-</strong></p>
                <div class="mb-3">
                    <label for="deadline_type" class="form-label fw-semibold">Loại deadline</label>
                    <select id="deadline_type" class="form-select" name="deadline_type">
                        @foreach($deadlineTypes as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="deadline_title" class="form-label fw-semibold">Tiêu đề *</label>
                    <input id="deadline_title" class="form-control" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="deadline_due_date" class="form-label fw-semibold">Ngày đến hạn *</label>
                    <input id="deadline_due_date" type="date" class="form-control" name="due_date" required>
                </div>
                <div class="mb-0">
                    <label for="deadline_note" class="form-label fw-semibold">Ghi chú</label>
                    <textarea id="deadline_note" class="form-control" name="note" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-tech-outline" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-tech-success">Lưu deadline</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="filterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="GET" class="modal-content tech-card shadow-lg border-0" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                    <span class="bg-primary bg-opacity-10 text-primary rounded text-center p-2 me-2">
                        <i class="fas fa-filter"></i>
                    </span>
                    Bộ lọc hồ sơ
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pt-3 pb-4">
                <div class="mb-3">
                    <label for="filter_search" class="form-label small fw-bold text-muted text-uppercase mb-1">Từ khóa</label>
                    <input id="filter_search" class="form-control" name="search" value="{{ request('search') }}" placeholder="Tên, mã hồ sơ, số điện thoại, trường...">
                </div>
                <div class="row g-3">
                    <div class="col-md-12 mb-1">
                        <label for="filter_profile_type" class="form-label small fw-bold text-muted text-uppercase mb-1">Loại hồ sơ</label>
                        <select id="filter_profile_type" class="form-select" name="profile_type">
                            <option value="">-- Tất cả --</option>
                            @foreach($profileTypes as $type => $meta)
                            <option value="{{ $type }}" {{ request('profile_type') === $type ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="filter_stage" class="form-label small fw-bold text-muted text-uppercase mb-1">Giai đoạn</label>
                        <select id="filter_stage" class="form-select" name="stage">
                            <option value="">-- Tất cả --</option>
                            @foreach($stageOptions as $stage)
                            <option value="{{ $stage['value'] }}" {{ request('stage') === $stage['value'] ? 'selected' : '' }}>{{ $stage['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="filter_program_country" class="form-label small fw-bold text-muted text-uppercase mb-1">Thị trường</label>
                        <select id="filter_program_country" class="form-select" name="program_country">
                            <option value="">-- Tất cả --</option>
                            <option value="Nhật Bản" {{ request('program_country') === 'Nhật Bản' ? 'selected' : '' }}>Nhật Bản</option>
                            <option value="Hàn Quốc" {{ request('program_country') === 'Hàn Quốc' ? 'selected' : '' }}>Hàn Quốc</option>
                            <option value="Đài Loan" {{ request('program_country') === 'Đài Loan' ? 'selected' : '' }}>Đài Loan</option>
                            <option value="Khác" {{ request('program_country') === 'Khác' ? 'selected' : '' }}>Khác</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="filter_processor_id" class="form-label small fw-bold text-muted text-uppercase mb-1">Cán bộ xử lý</label>
                        <select id="filter_processor_id" class="form-select" name="processor_id">
                            <option value="">-- Tất cả --</option>
                            @foreach($processors as $user)
                            <option value="{{ $user->id }}" {{ (string) request('processor_id') === (string) $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="filter_risk_level" class="form-label small fw-bold text-muted text-uppercase mb-1">Mức rủi ro</label>
                        <select id="filter_risk_level" class="form-select" name="risk_level">
                            <option value="">-- Tất cả --</option>
                            <option value="low" {{ request('risk_level') === 'low' ? 'selected' : '' }}>Thấp</option>
                            <option value="medium" {{ request('risk_level') === 'medium' ? 'selected' : '' }}>Trung bình</option>
                            <option value="high" {{ request('risk_level') === 'high' ? 'selected' : '' }}>Cao</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer px-4 pb-4 border-top-0 d-flex justify-content-between bg-white" style="border-radius: 0 0 16px 16px;">
                <a class="btn btn-light rounded-pill px-4 text-decoration-none fw-bold" href="{{ route('admin.processing.index') }}">
                    <i class="fas fa-undo me-1"></i>Xóa lọc
                </a>
                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border: none;">
                    Áp dụng
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('deadlineModal')?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const studentId = btn?.getAttribute('data-student-id');
        const studentName = btn?.getAttribute('data-student-name') || '-';

        const form = document.getElementById('deadlineForm');
        const nameEl = document.getElementById('deadlineStudentName');
        if (!form || !studentId) return;

        form.action = `{{ url('admin/processing') }}/${studentId}/deadlines`;
        if (nameEl) nameEl.textContent = studentName;
    });
    
    // Drag to scroll logic for Kanban board
    const ele = document.getElementById('kanban-scroll-container');
    if (ele) {
        let pos = { top: 0, left: 0, x: 0, y: 0 };
        const mouseDownHandler = function (e) {
            // Ignore if clicking on a card or button
            if (e.target.closest('.card') || e.target.closest('button') || e.target.closest('a')) {
                return;
            }
            ele.style.cursor = 'grabbing';
            ele.style.userSelect = 'none';
            pos = { left: ele.scrollLeft, top: ele.scrollTop, x: e.clientX, y: e.clientY };
            document.addEventListener('mousemove', mouseMoveHandler);
            document.addEventListener('mouseup', mouseUpHandler);
        };
        const mouseMoveHandler = function (e) {
            const dx = e.clientX - pos.x;
            const dy = e.clientY - pos.y;
            ele.scrollTop = pos.top - dy;
            ele.scrollLeft = pos.left - dx;
        };
        const mouseUpHandler = function () {
            ele.style.cursor = 'grab';
            ele.style.userSelect = 'auto';
            document.removeEventListener('mousemove', mouseMoveHandler);
            document.removeEventListener('mouseup', mouseUpHandler);
        };
        ele.addEventListener('mousedown', mouseDownHandler);
    }
</script>
@endsection
