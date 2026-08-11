<style>
    /* Giới hạn dropdown TomSelect khoảng 5 item (chiều cao mỗi item ~36px) */
    .ts-dropdown .ts-dropdown-content {
        max-height: 180px !important; 
    }
    .btn-xs {
        padding: 0.25rem 0.6rem;
        font-size: 0.75rem;
    }
    .btn-purple {
        background-color: #6f42c1;
        color: white;
        border: 1px solid #6f42c1;
    }
    .btn-purple:hover, .btn-purple:focus, .btn-purple:active {
        background-color: #5a32a3;
        color: white;
    }
    .btn-outline-purple {
        background-color: transparent;
        color: #6f42c1;
        border: 1px solid #6f42c1;
    }
    .btn-outline-purple:hover, .btn-outline-purple:focus, .btn-outline-purple:active {
        background-color: #6f42c1;
        color: white;
    }
</style>
<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #6f42c1 0%, #4e2a84 100%); padding: 20px 25px; position: sticky; top: 0; z-index: 10;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-calendar-check me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Đề xuất
            </h6>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-md-none" onclick="toggleActionColumn()" id="toggleActionBtn">
                    <i class="fas fa-eye-slash me-1"></i> <span>Ẩn thao tác</span>
                </button>
                @if($isDeptManager)
                    <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#deptShiftProposalModal">
                        <i class="fas fa-history me-1"></i> Đề xuất tăng ca PB
                    </button>
                @endif
                <button type="button" class="btn btn-sm btn-light rounded-pill px-3 fw-bold shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#leaveRequestModal">
                    <i class="fas fa-plus me-1"></i> Gửi đề xuất
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <!-- Filter bar -->
        <div class="p-3 border-bottom bg-light d-flex gap-2 flex-wrap align-items-center">
            <button type="button" class="btn btn-xs btn-purple rounded-pill px-3 fw-bold shadow-sm btn-filter-type" data-filter="all" onclick="filterLeaveRequests('all')">Tất cả</button>
            <button type="button" class="btn btn-xs btn-outline-purple rounded-pill px-3 fw-bold shadow-sm btn-filter-type" data-filter="paid" onclick="filterLeaveRequests('paid')">Nghỉ phép</button>
            <button type="button" class="btn btn-xs btn-outline-purple rounded-pill px-3 fw-bold shadow-sm btn-filter-type" data-filter="unpaid" onclick="filterLeaveRequests('unpaid')">Nghỉ không lương</button>
            <button type="button" class="btn btn-xs btn-outline-purple rounded-pill px-3 fw-bold shadow-sm btn-filter-type" data-filter="late" onclick="filterLeaveRequests('late')">Xin đi muộn/Về sớm</button>
            <button type="button" class="btn btn-xs btn-outline-purple rounded-pill px-3 fw-bold shadow-sm btn-filter-type" data-filter="overtime" onclick="filterLeaveRequests('overtime')">Tăng ca</button>
            <button type="button" class="btn btn-xs btn-outline-purple rounded-pill px-3 fw-bold shadow-sm btn-filter-type" data-filter="attendance_clarification" onclick="filterLeaveRequests('attendance_clarification')">Giải trình</button>
            <button type="button" class="btn btn-xs btn-outline-purple rounded-pill px-3 fw-bold shadow-sm btn-filter-type" data-filter="business_trip" onclick="filterLeaveRequests('business_trip')">Công tác</button>
            <button type="button" class="btn btn-xs btn-outline-purple rounded-pill px-3 fw-bold shadow-sm btn-filter-type" data-filter="compensatory" onclick="filterLeaveRequests('compensatory')">Nghỉ bù</button>
        </div>
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr style="white-space: nowrap;">
                        <th class="ps-4">Nhân viên</th>
                        <th>Loại nghỉ</th>
                        <th>Thời gian</th>
                        <th class="text-center">Số ngày</th>
                        <th>Lý do & Ảnh</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center pe-4 action-column">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests ?? [] as $lr)
                        <tr id="lr-{{ $lr->id }}" data-type="{{ $lr->type }}">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $lr->user->name }}
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($lr->type == 'paid')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">Nghỉ có
                                        lương</span>
                                @elseif ($lr->type == 'compensatory')
                                    <span class="badge bg-purple bg-opacity-10 text-purple rounded-pill px-2" style="color: #8e44ad !important; background-color: rgba(142, 68, 173, 0.1) !important;">Nghỉ bù</span>
                                @elseif ($lr->type == 'late')
                                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2">Xin đi muộn/Về
                                        sớm</span>
                                @elseif ($lr->type == 'overtime')
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2">Tăng ca</span>
                                @elseif ($lr->type == 'attendance_clarification')
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2" style="color: #e67e22 !important; background-color: rgba(230, 126, 34, 0.1) !important;">Giải trình chấm công</span>
                                @elseif ($lr->type == 'business_trip')
                                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2" style="color: #2980b9 !important; background-color: rgba(41, 128, 185, 0.1) !important;">Đi công tác</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2">Nghỉ
                                        không lương</span>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-bold text-dark">
                                    @php
                                        $startDt = \Carbon\Carbon::parse($lr->start_date);
                                        $endDt   = $lr->end_date ? \Carbon\Carbon::parse($lr->end_date) : null;
                                    @endphp
                                    @if($lr->type == 'overtime')
                                        {{ $startDt->format('d/m/Y') }}
                                        @if($endDt)
                                            <span class="text-muted fw-normal">{{ $startDt->format('H:i') }} &rarr; {{ $endDt->format('H:i') }}</span>
                                        @endif
                                    @else
                                        @php
                                            $sameDay = $endDt ? $startDt->isSameDay($endDt) : true;
                                        @endphp
                                        @if($sameDay)
                                            {{ $startDt->format('d/m/Y') }}
                                            @if($endDt)
                                                <span class="text-muted fw-normal">{{ $startDt->format('H:i') }} &rarr; {{ $endDt->format('H:i') }}</span>
                                            @endif
                                        @else
                                            {{ $startDt->format('d/m/Y H:i') }}
                                            <br>
                                            <span class="text-muted fw-normal">&rarr; {{ $endDt->format('d/m/Y H:i') }}</span>
                                        @endif
                                    @endif
                                    @if($lr->type == 'compensatory' && $lr->worked_date)
                                        <div class="mt-1 text-muted font-normal" style="font-size: 0.7rem; line-height: 1.2;">
                                            <i class="fas fa-history me-1"></i>Đã làm: {{ \Carbon\Carbon::parse($lr->worked_date)->format('d/m/Y') }}
                                            @if($lr->worked_from && $lr->worked_to)
                                                ({{ \Carbon\Carbon::parse($lr->worked_from)->format('H:i') }} - {{ \Carbon\Carbon::parse($lr->worked_to)->format('H:i') }})
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @if($lr->type === 'late')
                                    <span class="badge bg-light text-dark border rounded-pill">{{ (int)$lr->total_days }} phút</span>
                                @elseif($lr->type === 'overtime')
                                    <span class="badge bg-light text-dark border rounded-pill">{{ floatval($lr->total_days) }} ngày</span>
                                @else
                                    <span class="badge bg-light text-dark border rounded-pill">{{ floatval($lr->total_days) }} ngày</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="text-muted small d-inline-block"
                                        style="max-width: 180px; white-space: normal;" title="{{ $lr->reason }}">
                                        @if($lr->type == 'compensatory' && $lr->work_content)
                                            <span class="text-dark fw-bold">Công việc:</span> {{ $lr->work_content }}<br>
                                        @endif
                                        @if($lr->reason)
                                            <span class="text-dark fw-bold">Lý do:</span> {{ $lr->reason }}
                                        @elseif(!($lr->type == 'compensatory' && $lr->work_content))
                                            --
                                        @endif
                                    </span>
                                    @if ($lr->image)
                                        <a href="{{ str_contains($lr->image, '/') ? asset('storage/' . $lr->image) : route('admin.media.serve', ['filename' => $lr->image]) }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                            style="width: 28px; height: 28px;" title="Xem ảnh đính kèm">
                                            <i class="fas fa-image" style="font-size: 0.75rem;"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @if ($lr->status == 'pending')
                                    @php
                                        // Lấy bước đang pending từ Proposal (nếu có)
                                        $activeProposalStep = null;
                                        $activeStepName = null;
                                        $activeStepApproverNames = [];
                                        if ($lr->proposal_id && $lr->proposal) {
                                            $activeProposalStep = $lr->proposal->steps
                                                ->where('status', 'pending')
                                                ->sortBy('step_level')
                                                ->first();
                                            if ($activeProposalStep) {
                                                $activeStepName = $activeProposalStep->name;
                                                $activeStepApproverNames = $activeProposalStep->approvals
                                                    ->where('status', 'pending')
                                                    ->map(fn($a) => optional($a->user)->name)
                                                    ->filter()
                                                    ->values()
                                                    ->toArray();
                                            }
                                        }
                                    @endphp
                                    @if($activeProposalStep)
                                        <span class="badge bg-warning text-dark rounded-pill px-3"
                                            title="Bước: {{ $activeStepName }}">
                                            <i class="fas fa-hourglass-half me-1"></i>
                                            {{ $activeStepName }}
                                            @if(count($activeStepApproverNames))
                                                <br><small style="font-size:0.7rem;">Chờ: {{ implode(', ', $activeStepApproverNames) }}</small>
                                            @endif
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3">
                                            <i class="fas fa-clock me-1"></i> Chờ duyệt
                                        </span>
                                    @endif
                                @elseif($lr->status == 'approved')
                                    <div class="d-flex flex-column align-items-center">
                                        <span class="badge bg-success rounded-pill px-3"><i
                                                class="fas fa-check-circle me-1"></i> Đã duyệt</span>
                                        @if($lr->approver_name)
                                            <small class="text-muted mt-1" style="font-size: 0.7rem;">Bởi: {{ $lr->approver_name }}</small>
                                        @endif
                                    </div>
                                @else
                                    <span class="badge bg-danger rounded-pill px-3"><i
                                            class="fas fa-times-circle me-1"></i> Từ chối</span>
                                @endif

                                {{-- Nút "Xem đề xuất" liên kết sang trang Proposals --}}
                                @if($lr->proposal_id)
                                    <div class="mt-1">
                                        <a href="{{ route('admin.proposals.index') }}?proposal_id={{ $lr->proposal_id }}"
                                           class="badge text-decoration-none rounded-pill px-2 py-1"
                                           style="background: linear-gradient(135deg, #6f42c1 0%, #4e2a84 100%); color: #fff; font-size: 0.65rem; transition: all 0.2s ease;"
                                           onmouseover="this.style.opacity='0.85'; this.style.transform='scale(1.05)'"
                                           onmouseout="this.style.opacity='1'; this.style.transform='scale(1)'"
                                           title="Xem đề xuất trên trang Phê duyệt">
                                            <i class="fas fa-external-link-alt me-1"></i>Xem đề xuất
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td class="text-center pe-4 action-column">
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- Nếu là Quản lý: Có quyền Duyệt/Từ chối (nếu đang chờ) và Có quyền Xoá --}}
                                    @if ($lr->status == 'pending')
                                        @php
                                            $canCurrentApprove = false;

                                            if (auth()->user()->isAdmin()) {
                                                $canCurrentApprove = true;
                                            } elseif ($lr->proposal_id && $lr->proposal) {
                                                // Đơn có Proposal: Kiểm tra xem user hiện tại có trong active step không
                                                $activeStep = $lr->proposal->steps
                                                    ->where('status', 'pending')
                                                    ->sortBy('step_level')
                                                    ->first();
                                                if ($activeStep) {
                                                    $canCurrentApprove = $activeStep->approvals
                                                        ->where('user_id', auth()->id())
                                                        ->where('status', 'pending')
                                                        ->isNotEmpty();
                                                }
                                            } else {
                                                // Đơn thường không qua Proposal: Cấp trên trực tiếp duyệt
                                                if (auth()->id() == $lr->user->user_id) {
                                                    $canCurrentApprove = true;
                                                }
                                            }
                                        @endphp

                                        @if($canCurrentApprove)
                                            <div class="d-flex gap-1 align-items-center">
                                                {{-- Nút Duyệt -> mở modal nhập lý do --}}
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                                                    style="width: 32px; height: 32px;" title="Duyệt"
                                                    onclick="openLeaveApproveModal({{ $lr->id }}, '{{ addslashes($lr->user->name) }}', '{{ addslashes($lr->total_days) }} ngày')"
                                                    data-bs-toggle="modal" data-bs-target="#leaveApproveModal">
                                                    <i class="fas fa-check"></i>
                                                </button>

                                                {{-- Nút Từ chối -> mở modal nhập lý do --}}
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                                                    style="width: 32px; height: 32px;" title="Từ chối"
                                                    onclick="openLeaveRejectModal({{ $lr->id }}, '{{ addslashes($lr->user->name) }}', '{{ addslashes($lr->total_days) }} ngày')"
                                                    data-bs-toggle="modal" data-bs-target="#leaveRejectModal">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        @else
                                             <span class="text-muted small" title="Đơn đang ở bước khác trong luồng duyệt">Đang chờ...</span>
                                        @endif
                                    @endif

                                    @if ($canDeleteLeave)
                                        {{-- Nút xoá cho Quản lý (xoá bất kỳ trạng thái nào) --}}
                                        <form action="{{ route('admin.work-shifts.leave-requests.destroy', $lr->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Xoá bản ghi này? Nếu là đề xuất đã duyệt thì hệ thống sẽ tính lại công/lương.')">
                                            @csrf @method('DELETE')
                                            <button
                                                class="btn btn-sm btn-light text-danger rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm border"
                                                style="width: 32px; height: 32px;" title="Xoá">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @elseif($lr->user_id == auth()->id() && $lr->status == 'pending')
                                        {{-- Nhân viên: Chỉ được xoá đề xuất của mình khi còn đang Chờ duyệt --}}
                                        <form action="{{ route('admin.work-shifts.leave-requests.destroy', $lr->id) }}"
                                            method="POST" onsubmit="return confirm('Xoá đề xuất này?')">
                                            @csrf @method('DELETE')
                                            <button
                                                class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                                                style="width: 32px; height: 32px;" title="Xoá">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">--</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center text-muted">
                                    <i class="fas fa-calendar-minus fa-3x opacity-25 mb-3"></i>
                                    <h6>Chưa có đề xuất nào</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Gửi Đề Xuất --}}
