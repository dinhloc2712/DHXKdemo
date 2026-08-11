@extends('layouts.admin')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .fa-chevron-down {
            transition: transform 0.25s ease-in-out;
        }
        button[aria-expanded="true"] .fa-chevron-down {
            transform: rotate(180deg);
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Danh sách Quỹ (Tiền mặt)</h1>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Tổng quỹ theo tiền tệ --}}
        @forelse($systemTotals as $currency => $total)
            <div class="col-xl-4 col-md-6">
                <div class="card text-white shadow-sm border-0 h-100 rounded-4"
                    style="background: {{ $total <= 0 ? 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)' : 'linear-gradient(135deg, #4e73df 0%, #224abe 100%)' }} !important;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0 text-white-50 fw-semibold">Tổng Quỹ Tiền Mặt ({{ $currency }})</p>
                            <div class="bg-white bg-opacity-25 rounded px-2 py-1 text-white fw-bold">
                                <i class="fas fa-wallet"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-0">{{ number_format($total, 0, ',', '.') }} {{ $currency }}</h3>
                        <p class="mb-0 small text-white-50 mt-2">Tổng số tiền mặt {{ $currency }} tích lũy trong tất cả các quỹ</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-xl-4 col-md-6">
                <div class="card text-white shadow-sm border-0 h-100 rounded-4"
                    style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="mb-0 text-white-50 fw-semibold">Tổng Quỹ Hệ Thống (VND)</p>
                            <div class="bg-white bg-opacity-25 rounded px-2 py-1 text-white fw-bold">
                                <i class="fas fa-wallet"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-0">0 VND</h3>
                        <p class="mb-0 small text-white-50 mt-2">Chưa có giao dịch nào được ghi nhận</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Bảng Danh sách Quỹ --}}
    <div class="tech-card mt-4 mb-4">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-wallet me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách Quỹ (Tiền mặt)
                </h6>

                {{-- Add Button triggers Modal --}}
                @can('update_fund')
                <button type="button" class="btn btn-sm btn-light fw-bold px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#createFundModal">
                    <i class="fas fa-plus me-1"></i> Thêm mới
                </button>
                @endcan
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">STT</th>
                            <th>NHÂN VIÊN</th>
                            <th>TỔNG QUỸ</th>
                            <th class="text-end pe-4">HÀNH ĐỘNG</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($funds as $index => $fund)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">
                                    <button class="btn btn-sm btn-link p-0 me-2 text-decoration-none" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#tx-collapse-{{ $fund->id }}"
                                            aria-expanded="false">
                                        <i class="fas fa-chevron-down text-muted"></i>
                                    </button>
                                    {{ $index + 1 }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="rounded-circle d-inline-flex align-items-center justify-content-center bg-info text-white fw-bold shadow-sm"
                                            style="width: 30px; height: 30px; font-size: 0.75rem;">
                                            {{ strtoupper(substr($fund->user->name ?? 'U', 0, 1)) }}
                                        </span>
                                        <span class="text-dark fw-bold">{{ $fund->user->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        @forelse($fund->totals_by_currency as $cur => $amt)
                                            <div>
                                                <span class="badge bg-light text-dark fw-bold border me-1">{{ $cur }}</span>
                                                <span class="fw-bold {{ $amt <= 0 ? 'text-danger' : 'text-success' }}">
                                                    {{ number_format($amt, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        @empty
                                            <span class="text-muted small">0 VND</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    @can('update_fund')
                                    <button type="button" class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center me-1"
                                        style="width: 32px; height: 32px;" title="Chỉnh sửa"
                                        data-bs-toggle="modal" data-bs-target="#editFundModal{{ $fund->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.funds.destroy', $fund->id) }}" method="POST"
                                        class="d-inline-block" id="delete-fund-{{ $fund->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Xóa"
                                            onclick="confirmDeleteFund({{ $fund->id }}, '{{ $fund->user->name ?? '' }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-muted small">-</span>
                                    @endcan
                                </td>
                            </tr>
 
                            {{-- Collapsible related transactions list --}}
                            <tr id="tx-collapse-{{ $fund->id }}" class="collapse bg-light">
                                <td colspan="4" class="p-4">
                                    <div class="px-4 py-3 bg-white rounded-3 shadow-sm border">
                                        <div class="row g-4">
                                            {{-- Cột bên trái: Phiếu Thu --}}
                                            <div class="col-md-4 border-end">
                                                <h6 class="fw-bold text-success mb-3"><i class="fas fa-arrow-circle-down me-1"></i> Phiếu Thu (Đã duyệt)</h6>
                                                <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                                    <table class="table table-sm table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Mã phiếu</th>
                                                                <th>Ngày ghi nhận</th>
                                                                <th>Hình thức</th>
                                                                <th class="text-end">Số tiền</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($fund->transactions->where('type', 'income') as $tx)
                                                                <tr>
                                                                    <td><strong class="text-dark">{{ $tx->code }}</strong></td>
                                                                    <td>{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                                                    <td>
                                                                        @if($tx->payment_method === 'transfer')
                                                                            <span class="text-primary"><i class="fas fa-university me-1"></i>Chuyển khoản @if($tx->bank) ({{ $tx->bank->name }} - {{ $tx->bank->account_number }}) @elseif($tx->bank_name) ({{ $tx->bank_name }} - {{ $tx->bank_account }}) @endif</span>
                                                                        @else
                                                                            <span class="text-success"><i class="fas fa-money-bill-wave me-1"></i>Tiền mặt</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-end fw-bold text-success">+{{ number_format($tx->amount, 0, ',', '.') }} {{ $tx->currency ?: 'VND' }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="4" class="text-center text-muted py-2 small">Chưa có phiếu thu nào</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            {{-- Cột ở giữa: Phiếu Chi --}}
                                            <div class="col-md-4 border-end">
                                                <h6 class="fw-bold text-danger mb-3"><i class="fas fa-arrow-circle-up me-1"></i> Phiếu Chi (Đã duyệt)</h6>
                                                <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                                    <table class="table table-sm table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Mã phiếu</th>
                                                                <th>Ngày ghi nhận</th>
                                                                <th>Hình thức</th>
                                                                <th class="text-end">Số tiền</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($fund->transactions->where('type', 'expense') as $tx)
                                                                <tr>
                                                                    <td><strong class="text-dark">{{ $tx->code }}</strong></td>
                                                                    <td>{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                                                    <td>
                                                                        @if($tx->payment_method === 'transfer')
                                                                            <span class="text-primary"><i class="fas fa-university me-1"></i>Chuyển khoản @if($tx->bank) ({{ $tx->bank->name }} - {{ $tx->bank->account_number }}) @elseif($tx->bank_name) ({{ $tx->bank_name }} - {{ $tx->bank_account }}) @endif</span>
                                                                        @else
                                                                            <span class="text-danger"><i class="fas fa-money-bill-wave me-1"></i>Tiền mặt</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-end fw-bold text-danger">-{{ number_format($tx->amount, 0, ',', '.') }} {{ $tx->currency ?: 'VND' }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="4" class="text-center text-muted py-2 small">Chưa có phiếu chi nào</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            {{-- Cột bên phải: Lịch sử Chỉnh sửa quỹ --}}
                                            <div class="col-md-4">
                                                <h6 class="fw-bold text-warning mb-3"><i class="fas fa-history me-1"></i> Lịch sử Chỉnh sửa quỹ</h6>
                                                <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                                    <table class="table table-sm table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Ngày chỉnh</th>
                                                                <th>Người chỉnh</th>
                                                                <th class="text-end">Biến động</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($fund->edit_histories as $history)
                                                                <tr>
                                                                    <td>{{ $history->created_at->format('d/m/Y H:i') }}</td>
                                                                    <td><strong class="text-dark">{{ $history->editor->name ?? 'Hệ thống' }}</strong></td>
                                                                    <td class="text-end small">
                                                                        <span class="badge bg-light text-dark border">{{ $history->currency }}</span><br>
                                                                        <span class="text-muted text-decoration-line-through">{{ number_format($history->old_balance, 0, ',', '.') }}</span>
                                                                        <i class="fas fa-arrow-right mx-1 text-muted"></i>
                                                                        <span class="fw-bold text-success">{{ number_format($history->new_balance, 0, ',', '.') }}</span>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="3" class="text-center text-muted py-2 small">Chưa có lịch sử nào</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            {{-- Edit Modal for each fund --}}
                            <div class="modal fade" id="editFundModal{{ $fund->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold text-dark">Chỉnh sửa Quỹ</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.funds.update', $fund->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body py-4">
                                                <input type="hidden" name="user_id" value="{{ $fund->user_id }}">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted d-block">Nhân viên</label>
                                                    <span class="fw-bold text-dark">{{ $fund->user->name ?? 'N/A' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted mb-2">Số dư theo Tiền tệ</label>
                                                    @php
                                                        $currencies = array_unique(array_merge(['VND', 'USD', 'EUR'], array_keys($fund->totals_by_currency)));
                                                    @endphp
                                                    @foreach($currencies as $currency)
                                                        @php
                                                            $currencyTotal = $fund->totals_by_currency[$currency] ?? 0;
                                                        @endphp
                                                        <div class="input-group mb-2">
                                                            <span class="input-group-text fw-bold" style="width: 70px;">{{ $currency }}</span>
                                                            <input type="text" name="totals[{{ $currency }}]" class="form-control total-amount-input" value="{{ number_format($currencyTotal, 0, '', '.') }}" required>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-primary rounded-pill px-4">Lưu lại</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-wallet fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Không tìm thấy quỹ nào</h6>
                                        <p class="text-muted small mb-0">Thêm quỹ mới để quản lý.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Create Modal --}}
    <div class="modal fade" id="createFundModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">Thêm Quỹ Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.funds.store') }}" method="POST">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nhân viên</label>
                            <select name="user_id" id="create-user-select" class="form-select" required>
                                <option value="">-- Chọn nhân viên --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Thêm mới</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('create-user-select')) {
                new TomSelect('#create-user-select', {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    }
                });
            }
            
            document.querySelectorAll('.user-select').forEach(function(el) {
                new TomSelect(el, {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    }
                });
            });

            // Format total-amount-input
            function formatNumber(val) {
                let clean = val.replace(/\D/g, '');
                if (clean === '') return '';
                let num = parseInt(clean, 10);
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            document.querySelectorAll('.total-amount-input').forEach(function(input) {
                input.addEventListener('input', function() {
                    let cursorPosition = this.selectionStart;
                    let originalLength = this.value.length;
                    let formatted = formatNumber(this.value);
                    this.value = formatted;
                    let newLength = formatted.length;
                    let diff = newLength - originalLength;
                    let newCursorPosition = cursorPosition + diff;
                    this.setSelectionRange(newCursorPosition, newCursorPosition);
                });
            });
        });

        function confirmDeleteFund(id, name) {
            Swal.fire({
                title: 'Xóa quỹ của ' + name + '?',
                text: 'Hành động này không thể hoàn tác!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Vâng, xóa!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-fund-' + id).submit();
                }
            });
        }
    </script>
@endsection
