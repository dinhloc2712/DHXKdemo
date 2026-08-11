{{-- Create Modal --}}
<div class="modal fade" id="createProposalModal" data-bs-focus="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 px-4 py-4"
                style="background: linear-gradient(135deg, #ffbc14ff 0%, #c79005ff 100%); border-radius: 16px 16px 0 0;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-1"><i class="fas fa-plus-circle me-2"></i>Tạo Đề xuất mới
                    </h5>
                    <p class="small text-white-50 mb-0">Điền thông tin và thiết lập quy trình duyệt để tạo đề xuất</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('admin.proposals.store') }}" method="POST" enctype="multipart/form-data"
                    id="create-proposal-form" x-data="proposalForm()">
                    @csrf
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Tên đề xuất <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="title" x-model="title" class="form-control" required
                                placeholder="Vd: Xin cấp mới thiết bị siêu âm...">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Phân loại <span
                                    class="text-danger">*</span></label>
                            <select :name="category === 'Đề xuất khác' ? '' : 'category'" class="form-select"
                                x-model="category" required>
                                <option value="Mua sắm thiết bị">Mua sắm thiết bị</option>
                                <option value="Vấn đề kỹ thuật">Vấn đề kỹ thuật</option>
                                <option value="Hành chính nhân sự">Hành chính nhân sự</option>
                                <option value="Thanh toán">Thanh toán</option>
                                <option value="Đề xuất khác">Đề xuất khác</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3" x-show="category === 'Đề xuất khác'" x-transition
                            style="display: none;">
                            <label class="form-label fw-bold text-muted small text-uppercase">Nhập phân loại khác <span
                                    class="text-danger">*</span></label>
                            <input type="text" :name="category === 'Đề xuất khác' ? 'category' : ''"
                                :required="category === 'Đề xuất khác'" x-model="customCategory" class="form-control"
                                placeholder="Nhập tên phân loại khác (Vd: Chi phí công tác, Công tác phí...)">
                        </div>
                        {{-- Priority Field --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Mức độ ưu tiên</label>
                            <select name="priority" class="form-select">
                                <template x-for="opt in priorityOptions" :key="opt.value">
                                    <option :value="opt.value" :selected="opt.value === 'normal'"
                                        x-text="opt.label"></option>
                                </template>
                            </select>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Số tiền đề xuất <span
                                    class="text-muted fw-normal">(Tuỳ chọn)</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" x-model="amount" @input="formatInputAmount"
                                    :readonly="category === 'Thanh toán'"
                                    placeholder="Vd: 50,000,000">
                                <span class="input-group-text fw-bold text-muted">VNĐ</span>
                            </div>
                            <input type="hidden" name="amount" :value="rawAmount">
                        </div>
                    </div>

                    {{-- Process Selection Fields --}}
                    <div class="row bg-light rounded-3 p-3 mb-3 border mx-0">
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-clipboard-check me-2"></i>Thông tin biểu
                            mẫu</h6>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Quy trình áp dụng <span
                                    class="text-danger">*</span></label>
                            <select id="select-process" class="form-select"
                                @change="loadProcessSteps($event.target.value)" required>
                                <option value="">-- Chọn quy trình mẫu --</option>
                                @foreach ($processes as $process)
                                    <option value="{{ $process->id }}">{{ $process->name }}
                                        ({{ $process->steps->count() }} bước)</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Payment Proposal Table --}}
                    <div class="row bg-light rounded-3 p-3 mb-3 border mx-0" x-show="category === 'Thanh toán'" x-transition style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-3 px-0">
                            <h6 class="fw-bold text-primary mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Bảng chi tiết thanh toán</h6>
                            <button type="button" @click="addPaymentItem()" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold border-0" style="cursor: pointer;">
                                <i class="fas fa-plus me-1"></i>Thêm dòng
                            </button>
                        </div>
                        
                        <div class="table-responsive border rounded-3 bg-white shadow-sm mb-3 px-0">
                            <table class="table mb-0 text-center align-middle" style="min-width: 600px;">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">TT</th>
                                        <th style="min-width: 150px;">Nội dung <span class="text-danger">*</span></th>
                                        <th style="width: 150px;">Số hóa đơn, chứng từ</th>
                                        <th style="width: 160px;">Số tiền thanh toán <span class="text-danger">*</span></th>
                                        <th>Ghi chú</th>
                                        <th style="width: 60px;">Xóa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item, idx) in paymentItems" :key="idx">
                                        <tr>
                                            <td x-text="idx + 1"></td>
                                            <td>
                                                <input type="text" x-model="item.content" class="form-control form-control-sm border-0 bg-light-50" 
                                                       :required="category === 'Thanh toán'" placeholder="Vd: Tiếp khách...">
                                            </td>
                                            <td>
                                                <input type="text" x-model="item.invoice_code" class="form-control form-control-sm border-0 bg-light-50" 
                                                       placeholder="Vd: HD001">
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" :value="formatCurrencyValue(item.amount)" 
                                                           @input="updateItemAmount(idx, $event.target.value)" 
                                                           class="form-control border-0 bg-light-50 text-end fw-bold text-primary" 
                                                           :required="category === 'Thanh toán'" placeholder="0">
                                                    <span class="input-group-text border-0 bg-light text-muted small" style="font-size: 0.7rem;">đ</span>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" x-model="item.note" class="form-control form-control-sm border-0 bg-light-50" 
                                                       placeholder="Nhập ghi chú...">
                                            </td>
                                            <td>
                                                <button type="button" @click="removePaymentItem(idx)" class="btn btn-sm btn-link text-danger p-0" style="cursor: pointer;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr class="table-light fw-bold">
                                        <td colspan="3" class="text-end">Tổng cộng</td>
                                        <td class="text-end text-danger pr-3">
                                            <span x-text="formatCurrencyValue(paymentTotalAmount) + ' đ'"></span>
                                        </td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-12 px-0">
                            <label class="form-label fw-bold text-muted small text-uppercase">Lý do thanh toán<span class="text-muted fw-normal">(nếu có)</span></label>
                            <textarea x-model="paymentLateReason" class="form-control text-sm" rows="2" placeholder="Nhập lý do trễ hạn nếu có..."></textarea>
                        </div>
                        
                        {{-- Hidden Input to hold JSON --}}
                        <input type="hidden" name="payment_metadata" :value="JSON.stringify({ items: paymentItems, total_amount: paymentTotalAmount, late_reason: paymentLateReason })">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Nội dung chi tiết <span
                                class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="5" required placeholder="Kính gửi Giám đốc,..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Quy trình duyệt <span
                                class="text-danger">*</span></label>

                        <template x-for="(step, index) in steps" :key="step.id">
                            <div class="card bg-light-50 border-0 shadow-sm mb-2">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center flex-grow-1 me-3">
                                            <strong
                                                class="text-primary small text-uppercase fw-bold me-2 text-nowrap"><i
                                                    class="fas fa-layer-group me-1"></i>Tầng <span
                                                    x-text="index + 1"></span></strong>
                                            <input type="text"
                                                class="form-control form-control-sm border-0 bg-white shadow-sm"
                                                placeholder="Tên bước (tuỳ chọn)" x-model="step.name"
                                                :name="`steps[${index}][name]`" readonly>
                                        </div>
                                        <button type="button"
                                            class="btn btn-sm btn-link text-danger p-0 text-decoration-none"
                                            @click="removeStep(index)" x-show="false">
                                            <i class="fas fa-times"></i> Xóa tầng
                                        </button>
                                    </div>
                                    <div class="row align-items-center">
                                        <div class="col-md-4 mb-2 mb-md-0">
                                            <select class="form-select form-select-sm border-0 shadow-sm"
                                                x-model="step.type" name="" disabled>
                                                <option value="or">1 Người duyệt (OR)</option>
                                                <option value="and">Tất cả duyệt (AND)</option>
                                            </select>
                                            <input type="hidden" :name="`steps[${index}][type]`"
                                                :value="step.type">
                                        </div>
                                        <div class="col-md-8">
                                            <select multiple class="form-control border-0 shadow-sm" name=""
                                                required x-init="$nextTick(() => {
                                                    if ($el.tomselect) {
                                                        $el.tomselect.destroy();
                                                    }
                                                    const ts = new TomSelect($el, {
                                                        plugins: ['remove_button'],
                                                        options: [
                                                            { value: 'manager', text: 'Cấp trên trực tiếp (Dynamic)' },
                                                            ...allUsers.map(u => ({ value: u.id, text: u.name }))
                                                        ],
                                                        items: step.approvers,
                                                        placeholder: 'Chọn người duyệt...',
                                                        onChange: function(val) {
                                                            step.approvers = val ? (Array.isArray(val) ? val : [val]) : [];
                                                        }
                                                    });
                                                });"></select>
                                            <template x-for="apprId in step.approvers">
                                                <input type="hidden" :name="`steps[${index}][approvers][]`"
                                                    :value="apprId">
                                            </template>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label class="form-label small text-muted mb-1"><i
                                                class="fas fa-paperclip me-1"></i>Tài liệu đính kèm riêng cho bước
                                            này</label>
                                        <input type="file" :name="`steps[${index}][files][]`"
                                            class="form-control form-control-sm border-0 shadow-sm" multiple
                                            accept="*/*">
                                    </div>
                                </div>
                            </div>
                        </template>

                        <button type="button"
                            class="btn btn-sm border-dashed text-primary bg-light w-100 mt-1 py-2 fw-bold"
                            @click="addStep()" x-show="false">
                            <i class="fas fa-plus me-1"></i> Thêm tầng phê duyệt
                        </button>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold"><i
                                class="fas fa-paper-plane me-1"></i> Gửi đề xuất</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