<div class="modal fade" id="leaveRequestModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="leaveRequestForm" action="{{ route('admin.work-shifts.leave-requests.store') }}" method="POST"
            enctype="multipart/form-data" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header border-bottom-0 rounded-top-4 text-white"
                style="background: linear-gradient(135deg, #6f42c1 0%, #4e2a84 100%);">
                <h5 class="modal-title fw-bold"><i class="fas fa-paper-plane me-2"></i>Gửi Đề Xuất</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Loại hình / Loại đơn <span class="text-danger">*</span></label>
                    <select name="type" id="lr_type" class="form-select border-0 bg-light" required>
                        <option value="paid">Nghỉ có lương (Trừ vào phép tháng)</option>
                        <option value="compensatory">Nghỉ bù (Có đối chiếu chấm công)</option>
                        <option value="unpaid">Nghỉ không lương</option>
                        <option value="late">Xin đi muộn / Về sớm</option>
                        <option value="overtime">Tăng ca</option>
                        <option value="attendance_clarification">Giải trình chấm công</option>
                        <option value="business_trip">Đi công tác</option>
                    </select>
                </div>

                <div id="compensatory_fields" style="display: none;">
                    <div class="card border border-light-subtle rounded-3 p-3 bg-light-50 mb-3" style="background-color: rgba(142, 68, 173, 0.05) !important;">
                        <h6 class="fw-bold text-purple mb-3" style="color: #8e44ad !important;">
                            <i class="fas fa-history me-1"></i> Thời gian đã làm việc thực tế
                        </h6>
                        <div class="row g-2 mb-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted">Ngày đã làm <span class="text-danger">*</span></label>
                                <input type="date" name="worked_date" id="lr_worked_date" class="form-control border-0 bg-white shadow-sm">
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Từ giờ <span class="text-danger">*</span></label>
                                <input type="time" name="worked_from" id="lr_worked_from" class="form-control border-0 bg-white shadow-sm" value="08:00">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Đến giờ <span class="text-danger">*</span></label>
                                <input type="time" name="worked_to" id="lr_worked_to" class="form-control border-0 bg-white shadow-sm" value="17:30">
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-bold text-muted">Nội dung công việc <span class="text-danger">*</span></label>
                            <input type="text" name="work_content" id="lr_work_content" class="form-control border-0 bg-white shadow-sm" placeholder="Mô tả công việc đã làm...">
                        </div>
                    </div>
                </div>

                <div id="clarification_fields" style="display: none;">
                    <div class="card border border-light-subtle rounded-3 p-3 bg-light-50 mb-3" style="background-color: rgba(46, 204, 113, 0.05) !important;">
                        <h6 class="fw-bold text-success mb-3">
                            <i class="fas fa-edit me-1"></i> Chọn thời gian giải trình
                        </h6>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Ngày giải trình <span class="text-danger">*</span></label>
                                <input type="date" id="lr_clarify_date" class="form-control border-0 bg-white shadow-sm" onchange="updateClarificationDatetimes()">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Chọn ca giải trình <span class="text-danger">*</span></label>
                                <select id="lr_clarify_shift" class="form-select border-0 bg-white shadow-sm" onchange="updateClarificationDatetimes()">
                                    <option value="morning">Ca sáng ({{ $attendanceSettings['morning_start_time'] ?? '08:00' }} - {{ $attendanceSettings['morning_end_time'] ?? '12:00' }})</option>
                                    <option value="afternoon">Ca chiều ({{ $attendanceSettings['afternoon_start_time'] ?? '13:30' }} - {{ $attendanceSettings['afternoon_end_time'] ?? '17:30' }})</option>
                                    <option value="full">Cả ngày ({{ $attendanceSettings['morning_start_time'] ?? '08:00' }} - {{ $attendanceSettings['afternoon_end_time'] ?? '17:30' }})</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-muted" id="lr_start_label">Từ ngày & giờ <span
                                class="text-danger">*</span></label>
                        <input type="datetime-local" name="start_date" id="lr_start_date"
                            class="form-control border-0 bg-light" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-muted" id="lr_end_label">Đến ngày & giờ <span
                                class="text-danger">*</span></label>
                        <input type="datetime-local" name="end_date" id="lr_end_date"
                            class="form-control border-0 bg-light" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted" id="lr_total_label">Tổng số ngày nghỉ <span
                            class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="total_days" id="lr_total_days"
                        class="form-control border-0 bg-light fw-bold" required value="1" min="0">
                    <div class="form-text text-info small" id="lr_total_hint"><i class="fas fa-info-circle me-1"></i> Có thể nhập số thập phân, tối đa 2 chữ số sau dấu phẩy (vd: 0.5, 1.25, 2.5).</div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Lý do</label>
                    <textarea name="reason" class="form-control border-0 bg-light" rows="3"
                        placeholder="Nhập lý do để Quản lý dễ xem xét..."></textarea>
                </div>

                <div class="mb-0">
                    <label class="form-label small fw-bold text-muted">Ảnh đính kèm (nếu có)</label>
                    <input type="file" name="image_file" class="form-control border-0 bg-light" accept="image/*">
                    <div class="form-text small">Ví dụ: Giấy khám sức khỏe, bằng chứng lý do nghỉ...</div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold"
                    style="background-color: #6f42c1; border:none;">
                    <i class="fas fa-check-circle me-1"></i> Gửi ngay
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Đề Xuất Phòng Ban --}}
@if($isDeptManager)
<div class="modal fade" id="deptShiftProposalModal" tabindex="-1" aria-labelledby="deptShiftProposalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="deptShiftProposalForm" action="{{ route('admin.work-shifts.dept-proposal.store') }}" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header border-bottom-0 rounded-top-4 text-white"
                style="background: linear-gradient(135deg, #6f42c1 0%, #4e2a84 100%);">
                <h5 class="modal-title fw-bold" id="deptShiftProposalModalLabel"><i class="fas fa-history me-2"></i>Đề xuất tăng ca phòng ban</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                <!-- Section 1: Chọn Nhân Sự -->
                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark"><i class="fas fa-users text-primary me-1"></i>1. Chọn nhân sự phòng ban <span class="text-danger">*</span></label>
                    <div class="card border border-light-subtle rounded-3 p-3 bg-light-50">
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <input type="text" id="staff_search" class="form-control form-control-sm border-0 bg-white shadow-sm" placeholder="Tìm nhanh nhân viên..." style="max-width: 250px;">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="toggleSelectAllStaff(true)">Chọn tất cả</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary" onclick="toggleSelectAllStaff(false)">Bỏ chọn</button>
                            </div>
                        </div>
                        <div class="row g-2 overflow-auto" style="max-height: 180px;" id="staff_checkbox_list">
                            @forelse($deptStaff ?? [] as $staff)
                                <div class="col-md-4 col-sm-6 staff-checkbox-wrapper">
                                    <div class="form-check p-2 bg-white rounded shadow-sm border border-light-subtle d-flex align-items-center gap-2">
                                        <input class="form-check-input ms-1 staff-checkbox" type="checkbox" name="user_ids[]" value="{{ $staff->id }}" id="staff-{{ $staff->id }}">
                                        <label class="form-check-label text-dark small fw-bold text-truncate" for="staff-{{ $staff->id }}" title="{{ $staff->name }}">
                                            {{ $staff->name }}
                                        </label>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center text-muted py-3">
                                    Không có nhân viên nào trong phòng ban để phân ca.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Section 2: Chọn khoảng thời gian tăng ca -->
                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark"><i class="fas fa-calendar-day text-info me-1"></i>2. Chọn khoảng thời gian <span class="text-danger">*</span></label>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Từ ngày</label>
                            <input type="date" name="start_date" id="dept_start_date" class="form-control border-0 bg-light" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Đến ngày</label>
                            <input type="date" name="end_date" id="dept_end_date" class="form-control border-0 bg-light" required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Chọn Ngày Trong Tuần & Nhập Thời Gian -->
                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark"><i class="fas fa-calendar-alt text-warning me-1"></i>3. Chọn ngày trong tuần & nhập thời gian tăng ca <span class="text-danger">*</span></label>
                    <div class="table-responsive border border-light-subtle rounded-3">
                        <table class="table table-modern table-bordered mb-0 align-middle text-center small">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40%;">Thứ</th>
                                    <th style="width: 30%;">Giờ vào</th>
                                    <th style="width: 30%;">Giờ ra</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $weekdays = [
                                        1 => 'Thứ Hai',
                                        2 => 'Thứ Ba',
                                        3 => 'Thứ Tư',
                                        4 => 'Thứ Năm',
                                        5 => 'Thứ Sáu',
                                        6 => 'Thứ Bảy',
                                        0 => 'Chủ Nhật',
                                    ];
                                @endphp
                                @foreach($weekdays as $dayVal => $dayName)
                                    <tr class="day-row" data-day="{{ $dayVal }}">
                                        <td>
                                            <div class="form-check d-inline-flex align-items-center text-start">
                                                <input class="form-check-input day-checkbox" type="checkbox" name="days[]" value="{{ $dayVal }}" id="day-{{ $dayVal }}" onchange="toggleDayTimeInputs({{ $dayVal }})">
                                                <label class="form-check-label fw-bold text-dark ms-2" for="day-{{ $dayVal }}">
                                                    {{ $dayName }}
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="time" name="times[{{ $dayVal }}][start]" id="time-start-{{ $dayVal }}" class="form-control form-control-sm border-0 bg-light text-center fw-bold day-time-input" value="08:00" disabled>
                                        </td>
                                        <td>
                                            <input type="time" name="times[{{ $dayVal }}][end]" id="time-end-{{ $dayVal }}" class="form-control form-control-sm border-0 bg-light text-center fw-bold day-time-input" value="17:30" disabled>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Section 4: Lý do tăng ca -->
                <div class="mb-0">
                    <label class="form-label small fw-bold text-dark"><i class="fas fa-edit text-success me-1"></i>4. Lý do tăng ca</label>
                    <textarea name="reason" class="form-control border-0 bg-light rounded-3" rows="3" placeholder="Nhập lý do điều chỉnh tăng ca cho nhân viên..."></textarea>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold" style="background-color: #6f42c1; border:none;">
                    <i class="fas fa-check-circle me-1"></i> Gửi đề xuất
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    const lrType       = document.getElementById('lr_type');
    const lrStartDate  = document.getElementById('lr_start_date');
    const lrEndDate    = document.getElementById('lr_end_date');
    const lrTotalDays  = document.getElementById('lr_total_days');
    const lrStartLabel = document.getElementById('lr_start_label');
    const lrEndLabel   = document.getElementById('lr_end_label');
    const lrTotalLabel = document.getElementById('lr_total_label');
    const lrTotalHint  = document.getElementById('lr_total_hint');

    // Cài đặt giờ làm việc từ hệ thống (truyền từ backend)
    const workSettings = @json($attendanceSettings ?? []);

    // Parse chuỗi "HH:MM" thành {h, m}
    function parseTimeStr(str, defH, defM) {
        if (!str) return { h: defH, m: defM };
        const p = str.split(':');
        return { h: parseInt(p[0]) || defH, m: parseInt(p[1]) || defM };
    }

    // Tính số phút giao nhau giữa 2 khoảng [a1,a2] và [b1,b2] (timestamp ms)
    function overlapMinutes(a1, a2, b1, b2) {
        const s = Math.max(a1, b1), e = Math.min(a2, b2);
        return Math.max(0, (e - s) / 60000);
    }

    // Hàm tạo giá trị datetime mặc định (hôm nay, giờ hiện tại) định dạng ISO local cho datetime-local
    function getNowLocal() {
        const today = new Date();
        const pad = n => String(n).padStart(2, '0');
        return `${today.getFullYear()}-${pad(today.getMonth()+1)}-${pad(today.getDate())}T${pad(today.getHours())}:${pad(today.getMinutes())}`;
    }

    // Cập nhật giá trị cho start_date và end_date khi chọn ngày/ca giải trình
    function updateClarificationDatetimes() {
        const dateVal = document.getElementById('lr_clarify_date').value;
        const shiftVal = document.getElementById('lr_clarify_shift').value;
        if (!dateVal) return;

        let startT = workSettings.morning_start_time || '08:00';
        let endT = workSettings.morning_end_time || '12:00';

        if (shiftVal === 'afternoon') {
            startT = workSettings.afternoon_start_time || '13:30';
            endT = workSettings.afternoon_end_time || '17:30';
        } else if (shiftVal === 'full') {
            startT = workSettings.morning_start_time || '08:00';
            endT = workSettings.afternoon_end_time || '17:30';
        }

        lrStartDate.value = `${dateVal}T${startT}`;
        lrEndDate.value = `${dateVal}T${endT}`;
        
        calcLeaveDays();
    }

    // Khởi tạo giá trị mặc định cho input
    (function initDatetimeDefaults() {
        const now = getNowLocal();
        if (!lrStartDate.value) lrStartDate.value = now;
        if (!lrEndDate.value) lrEndDate.value = now;

        // Khởi tạo trạng thái ban đầu (readonly, hint) theo loại nghỉ mặc định
        applyTypeMode(lrType.value);
        calcLeaveDays();
    })();

    function applyTypeMode(type) {
        const endCol = lrEndDate.closest('.col-md-6');
        const totalCol = lrTotalDays.closest('.mb-3');
        const nowLocal = getNowLocal();

        const compFields = document.getElementById('compensatory_fields');
        const clarifyFields = document.getElementById('clarification_fields');
        const workedDate = document.getElementById('lr_worked_date');
        const workedFrom = document.getElementById('lr_worked_from');
        const workedTo = document.getElementById('lr_worked_to');
        const workContent = document.getElementById('lr_work_content');
        const clarifyDate = document.getElementById('lr_clarify_date');

        // Reset hiển thị của hàng chứa start/end date
        if (endCol) endCol.closest('.row').style.display = '';

        if (type === 'compensatory') {
            if (compFields) compFields.style.display = 'block';
            if (clarifyFields) clarifyFields.style.display = 'none';
            if (workedDate) workedDate.required = true;
            if (workedFrom) workedFrom.required = true;
            if (workedTo) workedTo.required = true;
            if (workContent) workContent.required = true;
            if (clarifyDate) clarifyDate.required = false;

            lrStartLabel.innerHTML = 'Nghỉ bù từ ngày & giờ <span class="text-danger">*</span>';
            lrEndLabel.innerHTML   = 'Nghỉ bù đến ngày & giờ <span class="text-danger">*</span>';
            lrTotalLabel.innerHTML = 'Tổng số ngày nghỉ bù <span class="text-danger">*</span>';
            lrStartDate.type = 'datetime-local';
            
            if (lrStartDate.value && !lrStartDate.value.includes('T')) {
                lrStartDate.value = lrStartDate.value + 'T08:00';
            }
            if (!lrEndDate.value && lrStartDate.value) {
                lrEndDate.value = lrStartDate.value;
            }
            
            if (endCol) endCol.style.display = '';
            if (totalCol) totalCol.style.display = '';
            lrEndDate.required = true;
            lrTotalDays.required = true;

            lrTotalDays.step  = '0.01';
            lrTotalDays.value = '0';
            lrTotalDays.readOnly = true;
            lrTotalHint.innerHTML = '<i class="fas fa-calculator me-1"></i> Tự động tính dựa trên giờ nghỉ (8h = 1 ngày). Lưu ý: Số ngày nghỉ bù được duyệt tối đa bằng thời gian đã làm thực tế có dữ liệu chấm công.';
        } else if (type === 'attendance_clarification') {
            if (compFields) compFields.style.display = 'none';
            if (clarifyFields) clarifyFields.style.display = 'block';
            if (workedDate) workedDate.required = false;
            if (workedFrom) workedFrom.required = false;
            if (workedTo) workedTo.required = false;
            if (workContent) workContent.required = false;
            if (clarifyDate) clarifyDate.required = true;

            // Ẩn hàng ngày/giờ bắt đầu & kết thúc thủ công
            if (endCol) endCol.closest('.row').style.display = 'none';

            lrStartLabel.innerHTML = 'Từ ngày & giờ <span class="text-danger">*</span>';
            lrEndLabel.innerHTML   = 'Đến ngày & giờ <span class="text-danger">*</span>';
            lrTotalLabel.innerHTML = 'Tổng số ngày giải trình <span class="text-danger">*</span>';
            lrStartDate.type = 'datetime-local';

            if (totalCol) totalCol.style.display = '';
            lrTotalDays.required = true;
            lrTotalDays.readOnly = true;
            lrTotalHint.innerHTML = '<i class="fas fa-calculator me-1"></i> Tự động tính dựa trên ca làm việc đã chọn (8h = 1 ngày).';

            // Gán ngày mặc định nếu chưa chọn
            if (clarifyDate && !clarifyDate.value) {
                const today = new Date();
                const pad = n => String(n).padStart(2, '0');
                clarifyDate.value = `${today.getFullYear()}-${pad(today.getMonth()+1)}-${pad(today.getDate())}`;
            }

            updateClarificationDatetimes();
        } else {
            if (compFields) compFields.style.display = 'none';
            if (clarifyFields) clarifyFields.style.display = 'none';
            if (workedDate) workedDate.required = false;
            if (workedFrom) workedFrom.required = false;
            if (workedTo) workedTo.required = false;
            if (workContent) workContent.required = false;
            if (clarifyDate) clarifyDate.required = false;

            lrStartLabel.innerHTML = 'Từ ngày & giờ <span class="text-danger">*</span>';
            lrEndLabel.innerHTML   = 'Đến ngày & giờ <span class="text-danger">*</span>';
            lrTotalLabel.innerHTML = 'Tổng số ngày nghỉ <span class="text-danger">*</span>';
            lrStartDate.type = 'datetime-local';
            
            if (lrStartDate.value && !lrStartDate.value.includes('T')) {
                lrStartDate.value = lrStartDate.value + 'T08:00';
            }
            if (!lrEndDate.value && lrStartDate.value) {
                lrEndDate.value = lrStartDate.value;
            }
            
            if (endCol) endCol.style.display = '';
            if (totalCol) totalCol.style.display = '';
            lrEndDate.required = true;
            lrTotalDays.required = true;

            lrTotalDays.step  = '0.01';
            lrTotalDays.value = '0';
            lrTotalDays.readOnly = true;
            lrTotalHint.innerHTML = '<i class="fas fa-calculator me-1"></i> Tự động tính dựa trên giờ làm việc (8h = 1 ngày). Chọn ngày/giờ bắt đầu & kết thúc.';
        }
    }

    function calcLeaveDays() {
        if (lrType.value === 'overtime') {
            const startVal = lrStartDate.value ? lrStartDate.value.trim().replace(' ', 'T') : '';
            const endVal   = lrEndDate.value ? lrEndDate.value.trim().replace(' ', 'T') : '';
            const start  = new Date(startVal);
            const end    = new Date(endVal);

            if (isNaN(start) || isNaN(end) || end < start) {
                lrTotalDays.value = '0';
                return;
            }

            // Ràng buộc cùng ngày: Tự động đổi ngày của end_date giống start_date
            const startDayStr = start.toDateString();
            const endDayStr = end.toDateString();
            if (startDayStr !== endDayStr) {
                const pad = n => String(n).padStart(2, '0');
                const startDay = `${start.getFullYear()}-${pad(start.getMonth()+1)}-${pad(start.getDate())}`;
                const endHours = pad(end.getHours());
                const endMins = pad(end.getMinutes());
                lrEndDate.value = `${startDay}T${endHours}:${endMins}`;
                
                // Đệ quy tính lại sau khi gán
                calcLeaveDays();
                return;
            }

            const diffMins = Math.round((end - start) / 60000);
            const totalHours = diffMins / 60;
            const totalDays = Math.round((totalHours / 8) * 100) / 100;
            lrTotalDays.value = totalDays > 0 ? totalDays : 0;

            lrTotalHint.innerHTML = '<i class="fas fa-calculator me-1"></i> '
                + totalHours.toFixed(1) + 'h ÷ 8h = <strong>' + totalDays + ' ngày tăng ca</strong>';
            return;
        }
        const isLate = lrType.value === 'late';
        const startVal = lrStartDate.value ? lrStartDate.value.trim().replace(' ', 'T') : '';
        const endVal   = lrEndDate.value ? lrEndDate.value.trim().replace(' ', 'T') : '';
        const start  = new Date(startVal);
        const end    = new Date(endVal);

        if (isNaN(start) || isNaN(end) || end < start) return;

        if (isLate) {
            // Tính phút
            const diffMins = Math.round((end - start) / 60000);
            if (diffMins > 0) lrTotalDays.value = diffMins;
            return;
        }

        // === Tính giờ nghỉ thực tế dựa trên giờ làm việc hệ thống ===
        const mS = parseTimeStr(workSettings.morning_start_time, 8, 0);
        const mE = parseTimeStr(workSettings.morning_end_time, 12, 0);
        const aS = parseTimeStr(workSettings.afternoon_start_time, 13, 30);
        const aE = parseTimeStr(workSettings.afternoon_end_time, 17, 30);

        let totalMins = 0;
        const day = new Date(start.getFullYear(), start.getMonth(), start.getDate());
        const last = new Date(end.getFullYear(), end.getMonth(), end.getDate());

        while (day <= last) {
            const y = day.getFullYear(), mo = day.getMonth(), d = day.getDate();

            // Buổi sáng: tính phút giao nhau giữa khoảng nghỉ và giờ làm sáng
            totalMins += overlapMinutes(
                start.getTime(), end.getTime(),
                new Date(y, mo, d, mS.h, mS.m).getTime(),
                new Date(y, mo, d, mE.h, mE.m).getTime()
            );
            // Buổi chiều: tính phút giao nhau giữa khoảng nghỉ và giờ làm chiều
            totalMins += overlapMinutes(
                start.getTime(), end.getTime(),
                new Date(y, mo, d, aS.h, aS.m).getTime(),
                new Date(y, mo, d, aE.h, aE.m).getTime()
            );

            day.setDate(day.getDate() + 1);
        }

        const totalHours = totalMins / 60;
        let totalDays  = Math.round((totalHours / 8) * 100) / 100;
        lrTotalDays.value = totalDays > 0 ? totalDays : 0;

        // Hiển thị chi tiết phép tính cho user
        const mLabel = (workSettings.morning_start_time || '08:00') + '–' + (workSettings.morning_end_time || '12:00');
        const aLabel = (workSettings.afternoon_start_time || '13:30') + '–' + (workSettings.afternoon_end_time || '17:30');
        lrTotalHint.innerHTML = '<i class="fas fa-calculator me-1"></i> '
            + totalHours.toFixed(1) + 'h ÷ 8h = <strong>' + totalDays + ' ngày</strong>'
            + ' <span class="text-muted">(Sáng ' + mLabel + ', Chiều ' + aLabel + ')</span>';
    }

    // Đăng ký xác thực khi submit form đề xuất
    document.getElementById('leaveRequestForm').addEventListener('submit', function(e) {
        let hasError = false;
        if (lrType.value === 'overtime') {
            const startVal = lrStartDate.value ? lrStartDate.value.trim().replace(' ', 'T') : '';
            const endVal   = lrEndDate.value ? lrEndDate.value.trim().replace(' ', 'T') : '';
            const start = new Date(startVal);
            const end = new Date(endVal);

            if (isNaN(start) || isNaN(end)) {
                e.preventDefault();
                alert('Vui lòng chọn thời gian tăng ca hợp lệ!');
                hasError = true;
            } else if (start.toDateString() !== end.toDateString()) {
                e.preventDefault();
                alert('Ngày bắt đầu và ngày kết thúc tăng ca phải cùng ngày!');
                hasError = true;
            } else if (end < start) {
                e.preventDefault();
                alert('Thời gian kết thúc tăng ca phải lớn hơn hoặc bằng thời gian bắt đầu!');
                hasError = true;
            }
        }

        if (lrType.value === 'compensatory') {
            const workedDate = document.getElementById('lr_worked_date');
            const workedFrom = document.getElementById('lr_worked_from');
            const workedTo = document.getElementById('lr_worked_to');
            const workContent = document.getElementById('lr_work_content');

            if (!workedDate.value || !workedFrom.value || !workedTo.value || !workContent.value) {
                e.preventDefault();
                alert('Vui lòng điền đầy đủ thông tin thời gian đã làm việc thực tế!');
                hasError = true;
            } else {
                const [sh, sm] = workedFrom.value.split(':').map(Number);
                const [eh, em] = workedTo.value.split(':').map(Number);
                if (sh > eh || (sh === eh && sm >= em)) {
                    e.preventDefault();
                    alert('Thời gian kết thúc đã làm việc phải lớn hơn thời gian bắt đầu!');
                    hasError = true;
                }
            }
        }

        if (!hasError) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                setTimeout(() => {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Đang gửi...';
                }, 10);
            }
        }
    });

    lrType.addEventListener('change', function () {
        applyTypeMode(this.value);
        calcLeaveDays();
    });

    lrStartDate.addEventListener('change', calcLeaveDays);
    lrEndDate.addEventListener('change', calcLeaveDays);
    lrStartDate.addEventListener('input', calcLeaveDays);
    lrEndDate.addEventListener('input', calcLeaveDays);

        // Tự động cuộn và highlight đơn nghỉ phép cụ thể nếu có lr_id trên URL
    document.addEventListener('DOMContentLoaded', function () {
        const params = new URLSearchParams(window.location.search);
        const lrId = params.get('lr_id');
        if (lrId) {
            const row = document.getElementById('lr-' + lrId);
            if (row) {
                row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                row.style.transition = 'background-color 0.5s ease';
                row.style.backgroundColor = '#fff3cd';
                row.style.outline = '2px solid #ffc107';
                row.style.borderRadius = '4px';
                setTimeout(() => {
                    row.style.backgroundColor = '';
                    row.style.outline = '';
                }, 4000);

                const leaveTab = document.querySelector('[data-bs-target="#leave-requests"], [href="#leave-requests"]');
                if (leaveTab) leaveTab.click();
            }
        }
    });

    function toggleActionColumn() {
        const actionCols = document.querySelectorAll('.action-column');
        const btn = document.getElementById('toggleActionBtn');
        const icon = btn.querySelector('i');
        const text = btn.querySelector('span');

        let isHidden = false;
        actionCols.forEach(col => {
            if (col.classList.contains('d-none')) {
                col.classList.remove('d-none');
            } else {
                col.classList.add('d-none');
                isHidden = true;
            }
        });

        if (isHidden) {
            icon.className = 'fas fa-eye me-1';
            text.innerText = 'Hiện thao tác';
        } else {
            icon.className = 'fas fa-eye-slash me-1';
            text.innerText = 'Ẩn thao tác';
        }
    }
