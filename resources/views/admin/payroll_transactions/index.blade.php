@extends('layouts.admin')
@section('title', 'Giao dịch Thưởng / Phạt / Ứng')
@section('page-title', 'Quản lý Giao dịch Lương')

@section('content')
    {{-- Breadcrumb Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Giao dịch Lương</h1>
            <p class="mb-0 text-muted small">Giao dịch thưởng, phạt, ứng lương của nhân viên</p>
        </div>
    </div>

    {{-- Quick Filter: Types --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('admin.payroll-transactions.index', request()->except('type')) }}"
            class="btn {{ request('type', 'all') == 'all' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
            style="transition: all 0.2s;">
            Tất cả
        </a>
        <a href="{{ route('admin.payroll-transactions.index', array_merge(request()->query(), ['type' => 'bonus'])) }}"
            class="btn {{ request('type') == 'bonus' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
            style="transition: all 0.2s;">
            Thưởng
        </a>
        <a href="{{ route('admin.payroll-transactions.index', array_merge(request()->query(), ['type' => 'penalty'])) }}"
            class="btn {{ request('type') == 'penalty' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
            style="transition: all 0.2s;">
            Phạt
        </a>
        <a href="{{ route('admin.payroll-transactions.index', array_merge(request()->query(), ['type' => 'advance'])) }}"
            class="btn {{ request('type') == 'advance' ? 'btn-primary' : 'btn-white border text-muted' }} rounded-pill px-3 fw-bold shadow-sm"
            style="transition: all 0.2s;">
            Ứng lương
        </a>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-file-invoice-dollar me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Giao dịch
                </h6>

                <form method="GET" action="{{ route('admin.payroll-transactions.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">

                    @if (request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif

                    {{-- Tháng --}}
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                        <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Tháng</small>
                        <select name="month"
                            class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}"
                                    {{ request('month', \Carbon\Carbon::now()->month) == $i ? 'selected' : '' }}>
                                    {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Năm --}}
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                        <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Năm</small>
                        <select name="year"
                            class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                            <option value="{{ \Carbon\Carbon::now()->year - 1 }}"
                                {{ request('year', \Carbon\Carbon::now()->year) == \Carbon\Carbon::now()->year - 1 ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::now()->year - 1 }}</option>
                            <option value="{{ \Carbon\Carbon::now()->year }}"
                                {{ request('year', \Carbon\Carbon::now()->year) == \Carbon\Carbon::now()->year ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::now()->year }}</option>
                            <option value="{{ \Carbon\Carbon::now()->year + 1 }}"
                                {{ request('year', \Carbon\Carbon::now()->year) == \Carbon\Carbon::now()->year + 1 ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::now()->year + 1 }}</option>
                        </select>
                    </div>

                    {{-- Search --}}
                    <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                style="z-index: 5;"></i>
                            <input type="text" name="search"
                                class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tìm nhân viên..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Export Excel --}}
                    <a href="{{ route('admin.payroll-transactions.export', request()->query()) }}"
                        class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center">
                        <i class="fas fa-file-excel me-1"></i> Xuất Excel
                    </a>

                    {{-- Thêm Giao Dịch Button --}}
                    <button type="button"
                        class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center"
                        data-bs-toggle="modal" data-bs-target="#createTransactionModal">
                        <i class="fas fa-plus me-1"></i> Thêm Mới
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <x-admin.table-header key="id" label="ID" :sortColumn="$sortColumn" :sortOrder="$sortOrder" class="ps-4 text-nowrap" style="width: 60px;" />
                            <th class="text-nowrap">Nhân viên</th>
                            <x-admin.table-header key="type" label="Loại" :sortColumn="$sortColumn" :sortOrder="$sortOrder" class="text-nowrap" />
                            <x-admin.table-header key="amount" label="Số tiền" :sortColumn="$sortColumn" :sortOrder="$sortOrder" class="text-end text-nowrap" />
                            <x-admin.table-header key="transaction_date" label="Ngày phát sinh" :sortColumn="$sortColumn" :sortOrder="$sortOrder" class="text-nowrap" />
                            <th class="text-nowrap">Ghi chú</th>
                            <x-admin.table-header key="status" label="Trạng thái" :sortColumn="$sortColumn" :sortOrder="$sortOrder" class="text-nowrap" />
                            <th class="text-end pe-4 text-nowrap">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $txn)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $txn->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($txn->user->avatar)
                                            <img src="{{ asset('storage/' . $txn->user->avatar) }}"
                                                class="rounded-circle me-2 shadow-sm" width="35" height="35"
                                                style="object-fit:cover; border: 2px solid #fff;">
                                        @else
                                            <span
                                                class="rounded-circle d-inline-flex align-items-center justify-content-center bg-light text-secondary fw-bold shadow-sm me-2"
                                                style="width: 35px; height: 35px; border: 2px solid #fff;">
                                                {{ strtoupper(substr($txn->user->name, 0, 1)) }}
                                            </span>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ $txn->user->name }}</div>
                                            <small class="text-muted">{{ $txn->user->code ?? $txn->user->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($txn->type == 'bonus')
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">Thưởng</span>
                                    @elseif($txn->type == 'penalty')
                                        <span
                                            class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2">Phạt</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-2 rounded-pill"
                                            style="color:#d97706!important;">Ứng lương</span>
                                    @endif
                                </td>
                                <td
                                    class="text-end fw-bold {{ $txn->type == 'penalty' ? 'text-danger' : ($txn->type == 'advance' ? 'text-warning' : 'text-success') }}">
                                    {{ in_array($txn->type, ['penalty', 'advance']) ? '-' : '+' }}
                                    {{ number_format($txn->amount, 0, ',', '.') }} đ
                                </td>
                                <td><span
                                        class="text-muted small fw-bold">{{ \Carbon\Carbon::parse($txn->transaction_date)->format('d/m/Y') }}</span>
                                </td>
                                <td style="max-width:200px" class="text-truncate" title="{{ $txn->description }}">
                                    @if($txn->occurrence_number)
                                        <span class="badge bg-light text-dark border-0 small px-2 py-1 mb-1" style="font-size: 0.7rem;">
                                            Lần {{ $txn->occurrence_number }}
                                        </span><br>
                                    @endif
                                    <span class="small">{{ $txn->description }}</span>
                                </td>
                                <td>
                                    @if ($txn->status == 'pending')
                                        <span class="badge bg-warning bg-opacity-10 text-warning border rounded-pill px-2">
                                            <i class="fas fa-clock me-1"></i>Chờ duyệt
                                        </span>
                                    @elseif ($txn->status == 'approved')
                                        <span
                                            class="badge bg-primary bg-opacity-10 text-primary border rounded-pill px-2"><i
                                                class="fas fa-check-circle me-1"></i>Sẵn sàng</span>
                                    @elseif($txn->status == 'applied')
                                        <span
                                            class="badge bg-secondary bg-opacity-10 text-secondary border rounded-pill px-2"><i
                                                class="fas fa-lock me-1"></i>Đã tính lương</span>
                                    @elseif($txn->status == 'rejected')
                                        <span
                                            class="badge bg-danger bg-opacity-10 text-danger border rounded-pill px-2"><i
                                                class="fas fa-times-circle me-1"></i>Đã từ chối</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-1">
                                        @php
                                            $canAct = auth()->user()->can('approve_payroll_transaction') || ($txn->user_id == auth()->id() && $txn->type == 'penalty');
                                        @endphp

                                        {{-- Nút Duyệt & Từ chối khi Chờ duyệt --}}
                                        @if ($txn->status == 'pending' && $canAct)
                                            <form action="{{ route('admin.payroll-transactions.approve', $txn->id) }}"
                                                method="POST" class="d-inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    class="btn btn-sm btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                                                    style="width: 32px; height: 32px;" title="Duyệt / Đồng ý">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.payroll-transactions.reject', $txn->id) }}"
                                                method="POST" class="d-inline-block"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn từ chối giao dịch phạt này?');">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                                                    style="width: 32px; height: 32px;" title="Từ chối">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Nút Xóa --}}
                                        @if ($txn->status != 'applied')
                                            @can('delete_payroll_transaction')
                                                <form action="{{ route('admin.payroll-transactions.destroy', $txn->id) }}"
                                                    method="POST" class="d-inline-block"
                                                    onsubmit="return confirm('Bạn có chắc muốn xóa giao dịch này?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        class="btn btn-sm btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;" title="Xóa">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @else
                                            <button
                                                class="btn btn-sm btn-light border rounded-circle d-inline-flex align-items-center justify-content-center text-muted"
                                                style="width: 32px; height: 32px;" disabled title="Đã khoá">
                                                <i class="fas fa-lock"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-inbox fa-3x text-secondary opacity-50"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Không có giao dịch nào</h6>
                                        <p class="text-muted small mb-0">Chưa có dữ liệu nào trong tháng này.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Thêm GD Lương -->
    <div class="modal fade" id="createTransactionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 bg-light rounded-top-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-plus-circle text-primary me-2"></i>Thêm
                        Giao Dịch Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" tabindex="-1"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('admin.payroll-transactions.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nhân viên <span
                                    class="text-danger">*</span></label>
                            <select name="user_id" class="form-select border-0 bg-light" id="select_user_id" required>
                                @if($users->count() > 1)
                                    <option value="">-- Chọn nhân viên --</option>
                                @endif
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" {{ $users->count() == 1 ? 'selected' : '' }}>
                                        {{ $u->name }} {{ $u->code ? '(' . $u->code . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">Loại Giao Dịch <span
                                        class="text-danger">*</span></label>
                                <select name="type" class="form-select border-0 bg-light" id="transaction_type" required>
                                    @if(auth()->user()->can('create_payroll_transaction'))
                                        <option value="bonus">Thưởng (+)</option>
                                        <option value="penalty">Phạt (-)</option>
                                        <option value="advance">Ứng lương (-)</option>
                                    @else
                                        <option value="advance" selected>Ứng lương (-)</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6 mb-3" id="policy_select_group" style="display: none;">
                                <label class="form-label small fw-bold text-muted">Quy chế phạt</label>
                                <select name="fine_policy_id" class="form-select border-0 bg-light">
                                    <option value="">-- Tùy chỉnh (Nhập tiền) --</option>
                                    @foreach ($finePolicies as $policy)
                                        <option value="{{ $policy->id }}">{{ $policy->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label small fw-bold text-muted">Ngày phát sinh <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="transaction_date" class="form-control border-0 bg-light"
                                    required value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="mb-3" id="amount_group">
                            <label class="form-label small fw-bold text-muted">Số tiền (VNĐ) <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="transaction_amount_visible"
                                class="form-control border-0 bg-light fs-5 fw-bold text-dark" required placeholder="0">
                            <input type="hidden" name="amount" id="transaction_amount" value="">
                            <small class="text-muted">Nhập số tiền.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Lý do / Ghi chú <span
                                    class="text-danger">*</span></label>
                            <textarea name="description" class="form-control border-0 bg-light" rows="3" required
                                placeholder="Nhập lý do chi tiết..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2 border-top pt-3">
                            <button type="button" class="btn btn-light rounded-pill px-4"
                                data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i
                                    class="fas fa-save me-1"></i> Lưu và Cập Nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (document.getElementById('select_user_id')) {
                new TomSelect('#select_user_id', {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    }
                });
            }

            const typeSelect = document.getElementById('transaction_type');
            const policyGroup = document.getElementById('policy_select_group');
            const policySelect = document.querySelector('select[name="fine_policy_id"]');
            const userSelect = document.getElementById('select_user_id');
            const dateInput = document.querySelector('input[name="transaction_date"]');
            const amountInput = document.getElementById('transaction_amount');
            const amountGroup = document.getElementById('amount_group');
            const descriptionInput = document.querySelector('textarea[name="description"]');

            function togglePolicySelect() {
                if (typeSelect.value === 'penalty') {
                    policyGroup.style.display = 'block';
                } else {
                    policyGroup.style.display = 'none';
                    policySelect.value = '';
                }
                fetchAmount();
            }

            function fetchAmount() {
                const userId = userSelect.value;
                const policyId = policySelect.value;
                const date = dateInput.value;

                if (typeSelect.value === 'penalty' && userId && policyId) {
                    amountInput.readOnly = true;
                    amountInput.placeholder = "Đang tính toán...";

                    fetch(`{{ route('admin.fine-policies.get-amount') }}?user_id=${userId}&fine_policy_id=${policyId}&transaction_date=${date}`)
                        .then(response => response.json())
                        .then(data => {
                            amountInput.value = data.amount > 0 ? data.amount : '';
                            if (typeof syncVisibleAmount === 'function') syncVisibleAmount();
                            amountInput.readOnly = false;
                            amountInput.placeholder = "0";
                            
                            // Auto-fill description
                            if(!descriptionInput.value || descriptionInput.value.includes('Lần')) {
                                descriptionInput.value = `[${data.policy_name} - Lần ${data.occurrence}] `;
                            }
                            toggleAmountRequirement(data.amount);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            amountInput.readOnly = false;
                            toggleAmountRequirement(0);
                        });
                } else {
                    if (!policyId) {
                        amountInput.value = '';
                    }
                    if (typeof syncVisibleAmount === 'function') syncVisibleAmount();
                    toggleAmountRequirement(0);
                }
            }

            function toggleAmountRequirement(serverAmount = 0) {
                const amountInputVis = document.getElementById('transaction_amount_visible');
                // Nếu có quy chế và server trả về số tiền > 0 thì coi như đã fix, mờ đi chút
                if (policySelect.value !== '' && serverAmount > 0) {
                    amountInput.required = false;
                    amountInput.readOnly = true;
                    if (amountInputVis) amountInputVis.readOnly = true;
                    amountGroup.style.opacity = '0.7';
                } else {
                    // Nếu ko có quy chế HOẶC quy chế chưa cài tiền (serverAmount = 0) thì cho nhập
                    amountInput.required = true;
                    amountInput.readOnly = false;
                    if (amountInputVis) amountInputVis.readOnly = false;
                    amountGroup.style.opacity = '1';
                }
            }

            typeSelect.addEventListener('change', togglePolicySelect);
            policySelect.addEventListener('change', fetchAmount);
            userSelect.addEventListener('change', fetchAmount);
            dateInput.addEventListener('change', fetchAmount);

            // Formatting logic for dynamic dot separator
            const amountInputVis = document.getElementById('transaction_amount_visible');
            
            function formatNumberString(val) {
                let clean = val.replace(/\D/g, '');
                if (clean === '') return '';
                let num = parseInt(clean, 10);
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            window.syncVisibleAmount = function() {
                if (amountInputVis && amountInput) {
                    amountInputVis.value = formatNumberString(amountInput.value);
                }
            }

            if (amountInputVis && amountInput) {
                amountInputVis.addEventListener('input', function() {
                    let rawVal = amountInputVis.value.replace(/\D/g, '');
                    if (rawVal === '') rawVal = '0';
                    amountInput.value = rawVal;

                    let formatted = formatNumberString(amountInputVis.value);
                    if (document.activeElement === amountInputVis) {
                        let cursorPosition = amountInputVis.selectionStart;
                        let originalLength = amountInputVis.value.length;
                        amountInputVis.value = formatted;
                        let newLength = formatted.length;
                        let diff = newLength - originalLength;
                        let newCursorPosition = cursorPosition + diff;
                        amountInputVis.setSelectionRange(newCursorPosition, newCursorPosition);
                    } else {
                        amountInputVis.value = formatted;
                    }
                });
            }

            const modalEl = document.getElementById('createTransactionModal');
            if (modalEl) {
                modalEl.addEventListener('shown.bs.modal', function () {
                    if (amountInputVis) {
                        amountInputVis.value = '';
                        amountInput.value = '';
                        amountInputVis.focus();
                    }
                });
            }
        });
    </script>
@endpush
