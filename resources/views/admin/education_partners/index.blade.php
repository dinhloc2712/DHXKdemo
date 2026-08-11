@extends('layouts.admin')

@section('title', 'Đối tác Đào tạo')

@section('content')
{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Đối tác Đào tạo</h1>
        <p class="mb-0 text-muted small">Danh sách trường và đối tác hợp tác đào tạo</p>
    </div>
</div>

{{-- Quick Filter: Status --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.education-partners.index') }}"
       class="btn {{ !request('status') ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
       style="transition: all 0.2s;">Tất cả</a>
    <a href="{{ route('admin.education-partners.index', ['status' => 'active']) }}"
       class="btn {{ request('status') === 'active' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
       style="transition: all 0.2s;">Đang hợp tác</a>
    <a href="{{ route('admin.education-partners.index', ['status' => 'paused']) }}"
       class="btn {{ request('status') === 'paused' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
       style="transition: all 0.2s;">Tạm dừng</a>
    <a href="{{ route('admin.education-partners.index', ['status' => 'stopped']) }}"
       class="btn {{ request('status') === 'stopped' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
       style="transition: all 0.2s;">Dừng hợp tác</a>
</div>

<div class="tech-card h-100">
    {{-- Card Header --}}
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-handshake me-2 bg-white bg-opacity-25 rounded-circle p-2"
                   style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Danh sách Đối tác
            </h6>

            <form method="GET" action="{{ route('admin.education-partners.index') }}" class="d-flex align-items-center flex-wrap gap-2">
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
                               placeholder="Tìm tên, quốc gia, thành phố..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Filter Dropdown --}}
                <div class="dropdown">
                    <button class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-filter me-1 text-secondary"></i>
                        @if(request('status') || request('country') || request('city') || request('transcript_score_min') || request('tuition_max') || request('accepts_gdtx') !== null || request('age_from') || request('age_to') || request('language_level'))
                            <span class="text-primary">Đã lọc</span>
                        @else
                            Lọc
                        @endif
                    </button>
                    <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="width: 280px;">
                        <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-2 small text-muted">Bộ lọc tìm kiếm</h6>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Trạng thái</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">-- Tất cả --</option>
                                <option value="active"  {{ request('status') === 'active'  ? 'selected' : '' }}>Đang hợp tác</option>
                                <option value="paused"  {{ request('status') === 'paused'  ? 'selected' : '' }}>Tạm dừng hợp tác</option>
                                <option value="stopped" {{ request('status') === 'stopped' ? 'selected' : '' }}>Dừng hợp tác</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Quốc gia</label>
                            <input type="text" name="country" class="form-control form-control-sm"
                                   value="{{ request('country') }}" placeholder="VD: Việt Nam, Nhật Bản...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Tỉnh / Thành phố</label>
                            <input type="text" name="city" class="form-control form-control-sm"
                                   value="{{ request('city') }}" placeholder="VD: Tokyo, Osaka...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Điểm học bạ tối thiểu</label>
                            <input type="number" step="0.1" min="0" max="10" name="transcript_score_min" class="form-control form-control-sm"
                                   value="{{ request('transcript_score_min') }}" placeholder="VD: 6.5">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Học phí tối đa</label>
                            <input type="number" min="0" name="tuition_max" class="form-control form-control-sm"
                                   value="{{ request('tuition_max') }}" placeholder="VD: 120000000">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nhận hồ sơ GDTX</label>
                            <select name="accepts_gdtx" class="form-select form-select-sm">
                                <option value="">-- Tất cả --</option>
                                <option value="1" {{ request('accepts_gdtx') === '1' ? 'selected' : '' }}>Có nhận</option>
                                <option value="0" {{ request('accepts_gdtx') === '0' ? 'selected' : '' }}>Không nhận</option>
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Tuổi từ</label>
                                <input type="number" min="0" max="100" name="age_from" class="form-control form-control-sm" value="{{ request('age_from') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">đến</label>
                                <input type="number" min="0" max="100" name="age_to" class="form-control form-control-sm" value="{{ request('age_to') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Trình độ tiếng</label>
                            <input type="text" name="language_level" class="form-control form-control-sm"
                                   value="{{ request('language_level') }}" placeholder="VD: JLPT N4, TOPIK 2...">
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Áp dụng</button>
                        @if(request('status') || request('country') || request('city') || request('transcript_score_min') || request('tuition_max') || request('accepts_gdtx') !== null || request('age_from') || request('age_to') || request('language_level') || request('search'))
                            <a href="{{ route('admin.education-partners.index') }}" class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                        @endif
                    </div>
                </div>

                {{-- Add Button --}}
                <a href="{{ route('admin.education-partners.create') }}" class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                    <i class="fas fa-plus me-1"></i> Thêm mới
                </a>
            </form>
        </div>
    </div>

    {{-- Bulk Action Form --}}
    <form id="bulk-action-form" action="{{ route('admin.education-partners.bulk-delete', request()->all()) }}" method="POST" class="d-none">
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
                    @can('delete_education_partners')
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
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 40px;">
                            <input type="checkbox" id="select-all" class="form-check-input">
                        </th>
                        <th style="width: 40px;">#</th>
                        <x-admin.table-header key="name_vi"    label="Tên trường / Đối tác" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header key="country"    label="Quốc gia / T.Phố"    :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <th>Người phụ trách</th>
                        <th>Liên hệ</th>
                        <th class="text-center" style="width: 80px;">KTX</th>
                        <x-admin.table-header key="status"     label="Trạng thái"           :sortColumn="$sortColumn" :sortOrder="$sortOrder" class="text-center" style="width: 140px;" />
                        <th class="text-end" style="width: 260px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partners as $partner)
                    <tr>
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input item-checkbox" value="{{ $partner->id }}">
                        </td>
                        <td class="text-muted small">{{ $loop->iteration + ($partners->currentPage() - 1) * $partners->perPage() }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $partner->name_vi }}</div>
                            @if($partner->name_en)
                                <div class="small text-muted">{{ $partner->name_en }}</div>
                            @endif
                            @if($partner->name_official)
                                <div class="small text-muted fst-italic">{{ $partner->name_official }}</div>
                            @endif
                            <div class="d-flex gap-2 mt-1">
                                @if($partner->website)
                                    <a href="{{ $partner->website }}" target="_blank" class="small text-primary text-decoration-none" title="Website">
                                        <i class="fas fa-globe"></i>
                                    </a>
                                @endif
                                @if($partner->facebook)
                                    <a href="{{ $partner->facebook }}" target="_blank" class="small text-primary text-decoration-none" title="Facebook">
                                        <i class="fab fa-facebook"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $partner->country ?? '—' }}</div>
                            <div class="small text-muted">{{ $partner->city }}</div>
                            @if($partner->specific_address)
                                <div class="small text-muted fst-italic">{{ $partner->specific_address }}</div>
                            @endif
                        </td>
                        <td>{{ $partner->contact_person ?? '—' }}</td>
                        <td>
                            @if($partner->contact_phone)
                                <div class="small"><i class="fas fa-phone text-muted me-1"></i>{{ $partner->contact_phone }}</div>
                            @endif
                            @if($partner->contact_email)
                                <div class="small"><i class="fas fa-envelope text-muted me-1"></i>{{ $partner->contact_email }}</div>
                            @endif
                            @if($partner->contact_zalo)
                                <div class="small"><i class="fas fa-comment text-muted me-1"></i>{{ $partner->contact_zalo }}</div>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($partner->has_dormitory)
                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill" style="font-size:0.75rem;">Có</span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill" style="font-size:0.75rem;">Không</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $statusMap = [
                                    'active'  => ['class' => 'bg-success bg-opacity-10 text-success', 'label' => 'Đang hợp tác'],
                                    'paused'  => ['class' => 'bg-warning bg-opacity-10 text-warning', 'label' => 'Tạm dừng'],
                                    'stopped' => ['class' => 'bg-danger  bg-opacity-10 text-danger',  'label' => 'Dừng hợp tác'],
                                ];
                                $s = $statusMap[$partner->status] ?? ['class' => 'bg-secondary bg-opacity-10 text-secondary', 'label' => $partner->status];
                            @endphp
                            <span class="badge {{ $s['class'] }} px-3 py-2 rounded-pill" style="font-weight:600;font-size:0.75rem;">
                                {{ $s['label'] }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.education-partners.dashboard', $partner) }}"
                               class="btn btn-sm btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center"
                               style="width:32px;height:32px;" title="Dashboard trường">
                                <i class="fas fa-chart-pie"></i>
                            </a>

                            <a href="{{ route('admin.education-partners.edit', $partner) }}"
                               class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                               style="width:32px;height:32px;" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.education-partners.destroy', $partner) }}"
                                  method="POST" class="d-inline-block" id="delete-form-{{ $partner->id }}">
                                @csrf @method('DELETE')
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width:32px;height:32px;" title="Xóa"
                                        onclick="confirmDelete({{ $partner->id }}, '{{ addslashes($partner->name_vi) }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <div class="bg-light rounded-circle p-4 mb-3">
                                    <i class="fas fa-handshake fa-3x text-secondary"></i>
                                </div>
                                <h6 class="text-muted fw-bold">Chưa có đối tác nào</h6>
                                <p class="text-muted small mb-2">Thử thay đổi bộ lọc hoặc thêm đối tác mới.</p>
                                <a href="{{ route('admin.education-partners.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                                    <i class="fas fa-plus me-1"></i> Thêm đối tác
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $partners->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(id, name) {
    Swal.fire({
        title: 'Bạn có chắc chắn?',
        html: `Xóa đối tác <strong>${name}</strong>? Hành động này không thể hoàn tác!`,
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
