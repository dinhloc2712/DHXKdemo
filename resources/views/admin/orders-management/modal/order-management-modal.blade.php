<div x-data="orderDetail()" @open-order-detail.window="openModal($event.detail.id)">
    <!-- Modal Chi tiết đơn hàng -->
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 1000px;">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden" style="background-color: #f8f9fa;">
                <div class="modal-header border-bottom-0 px-4 py-3 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                    <div>
                        <h5 class="modal-title fw-bold mb-1 d-flex align-items-center gap-2" style="font-size: 1.1rem;">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 35px; height: 35px;">
                                <i class="fas fa-file-contract"></i>
                            </div>
                            Chi tiết Đơn hàng: <span x-text="order.order_code || 'Đang tải...'"></span>
                        </h5>
                        <div class="ms-5 small text-light" style="opacity: 0.8;">
                            Đơn hàng: <span x-text="order.name || '---'" class="fw-bold"></span> &bull;
                            Ngày tạo: <span x-text="formatDate(order.created_at)"></span>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4 bg-light">
                    <div class="row g-4">
                        <!-- Left Column: Tabbed Detailed Panels -->
                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                                <div class="card-header bg-white border-0 p-3 pb-0 d-flex justify-content-between align-items-center">
                                    <ul class="nav nav-pills" id="orderModalTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active fw-bold text-uppercase px-3 py-2 rounded-pill" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail-panel" type="button" role="tab" style="font-size: 0.8rem; border: none;"><i class="fas fa-file-invoice me-1"></i>Chi tiết đơn tuyển</button>
                                        </li>
                                        <li class="nav-item ms-2" role="presentation">
                                            <button class="nav-link fw-bold text-uppercase px-3 py-2 rounded-pill" id="candidates-tab" data-bs-toggle="tab" data-bs-target="#candidates-panel" type="button" role="tab" style="font-size: 0.8rem; border: none;"><i class="fas fa-users me-1"></i>Danh sách ứng viên (<span x-text="order.candidates?.length || 0"></span>)</button>
                                        </li>
                                    </ul>
                                    <!-- Download Button -->
                                    <button class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3 py-1.5 d-flex align-items-center gap-1.5"
                                            @click="downloadSpecSheet()"
                                            style="font-size: 0.8rem;">
                                        <i class="fas fa-download"></i>
                                        <span>Tải phiếu làm ảnh</span>
                                    </button>
                                </div>
                                <div class="card-body p-3">
                                    <div class="tab-content" id="orderModalTabContent">
                                        <!-- Tab 1: Detailed Spec Sheet -->
                                        <div class="tab-pane fade show active" id="detail-panel" role="tabpanel">
                                            <div id="recruitment-spec-sheet" class="bg-white p-3 rounded shadow-sm">
                                                <!-- Header Document Style -->
                                                <div class="text-center position-relative mb-4 pt-2">
                                                    <h3 class="fw-bold text-uppercase mb-1" style="color: #000; font-size: 1.4rem; letter-spacing: 1px;">Thông báo tuyển dụng</h3>
                                                    <h4 class="fw-bold text-uppercase mb-2 text-primary" style="font-size: 1.15rem;" x-text="order.order_type || 'KỸ SƯ'"></h4>
                                                    <div class="position-absolute top-0 end-0 fw-bold text-muted" style="font-size: 0.75rem;">
                                                        MÃ ĐƠN: <span x-text="order.order_code"></span>
                                                    </div>
                                                </div>
                                                
                                                <div class="table-responsive">
                                                    <table class="table table-bordered align-middle mb-0" style="border: 2px solid #002060; font-size: 0.85rem; color: #000;">
                                                        <tbody>
                                                            <!-- I. THÔNG TIN LÀM VIỆC -->
                                                            <tr style="background-color: #002060; color: #ffffff; font-weight: bold;">
                                                                <td colspan="4" class="text-uppercase py-2 ps-3" style="background-color: #002060 !important; color: #ffffff !important;"><i class="fas fa-map-marker-alt me-2"></i>I. Thông tin làm việc</td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="width: 25%; color: #333;">1. Địa điểm làm việc</td>
                                                                <td colspan="3" class="fw-bold text-danger ps-3" x-text="order.work_location || 'Chưa cập nhật'"></td>
                                                            </tr>

                                                            <!-- II. NỘI DUNG CÔNG VIỆC, CHẾ ĐỘ ĐÃI NGỘ -->
                                                            <tr style="background-color: #002060; color: #ffffff; font-weight: bold;">
                                                                <td colspan="4" class="text-uppercase py-2 ps-3" style="background-color: #002060 !important; color: #ffffff !important;"><i class="fas fa-briefcase me-2"></i>II. Nội dung công việc, chế độ đãi ngộ</td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">1. Công việc cụ thể</td>
                                                                <td colspan="3" class="ps-3" style="white-space: pre-wrap;" x-text="order.job_description || 'Chưa cập nhật'"></td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Hình ảnh</td>
                                                                <td colspan="3" class="ps-3">
                                                                    <div class="d-flex flex-wrap gap-2 py-2">
                                                                        <template x-for="img in order.images" :key="img">
                                                                            <img :src="'/storage/' + img" class="rounded border" style="height: 100px; max-width: 150px; object-fit: cover;">
                                                                        </template>
                                                                        <template x-if="!order.images || order.images.length === 0">
                                                                            <template x-if="order.image">
                                                                                <img :src="'/storage/' + order.image" class="rounded border" style="height: 100px; max-width: 150px; object-fit: cover;">
                                                                            </template>
                                                                        </template>
                                                                        <template x-if="!order.image && (!order.images || order.images.length === 0)">
                                                                            <span class="text-muted small italic">Chưa có hình ảnh mô tả</span>
                                                                        </template>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">2. Chế độ đãi ngộ / Lương</td>
                                                                <td colspan="3" class="ps-3" style="white-space: pre-wrap;" x-text="order.salary_benefits || 'Chưa cập nhật'"></td>
                                                            </tr>

                                                            <!-- III. ĐIỀU KIỆN TUYỂN DỤNG -->
                                                            <tr style="background-color: #002060; color: #ffffff; font-weight: bold;">
                                                                <td colspan="4" class="text-uppercase py-2 ps-3" style="background-color: #002060 !important; color: #ffffff !important;"><i class="fas fa-clipboard-check me-2"></i>III. Điều kiện tuyển dụng</td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="width: 25%; color: #333;">Số lượng tuyển dụng</td>
                                                                <td style="width: 25%;" class="ps-3 fw-bold" x-text="order.quantity ? order.quantity + ' người' : '---'"></td>
                                                                <td class="fw-bold bg-light ps-3" style="width: 25%; color: #333;">Số lượng thi tuyển</td>
                                                                <td style="width: 25%;" class="ps-3 fw-bold" x-text="order.exam_quantity ? order.exam_quantity + ' người' : '---'"></td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Giới tính</td>
                                                                <td class="ps-3" x-text="order.gender || 'Không yêu cầu'"></td>
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Độ tuổi</td>
                                                                <td class="ps-3" x-text="order.age_requirement || 'Không yêu cầu'"></td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Chiều cao cân nặng</td>
                                                                <td class="ps-3" x-text="order.height_weight || 'Không yêu cầu'"></td>
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Thị lực</td>
                                                                <td class="ps-3" x-text="order.eyesight || 'Không yêu cầu'"></td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Tình trạng hôn nhân</td>
                                                                <td class="ps-3" x-text="order.marital_status || 'Không yêu cầu'"></td>
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Trình độ học vấn</td>
                                                                <td class="ps-3" x-text="order.education_level || 'Không yêu cầu'"></td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Yêu cầu tiếng Nhật</td>
                                                                <td colspan="3" class="ps-3" style="white-space: pre-wrap;" x-text="order.japanese_level || 'Không yêu cầu'"></td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Yêu cầu kinh nghiệm</td>
                                                                <td colspan="3" class="ps-3" style="white-space: pre-wrap;" x-text="order.experience_requirement || 'Không yêu cầu'"></td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Yêu cầu khác</td>
                                                                <td colspan="3" class="ps-3" style="white-space: pre-wrap;" x-text="order.other_requirements || 'Không yêu cầu'"></td>
                                                            </tr>

                                                            <!-- IV. THÔNG TIN THI TUYỂN -->
                                                            <tr style="background-color: #002060; color: #ffffff; font-weight: bold;">
                                                                <td colspan="4" class="text-uppercase py-2 ps-3" style="background-color: #002060 !important; color: #ffffff !important;"><i class="fas fa-calendar-alt me-2"></i>IV. Thông tin thi tuyển & nhập cảnh</td>
                                                            </tr>
                                                            <tr style="border-bottom: 1px solid #002060;">
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Thời gian thi tuyển (dự kiến)</td>
                                                                <td class="ps-3" x-text="order.exam_date || 'Sau khi đủ form'"></td>
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Hình thức thi tuyển</td>
                                                                <td class="ps-3" x-text="order.exam_method || 'Phỏng vấn trực tiếp'"></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold bg-light ps-3" style="color: #333;">Dự kiến nhập cảnh</td>
                                                                <td colspan="3" class="ps-3" x-text="order.entry_date || '4 - 6 tháng sau khi đỗ'"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tab 2: Candidates List -->
                                        <div class="tab-pane fade" id="candidates-panel" role="tabpanel">
                                            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                                <table class="table table-borderless align-middle mb-0">
                                                    <thead>
                                                        <tr class="text-muted small text-uppercase" style="border-bottom: 1px solid #eee;">
                                                            <th class="ps-0 pb-3 font-weight-normal">Mã ứng viên</th>
                                                            <th class="pb-3 font-weight-normal">Họ và tên</th>
                                                            <th class="pb-3 text-center font-weight-normal">Bản đồ quy trình</th>
                                                            <th class="pb-3 text-center font-weight-normal">Phỏng vấn</th>
                                                            <th class="text-end pe-0 pb-3 font-weight-normal">Hành động</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template x-if="!order.candidates || order.candidates.length === 0">
                                                            <tr>
                                                                <td colspan="5" class="text-center py-4 text-muted small italic">Chưa có ứng viên nào đăng ký đơn hàng này.</td>
                                                            </tr>
                                                        </template>
                                                        <template x-for="candidate in order.candidates" :key="candidate.id">
                                                            <tr style="border-bottom: 1px solid #f5f5f5;">
                                                                <td class="ps-0 py-3 text-primary fw-bold small" x-text="candidate.student_code"></td>
                                                                <td class="py-3 fw-bold text-dark" x-text="candidate.full_name"></td>
                                                                <td class="py-3 text-center">
                                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1.5 fw-normal text-uppercase"
                                                                        x-text="candidate.stage || 'Đang xử lý'"></span>
                                                                </td>
                                                                <td class="py-3 text-center">
                                                                    <template x-if="candidate.pivot?.status === 'passed'">
                                                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1.5 fw-bold">Đỗ phỏng vấn</span>
                                                                    </template>
                                                                    <template x-if="candidate.pivot?.status === 'failed'">
                                                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1.5 fw-bold">Trượt phỏng vấn</span>
                                                                    </template>
                                                                    <template x-if="candidate.pivot?.status === 'reserve'">
                                                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1.5 fw-bold">Dự bị</span>
                                                                    </template>
                                                                    <template x-if="!candidate.pivot?.status || candidate.pivot?.status === 'pending'">
                                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1.5 fw-normal">Chờ phỏng vấn</span>
                                                                    </template>
                                                                </td>
                                                                <td class="text-end pe-0 py-3">
                                                                    <a :href="'/admin/processing/' + candidate.id" class="btn btn-sm btn-outline-primary py-1 px-3 fw-bold rounded-pill" target="_blank">
                                                                        <i class="fas fa-eye me-1"></i> Hồ sơ
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Order Quick Summary & Sidebar -->
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                                <div class="position-relative bg-dark overflow-hidden" style="height: 180px;" x-data="{ activeIdx: 0 }">
                                    <template x-if="order.images && order.images.length > 0">
                                        <div class="w-100 h-100 position-relative">
                                            <!-- Slides -->
                                            <template x-for="(img, idx) in order.images" :key="idx">
                                                <div class="w-100 h-100 position-absolute top-0 start-0"
                                                     x-show="activeIdx === idx"
                                                     style="transition: opacity 0.3s ease;">
                                                    <img :src="'/storage/' + img" class="w-100 h-100" style="object-fit: cover;">
                                                </div>
                                            </template>
                                            
                                            <!-- Navigation Arrows -->
                                            <template x-if="order.images.length > 1">
                                                <div>
                                                    <button type="button" @click="activeIdx = (activeIdx === 0 ? order.images.length - 1 : activeIdx - 1)"
                                                            class="btn btn-dark btn-sm rounded-circle position-absolute top-50 start-0 translate-middle-y ms-2 bg-opacity-50 border-0 d-flex align-items-center justify-content-center"
                                                            style="width: 28px; height: 28px; padding: 0; z-index: 10;">
                                                        <i class="fas fa-chevron-left text-white" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                    <button type="button" @click="activeIdx = (activeIdx === order.images.length - 1 ? 0 : activeIdx + 1)"
                                                            class="btn btn-dark btn-sm rounded-circle position-absolute top-50 end-0 translate-middle-y me-2 bg-opacity-50 border-0 d-flex align-items-center justify-content-center"
                                                            style="width: 28px; height: 28px; padding: 0; z-index: 10;">
                                                        <i class="fas fa-chevron-right text-white" style="font-size: 0.8rem;"></i>
                                                    </button>
                                                    
                                                    <!-- Indicators -->
                                                    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2 d-flex gap-1" style="z-index: 10;">
                                                        <template x-for="(img, idx) in order.images" :key="idx">
                                                            <div class="rounded-circle"
                                                                 @click="activeIdx = idx"
                                                                 :style="'width: 6px; height: 6px; cursor: pointer; background-color: ' + (activeIdx === idx ? '#fff' : 'rgba(255, 255, 255, 0.4)')">
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                    
                                    <!-- Legacy Single Image Fallback -->
                                    <template x-if="(!order.images || order.images.length === 0) && order.image">
                                        <img :src="'/storage/' + order.image" class="w-100 h-100" style="object-fit: cover;">
                                    </template>
                                    
                                    <!-- No Image Fallback -->
                                    <template x-if="!order.image && (!order.images || order.images.length === 0)">
                                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white-50">
                                            <i class="far fa-image fa-3x mb-2"></i>
                                            <span class="small">Chưa có ảnh đơn hàng</span>
                                        </div>
                                    </template>
                                </div>
                                <div class="card-body p-4">
                                    <h6 class="fw-bold text-muted small text-uppercase mb-3">Tóm tắt đơn tuyển</h6>
                                    
                                    <div class="mb-3">
                                        <label class="small text-muted fw-bold mb-1">Tên đơn hàng</label>
                                        <div class="fw-bold text-dark fs-6" x-text="order.name || '---'"></div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <label class="small text-muted fw-bold mb-1">Thị trường đơn</label>
                                            <div>
                                                <span class="badge bg-warning bg-opacity-10 text-warning px-2.5 py-1.5 fw-bold" x-text="order.market || '---'"></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label class="small text-muted fw-bold mb-1">Loại đơn</label>
                                            <div>
                                                <span class="badge bg-info bg-opacity-10 text-info px-2.5 py-1.5 fw-bold" x-text="order.order_type || '---'"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <label class="small text-muted fw-bold mb-1">Chỉ tiêu tuyển</label>
                                            <div class="fw-bold text-dark text-truncate" x-text="(order.quantity || 0) + ' người'"></div>
                                        </div>
                                        <div class="col-6">
                                            <label class="small text-muted fw-bold mb-1">Trạng thái</label>
                                            <div>
                                                <template x-if="order.status === 'recruiting'">
                                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-1.5 fw-bold">Đang Tuyển</span>
                                                </template>
                                                <template x-if="order.status !== 'recruiting'">
                                                    <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-1.5 fw-bold">Đã Đóng</span>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-12">
                                            <label class="small text-muted fw-bold mb-1">Chi phí đơn</label>
                                            <div class="fw-bold text-dark fs-6" x-text="formatMoney(order.amount, order.currency)"></div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="small text-muted fw-bold mb-1">Ghi chú</label>
                                        <div class="text-dark bg-light p-2 rounded border small" style="white-space: pre-wrap;" x-text="order.note || 'Không có ghi chú'"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Load html2canvas from CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" referrerpolicy="no-referrer"></script>

