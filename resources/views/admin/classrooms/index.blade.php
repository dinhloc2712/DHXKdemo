@extends('layouts.admin')

@section('title', 'Quản lý Lớp học')

@section('content')

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Lớp học</h1>
            <p class="mb-0 text-muted small">Danh sách các lớp học, giáo viên chủ nhiệm và học viên trong hệ thống.</p>
        </div>
    </div>

    {{-- Statistics Grid by Language --}}
    <div class="row g-3 mb-4">
        @foreach($langStats ?? [] as $key => $stat)
            @php
                $isActive = request('language') === $key;
                $hasActiveFilter = request()->filled('language');
                $isDimmed = $hasActiveFilter && !$isActive;
            @endphp
            <div class="col-xl-4 col-md-6">
                <a href="{{ route('admin.classrooms.index', array_merge(request()->query(), ['language' => $isActive ? null : $key])) }}" 
                   class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden text-decoration-none" 
                   style="background: #fff; transition: all 0.3s ease; 
                          border-left: 4px solid var(--bs-{{ $stat['color'] }}) !important;
                          cursor: pointer;
                          @if($isActive)
                              box-shadow: 0 8px 24px rgba(var(--bs-{{ $stat['color'] }}-rgb), 0.25) !important;
                              transform: translateY(-4px);
                              background: linear-gradient(135deg, #ffffff 0%, rgba(var(--bs-{{ $stat['color'] }}-rgb), 0.05) 100%);
                              border: 1.5px solid var(--bs-{{ $stat['color'] }}) !important;
                              border-left: 5px solid var(--bs-{{ $stat['color'] }}) !important;
                          @endif
                          @if($isDimmed)
                              opacity: 0.55;
                          @endif
                          "
                   onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'"
                   onmouseout="this.style.transform='{{ $isActive ? 'translateY(-4px)' : 'translateY(0)' }}'; this.style.boxShadow='{{ $isActive ? '0 8px 24px rgba(var(--bs-'.$stat['color'].'-rgb), 0.25)' : '0 .125rem .25rem rgba(0,0,0,.075)' }}'">
                    
                    @if($isActive)
                        <div class="position-absolute top-0 end-0 bg-{{ $stat['color'] }} text-white px-2.5 py-1 fw-bold text-uppercase d-flex align-items-center gap-1 shadow-sm" style="font-size: 0.65rem; border-bottom-left-radius: 12px; letter-spacing: 0.5px;">
                            <i class="fas fa-check-circle"></i> Đang lọc
                        </div>
                    @endif

                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div>
                                <span class="badge bg-{{ $stat['color'] }} bg-opacity-10 text-{{ $stat['color'] }} rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.8rem;">
                                    {{ $stat['label'] }}
                                </span>
                            </div>
                            <div class="fs-1" style="line-height: 1; filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.1));">{{ $stat['flag'] }}</div>
                        </div>
                        <div class="row g-0 mt-4 text-center">
                            <div class="col-6 border-end">
                                <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Số lớp</div>
                                <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stat['classes']) }}</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Học viên</div>
                                <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stat['students']) }}</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Quick Filter: Status --}}
    <div class="d-flex flex-wrap gap-2 mb-4 align-items-center">
        <a href="{{ route('admin.classrooms.index', array_merge(request()->query(), ['status' => null])) }}"
            class="btn {{ !request('status') ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
            style="transition: all 0.2s;">Tất cả</a>
        @foreach (['active' => 'Đang học', 'upcoming' => 'Sắp khai giảng', 'finished' => 'Đã kết thúc', 'cancelled' => 'Đã hủy'] as $val => $label)
            <a href="{{ route('admin.classrooms.index', array_merge(request()->query(), ['status' => $val])) }}"
                class="btn {{ request('status') === $val ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition: all 0.2s;">{{ $label }}</a>
        @endforeach

        @if(request()->filled('language') || request()->filled('status') || request()->filled('search'))
            <a href="{{ route('admin.classrooms.index') }}"
                class="btn btn-outline-danger rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center gap-1 border-dashed"
                style="transition: all 0.2s; font-size: 0.85rem;">
                <i class="fas fa-times-circle"></i> Xóa bộ lọc
            </a>
        @endif
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-chalkboard-teacher me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Lớp học
                </h6>

                <form method="GET" action="{{ route('admin.classrooms.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">
                    {{-- Giữ status và language filter khi submit --}}
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    @if (request('language'))
                        <input type="hidden" name="language" value="{{ request('language') }}">
                    @endif

                    {{-- Per Page --}}
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                        <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                        <select name="per_page"
                            class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                            <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                            <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </div>

                    {{-- Search --}}
                    <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                style="z-index: 5;"></i>
                            <input type="text" name="search"
                                class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tên lớp, mã lớp, môn học..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Add Button --}}
                    <a href="{{ route('admin.classrooms.create') }}"
                        class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                        <i class="fas fa-plus me-1"></i> Tạo lớp mới
                    </a>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <x-admin.table-header key="code" label="Mã lớp" :sortColumn="$sortColumn" :sortOrder="$sortOrder" class="ps-4" />
                            <x-admin.table-header key="name" label="Tên lớp" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th>GVCN</th>
                            <x-admin.table-header key="room" label="Phòng" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th>Ca học</th>
                            <th>Sĩ số</th>
                            <th style="min-width:130px;">Tiến độ thực tế</th>
                            <th style="min-width:130px;">Buổi dạy hôm nay</th>
                            <x-admin.table-header key="status" label="Trạng thái" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="start_date" label="Khai giảng" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classrooms as $cls)
                            @php
                                $statusColor = match ($cls->status) {
                                    'active' => 'success',
                                    'upcoming' => 'warning',
                                    'finished' => 'secondary',
                                    'cancelled' => 'danger',
                                    default => 'secondary',
                                };
                                $codeGradient = match ($cls->status) {
                                    'active' => 'linear-gradient(135deg, #1cc88a 0%, #17a673 100%)',
                                    'upcoming' => 'linear-gradient(135deg, #f6c23e 0%, #dda20a 100%)',
                                    'finished' => 'linear-gradient(135deg, #858796 0%, #60616f 100%)',
                                    'cancelled' => 'linear-gradient(135deg, #e74a3b 0%, #be2617 100%)',
                                    default => 'linear-gradient(135deg, #858796 0%, #60616f 100%)',
                                };
                            @endphp
                            <tr style="cursor:pointer;"
                                onclick="window.location='{{ route('admin.classrooms.show', $cls) }}'">
                                <td class="ps-4">
                                    @php
                                        $codeBg = '#4e73df';
                                        $codeText = 'text-white';
                                        if (str_starts_with($cls->code, 'CN')) {
                                            $codeBg = '#93c5fd'; // Light blue
                                            $codeText = 'text-dark';
                                        } elseif (str_starts_with($cls->code, 'KR')) {
                                            $codeBg = '#1e40af'; // Dark blue
                                        } elseif (str_starts_with($cls->code, 'JP')) {
                                            $codeBg = '#1cc88a'; // Green
                                        }
                                    @endphp
                                    <span class="badge fw-bold {{ $codeText }} px-3 py-2"
                                        style="background: {{ $codeBg }}; border-radius: 10px; font-family: 'Courier New', monospace; font-size: .8rem; letter-spacing: .5px;">
                                        {{ $cls->code }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $cls->name }}</div>
                                    @if ($cls->subject)
                                        <div class="text-muted small">{{ $cls->subject }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($cls->teacher)
                                        <div class="d-flex align-items-center gap-2">
                                            <span
                                                class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary fw-bold shadow-sm"
                                                style="width:34px; height:34px; font-size:.65rem; flex-shrink:0; border: 1.5px solid rgba(78,115,223,.2);">
                                                {{ strtoupper(mb_substr($cls->teacher->name, 0, 2)) }}
                                            </span>
                                            <span class="fw-semibold text-dark small text-truncate"
                                                style="max-width:110px;">
                                                {{ $cls->teacher->name }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-muted small fst-italic">Chưa phân công</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($cls->room)
                                        <span class="badge bg-light text-dark border px-2 py-1" style="border-radius:8px;">
                                            <i class="fas fa-door-open me-1 opacity-50 small"></i>{{ $cls->room }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($cls->shift)
                                        <span class="badge bg-light text-dark border px-2 py-1" style="border-radius:8px;">
                                            <i class="fas fa-clock me-1 opacity-50 small"></i>{{ $cls->shift }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ $cls->active_students_count }}</span>
                                    <span class="text-muted small"> / {{ $cls->max_students }}</span>
                                </td>
                                <td>
                                    @if ($cls->actual_progress)
                                        <span class="fw-bold text-dark small">{{ $cls->actual_progress }}</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($cls->teachingSessions->isNotEmpty())
                                        @foreach ($cls->teachingSessions as $session)
                                            <div class="fw-bold text-dark small">
                                                @if ($session->session_name)
                                                    {{ $session->session_name }} - {{ $session->title }}
                                                @else
                                                    {{ $session->title }}
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-muted small">Không có buổi dạy hôm nay</span>
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }} px-3 py-2 rounded-pill"
                                        style="font-weight: 600; font-size: 0.75rem;">
                                        {{ $cls->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted small">
                                        {{ $cls->start_date?->format('d/m/Y') ?? '—' }}
                                    </span>
                                </td>
                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <a href="{{ route('admin.classrooms.edit', $cls) }}"
                                        class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width:32px; height:32px;" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.classrooms.destroy', $cls) }}" method="POST"
                                        class="d-inline-block" id="del-cls-{{ $cls->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width:32px; height:32px;" title="Xóa"
                                            onclick="confirmDeleteClass({{ $cls->id }}, '{{ addslashes($cls->name) }}')">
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
                                            <i class="fas fa-school fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Không tìm thấy lớp học nào</h6>
                                        <p class="text-muted small mb-3">Thử thay đổi bộ lọc hoặc tạo lớp mới.</p>
                                        <a href="{{ route('admin.classrooms.create') }}"
                                            class="btn btn-primary btn-sm rounded-pill px-4">
                                            <i class="fas fa-plus me-1"></i>Tạo lớp ngay
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $classrooms->links() }}
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function confirmDeleteClass(id, name) {
            Swal.fire({
                title: 'Xóa lớp học?',
                html: `Bạn có chắc muốn xóa lớp <strong>${name}</strong>?<br><small class="text-muted">Hành động này không thể hoàn tác.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Vâng, xóa!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('del-cls-' + id).submit();
                }
            });
        }
    </script>
@endsection
