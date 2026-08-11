@extends('layouts.admin')

@section('title', 'Quản lý CTV')

@section('content')
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Cộng tác viên</h1>
            <p class="mb-0 text-muted small">Danh sách CTV có vai trò Cộng tác viên trong hệ thống</p>
        </div>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-handshake me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách CTV
                </h6>

                <form method="GET" action="{{ route('admin.ctv.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">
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
                                placeholder="Tìm tên, email, SĐT..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Status Filter --}}
                    <div class="dropdown">
                        <button class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm" type="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-1 text-secondary"></i>
                            @if(request('is_active') !== null && request('is_active') !== '')
                                <span class="text-success">Đã lọc</span>
                            @else
                                Lọc
                            @endif
                        </button>
                        <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="width: 260px;">
                            <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-2 small text-muted">Bộ lọc</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Trạng thái</label>
                                <select name="is_active" class="form-select form-select-sm">
                                    <option value="">-- Tất cả --</option>
                                    <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Hoạt động</option>
                                    <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Vô hiệu</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Áp dụng</button>
                            @if(request('is_active') !== null && request('is_active') !== '')
                                <a href="{{ route('admin.ctv.index') }}"
                                    class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                            @endif
                        </div>
                    </div>

                    {{-- Add Button --}}
                    @can('create_user')
                        <a href="{{ route('admin.users.create') }}"
                            class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                            <i class="fas fa-plus me-1"></i> Thêm mới
                        </a>
                    @endcan
                </form>
            </div>
        </div>

        {{-- Bulk Action Form --}}
        <form id="bulk-action-form" action="{{ route('admin.users.bulk-delete', array_merge(request()->all(), ['is_ctv_mode' => '1'])) }}" method="POST" class="d-none">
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
                        @can('delete_user')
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

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 40px;">
                                <input type="checkbox" id="select-all" class="form-check-input">
                            </th>
                            <th style="width: 60px;">ID</th>
                            <th class="text-center" style="width: 60px;">Avatar</th>
                            <x-admin.table-header key="name" label="Họ tên" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="email" label="Email" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th style="min-width:120px;">SĐT</th>
                            <th style="min-width:200px;">Cấp trên</th>
                            <th style="min-width:170px;">Chi nhánh</th>
                            <th style="min-width:170px;">Phòng ban</th>
                            <x-admin.table-header key="is_active" label="Trạng thái" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" class="form-check-input item-checkbox" value="{{ $user->id }}">
                                </td>
                                <td class="text-secondary fw-bold">{{ $user->id }}</td>
                                <td class="text-center">
                                    @if ($user->avatar)
                                        <img loading="lazy" src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar"
                                            class="rounded-circle shadow-sm"
                                            style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #fff;">
                                    @else
                                        <span
                                            class="rounded-circle d-inline-flex align-items-center justify-content-center bg-light text-secondary fw-bold shadow-sm"
                                            style="width: 40px; height: 40px; border: 2px solid #fff;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-bold text-dark">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '—' }}</td>

                                {{-- Cột: Cấp trên --}}
                                <td>
                                    @can('update_user')
                                        <form action="{{ route('admin.users.update_manager', $user) }}" method="POST"
                                            class="ts-submit-form">
                                            @csrf @method('PATCH')
                                            <select name="user_id" class="tomselect-inline">
                                                <option value="">— Chưa chọn —</option>
                                                @foreach ($managers as $mgr)
                                                    <option value="{{ $mgr->id }}"
                                                        {{ $user->user_id == $mgr->id ? 'selected' : '' }}>
                                                        {{ $mgr->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @else
                                        @if ($user->manager)
                                            <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-2">
                                                <i class="fas fa-user-tie fa-xs me-1"></i>{{ $user->manager->name }}
                                            </span>
                                        @else
                                            <span class="text-muted small fst-italic">—</span>
                                        @endif
                                    @endcan
                                </td>

                                {{-- Cột: Chi nhánh --}}
                                <td>
                                    @can('update_user')
                                        <form action="{{ route('admin.users.update_branch', $user) }}" method="POST"
                                            class="ts-submit-form">
                                            @csrf @method('PATCH')
                                            <select name="branch_id" class="tomselect-inline">
                                                <option value="">— Chưa chọn —</option>
                                                @foreach ($branches as $branch)
                                                    <option value="{{ $branch->id }}"
                                                        {{ $user->branch_id == $branch->id ? 'selected' : '' }}>
                                                        {{ $branch->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @else
                                        @if ($user->branch)
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2">
                                                <i class="fas fa-building fa-xs me-1"></i>{{ $user->branch->name }}
                                            </span>
                                        @else
                                            <span class="text-muted small fst-italic">—</span>
                                        @endif
                                    @endcan
                                </td>

                                {{-- Cột: Phòng ban --}}
                                <td>
                                    @can('update_user')
                                        <form action="{{ route('admin.users.update_department', $user) }}" method="POST"
                                            class="ts-submit-form">
                                            @csrf @method('PATCH')
                                            <select name="department_id" class="tomselect-inline">
                                                <option value="">— Chưa chọn —</option>
                                                @foreach ($departments as $dept)
                                                    <option value="{{ $dept->id }}"
                                                        {{ $user->department_id == $dept->id ? 'selected' : '' }}
                                                        data-branch="{{ $dept->branch_id }}">
                                                        {{ $dept->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @else
                                        @if ($user->department)
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">
                                                <i class="fas fa-sitemap fa-xs me-1"></i>{{ $user->department->name }}
                                            </span>
                                        @else
                                            <span class="text-muted small fst-italic">—</span>
                                        @endif
                                    @endcan
                                </td>

                                {{-- Cột: Trạng thái --}}
                                <td>
                                    @if ($user->employment_status === 'nghỉ làm')
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill"
                                            style="font-weight: 600; font-size: 0.75rem;">nghỉ làm</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"
                                            style="font-weight: 600; font-size: 0.75rem;">{{ $user->employment_status ?: 'đang làm' }}</span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    @can('update_user')
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                            class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan

                                    @can('delete_user')
                                        @if (auth()->id() !== $user->id)
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                class="d-inline-block" id="delete-form-ctv-{{ $user->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                                    style="width: 32px; height: 32px;" title="Xóa"
                                                    onclick="confirmDelete({{ $user->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px; cursor: not-allowed;"
                                                title="Không thể xóa chính mình" disabled>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-handshake fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Chưa có CTV nào</h6>
                                        <p class="text-muted small mb-0">Thêm tài khoản với vai trò "Cộng tác viên" để hiển thị tại đây.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <style>
        .ts-submit-form .ts-wrapper { width: 100%; }
        .ts-submit-form .ts-wrapper.single .ts-control {
            border: 1.5px solid #dee2e6 !important;
            border-radius: 50rem !important;
            padding: 0.3rem 0.8rem !important;
            box-shadow: 0 1px 4px rgba(0,0,0,.06) !important;
            font-size: 0.8rem;
            font-weight: 600;
            background: #fff;
            min-width: 130px;
            max-width: 100%;
            overflow: hidden;
            cursor: pointer;
            transition: border-color .15s, box-shadow .15s;
            flex-wrap: nowrap;
            white-space: nowrap;
        }
        .ts-submit-form .ts-wrapper .ts-control input {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            height: 100% !important;
            opacity: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            min-width: 0 !important;
            max-width: 100% !important;
        }
        .ts-submit-form .ts-wrapper.single.focus .ts-control,
        .ts-submit-form .ts-wrapper.single:hover .ts-control {
            border-color: #11998e !important;
            box-shadow: 0 0 0 0.2rem rgba(17,153,142,.12) !important;
        }
        .ts-submit-form .ts-wrapper .ts-control::after { display: none; }
        .ts-submit-form .ts-wrapper .ts-dropdown {
            border-radius: 0.75rem;
            box-shadow: 0 4px 20px rgba(0,0,0,.12);
            border: 1px solid #e3e6f0;
            font-size: 0.82rem;
        }
        .ts-submit-form .ts-wrapper .ts-dropdown .option {
            padding: 0.5rem 1rem; border-radius: 0.4rem; margin: 0.15rem 0.3rem;
        }
        .ts-submit-form .ts-wrapper .ts-dropdown .option.active,
        .ts-submit-form .ts-wrapper .ts-dropdown .option:hover {
            background: #e6f7f5; color: #11998e;
        }
        .ts-submit-form .ts-wrapper .ts-dropdown .option.selected {
            background: #11998e; color: #fff;
        }
        .ts-dropdown { z-index: 9999 !important; }
        .ts-submit-form .ts-wrapper.is-open { z-index: 9999 !important; }
        .ts-submit-form .ts-wrapper.single.is-open .ts-control .item { display: none !important; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.tomselect-inline').forEach(function(el) {
                const form = el.closest('.ts-submit-form');
                new TomSelect(el, {
                    maxItems: 1,
                    allowEmptyOption: true,
                    placeholder: 'Chọn...',
                    dropdownParent: 'body',
                    onChange: function() { if (form) form.submit(); }
                });
            });
        });

        function confirmDelete(id) {
            Swal.fire({
                title: 'Bạn có chắc chắn?',
                text: "Hành động này không thể hoàn tác!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Vâng, xóa!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-ctv-' + id).submit();
                }
            });
        }
    </script>
    @include('admin.partials.bulk_action_js')
@endsection