<script>
    function orderDetail() {
        return {
            order: {},
            async openModal(id) {
                this.order = {};
                try {
                    const response = await fetch(`/admin/orders/${id}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    });

                    if (!response.ok) throw new Error('Network response was not ok');

                    const result = await response.json();
                    this.order = result.data;

                    const modalElement = document.getElementById('orderDetailModal');
                    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                    modal.show();

                } catch (error) {
                    console.error("Lỗi khi tải chi tiết đơn hàng:", error);
                }
            },

            formatDate(dateString) {
                if (!dateString) return '---';
                return new Date(dateString).toLocaleDateString('vi-VN');
            },

            formatMoney(value, currency = 'VND') {
                if (value === null || value === undefined) return '0đ';
                currency = currency || 'VND';
                if (currency === 'USD') {
                    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(value);
                } else if (currency === 'EUR') {
                    return new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(value);
                }
                return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(value);
            },

            async downloadSpecSheet() {
                const element = document.getElementById('recruitment-spec-sheet');
                if (!element) return;

                Swal.fire({
                    title: 'Đang chuẩn bị ảnh...',
                    text: 'Vui lòng chờ trong giây lát',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                try {
                    // Temporarily apply clean white background and solid borders for capturing
                    const originalStyle = element.getAttribute('style');
                    element.setAttribute('style', 'background-color: #ffffff; padding: 25px; color: #000000; width: 850px; margin: 0 auto;');

                    const canvas = await html2canvas(element, {
                        useCORS: true,
                        allowTaint: true,
                        scale: 2 // High quality
                    });

                    if (originalStyle) {
                        element.setAttribute('style', originalStyle);
                    } else {
                        element.removeAttribute('style');
                    }

                    const dataUrl = canvas.toDataURL('image/png');
                    const link = document.createElement('a');
                    link.download = `Phieu_Tuyen_Dung_${this.order.order_code || 'don_hang'}.png`;
                    link.href = dataUrl;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    Swal.close();
                } catch (error) {
                    console.error("Lỗi xuất ảnh:", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Thất bại',
                        text: 'Có lỗi xảy ra khi tạo ảnh phiếu tuyển dụng.'
                    });
                }
            }
        }
    }
</script>
