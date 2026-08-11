@extends('layouts.admin')

@section('title', 'Truy xuất hồ sơ - ' . $admission->program_type)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Truy xuất hồ sơ đã nộp</h1>
        <p class="mb-0 text-muted small">{{ $admission->market }} | Kỳ {{ $admission->intake_label }} | {{ $admission->program_type }}</p>
    </div>
    <a href="{{ route('admin.admissions.index') }}" class="btn btn-tech-outline"><i class="fas fa-arrow-left me-1"></i>Quay lại</a>
</div>

<div class="tech-card h-100">
    <div class="tech-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-folder-open me-2"></i>Danh sách hồ sơ du học</h6>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Tên, mã HS, SĐT">
            <button class="btn btn-sm btn-primary">Lọc</button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Mã học viên</th>
                        <th>Học viên</th>
                        <th>Trạng thái</th>
                        <th>Nhân sự xử lý</th>
                        <th class="text-end pe-4">Tác vụ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
                        <td class="fw-semibold">{{ $student->student_code }}</td>
                        <td>
                            <div class="fw-bold">{{ $student->full_name }}</div>
                            <div class="small text-muted">{{ $student->student_phone }}</div>
                        </td>
                        <td>{{ $student->status }}</td>
                        <td>{{ $student->processor->name ?? 'Chưa phân công' }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.processing.show', $student) }}" class="btn btn-sm btn-outline-primary">Xem</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Chưa có hồ sơ du học nào trong kỳ này.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">{{ $students->links() }}</div>
    </div>
</div>
@endsection
