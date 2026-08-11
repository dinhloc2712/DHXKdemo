{{-- Shared form fields for Job Posting create/edit --}}

<div class="row">
    {{-- Left column --}}
    <div class="col-lg-8">
        {{-- Card: Thông tin cơ bản --}}
        <div class="tech-card mb-4">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #36b9cc 0%, #1a8a9c 100%); padding: 16px 20px;">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-briefcase me-2"></i> Thông tin chiến dịch
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-uppercase text-muted">Tên chiến dịch <span
                                class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $jobPosting->name ?? '') }}" required
                            placeholder="Ví dụ: Kỹ sư phần mềm">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Phạm vi tuyển dụng</label>
                        @php
                            $isDomesticVal = old('is_domestic', request('scope') === 'abroad' ? 0 : ($jobPosting->is_domestic ?? 1));
                            // Ensure it resolves to 0 or 1
                            $isDomesticVal = $isDomesticVal ? 1 : 0;
                        @endphp
                        <input type="text" class="form-control @error('is_domestic') is-invalid @enderror" value="{{ $isDomesticVal == 1 ? 'Trong nước' : 'Ngoài nước (Quốc tế)' }}" readonly style="background-color: #e9ecef; opacity: 1;">
                        <input type="hidden" name="is_domestic" value="{{ $isDomesticVal }}">
                        @error('is_domestic')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Hình thức làm việc</label>
                        <input type="text" name="work_type"
                            class="form-control @error('work_type') is-invalid @enderror"
                            value="{{ old('work_type', $jobPosting->work_type ?? '') }}"
                            placeholder="Ví dụ: Toàn thời gian, bán thời gian...">
                        @error('work_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Ca làm việc</label>
                        <input type="text" name="work_shift"
                            class="form-control @error('work_shift') is-invalid @enderror"
                            value="{{ old('work_shift', $jobPosting->work_shift ?? '') }}"
                            placeholder="Ví dụ: Ca sáng 7h-12h">
                        @error('work_shift')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Tăng ca</label>
                        <input type="text" name="ot_work_shift"
                            class="form-control @error('ot_work_shift') is-invalid @enderror"
                            value="{{ old('ot_work_shift', $jobPosting->ot_work_shift ?? '') }}"
                            placeholder="Ví dụ: Ca tối 18h-22h">
                        @error('ot_work_shift')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Số lượng cần tuyển</label>
                        <input type="number" name="quantity"
                            class="form-control @error('quantity') is-invalid @enderror"
                            value="{{ old('quantity', $jobPosting->quantity ?? '') }}" min="0" placeholder="0">
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Độ tuổi</label>
                        <input type="text" name="age" class="form-control @error('age') is-invalid @enderror"
                            value="{{ old('age', $jobPosting->age ?? '') }}" placeholder="18">
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Ngày bắt đầu</label>
                        <input type="date" name="start_date"
                            class="form-control @error('start_date') is-invalid @enderror"
                            value="{{ old('start_date', isset($jobPosting) && $jobPosting->start_date ? $jobPosting->start_date->format('Y-m-d') : '') }}">
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Ngày kết thúc</label>
                        <input type="date" name="end_date"
                            class="form-control @error('end_date') is-invalid @enderror"
                            value="{{ old('end_date', isset($jobPosting) && $jobPosting->end_date ? $jobPosting->end_date->format('Y-m-d') : '') }}">
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold small text-uppercase text-muted">Khu vực</label>
                        <input type="text" name="region" class="form-control @error('region') is-invalid @enderror"
                            value="{{ old('region', $jobPosting->region ?? '') }}"
                            placeholder="Ví dụ: Hà Nội, TP.HCM...">
                        @error('region')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold small text-uppercase text-muted">Mô tả công việc</label>
                        <textarea name="job_description" class="form-control @error('job_description') is-invalid @enderror"
                            placeholder="Ví dụ: Mô tả công việc...">{{ old('job_description', $jobPosting->job_description ?? '') }}</textarea>
                        @error('job_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Chính sách lương thưởng --}}
        <div class="tech-card mb-4">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding: 16px 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-comment-dollar me-2"></i> Chính sách lương thưởng
                    </h6>
                    <button type="button" class="btn btn-sm btn-light text-success fw-bold rounded-pill shadow-sm"
                        onclick="addSalaryRow()">
                        <i class="fas fa-plus me-1"></i> Thêm hạng mục
                    </button>
                </div>
            </div>
            <div class="card-body p-4">
                <div id="salaries-container" class="d-flex flex-column gap-3">
                    @php
                        $salaries = old('salaries', isset($jobPosting) ? $jobPosting->salaries->toArray() : []);
                        if (empty($salaries)) {
                            $salaries = [['title' => '', 'amount' => '', 'is_bonus' => 0]];
                        }
                    @endphp

                    @foreach ($salaries as $index => $salary)
                        <div class="salary-row d-flex gap-3 align-items-end" id="salary-{{ $index }}">
                            <div style="flex:2;">
                                <label class="form-label fw-bold small text-uppercase text-muted">Loại lương/thưởng
                                    <span class="text-danger">*</span></label>
                                <input type="text" name="salaries[{{ $index }}][title]"
                                    class="form-control" value="{{ $salary['title'] ?? '' }}"
                                    placeholder="Ví dụ: Lương cơ bản, Thưởng chuyên cần..." required>
                            </div>
                            <div style="flex:2;">
                                <label class="form-label fw-bold small text-uppercase text-muted">Mức/Số tiền <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="salaries[{{ $index }}][amount]"
                                    class="form-control salary-amount-input" value="{{ $salary['amount'] ?? '' }}"
                                    placeholder="Ví dụ: 10.000.000" required
                                    oninput="formatSalaryAmount(this)">
                            </div>
                            <div style="flex:1;">
                                <label class="form-label fw-bold small text-uppercase text-muted">Phân loại</label>
                                <select name="salaries[{{ $index }}][is_bonus]" class="form-select">
                                    <option value="0"
                                        {{ isset($salary['is_bonus']) && $salary['is_bonus'] == 0 ? 'selected' : '' }}>
                                        Cố định</option>
                                    <option value="1"
                                        {{ isset($salary['is_bonus']) && $salary['is_bonus'] == 1 ? 'selected' : '' }}>
                                        Thưởng</option>
                                </select>
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-danger"
                                    onclick="removeSalaryRow({{ $index }})" style="height: 38px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Card: Cấu hình thông báo theo số công --}}
        <div class="tech-card mb-4">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%); padding: 16px 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-bell me-2"></i> Cấu hình nhận thông báo theo số công
                    </h6>
                    <button type="button" class="btn btn-sm btn-light text-primary fw-bold rounded-pill shadow-sm"
                        onclick="addNotificationRow()">
                        <i class="fas fa-plus me-1"></i> Thêm mốc thông báo
                    </button>
                </div>
            </div>
            <div class="card-body p-4">
                {{-- Global department selector for notifications --}}
                <div class="mb-4 pb-3 border-bottom">
                    <label class="form-label fw-bold small text-uppercase text-muted">Phòng ban nhận thông báo (áp dụng chung) <span class="text-danger">*</span></label>
                    @php
                        $selectedDepts = old('notification_department_ids', isset($jobPosting) && $jobPosting->notificationConfigs->isNotEmpty() ? $jobPosting->notificationConfigs->first()->departments->pluck('id')->toArray() : []);
                    @endphp
                    <select name="notification_department_ids[]" 
                        id="global-notification-dept-select" 
                        class="dept-select-ts" 
                        multiple 
                        required 
                        placeholder="Chọn phòng ban nhận thông báo cho tất cả các mốc...">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" 
                                {{ in_array($dept->id, $selectedDepts) ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="notifications-container" class="d-flex flex-column gap-4">
                    @php
                        $notifications = old('notifications', isset($jobPosting) ? $jobPosting->notificationConfigs->map(function($cfg) {
                            return [
                                'id' => $cfg->id,
                                'required_days' => $cfg->required_days,
                                'content' => $cfg->content,
                            ];
                        })->toArray() : []);
                    @endphp

                    @if(empty($notifications))
                        <div class="text-center py-3 text-muted" id="no-notifications-alert">
                            <i class="fas fa-info-circle text-info me-1"></i> Chưa có cấu hình mốc công nào. Nhấp "Thêm mốc thông báo" để cấu hình nhận cảnh báo tự động.
                        </div>
                    @endif

                    @foreach ($notifications as $index => $notif)
                        <div class="notification-row border rounded-3 p-3 bg-light position-relative animate__animated animate__fadeIn" id="notif-{{ $index }}">
                            <button type="button" class="btn-close position-absolute top-0 end-0 m-2" 
                                onclick="removeNotificationRow({{ $index }})" style="font-size: 0.75rem;"></button>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Số ngày công mốc <span class="text-danger">*</span></label>
                                    <input type="number" step="0.1" name="notifications[{{ $index }}][required_days]"
                                        class="form-control bg-white" value="{{ $notif['required_days'] ?? '' }}"
                                        placeholder="Ví dụ: 15" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Nội dung thông báo (Hệ thống mặc định) <span class="text-danger">*</span></label>
                                    <input type="text" readonly class="form-control-plaintext bg-transparent fw-semibold text-primary pt-2" 
                                        style="font-size: 13px;"
                                        value="Lao động {worker_name} (ID: {worker_id}) đã đạt mốc {required_days} ngày công của chiến dịch {job_title}.">
                                    <input type="hidden" name="notifications[{{ $index }}][content]" 
                                        value="Lao động {worker_name} (ID: {worker_id}) đã đạt mốc {required_days} ngày công của chiến dịch {job_title}.">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Card: Thông tin phỏng vấn --}}
        <div class="tech-card mb-4">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #f6c23e 0%, #d4a217 100%); padding: 16px 20px;">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-user-tie me-2"></i> Thông tin phỏng vấn
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Địa điểm phỏng vấn</label>
                        <input type="text" name="interview_location"
                            class="form-control @error('interview_location') is-invalid @enderror"
                            value="{{ old('interview_location', $jobPosting->interview_location ?? '') }}"
                            placeholder="Ví dụ: Tầng 5, 123 Nguyễn Huệ, Q.1">
                        @error('interview_location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Thời gian phỏng vấn</label>
                        <input type="text" name="interview_time"
                            class="form-control @error('interview_time') is-invalid @enderror"
                            value="{{ old('interview_time', $jobPosting->interview_time ?? '') }}"
                            placeholder="Ví dụ: 8:00 - 11:00, Thứ 2 - Thứ 6">
                        @error('interview_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase">Vĩ độ (Latitude)</label>
                        <input type="number" step="0.00000001" name="latitude" id="loc_lat"
                            class="form-control @error('latitude') is-invalid @enderror"
                            value="{{ old('latitude', $jobPosting->latitude ?? '') }}" placeholder="10.82309890">
                        @error('latitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase">Kinh độ (Longitude)</label>
                        <input type="number" step="0.00000001" name="longitude" id="loc_lng"
                            class="form-control @error('longitude') is-invalid @enderror"
                            value="{{ old('longitude', $jobPosting->longitude ?? '') }}" placeholder="106.62966380">
                        @error('longitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-2 mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold text-muted small text-uppercase mb-0">Bản đồ (Click để
                                chọn vị trí ưu tiên)</label>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold"
                                onclick="getCurrentLocationMap()" id="btnGetCurrentLoc">
                                <i class="fas fa-crosshairs me-1"></i> Vị trí của tôi
                            </button>
                        </div>
                        <div id="locationMap"
                            style="height: 350px; width: 100%; border-radius: 12px; border: 2px solid #e3e6f0; z-index: 1;">
                        </div>
                        <small class="text-muted mt-2 d-inline-block"><i
                                class="fas fa-info-circle text-info me-1"></i> Tìm kiếm địa chỉ ở góc trên bên phải bản
                            đồ, hoặc click trực tiếp vào bản đồ để ghim tọa độ mong muốn.</small>
                    </div>

                    <div class="col-12 mt-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Phỏng vấn mang theo</label>
                        <textarea name="interview_bring" rows="3" class="form-control @error('interview_bring') is-invalid @enderror"
                            placeholder="Ví dụ: CMND/CCCD, ảnh 3x4, hồ sơ xin việc, bằng cấp liên quan...">{{ old('interview_bring', $jobPosting->interview_bring ?? '') }}</textarea>
                        @error('interview_bring')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Card: Chi tiết công việc --}}
        <div class="tech-card mb-4">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-file-alt me-2"></i> Chi tiết công việc
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Yêu cầu cụ thể</label>
                    <textarea name="requirements" class="form-control tinymce-editor @error('requirements') is-invalid @enderror"
                        rows="5" placeholder="Nhập yêu cầu công việc cụ thể...">{{ old('requirements', $jobPosting->requirements ?? '') }}</textarea>
                    @error('requirements')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label fw-bold small text-uppercase text-muted">Quyền lợi</label>
                    <textarea name="benefits" class="form-control tinymce-editor @error('benefits') is-invalid @enderror" rows="5"
                        placeholder="Nhập quyền lợi, chính sách phúc lợi...">{{ old('benefits', $jobPosting->benefits ?? '') }}</textarea>
                    @error('benefits')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

    </div>

    {{-- Script for dynamic salaries --}}
    <script>
        let salaryIndex =
            {{ isset($jobPosting) ? $jobPosting->salaries->count() : (old('salaries') ? count(old('salaries')) : 1) }};

        function addSalaryRow() {
            const container = document.getElementById('salaries-container');
            const html = `
                <div class="salary-row d-flex gap-3 align-items-end" id="salary-${salaryIndex}">
                    <div style="flex:2;">
                        <label class="form-label fw-bold small text-uppercase text-muted">Loại lương/thưởng <span class="text-danger">*</span></label>
                        <input type="text" name="salaries[${salaryIndex}][title]" class="form-control" placeholder="Ví dụ: Lương cơ bản, Thưởng chuyên cần..." required>
                    </div>
                    <div style="flex:2;">
                        <label class="form-label fw-bold small text-uppercase text-muted">Mức/Số tiền <span class="text-danger">*</span></label>
                        <input type="text" name="salaries[${salaryIndex}][amount]" class="form-control salary-amount-input" placeholder="Ví dụ: 10.000.000" required oninput="formatSalaryAmount(this)">
                    </div>
                    <div style="flex:1;">
                        <label class="form-label fw-bold small text-uppercase text-muted">Phân loại</label>
                        <select name="salaries[${salaryIndex}][is_bonus]" class="form-select">
                            <option value="0">Lương cố định</option>
                            <option value="1">Khoản thưởng</option>
                        </select>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-danger" onclick="removeSalaryRow(${salaryIndex})" style="height: 38px;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            salaryIndex++;
        }

        function removeSalaryRow(index) {
            const row = document.getElementById(`salary-${index}`);
            if (row) row.remove();
        }

        function formatSalaryAmount(el) {
            let cursor = el.selectionStart;
            let newVal = el.value;
            
            if (newVal === '') {
                el.dataset.lastVal = '';
                return;
            }
            
            if (/^[\d\.]+$/.test(newVal)) {
                let clean = newVal.replace(/[^\d]/g, '');
                let numericVal = parseInt(clean, 10) || 0;
                let formatted = numericVal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                
                el.value = formatted;
                el.dataset.lastVal = formatted;
                
                let diff = formatted.length - newVal.length;
                el.setSelectionRange(cursor + diff, cursor + diff);
            } else {
                let lastVal = el.dataset.lastVal || '';
                el.value = lastVal;
                el.setSelectionRange(cursor - 1, cursor - 1);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.salary-amount-input').forEach(function(el) {
                let val = el.value.trim();
                if (/^[\d\.]+$/.test(val)) {
                    formatSalaryAmount(el);
                }
            });
        });
    </script>

    {{-- Script for dynamic notifications --}}
    <script>
        let notifIndex = {{ isset($notifications) ? count($notifications) : 0 }};

        function addNotificationRow() {
            const container = document.getElementById('notifications-container');
            const alertMsg = document.getElementById('no-notifications-alert');
            if (alertMsg) alertMsg.remove();

            const html = `
                <div class="notification-row border rounded-3 p-3 bg-light position-relative animate__animated animate__fadeIn" id="notif-${notifIndex}">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="removeNotificationRow(${notifIndex})" style="font-size: 0.75rem;"></button>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Số ngày công mốc <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="notifications[${notifIndex}][required_days]" class="form-control bg-white" placeholder="Ví dụ: 15" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold small text-uppercase text-muted">Nội dung thông báo (Hệ thống mặc định) <span class="text-danger">*</span></label>
                            <input type="text" readonly class="form-control-plaintext bg-transparent fw-semibold text-primary pt-2" 
                                style="font-size: 13px;"
                                value="Lao động {worker_name} (ID: {worker_id}) đã đạt mốc {required_days} ngày công của chiến dịch {job_title}.">
                            <input type="hidden" name="notifications[${notifIndex}][content]" 
                                value="Lao động {worker_name} (ID: {worker_id}) đã đạt mốc {required_days} ngày công của chiến dịch {job_title}.">
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            notifIndex++;
        }

        function removeNotificationRow(index) {
            const row = document.getElementById(`notif-${index}`);
            if (row) row.remove();
            
            const container = document.getElementById('notifications-container');
            if (container.querySelectorAll('.notification-row').length === 0) {
                container.innerHTML = `
                    <div class="text-center py-3 text-muted" id="no-notifications-alert">
                        <i class="fas fa-info-circle text-info me-1"></i> Chưa có cấu hình mốc công nào. Nhấp "Thêm mốc thông báo" để cấu hình nhận cảnh báo tự động.
                    </div>
                `;
            }
        }
    </script>

    {{-- Right column --}}
    <div class="col-lg-4">
        {{-- Card: Thông tin đăng tin --}}
        <div class="tech-card mb-4">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-cog me-2"></i> Cài đặt đăng tin
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Người quản lý</label>
                    <select name="manager_id" id="manager-select" class="@error('manager_id') is-invalid @enderror">
                        <option value="">— Chọn người quản lý —</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}"
                                {{ old('manager_id', $jobPosting->manager_id ?? '') == $manager->id ? 'selected' : '' }}>
                                {{ $manager->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('manager_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nhà máy</label>
                    <select name="factory_id" class="form-select @error('factory_id') is-invalid @enderror">
                        <option value="">— Chọn nhà máy —</option>
                        @foreach ($factories as $factory)
                            <option value="{{ $factory->id }}"
                                {{ old('factory_id', $jobPosting->factory_id ?? '') == $factory->id ? 'selected' : '' }}>
                                {{ $factory->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('factory_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Ngày đăng</label>
                    <input type="date" name="posted_date"
                        class="form-control @error('posted_date') is-invalid @enderror"
                        value="{{ old('posted_date', isset($jobPosting) && $jobPosting->posted_date ? $jobPosting->posted_date->format('Y-m-d') : date('Y-m-d')) }}">
                    @error('posted_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Thời gian tuyển</label>
                    <input type="text" name="recruitment_period"
                        class="form-control @error('recruitment_period') is-invalid @enderror"
                        value="{{ old('recruitment_period', $jobPosting->recruitment_period ?? '') }}"
                        placeholder="Ví dụ: 3 tháng">
                    @error('recruitment_period')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Trạng thái</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="đang tuyển"
                            {{ old('status', $jobPosting->status ?? 'đang tuyển') == 'đang tuyển' ? 'selected' : '' }}>
                            Đang tuyển</option>
                        <option value="tạm dừng"
                            {{ old('status', $jobPosting->status ?? '') == 'tạm dừng' ? 'selected' : '' }}>Tạm dừng
                        </option>
                        <option value="đã đóng"
                            {{ old('status', $jobPosting->status ?? '') == 'đã đóng' ? 'selected' : '' }}>Đã đóng
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex flex-column gap-2">
            <button type="submit" class="btn btn-primary fw-bold">
                <i class="fas fa-save me-1"></i> Lưu tin tuyển dụng
            </button>
            <a href="{{ route('admin.job-postings.index', ['scope' => request('scope')]) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.tiny.cloud/1/bfc0ulvfo0qc9sk6dj9lheh9hd2c4c78t2nys85amgq72h4r/tinymce/8/tinymce.min.js"
        referrerpolicy="origin" crossorigin="anonymous"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Initialize existing Tom Select elements for departments
            document.querySelectorAll('.dept-select-ts').forEach(el => {
                new TomSelect(el, {
                    plugins: ['remove_button'],
                    placeholder: 'Chọn phòng ban...',
                    persist: false,
                    create: false,
                });
            });

            // Prevent Bootstrap dropdown issues with TinyMCE (if it is placed in a modal someday)
            document.addEventListener('focusin', (e) => {
                if (e.target.closest(
                        ".tox-tinymce, .tox-tinymce-aux, .moxman-window, .tam-assetmanager-root") !==
                    null) {
                    e.stopImmediatePropagation();
                }
            });

            tinymce.init({
                selector: '.tinymce-editor',
                height: 400,
                menubar: true,
                relative_urls: false,
                remove_script_host: false,
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount', 'emoticons'
                ],
                toolbar: 'undo redo | blocks fontfamily fontsize | ' +
                    'bold italic underline strikethrough forecolor backcolor | alignleft aligncenter ' +
                    'alignright alignjustify | bullist numlist outdent indent | ' +
                    'image media link | table charmap emoticons | ' +
                    'removeformat fullscreen code | help',
                font_family_formats: 'Montserrat=montserrat,sans-serif; Inter=inter,sans-serif; Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Tahoma=tahoma,arial,helvetica,sans-serif; Times New Roman=times new roman,times; Verdana=verdana,geneva; Georgia=georgia,times new roman,times,serif;',
                content_css: [
                    'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700;800&display=swap'
                ],
                content_style: 'body { font-family:Inter,Montserrat,Helvetica,Arial,sans-serif; font-size:14px }',
                promotion: false
            });
        });
    </script>
@endpush
