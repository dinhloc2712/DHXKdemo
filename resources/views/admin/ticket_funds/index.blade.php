@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Quản lý Quỹ vé</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createFundModal">
            <i class="fas fa-plus me-1"></i> Tạo quỹ mới
        </button>
    </div>

    <div class="card shadow mb-4 border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Tên Quỹ</th>
                            <th class="text-end">Nhập Quỹ</th>
                            <th class="text-end text-danger">Xuất Quỹ</th>
                            <th class="text-end fw-bold">Tồn Quỹ</th>
                            <th>Ghi chú</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($funds as $fund)
                        <tr class="fund-row" onclick="toggleTransactions({{ $fund->id }}, event)" style="cursor: pointer;">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-chevron-right me-3 text-muted small transition-rotate" id="chevron-{{ $fund->id }}"></i>
                                    <span class="fw-bold text-dark">{{ $fund->name }}</span>
                                </div>
                            </td>
                            <td class="text-end text-success">
                                {{ number_format($fund->imported_amount) }}đ
                            </td>
                            <td class="text-end text-danger">
                                {{ number_format($fund->exported_amount) }}đ
                            </td>
                            <td class="text-end fw-bold {{ $fund->balance >= 0 ? 'text-primary' : 'text-danger' }}">
                                {{ number_format($fund->balance) }}đ
                            </td>
                            <td>
                                <span class="text-muted small d-inline-block text-truncate" style="max-width: 200px;" title="{{ $fund->note }}">
                                    {{ $fund->note ?? '...' }}
                                </span>
                            </td>
                            <td class="text-center" onclick="event.stopPropagation()">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-success" 
                                            onclick="openTransactionModal({{ $fund->id }}, '{{ $fund->name }}', 'import')">
                                        <i class="fas fa-plus-circle"></i> Nhập
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" 
                                            onclick="openExportFundBookingModal({{ $fund->id }}, '{{ $fund->name }}')">
                                        <i class="fas fa-minus-circle"></i> Xuất (Mua vé)
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $fund->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.ticket-funds.destroy', $fund->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa quỹ này?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal{{ $fund->id }}" tabindex="-1" onclick="event.stopPropagation()">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.ticket-funds.update', $fund->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Sửa thông tin quỹ</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-start">
                                                    <div class="mb-3">
                                                        <label class="form-label">Tên quỹ</label>
                                                        <input type="text" name="name" class="form-control" value="{{ $fund->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Ghi chú chung</label>
                                                        <textarea name="note" class="form-control" rows="3">{{ $fund->note }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        {{-- Transaction Detail Row --}}
                        <tr id="transactions-{{ $fund->id }}" class="d-none bg-light shadow-inner">
                            <td colspan="6" class="p-0 border-0">
                                <div class="px-5 py-3">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <h6 class="fw-bold small text-muted text-uppercase mb-3">Lịch sử nhập quỹ (Phiếu chi)</h6>
                                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                                                <div style="max-height: 320px; overflow-y: auto;">
                                                    <table class="table table-sm mb-0">
                                                        <thead class="table-light" style="position: sticky; top: 0; z-index: 10; background-color: #f8f9fa;">
                                                            <tr style="font-size: 0.72rem;">
                                                                <th class="ps-3">MÃ PHIẾU</th>
                                                                <th class="text-end">SỐ TIỀN</th>
                                                                <th class="text-center">TRẠNG THÁI</th>
                                                                <th class="pe-3 text-end">THỜI GIAN</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php $importTx = $fund->import_transactions; @endphp
                                                            @forelse($importTx as $tx)
                                                            <tr style="font-size: 0.85rem;">
                                                                <td class="ps-3 fw-bold text-dark">{{ $tx->code ?: '---' }}</td>
                                                                <td class="text-end fw-bold text-success">+{{ number_format($tx->amount) }}đ</td>
                                                                <td class="text-center">
                                                                    @if($tx->status == 'approved')
                                                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2" style="font-size: 0.65rem;">Đã duyệt</span>
                                                                    @elseif($tx->status == 'rejected')
                                                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2" style="font-size: 0.65rem;">Từ chối</span>
                                                                    @else
                                                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2" style="font-size: 0.65rem;">Chờ duyệt</span>
                                                                    @endif
                                                                </td>
                                                                <td class="pe-3 text-muted text-end">
                                                                    {{ $tx->status == 'approved' ? $tx->updated_at->format('d/m/Y H:i') : '---' }}
                                                                </td>
                                                            </tr>
                                                            @empty
                                                            <tr>
                                                                <td colspan="4" class="text-center py-3 text-muted small">Chưa có giao dịch nhập quỹ.</td>
                                                            </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="fw-bold small text-muted text-uppercase mb-3">Lịch sử xuất quỹ (Các vé đã xuất)</h6>
                                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                                                <div style="max-height: 320px; overflow-y: auto;">
                                                    <table class="table table-sm mb-0">
                                                        <thead class="table-light" style="position: sticky; top: 0; z-index: 10; background-color: #f8f9fa;">
                                                            <tr style="font-size: 0.72rem;">
                                                                <th class="ps-3">MÃ ĐẶT CHỖ</th>
                                                                <th>KHÁCH HÀNG</th>
                                                                <th class="text-end">GIÁ NET</th>
                                                                <th class="pe-3 text-end">THỜI GIAN</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($fund->export_list as $item)
                                                            <tr style="font-size: 0.85rem;">
                                                                <td class="ps-3 fw-bold text-dark">{{ $item['code'] }}</td>
                                                                <td>{{ $item['customer'] }}</td>
                                                                <td class="text-end fw-bold text-danger">-{{ number_format($item['amount']) }}đ</td>
                                                                <td class="pe-3 text-muted text-end">{{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y H:i') }}</td>
                                                            </tr>
                                                            @empty
                                                            <tr>
                                                                <td colspan="4" class="text-center py-3 text-muted small">Chưa có vé nào được xuất từ quỹ.</td>
                                                            </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-wallet fa-3x mb-3 opacity-25"></i>
                                <p>Chưa có quỹ nào được tạo.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create Fund Modal -->
<div class="modal fade" id="createFundModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.ticket-funds.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tạo Quỹ mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tên quỹ (Ví dụ: Vietjet, Đại lý A...)</label>
                        <input type="text" name="name" class="form-control" required placeholder="Nhập tên quỹ">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi chú ban đầu</label>
                        <textarea name="note" class="form-control" rows="3" placeholder="Không bắt buộc"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Tạo quỹ</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Transaction Modal (Phiếu Thu/Chi) -->
<div class="modal fade" id="transactionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.finance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="type" id="trans_type">
            <input type="hidden" name="reference_type" value="ticket_fund">
            <input type="hidden" name="reference_id" id="trans_fund_id">
            <input type="hidden" name="currency" value="VND">
            
            <div class="modal-content shadow border-0 rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="transTitle">Nhập giao dịch</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="p-3 rounded-4 bg-light mb-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted mb-1">Đang thực hiện cho quỹ:</div>
                            <div class="fw-bold fs-5 text-dark" id="transFundName">...</div>
                        </div>
                        <div id="typeBadge"></div>
                    </div>

                    <div class="row g-3">
                        {{-- Ngày + Trạng thái --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Ngày ghi nhận</label>
                            <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Trạng thái phiếu</label>
                            <select name="status" class="form-select fw-bold">
                                <option value="pending" selected>Chờ duyệt</option>
                                <option value="approved">Đã duyệt (Cập nhật quỹ ngay)</option>
                            </select>
                        </div>

                        {{-- Người nộp/nhận --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-muted text-uppercase">Người nộp / Người nhận</label>
                            <input type="text" name="customer_name" id="transCustomerName" class="form-control" required placeholder="Tên người nộp hoặc người nhận...">
                        </div>

                        {{-- Số tiền --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Số tiền (VNĐ)</label>
                             <div class="input-group">
                                 <input type="text" id="trans_amount_visible" class="form-control form-control-lg fw-bold text-primary" required placeholder="0">
                                 <input type="hidden" name="amount" id="trans_amount_raw">
                                 <span class="input-group-text fw-bold">đ</span>
                             </div>
                        </div>

                        {{-- Hình thức --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Hình thức thanh toán</label>
                            <div class="d-flex gap-3 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payCash" value="cash" checked>
                                    <label class="form-check-label fw-semibold" for="payCash">Tiền mặt</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payTransfer" value="transfer">
                                    <label class="form-check-label fw-semibold" for="payTransfer">Chuyển khoản</label>
                                </div>
                            </div>
                        </div>

                        {{-- Nội dung --}}
                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-muted text-uppercase">Nội dung / Lý do</label>
                            <textarea name="description" id="transDescription" class="form-control" rows="3" placeholder="Nhập nội dung chi tiết..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold" id="transSubmitBtn">Tạo Phiếu</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Export Fund Booking Modal (Xuất Quỹ Mua Vé) -->
<div class="modal fade" id="exportFundBookingModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="exportFundBookingForm" method="POST" action="">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="issued">
            <input type="hidden" name="ticket_fund_id" id="export_fund_id">
            
            <div class="modal-content shadow border-0 rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">Xuất quỹ (Mua vé)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="p-3 rounded-4 bg-light mb-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted mb-1">Xuất từ quỹ:</div>
                            <div class="fw-bold fs-5 text-dark" id="exportFundName">...</div>
                        </div>
                        <span class="badge bg-danger rounded-pill px-3 py-2">XUẤT QUỸ</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Chọn vé đã thu tiền <span class="text-danger">*</span></label>
                        <select name="booking_id" id="export_booking_id" class="form-select fw-bold" required onchange="updateExportFormAction(this)">
                            <option value="">-- Chọn vé --</option>
                            @foreach($eligibleBookings ?? [] as $b)
                                <option value="{{ $b->id }}"
                                    data-pnr="{{ $b->pnr_code ?? '' }}"
                                    data-net="{{ number_format($b->net_price) }}">
                                    @if($b->ticket_fund_id)
                                        [Quỹ: {{ $b->ticketFund->name ?? '?' }}] {{ $b->primary_customer_name }} – Net: {{ number_format($b->net_price) }}đ{{ $b->pnr_code ? ' – PNR: '.$b->pnr_code : '' }}
                                    @else
                                        {{ $b->primary_customer_name }} – Net: {{ number_format($b->net_price) }}đ{{ $b->pnr_code ? ' – PNR: '.$b->pnr_code : '' }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @if(($eligibleBookings ?? collect())->isEmpty())
                            <div class="form-text text-warning"><i class="fas fa-info-circle me-1"></i>Không có vé nào đã thu tiền và chưa xuất quỹ.</div>
                        @else
                            <div class="form-text">Hiển thị các vé đã thu tiền khách và chưa xuất quỹ. Vé có <strong>[Quỹ: ...]</strong> là vé đã được gán quỹ nhưng chưa xác nhận xuất.</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Mã đặt chỗ (PNR) <span class="text-danger">*</span></label>
                        <input type="text" name="pnr_code" id="export_pnr_code" class="form-control text-uppercase" required placeholder="Nhập mã PNR...">
                        <div class="form-text small">Cập nhật hoặc giữ nguyên mã đặt chỗ của vé.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold">Xác nhận xuất</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function toggleTransactions(id, event) {
        // Prevent toggling if user clicks on buttons or links
        if (event.target.closest('.btn-group') || event.target.closest('form') || event.target.closest('.modal')) {
            return;
        }

        const detailRow = document.getElementById(`transactions-${id}`);
        const chevron = document.getElementById(`chevron-${id}`);
        
        if (detailRow.classList.contains('d-none')) {
            detailRow.classList.remove('d-none');
            chevron.style.transform = 'rotate(90deg)';
        } else {
            detailRow.classList.add('d-none');
            chevron.style.transform = 'rotate(0deg)';
        }
    }

    function openTransactionModal(fundId, fundName, type) {
        const modal = new bootstrap.Modal(document.getElementById('transactionModal'));
        const title = document.getElementById('transTitle');
        const fundNameDisplayName = document.getElementById('transFundName');
        const typeInput = document.getElementById('trans_type');
        const fundIdInput = document.getElementById('trans_fund_id');
        const submitBtn = document.getElementById('transSubmitBtn');
        const description = document.getElementById('transDescription');
        const customerName = document.getElementById('transCustomerName');
        const badge = document.getElementById('typeBadge');

        fundIdInput.value = fundId;
        fundNameDisplayName.innerText = fundName;
        typeInput.value = (type === 'import' ? 'expense' : 'income');
        
        // Default customer name to fund name
        customerName.value = fundName;

        if (type === 'import') {
            title.innerText = 'Nhập quỹ (Tạo Phiếu Chi)';
            title.className = 'modal-title fw-bold text-danger';
            submitBtn.className = 'btn btn-danger rounded-pill px-5 fw-bold';
            submitBtn.innerText = 'Tạo Phiếu Chi';
            description.value = 'Nạp tiền vào quỹ: ' + fundName;
            badge.innerHTML = '<span class="badge bg-danger rounded-pill px-3 py-2">CHI PHÍ</span>';
        } else {
            title.innerText = 'Xuất quỹ (Tạo Phiếu Thu)';
            title.className = 'modal-title fw-bold text-success';
            submitBtn.className = 'btn btn-success rounded-pill px-5 fw-bold';
            submitBtn.innerText = 'Tạo Phiếu Thu';
            description.value = 'Thu tiền/Xuất từ quỹ: ' + fundName;
            badge.innerHTML = '<span class="badge bg-success rounded-pill px-3 py-2">THU NHẬP</span>';
        }

        modal.show();
    }

    function openExportFundBookingModal(fundId, fundName) {
        document.getElementById('export_fund_id').value = fundId;
        document.getElementById('exportFundName').innerText = fundName;
        document.getElementById('exportFundBookingForm').action = '';
        document.getElementById('export_booking_id').value = '';
        document.getElementById('export_pnr_code').value = '';
        new bootstrap.Modal(document.getElementById('exportFundBookingModal')).show();
    }

    function updateExportFormAction(selectElement) {
        let bookingId = selectElement.value;
        if(bookingId) {
            document.getElementById('exportFundBookingForm').action = '/admin/travel-ticket/' + bookingId + '/status';

            // Auto fill PNR if available
            let selectedOption = selectElement.options[selectElement.selectedIndex];
            let pnr = selectedOption.getAttribute('data-pnr');
            document.getElementById('export_pnr_code').value = pnr || '';
        } else {
            document.getElementById('exportFundBookingForm').action = '';
            document.getElementById('export_pnr_code').value = '';
        }
    }

    // Dynamic currency formatting for transaction amount modal input
    document.addEventListener('DOMContentLoaded', function () {
        const transAmountVis = document.getElementById('trans_amount_visible');
        const transAmountRaw = document.getElementById('trans_amount_raw');

        if (transAmountVis && transAmountRaw) {
            function formatNumberString(val) {
                let clean = val.replace(/\D/g, '');
                if (clean === '') return '';
                let num = parseInt(clean, 10);
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            transAmountVis.addEventListener('input', function () {
                let rawVal = transAmountVis.value.replace(/\D/g, '');
                if (rawVal === '') rawVal = '0';
                transAmountRaw.value = rawVal;

                let formatted = formatNumberString(transAmountVis.value);
                if (document.activeElement === transAmountVis) {
                    let cursorPosition = transAmountVis.selectionStart;
                    let originalLength = transAmountVis.value.length;
                    transAmountVis.value = formatted;
                    let newLength = formatted.length;
                    let diff = newLength - originalLength;
                    let newCursorPosition = cursorPosition + diff;
                    transAmountVis.setSelectionRange(newCursorPosition, newCursorPosition);
                } else {
                    transAmountVis.value = formatted;
                }
            });

            const modalEl = document.getElementById('transactionModal');
            if (modalEl) {
                modalEl.addEventListener('shown.bs.modal', function () {
                    transAmountVis.value = '';
                    transAmountRaw.value = '';
                    transAmountVis.focus();
                });
            }
        }
    });
</script>

<style>
    .table-modern thead th {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #858796;
        padding-top: 15px;
        padding-bottom: 15px;
    }
    .rounded-4 { border-radius: 1rem !important; }
    .transition-rotate {
        transition: transform 0.3s ease;
    }
    .shadow-inner {
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.05);
    }
    .fund-row:hover {
        background-color: #f8f9fc;
    }
</style>
@endsection
