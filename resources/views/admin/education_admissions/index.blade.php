@extends('layouts.admin')

@section('title', 'Tất cả Kỳ Nhập Học')

@section('content')
{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Kỳ Nhập Học</h1>
        <p class="mb-0 text-muted small">Tổng hợp tất cả các kỳ nhập học</p>
    </div>
    @can('create_education_admissions')
    <a href="{{ route('admin.admissions.create') }}" class="btn btn-tech-primary shadow-sm rounded-pill px-4 fw-bold">
        <i class="fas fa-plus me-1"></i> Thêm mới
    </a>
    @endcan
</div>

{{-- Quick filter: quota status --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.admissions.index') }}"
       class="btn {{ !request('quota_status') ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm">
        Tất cả
    </a>
    <a href="{{ route('admin.admissions.index', ['quota_status' => 'open']) }}"
       class="btn {{ request('quota_status') === 'open' ? 'btn-success' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm">
        <i class="fas fa-circle-check me-1"></i> Còn tuyển
    </a>
    <a href="{{ route('admin.admissions.index', ['quota_status' => 'closed']) }}"
       class="btn {{ request('quota_status') === 'closed' ? 'btn-danger' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm">
        <i class="fas fa-ban me-1"></i> Đóng tuyển
    </a>
</div>

<div class="tech-card h-100">
    {{-- Card header --}}
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-calendar-alt me-2 bg-white bg-opacity-25 rounded-circle p-2"
                   style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;"></i>
                Danh sách Kỳ Nhập Học
            </h6>

            <form method="GET" action="{{ route('admin.admissions.index') }}" class="d-flex align-items-center flex-wrap gap-2">
                {{-- Per page --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size:0.65rem;">Hiển thị</small>
                    <select name="per_page" class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width:auto;box-shadow:none;cursor:pointer;" onchange="this.form.submit()">
                        <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                {{-- Search --}}
                <div class="bg-white rounded-pill shadow-sm" style="flex:1;min-width:200px;max-width:300px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3" style="z-index:5;"></i>
                        <input type="text" name="search" class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                               placeholder="Tìm diện chương trình, thị trường..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Filter dropdown --}}
                <div class="dropdown">
                    <button class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-filter me-1 text-secondary"></i>
                        @if(request('quota_status') || request('market') || request('intake_year') || request('intake_month'))
                            <span class="text-primary">Đã lọc</span>
                        @else
                            Lọc
                        @endif
                    </button>
                    <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="width:280px;">
                        <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-2 small text-muted">Bộ lọc</h6>

                        <div class="mb-3">
                            <label for="admissions-filter-quota" class="form-label small fw-bold text-muted">Chỉ tiêu</label>
                            <select id="admissions-filter-quota" name="quota_status" class="form-select form-select-sm">
                                <option value="">-- Tất cả --</option>
                                <option value="open"   {{ request('quota_status') === 'open'   ? 'selected' : '' }}>Còn tuyển</option>
                                <option value="closed" {{ request('quota_status') === 'closed' ? 'selected' : '' }}>Đóng tuyển</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="admissions-filter-market" class="form-label small fw-bold text-muted">Thị trường</label>
                            <select id="admissions-filter-market" name="market" class="form-select form-select-sm">
                                <option value="">-- Tất cả thị trường --</option>
                                @foreach($markets as $m)
                                <option value="{{ $m }}" {{ request('market') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="admissions-filter-year" class="form-label small fw-bold text-muted">Năm</label>
                            <select id="admissions-filter-year" name="intake_year" class="form-select form-select-sm">
                                <option value="">-- Tất cả năm --</option>
                                @foreach($years as $year)
                                <option value="{{ $year }}" {{ (string) request('intake_year') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="admissions-filter-month" class="form-label small fw-bold text-muted">Kỳ (tháng)</label>
                            <select id="admissions-filter-month" name="intake_month" class="form-select form-select-sm">
                                <option value="">-- Tất cả kỳ --</option>
                                @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ (string) request('intake_month') === (string) $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                                @endfor
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Áp dụng</button>
                        @if(request('quota_status') || request('market') || request('intake_year') || request('intake_month') || request('search'))
                        <a href="{{ route('admin.admissions.index') }}" class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Bulk Action Form --}}
    <form id="bulk-action-form" action="{{ route('admin.admissions.bulk-delete', request()->all()) }}" method="POST" class="d-none">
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
                    @can('delete_education_admissions')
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

    {{-- Table --}}
    <div class="card-body p-0">
        @if(session('success'))
        <div class="alert alert-success border-0 m-3 mb-0" style="border-left: 4px solid #1cc88a !important;">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:40px;">
                            <input type="checkbox" id="select-all" class="form-check-input">
                        </th>
                        <th style="width:40px;">#</th>
                        <th>Thị trường</th>
                        <th>Diện chương trình</th>
                        <th>Kỳ nhập học</th>
                        <th class="text-center" style="width:120px;">Chỉ tiêu</th>
                        <th>Hạn nhận HS</th>
                        <th>COE / Visa</th>
                        <th>Yêu cầu tiếng</th>
                        <th class="text-center" style="width:100px;">Hồ sơ</th>
                        <th class="text-end pe-4" style="width:150px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admissions as $admission)
                    <tr>
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input item-checkbox" value="{{ $admission->id }}">
                        </td>
                        <td class="text-muted small">
                            {{ $loop->iteration + ($admissions->currentPage() - 1) * $admissions->perPage() }}
                        </td>
                        <td>
                            @if($admission->market)
                                <div class="fw-bold text-dark">{{ $admission->market }}</div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $admission->program_type }}</div>
                            @if($admission->education_level)
                                <div class="small text-muted">{{ $admission->education_level }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $admission->intake_label }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $admission->quota_badge_class }} px-3 py-2 rounded-pill"
                                  style="font-size:0.75rem;font-weight:600;">
                                {{ $admission->quota_label }}
                            </span>
                        </td>
                        <td>
                            @if($admission->application_deadline)
                                <span class="{{ $admission->application_deadline->isPast() ? 'text-danger' : 'text-dark' }}">
                                    {{ $admission->application_deadline->format('d/m/Y') }}
                                </span>
                                @if($admission->application_deadline->isPast() && $admission->quota_status === 'open')
                                    <div class="small text-danger">Đã hết hạn</div>
                                @elseif(!$admission->application_deadline->isPast())
                                    <div class="small text-muted">
                                        Còn {{ now()->diffInDays($admission->application_deadline) }} ngày
                                    </div>
                                @endif
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $admission->coe_visa_timeline ?? '—' }}</td>
                        <td class="small">{{ $admission->language_requirement ?? '—' }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.admissions.dossiers', $admission) }}" class="btn btn-sm btn-outline-primary" title="Truy xuất hồ sơ">
                                {{ $admission->processing_profiles_count }} hồ sơ
                            </a>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.admissions.edit', $admission) }}"
                               class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                               style="width:32px;height:32px;" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.admissions.destroy', $admission) }}"
                                  method="POST" class="d-inline-block" id="del-{{ $admission->id }}">
                                @csrf @method('DELETE')
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width:32px;height:32px;" title="Xóa"
                                        onclick="confirmDelete({{ $admission->id }}, '{{ addslashes($admission->program_type) }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <div class="bg-light rounded-circle p-4 mb-3">
                                    <i class="fas fa-calendar-times fa-3x text-secondary"></i>
                                </div>
                                <h6 class="text-muted fw-bold">Chưa có kỳ nhập học nào</h6>
                                <p class="text-muted small">Thêm kỳ nhập học từ trang chi tiết của từng trường.</p>
                                <a href="{{ route('admin.education-partners.index') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                                    <i class="fas fa-university me-1"></i> Xem danh sách trường
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $admissions->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(id, name) {
    Swal.fire({
        title: 'Xóa kỳ nhập học?',
        html: `Xóa kỳ <strong>${name}</strong>? Hành động này không thể hoàn tác!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Xóa!',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) document.getElementById('del-' + id).submit();
    });
}
</script>
@include('admin.partials.bulk_action_js')
@endsection