</script>

{{-- ===================== Modal Duyệt Nghỉ Phép ===================== --}}
<div class="modal fade" id="leaveApproveModal" tabindex="-1" aria-labelledby="leaveApproveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 rounded-top-4 text-white"
                style="background: linear-gradient(135deg, #198754 0%, #0d6136 100%);">
                <h5 class="modal-title fw-bold" id="leaveApproveModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Xác nhận Duyệt
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="leaveApproveForm" method="POST" action="">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="approved">
                <div class="modal-body p-4">
                    <div class="alert alert-success border-0 rounded-3 mb-3" style="background: #d1e7dd;">
                        <i class="fas fa-user me-2"></i>
                        Duyệt đề xuất nghỉ phép của: <strong id="leaveApproveUserName"></strong>
                        <br><small class="text-muted">Số ngày: <span id="leaveApproveDays"></span></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">
                            Nhận xét / Ghi chú <span class="text-muted fw-normal">(tuỳ chọn)</span>
                        </label>
                        <textarea name="comment" class="form-control border-0 bg-light" rows="3"
                            placeholder="Nhập nhận xét hoặc ghi chú cho bước duyệt này..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                        <i class="fas fa-check-circle me-1"></i> Xác nhận Duyệt
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== Modal Từ Chối Nghỉ Phép ===================== --}}
<div class="modal fade" id="leaveRejectModal" tabindex="-1" aria-labelledby="leaveRejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 rounded-top-4 text-white"
                style="background: linear-gradient(135deg, #dc3545 0%, #9a1121 100%);">
                <h5 class="modal-title fw-bold" id="leaveRejectModalLabel">
                    <i class="fas fa-times-circle me-2"></i>Xác nhận Từ chối
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="leaveRejectForm" method="POST" action="">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="rejected">
                <div class="modal-body p-4">
                    <div class="alert alert-danger border-0 rounded-3 mb-3" style="background: #f8d7da;">
                        <i class="fas fa-user me-2"></i>
                        Từ chối đề xuất nghỉ phép của: <strong id="leaveRejectUserName"></strong>
                        <br><small class="text-muted">Số ngày: <span id="leaveRejectDays"></span></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">
                            Lý do từ chối <span class="text-danger">*</span>
                        </label>
                        <textarea name="rejection_reason" id="leaveRejectReason" class="form-control border-0 bg-light" rows="3"
                            placeholder="Nhập lý do từ chối để nhân viên biết..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm fw-bold">
                        <i class="fas fa-times-circle me-1"></i> Xác nhận Từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openLeaveApproveModal(lrId, userName, days) {
        const form = document.getElementById('leaveApproveForm');
        form.action = `/admin/work-shifts/leave-requests/${lrId}/status`;
        document.getElementById('leaveApproveUserName').textContent = userName;
        document.getElementById('leaveApproveDays').textContent = days;
        // Reset textarea
        const ta = form.querySelector('textarea[name="comment"]');
        if (ta) ta.value = '';
    }

    function openLeaveRejectModal(lrId, userName, days) {
        const form = document.getElementById('leaveRejectForm');
        form.action = `/admin/work-shifts/leave-requests/${lrId}/status`;
        document.getElementById('leaveRejectUserName').textContent = userName;
        document.getElementById('leaveRejectDays').textContent = days;
        // Reset textarea
        const ta = document.getElementById('leaveRejectReason');
        if (ta) ta.value = '';
    }

    function filterLeaveRequests(type) {
        // Toggle button classes
        const buttons = document.querySelectorAll('.btn-filter-type');
        buttons.forEach(btn => {
            if (btn.getAttribute('data-filter') === type) {
                btn.classList.remove('btn-outline-purple');
                btn.classList.add('btn-purple');
            } else {
                btn.classList.remove('btn-purple');
                btn.classList.add('btn-outline-purple');
            }
        });

        // Hide/show rows
        const rows = document.querySelectorAll('#leave-requests table tbody tr[data-type]');
        let visibleCount = 0;
        rows.forEach(row => {
            const rowType = row.getAttribute('data-type');
            if (type === 'all' || rowType === type) {
                row.style.setProperty('display', '', 'important');
                visibleCount++;
            } else {
                row.style.setProperty('display', 'none', 'important');
            }
        });

        // Handle empty table view
        let emptyRow = document.getElementById('lr-empty-row');
        if (visibleCount === 0) {
            if (!emptyRow) {
                const tbody = document.querySelector('#leave-requests table tbody');
                if (tbody) {
                    emptyRow = document.createElement('tr');
                    emptyRow.id = 'lr-empty-row';
                    emptyRow.innerHTML = `
                        <td colspan="7" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center text-muted">
                                <i class="fas fa-calendar-minus fa-3x opacity-25 mb-3"></i>
                                <h6>Không có đề xuất nào phù hợp bộ lọc</h6>
                            </div>
                        </td>
                    `;
                    tbody.appendChild(emptyRow);
                }
            } else {
                emptyRow.style.display = '';
            }
        } else {
            if (emptyRow) {
                emptyRow.style.display = 'none';
            }
        }
    }

    // JS for Department Shift Proposal Modal
    function toggleSelectAllStaff(select) {
        document.querySelectorAll('#staff_checkbox_list .staff-checkbox').forEach(cb => {
            cb.checked = select;
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const staffSearch = document.getElementById('staff_search');
        if (staffSearch) {
            staffSearch.addEventListener('input', function() {
                const val = this.value.toLowerCase().trim();
                document.querySelectorAll('#staff_checkbox_list .staff-checkbox-wrapper').forEach(wrapper => {
                    const label = wrapper.querySelector('label').innerText.toLowerCase();
                    if (label.includes(val)) {
                        wrapper.style.setProperty('display', '', 'important');
                    } else {
                        wrapper.style.setProperty('display', 'none', 'important');
                    }
                });
            });
        }

        const deptProposalForm = document.getElementById('deptShiftProposalForm');
        if (deptProposalForm) {
            deptProposalForm.addEventListener('submit', function(e) {
                const checkedStaff = document.querySelectorAll('#staff_checkbox_list .staff-checkbox:checked');
                if (checkedStaff.length === 0) {
                    e.preventDefault();
                    alert('Vui lòng chọn ít nhất một nhân viên!');
                    return false;
                }

                // Validate Date Range
                const startDateVal = document.getElementById('dept_start_date').value;
                const endDateVal = document.getElementById('dept_end_date').value;
                if (!startDateVal || !endDateVal) {
                    e.preventDefault();
                    alert('Vui lòng chọn đầy đủ ngày bắt đầu và kết thúc!');
                    return false;
                }

                const startDateObj = new Date(startDateVal);
                const endDateObj = new Date(endDateVal);
                if (endDateObj < startDateObj) {
                    e.preventDefault();
                    alert('Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu!');
                    return false;
                }

                const checkedDays = document.querySelectorAll('.day-checkbox:checked');
                if (checkedDays.length === 0) {
                    e.preventDefault();
                    alert('Vui lòng chọn ít nhất một ngày trong tuần!');
                    return false;
                }

                let valid = true;
                checkedDays.forEach(dayCb => {
                    const dayVal = dayCb.value;
                    const start = document.getElementById('time-start-' + dayVal).value;
                    const end = document.getElementById('time-end-' + dayVal).value;
                    if (!start || !end) {
                        valid = false;
                    } else {
                        const [sh, sm] = start.split(':').map(Number);
                        const [eh, em] = end.split(':').map(Number);
                        if (sh > eh || (sh === eh && sm >= em)) {
                            valid = false;
                            alert('Thời gian kết thúc của ' + document.querySelector('label[for="day-' + dayVal + '"]').innerText + ' phải lớn hơn thời gian bắt đầu!');
                        }
                    }
                });

                if (!valid) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });

    function toggleDayTimeInputs(dayVal) {
        const checkbox = document.getElementById('day-' + dayVal);
        const startInput = document.getElementById('time-start-' + dayVal);
        const endInput = document.getElementById('time-end-' + dayVal);

        if (checkbox.checked) {
            startInput.disabled = false;
            endInput.disabled = false;
            startInput.classList.remove('bg-light');
            startInput.classList.add('bg-white', 'border', 'shadow-sm');
            endInput.classList.remove('bg-light');
            endInput.classList.add('bg-white', 'border', 'shadow-sm');
        } else {
            startInput.disabled = true;
            endInput.disabled = true;
            startInput.classList.add('bg-light');
            startInput.classList.remove('bg-white', 'border', 'shadow-sm');
            endInput.classList.add('bg-light');
            endInput.classList.remove('bg-white', 'border', 'shadow-sm');
        }
    }
</script>
