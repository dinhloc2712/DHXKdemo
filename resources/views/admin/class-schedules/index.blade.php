@extends('layouts.admin')

@section('title', 'Lịch Khai Giảng')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">
                <i class="fas fa-calendar-alt text-primary me-2"></i>Lịch Khai Giảng
            </h1>
            <p class="mb-0 text-muted small">Quản lý lịch khai giảng các lớp học theo tuần.</p>
        </div>
    </div>

    {{-- Quick Filters --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.class-schedules.index') }}"
            class="btn {{ !request('status') ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm">
            Tất cả
        </a>
        <a href="{{ route('admin.class-schedules.index', ['status' => 'published']) }}"
            class="btn {{ request('status') === 'published' ? 'btn-success' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm">
            <i class="fas fa-check-circle me-1"></i> Đã công bố
        </a>
        <a href="{{ route('admin.class-schedules.index', ['status' => 'draft']) }}"
            class="btn {{ request('status') === 'draft' ? 'btn-warning' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm">
            <i class="fas fa-pencil-alt me-1"></i> Nháp
        </a>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #e74a3b 0%, #c0392b 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-calendar-week me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Lịch Khai Giảng
                </h6>

                <form method="GET" action="{{ route('admin.class-schedules.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif

                    <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 220px; max-width: 300px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3" style="z-index: 5;"></i>
                            <input type="text" name="search"
                                class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tìm tiêu đề lịch..." value="{{ request('search') }}">
                        </div>
                    </div>

                    @can('create_class_schedule')
                        <a href="{{ route('admin.class-schedules.create') }}"
                            class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                            <i class="fas fa-plus me-1"></i> Tạo lịch mới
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
                            <th class="ps-4" style="width: 50px;">#</th>
                            <th>Tiêu đề</th>
                            <th style="width: 130px;">Tuần</th>
                            <th style="width: 160px;">Thời gian</th>
                            <th style="width: 100px;">Số ngày</th>
                            <th style="width: 110px;">Trạng thái</th>
                            <th style="width: 130px;">Người tạo</th>
                            <th class="text-end pe-4" style="width: 120px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedules as $sch)
                            <tr style="cursor: pointer;" onclick="window.location='{{ route('admin.class-schedules.show', $sch) }}'">
                                <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $sch->title }}</div>
                                    @if ($sch->notes)
                                        <div class="text-muted small text-truncate" style="max-width: 300px;">{{ $sch->notes }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($sch->week_label)
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold">
                                            {{ $sch->week_label }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    @if ($sch->week_start)
                                        {{ $sch->week_start->format('d/m') }}
                                        @if ($sch->week_end)
                                            → {{ $sch->week_end->format('d/m/Y') }}
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1" style="border-radius: 8px;">
                                        {{ $sch->items_count ?? $sch->items()->count() }} dòng
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $sch->status_color }} bg-opacity-10 text-{{ $sch->status_color }} px-3 py-2 rounded-pill"
                                        style="font-weight: 600; font-size: 0.75rem;">
                                        {{ $sch->status_label }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $sch->creator?->name ?? '—' }}</td>
                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    @can('update_class_schedule')
                                        <a href="{{ route('admin.class-schedules.edit', $sch) }}"
                                            class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width:32px; height:32px;" title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('delete_class_schedule')
                                        <form action="{{ route('admin.class-schedules.destroy', $sch) }}" method="POST"
                                            class="d-inline-block" id="del-sch-{{ $sch->id }}">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style="width:32px; height:32px;" title="Xóa"
                                                onclick="confirmDelete({{ $sch->id }}, '{{ addslashes($sch->title) }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-calendar-times fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Chưa có lịch khai giảng nào</h6>
                                        <p class="text-muted small mb-3">Bắt đầu tạo lịch khai giảng đầu tiên.</p>
                                        @can('create_class_schedule')
                                            <a href="{{ route('admin.class-schedules.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                                                <i class="fas fa-plus me-1"></i>Tạo lịch ngay
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $schedules->links() }}
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function confirmDelete(id, title) {
        Swal.fire({
            title: 'Xóa lịch khai giảng?',
            html: `Bạn có chắc muốn xóa lịch <strong>${title}</strong>?<br><small class="text-muted">Toàn bộ chi tiết lịch sẽ bị xóa.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Vâng, xóa!',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('del-sch-' + id).submit();
            }
        });
    }
</script>
@endsection
