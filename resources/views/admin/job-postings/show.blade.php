@extends('layouts.admin')

@section('title', 'Chi tiết tin tuyển dụng')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Chi tiết tin tuyển dụng</h1>
            <p class="mb-0 text-muted small">{{ $jobPosting->name }}</p>
        </div>
        <div class="d-flex gap-2">
            @can('update_job_posting')
                <button type="button" class="btn btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#applicantListModal">
                    <i class="fas fa-users me-1"></i> Danh sách ứng viên
                </button>
                <a href="{{ route('admin.job-postings.edit', $jobPosting) }}" class="btn btn-outline-info rounded-pill px-3">
                    <i class="fas fa-edit me-1"></i> Chỉnh sửa
                </a>
            @endcan
            <a href="{{ route('admin.job-postings.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="tech-card mb-4">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #36b9cc 0%, #1a8a9c 100%); padding: 16px 20px;">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-briefcase me-2"></i> Thông tin vị trí
                    </h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted small text-uppercase">Tên vị trí</dt>
                        <dd class="col-sm-8 fw-bold">{{ $jobPosting->name }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Phạm vi tuyển dụng</dt>
                        <dd class="col-sm-8">
                            @if ($jobPosting->is_domestic)
                                <span class="badge bg-primary bg-opacity-10 text-primary px-2 rounded-pill">Trong
                                    nước</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger px-2 rounded-pill">Ngoài nước (Quốc
                                    tế)</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Hình thức làm việc</dt>
                        <dd class="col-sm-8">{{ $jobPosting->work_type ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Ca làm việc</dt>
                        <dd class="col-sm-8">{{ $jobPosting->work_shift ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Tăng ca</dt>
                        <dd class="col-sm-8">{{ $jobPosting->ot_work_shift ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Khu vực</dt>
                        <dd class="col-sm-8">{{ $jobPosting->region ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Độ tuổi</dt>
                        <dd class="col-sm-8">
                            {{ $jobPosting->age ?: '—' }}
                        </dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Số lượng cần tuyển</dt>
                        <dd class="col-sm-8">
                            {{ $jobPosting->quantity ? number_format($jobPosting->quantity) . ' người' : '—' }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Ngày bắt đầu</dt>
                        <dd class="col-sm-8">{{ $jobPosting->start_date ? $jobPosting->start_date->format('d/m/Y') : '—' }}
                        </dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Ngày kết thúc</dt>
                        <dd class="col-sm-8 {{ $jobPosting->end_date?->isPast() ? 'text-danger' : '' }}">
                            {{ $jobPosting->end_date ? $jobPosting->end_date->format('d/m/Y') : '—' }}
                        </dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Mô tả công việc</dt>
                        <dd class="col-sm-8">{{ $jobPosting->job_description ?: '—' }}</dd>
                    </dl>
                </div>
            </div>

            {{-- Card: Thông tin phỏng vấn --}}
            <div class="tech-card mb-4">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #f6c23e 0%, #d4a217 100%); padding: 16px 20px;">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-user-tie me-2"></i> Thông tin phỏng vấn
                    </h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted small text-uppercase">Địa điểm phỏng vấn</dt>
                        <dd class="col-sm-8">{{ $jobPosting->interview_location ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Tọa độ bản đồ</dt>
                        <dd class="col-sm-8">
                            @if ($jobPosting->latitude && $jobPosting->longitude)
                                <code>{{ $jobPosting->latitude }}, {{ $jobPosting->longitude }}</code>
                                <a href="https://maps.google.com/?q={{ $jobPosting->latitude }},{{ $jobPosting->longitude }}"
                                    target="_blank"
                                    class="ms-2 badge bg-primary bg-opacity-10 text-primary text-decoration-none">
                                    <i class="fas fa-external-link-alt me-1"></i>Xem Google Maps
                                </a>
                            @else
                                —
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Thời gian phỏng vấn</dt>
                        <dd class="col-sm-8">{{ $jobPosting->interview_time ?: '—' }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Phỏng vấn mang theo</dt>
                        <dd class="col-sm-8">
                            @if ($jobPosting->interview_bring)
                                {!! nl2br(e($jobPosting->interview_bring)) !!}
                            @else
                                —
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            {{-- Card: Chi tiết công việc --}}
            <div class="tech-card mb-4">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-file-alt me-2"></i> Chi tiết công việc
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="fw-bold small text-uppercase text-primary mb-3"><i class="fas fa-check-circle me-1"></i>
                            Yêu cầu cụ thể</h6>
                        <div class="ps-2">
                            @if ($jobPosting->requirements)
                                {!! $jobPosting->requirements !!}
                            @else
                                <p class="text-muted small fst-italic mb-0">— Chưa cập nhật yêu cầu —</p>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold small text-uppercase text-success mb-3"><i class="fas fa-gift me-1"></i> Quyền
                            lợi & Phúc lợi</h6>
                        <div class="ps-2">
                            @if ($jobPosting->benefits)
                                {!! $jobPosting->benefits !!}
                            @else
                                <p class="text-muted small fst-italic mb-0">— Chưa cập nhật quyền lợi —</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card: Chính sách lương thưởng --}}
            <div class="tech-card mb-4">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding: 16px 20px;">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-money-bill-wave me-2"></i> Chính sách lương thưởng
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if ($jobPosting->salaries && $jobPosting->salaries->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead
                                    style="background:#f8f9fc; font-size:.8rem; text-transform:uppercase; color:#6c757d;">
                                    <tr>
                                        <th class="ps-3 py-2">Loại lương/thưởng</th>
                                        <th class="py-2">Mức/Số tiền</th>
                                        <th class="py-2 text-center" style="width: 120px;">Phân loại</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($jobPosting->salaries as $s)
                                        <tr>
                                            <td class="ps-3 fw-semibold text-dark">{{ $s->title }}</td>
                                            <td><span class="text-primary fw-bold">{{ $s->amount }}</span></td>
                                            <td class="text-center">
                                                @if ($s->is_bonus)
                                                    <span
                                                        class="badge bg-warning bg-opacity-10 text-warning px-2 rounded-pill">Thưởng</span>
                                                @else
                                                    <span
                                                        class="badge bg-success bg-opacity-10 text-success px-2 rounded-pill">Cố
                                                        định</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted small fst-italic mb-0">— Chưa cập nhật lương thưởng —</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="tech-card mb-4">
                <div class="tech-header"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-cog me-2"></i> Thông tin đăng tin
                    </h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted small text-uppercase">Trạng thái</dt>
                        <dd class="col-sm-7">
                            @php
                                $statusMap = [
                                    'đang tuyển' => 'bg-success bg-opacity-10 text-success',
                                    'tạm dừng' => 'bg-warning bg-opacity-10 text-warning',
                                    'đã đóng' => 'bg-danger bg-opacity-10 text-danger',
                                ];
                                $cls = $statusMap[$jobPosting->status] ?? 'bg-secondary bg-opacity-10 text-secondary';
                            @endphp
                            <span
                                class="badge {{ $cls }} px-3 py-2 rounded-pill fw-semibold">{{ ucfirst($jobPosting->status ?? 'N/A') }}</span>
                        </dd>

                        <dt class="col-sm-5 text-muted small text-uppercase">Ngày đăng</dt>
                        <dd class="col-sm-7">
                            {{ $jobPosting->posted_date ? $jobPosting->posted_date->format('d/m/Y') : '—' }}</dd>

                        <dt class="col-sm-5 text-muted small text-uppercase">Thời gian tuyển</dt>
                        <dd class="col-sm-7">{{ $jobPosting->recruitment_period ?: '—' }}</dd>

                        <dt class="col-sm-5 text-muted small text-uppercase">Người quản lý</dt>
                        <dd class="col-sm-7">{{ $jobPosting->manager?->name ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted small text-uppercase">Ngày tạo</dt>
                        <dd class="col-sm-7">{{ $jobPosting->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Applicant List Modal -->
<div class="modal fade" id="applicantListModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary text-white py-3 shadow-sm">
                <div class="d-flex align-items-center me-4">
                    <i class="fas fa-users-cog fa-2x me-3"></i>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Theo dõi ứng viên - {{ $jobPosting->name }}</h5>
                        <p class="small mb-0 text-white-50 text-uppercase letter-spacing-1" style="font-size: 0.7rem;">Quản lý danh sách và tình trạng ứng tuyển</p>
                    </div>
                </div>
                <div class="flex-grow-1" style="max-width: 400px;">
                    <div class="input-group input-group-sm rounded-pill overflow-hidden bg-white bg-opacity-25 border-0 shadow-sm">
                        <span class="input-group-text bg-transparent border-0 text-white ps-3">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="applicantSearchInput" class="form-control bg-transparent border-0 text-white placeholder-white-50 py-2" placeholder="Tìm kiếm theo tên, SĐT, vị trí..." onkeyup="filterApplicants()">
                    </div>
                </div>
                <div class="ms-auto d-flex gap-2">
                    <a href="{{ route('admin.job-postings.applicants.export', $jobPosting) }}" class="btn btn-light btn-sm rounded-pill px-3 fw-bold shadow-sm text-primary">
                        <i class="fas fa-file-excel me-1 text-success"></i> Xuất Excel
                    </a>
                    <form id="importApplicantsForm" class="d-inline-block">
                        @csrf
                        <input type="file" name="file" id="applicantImportFile" class="d-none" accept=".xlsx,.xls,.csv" onchange="importApplicants()">
                        <button type="button" class="btn btn-light btn-sm rounded-pill px-3 fw-bold shadow-sm" onclick="document.getElementById('applicantImportFile').click()">
                            <i class="fas fa-file-import me-1"></i> Nhập từ Excel
                        </button>
                    </form>
                    <button type="button" class="btn btn-success btn-sm rounded-pill px-3 fw-bold shadow-sm" onclick="showAddApplicantForm()">
                        <i class="fas fa-plus me-1"></i> Thêm ứng viên
                    </button>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 bg-white" id="applicantsTable">
                        <thead class="bg-light sticky-top shadow-sm" style="top: 0; z-index: 10;">
                            <tr class="text-center small text-uppercase fw-bold text-muted" style="font-size: 0.75rem;">
                                <th style="width: 50px;">STT</th>
                                <th style="min-width: 200px;">Họ tên ứng viên</th>
                                <th style="min-width: 150px;">Số điện thoại</th>
                                <th style="min-width: 180px;">Email</th>
                                <th style="min-width: 100px;">CV (PDF)</th>
                                <th style="min-width: 180px;">Vị trí ứng tuyển</th>
                                <th style="min-width: 150px;">Thời gian PV</th>
                                <th style="min-width: 150px;">Tình trạng</th>
                                <th style="min-width: 180px;">Kết quả PV</th>
                                <th style="min-width: 120px;">Nguồn CV</th>
                                <th style="min-width: 120px;">Ngày nhận việc</th>
                                <th style="min-width: 200px;">Ghi chú</th>
                                <th style="width: 80px;">Tác vụ</th>
                            </tr>
                        </thead>
                        <tbody id="applicantsTableBody">
                            <tr>
                                <td colspan="13" class="text-center py-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Simple Add/Edit Applicant Modal -->
<div class="modal fade" id="applicantFormModal" tabindex="-1" style="z-index: 1060;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
            <form id="applicantForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="applicant_id" id="applicant_id">
                <div class="modal-header bg-light border-bottom-0 py-3">
                    <h5 class="modal-title fw-bold" id="formModalTitle">Thêm ứng viên mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Họ tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0 px-3 py-2" required placeholder="Nguyễn Văn A">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Vị trí ứng tuyển</label>
                            <input type="text" name="position" class="form-control bg-light border-0 px-3 py-2" value="{{ $jobPosting->name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Email</label>
                            <input type="email" name="email" class="form-control bg-light border-0 px-3 py-2" placeholder="example@gmail.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control bg-light border-0 px-3 py-2" placeholder="0987xxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Thời gian phỏng vấn</label>
                            <input type="datetime-local" name="interview_time" class="form-control bg-light border-0 px-3 py-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Tình trạng</label>
                            <input type="text" name="status" class="form-control bg-light border-0 px-3 py-2" placeholder="Tham gia phỏng vấn">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Kết quả phỏng vấn</label>
                            <input type="text" name="interview_result" class="form-control bg-light border-0 px-3 py-2" placeholder="Vd: Đạt, nhận việc ngày...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Nguồn CV</label>
                            <input type="text" name="source" class="form-control bg-light border-0 px-3 py-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Ngày nhận việc</label>
                            <input type="date" name="onboarding_date" class="form-control bg-light border-0 px-3 py-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Bộ hồ sơ / CV (PDF)</label>
                            <input type="file" name="cv_file" class="form-control bg-light border-0 px-3 py-1" accept=".pdf">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">Ghi chú</label>
                            <textarea name="note" class="form-control bg-light border-0 px-3 py-2" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3">
                    <button type="button" class="btn btn-link link-secondary text-decoration-none fw-bold px-4" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 shadow fw-bold">Lưu thông tin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const applicantListModal = document.getElementById('applicantListModal');
    applicantListModal.addEventListener('show.bs.modal', function() {
        loadApplicants();
    });

    document.getElementById('applicantForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveApplicant();
    });
});

async function loadApplicants() {
    const tbody = document.getElementById('applicantsTableBody');
    try {
        const response = await fetch('{{ route("admin.job-postings.applicants", $jobPosting) }}');
        const data = await response.json();
        
        if (!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="13" class="text-center py-5 text-muted">Chưa có ứng viên nào trong danh sách.</td></tr>';
            return;
        }

        tbody.innerHTML = data.map((app, index) => `
            <tr class="small">
                <td class="text-center text-muted">${index + 1}</td>
                <td>
                    <div class="fw-bold text-dark">${app.name}</div>
                </td>
                <td class="text-center">${app.phone || '—'}</td>
                <td class="text-center">${app.email || '—'}</td>
                <td class="text-center">
                    ${app.cv_file ? `
                        <a href="/storage/${app.cv_file}" target="_blank" class="btn btn-sm btn-outline-primary border-0 rounded-circle" title="Xem CV">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    ` : '<span class="text-muted">—</span>'}
                </td>
                <td><div class="small fw-semibold text-primary"><i class="fas fa-briefcase me-1"></i> ${app.position || '—'}</div></td>
                <td class="text-center">${app.interview_time ? formatDateTime(app.interview_time) : '—'}</td>
                <td class="text-center"><span class="badge bg-light text-dark border px-2 py-1 rounded-pill fw-normal">${app.status || '—'}</span></td>
                <td><div style="max-width: 180px; font-size: 0.8rem; line-height: 1.4;">${app.interview_result || '—'}</div></td>
                <td class="text-center text-muted"><small>${app.source || '—'}</small></td>
                <td class="text-center"><span class="fw-bold text-success">${app.onboarding_date ? formatDate(app.onboarding_date) : '—'}</span></td>
                <td class="text-muted"><div class="text-truncate" style="max-width: 200px;" title="${app.note || ''}">${app.note || '—'}</div></td>
                <td class="text-center">
                    <div class="d-flex justify-content-center gap-1">
                        <button class="btn btn-sm btn-outline-info border-0 rounded-circle d-inline-flex align-items-center justify-content-center" style="width:28px; height:28px" onclick='showEditApplicantForm(${JSON.stringify(app)})' title="Sửa">
                            <i class="fas fa-edit" style="font-size:0.8rem"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger border-0 rounded-circle d-inline-flex align-items-center justify-content-center" style="width:28px; height:28px" onclick="deleteApplicant(${app.id})" title="Xóa">
                            <i class="fas fa-trash-alt" style="font-size:0.8rem"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    } catch (error) {
        console.error('Error loading applicants:', error);
        tbody.innerHTML = '<tr><td colspan="13" class="text-center py-5 text-danger">Lỗi khi tải danh sách. Vui lòng thử lại.</td></tr>';
    }
}
function formatDateTime(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleString('vi-VN', {hour: '2-digit', minute:'2-digit', day: '2-digit', month: '2-digit', year: 'numeric'});
}

function formatDate(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('vi-VN');
}

function showAddApplicantForm() {
    document.getElementById('applicantForm').reset();
    document.getElementById('applicant_id').value = '';
    document.getElementById('formModalTitle').innerText = 'Thêm ứng viên mới';
    const formModal = new bootstrap.Modal(document.getElementById('applicantFormModal'));
    formModal.show();
}

function showEditApplicantForm(app) {
    document.getElementById('applicantForm').reset();
    document.getElementById('applicant_id').value = app.id;
    document.getElementById('formModalTitle').innerText = 'Chỉnh sửa ứng viên: ' + app.name;
    
    // Fill fields
    const form = document.getElementById('applicantForm');
    form.querySelector('[name="name"]').value = app.name || '';
    form.querySelector('[name="position"]').value = app.position || '';
    form.querySelector('[name="email"]').value = app.email || '';
    form.querySelector('[name="phone"]').value = app.phone || '';
    form.querySelector('[name="status"]').value = app.status || '';
    form.querySelector('[name="interview_result"]').value = app.interview_result || '';
    form.querySelector('[name="source"]').value = app.source || '';
    form.querySelector('[name="note"]').value = app.note || '';

    if (app.interview_time) {
        form.querySelector('[name="interview_time"]').value = app.interview_time.substring(0, 16);
    }
    if (app.onboarding_date) {
        form.querySelector('[name="onboarding_date"]').value = app.onboarding_date;
    }

    const formModal = new bootstrap.Modal(document.getElementById('applicantFormModal'));
    formModal.show();
}

async function saveApplicant() {
    const form = document.getElementById('applicantForm');
    const formData = new FormData(form);
    const applicantId = document.getElementById('applicant_id').value;

    let url = '{{ route("admin.job-postings.store-applicant", $jobPosting) }}';
    if (applicantId) {
        url = `/admin/job-applicants/${applicantId}`;
        formData.append('_method', 'PUT');
    }

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        });

        const result = await response.json();
        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('applicantFormModal')).hide();
            Swal.fire({
                icon: 'success',
                title: 'Thành công',
                text: result.message,
                timer: 1500,
                showConfirmButton: false
            });
            loadApplicants();
        } else {
            Swal.fire('Lỗi', result.message || 'Lỗi không xác định', 'error');
        }
    } catch (error) {
        console.error('Error saving applicant:', error);
        Swal.fire('Lỗi', 'Lỗi kết nối máy chủ.', 'error');
    }
}

async function deleteApplicant(id) {
    const result = await Swal.fire({
        title: 'Xác nhận xóa?',
        text: "Hành động này không thể hoàn tác!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        cancelButtonColor: '#858796',
        confirmButtonText: 'Xóa ứng viên',
        cancelButtonText: 'Bỏ qua'
    });

    if (result.isConfirmed) {
        try {
            const response = await fetch(`/admin/job-applicants/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const res = await response.json();
            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã xóa',
                    text: res.message,
                    timer: 1000,
                    showConfirmButton: false
                });
                loadApplicants();
            }
        } catch (error) {
            Swal.fire('Lỗi', 'Lỗi khi xóa ứng viên.', 'error');
        }
    }
}

async function importApplicants() {
    const fileInput = document.getElementById('applicantImportFile');
    const file = fileInput.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('file', file);
    formData.append('_token', '{{ csrf_token() }}');

    Swal.fire({
        title: 'Đang xử lý...',
        text: 'Đang trích xuất dữ liệu từ tệp Excel.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    try {
        const response = await fetch('{{ route("admin.job-postings.import-applicants", $jobPosting) }}', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        Swal.close();

        if (result.success) {
            showImportResult(result, () => loadApplicants());
        } else {
            Swal.fire('Lỗi', result.message || 'Nhập dữ liệu thất bại', 'error');
        }
    } catch (error) {
        Swal.close();
        Swal.fire('Lỗi', 'Đã xảy ra lỗi khi tải tệp lên hệ thống.', 'error');
    }
    fileInput.value = ''; // Reset input
}

function showImportResult(res, onClose) {
    const dups = res.duplicates || [];
    if (dups.length === 0) {
        return Swal.fire('Đã nhập', res.message, 'success').then(() => onClose ? onClose() : location.reload());
    }
    const maxShow = 5;
    let html = '';
    if (res.count > 0) {
        html += `<div class="alert alert-success py-2 mb-3 text-start"><i class="fas fa-check-circle me-1"></i> Nhập thành công <strong>${res.count}</strong> bản ghi.</div>`;
    }
    html += `<div class="alert alert-warning py-2 mb-2 text-start"><i class="fas fa-exclamation-triangle me-1"></i> Có <strong>${dups.length}</strong> dòng bị trùng lặp và đã bỏ qua:</div>`;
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
        confirmButtonText: 'Đóng',
        width: 600,
    }).then(() => onClose ? onClose() : null);
}


function filterApplicants() {
    const input = document.getElementById('applicantSearchInput');
    const filter = input.value.toLowerCase().trim();
    const tbody = document.getElementById('applicantsTableBody');
    const rows = tbody.getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        // Skip if it's the loading or empty message row
        if (row.cells.length < 5) continue; 
        
        const name = row.cells[1].textContent.toLowerCase();
        const phone = row.cells[2].textContent.toLowerCase();
        const email = row.cells[3].textContent.toLowerCase();
        const position = row.cells[5].textContent.toLowerCase();
        
        if (name.includes(filter) || phone.includes(filter) || email.includes(filter) || position.includes(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    }
}
</script>
@endsection
