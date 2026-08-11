@include('admin.proposals.partials.modal-signature')

</div> {{-- Close the x-data row div --}}

@include('admin.proposals.partials.modal-qr')

@include('admin.proposals.partials.modal-create')



@section('scripts')
    {{-- QR Embed sessionStorage logic xử lý phía JS sau khi ký số --}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        if (typeof pdfjsLib !== 'undefined') {
            // Use Blob URL to load the worker from CDN to avoid cross-origin Web Worker restrictions
            const workerUrl = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
            const blob = new Blob([`importScripts('${workerUrl}');`], {
                type: 'application/javascript'
            });
            pdfjsLib.GlobalWorkerOptions.workerPort = new Worker(URL.createObjectURL(blob));
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script>
        const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const currentUserId = {{ auth()->id() }};

        // ─── Shared priority helpers ───
        window.PRIORITY_OPTIONS = @json(\App\Enums\ProposalPriority::jsOptions());
        window.getPriorityLabel = function(priority) {
            const opt = window.PRIORITY_OPTIONS.find(o => o.value === priority);
            return opt ? opt.label : '➡ Bình thường';
        };
        window.getPriorityClass = function(priority) {
            const map = {
                'very_high': 'bg-danger bg-opacity-10 text-danger border-danger',
                'high': 'bg-danger bg-opacity-10 text-danger border-danger',
                'normal': 'bg-primary bg-opacity-10 text-primary border-primary',
                'low': 'bg-info bg-opacity-10 text-info border-info',
                'very_low': 'bg-light text-muted border-secondary',
            };
            // Fallback or specific numeric handling if user meant 1-5 string values
            if (['1', '2', '3', '4', '5'].includes(priority)) {
                return 'bg-danger bg-opacity-10 text-danger border-danger';
            }
            return map[priority] || 'bg-secondary text-white';
        };

        function proposalManager() {
            return {
                title: '',
                proposals: @json($proposals),
                filter: 'all',
                searchQuery: '',
                selected: null,
                actionStatus: '',
                rejectionReason: '',
                approvalComment: '',
                uploading: false,
                currentSignStepId: null,
                renderType: 2,

                // PDF & Signature state
                pdfUrl: '',
                pdfCurrentPage: 1,
                pdfTotalPages: 0,
                canvasScale: 1.5,
                boxX: 0,
                boxY: 0,
                dragOffsetX: 0,
                dragOffsetY: 0,

                init() {
                    const urlParams = new URLSearchParams(window.location.search);
                    const proposalId = urlParams.get('proposal_id');

                    if (this.proposals.length > 0) {
                        if (proposalId) {
                            const specific = this.proposals.find(p => p.id == proposalId);
                            if (specific) {
                                this.selected = specific;
                                // Expand the sidebar submenu if it's not already
                                const sidebarSubmenu = document.getElementById('approvalSubmenu');
                                if (sidebarSubmenu && !sidebarSubmenu.classList.contains('show')) {
                                    new bootstrap.Collapse(sidebarSubmenu, { toggle: false }).show();
                                }
                                return;
                            }
                        }
                        const pending = this.proposals.find(p => p.status === 'pending');
                        this.selected = pending || this.proposals[0];
                    }
                },

                get filteredProposals() {
                    let result = this.proposals;

                    if (this.filter !== 'all') {
                        if (this.filter === 'approved') {
                            result = result.filter(p => {
                                // Nếu đề xuất đã duyệt hoàn toàn ở trạng thái chung -> OK
                                if (p.status === 'approved') return true;

                                // Hoặc nếu đề xuất đang pending nhưng chính user này đã duyệt ở bước bất kỳ của nó
                                if (p.status === 'pending' && p.steps) {
                                    return p.steps.some(step => 
                                        step.approvals && step.approvals.some(appr => 
                                            appr.user_id == currentUserId && appr.status === 'approved'
                                        )
                                    );
                                }
                                return false;
                            });
                        } else if (this.filter === 'pending') {
                            result = result.filter(p => {
                                // Trạng thái chung phải là pending
                                if (p.status !== 'pending') return false;

                                // Nếu user hiện tại là người tạo đề xuất -> Hiện ở Chờ duyệt của họ cho tới khi xong
                                if (p.user_id == currentUserId) return true;

                                // Hoặc nếu user này có bước duyệt đang ở trạng thái pending trong đề xuất
                                if (p.steps) {
                                    return p.steps.some(step => 
                                        step.approvals && step.approvals.some(appr => 
                                            appr.user_id == currentUserId && appr.status === 'pending'
                                        )
                                    );
                                }
                                return false;
                            });
                        } else {
                            result = result.filter(p => p.status === this.filter);
                        }
                    }

                    if (this.searchQuery.trim() !== '') {
                        const q = this.searchQuery.toLowerCase();
                        result = result.filter(p => {
                            const titleMatch = p.title && p.title.toLowerCase().includes(q);
                            const creatorMatch = p.creator && p.creator.name && p.creator.name.toLowerCase()
                                .includes(q);
                            return titleMatch || creatorMatch;
                        });
                    }

                    return result;
                },

                searchProposals() {
                    // Just for triggering x-model debounce, actual filtering is in the getter
                },

                selectProposal(p) {
                    this.selected = p;
                    if (window.innerWidth < 992) {
                        const modalEl = document.getElementById('mobileDetailProposalModal');
                        if (modalEl) {
                            const modal = new bootstrap.Modal(modalEl, { focus: false });
                            modal.show();
                        }
                    }
                },

                formatDate(autoString) {
                    if (!autoString) return '';
                    const date = new Date(autoString);
                    return date.toISOString().split('T')[0];
                },

                formatCurrency(amount) {
                    if (!amount) return '';
                    return Number(amount).toLocaleString('vi-VN') + ' VNĐ';
                },

                getPriorityLabel(priority) {
                    return window.getPriorityLabel(priority);
                },
                getPriorityClass(priority) {
                    return window.getPriorityClass(priority);
                },

                confirmDeleteProposal(e) {
                    Swal.fire({
                        title: 'Xóa đề xuất này?',
                        text: 'Bạn có chắc chắn muốn xóa đề xuất này? Trạng thái hiện tại và các bình luận sẽ bị vĩnh viễn xóa.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#858796',
                        confirmButtonText: 'Vâng, xóa nó!',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            e.target.submit();
                        }
                    });
                },

                submitAction(status) {
                    this.actionStatus = status;
                    setTimeout(() => {
                        const form = document.querySelector('form[action*="/status"]');
                        if (form) {
                            form.submit();
                        } else if (this.$refs.actionForm) {
                            this.$refs.actionForm.submit();
                        }
                    }, 50);
                },

                promptReject() {
                    Swal.fire({
                        title: 'Từ chối đề xuất',
                        input: 'textarea',
                        inputLabel: 'Nhập lý do từ chối (bắt buộc)',
                        inputPlaceholder: 'Không hợp lệ...',
                        showCancelButton: true,
                        confirmButtonText: 'Xác nhận từ chối',
                        cancelButtonText: 'Hủy',
                        confirmButtonColor: '#dc3545',
                        keydownListenerCapture: true,
                        inputValidator: (value) => {
                            if (!value) {
                                return 'Bạn phải nhập lý do từ chối!'
                            }
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.rejectionReason = result.value;
                            this.submitAction('rejected');
                        }
                    });
                },

                promptApprove() {
                    Swal.fire({
                        title: 'Phê duyệt đề xuất',
                        input: 'textarea',
                        inputLabel: 'Nhập lý do/ý kiến phê duyệt (bắt buộc)',
                        inputPlaceholder: 'Đồng ý duyệt, đề nghị triển khai...',
                        showCancelButton: true,
                        confirmButtonText: 'Xác nhận duyệt',
                        cancelButtonText: 'Hủy',
                        confirmButtonColor: '#ffbc14',
                        keydownListenerCapture: true,
                        inputValidator: (value) => {
                            if (!value) {
                                return 'Bạn phải nhập lý do/ý kiến phê duyệt!'
                            }
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.approvalComment = result.value;
                            this.submitAction('approved');
                        }
                    });
                },

                async openSignatureModal(passedStepId = null, passedPdfFile = null) {
                    if (!this.selected) return;

                    let pdfFile = passedPdfFile || null;
                    let stepId = passedStepId || null;

                    // Nếu không được truyền cụ thể → fallback tìm PDF từ step đang pending
                    if (!pdfFile || !stepId) {
                        if (this.selected.steps && this.selected.steps.length > 0) {
                            const activeStep = this.selected.steps.find(s => s.status === 'pending');
                            if (activeStep) {
                                const foundPdf = activeStep.attachment_urls?.find(f => f.filename.toLowerCase()
                                    .endsWith('.pdf'));
                                if (foundPdf) {
                                    pdfFile = foundPdf;
                                    stepId = activeStep.id;
                                }
                            }
                        }
                    }

                    if (!pdfFile) {
                        Swal.fire('Lỗi', 'Không có file PDF nào để ký.', 'error');
                        return;
                    }

                    this.pdfUrl = pdfFile.url;
                    this.currentSignStepId = stepId;
                    this.pdfCurrentPage = 1;
                    this.pdfTotalPages = 0;

                    const modal = new bootstrap.Modal(document.getElementById('signaturePositionModal'), { focus: false });
                    modal.show();

                    if (!window._globalPdfDoc || window._globalPdfDoc.url !== this.pdfUrl) {
                        Swal.fire({
                            title: 'Đang tải PDF...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading()
                            }
                        });
                        try {
                            // Fetch manually to ensure auth headers/cookies are sent
                            const pdfRes = await fetch(this.pdfUrl, {
                                headers: {
                                    'Accept': 'application/pdf'
                                }
                            });

                            if (!pdfRes.ok) throw new Error("Failed to fetch PDF");

                            const pdfBlob = await pdfRes.blob();
                            const pdfArrayBuffer = await pdfBlob.arrayBuffer();

                            const loadingTask = pdfjsLib.getDocument({
                                data: new Uint8Array(pdfArrayBuffer)
                            });
                            window._globalPdfDoc = await loadingTask.promise;
                            window._globalPdfDoc.url = this.pdfUrl; // Store to avoid redownloading
                            this.pdfTotalPages = window._globalPdfDoc.numPages;

                            this.$nextTick(async () => {
                                await this.drawPage(this.pdfCurrentPage);
                                Swal.close();
                            });
                        } catch (e) {
                            console.error("PDF Load Error:", e);
                            Swal.close();
                            Swal.fire('Lỗi', 'Không thể xem trước do định dạng PDF hoặc lỗi tải xuống.', 'error');
                        }
                    } else {
                        this.pdfTotalPages = window._globalPdfDoc.numPages;
                        this.$nextTick(async () => {
                            await this.drawPage(this.pdfCurrentPage);
                        });
                    }
                },

                async drawPage(pageNum) {
                    if (!window._globalPdfDoc) return;
                    const page = await window._globalPdfDoc.getPage(pageNum);
                    const viewport = page.getViewport({
                        scale: this.canvasScale
                    });

                    // Use document.getElementById as a fallback if $refs hasn't mounted in the modal yet
                    const canvas = this.$refs.pdfCanvas || document.getElementById('pdf-render-canvas');
                    if (!canvas) {
                        console.error("Canvas element not found!");
                        return;
                    }

                    const context = canvas.getContext('2d');
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;

                    const renderContext = {
                        canvasContext: context,
                        viewport: viewport
                    };

                    await page.render(renderContext).promise;

                    // Center box initially or retain previous
                    if (this.boxX === 0 && this.boxY === 0) {
                        const stampW = 200 * this.canvasScale;
                        const stampH = 70 * this.canvasScale;
                        const padding = 20 * this.canvasScale; // 20px padding from the edge

                        this.boxX = Math.max(0, canvas.width - stampW - padding);
                        this.boxY = Math.max(0, canvas.height - stampH - padding);
                    }
                },

                async prevPage() {
                    if (this.pdfCurrentPage > 1) {
                        this.pdfCurrentPage--;
                        await this.drawPage(this.pdfCurrentPage);
                    }
                },

                async nextPage() {
                    if (this.pdfCurrentPage < this.pdfTotalPages) {
                        this.pdfCurrentPage++;
                        await this.drawPage(this.pdfCurrentPage);
                    }
                },

                startDrag(e) {
                    e.preventDefault();
                    const isTouch = e.type === 'touchstart';
                    const clientX = isTouch ? e.touches[0].clientX : e.clientX;
                    const clientY = isTouch ? e.touches[0].clientY : e.clientY;

                    this.dragOffsetX = clientX - this.boxX;
                    this.dragOffsetY = clientY - this.boxY;

                    // Store bounded functions in 'this' to remove them later
                    this.boundMoveHandler = (moveEvent) => this.doDrag(moveEvent);
                    this.boundUpHandler = (upEvent) => this.endDrag(upEvent, isTouch);

                    document.addEventListener(isTouch ? 'touchmove' : 'mousemove', this.boundMoveHandler, {
                        passive: false
                    });
                    document.addEventListener(isTouch ? 'touchend' : 'mouseup', this.boundUpHandler);
                },

                endDrag(e, isTouch) {
                    document.removeEventListener(isTouch ? 'touchmove' : 'mousemove', this.boundMoveHandler);
                    document.removeEventListener(isTouch ? 'touchend' : 'mouseup', this.boundUpHandler);
                },
                doDrag(e) {
                    e.preventDefault();
                    const isTouch = !!e.touches && e.touches.length > 0;
                    const clientX = isTouch ? e.touches[0].clientX : e.clientX;
                    const clientY = isTouch ? e.touches[0].clientY : e.clientY;

                    let newX = clientX - this.dragOffsetX;
                    let newY = clientY - this.dragOffsetY;

                    const canvas = document.getElementById('pdf-render-canvas');
                    if (!canvas) return;

                    const w = 200 * this.canvasScale;
                    const h = 70 * this.canvasScale;

                    this.boxX = Math.max(0, Math.min(newX, canvas.width - w));
                    this.boxY = Math.max(0, Math.min(newY, canvas.height - h));
                },

                async handleMySignWithPosition() {
                    if (!this.selected) return;

                    // Lấy vị trí stamp — đảm bảo có giá trị hợp lệ
                    let bX = this.boxX;
                    let bY = this.boxY;

                    // Nếu stamp chưa được center (drawPage chưa chạy xong), lấy từ DOM
                    if (bX === 0 && bY === 0) {
                        const canvas = document.getElementById('pdf-render-canvas');
                        const stamp = document.getElementById('signature-stamp');
                        if (canvas && stamp) {
                            const canvasRect = canvas.getBoundingClientRect();
                            const stampRect = stamp.getBoundingClientRect();
                            bX = stampRect.left - canvasRect.left;
                            bY = stampRect.top - canvasRect.top;
                        }
                    }

                    const ptX = Math.round(bX / this.canvasScale);
                    const ptY = Math.round(bY / this.canvasScale);

                    // DEBUG — xem tọa độ thực tế gửi lên
                    console.log('[MySign] boxX:', this.boxX, 'boxY:', this.boxY, '→ ptX:', ptX, 'ptY:', ptY, 'page:',
                        this.pdfCurrentPage);

                    // Đóng modal chọn vị trí
                    const posModalEl = document.getElementById('signaturePositionModal');
                    const posModal = bootstrap.Modal.getInstance(posModalEl);
                    if (posModal) posModal.hide();

                    // ── Bước 1: Upload + gửi yêu cầu ký ────────────────────────────
                    Swal.fire({
                        title: '<i class="fas fa-cloud-upload-alt me-2 text-primary"></i> Đang gửi file lên MySign...',
                        html: 'Hệ thống đang upload tài liệu và gửi yêu cầu ký số đến Viettel MySign...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => Swal.showLoading()
                    });

                    let signData;
                    try {
                        const r1 = await fetch(`/admin/proposals/${this.selected.id}/mysign-sign`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': CSRF,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                page: this.pdfCurrentPage,
                                x: ptX,
                                y: ptY,
                                pageHeight: Math.round(this.$refs.pdfCanvas.height / this.canvasScale),
                                step_id: this.currentSignStepId,
                                renderType: this.renderType,
                                filename: this.pdfUrl // Pass the URL, backend parses the filename
                            })
                        });
                        signData = await r1.json();
                    } catch (e) {

                        return Swal.fire('Lỗi kết nối', 'Không thể kết nối đến máy chủ.', 'error');
                    }

                    if (!signData.success) {
                        return Swal.fire('Lỗi ký số', signData.message || 'Upload/sign thất bại.', 'error');
                    }

                    // ── Bước 2: Polling chờ điện thoại xác nhận ────────────────────
                    let elapsed = 0;
                    const maxWait = 120; // 2 phút
                    const interval = 3; // poll mỗi 3 giây

                    const pollTimer = setInterval(async () => {
                        elapsed += interval;

                        // Cập nhật UI đếm giây
                        const remaining = maxWait - elapsed;
                        if (remaining >= 0) {
                            Swal.update({
                                title: '<i class="fas fa-mobile-alt me-2 text-warning"></i> Chờ xác nhận trên điện thoại',
                                html: `
                                <p class="mb-3 text-muted">Vui lòng mở <strong>ứng dụng Viettel MySign</strong> trên điện thoại và xác nhận yêu cầu ký số.</p>
                                <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                    <div class="spinner-border spinner-border-sm text-warning" role="status"></div>
                                    <span class="fw-bold text-warning">Đang chờ xác nhận...</span>
                                </div>
                                <p class="small text-muted mb-0">Hết hạn sau <strong>${remaining}s</strong></p>`,
                                showConfirmButton: false,
                                allowOutsideClick: false,
                            });
                        }

                        // Timeout
                        if (elapsed >= maxWait) {
                            clearInterval(pollTimer);
                            return Swal.fire('Hết thời gian',
                                'Không nhận được xác nhận từ điện thoại sau 2 phút. Vui lòng thử lại.',
                                'warning');
                        }

                        // Gọi poll API
                        let pollData;
                        try {
                            const params = new URLSearchParams({
                                transaction_id: signData.transaction_id,
                                file_id: signData.file_id,
                                pdf_filename: signData.pdf_filename,
                                pdf_index: signData.pdf_index,
                                step_id: this.currentSignStepId
                            });
                            const r2 = await fetch(
                                `/admin/proposals/${this.selected.id}/mysign-poll?${params}`, {
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': CSRF
                                    }
                                });
                            pollData = await r2.json();
                        } catch (e) {
                            return;
                        } // network error: thử lại poll sau

                        if (pollData.status === 'pending') {
                            return; // Tiếp tục chờ
                        }

                        clearInterval(pollTimer);

                        if (pollData.status === 'done') {
                            // ── Ký thành công → lưu sessionStorage để mở QR sau reload ──
                            sessionStorage.setItem('pendingQrEmbed', JSON.stringify({
                                proposalId: this.selected.id,
                                stepId: this.currentSignStepId
                            }));
                            await Swal.fire({
                                icon: 'success',
                                title: 'Ký số thành công!',
                                html: `<p>Tài liệu đã được ký và lưu thành công.</p>
                                   <p class="small text-muted">Đang tải lại trang...</p>`,
                                timer: 2500,
                                showConfirmButton: false,
                                allowOutsideClick: false
                            });
                            window.location.reload();
                        } else {
                            Swal.fire('Ký số thất bại', pollData.message ||
                                'Giao dịch bị từ chối hoặc lỗi.', 'error');
                        }
                    }, interval * 1000);

                    // Hiện ngay lần đầu trước khi interval chạy
                    Swal.fire({
                        title: '<i class="fas fa-mobile-alt me-2 text-warning"></i> Chờ xác nhận trên điện thoại',
                        html: `
                        <p class="mb-3 text-muted">Vui lòng mở <strong>ứng dụng Viettel MySign</strong> trên điện thoại và xác nhận yêu cầu ký số.</p>
                        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                            <div class="spinner-border spinner-border-sm text-warning" role="status"></div>
                            <span class="fw-bold text-warning">Đang chờ xác nhận...</span>
                        </div>
                        <p class="small text-muted mb-0">Hết hạn sau <strong>${maxWait}s</strong></p>`,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                    });
                },

                async uploadFiles(files, stepId) {
                    if (!this.selected || !files.length || !stepId) return;

                    this.uploading = true;
                    const formData = new FormData();
                    for (const f of files) formData.append('files[]', f);
                    formData.append('_token', CSRF);

                    try {
                        const res = await fetch(`/admin/proposals/steps/${stepId}/upload-file`, {
                            method: 'POST',
                            body: formData,
                        });
                        const data = await res.json();
                        if (data.success) {
                            const stepIndex = this.selected.steps.findIndex(s => s.id === stepId);
                            if (stepIndex !== -1) {
                                this.selected.steps[stepIndex].attachment_urls = data.attachment_urls;
                            }

                            const idx = this.proposals.findIndex(p => p.id === this.selected.id);
                            if (idx !== -1) {
                                const listStepIndex = this.proposals[idx].steps.findIndex(s => s.id === stepId);
                                if (listStepIndex !== -1) {
                                    this.proposals[idx].steps[listStepIndex].attachment_urls = data.attachment_urls;
                                }
                            }
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'Tải file lên thành công!',
                                showConfirmButton: false,
                                timer: 2500
                            });
                        } else {
                            throw new Error('Upload failed');
                        }
                    } catch (e) {
                        Swal.fire('Lỗi', 'Không thể tải file lên. Vui lòng thử lại.', 'error');
                    } finally {
                        this.uploading = false;
                    }
                },

                async deleteFile(filename, stepId) {
                    if (!this.selected || !stepId) return;
                    const confirmed = await Swal.fire({
                        title: 'Xóa file?',
                        text: `Bạn có chắc muốn xóa: ${filename}?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'Xóa',
                        cancelButtonText: 'Hủy'
                    });
                    if (!confirmed.isConfirmed) return;

                    try {
                        const res = await fetch(`/admin/proposals/steps/${stepId}/delete-file`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': CSRF,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                filename
                            })
                        });
                        const data = await res.json();
                        if (data.success) {
                            const stepIndex = this.selected.steps.findIndex(s => s.id === stepId);
                            if (stepIndex !== -1) {
                                this.selected.steps[stepIndex].attachment_urls = this.selected.steps[stepIndex]
                                    .attachment_urls.filter(f => f.filename !== filename);
                            }

                            const idx = this.proposals.findIndex(p => p.id === this.selected.id);
                            if (idx !== -1) {
                                const listStepIndex = this.proposals[idx].steps.findIndex(s => s.id === stepId);
                                if (listStepIndex !== -1) {
                                    this.proposals[idx].steps[listStepIndex].attachment_urls = this.selected.steps[
                                        stepIndex].attachment_urls;
                                }
                            }
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'Đã xóa file.',
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    } catch (e) {
                        Swal.fire('Lỗi', 'Không thể xóa file.', 'error');
                    }
                },

                // Mở QR embed modal trực tiếp với file đã có
                openQrDirectly(file, stepId, fileIdx) {
                    if (!this.selected) return;
                    window._alpinePM = this;
                    window.openQrEmbedModal(
                        this.selected.id,
                        file.url,
                        file.filename,
                        fileIdx,
                        null,
                        null,
                        stepId
                    );
                },

                // Mở QR embed modal cho PDF của step đang pending
                openQrForActiveStep() {
                    if (!this.selected) return;
                    let pdfFile = null;
                    let stepId = null;
                    let activeStep = null;

                    if (this.selected.steps && this.selected.steps.length > 0) {
                        activeStep = this.selected.steps.find(s => s.status === 'pending') || null;
                        if (activeStep) {
                            const files = activeStep.attachment_urls || [];
                            const pdfs = files.filter(f => f.filename && f.filename.toLowerCase().endsWith('.pdf'));
                            if (pdfs.length > 0) {
                                pdfFile = pdfs[pdfs.length - 1];
                                stepId = activeStep.id;
                            }
                        }
                    }

                    if (!pdfFile) {
                        Swal.fire('Không có file PDF', 'Không tìm thấy file PDF để dán QR trong bước đang chờ duyệt.',
                            'warning');
                        return;
                    }

                    const fileIdx = (activeStep.attachment_urls || []).lastIndexOf(pdfFile);
                    this.openQrDirectly(pdfFile, stepId, fileIdx);
                }
            }
        }

        function proposalForm() {
            return {
                category: '', // Set default category to trigger showing the ship block
                customCategory: '',
                amount: '',
                rawAmount: '',
                steps: [{
                    id: Date.now(),
                    type: 'or',
                    approvers: [],
                    name: ''
                }],
                allUsers: @json($users ?? []),
                processesData: @json($processes ?? []),
                priorityOptions: window.PRIORITY_OPTIONS,
                paymentItems: [
                    { content: '', invoice_code: '', amount: 0, note: '' }
                ],
                paymentLateReason: '',
                get paymentTotalAmount() {
                    let total = 0;
                    this.paymentItems.forEach(item => {
                        total += parseInt(item.amount) || 0;
                    });
                    
                    // Sync with main amount field if category is 'Thanh toán'
                    if (this.category === 'Thanh toán') {
                        this.rawAmount = total;
                        this.amount = Number(total).toLocaleString('vi-VN');
                    }
                    return total;
                },
                addPaymentItem() {
                    this.paymentItems.push({ content: '', invoice_code: '', amount: 0, note: '' });
                },
                removePaymentItem(idx) {
                    if (this.paymentItems.length > 1) {
                        this.paymentItems.splice(idx, 1);
                    } else {
                        this.paymentItems = [{ content: '', invoice_code: '', amount: 0, note: '' }];
                    }
                },
                formatCurrencyValue(val) {
                    if (!val) return '0';
                    return Number(val).toLocaleString('vi-VN');
                },
                updateItemAmount(idx, rawVal) {
                    let cleanVal = rawVal.replace(/\D/g, '');
                    this.paymentItems[idx].amount = cleanVal ? parseInt(cleanVal) : 0;
                },

                formatInputAmount(e) {
                    // Remove non-digit characters
                    let val = e.target.value.replace(/\D/g, '');
                    this.rawAmount = val;

                    // Add commas
                    if (val) {
                        this.amount = Number(val).toLocaleString('vi-VN');
                    } else {
                        this.amount = '';
                    }
                },

                addStep() {
                    this.steps.push({
                        id: Date.now() + Math.random(),
                        type: 'or',
                        approvers: [],
                        name: ''
                    });
                },
                removeStep(idx) {
                    this.steps.splice(idx, 1);
                },

                loadProcessSteps(processId) {
                    if (!processId) {
                        this.steps = [{
                            type: 'or',
                            approvers: []
                        }]; // Reset to default
                        this.reInitTomSelects();
                        return;
                    }

                    const process = this.processesData.find(p => p.id == processId);
                    if (!process || !process.steps) return;

                    let newSteps = [];
                    let amountSum = 0;
                    // Sort steps by order_index just to be sure
                    const sortedSteps = process.steps.sort((a, b) => a.order_index - b.order_index);

                    sortedSteps.forEach(pStep => {
                        if (pStep.amount) {
                            amountSum += parseFloat(pStep.amount) || 0;
                        }
                        // For each step in the process, find items that require approval
                        const approvalItems = pStep.items.filter(item => item.requires_approval);

                        if (approvalItems.length > 0) {
                            approvalItems.forEach(item => {
                                let stepData = {
                                    id: Date.now() + Math.random(),
                                    type: item.require_all_approvers ? 'and' : 'or',
                                    approvers: item.approvers || [],
                                    name: `${pStep.title} - ${item.content}`
                                };
                                newSteps.push(stepData);
                            });
                        }
                    });

                    //set Proposed amount
                    this.setAmount(amountSum);

                    if (newSteps.length > 0) {
                        this.steps = newSteps;
                    } else {
                        this.steps = [{
                            id: Date.now(),
                            type: 'or',
                            approvers: [],
                            name: ''
                        }]; // Fallback if no specific approval steps defined
                    }

                    this.reInitTomSelects();
                },

                reInitTomSelects() {
                    // Alpine needs a tick to render new step markup before we init tom-selects
                    this.$nextTick(() => {
                        // Re-evaluating x-init will happen naturally, but we may need to force a reset if elements persist.
                        // Fortunately, Alpine + x-for with key repopulation usually handles DOM recreation which triggers x-init again.
                    });
                },

                setAmount(value) {
                    this.rawAmount = value.toString();
                    this.amount = Number(value).toLocaleString('vi-VN');
                },
            };
        }
    </script>

    {{-- PDF-LIB for client-side QR embedding --}}
    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
    <script>
        (function() {
            // ── State
            let _pdfBytes = null,
                _pdfDoc = null,
                _qrImgData = null;
            let _pdfFilename = null,
                _pdfIndex = -1,
                _proposalId = null;
            let _currentPage = 1,
                _totalPages = 1;
            const _scale = 1.5;
            let _qrSize = 100;
            let _stampLeft = 20,
                _stampTop = 20;
            let _isDragging = false,
                _dragStartX = 0,
                _dragStartY = 0;

            const canvas = document.getElementById('qr-pdf-canvas');
            const stamp = document.getElementById('qr-stamp');
            const stampImg = document.getElementById('qr-stamp-img');
            const slider = document.getElementById('qrSizeSlider');
            const sliderLbl = document.getElementById('qrSizeLabel');
            const confirmBtn = document.getElementById('confirmEmbedQrBtn');
            const prevBtn = document.getElementById('qrPrevPageBtn');
            const nextBtn = document.getElementById('qrNextPageBtn');

            function updateStamp() {
                stamp.style.left = _stampLeft + 'px';
                stamp.style.top = _stampTop + 'px';
                stamp.style.width = _qrSize + 'px';
                stamp.style.height = _qrSize + 'px';
            }

            function updatePageBtns() {
                if (prevBtn) prevBtn.disabled = _currentPage <= 1;
                if (nextBtn) nextBtn.disabled = _currentPage >= _totalPages;
                document.getElementById('qrCurrentPage').textContent = _currentPage;
                document.getElementById('qrTotalPages').textContent = _totalPages;
            }
            async function renderPage(num) {
                if (!_pdfDoc) return;
                const pg = await _pdfDoc.getPage(num);
                const vp = pg.getViewport({
                    scale: _scale
                });
                canvas.width = vp.width;
                canvas.height = vp.height;
                await pg.render({
                    canvasContext: canvas.getContext('2d'),
                    viewport: vp
                }).promise;

                // Default position: bottom-left with margin
                const margin = 20; // 20px margin
                _stampLeft = margin;
                _stampTop = Math.max(0, canvas.height - _qrSize - margin);
                updateStamp();
            }

            // ── Open modal
            window.openQrEmbedModal = async function(propId, pdfUrl, pdfFilename, pdfIdx, shipUrl, shipName, stepId =
                null) {
                _proposalId = propId;
                _pdfFilename = pdfFilename;
                _pdfIndex = pdfIdx;
                window._currentEmbedStepId = stepId; // Save step_id globally for this embed session

                // Generate QR Code containing the link to the actual PDF file
                const finalPdfUrl = new URL(pdfUrl, window.location.origin).href;
                const qrApiUrl =
                    `https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=${encodeURIComponent(finalPdfUrl)}&margin=4`;
                const subtitle = document.getElementById('qrEmbedModalSubtitle');
                if (subtitle && shipName) subtitle.textContent =
                    `Tàu: ${shipName} — Kéo khung QR đến vị trí muốn đặt`;
                if (stampImg) stampImg.src = qrApiUrl;
                fetch(qrApiUrl).then(r => r.arrayBuffer()).then(buf => {
                    _qrImgData = buf;
                }).catch(() => {});
                const modal = new bootstrap.Modal(document.getElementById('qrEmbedModal'), { focus: false });
                modal.show();
                Swal.fire({
                    title: 'Đang tải PDF...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                try {
                    const res = await fetch(pdfUrl, {
                        credentials: 'include',
                        headers: {
                            'Accept': 'application/pdf,*/*'
                        }
                    });
                    if (!res.ok) throw new Error(`HTTP ${res.status}: ${res.statusText}`);
                    const ct = res.headers.get('content-type') || '';
                    if (!ct.includes('pdf') && !ct.includes('octet-stream')) {
                        throw new Error(
                            `Server trả về ${ct} thay vì PDF. Kiểm tra authentication hoặc file có tồn tại không.`
                        );
                    }
                    const buf = await res.arrayBuffer();
                    // Verify PDF header
                    const header = new Uint8Array(buf.slice(0, 4));
                    const isPdf = header[0] === 0x25 && header[1] === 0x50 && header[2] === 0x44 && header[
                        3] === 0x46; // %PDF
                    if (!isPdf) throw new Error('File tải về không phải định dạng PDF hợp lệ.');
                    _pdfBytes = new Uint8Array(buf.slice(
                        0)); // independent copy — pdf.js may transfer/detach original buf
                    _pdfDoc = await pdfjsLib.getDocument({
                        data: new Uint8Array(buf)
                    }).promise;
                    _totalPages = _pdfDoc.numPages;
                    _currentPage = 1;
                    updatePageBtns();
                    await renderPage(1);
                    Swal.close();
                } catch (e) {
                    Swal.close();
                    Swal.fire('Lỗi tải PDF', e.message, 'error');
                }
            };

            // ── Drag
            if (stamp) {
                stamp.addEventListener('mousedown', e => {
                    e.preventDefault();
                    _isDragging = true;
                    _dragStartX = e.clientX - _stampLeft;
                    _dragStartY = e.clientY - _stampTop;
                });
                stamp.addEventListener('touchstart', e => {
                    const t = e.touches[0];
                    _isDragging = true;
                    _dragStartX = t.clientX - _stampLeft;
                    _dragStartY = t.clientY - _stampTop;
                });
            }
            document.addEventListener('mousemove', e => {
                if (!_isDragging || !canvas) return;
                _stampLeft = Math.max(0, Math.min(e.clientX - _dragStartX, canvas.width - _qrSize));
                _stampTop = Math.max(0, Math.min(e.clientY - _dragStartY, canvas.height - _qrSize));
                updateStamp();
            });
            document.addEventListener('touchmove', e => {
                if (!_isDragging || !canvas) return;
                e.preventDefault();
                const t = e.touches[0];
                _stampLeft = Math.max(0, Math.min(t.clientX - _dragStartX, canvas.width - _qrSize));
                _stampTop = Math.max(0, Math.min(t.clientY - _dragStartY, canvas.height - _qrSize));
                updateStamp();
            }, {
                passive: false
            });
            document.addEventListener('mouseup', () => {
                _isDragging = false;
            });
            document.addEventListener('touchend', () => {
                _isDragging = false;
            });

            // ── Slider
            if (slider) slider.addEventListener('input', () => {
                _qrSize = parseInt(slider.value);
                if (sliderLbl) sliderLbl.textContent = _qrSize + 'px';
                updateStamp();
            });

            // ── Page nav
            if (prevBtn) prevBtn.addEventListener('click', async () => {
                if (_currentPage > 1) {
                    _currentPage--;
                    updatePageBtns();
                    await renderPage(_currentPage);
                }
            });
            if (nextBtn) nextBtn.addEventListener('click', async () => {
                if (_currentPage < _totalPages) {
                    _currentPage++;
                    updatePageBtns();
                    await renderPage(_currentPage);
                }
            });

            // ── Confirm embed
            if (confirmBtn) confirmBtn.addEventListener('click', async () => {
                if (!_pdfBytes || !_qrImgData) {
                    Swal.fire('Chưa sẵn sàng', 'Vui lòng đợi PDF và QR tải xong.', 'warning');
                    return;
                }
                const ptX = Math.round(_stampLeft / _scale);
                const ptSz = Math.round(_qrSize / _scale);
                const pg = await _pdfDoc.getPage(_currentPage);
                const vp = pg.getViewport({
                    scale: 1.0
                });
                const ptY = Math.max(0, Math.round(vp.height - (_stampTop / _scale) - ptSz));
                Swal.fire({
                    title: 'Đang dán QR vào PDF...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                try {
                    const pdfLibDoc = await PDFLib.PDFDocument.load(_pdfBytes, {
                        ignoreEncryption: true
                    });
                    const qrPng = await pdfLibDoc.embedPng(_qrImgData);
                    pdfLibDoc.getPages()[_currentPage - 1].drawImage(qrPng, {
                        x: ptX,
                        y: ptY,
                        width: ptSz,
                        height: ptSz
                    });
                    const modBytes = await pdfLibDoc.save();
                    const b64 = btoa(Array.from(modBytes, b => String.fromCharCode(b)).join(''));
                    const bodyData = {
                        pdf_base64: b64,
                        original_filename: _pdfFilename,
                        pdf_index: _pdfIndex
                    };
                    if (window._currentEmbedStepId) {
                        bodyData.step_id = window._currentEmbedStepId;
                    }

                    const resp = await fetch(`/admin/proposals/${_proposalId}/embed-qr`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(bodyData)
                    });
                    const data = await resp.json();
                    const qrModal = bootstrap.Modal.getInstance(document.getElementById('qrEmbedModal'));
                    if (qrModal) qrModal.hide();
                    Swal.close();
                    if (data.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Đã dán QR vào PDF thành công!',
                            showConfirmButton: false,
                            timer: 3500
                        });
                        if (window._alpinePM && window._alpinePM.selected) {
                            const stepIndex = window._alpinePM.selected.steps.findIndex(s => s.id === data
                                .step_id);
                            if (stepIndex > -1) {
                                window._alpinePM.selected.steps[stepIndex].attachment_urls = data
                                    .attachment_urls;
                            }
                        }
                    } else {
                        Swal.fire('Lỗi', data.message || 'Không thể lưu PDF.', 'error');
                    }
                } catch (err) {
                    Swal.close();
                    Swal.fire('Lỗi', 'Có lỗi: ' + err.message, 'error');
                }
            });

            // ── Auto-open QR sau khi ký số (sessionStorage-based, không phụ thuộc tàu)
            document.addEventListener('DOMContentLoaded', () => {
                const pendingQr = sessionStorage.getItem('pendingQrEmbed');
                if (!pendingQr) return;
                let qrConfig;
                try {
                    qrConfig = JSON.parse(pendingQr);
                } catch (e) {
                    return;
                }
                sessionStorage.removeItem('pendingQrEmbed');

                setTimeout(() => {
                    const el = document.querySelector('[x-data]');
                    if (!el) return;
                    const comp = el._x_dataStack && el._x_dataStack[0];
                    if (!comp) return;
                    window._alpinePM = comp;

                    // Tìm proposal theo ID
                    const targetProposal = (comp.proposals || []).find(p => p.id == qrConfig
                        .proposalId);
                    if (!targetProposal) return;
                    comp.selected = targetProposal;

                    // Tìm step theo ID
                    const targetStep = (targetProposal.steps || []).find(s => s.id == qrConfig.stepId);
                    if (!targetStep) return;

                    // Lấy PDF mới nhất trong step đó
                    const stepFiles = targetStep.attachment_urls || [];
                    const pdfs = stepFiles.filter(f => f.filename && f.filename.toLowerCase().endsWith(
                        '.pdf'));
                    if (!pdfs.length) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Ký số thành công!',
                            text: 'Không tìm thấy file PDF để dán QR.',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    const lastPdf = pdfs[pdfs.length - 1];
                    const lastIdx = stepFiles.lastIndexOf(lastPdf);

                    window.openQrEmbedModal(targetProposal.id, lastPdf.url, lastPdf.filename, lastIdx,
                        null, null, targetStep.id);
                }, 700);
            });
        })();
    </script>
@endsection
