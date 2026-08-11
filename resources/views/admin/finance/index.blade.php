@extends('layouts.admin')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Quản lý Tài chính</h1>
        </div>
    </div>

    {{-- Phần Số phiếu Chờ duyệt dạng Cảnh báo --}}
    @if($pendingCount > 0)
        <div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center mb-4 p-4" role="alert">
            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 50px; height: 50px; flex-shrink: 0;">
                <i class="fas fa-exclamation-triangle fa-lg"></i>
            </div>
            <div>
                <h5 class="alert-heading fw-bold mb-1 text-warning-emphasis">Có phiếu đang chờ duyệt</h5>
                <p class="mb-1 text-muted">Hiện tại hệ thống đang có <strong class="text-dark">{{ $pendingCount }} phiếu</strong> chưa được xử lý.</p>
                <div class="small fw-semibold text-muted">
                    Tổng số tiền chờ duyệt: 
                    @foreach($currencies as $c)
                        <span class="badge bg-warning text-dark me-1">{{ number_format($pendingAmountByCurrency[$c] ?? 0, 0, ',', '.') }} {{ $c }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Phần Theo dõi Tiền tệ (Tổng thu, Tổng chi, Số dư) --}}
    @foreach($currencies as $cur)
        @if(count($currencies) > 1)
            <h5 class="fw-bold text-dark mb-3 mt-4"><i class="fas fa-coins me-2 text-primary"></i> Tiền tệ: {{ $cur }}</h5>
        @endif
        <div class="row g-4 mb-4">
            {{-- Tổng thu --}}
            <div class="col-xl-4 col-md-4">
                <div class="card bg-primary text-white shadow-sm border-0 h-100 rounded-4"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important;">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0 text-white-50 fw-semibold">Tổng Thu ({{ $cur }})</p>
                                <div class="bg-white bg-opacity-25 rounded px-2 py-1 text-white fw-bold">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-0">{{ number_format($incomeByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}</h3>
                        </div>
                        
                        <div class="d-flex flex-column mt-3">
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-white border-opacity-10" 
                                 style="cursor: pointer; user-select: none; font-size: 0.8rem;" 
                                 onclick="toggleFinanceDetails('income', '{{ $cur }}')">
                                <span class="text-white-50">Xem chi tiết phân bổ</span>
                                <i id="income-toggle-icon-{{ $cur }}" class="fas fa-chevron-down text-white-50 transition-all"></i>
                            </div>
                            
                            <div id="income-details-container-{{ $cur }}" class="d-none mt-2 pt-2 border-top border-white border-opacity-10 animate-fade-in" style="font-size: 0.85rem;">
                                <div class="d-flex justify-content-between text-white-50 mb-1">
                                    <span><i class="fas fa-money-bill-wave me-1 text-white" style="width: 14px;"></i> Tiền mặt:</span>
                                    <span class="fw-bold text-white">{{ number_format($cashIncomeByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-white-50 align-items-center mb-1">
                                    <span><i class="fas fa-university me-1 text-white" style="width: 14px;"></i> Ngân hàng:</span>
                                    <span class="fw-bold text-white">{{ number_format($bankIncomeByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}</span>
                                </div>
                                {{-- Chi tiết từng ngân hàng --}}
                                @foreach($banksList as $b)
                                    @if(($incomeByBank[$cur][$b->id] ?? 0) > 0)
                                        <div class="d-flex justify-content-between text-white-50 ps-4 mb-1" style="font-size: 0.8rem;">
                                            <span class="text-white-50">↳ {{ $b->name }}:</span>
                                            <span class="text-white-50">{{ number_format($incomeByBank[$cur][$b->id], 0, ',', '.') }} {{ $cur }}</span>
                                        </div>
                                    @endif
                                @endforeach
                                @if(($incomeOtherBank[$cur] ?? 0) > 0)
                                    <div class="d-flex justify-content-between text-white-50 ps-4 mb-1" style="font-size: 0.8rem;">
                                        <span class="text-white-50">↳ Ngân hàng khác:</span>
                                        <span class="text-white-50">{{ number_format($incomeOtherBank[$cur], 0, ',', '.') }} {{ $cur }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tổng chi --}}
            <div class="col-xl-4 col-md-4">
                <div class="card bg-white shadow-sm border-0 h-100 rounded-4">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0 text-muted fw-semibold">Tổng Chi ({{ $cur }})</p>
                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 35px; height: 35px;">
                                    <i class="fas fa-arrow-down"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-0 text-dark">{{ number_format($expenseByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}</h3>
                        </div>
                        
                        <div class="d-flex flex-column mt-3">
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-neutral-100" 
                                 style="cursor: pointer; user-select: none; font-size: 0.8rem;" 
                                 onclick="toggleFinanceDetails('expense', '{{ $cur }}')">
                                <span class="text-muted">Xem chi tiết phân bổ</span>
                                <i id="expense-toggle-icon-{{ $cur }}" class="fas fa-chevron-down text-muted transition-all"></i>
                            </div>
                            
                            <div id="expense-details-container-{{ $cur }}" class="d-none mt-2 pt-2 border-top border-neutral-100 animate-fade-in" style="font-size: 0.85rem;">
                                <div class="d-flex justify-content-between text-muted mb-1">
                                    <span><i class="fas fa-money-bill-wave me-1 text-secondary" style="width: 14px;"></i> Tiền mặt:</span>
                                    <span class="fw-bold text-dark">{{ number_format($cashExpenseByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-muted align-items-center mb-1">
                                    <span><i class="fas fa-university me-1 text-secondary" style="width: 14px;"></i> Ngân hàng:</span>
                                    <span class="fw-bold text-dark">{{ number_format($bankExpenseByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}</span>
                                </div>
                                {{-- Chi tiết từng ngân hàng --}}
                                @foreach($banksList as $b)
                                    @if(($expenseByBank[$cur][$b->id] ?? 0) > 0)
                                        <div class="d-flex justify-content-between text-muted ps-4 mb-1" style="font-size: 0.8rem;">
                                            <span class="text-muted">↳ {{ $b->name }}:</span>
                                            <span class="text-muted">{{ number_format($expenseByBank[$cur][$b->id], 0, ',', '.') }} {{ $cur }}</span>
                                        </div>
                                    @endif
                                @endforeach
                                @if(($expenseOtherBank[$cur] ?? 0) > 0)
                                    <div class="d-flex justify-content-between text-muted ps-4 mb-1" style="font-size: 0.8rem;">
                                        <span class="text-muted">↳ Ngân hàng khác:</span>
                                        <span class="text-muted">{{ number_format($expenseOtherBank[$cur], 0, ',', '.') }} {{ $cur }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Số dư --}}
            <div class="col-xl-4 col-md-4">
                <div class="card bg-white shadow-sm border-0 h-100 rounded-4">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="mb-0 text-muted fw-semibold">Số Dư Tồn Quỹ ({{ $cur }})</p>
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 35px; height: 35px;">
                                    <i class="fas fa-wallet"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-0 {{ ($balanceByCurrency[$cur] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($balanceByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}</h3>
                        </div>
                        
                        <div class="d-flex flex-column mt-3">
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-neutral-100" 
                                 style="cursor: pointer; user-select: none; font-size: 0.8rem;" 
                                 onclick="toggleFinanceDetails('balance', '{{ $cur }}')">
                                <span class="text-muted">Xem chi tiết phân bổ</span>
                                <i id="balance-toggle-icon-{{ $cur }}" class="fas fa-chevron-down text-muted transition-all"></i>
                            </div>
                            
                            <div id="balance-details-container-{{ $cur }}" class="d-none mt-2 pt-2 border-top border-neutral-100 animate-fade-in" style="font-size: 0.85rem;">
                                <div class="d-flex justify-content-between text-muted mb-1">
                                    <span><i class="fas fa-money-bill-wave me-1 text-secondary" style="width: 14px;"></i> Tiền mặt:</span>
                                    <span class="fw-bold {{ ($cashBalanceByCurrency[$cur] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($cashBalanceByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between text-muted align-items-center mb-1">
                                    <span><i class="fas fa-university me-1 text-secondary" style="width: 14px;"></i> Ngân hàng:</span>
                                    <span class="fw-bold {{ ($bankBalanceByCurrency[$cur] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($bankBalanceByCurrency[$cur] ?? 0, 0, ',', '.') }} {{ $cur }}
                                    </span>
                                </div>
                                {{-- Chi tiết từng ngân hàng --}}
                                @foreach($banksList as $b)
                                    @if(($balanceByBank[$cur][$b->id] ?? 0) != 0)
                                        <div class="d-flex justify-content-between text-muted ps-4 mb-1" style="font-size: 0.8rem;">
                                            <span class="text-muted">↳ {{ $b->name }}:</span>
                                            <span class="fw-bold {{ ($balanceByBank[$cur][$b->id] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ number_format($balanceByBank[$cur][$b->id], 0, ',', '.') }} {{ $cur }}
                                            </span>
                                        </div>
                                    @endif
                                @endforeach
                                @if(($balanceOtherBank[$cur] ?? 0) != 0)
                                    <div class="d-flex justify-content-between text-muted ps-4 mb-1" style="font-size: 0.8rem;">
                                        <span class="text-muted">↳ Ngân hàng khác:</span>
                                        <span class="fw-bold {{ ($balanceOtherBank[$cur] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ number_format($balanceOtherBank[$cur], 0, ',', '.') }} {{ $cur }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


    {{-- Bảng Danh sách Phiếu --}}
    <div class="tech-card mt-4 mb-4">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-file-invoice me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Phiếu
                </h6>

                <form method="GET" action="{{ route('admin.finance.index') }}"
                    class="d-flex align-items-center flex-wrap gap-2">
                    {{-- Per Page --}}
                    <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                        <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                        <select name="per_page"
                            class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                            style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                            <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>

                    {{-- Search --}}
                    <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                style="z-index: 5;"></i>
                            <input type="text" name="search"
                                class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                placeholder="Tìm mã, người nộp/nhận..." value="{{ $search }}">
                            @if ($search)
                                <a href="{{ route('admin.finance.index') }}"
                                    class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted text-decoration-none"
                                    style="z-index: 5;"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>

                    {{-- Filter Dropdown --}}
                    <div class="dropdown">
                        <button class="btn bg-white rounded-pill fw-bold text-dark px-3 py-2 shadow-sm" type="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-1 text-secondary"></i> Lọc
                        </button>
                        <div class="dropdown-menu shadow-lg border-0 mt-2 p-3" style="width: 280px;">
                            <h6 class="dropdown-header px-0 text-uppercase fw-bold mb-2 small text-muted">Bộ lọc tìm kiếm
                            </h6>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Loại phiếu</label>
                                <select name="type" class="form-select form-select-sm">
                                    <option value="">-- Tất cả --</option>
                                    <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Phiếu Thu
                                    </option>
                                    <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Phiếu Chi
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Trạng thái</label>
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">-- Tất cả --</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ
                                        duyệt</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Đã
                                        duyệt</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Từ
                                        chối</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Người tạo</label>
                                <select name="user_id" id="finance-user-select" class="form-select form-select-sm">
                                    <option value="">-- Tất cả --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Từ ngày ghi nhận</label>
                                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Đến ngày ghi nhận</label>
                                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Áp dụng</button>
                            @if (request('type') || request('status') || request('user_id') || request('start_date') || request('end_date'))
                                <a href="{{ route('admin.finance.index') }}"
                                    class="btn btn-link btn-sm w-100 mt-1 text-decoration-none text-muted">Xóa bộ lọc</a>
                            @endif
                        </div>
                    </div>

                    {{-- Export Excel Button --}}
                    <a href="{{ route('admin.finance.export', request()->all()) }}"
                        class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center">
                        <i class="fas fa-file-excel me-1 text-success"></i> Xuất Excel
                    </a>

                    {{-- Add Button --}}
                    <a href="{{ route('admin.finance.create') }}"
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
                            <th class="ps-4">MÃ PHIẾU</th>
                            <th>LOẠI PHIẾU</th>
                            <th>NGÀY GHI NHẬN</th>
                            <th>NGƯỜI NỘP/NHẬN</th>
                            <th>NỘI DUNG</th>
                            <th>SỐ TIỀN</th>
                            <th>HÌNH THỨC</th>
                            <th>TRẠNG THÁI</th>
                            <th>NGƯỜI TẠO</th>
                            <th>NGƯỜI DUYỆT</th>
                            <th class="text-end pe-4">HÀNH ĐỘNG</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $tx)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $tx->code ?: '---' }}</td>
                                <td>
                                    @if ($tx->type == 'income')
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-2 py-1">
                                            <i class="fas fa-arrow-down small"></i> Phiếu Thu
                                        </span>
                                    @else
                                        <span
                                            class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-2 py-1">
                                            <i class="fas fa-arrow-up small"></i> Phiếu Chi
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                <td class="fw-bold text-dark">{{ $tx->customer_name ?: '---' }}</td>
                                <td class="text-muted small">{{ $tx->description ?: '---' }}</td>
                                <td>
                                    <span class="fw-bold {{ $tx->type == 'income' ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($tx->amount, 0, ',', '.') }} {{ $tx->currency ?: 'VND' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-tech text-primary bg-primary bg-opacity-10">
                                        <i
                                            class="fas {{ $tx->payment_method == 'cash' ? 'fa-money-bill-wave' : 'fa-university' }} me-1"></i>
                                        {{ $tx->payment_method == 'cash' ? 'Tiền mặt' : 'Chuyển khoản' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($tx->status == 'approved')
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"
                                            style="font-weight: 600; font-size: 0.75rem;">Đã duyệt</span>
                                    @elseif($tx->status == 'rejected')
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill"
                                            style="font-weight: 600; font-size: 0.75rem;">Từ chối</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill"
                                            style="font-weight: 600; font-size: 0.75rem;">Chờ duyệt</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="rounded-circle d-inline-flex align-items-center justify-content-center bg-warning text-white fw-bold shadow-sm"
                                            style="width: 30px; height: 30px; font-size: 0.75rem;">
                                            {{ strtoupper(substr($tx->user->name ?? 'A', 0, 1)) }}
                                        </span>
                                        <span class="text-dark">{{ $tx->user->name ?? 'Admin' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($tx->approver)
                                        <div class="d-flex align-items-center gap-2">
                                            <span
                                                class="rounded-circle d-inline-flex align-items-center justify-content-center bg-info text-white fw-bold shadow-sm"
                                                style="width: 30px; height: 30px; font-size: 0.75rem;">
                                                {{ strtoupper(substr($tx->approver->name ?? 'A', 0, 1)) }}
                                            </span>
                                            <span class="text-dark">{{ $tx->approver->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted small">---</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.finance.print', $tx) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary rounded-circle d-inline-flex align-items-center justify-content-center me-1"
                                        style="width: 32px; height: 32px;" title="In phiếu">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a href="{{ route('admin.finance.edit', $tx) }}"
                                        class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px;" title="Chỉnh sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.finance.destroy', $tx) }}" method="POST"
                                        class="d-inline-block" id="delete-finance-{{ $tx->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Xóa"
                                            onclick="confirmDeleteFinance({{ $tx->id }}, '{{ $tx->code }}')">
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
                                            <i class="fas fa-file-invoice fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Không tìm thấy phiếu nào</h6>
                                        <p class="text-muted small mb-0">Thử thay đổi bộ lọc hoặc thêm phiếu mới.</p>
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

    <div class="row g-4 mt-4">
        {{-- Biểu đồ --}}
        <div class="col-xl-8">
            <div class="card bg-white shadow-sm border-0 rounded-4 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4">Biểu đồ Doanh thu (Triệu VNĐ)</h6>
                    <div class="position-relative" style="height: 250px;">
                        <!-- Simple CSS Bar Chart Implementation matching Mockup -->
                        <div class="d-flex h-100 w-100 align-items-end justify-content-between pb-4 position-absolute"
                            style="padding-left: 40px;">
                            @php
                                $maxData = max(count($chartData) > 0 ? max($chartData) : 1, 240000000); // Scale up to 240M max default
                            @endphp

                            @foreach ($chartData as $index => $val)
                                @php
                                    $heightPercent = ($val / $maxData) * 100;
                                    // Adding a fake top red stub to match user design style "stacked"
                                    $redHeight = $heightPercent > 0 ? max(3, $heightPercent * 0.1) : 0;
                                    $blueHeight = $heightPercent - $redHeight;
                                @endphp
                                <div class="d-flex flex-column align-items-center" style="width: 12%; height: 100%;">
                                    <div class="w-100 d-flex flex-column justify-content-end" style="height: 100%;">
                                        @if ($heightPercent > 0)
                                            <div class="w-100"
                                                style="background-color: #ef4444; height: {{ $redHeight }}%;"></div>
                                            <div class="w-100"
                                                style="background-color: #3b82f6; height: {{ $blueHeight }}%;"></div>
                                        @endif
                                    </div>
                                    <div class="mt-2 text-muted fw-semibold small">{{ $chartLabels[$index] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Y-Axis Labels -->
                        <div class="h-100 d-flex flex-column justify-content-between pb-4 position-absolute"
                            style="left: 0; width: 40px; border-right: 1px solid #e2e8f0;">
                            <div class="text-muted small text-end pe-2">240</div>
                            <div class="text-muted small text-end pe-2 position-relative">
                                <div class="position-absolute border-top border-dashed"
                                    style="width: calc(100vw - 400px); border-color: #e2e8f0; left: 40px; top: 10px; z-index: 0">
                                </div>180
                            </div>
                            <div class="text-muted small text-end pe-2 position-relative">
                                <div class="position-absolute border-top border-dashed"
                                    style="width: calc(100vw - 400px); border-color: #e2e8f0; left: 40px; top: 10px; z-index: 0">
                                </div>120
                            </div>
                            <div class="text-muted small text-end pe-2 position-relative">
                                <div class="position-absolute border-top border-dashed"
                                    style="width: calc(100vw - 400px); border-color: #e2e8f0; left: 40px; top: 10px; z-index: 0">
                                </div>60
                            </div>
                            <div class="text-muted small text-end pe-2">0</div>
                        </div>
                        <div class="w-100 position-absolute bottom-0 border-top"
                            style="left: 40px; width: calc(100% - 40px); bottom: 1.8rem !important; border-color: #cbd5e1 !important;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Giao dịch gần đây --}}
        <div class="col-xl-4">
            <div class="card bg-white shadow-sm border-0 rounded-4 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4">Giao dịch gần đây</h6>

                    <div class="d-flex flex-column gap-3">
                        @forelse($recentTransactions as $transaction)
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0 fw-bold text-dark">{{ $transaction->code ?: 'Khách Hàng' }}</p>
                                    <p class="mb-0 small text-muted">
                                        {{ $transaction->description ?: ($transaction->type == 'income' ? 'Phí thu' : 'Chi phí') }}
                                    </p>
                                </div>
                                <div class="text-end">
                                    @if ($transaction->type == 'income')
                                        <p class="mb-0 fw-bold text-success">
                                            +{{ number_format($transaction->amount, 0, ',', '.') }} {{ $transaction->currency ?: 'VND' }}</p>
                                    @else
                                        <p class="mb-0 fw-bold text-danger">
                                            -{{ number_format($transaction->amount, 0, ',', '.') }} {{ $transaction->currency ?: 'VND' }}</p>
                                    @endif
                                    <p class="mb-0 small text-muted text-opacity-75">
                                        {{ $transaction->transaction_date->format('Y-m-d') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-receipt fa-2x mb-2 opacity-50"></i>
                                <p class="small mb-0">Chưa có giao dịch nào</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('finance-user-select')) {
                new TomSelect('#finance-user-select', {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    }
                });
            }
        });

        function confirmDeleteFinance(id, code) {
            Swal.fire({
                title: 'Xóa phiếu ' + code + '?',
                text: 'Hành động này không thể hoàn tác!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Vâng, xóa!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-finance-' + id).submit();
                }
            });
        }

        function toggleFinanceDetails(type, cur) {
            const el = document.getElementById(`${type}-details-container-${cur}`);
            const icon = document.getElementById(`${type}-toggle-icon-${cur}`);
            if (el.classList.contains('d-none')) {
                el.classList.remove('d-none');
                icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
            } else {
                el.classList.add('d-none');
                icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
            }
        }
    </script>
@endsection
