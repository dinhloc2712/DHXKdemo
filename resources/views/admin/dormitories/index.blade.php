@extends('layouts.admin')

@section('title', 'Quản lý KTX')

@section('content')
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý KTX</h1>
            <p class="mb-0 text-muted small">Danh sách các phòng trong ký túc xá</p>
        </div>
        @can('create_dormitory')
            <a href="{{ route('admin.dormitories.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                <i class="fas fa-plus me-2"></i> Thêm phòng mới
            </a>
        @endcan
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 bg-dark text-white p-3 rounded-4 shadow-sm">
                <small class="text-uppercase opacity-75 fw-bold small">Tổng học sinh</small>
                <h4 class="mb-0 mt-1 fw-bold">{{ $stats->total_students ?? 0 }} Học viên</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-primary text-white p-3 rounded-4 shadow-sm">
                <small class="text-uppercase opacity-75 fw-bold small">Học sinh Nam</small>
                <h4 class="mb-0 mt-1 fw-bold">{{ $stats->male_students ?? 0 }} Học viên</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-danger text-white p-3 rounded-4 shadow-sm">
                <small class="text-uppercase opacity-75 fw-bold small">Học sinh Nữ</small>
                <h4 class="mb-0 mt-1 fw-bold">{{ $stats->female_students ?? 0 }} Học viên</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-success text-white p-3 rounded-4 shadow-sm">
                <small class="text-uppercase opacity-75 fw-bold small">Tổng phòng ở</small>
                <h4 class="mb-0 mt-1 fw-bold">{{ $stats->total_rooms ?? 0 }} Phòng</h4>
            </div>
        </div>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-hotel me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Phòng KTX
                </h6>

                <form method="GET" action="{{ route('admin.dormitories.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">
                    <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                style="z-index: 5;"></i>
                            <input type="text" name="search"
                                class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tìm số phòng, loại phòng..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-light rounded-pill px-3 shadow-sm fw-bold">Tìm kiếm</button>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 50px;"></th>
                            <th>Số phòng</th>
                            <th>Số giường</th>
                            <th>Số giường trống</th>
                            <th>Loại phòng</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dormitories as $dormitory)
                            <tr class="main-row cursor-pointer" data-id="{{ $dormitory->id }}"
                                style="transition: background 0.2s;">
                                <td class="ps-4 text-center">
                                    <i class="fas fa-chevron-right text-muted toggle-icon"
                                        style="transition: transform 0.2s;"></i>
                                </td>
                                <td class="fw-bold text-dark">{{ $dormitory->room_number }}</td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded">
                                        {{ $dormitory->bed_count }} giường
                                    </span>
                                </td>
                                <td>
                                    @if ($dormitory->available_beds > 0)
                                        <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded">
                                            {{ $dormitory->available_beds }} trống
                                        </span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded">
                                            Hết chỗ
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($dormitory->room_type == 'nam')
                                        <span class="badge bg-primary bg-opacity-10 text-primary">Nam</span>
                                    @elseif($dormitory->room_type == 'nữ')
                                        <span class="badge bg-danger bg-opacity-10 text-danger">Nữ</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @can('update_dormitory')
                                        <a href="{{ route('admin.dormitories.edit', $dormitory) }}"
                                            class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('delete_dormitory')
                                        <form action="{{ route('admin.dormitories.destroy', $dormitory) }}" method="POST"
                                            class="d-inline-block" id="delete-dormitory-{{ $dormitory->id }}">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px;" title="Xóa"
                                                onclick="confirmDelete({{ $dormitory->id }}, 'dormitory'); event.stopPropagation();">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                            <tr class="details-row d-none" id="details-{{ $dormitory->id }}"
                                style="background-color: #f8f9fc;">
                                <td colspan="7" class="p-0">
                                    <div class="px-5 py-3">
                                        <h6 class="fw-bold text-primary mb-3 small text-uppercase">
                                            <i class="fas fa-users me-2"></i> Danh sách học viên đang ở
                                            ({{ $dormitory->studentProfiles->count() }})
                                        </h6>
                                        <div class="table-responsive rounded shadow-sm border bg-white">
                                            <table class="table table-sm mb-0">
                                                @php
                                                    $profileTypes = \App\Models\StudentProfile::getProfileTypesMetadata();
                                                @endphp
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th class="ps-3 py-2 small fw-bold text-muted" style="width: 50px;">STT</th>
                                                        <th class="py-2 small fw-bold text-muted">Mã học viên</th>
                                                        <th class="py-2 small fw-bold text-muted">Họ và tên</th>
                                                        <th class="py-2 small fw-bold text-muted">Số điện thoại</th>
                                                        <th class="py-2 small fw-bold text-muted">SĐT Phụ huynh</th>
                                                        <th class="py-2 small fw-bold text-muted">Diện chương trình</th>
                                                        <th class="py-2 small fw-bold text-muted">Ngày vào</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($dormitory->studentProfiles->count() > 0)
                                                        @foreach ($dormitory->studentProfiles as $index => $student)
                                                            @php
                                                                $parentPhone = null;
                                                                if (is_array($student->family) && count($student->family) > 0) {
                                                                    foreach ($student->family as $member) {
                                                                        if (!empty($member['phone'])) {
                                                                            $parentPhone = $member['phone'];
                                                                            break;
                                                                        }
                                                                    }
                                                                }
                                                                $typeMeta = $profileTypes[$student->profile_type] ?? null;
                                                            @endphp
                                                            <tr>
                                                                <td class="ps-3 py-2 small text-muted">{{ $index + 1 }}</td>
                                                                <td class="py-2 text-primary fw-bold small">
                                                                    {{ $student->student_code }}</td>
                                                                <td class="py-2 small">
                                                                    <a href="{{ route('admin.processing.show', $student) }}" class="text-decoration-none fw-bold text-primary">
                                                                        {{ $student->full_name }}
                                                                    </a>
                                                                </td>
                                                                <td class="py-2 small text-dark">{{ $student->student_phone ?? '—' }}</td>
                                                                <td class="py-2 small text-dark">{{ $parentPhone ?? '—' }}</td>
                                                                <td class="py-2 small">
                                                                    @if($typeMeta)
                                                                        <span class="badge bg-{{ $typeMeta['color'] }} bg-opacity-10 text-{{ $typeMeta['color'] }} border border-{{ $typeMeta['color'] }} px-2 py-0.5" style="font-size: 0.7rem;">
                                                                            {{ $typeMeta['label'] }}
                                                                        </span>
                                                                    @else
                                                                        <span class="small text-muted">—</span>
                                                                    @endif
                                                                </td>
                                                                <td class="py-2 small text-muted">
                                                                    {{ $student->pivot->check_in_date ? \Carbon\Carbon::parse($student->pivot->check_in_date)->format('d/m/Y') : 'N/A' }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="7"
                                                                class="text-center py-3 text-muted small italic">Phòng này
                                                                hiện chưa có học viên.</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-hotel fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Không tìm thấy phòng nào</h6>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $dormitories->links() }}
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.main-row').forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const detailsRow = document.getElementById('details-' + id);
                    const icon = this.querySelector('.toggle-icon');

                    if (detailsRow.classList.contains('d-none')) {
                        // Close other rows if you want single expansion (optional)
                        // document.querySelectorAll('.details-row').forEach(r => r.classList.add('d-none'));
                        // document.querySelectorAll('.toggle-icon').forEach(i => i.style.transform = 'rotate(0deg)');

                        detailsRow.classList.remove('d-none');
                        icon.style.transform = 'rotate(90deg)';
                        this.style.backgroundColor = 'rgba(78, 115, 223, 0.05)';
                    } else {
                        detailsRow.classList.add('d-none');
                        icon.style.transform = 'rotate(0deg)';
                        this.style.backgroundColor = '';
                    }
                });
            });
        });

        function confirmDelete(id, type) {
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
                    document.getElementById('delete-' + type + '-' + id).submit();
                }
            });
        }
    </script>
@endsection
