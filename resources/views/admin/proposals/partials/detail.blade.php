    {{-- Right Column: Details --}}
    <div class="col-lg-8 d-none d-lg-block mb-4 h-100">
        <template x-if="!selected">
            <div class="tech-card h-100 d-flex flex-column align-items-center justify-content-center text-muted mb-0" style="min-height: 600px;">
                <i class="fas fa-file-invoice fa-4x mb-3 text-gray-200"></i>
                <h5 class="fw-bold opacity-50">Chọn một đề xuất để xem chi tiết</h5>
                <p class="small">Vui lòng chọn đề xuất từ danh sách bên trái để xem nội dung tờ trình và phê duyệt.</p>
            </div>
        </template>

        <template x-if="selected">
            <div class="tech-card h-100 d-flex flex-column mb-0" style="min-height: 600px;">
                <div class="tech-header" style="background: linear-gradient(135deg, #1cc88a 0%, #39914fff 100%); padding: 20px 25px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-white d-flex align-items-center">
                            <i class="fas fa-file-signature me-2 bg-white bg-opacity-25 rounded-circle p-2" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                            Chi tiết Đề xuất
                        </h5>
                    </div>
                </div>

                <div class="d-flex flex-column h-100 bg-white">
                    <div class="p-4 flex-grow-1 overflow-auto">
                        <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
                            <div>
                                <h3 class="fw-bold text-dark mb-2" x-text="selected.title"></h3>
                                <div class="d-flex flex-wrap align-items-center gap-2 text-muted small">
                                    <span class="badge bg-light text-dark border rounded-pill px-2 py-1"><i class="fas fa-tag me-1"></i> <span x-text="selected.category"></span></span>
                                    <span x-show="selected.amount" class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-2 py-1"><i class="fas fa-coins me-1"></i> <span x-text="formatCurrency(selected.amount)"></span></span>
                                    <span x-show="selected.priority && selected.priority !== 'normal'"
                                          class="badge rounded-pill px-2 py-1 border"
                                          :class="getPriorityClass(selected.priority)"
                                          x-text="getPriorityLabel(selected.priority)"></span>
                                    <span>Ngày tạo: <span class="fw-bold" x-text="formatDate(selected.created_at)"></span></span>
                                    <span>Người tạo: <span class="fw-bold" x-text="selected.creator.name"></span></span>
                                </div>
                            </div>
                            <div>
                                <span class="badge rounded-pill px-3 py-2 fw-bold" 
                                      :class="{
                                          'bg-warning bg-opacity-25 text-warning': selected.status === 'pending',
                                          'bg-success bg-opacity-25 text-success': selected.status === 'approved',
                                          'bg-danger bg-opacity-25 text-danger': selected.status === 'rejected'
                                      }">
                                      <span x-show="selected.status === 'pending'">Chờ duyệt</span>
                                      <span x-show="selected.status === 'approved'">Đã duyệt</span>
                                      <span x-show="selected.status === 'rejected'">Từ chối</span>
                                </span>
                            </div>
                        </div>

                        <div class="bg-light rounded-4 p-4 mb-4 border" style="min-height: 120px; white-space: pre-wrap;" x-text="selected.content">
                        </div>

                        {{-- Payment Proposal Table --}}
                        <template x-if="selected.category === 'Thanh toán' && selected.metadata">
                            <div class="mb-4">
                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-file-invoice-dollar me-1 text-primary"></i> Chi tiết bảng thanh toán</h6>
                                <div class="table-responsive border rounded-3 bg-white shadow-sm mb-3">
                                    <table class="table mb-0 text-center align-middle" style="min-width: 600px;">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 60px;">TT</th>
                                                <th>Nội dung</th>
                                                <th>Số hóa đơn, chứng từ</th>
                                                <th>Số tiền thanh toán</th>
                                                <th>Ghi chú</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template x-for="(item, idx) in selected.metadata.items" :key="idx">
                                                <tr>
                                                    <td x-text="idx + 1"></td>
                                                    <td class="text-start" x-text="item.content"></td>
                                                    <td x-text="item.invoice_code || '—'"></td>
                                                    <td class="text-end fw-bold text-primary" x-text="formatCurrency(item.amount) + ' VNĐ'"></td>
                                                    <td class="text-start text-muted" x-text="item.note || '—'"></td>
                                                </tr>
                                            </template>
                                            <tr class="table-light fw-bold">
                                                <td colspan="3" class="text-end">Tổng cộng</td>
                                                <td class="text-end text-danger" x-text="formatCurrency(selected.metadata.total_amount) + ' VNĐ'"></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <template x-if="selected.metadata.late_reason">
                                    <div class="alert alert-warning rounded-4 border-0 shadow-sm mt-2">
                                        <strong><i class="fas fa-exclamation-triangle me-1"></i> Lý do thanh toán</strong>
                                        <p class="mb-0 mt-1" x-text="selected.metadata.late_reason"></p>
                                    </div>
                                </template>
                            </div>
                        </template>
                        
                        <template x-if="selected.status === 'rejected' && selected.rejection_reason">
                            <div class="alert alert-danger rounded-4 border-0 shadow-sm mt-3">
                                <strong><i class="fas fa-exclamation-circle me-1"></i> Lý do từ chối chung:</strong>
                                <p class="mb-0 mt-1" x-text="selected.rejection_reason"></p>
                            </div>
                        </template>

                        {{-- Timeline Section --}}
                        <div class="mt-4" x-show="selected.steps && selected.steps.length > 0">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-sitemap me-1 text-primary"></i> Tuyến Phê Duyệt</h6>
                            <div class="d-flex flex-column gap-3 position-relative ps-4 pb-2" 
                                 style="border-left: 2px dashed #dee2e6; margin-left: 12px; max-height: 500px; overflow-y: auto; padding-right: 10px;"
                                 x-effect="if (selected) { 
                                     $el.scrollTop = 0; 
                                     setTimeout(() => { 
                                         let pending = $el.querySelector('.step-pending'); 
                                         if(pending) { 
                                             let target = pending.offsetTop - ($el.offsetHeight / 2) + (pending.offsetHeight / 2);
                                             let start = $el.scrollTop;
                                             let change = target - start;
                                             let duration = 1200; 
                                             let startTime = performance.now();
                                             let animateScroll = function(currentTime) {
                                                 let elapsedTime = currentTime - startTime;
                                                 let progress = Math.min(elapsedTime / duration, 1);
                                                 let ease = progress < 0.5 ? 2 * progress * progress : -1 + (4 - 2 * progress) * progress;
                                                 $el.scrollTop = start + change * ease;
                                                 if (progress < 1) {
                                                     requestAnimationFrame(animateScroll);
                                                 }
                                             };
                                             requestAnimationFrame(animateScroll);
                                         } 
                                     }, 400); 
                                 }">
                                <template x-for="step in selected.steps" :key="step.id">
                                    <div class="position-relative" :class="{'step-pending': step.status === 'pending'}" x-show="!selected.steps.some(s => s.step_level < step.step_level && s.status === 'rejected')">
                                        <div class="position-absolute bg-white rounded-circle border d-flex align-items-center justify-content-center"
                                             style="width: 28px; height: 28px; left: -40px; top: 0;"
                                             :class="{
                                                 'border-success text-success': step.status === 'approved',
                                                 'border-danger text-danger': step.status === 'rejected' && (!step.approvals || !step.approvals.some(a => a.status === 'skipped')),
                                                 'border-secondary text-muted': step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped')),
                                                 'border-primary text-primary': step.status === 'pending'
                                             }">
                                            <i class="fas fa-check small" x-show="step.status === 'approved'"></i>
                                            <i class="fas fa-times small" x-show="step.status === 'rejected' && (!step.approvals || !step.approvals.some(a => a.status === 'skipped'))"></i>
                                            <i class="fas fa-ban small" x-show="step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped'))"></i>
                                            <i class="fas fa-circle" style="font-size: 0.45rem;" x-show="step.status === 'pending'"></i>
                                        </div>
                                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" :style="step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped')) ? 'opacity: 0.7;' : ''">
                                            <div class="card-body p-3 bg-light-50">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="fw-bold text-dark text-uppercase" style="font-size: 0.85rem;">
                                                        <span x-text="step.name ? step.name : 'Tầng ' + step.step_level"></span> 
                                                        <span class="badge bg-white text-secondary border ms-2 fw-normal" x-text="step.approval_type === 'or' ? 'Chỉ cần một người duyệt' : 'Tất cả phải duyệt'"></span>
                                                    </span>
                                                    <span class="badge rounded-pill"
                                                          :class="{
                                                              'bg-success': step.status === 'approved',
                                                              'bg-danger': step.status === 'rejected' && (!step.approvals || !step.approvals.some(a => a.status === 'skipped')),
                                                              'bg-secondary': step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped')),
                                                              'bg-warning text-dark': step.status === 'pending'
                                                          }"
                                                          x-text="step.status === 'approved' ? 'Đã duyệt' : ((step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped'))) ? 'Bỏ qua' : (step.status === 'rejected' ? 'Từ chối' : 'Đang xét duyệt'))"></span>
                                                </div>
                                                <div class="d-flex flex-column gap-2 mt-3">
                                                    <template x-for="approval in step.approvals" :key="approval.id">
                                                        <div class="d-flex flex-column bg-white border rounded-3 px-3 py-2">
                                                            <div class="d-flex align-items-center gap-2">
                                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-secondary" style="width: 28px; height: 28px;">
                                                                    <i class="fas fa-user small"></i>
                                                                </div>
                                                                <span class="fw-bold small text-dark flex-grow-1" x-text="approval.user.name"></span>
                                                                <span class="badge bg-light border text-success" x-show="approval.status === 'approved'"><i class="fas fa-check-circle me-1"></i> Đã duyệt</span>
                                                                <span class="badge bg-light border text-danger" x-show="approval.status === 'rejected'"><i class="fas fa-times-circle me-1"></i> Từ chối</span>
                                                                <span class="badge bg-light border text-muted" x-show="approval.status === 'pending'"><i class="fas fa-clock me-1 text-warning"></i> Chờ duyệt</span>
                                                                <span class="badge bg-light border text-muted" x-show="approval.status === 'skipped'"><i class="fas fa-minus-circle me-1 text-secondary"></i> Bỏ qua</span>
                                                            </div>
                                                            <div class="small bg-light-50 border rounded p-2 mt-2" x-show="approval.comment && approval.status !== 'pending'" style="font-size: 0.8rem;">
                                                                <i class="fas fa-comment-dots text-primary opacity-50 me-1"></i> <span x-text="approval.comment" class="fst-italic text-muted"></span>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>

                                                {{-- Step Attachments Section --}}
                                                <div class="mt-3 border-top pt-3">
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <span class="fw-bold text-dark small"><i class="fas fa-paperclip me-1 text-primary"></i> Tài liệu đính kèm</span>
                                                        @if($canCreate)
                                                        <label class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0 mb-0 d-flex align-items-center" style="cursor:pointer; font-size: 0.75rem;" x-show="selected.status === 'pending' && step.step_level === selected.active_step_level">
                                                            <i class="fas fa-cloud-upload-alt me-1"></i> Tải lên
                                                            <input type="file" multiple class="d-none" @change="uploadFiles($event.target.files, step.id)">
                                                        </label>
                                                        @endif
                                                    </div>

                                                    {{-- File list --}}
                                                    <div x-show="!step.attachment_urls || step.attachment_urls.length === 0" class="border border-dashed rounded-3 p-2 text-center text-muted small">
                                                        <span class="mb-0 opacity-50" style="font-size: 0.8rem;">Chưa có tài liệu đính kèm cho bước này</span>
                                                    </div>

                                                    <div class="row g-2" x-show="step.attachment_urls && step.attachment_urls.length > 0">
                                                        <template x-for="(file, idx) in step.attachment_urls" :key="file.filename">
                                                            <div class="col-12">
                                                                <div class="d-flex align-items-center gap-2 p-2 border rounded-3 bg-white shadow-sm">
                                                                    <i class="fas fa-file text-primary small"></i>
                                                                    <a :href="file.url" target="_blank" class="text-dark text-decoration-none flex-grow-1 text-truncate fw-bold" style="font-size: 0.8rem;" x-text="file.filename"></a>
                                                                    <a :href="file.url" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-2 py-0" title="Xem">
                                                                        <i class="fas fa-eye" style="font-size: 0.7rem;"></i>
                                                                    </a>
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0"
                                                                        title="Ký số PDF này"
                                                                        x-show="file.filename && file.filename.toLowerCase().endsWith('.pdf') && selected.status === 'pending' && step.step_level === selected.active_step_level && selected.can_approve"
                                                                        @click="openSignatureModal(step.id, file)">
                                                                        <i class="fas fa-signature" style="font-size: 0.7rem;"></i> Ký số
                                                                    </button>
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-outline-success rounded-pill px-2 py-0"
                                                                        title="Dán mã QR vào file này"
                                                                        x-show="file.filename && file.filename.toLowerCase().endsWith('.pdf') && selected.status === 'pending' && step.step_level === selected.active_step_level && selected.can_approve"
                                                                        @click="openQrDirectly(file, step.id, idx)">
                                                                        <i class="fas fa-qrcode" style="font-size: 0.7rem;"></i> Dán QR
                                                                    </button>
                                                                    @if($canCreate)
                                                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0" title="Xóa file" x-show="selected.status === 'pending' && step.step_level === selected.active_step_level" @click="deleteFile(file.filename, step.id)">
                                                                        <i class="fas fa-trash-alt" style="font-size: 0.7rem;"></i>
                                                                    </button>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>


                    </div>

                    {{-- Actions for Admin/Director or Delete --}}
                    <div class="p-4 bg-white border-top mt-auto d-flex flex-wrap gap-2">
                        <template x-if="selected.status === 'pending' && selected.can_approve">
                            <form x-ref="actionForm" method="POST" :action="`{{ url('admin/proposals') }}/${selected.id}/status`" class="d-flex flex-wrap gap-2 flex-grow-1">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" x-model="actionStatus">
                                <input type="hidden" name="rejection_reason" x-model="rejectionReason">
                                <input type="hidden" name="comment" x-model="approvalComment">
                                <input type="hidden" name="target_step_id" x-model="currentSignStepId">
                                
                                {{-- Duyệt: chỉ hiện khi user được chỉ định là người duyệt ở bước hiện tại --}}
                                <button type="button" @click="promptApprove()" class="btn btn-tech-primary flex-grow-1 rounded-3 py-2 fw-bold shadow-sm d-flex align-items-center justify-content-center">
                                    <i class="fas fa-check-square me-2"></i> Duyệt
                                </button>
                                
                                {{-- Từ chối: chỉ hiện khi user được chỉ định là người duyệt ở bước hiện tại --}}
                                <button type="button" @click="promptReject()" class="btn btn-outline-danger rounded-3 py-2 px-4 fw-bold bg-white w-100">
                                    Từ chối
                                </button>
                            </form>
                        </template>

                        @if($canDelete)
                        <form method="POST" :action="`{{ url('admin/proposals') }}/${selected.id}`" @submit.prevent="confirmDeleteProposal($event)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-3 py-2 px-3 fw-bold shadow-sm" title="Xóa đề xuất">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Mobile Detail Modal --}}
    <div class="modal fade" id="mobileDetailProposalModal" data-bs-focus="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" style="margin: 1.25rem auto;">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg" style="max-height: 85vh;">
                <div class="modal-header border-0 py-3 bg-light d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-file-invoice me-2 text-primary"></i>Chi tiết Đề xuất</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <template x-if="selected">
                        <div class="d-flex flex-column bg-white h-100">
                            <div class="p-4 overflow-auto" style="max-height: 55vh;">
                                <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
                                    <div>
                                        <h3 class="fw-bold text-dark mb-2" x-text="selected.title"></h3>
                                        <div class="d-flex flex-wrap align-items-center gap-2 text-muted small">
                                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1"><i class="fas fa-tag me-1"></i> <span x-text="selected.category"></span></span>
                                            <span x-show="selected.amount" class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-2 py-1"><i class="fas fa-coins me-1"></i> <span x-text="formatCurrency(selected.amount)"></span></span>
                                            <span x-show="selected.priority && selected.priority !== 'normal'"
                                                  class="badge rounded-pill px-2 py-1 border"
                                                  :class="getPriorityClass(selected.priority)"
                                                  x-text="getPriorityLabel(selected.priority)"></span>
                                            <span>Ngày tạo: <span class="fw-bold" x-text="formatDate(selected.created_at)"></span></span>
                                            <span>Người tạo: <span class="fw-bold" x-text="selected.creator.name"></span></span>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge rounded-pill px-3 py-2 fw-bold" 
                                              :class="{
                                                  'bg-warning bg-opacity-25 text-warning': selected.status === 'pending',
                                                  'bg-success bg-opacity-25 text-success': selected.status === 'approved',
                                                  'bg-danger bg-opacity-25 text-danger': selected.status === 'rejected'
                                              }">
                                              <span x-show="selected.status === 'pending'">Chờ duyệt</span>
                                              <span x-show="selected.status === 'approved'">Đã duyệt</span>
                                              <span x-show="selected.status === 'rejected'">Từ chối</span>
                                        </span>
                                    </div>
                                </div>

                                <div class="bg-light rounded-4 p-4 mb-4 border" style="min-height: 120px; white-space: pre-wrap;" x-text="selected.content">
                                </div>
                                
                                <template x-if="selected.status === 'rejected' && selected.rejection_reason">
                                    <div class="alert alert-danger rounded-4 border-0 shadow-sm mt-3">
                                        <strong><i class="fas fa-exclamation-circle me-1"></i> Lý do từ chối chung:</strong>
                                        <p class="mb-0 mt-1" x-text="selected.rejection_reason"></p>
                                    </div>
                                </template>

                                {{-- Timeline Section --}}
                                <div class="mt-4" x-show="selected.steps && selected.steps.length > 0">
                                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-sitemap me-1 text-primary"></i> Tuyến Phê Duyệt</h6>
                                    <div class="d-flex flex-column gap-3 position-relative ps-4 pb-2" 
                                         style="border-left: 2px dashed #dee2e6; margin-left: 12px; max-height: 350px; overflow-y: auto; padding-right: 10px;">
                                        <template x-for="step in selected.steps" :key="step.id">
                                            <div class="position-relative" :class="{'step-pending': step.status === 'pending'}" x-show="!selected.steps.some(s => s.step_level < step.step_level && s.status === 'rejected')">
                                                <div class="position-absolute bg-white rounded-circle border d-flex align-items-center justify-content-center"
                                                     style="width: 28px; height: 28px; left: -40px; top: 0;"
                                                     :class="{
                                                         'border-success text-success': step.status === 'approved',
                                                         'border-danger text-danger': step.status === 'rejected' && (!step.approvals || !step.approvals.some(a => a.status === 'skipped')),
                                                         'border-secondary text-muted': step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped')),
                                                         'border-primary text-primary': step.status === 'pending'
                                                     }">
                                                    <i class="fas fa-check small" x-show="step.status === 'approved'"></i>
                                                    <i class="fas fa-times small" x-show="step.status === 'rejected' && (!step.approvals || !step.approvals.some(a => a.status === 'skipped'))"></i>
                                                    <i class="fas fa-ban small" x-show="step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped'))"></i>
                                                    <i class="fas fa-circle" style="font-size: 0.45rem;" x-show="step.status === 'pending'"></i>
                                                </div>
                                                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" :style="step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped')) ? 'opacity: 0.7;' : ''">
                                                    <div class="card-body p-3 bg-light-50">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <span class="fw-bold text-dark text-uppercase" style="font-size: 0.85rem;">
                                                                <span x-text="step.name ? step.name : 'Tầng ' + step.step_level"></span> 
                                                                <span class="badge bg-white text-secondary border ms-2 fw-normal" x-text="step.approval_type === 'or' ? 'Chỉ cần một người duyệt' : 'Tất cả phải duyệt'"></span>
                                                            </span>
                                                            <span class="badge rounded-pill"
                                                                  :class="{
                                                                      'bg-success': step.status === 'approved',
                                                                      'bg-danger': step.status === 'rejected' && (!step.approvals || !step.approvals.some(a => a.status === 'skipped')),
                                                                      'bg-secondary': step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped')),
                                                                      'bg-warning text-dark': step.status === 'pending'
                                                                  }"
                                                                  x-text="step.status === 'approved' ? 'Đã duyệt' : ((step.status === 'skipped' || (step.approvals && step.approvals.some(a => a.status === 'skipped'))) ? 'Bỏ qua' : (step.status === 'rejected' ? 'Từ chối' : 'Đang xét duyệt'))"></span>
                                                        </div>
                                                        <div class="d-flex flex-column gap-2 mt-3">
                                                            <template x-for="approval in step.approvals" :key="approval.id">
                                                                <div class="d-flex flex-column bg-white border rounded-3 px-3 py-2">
                                                                    <div class="d-flex align-items-center gap-2">
                                                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-secondary" style="width: 28px; height: 28px;">
                                                                            <i class="fas fa-user small"></i>
                                                                        </div>
                                                                        <span class="fw-bold small text-dark flex-grow-1" x-text="approval.user.name"></span>
                                                                        <span class="badge bg-light border text-success" x-show="approval.status === 'approved'"><i class="fas fa-check-circle me-1"></i> Đã duyệt</span>
                                                                        <span class="badge bg-light border text-danger" x-show="approval.status === 'rejected'"><i class="fas fa-times-circle me-1"></i> Từ chối</span>
                                                                        <span class="badge bg-light border text-muted" x-show="approval.status === 'pending'"><i class="fas fa-clock me-1 text-warning"></i> Chờ duyệt</span>
                                                                        <span class="badge bg-light border text-muted" x-show="approval.status === 'skipped'"><i class="fas fa-minus-circle me-1 text-secondary"></i> Bỏ qua</span>
                                                                    </div>
                                                                    <div class="small bg-light-50 border rounded p-2 mt-2" x-show="approval.comment && approval.status !== 'pending'" style="font-size: 0.8rem;">
                                                                        <i class="fas fa-comment-dots text-primary opacity-50 me-1"></i> <span x-text="approval.comment" class="fst-italic text-muted"></span>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </div>

                                                        {{-- Step Attachments Section --}}
                                                        <div class="mt-3 border-top pt-3">
                                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                                <span class="fw-bold text-dark small"><i class="fas fa-paperclip me-1 text-primary"></i> Tài liệu đính kèm</span>
                                                                @if($canCreate)
                                                                <label class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0 mb-0 d-flex align-items-center" style="cursor:pointer; font-size: 0.75rem;" x-show="selected.status === 'pending' && step.step_level === selected.active_step_level">
                                                                    <i class="fas fa-cloud-upload-alt me-1"></i> Tải lên
                                                                    <input type="file" multiple class="d-none" @change="uploadFiles($event.target.files, step.id)">
                                                                </label>
                                                                @endif
                                                            </div>

                                                            {{-- File list --}}
                                                            <div x-show="!step.attachment_urls || step.attachment_urls.length === 0" class="border border-dashed rounded-3 p-2 text-center text-muted small">
                                                                <span class="mb-0 opacity-50" style="font-size: 0.8rem;">Chưa có tài liệu đính kèm cho bước này</span>
                                                            </div>

                                                            <div class="row g-2" x-show="step.attachment_urls && step.attachment_urls.length > 0">
                                                                <template x-for="(file, idx) in step.attachment_urls" :key="file.filename">
                                                                    <div class="col-12">
                                                                        <div class="d-flex align-items-center gap-2 p-2 border rounded-3 bg-white shadow-sm">
                                                                            <i class="fas fa-file text-primary small"></i>
                                                                            <a :href="file.url" target="_blank" class="text-dark text-decoration-none flex-grow-1 text-truncate fw-bold" style="font-size: 0.8rem;" x-text="file.filename"></a>
                                                                            <a :href="file.url" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-2 py-0" title="Xem">
                                                                                <i class="fas fa-eye" style="font-size: 0.7rem;"></i>
                                                                            </a>
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0"
                                                                                title="Ký số PDF này"
                                                                                x-show="file.filename && file.filename.toLowerCase().endsWith('.pdf') && selected.status === 'pending' && step.step_level === selected.active_step_level && selected.can_approve"
                                                                                @click="openSignatureModal(step.id, file)">
                                                                                <i class="fas fa-signature" style="font-size: 0.7rem;"></i> Ký số
                                                                            </button>
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-outline-success rounded-pill px-2 py-0"
                                                                                title="Dán mã QR vào file này"
                                                                                x-show="file.filename && file.filename.toLowerCase().endsWith('.pdf') && selected.status === 'pending' && step.step_level === selected.active_step_level && selected.can_approve"
                                                                                @click="openQrDirectly(file, step.id, idx)">
                                                                                <i class="fas fa-qrcode" style="font-size: 0.7rem;"></i> Dán QR
                                                                            </button>
                                                                            @if($canCreate)
                                                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0" title="Xóa file" x-show="selected.status === 'pending' && step.step_level === selected.active_step_level" @click="deleteFile(file.filename, step.id)">
                                                                                <i class="fas fa-trash-alt" style="font-size: 0.7rem;"></i>
                                                                            </button>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="p-4 bg-white border-top mt-auto d-flex flex-wrap gap-2">
                                <template x-if="selected.status === 'pending' && selected.can_approve">
                                    <form method="POST" :action="`{{ url('admin/proposals') }}/${selected.id}/status`" class="d-flex flex-wrap gap-2 flex-grow-1">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" x-model="actionStatus">
                                        <input type="hidden" name="rejection_reason" x-model="rejectionReason">
                                        <input type="hidden" name="comment" x-model="approvalComment">
                                        <input type="hidden" name="target_step_id" x-model="currentSignStepId">
                                        
                                        <button type="button" @click="promptApprove()" class="btn btn-tech-primary flex-grow-1 rounded-3 py-2 fw-bold shadow-sm d-flex align-items-center justify-content-center">
                                            <i class="fas fa-check-square me-2"></i> Duyệt
                                        </button>
                                        
                                        <button type="button" @click="promptReject()" class="btn btn-outline-danger rounded-3 py-2 px-4 fw-bold bg-white w-100">
                                            Từ chối
                                        </button>
                                    </form>
                                </template>

                                @if($canDelete)
                                <form method="POST" :action="`{{ url('admin/proposals') }}/${selected.id}`" @submit.prevent="confirmDeleteProposal($event)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger rounded-3 py-2 px-3 fw-bold shadow-sm" title="Xóa đề xuất">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
