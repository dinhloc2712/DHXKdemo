<!-- Modal Tạo Phiếu Chi -->
<div class="modal fade" id="expenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.finance.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="expense">
                <input type="hidden" name="status" value="pending">
                <input type="hidden" name="transaction_date" value="{{ date('Y-m-d') }}">
                <input type="hidden" name="reference_type" value="worker">
                <input type="hidden" name="reference_id" value="{{ $worker->id ?? '' }}">
                <input type="hidden" name="proposal_id" id="expense_proposal_id" value="">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-success"><i class="fas fa-plus-circle me-2"></i>Tạo phiếu chi lương thưởng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Họ tên người nhận</label>
                        <input type="text" name="customer_name" id="expense_customer_name" class="form-control fw-bold" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Số tiền chi (VNĐ)</label>
                        <input type="text" id="expense_amount_visible" class="form-control form-control-lg fw-bold text-success" required placeholder="0">
                        <input type="hidden" name="amount" id="expense_amount">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Phương thức thanh toán</label>
                        <select name="payment_method" class="form-select fw-bold" required>
                            <option value="transfer">Chuyển khoản</option>
                            <option value="cash">Tiền mặt</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nội dung chi</label>
                        <textarea name="description" id="expense_description" class="form-control" rows="3" placeholder="Chi tiết nội dung chi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Xác nhận tạo phiếu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tạo Đề Xuất -->
<div class="modal fade" id="workerProposalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="{{ route('admin.proposals.store') }}" method="POST">
                @csrf
                <input type="hidden" name="category" value="Lương thưởng (Theo chiến dịch)">
                <input type="hidden" name="reference_type" value="worker">
                <input type="hidden" name="reference_id" value="{{ $worker->id ?? '' }}">
                <input type="hidden" name="steps[0][type]" value="or">
                <input type="hidden" name="steps[0][name]" value="Duyệt chi lương thưởng">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary"><i class="fas fa-file-signature me-2"></i>Tạo đề xuất chi lương thưởng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Tiêu đề đề xuất</label>
                        <input type="text" name="title" id="proposal_title" class="form-control fw-bold" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Số tiền (VNĐ)</label>
                        <input type="text" id="proposal_amount_visible" class="form-control form-control-lg fw-bold text-primary" required placeholder="0">
                        <input type="hidden" name="amount" id="proposal_amount">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Người duyệt <span class="text-danger">*</span></label>
                        <select name="steps[0][approvers][]" id="proposal_approvers" class="form-select tom-select" multiple required>
                            @foreach ($recruiters as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nội dung đề xuất</label>
                        <textarea name="content" id="proposal_content" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Gửi đề xuất</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const expVis = document.getElementById('expense_amount_visible');
    const expRaw = document.getElementById('expense_amount');
    const propVis = document.getElementById('proposal_amount_visible');
    const propRaw = document.getElementById('proposal_amount');

    function formatNumberString(val) {
        let clean = val.replace(/\D/g, '');
        if (clean === '') return '';
        let num = parseInt(clean, 10);
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function handleInput(visInput, rawInput) {
        let rawVal = visInput.value.replace(/\D/g, '');
        if (rawVal === '') rawVal = '0';
        rawInput.value = rawVal;

        let formatted = formatNumberString(visInput.value);
        if (document.activeElement === visInput) {
            let cursorPosition = visInput.selectionStart;
            let originalLength = visInput.value.length;
            visInput.value = formatted;
            let newLength = formatted.length;
            let diff = newLength - originalLength;
            let newCursorPosition = cursorPosition + diff;
            visInput.setSelectionRange(newCursorPosition, newCursorPosition);
        } else {
            visInput.value = formatted;
        }
    }

    if (expVis && expRaw) {
        expVis.addEventListener('input', () => handleInput(expVis, expRaw));
        const modalEl = document.getElementById('expenseModal');
        if (modalEl) {
            modalEl.addEventListener('shown.bs.modal', function () {
                expVis.value = formatNumberString(expRaw.value);
                expVis.focus();
            });
        }
    }

    if (propVis && propRaw) {
        propVis.addEventListener('input', () => handleInput(propVis, propRaw));
        const modalEl = document.getElementById('workerProposalModal');
        if (modalEl) {
            modalEl.addEventListener('shown.bs.modal', function () {
                propVis.value = formatNumberString(propRaw.value);
                propVis.focus();
            });
        }
    }
});
</script>
