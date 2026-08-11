<div class="row g-4">
    <div class="col-lg-8">
        {{-- Card: Thông tin cơ bản --}}
        <div class="tech-card mb-4">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #36b9cc 0%, #1a8a9c 100%); padding: 16px 20px;">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-user-edit me-2"></i> Thông tin cá nhân lao động
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-muted text-uppercase">Họ và tên <span
                                class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $worker->name ?? '') }}" required placeholder="Ví dụ: Nguyễn Văn A">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $worker->phone ?? '') }}" placeholder="Ví dụ: 09xxxxxxxx">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Căn cước công dân</label>
                        <input type="text" name="id_card" class="form-control @error('id_card') is-invalid @enderror"
                            value="{{ old('id_card', $worker->id_card ?? '') }}" placeholder="Nhập số CCCD/CMT">
                        @error('id_card')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Địa chỉ</label>
                        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                            value="{{ old('address', $worker->address ?? '') }}"
                            placeholder="Số nhà, đường, phường, quận...">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Giới tính <span
                                class="text-danger">*</span></label>
                        <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="">— Chọn giới tính —</option>
                            <option value="nam"
                                {{ old('gender', $worker->gender ?? '') == 'nam' ? 'selected' : '' }}>Nam</option>
                            <option value="nữ" {{ old('gender', $worker->gender ?? '') == 'nữ' ? 'selected' : '' }}>
                                Nữ</option>
                            <option value="khác"
                                {{ old('gender', $worker->gender ?? '') == 'khác' ? 'selected' : '' }}>Khác</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Hình thức làm việc</label>
                        <input type="text" name="work_type"
                            class="form-control @error('work_type') is-invalid @enderror"
                            value="{{ old('work_type', $worker->work_type ?? '') }}"
                            placeholder="VD: Toàn thời gian, Thời vụ...">
                        @error('work_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Ngày nhận việc</label>
                        <input type="date" name="onboarding_date"
                            class="form-control @error('onboarding_date') is-invalid @enderror"
                            value="{{ old('onboarding_date', $worker->onboarding_date ? $worker->onboarding_date->format('Y-m-d') : '') }}">
                        @error('onboarding_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Thời gian tính phí</label>
                        <select name="charge_time" class="form-select @error('charge_time') is-invalid @enderror">
                            <option value="">— Chưa xác định —</option>
                            <option value="Đang tính phí"
                                {{ old('charge_time', $worker->charge_time ?? '') == 'Đang tính phí' ? 'selected' : '' }}>
                                Đang tính phí</option>
                            <option value="Hết thời gian tính phí"
                                {{ old('charge_time', $worker->charge_time ?? '') == 'Hết thời gian tính phí' ? 'selected' : '' }}>
                                Hết thời gian tính phí</option>
                        </select>
                        @error('charge_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Mật khẩu mới</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                            placeholder="{{ isset($worker) ? 'Để trống nếu không muốn đổi' : 'Nhập mật khẩu cho lao động' }}">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror"
                            placeholder="{{ isset($worker) ? 'Để trống nếu không muốn đổi' : 'Xác nhận lại mật khẩu' }}">
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Card: Thông tin lương thưởng (Hiển thị từ chiến dịch) --}}
        <div class="tech-card mb-4" id="salary-info-card" style="display: none;">
            <div class="tech-header d-flex justify-content-between align-items-center"
                style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding: 16px 20px;">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-money-bill-wave me-2"></i> Chế độ Lương thưởng (Theo chiến dịch)
                </h6>
                <button type="button" class="btn btn-sm btn-light fw-bold shadow-sm" id="btn-create-expense" style="display: none;" onclick="openProposalModal()">
                    <i class="fas fa-file-signature me-1 text-primary"></i> Đề xuất
                </button>
            </div>
            <div class="card-body p-4">
                <div id="salary-details-list" class="row g-3">
                    {{-- Sẽ được điền bằng JS --}}
                </div>
            </div>
        </div>



        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const jobPostingSelect = document.querySelector('select[name="job_posting_id"]');
                const salaryCard = document.getElementById('salary-info-card');
                const salaryList = document.getElementById('salary-details-list');
                const btnCreateExpense = document.getElementById('btn-create-expense');
                const workerNameInput = document.querySelector('input[name="name"]');

                let selectedSalaries = [];

                window.openProposalModal = function() {
                    const selectedCheckboxes = document.querySelectorAll('.salary-checkbox:checked');
                    if (selectedCheckboxes.length === 0) {
                        alert('Vui lòng chọn ít nhất một mục lương/thưởng!');
                        return;
                    }

                    let total = 0;
                    let titles = [];
                    selectedCheckboxes.forEach(cb => {
                        total += parseFloat(cb.dataset.amount);
                        titles.push(cb.dataset.title);
                    });

                    const workerName = workerNameInput ? workerNameInput.value : '---';
                    document.getElementById('proposal_amount').value = total;
                    document.getElementById('proposal_title').value = 'Đề xuất chi lương thưởng - ' + workerName;
                    document.getElementById('proposal_content').value = 'Đề xuất chi lương thưởng cho lao động ' + workerName + ':\n- ' + titles.join('\n- ') + '\nTổng tiền: ' + total.toLocaleString('vi-VN') + ' VNĐ';

                    const modal = new bootstrap.Modal(document.getElementById('workerProposalModal'));
                    modal.show();
                }

                function fetchSalaries(jobId) {
                    if (!jobId) {
                        salaryCard.style.display = 'none';
                        return;
                    }

                    fetch(`/admin/job-postings/${jobId}/salaries`)
                        .then(response => response.json())
                        .then(data => {
                            salaryList.innerHTML = '';
                            if (data && data.length > 0) {
                                data.forEach(salary => {
                                    const col = document.createElement('div');
                                    col.className = 'col-md-6 mb-2';
                                    col.innerHTML = `
                                        <div class="p-3 rounded-3 bg-light border-start border-4 ${salary.is_bonus ? 'border-warning' : 'border-success'} h-100 d-flex align-items-center">
                                            <div class="form-check me-3">
                                                <input class="form-check-input salary-checkbox" type="checkbox" 
                                                    data-title="${salary.title}" 
                                                    data-amount="${salary.amount}"
                                                    onchange="updateBtnVisibility()">
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="small text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">${salary.title}</div>
                                                <div class="fw-bold text-dark">${salary.amount}</div>
                                            </div>
                                        </div>
                                    `;
                                    salaryList.appendChild(col);
                                });
                                salaryCard.style.display = 'block';
                                updateBtnVisibility();
                            } else {
                                salaryCard.style.display = 'none';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching salaries:', error);
                            salaryCard.style.display = 'none';
                        });
                }

                window.updateBtnVisibility = function() {
                    const selectedCount = document.querySelectorAll('.salary-checkbox:checked').length;
                    btnCreateExpense.style.display = selectedCount > 0 ? 'block' : 'none';
                }

                if (jobPostingSelect) {
                    if (jobPostingSelect.tomselect) {
                        jobPostingSelect.tomselect.on('change', function(value) {
                            fetchSalaries(value);
                        });
                    } else {
                        jobPostingSelect.addEventListener('change', function() {
                            fetchSalaries(this.value);
                        });
                    }

                    if (jobPostingSelect.value) {
                        fetchSalaries(jobPostingSelect.value);
                    }
                }
            });
        </script>
    </div>

    <div class="col-lg-4">
        {{-- Card: Thông tin ứng tuyển & Quản lý --}}
        <div class="tech-card mb-4">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-briefcase me-2"></i> Thông tin hệ thống
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Trạng thái <span
                            class="text-danger">*</span></label>
                    <select name="status"
                        class="form-select fw-bold text-dark tom-select @error('status') is-invalid @enderror" required>
                        <option value="Đang làm"
                            {{ old('status', $worker->status ?? '') == 'Đang làm' ? 'selected' : '' }}>Đang làm
                        </option>
                        <option value="Đã nghỉ"
                            {{ old('status', $worker->status ?? '') == 'Đã nghỉ' ? 'selected' : '' }}>Đã nghỉ</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Chiến dịch</label>
                    <select name="job_posting_id"
                        class="form-select tom-select @error('job_posting_id') is-invalid @enderror">
                        <option value="">— Không gắn tin nào —</option>
                        @foreach ($jobPostings as $job)
                            <option value="{{ $job->id }}"
                                {{ old('job_posting_id', $worker->job_posting_id ?? '') == $job->id ? 'selected' : '' }}>
                                {{ $job->name }}</option>
                        @endforeach
                    </select>
                    @error('job_posting_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Người phụ trách TD</label>
                    <select name="recruiter_id"
                        class="form-select tom-select @error('recruiter_id') is-invalid @enderror">
                        <option value="">— Không có —</option>
                        @foreach ($recruiters as $recruiter)
                            <option value="{{ $recruiter->id }}"
                                {{ old('recruiter_id', $worker->recruiter_id ?? '') == $recruiter->id ? 'selected' : '' }}>
                                {{ $recruiter->name }}</option>
                        @endforeach
                    </select>
                    @error('recruiter_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Phòng ban phụ trách</label>
                    @php
                        $selectedDepts = old('department_id', is_array($worker->department_id) ? $worker->department_id : (is_numeric($worker->department_id) ? [$worker->department_id] : []));
                    @endphp
                    <select name="department_id[]"
                        class="form-select tom-select @error('department_id') is-invalid @enderror" multiple>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}"
                                {{ in_array($dept->id, $selectedDepts) ? 'selected' : '' }}>
                                {{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Nhà máy làm việc</label>
                    <select name="factory_id"
                        class="form-select tom-select @error('factory_id') is-invalid @enderror">
                        <option value="">— Chưa gắn nhà máy —</option>
                        @foreach ($factories as $factory)
                            <option value="{{ $factory->id }}"
                                {{ old('factory_id', $worker->factory_id ?? '') == $factory->id ? 'selected' : '' }}>
                                {{ $factory->name }}</option>
                        @endforeach
                    </select>
                    @error('factory_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Nguồn ứng viên</label>
                    <input type="text" name="source" class="form-control @error('source') is-invalid @enderror"
                        value="{{ old('source', $worker->source ?? '') }}"
                        placeholder="VD: FB, Bạn bè giới thiệu...">
                    @error('source')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Thị trường</label>
                    <input type="text" name="market" class="form-control @error('market') is-invalid @enderror"
                        value="{{ old('market', $worker->market ?? '') }}"
                        placeholder="VD: Nhật Bản, Hàn Quốc...">
                    @error('market')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4" style="border-top: 1px dashed #e3e6f0;">

                <div class="d-grid gap-2">
                    <button type="submit"
                        class="btn btn-primary py-2 fw-bold d-flex justify-content-center align-items-center">
                        <i class="fas fa-save me-2"></i> {{ isset($worker) ? 'Cập nhật' : 'Lưu thông tin' }}
                    </button>
                    <a href="{{ route('admin.workers.index') }}"
                        class="btn btn-light text-muted border py-2 fw-bold d-flex justify-content-center align-items-center">
                        Hủy & Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
