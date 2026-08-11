@extends('layouts.admin')

@section('title', 'Quản lý Tuyển dụng')

@section('content')
    {{-- Breadcrumb Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Tuyển dụng</h1>
            <p class="mb-0 text-muted small">Danh sách tin tuyển dụng và quản lý vị trí công việc</p>
        </div>
    </div>

    {{-- Bulk Action Form --}}
    <form id="bulk-action-form" action="{{ route('admin.job-postings.bulk-delete', request()->all()) }}" method="POST" class="d-none">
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
                    @can('delete_job_posting')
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

    {{-- Quick Filter: Status --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.job-postings.index', ['scope' => request('scope')]) }}"
            class="btn {{ !request('status') ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
            style="transition: all 0.2s;">
            Tất cả
        </a>
        @foreach (['đang tuyển' => 'Đang tuyển', 'tạm dừng' => 'Tạm dừng', 'đã đóng' => 'Đã đóng'] as $val => $label)
            <a href="{{ route('admin.job-postings.index', ['status' => $val, 'scope' => request('scope')]) }}"
                class="btn {{ request('status') == $val ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition: all 0.2s;">
                {{ $label }}
            </a>
        @endforeach
    </div>
 
    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #36b9cc 0%, #1a8a9c 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-briefcase me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Tin tuyển dụng
                </h6>
 
                <form method="GET" action="{{ route('admin.job-postings.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">
                    <input type="hidden" name="scope" value="{{ request('scope') }}">
                    {{-- Per Page --}}
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                        <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                        <select name="per_page"
                            class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                            <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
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
                                placeholder="Tìm tên, khu vực..." value="{{ request('search') }}">
                        </div>
                    </div>
 
                    {{-- Filter --}}
                    <div class="dropdown">
                        <button class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm" type="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-1 text-secondary"></i>
                            @if (request('status'))
                                <span class="text-primary">Đã lọc</span>
                            @else
                                Lọc
                            @endif
                        </button>
                        <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="width: 280px;">
                            <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-2 small text-muted">Bộ lọc tìm kiếm
                            </h6>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Trạng thái</label>
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">-- Tất cả --</option>
                                    <option value="đang tuyển" {{ request('status') == 'đang tuyển' ? 'selected' : '' }}>
                                        Đang tuyển</option>
                                    <option value="tạm dừng" {{ request('status') == 'tạm dừng' ? 'selected' : '' }}>Tạm
                                        dừng</option>
                                    <option value="đã đóng" {{ request('status') == 'đã đóng' ? 'selected' : '' }}>Đã
                                        đóng</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Áp dụng</button>
                            @if (request('status') || request('search'))
                                <a href="{{ route('admin.job-postings.index', ['scope' => request('scope')]) }}"
                                    class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                            @endif
                        </div>
                    </div>
 
                    {{-- Add Button --}}
                    @can('create_job_posting')
                        <a href="{{ route('admin.job-postings.create', ['scope' => request('scope')]) }}"
                            class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                            <i class="fas fa-plus me-1"></i> Thêm mới
                        </a>
                    @endcan
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 40px;">
                                <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="select-all">
                                </div>
                            </th>
                            <th style="width: 50px;">ID</th>
                            <x-admin.table-header key="name" label="Tên vị trí" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="min-width: 180px;" />
                            <th style="min-width: 110px;">Độ tuổi</th>
                            <th style="min-width: 300px;">Khu vực</th>
                            <th style="min-width: 130px;">Hình thức</th>
                            <th style="min-width: 300px;">Ca làm</th>
                            <th style="min-width: 90px;">SL</th>
                            <th style="min-width: 140px;">Nhà máy</th>
                            <th style="min-width: 140px;">Quản lý</th>
                            <x-admin.table-header key="start_date" label="Bắt đầu" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="min-width: 150px;" />
                            <x-admin.table-header key="end_date" label="Kết thúc" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="min-width: 150px;" />
                            <x-admin.table-header key="posted_date" label="Ngày đăng" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="min-width: 150px;" />
                            <th style="min-width: 150px;">Trạng thái</th>
                            <th class="text-end pe-4" style="min-width: 150px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobPostings as $job)
                            <tr>
                                <td class="ps-4">
                                    <div class="form-check custom-checkbox">
                                        <input type="checkbox" class="form-check-input item-checkbox" value="{{ $job->id }}">
                                    </div>
                                </td>
                                <td class="text-muted small">{{ $job->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $job->name }}</div>
                                    <div class="mt-1 d-flex gap-1 align-items-center flex-wrap">
                                        @if($job->is_domestic)
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 rounded-pill" style="font-size: 0.65rem;">Trong nước</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 rounded-pill" style="font-size: 0.65rem;">Ngoài nước</span>
                                        @endif
                                        @if ($job->recruitment_period)
                                            <small class="text-muted ms-1">{{ $job->recruitment_period }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($job->age_from || $job->age_to)
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2">
                                            {{ $job->age_from ?? '?' }} – {{ $job->age_to ?? '?' }} tuổi
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($job->region)
                                        <span class="d-flex align-items-center gap-1">
                                            <i class="fas fa-map-marker-alt text-secondary fa-xs me-1"></i>
                                            {{ $job->region }}
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($job->work_type)
                                        <span class="badge bg-purple bg-opacity-10 rounded-pill px-2"
                                            style="background: rgba(102,16,242,.1); color: #6610f2;">
                                            {{ $job->work_type }}
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td>{{ $job->work_shift ?? '—' }}</td>
                                <td>
                                    @if ($job->quantity)
                                        <span class="fw-bold text-dark">{{ number_format($job->quantity) }}</span>
                                        <small class="text-muted"> người</small>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                <td>
                                    @if ($job->factory)
                                        <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-2">
                                            <i class="fas fa-industry fa-xs me-1"></i>{{ $job->factory->name }}
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($job->manager)
                                        <span class="d-flex align-items-center gap-1">
                                            <span class="small">{{ $job->manager->name }}</span>
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($job->start_date)
                                        <span class="small">{{ $job->start_date->format('d/m/Y') }}</span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($job->end_date)
                                        <span class="small {{ $job->end_date->isPast() ? 'text-danger' : '' }}">
                                            {{ $job->end_date->format('d/m/Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($job->posted_date)
                                        <span class="small">{{ $job->posted_date->format('d/m/Y') }}</span>
                                    @else
                                        <span class="text-muted small fst-italic">—</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusMap = [
                                            'đang tuyển' => 'bg-success bg-opacity-10 text-success',
                                            'tạm dừng' => 'bg-warning bg-opacity-10 text-warning',
                                            'đã đóng' => 'bg-danger bg-opacity-10 text-danger',
                                        ];
                                        $statusClass =
                                            $statusMap[$job->status] ?? 'bg-secondary bg-opacity-10 text-secondary';
                                    @endphp
                                    <span class="badge {{ $statusClass }} px-3 py-2 rounded-pill"
                                        style="font-weight: 600; font-size: 0.72rem;">
                                        {{ ucfirst($job->status ?? 'N/A') }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    @can('view_job_posting')
                                        <a href="{{ route('admin.job-postings.show', $job) }}"
                                            class="btn btn-sm btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Xem">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @endcan
                                    @can('update_job_posting')
                                        <a href="{{ route('admin.job-postings.edit', $job) }}"
                                            class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('delete_job_posting')
                                        <form action="{{ route('admin.job-postings.destroy', $job) }}" method="POST"
                                            class="d-inline-block" id="delete-job-{{ $job->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px;" title="Xóa"
                                                onclick="confirmDelete({{ $job->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-briefcase fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Không tìm thấy tin tuyển dụng nào</h6>
                                        <p class="text-muted small mb-0">Thử thay đổi bộ lọc hoặc thêm tin mới.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $jobPostings->links() }}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Bạn có chắc chắn?',
                text: "Hành động này không thể hoàn tác!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Vâng, xóa nó!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-job-' + id).submit();
                }
            });
        }
    </script>
    @include('admin.partials.bulk_action_js')
@endsection
