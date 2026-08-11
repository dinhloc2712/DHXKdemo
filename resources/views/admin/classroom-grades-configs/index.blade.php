@extends('layouts.admin')

@section('title', 'Cấu hình nhóm điểm')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Cấu hình Điểm</h1>
            <p class="mb-0 text-muted small">Tạo và quản lý các cấu hình cột điểm dùng chung cho các lớp học</p>
        </div>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-clipboard-list me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Mẫu điểm
                </h6>

                <div>
                    <button type="button"
                        class="btn btn-sm btn-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center"
                        data-bs-toggle="modal" data-bs-target="#createModal" onclick="resetForm()">
                        <i class="fas fa-plus me-1"></i> Thêm mới
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 80px;">ID</th>
                            <th>Tên nhóm điểm</th>
                            <th>Cấu trúc cột</th>
                            <th class="text-center" style="width: 150px;">Ngày tạo</th>
                            <th class="text-end pe-4" style="width: 120px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($configs as $conf)
                            <tr>
                                <td class="ps-4">{{ $conf->id }}</td>
                                <td class="fw-bold text-dark">{{ $conf->group_name }}</td>
                                <td>
                                    @if (is_array($conf->columns))
                                        @foreach ($conf->columns as $col)
                                            <span
                                                class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 me-1 border border-primary border-opacity-25 rounded-pill mb-1 d-inline-flex align-items-center"
                                                style="font-weight: 600; font-size: 0.75rem;">
                                                {{ $col['name'] ?? '' }}
                                                <span class="badge bg-primary text-white ms-1 p-1 rounded-pill"
                                                    style="font-size: 0.65rem;">/ {{ $col['max_score'] ?? '' }}</span>
                                            </span>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="text-center text-muted small">{{ $conf->created_at->format('d/m/Y') }}</td>
                                <td class="text-end pe-4">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center me-1"
                                        style="width: 32px; height: 32px;" title="Sửa"
                                        onclick='editConfig(@json($conf))'>
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <form action="{{ route('admin.classroom-grades-configs.destroy', $conf) }}"
                                        method="POST" class="d-inline-block" id="delete-form-{{ $conf->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Xóa"
                                            onclick="confirmDelete({{ $conf->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-box-open fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Chưa có cấu hình nhóm điểm nào</h6>
                                        <p class="text-muted small mb-0">Hãy bấm "Thêm mới" để tạo cấu hình đầu tiên.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $configs->links() }}
            </div>
        </div>
    </div>

    @include('admin.classroom-grades-configs._form')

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
                confirmButtonText: 'Xóa ngay',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endsection
