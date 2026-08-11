@extends('layouts.admin')

@section('title', 'Quản lý tài khoản')

@section('content')
    {{-- Breadcrumb Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Tài khoản</h1>
            <p class="mb-0 text-muted small">Danh sách nhân viên và phân quyền hệ thống</p>
        </div>
    </div>

    {{-- Quick Filter: Departments (Mobile dropdown select) --}}
    <div class="d-block d-md-none mb-4">
        <div class="position-relative">
            <select class="form-select rounded-pill fw-bold shadow-sm ps-4 text-dark border-0 bg-white" 
                    onchange="location.href=this.value" 
                    style="appearance: none; -webkit-appearance: none; cursor: pointer; padding-right: 2.5rem; padding-top: 10px; padding-bottom: 10px;">
                <option value="{{ route('admin.users.index') }}" {{ !request('department_id') ? 'selected' : '' }}>
                    📂 Tất cả phòng ban
                </option>
                @foreach ($departments as $dept)
                    <option value="{{ route('admin.users.index', ['department_id' => $dept->id]) }}" 
                        {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        🏢 {{ $dept->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Quick Filter: Departments (Desktop tabs) --}}
    <div class="d-none d-md-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.users.index') }}"
            class="btn {{ !request('department_id') ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
            style="transition: all 0.2s;">
            Tất cả
        </a>
        @foreach ($departments as $dept)
            <a href="{{ route('admin.users.index', ['department_id' => $dept->id]) }}"
                class="btn {{ request('department_id') == $dept->id ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
                style="transition: all 0.2s;">
                {{ $dept->name }}
            </a>
        @endforeach
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-users me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Tài khoản
                </h6>

                <form method="GET" action="{{ route('admin.users.index') }}"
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
                                placeholder="Tìm tên, email..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Filter --}}
                    <div class="dropdown">
                        <button class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm" type="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-1 text-secondary"></i>
                            @if (request('role_id') || request('department_id') || request('is_active'))
                                <span class="text-primary">Đã lọc</span>
                            @else
                                Lọc
                            @endif
                        </button>
                        <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="width: 320px;">
                            <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-2 small text-muted">Bộ lọc tìm kiếm
                            </h6>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Chức vụ</label>
                                <select name="role_id" id="filter_role_id" class="form-select form-select-sm">
                                    <option value="">-- Tất cả chức vụ --</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" data-department="{{ $role->department_id }}"
                                            {{ request('role_id') == $role->id ? 'selected' : '' }}>
                                            {{ $role->display_name ?? $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Phòng ban</label>
                                <select name="department_id" id="filter_department_id" class="form-select form-select-sm">
                                    <option value="">-- Tất cả phòng ban --</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}"
                                            {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Trạng thái</label>
                                <select name="is_active" class="form-select form-select-sm">
                                    <option value="">-- Tất cả --</option>
                                    <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Hoạt động
                                    </option>
                                    <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Vô hiệu
                                    </option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Áp dụng</button>
                            @if (request('role_id') || request('department_id') || request('is_active'))
                                <a href="{{ route('admin.users.index') }}"
                                    class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                            @endif
                        </div>
                    </div>

                    {{-- Export Excel --}}
                    @can('view_user')
                        <a href="javascript:void(0)"
                            class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center me-2"
                            data-bs-toggle="modal" data-bs-target="#exportUserModal">
                            <i class="fas fa-file-excel me-2"></i> Xuất Excel
                        </a>
                    @endcan

                    {{-- Import Excel --}}
                    @can('create_user')
                        <a href="{{ route('admin.users.download-template') }}"
                            class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center me-2">
                            <i class="fas fa-download me-2"></i> Tải mẫu Excel
                        </a>
                        <a href="javascript:void(0)"
                            class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center"
                            onclick="document.getElementById('importUserExcel').click()">
                            <i class="fas fa-file-import me-2"></i> Import Excel
                        </a>
                        <input type="file" id="importUserExcel" accept=".xlsx, .xls" style="display: none;"
                            onchange="openUserColumnMapper(this)">
                    @endcan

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
        <form id="bulk-action-form" action="{{ route('admin.users.bulk-delete', request()->all()) }}" method="POST" class="d-none">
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
                <table class="table table-modern mb-0 align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 40px;">
                                <input type="checkbox" id="select-all" class="form-check-input">
                            </th>
                            <x-admin.table-header key="code" label="Mã NV" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="white-space: nowrap;" />
                            <th class="text-center" style="width: 60px;">Avatar</th>
                            <x-admin.table-header key="name" label="Họ tên" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="min-width: 250px;" />
                            <x-admin.table-header key="email" label="Email" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                                style="min-width: 200px;" />
                            <th style="min-width: 150px;">Số điện thoại</th>
                            <th style="min-width: 180px;">Chức vụ</th>
                            <th style="min-width: 170px;">Chi nhánh</th>
                            <th style="min-width: 170px;">Phòng ban</th>
                            <th style="min-width: 180px;">Cấp trên</th>
                            <x-admin.table-header key="is_active" label="Trạng thái" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <x-admin.table-header key="resignation_date" label="Ngày nghỉ việc" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" class="form-check-input item-checkbox" value="{{ $user->id }}">
                                </td>
                                <td class="fw-bold text-secondary">{{ $user->code ?? '---' }}</td>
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
                                {{-- Cột: Chức vụ --}}
                                <td>
                                    @if(auth()->user()->can('assign_role') || (auth()->user()->can('view_dept_role') && $user->department_id && $user->department_id === auth()->user()->department_id))
                                        <form action="{{ route('admin.users.update_role', $user) }}" method="POST"
                                            class="ts-submit-form">
                                            @csrf @method('PATCH')
                                            <select name="role_id" class="tomselect-inline">
                                                <option value=""></option>
                                                @foreach ($roles as $role)
                                                    @if (!$role->department_id || $role->department_id == $user->department_id)
                                                        <option value="{{ $role->id }}"
                                                            {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                                            {{ $role->display_name ?? $role->name }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </form>
                                    @else
                                        @if ($user->role)
                                            <span
                                                class="badge badge-tech text-primary bg-primary bg-opacity-10">{{ $user->role->display_name ?? $user->role->name }}</span>
                                        @else
                                            <span class="text-muted small fst-italic">Chưa cấp quyền</span>
                                        @endif
                                    @endif
                                </td>

                                {{-- Cột: Chi nhánh --}}
                                <td>
                                    @can('update_user')
                                        <form action="{{ route('admin.users.update_branch', $user) }}" method="POST"
                                            class="ts-submit-form">
                                            @csrf @method('PATCH')
                                            <select name="branch_id" class="tomselect-inline">
                                                <option value=""></option>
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
                                                <option value=""></option>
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

                                {{-- Cột: Cấp trên --}}
                                <td>
                                    @can('update_user')
                                        <form action="{{ route('admin.users.update_manager', $user) }}" method="POST"
                                            class="ts-submit-form">
                                            @csrf @method('PATCH')
                                            <select name="user_id" class="tomselect-inline">
                                                <option value=""></option>
                                                @foreach ($allUsers as $u)
                                                    @if ($u->id !== $user->id)
                                                        <option value="{{ $u->id }}"
                                                            {{ $user->user_id == $u->id ? 'selected' : '' }}>
                                                            {{ $u->name }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </form>
                                    @else
                                        @if ($user->manager)
                                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2">
                                                <i class="fas fa-user-tie fa-xs me-1"></i>{{ $user->manager->name }}
                                            </span>
                                        @else
                                            <span class="text-muted small fst-italic">—</span>
                                        @endif
                                    @endcan
                                </td>



                                <td>
                                    @if ($user->employment_status === 'nghỉ làm')
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill"
                                            style="font-weight: 600; font-size: 0.75rem;">nghỉ làm</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"
                                            style="font-weight: 600; font-size: 0.75rem;">{{ $user->employment_status ?: 'đang làm' }}</span>
                                    @endif
                                </td>
                                <td>{{ $user->resignation_date ? $user->resignation_date->format('d/m/Y') : '—' }}</td>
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
                                                class="d-inline-block" id="delete-form-{{ $user->id }}">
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
                                <td colspan="13" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-users-slash fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Không tìm thấy tài khoản nào</h6>
                                        <p class="text-muted small mb-0">Thử thay đổi bộ lọc hoặc thêm tài khoản mới.</p>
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
    {{-- ⚠️ PHẢI đặt script này TRƯỚC khi load TomSelect --}}
    {{-- Đăng ký capture-phase listeners cho tất cả các sự kiện tương tác đầu tiên --}}
    {{-- tự thực hiện logic toggle độc lập không phụ thuộc vào global function hay thứ tự load script --}}
    <script>
        (function() {
            var events = ['touchstart', 'mousedown'];
            events.forEach(function(eventType) {
                document.addEventListener(eventType, function(e) {
                    var el = e.target;
                    var btn = null;
                    while (el && el !== document && el.nodeType === 1) {
                        if (el.tagName === 'BUTTON' && (el.getAttribute('onclick') || '').indexOf('toggleSidebar') !== -1) {
                            btn = el;
                            break;
                        }
                        el = el.parentNode;
                    }
                    
                    if (btn) {
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        e.preventDefault(); // Hủy chuỗi event tiếp theo (tránh double click/touch)
                        
                        // Thực hiện toggle sidebar thông qua global function nếu có, hoặc fallback trực tiếp
                        if (typeof toggleSidebar === 'function') {
                            toggleSidebar();
                        } else {
                            var sidebar = document.getElementById('sidebar');
                            var overlay = document.getElementById('sidebarOverlay');
                            if (sidebar && overlay) {
                                sidebar.classList.remove('collapsed');
                                sidebar.classList.toggle('mobile-show');
                                overlay.classList.toggle('show');
                            }
                        }
                    }
                }, { capture: true, passive: false });
            });
        })();
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <style>
        /* Pill style cho TomSelect inline trong bảng */
        .ts-submit-form .ts-wrapper { width: 100%; }
        .ts-submit-form .ts-wrapper.single .ts-control {
            border: 1.5px solid #dee2e6 !important;
            border-radius: 50rem !important;
            padding: 0 12px !important;
            box-shadow: 0 1px 4px rgba(0,0,0,.06) !important;
            font-size: 0.8rem;
            font-weight: 600;
            background: #fff;
            min-width: 140px;
            max-width: 100%;
            height: 36px !important;
            display: flex !important;
            align-items: center !important;
            cursor: pointer;
            transition: border-color .15s, box-shadow .15s;
            flex-wrap: nowrap;
            white-space: nowrap;
        }
        .ts-submit-form .ts-wrapper.single .ts-control .item {
            margin: 0 !important;
            padding: 0 !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
            line-height: 36px;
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
        .ts-submit-form .ts-wrapper.focus .ts-control input,
        .ts-submit-form .ts-wrapper.is-open .ts-control input {
            opacity: 1 !important;
            position: relative !important;
            width: 100% !important;
            height: auto !important;
        }
        .ts-submit-form .ts-wrapper.single.focus .ts-control,
        .ts-submit-form .ts-wrapper.single:hover .ts-control {
            border-color: #4e73df !important;
            box-shadow: 0 0 0 0.2rem rgba(78,115,223,.12) !important;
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
            background: #eaecf4; color: #4e73df;
        }
        .ts-submit-form .ts-wrapper .ts-dropdown .option.selected {
            background: #4e73df; color: #fff;
        }
        /* TomSelect dropdowns stay below topbar (topbar z-index: 55 in admin-pro-tech.css) */
        .ts-dropdown { z-index: 50 !important; }
        .ts-submit-form .ts-wrapper.is-open { z-index: 50 !important; }
        .ts-submit-form .ts-wrapper.single.is-open .ts-control .item { display: none !important; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize TomSelect on all screen sizes (desktop + mobile)
            if (typeof TomSelect !== 'undefined') {
                document.querySelectorAll('.tomselect-inline').forEach(function(el) {
                    const form = el.closest('.ts-submit-form');
                    new TomSelect(el, {
                        maxItems: 1,
                        allowEmptyOption: true,
                        placeholder: '',
                        dropdownParent: 'body',
                        maxOptions: null,
                        onChange: function() {
                            if (form) {
                                const formData = new FormData(form);
                                const url = form.getAttribute('action');
                                if (this.wrapper) this.wrapper.style.opacity = '0.5';
                                fetch(url, {
                                    method: 'POST',
                                    body: formData,
                                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (this.wrapper) this.wrapper.style.opacity = '1';
                                    if (data.success) {
                                        Swal.fire({ icon: 'success', title: 'Cập nhật thành công', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                                    } else { throw new Error(data.message || 'Lỗi không xác định'); }
                                })
                                .catch(error => {
                                    if (this.wrapper) this.wrapper.style.opacity = '1';
                                    Swal.fire({ icon: 'error', title: 'Lỗi', text: error.message, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                                });
                            }
                        }
                    });
                });
            }

            // Lọc chức vụ theo phòng ban trong Filter Dropdown
            const deptSelect = document.getElementById('filter_department_id');
            const roleSelect = document.getElementById('filter_role_id');

            if (deptSelect && roleSelect) {
                const allRoles = Array.from(roleSelect.options).map(opt => ({
                    value: opt.value,
                    text: opt.text,
                    departmentId: opt.getAttribute('data-department'),
                    selected: opt.selected
                }));

                function filterRoles() {
                    const selectedDept = deptSelect.value;
                    const currentSelectedRole = roleSelect.value;
                    roleSelect.innerHTML = '<option value="">-- Tất cả chức vụ --</option>';
                    allRoles.forEach(role => {
                        if (!role.value) return;
                        if (!selectedDept || role.departmentId == selectedDept) {
                            const option = document.createElement('option');
                            option.value = role.value;
                            option.text = role.text;
                            option.setAttribute('data-department', role.departmentId);
                            if (role.value == currentSelectedRole) option.selected = true;
                            roleSelect.appendChild(option);
                        }
                    });
                    if (currentSelectedRole && !Array.from(roleSelect.options).some(opt => opt.value == currentSelectedRole)) {
                        roleSelect.value = '';
                    }
                }

                deptSelect.addEventListener('change', filterRoles);
                filterRoles();
            }
        });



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
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
    @include('admin.partials.bulk_action_js')

    <script>
        /* ============================================================
           COLUMN MAPPER – Import Excel tài khoản nhân viên
        ============================================================ */
        const USER_DB_FIELDS = [{
                key: 'name',
                label: 'Họ tên',
                required: true,
                type: 'text',
                default: ''
            },
            {
                key: 'email',
                label: 'Email',
                required: true,
                type: 'text',
                default: ''
            },
            {
                key: 'phone',
                label: 'Số điện thoại',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'code',
                label: 'Mã nhân viên',
                required: false,
                type: 'text',
                default: ''
            },
            // HR Fields
            {
                key: 'date_of_birth',
                label: 'Ngày sinh',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'cccd_number',
                label: 'Số CCCD',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'cccd_issued_date',
                label: 'Ngày cấp CCCD',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'joined_date',
                label: 'Ngày vào C.ty',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'resignation_date',
                label: 'Ngày nghỉ việc',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'employment_status',
                label: 'Tình trạng (đang làm/nghỉ làm)',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'contract_type',
                label: 'Loại hợp đồng',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'intern_from',
                label: 'Học việc từ',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'intern_to',
                label: 'Học việc đến',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'probation_from',
                label: 'Thử việc từ',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'probation_to',
                label: 'Thử việc đến',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'contract1_from',
                label: 'HĐ 1 từ',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'contract1_to',
                label: 'HĐ 1 đến',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'contract2_from',
                label: 'HĐ 2 từ',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'contract2_to',
                label: 'HĐ 2 đến',
                required: false,
                type: 'text',
                default: ''
            },
            {
                key: 'contract_indefinite_from',
                label: 'HĐ không TH từ',
                required: false,
                type: 'text',
                default: ''
            },
        ];

        let _uFile = null,
            _uRows = [],
            _uCols = [],
            _uMap = {};

        function openUserColumnMapper(input) {
            const file = input.files[0];
            if (!file) return;
            _uFile = file;

            Swal.fire({
                title: 'Đang đọc file...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const wb = XLSX.read(new Uint8Array(e.target.result), {
                        type: 'array',
                        cellDates: true
                    });
                    const ws = wb.Sheets[wb.SheetNames[0]];
                    _uRows = XLSX.utils.sheet_to_json(ws, {
                        header: 1,
                        raw: false
                    });

                    let headerIdx = 0;
                    for (let i = 0; i < Math.min(_uRows.length, 5); i++) {
                        const ne = (_uRows[i] || []).filter(c => c !== undefined && c !== null && String(c).trim() !==
                            '');
                        if (ne.length >= 2) {
                            headerIdx = i;
                            break;
                        }
                    }
                    const headerRow = _uRows[headerIdx] || [];
                    _uCols = headerRow.map((h, i) => ({
                        idx: i,
                        label: String(h ?? ('Cột ' + (i + 1))).trim()
                    })).filter(c => c.label !== '');
                    _uRows = _uRows.slice(headerIdx + 1).filter(r => (r || []).some(c => c !== undefined && c !==
                        null && c !== ''));

                    Swal.close();
                    buildUserMapper();
                    new bootstrap.Modal(document.getElementById('userColumnMapperModal')).show();
                } catch (err) {
                    Swal.fire('Lỗi', 'Không thể đọc file: ' + err.message, 'error');
                }
                input.value = '';
            };
            reader.readAsArrayBuffer(file);
        }

        function buildUserMapper() {
            _uMap = {};
            USER_DB_FIELDS.forEach(f => _uMap[f.key] = null);

            const norm = s => String(s).toLowerCase().replace(/[^a-z0-9]/g, '');
            const aliases = {
                name: ['ten', 'hoten', 'name', 'fullname', 'hovaten', 'nhanvien'],
                email: ['email', 'mail', 'emailaddress'],
                phone: ['sdt', 'phone', 'dienthoai', 'sodienthoai', 'mobile'],
                code: ['ma', 'manv', 'manhanvien', 'code', 'employeeid'],
                date_of_birth: ['ngaysinh', 'dob', 'birthday', 'ns'],
                cccd_number: ['cccd', 'socccd', 'cmnd', 'socmnd', 'cccdcmnd'],
                cccd_issued_date: ['ngaycap', 'ngaycapcccd', 'ngaycapcmnd'],
                joined_date: ['ngayvao', 'ngayvaocongty', 'join', 'joindate'],
                resignation_date: ['ngaynghiviec', 'resignationdate', 'resigndate', 'nghiviec'],
                employment_status: ['tinhtrang', 'trangthai', 'status'],
                contract_type: ['loaihopdong', 'loaihd', 'contracttype'],
                intern_from: ['hocviectu', 'tngayhocviec', 'tuhocviec'],
                intern_to: ['hocviecden', 'denngayhocviec', 'denhocviec'],
                probation_from: ['thuviectu', 'tngaythuviec', 'tuthuviec'],
                probation_to: ['thuviecden', 'denngaythuviec', 'denthuviec'],
                contract1_from: ['hdlan1tu', 'hdhd1tu', 'hopdong1tu'],
                contract1_to: ['hdlan1den', 'hdhd1den', 'hopdong1den'],
                contract2_from: ['hdlan2tu', 'hdhd2tu', 'hopdong2tu'],
                contract2_to: ['hdlan2den', 'hdhd2den', 'hopdong2den'],
                contract_indefinite_from: ['hdkxdtu', 'hdkohandu', 'hdkhongxacthinhtu', 'hdkxdthtu']
            };
            const autoMapped = new Set();
            USER_DB_FIELDS.forEach(f => {
                const al = aliases[f.key] || [norm(f.label)];
                for (const col of _uCols) {
                    if (!autoMapped.has(col.idx) && al.includes(norm(col.label))) {
                        _uMap[f.key] = col.idx;
                        autoMapped.add(col.idx);
                        break;
                    }
                }
            });
            // Fallback sequential
            const unmappedCols = _uCols.filter(c => !autoMapped.has(c.idx));
            const unmappedFields = USER_DB_FIELDS.filter(f => _uMap[f.key] === null);
            unmappedFields.forEach((f, i) => {
                if (i < unmappedCols.length) _uMap[f.key] = unmappedCols[i].idx;
            });

            renderUserMapper();
        }

        const U_CHIP_COLORS = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4'];
        const uChipColor = idx => U_CHIP_COLORS[idx % U_CHIP_COLORS.length];
        const uChipHTML = col => {
            const c = uChipColor(col.idx);
            return `<span class="excel-chip badge rounded-pill fw-semibold px-3 py-1" style="background:${c}20;color:${c};border:1.5px solid ${c}40;font-size:.75rem;white-space:nowrap;" title="${col.label}">${col.label}</span>`;
        };

        function makeUChip(col) {
            const c = uChipColor(col.idx);
            const span = document.createElement('span');
            span.className = 'excel-chip badge rounded-pill fw-semibold px-3 py-2';
            span.style.cssText =
                `background:${c}20;color:${c};border:1.5px solid ${c}40;font-size:.78rem;cursor:grab;white-space:nowrap;user-select:none;`;
            span.title = col.label;
            span.textContent = col.label;
            span.draggable = true;
            span.dataset.colIdx = col.idx;
            span.dataset.colLabel = col.label;
            span.addEventListener('dragstart', e => {
                e.dataTransfer.setData('colIdx', col.idx);
                e.dataTransfer.setData('colLabel', col.label);
                span.style.opacity = '0.5';
            });
            span.addEventListener('dragend', () => span.style.opacity = '1');
            return span;
        }

        function renderUserMapper() {
            const mapped = new Set(Object.values(_uMap).filter(v => v !== null));
            const src = document.getElementById('uExcelColumns');
            src.innerHTML = '';
            document.getElementById('uExcelColCount').textContent = _uCols.length + ' cột';
            _uCols.forEach(col => {
                if (!mapped.has(col.idx)) src.appendChild(makeUChip(col));
            });
            if (!src.children.length) src.innerHTML =
                '<span class="text-muted small fst-italic">Tất cả cột đã được ánh xạ</span>';

            const slots = document.getElementById('uDbFieldSlots');
            slots.innerHTML = '';
            USER_DB_FIELDS.forEach(field => {
                const mc = _uCols.find(c => c.idx === _uMap[field.key]);
                const col = document.createElement('div');
                col.className = 'col-md-6';
                col.innerHTML = `
                <div class="db-slot rounded-3 border p-3 h-100 ${field.required ? 'border-primary-subtle' : 'border-secondary-subtle'}"
                     style="background:${field.required ? '#eff6ff' : '#f8f9fa'};min-height:90px;"
                     data-field="${field.key}"
                     ondragover="uSlotDragOver(event)" ondragleave="uSlotDragLeave(event)" ondrop="uDropToSlot(event,'${field.key}')">
                    <div class="d-flex align-items-center mb-2">
                        <span class="fw-bold small text-dark">${field.label}</span>
                        ${field.required ? '<span class="text-primary ms-1 small">*</span>' : ''}
                    </div>
                    <div class="slot-drop-area" id="uslot-${field.key}">
                        ${mc
                            ? `<div class="d-flex align-items-center gap-1">${uChipHTML(mc)}<button class="btn btn-link btn-sm p-0 ms-1 text-danger" onclick="uUnmap('${field.key}')"><i class="fas fa-times-circle"></i></button></div>`
                            : `<div class="drop-placeholder text-muted small fst-italic text-center py-1" style="border:2px dashed #dee2e6;border-radius:8px;">Kéo cột vào đây</div>`}
                    </div>
                </div>`;
                slots.appendChild(col);
            });
            updateUNotice();
        }

        function uSlotDragOver(e) {
            e.preventDefault();
            e.currentTarget.style.background = '#dbeafe';
            e.currentTarget.style.borderColor = '#3b82f6';
        }

        function uSlotDragLeave(e) {
            const f = USER_DB_FIELDS.find(f => f.key === e.currentTarget.dataset.field);
            e.currentTarget.style.background = f?.required ? '#eff6ff' : '#f8f9fa';
            e.currentTarget.style.borderColor = '';
        }

        function uDropToSlot(e, key) {
            e.preventDefault();
            const idx = parseInt(e.dataTransfer.getData('colIdx'));
            if (isNaN(idx)) return;
            Object.keys(_uMap).forEach(k => {
                if (_uMap[k] === idx) _uMap[k] = null;
            });
            _uMap[key] = idx;
            renderUserMapper();
        }

        function uDropBackToSource(e) {
            e.preventDefault();
            const idx = parseInt(e.dataTransfer.getData('colIdx'));
            if (isNaN(idx)) return;
            Object.keys(_uMap).forEach(k => {
                if (_uMap[k] === idx) _uMap[k] = null;
            });
            renderUserMapper();
        }

        function uUnmap(key) {
            _uMap[key] = null;
            renderUserMapper();
        }

        function updateUNotice() {
            const missing = USER_DB_FIELDS.filter(f => f.required && _uMap[f.key] === null).map(f => f.label);
            const notice = document.getElementById('uMapperNotice');
            const noticeT = document.getElementById('uMapperNoticeText');
            const btn = document.getElementById('uConfirmImportBtn');
            if (missing.length) {
                notice.className = 'alert alert-warning border-0 rounded-3 small py-2 mt-4';
                noticeT.textContent = 'Chưa ánh xạ: ' + missing.join(', ');
                btn.disabled = true;
            } else {
                notice.className = 'alert alert-info border-0 rounded-3 small py-2 mt-4';
                noticeT.textContent = `Ánh xạ hợp lệ! Nhấn "Xác nhận Nhập" để import ${_uRows.length} tài khoản.`;
                btn.disabled = false;
            }
        }

        function cancelUserMapper() {
            bootstrap.Modal.getInstance(document.getElementById('userColumnMapperModal'))?.hide();
            _uFile = null;
            _uRows = [];
            _uCols = [];
            _uMap = {};
        }

        async function confirmUserImport() {
            const mode = document.querySelector('input[name="uImportMode"]:checked')?.value || 'create';
            const payloadData = [];
            _uRows.forEach(r => {
                const get = (key) => {
                    const idx = _uMap[key];
                    if (idx === null || idx === undefined) return '';
                    const v = r[idx];
                    return v === undefined || v === null ? '' : String(v).trim();
                };
                const name = get('name'),
                    email = get('email');
                
                // Email is required for both modes. For update, name can be empty, but for create, name is required (handled by backend).
                if (!email) return;

                payloadData.push({
                    name,
                    email,
                    phone: get('phone'),
                    code: get('code'),
                    date_of_birth: get('date_of_birth'),
                    cccd_number: get('cccd_number'),
                    cccd_issued_date: get('cccd_issued_date'),
                    joined_date: get('joined_date'),
                    resignation_date: get('resignation_date'),
                    employment_status: get('employment_status'),
                    contract_type: get('contract_type'),
                    intern_from: get('intern_from'),
                    intern_to: get('intern_to'),
                    probation_from: get('probation_from'),
                    probation_to: get('probation_to'),
                    contract1_from: get('contract1_from'),
                    contract1_to: get('contract1_to'),
                    contract2_from: get('contract2_from'),
                    contract2_to: get('contract2_to'),
                    contract_indefinite_from: get('contract_indefinite_from')
                });
            });

            if (!payloadData.length) {
                Swal.fire('Lỗi', 'Không tìm thấy dòng dữ liệu hợp lệ.', 'warning');
                return;
            }

            bootstrap.Modal.getInstance(document.getElementById('userColumnMapperModal'))?.hide();
            Swal.fire({
                title: 'Đang import...',
                text: mode === 'update' ? `Cập nhật ${payloadData.length} tài khoản...` : `Tạo ${payloadData.length} tài khoản...`,
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                const res = await fetch("{{ route('admin.users.import-json') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        users: payloadData,
                        mode: mode
                    })
                });
                
                let result;
                try {
                    result = await res.json();
                } catch (parseErr) {
                    const text = await res.text();
                    console.error("Parse JSON error:", parseErr, "Response text:", text);
                    throw new Error("Phản hồi từ máy chủ không hợp lệ. Chi tiết: " + (text.slice(0, 150) || parseErr.message));
                }

                if (res.ok && result.success) {
                    let html = result.message;
                    if (result.errors && result.errors.length) {
                        html += '<br><div class="text-start mt-2 p-2 border rounded bg-light small" style="max-height: 180px; overflow-y: auto; font-family: monospace;">' + result.errors.join('<br>') + '</div>';
                    }
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công',
                        html,
                        confirmButtonColor: '#4e73df'
                    }).then(() => window.location.reload());
                } else {
                    Swal.fire('Lỗi', result.message || 'Có lỗi xảy ra.', 'error');
                }
            } catch (err) {
                console.error(err);
                Swal.fire('Lỗi kết nối / Hệ thống', err.message || 'Không thể gửi dữ liệu.', 'error');
            }
        }
    </script>

    {{-- ===== User Column Mapper Modal ===== --}}
    <div class="modal fade" id="userColumnMapperModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4" style="height: 680px;">
                <div class="modal-header border-0 px-4 py-4"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border-radius: 16px 16px 0 0; flex-shrink: 0;">
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-1"><i class="fas fa-columns me-2"></i>Ánh xạ cột
                            Excel → Tài khoản</h5>
                        <p class="small text-white-50 mb-0">Kéo thả cột từ file Excel vào đúng trường dữ liệu bên dưới</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" onclick="cancelUserMapper()"></button>
                </div>
                <div class="modal-body p-4 d-flex flex-column" style="height: 520px; overflow: hidden;">
                    {{-- Phần cố định phía trên --}}
                    <div style="flex-shrink: 0; padding-bottom: 10px;">
                        {{-- Chế độ nhập --}}
                        <div class="mb-3 p-3 rounded-3 border" style="background: #f8fafc;">
                            <div class="fw-bold text-secondary text-uppercase small mb-2" style="font-size:.7rem;letter-spacing:.8px;">Chế độ nhập dữ liệu</div>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="uImportMode" id="uModeCreate" value="create" checked>
                                    <label class="form-check-label fw-semibold text-dark small" for="uModeCreate">
                                        <i class="fas fa-user-plus me-1 text-primary"></i> Thêm tài khoản mới
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="uImportMode" id="uModeUpdate" value="update">
                                    <label class="form-check-label fw-semibold text-dark small" for="uModeUpdate">
                                        <i class="fas fa-user-edit me-1 text-warning"></i> Chỉnh sửa / Cập nhật tài khoản hiện tại (qua Email)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex align-items-center mb-2">
                                <div class="fw-bold text-secondary text-uppercase small me-2"
                                    style="font-size:.7rem;letter-spacing:.8px;">Cột trong file Excel</div>
                                <span class="badge bg-secondary bg-opacity-15 text-white" id="uExcelColCount"
                                    style="font-size:.7rem;"></span>
                            </div>
                            <div id="uExcelColumns" class="d-flex flex-wrap gap-2 p-3 rounded-3 border"
                                style="min-height:56px;background:#f8fafc;" ondragover="event.preventDefault()"
                                ondrop="uDropBackToSource(event)"></div>
                        </div>
                    </div>

                    {{-- Phần cuộn phía dưới --}}
                    <div class="border-top pt-3" style="flex-grow: 1; overflow-y: auto; overflow-x: hidden; padding-right: 8px;">
                        <div class="fw-bold text-secondary text-uppercase small mb-3"
                            style="font-size:.7rem;letter-spacing:.8px;">Trường dữ liệu (<span
                                class="text-danger">*</span> bắt buộc)</div>
                        <div class="row g-3" id="uDbFieldSlots"></div>
                    </div>
                    
                    <div id="uMapperNotice" class="alert alert-info border-0 rounded-3 small py-2 mt-2 mb-0 d-none" style="flex-shrink: 0;">
                        <i class="fas fa-info-circle me-1"></i><span id="uMapperNoticeText"></span>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3 d-flex justify-content-between">
                    <div class="small text-muted"><i class="fas fa-key me-1"></i>Mật khẩu mặc định = SĐT (nếu có) hoặc
                        <strong>12345678</strong>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold"
                            onclick="cancelUserMapper()"><i class="fas fa-times me-1"></i> Hủy</button>
                        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"
                            id="uConfirmImportBtn" onclick="confirmUserImport()"><i class="fas fa-file-import me-1"></i>
                            Xác nhận Nhập</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Export User Modal ===== --}}
    <div class="modal fade" id="exportUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form action="{{ route('admin.users.export') }}" method="GET">
                    {{-- Pass current filters to export --}}
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="role_id" value="{{ request('role_id') }}">
                    <input type="hidden" name="is_active" value="{{ request('is_active') }}">

                    <div class="modal-header border-0 px-4 py-4"
                        style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); border-radius: 16px 16px 0 0;">
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-1"><i class="fas fa-file-excel me-2"></i>Xuất Excel Danh sách nhân viên</h5>
                            <p class="small text-white-50 mb-0">Chọn các trường dữ liệu bổ sung muốn xuất</p>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="fw-bold text-dark small text-uppercase mb-2" style="letter-spacing: 0.5px;">Các trường cố định:</label>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">Họ tên</span>
                                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">Ngày sinh</span>
                                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">Phòng ban</span>
                                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">Chức vụ</span>
                            </div>
                        </div>

                        <hr class="my-4">

                        <label class="fw-bold text-dark small text-uppercase mb-3" style="letter-spacing: 0.5px;">Các trường tùy chọn:</label>
                        <div class="row g-3">
                            @php
                                $options = [
                                    'email' => 'Email',
                                    'phone' => 'Số điện thoại',
                                    'code' => 'Mã nhân viên',
                                    'branch' => 'Chi nhánh',
                                    'cccd_number' => 'Số CCCD',
                                    'cccd_issued_date' => 'Ngày cấp CCCD',
                                    'joined_date' => 'Ngày vào C.ty',
                                    'resignation_date' => 'Ngày nghỉ việc',
                                    'employment_status' => 'Tình trạng',
                                    'contract_type' => 'Loại hợp đồng',
                                    'intern_from' => 'Học việc từ',
                                    'intern_to' => 'Học việc đến',
                                    'probation_from' => 'Thử việc từ',
                                    'probation_to' => 'Thử việc đến',
                                    'contract1_from' => 'HĐ 1 từ',
                                    'contract1_to' => 'HĐ 1 đến',
                                    'contract2_from' => 'HĐ 2 từ',
                                    'contract2_to' => 'HĐ 2 đến',
                                    'contract_indefinite_from' => 'HĐ không TH từ',
                                ];
                            @endphp
                            @foreach($options as $key => $label)
                                <div class="col-6">
                                    <div class="form-check custom-checkbox">
                                        <input class="form-check-input" type="checkbox" name="optional_fields[]" value="{{ $key }}" id="check_{{ $key }}">
                                        <label class="form-check-label small" for="check_{{ $key }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="alert alert-info border-0 rounded-3 small py-2 mt-4 mb-0">
                            <i class="fas fa-info-circle me-1"></i> Dữ liệu sẽ được tự động sắp xếp theo <strong>Phòng ban</strong>.
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                            <i class="fas fa-download me-1"></i> Xác nhận Xuất
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .custom-checkbox .form-check-input:checked {
            background-color: #1cc88a;
            border-color: #1cc88a;
        }
        .custom-checkbox .form-check-label {
            cursor: pointer;
            user-select: none;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
@endsection
