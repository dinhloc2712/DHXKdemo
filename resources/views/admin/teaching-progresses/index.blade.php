@extends('layouts.admin')
@section('title', 'Quản lý tiến độ giảng dạy')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Tiến độ giảng dạy</h1>
            <p class="mb-0 text-muted small">Danh sách tiến độ các buổi học</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-tasks me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách tiến độ
                </h6>

                <form method="GET" action="{{ route('admin.teaching-progresses.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">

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
                                placeholder="Tìm nội dung tiến độ..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Filter --}}
                    <div class="dropdown">
                        <button class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm" type="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-1 text-secondary"></i>
                            @if (request('creator_id'))
                                <span class="text-primary">Đã lọc</span>
                            @else
                                Lọc
                            @endif
                        </button>
                        <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="width: 320px;">
                            <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-2 small text-muted">Bộ lọc tìm kiếm
                            </h6>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Người tạo</label>
                                <select name="creator_id" class="form-select form-select-sm">
                                    <option value="">-- Tất cả người tạo --</option>
                                    @foreach ($creators as $creator)
                                        <option value="{{ $creator->id }}"
                                            {{ request('creator_id') == $creator->id ? 'selected' : '' }}>
                                            {{ $creator->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Áp dụng</button>
                            @if (request('creator_id'))
                                <a href="{{ route('admin.teaching-progresses.index') }}"
                                    class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                            @endif
                        </div>
                    </div>

                    {{-- Add Button --}}
                    <a href="{{ route('admin.teaching-progresses.create') }}"
                        class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                        <i class="fas fa-plus me-1"></i> Thêm mới
                    </a>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <x-admin.table-header key="id" label="ID" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                class="ps-4" style="width:60px;" />
                            <x-admin.table-header key="content" label="Nội dung" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="min-width:300px;" />
                            <th class="text-center" style="width:120px;">Số buổi</th>
                            <th style="min-width:150px;">Người tạo</th>
                            <x-admin.table-header key="created_at" label="Ngày tạo" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="min-width:120px;" />
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($progresses as $prog)
                            <tr>
                                <td class="ps-4">{{ $prog->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $prog->content }}</div>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                                        <i class="fas fa-list me-1"></i> {{ $prog->sessions_count }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($prog->creator && $prog->creator->avatar)
                                            <img loading="lazy" src="{{ asset('storage/' . $prog->creator->avatar) }}"
                                                alt="Avatar" class="rounded-circle shadow-sm me-2"
                                                style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #fff;">
                                        @else
                                            <span
                                                class="rounded-circle d-inline-flex align-items-center justify-content-center bg-light text-secondary fw-bold shadow-sm me-2"
                                                style="width: 40px; height: 40px; border: 2px solid #fff;">
                                                {{ strtoupper(substr($prog->creator->name ?? '?', 0, 1)) }}
                                            </span>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ $prog->creator->name ?? 'N/A' }}</div>
                                            <div class="text-muted small">{{ $prog->creator->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-dark">{{ $prog->created_at->format('d/m/Y') }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.teaching-progresses.edit', $prog) }}"
                                        class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px;" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.teaching-progresses.destroy', $prog) }}" method="POST"
                                        class="d-inline-block"
                                        onsubmit="return confirm('Bạn có chắc chắn muốn xoá tiến độ này cùng với tất cả các buổi học bên trong không?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Xoá">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted"><i class="fas fa-inbox fa-3x mb-3 opacity-50"></i><br>Không
                                        tìm thấy tiến độ nào.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($progresses->hasPages())
                <div class="px-4 py-3 border-top bg-light">
                    {{ $progresses->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
