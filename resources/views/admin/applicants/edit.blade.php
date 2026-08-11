@extends('layouts.admin')
@section('title', 'Chỉnh sửa Ứng viên')
@section('content')

    <div class="container-fluid py-4 col-lg-11">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1 text-gray-800 fw-bold">Chỉnh sửa Ứng viên</h4>
                <p class="text-muted small mb-0">Cập nhật thông tin hồ sơ ứng viên</p>
            </div>
            <a href="{{ route('admin.applicants.index') }}" class="btn btn-light border text-muted fw-bold rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Quay lại
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger shadow-sm rounded-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.applicants.update', $worker->id) }}" method="POST" enctype="multipart/form-data"
            id="form-applicant">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-lg-8">
                    {{-- Card: Thông tin cá nhân --}}
                    <div class="tech-card mb-4">
                        <div class="tech-header"
                            style="background: linear-gradient(135deg, #36b9cc 0%, #1a8a9c 100%); padding: 16px 20px;">
                            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                                <i class="fas fa-user-edit me-2"></i> Thông tin cá nhân
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Họ và tên <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $worker->name) }}" required placeholder="Ví dụ: Nguyễn Văn A">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Số điện thoại</label>
                                    <input type="text" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        value="{{ old('phone', $worker->phone) }}" placeholder="09xxxxxxxx">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Email</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $worker->email) }}" placeholder="email@example.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Giới tính</label>
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">— Chọn —</option>
                                        <option value="nam"
                                            {{ old('gender', $worker->gender) == 'nam' ? 'selected' : '' }}>Nam</option>
                                        <option value="nữ"
                                            {{ old('gender', $worker->gender) == 'nữ' ? 'selected' : '' }}>Nữ</option>
                                        <option value="khác"
                                            {{ old('gender', $worker->gender) == 'khác' ? 'selected' : '' }}>Khác</option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">CCCD</label>
                                    <input type="text" name="id_card"
                                        class="form-control @error('id_card') is-invalid @enderror"
                                        value="{{ old('id_card', $worker->id_card) }}" placeholder="Nhập số CCCD">
                                    @error('id_card')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Hình thức làm
                                        việc</label>
                                    <input type="text" name="work_type"
                                        class="form-control @error('work_type') is-invalid @enderror"
                                        value="{{ old('work_type', $worker->work_type) }}"
                                        placeholder="VD: Toàn thời gian, Thời vụ...">
                                    @error('work_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Địa chỉ</label>
                                    <input type="text" name="address"
                                        class="form-control @error('address') is-invalid @enderror"
                                        value="{{ old('address', $worker->address) }}"
                                        placeholder="Số nhà, đường, phường, quận...">
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Ghi chú</label>
                                    <textarea name="note" rows="3" class="form-control @error('note') is-invalid @enderror"
                                        placeholder="Ghi chú thêm...">{{ old('note', $worker->note) }}</textarea>
                                    @error('note')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Tệp CV (PDF)</label>
                                    <input type="file" name="cv_file"
                                        class="form-control @error('cv_file') is-invalid @enderror" accept=".pdf">
                                    @if ($worker->cv_file)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $worker->cv_file) }}" target="_blank"
                                                class="small text-info fw-bold">
                                                <i class="fas fa-file-pdf me-1"></i> Xem CV hiện tại
                                            </a>
                                        </div>
                                    @endif
                                    @error('cv_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                        <h6 class="fw-bold text-primary mb-0">Xác thực CCCD (Tùy chọn)</h6>
                                        <button type="button" onclick="scanCCCD()"
                                            class="btn btn-warning fw-bold shadow-sm btn-sm px-3 py-2 rounded-3">
                                            <i class="fas fa-magic me-2"></i> Tự động điền
                                        </button>
                                    </div>

                                    <style>
                                        .cccd-upload-card {
                                            border: 1px solid #e3e6f0;
                                            border-radius: 0.5rem;
                                            padding: 1.5rem;
                                            background: #fafafa;
                                        }

                                        .cccd-preview-box {
                                            width: 100%;
                                            max-width: 250px;
                                            height: 200px;
                                            margin: 0 auto 1.5rem;
                                            border-radius: 0.5rem;
                                            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
                                            background: #fff;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            overflow: hidden;
                                            border: 1px solid #f8f9fc;
                                        }

                                        .cccd-preview-box i {
                                            font-size: 6rem;
                                            color: #eaecf4;
                                        }

                                        .cccd-upload-trigger {
                                            border: 1px dashed #b7b9cc;
                                            background: #fff;
                                            border-radius: 0.5rem;
                                            padding: 1.25rem;
                                            text-align: center;
                                            cursor: pointer;
                                            transition: all 0.2s;
                                        }

                                        .cccd-upload-trigger:hover {
                                            background: #f8f9fc;
                                            border-color: #858796;
                                        }

                                        .btn-choose-img {
                                            display: inline-flex;
                                            align-items: center;
                                            padding: 0.375rem 1.25rem;
                                            border-radius: 50rem;
                                            background: #f0f8ff;
                                            color: #0056b3;
                                            border: 1px solid #cce5ff;
                                            font-weight: 600;
                                            font-size: 0.875rem;
                                            margin-bottom: 0.5rem;
                                        }
                                    </style>

                                    <div class="row g-4">
                                        <!-- Mặt trước -->
                                        <div class="col-md-6">
                                            <div class="text-center mb-2 fw-bold text-muted small text-uppercase">Ảnh mặt
                                                trước</div>
                                            <div class="cccd-upload-card">
                                                <div class="cccd-preview-box">
                                                    <img id="preview_front"
                                                        src="{{ $worker->id_card_front ? asset('storage/' . $worker->id_card_front) : '' }}"
                                                        alt="Mặt trước"
                                                        style="display: {{ $worker->id_card_front ? 'block' : 'none' }}; width: 100%; height: 100%; object-fit: contain;">
                                                    <i class="fas fa-image" id="icon_front"
                                                        style="display: {{ $worker->id_card_front ? 'none' : 'block' }};"></i>
                                                </div>
                                                <div class="cccd-upload-trigger"
                                                    onclick="document.getElementById('id_card_front').click()">
                                                    <input type="file" name="id_card_front" id="id_card_front"
                                                        class="d-none @error('id_card_front') is-invalid @enderror"
                                                        accept="image/*"
                                                        onchange="previewCCCD(this, 'preview_front', 'icon_front', 'filename_front')">
                                                    <div class="btn-choose-img">
                                                        <i class="fas fa-upload me-2"></i> Chọn ảnh mới
                                                    </div>
                                                    <div class="small text-muted" id="filename_front">
                                                        {{ $worker->id_card_front ? 'Đã có file hiện tại' : 'Chưa chọn file mới' }}
                                                    </div>
                                                </div>
                                                @error('id_card_front')
                                                    <div class="text-danger small mt-2 text-center">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Mặt sau -->
                                        <div class="col-md-6">
                                            <div class="text-center mb-2 fw-bold text-muted small text-uppercase">Ảnh mặt
                                                sau</div>
                                            <div class="cccd-upload-card">
                                                <div class="cccd-preview-box">
                                                    <img id="preview_back"
                                                        src="{{ $worker->id_card_back ? asset('storage/' . $worker->id_card_back) : '' }}"
                                                        alt="Mặt sau"
                                                        style="display: {{ $worker->id_card_back ? 'block' : 'none' }}; width: 100%; height: 100%; object-fit: contain;">
                                                    <i class="fas fa-image" id="icon_back"
                                                        style="display: {{ $worker->id_card_back ? 'none' : 'block' }};"></i>
                                                </div>
                                                <div class="cccd-upload-trigger"
                                                    onclick="document.getElementById('id_card_back').click()">
                                                    <input type="file" name="id_card_back" id="id_card_back"
                                                        class="d-none @error('id_card_back') is-invalid @enderror"
                                                        accept="image/*"
                                                        onchange="previewCCCD(this, 'preview_back', 'icon_back', 'filename_back')">
                                                    <div class="btn-choose-img">
                                                        <i class="fas fa-upload me-2"></i> Chọn ảnh mới
                                                    </div>
                                                    <div class="small text-muted" id="filename_back">
                                                        {{ $worker->id_card_back ? 'Đã có file hiện tại' : 'Chưa chọn file mới' }}
                                                    </div>
                                                </div>
                                                @error('id_card_back')
                                                    <div class="text-danger small mt-2 text-center">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <div id="scan-feedback" class="text-primary fw-bold small mt-3 d-none">
                                            <i class="fas fa-spinner fa-spin me-1"></i> Đang trích xuất thông tin từ ảnh...
                                            Vui lòng đợi.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    {{-- Card: Thông tin hệ thống --}}
                    <div class="tech-card mb-4">
                        <div class="tech-header"
                            style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                                <i class="fas fa-briefcase me-2"></i> Thông tin tuyển dụng
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Trạng thái <span
                                        class="text-danger">*</span></label>
                                <select name="status"
                                    class="form-select tom-select @error('status') is-invalid @enderror" required>
                                    @php
                                        $statuses = [
                                            'chưa liên hệ',
                                            'Đang chăm sóc',
                                            'Hẹn lịch phỏng vấn',
                                            'Tham gia phỏng vấn',
                                            'Phỏng vấn thành công',
                                            'Trúng tuyển',
                                            'Không trúng tuyển',
                                            'Từ chối',
                                            'Nhận việc',
                                            'Đang làm',
                                            'Nghỉ làm'
                                        ];
                                    @endphp
                                    @foreach ($statuses as $st)
                                        <option value="{{ $st }}"
                                            {{ old('status', $worker->status) == $st ? 'selected' : '' }}>
                                            {{ $st }}</option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nhu cầu</label>
                                <select name="demand" class="form-select @error('demand') is-invalid @enderror">
                                    <option value="Việc làm trong nước" {{ old('demand', $worker->demand) == 'Việc làm trong nước' ? 'selected' : '' }}>Việc làm trong nước</option>
                                    <option value="Xuất khẩu" {{ old('demand', $worker->demand) == 'Xuất khẩu' ? 'selected' : '' }}>Xuất khẩu</option>
                                    <option value="Du học" {{ old('demand', $worker->demand) == 'Du học' ? 'selected' : '' }}>Du học</option>
                                    <option value="Khóa học" {{ old('demand', $worker->demand) == 'Khóa học' ? 'selected' : '' }}>Khóa học</option>
                                </select>
                                @error('demand')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Chiến dịch</label>
                                <select name="job_posting_id"
                                    class="form-select tom-select @error('job_posting_id') is-invalid @enderror">
                                    <option value="">— Chọn tin —</option>
                                    @foreach ($jobPostings as $job)
                                        <option value="{{ $job->id }}"
                                            {{ old('job_posting_id', $worker->job_posting_id) == $job->id ? 'selected' : '' }}>
                                            {{ $job->name }}</option>
                                    @endforeach
                                </select>
                                @error('job_posting_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nhân viên phụ
                                    trách</label>
                                <select name="recruiter_id"
                                    class="form-select tom-select @error('recruiter_id') is-invalid @enderror">
                                    <option value="">— Không có —</option>
                                    @foreach ($recruiters as $recruiter)
                                        <option value="{{ $recruiter->id }}"
                                            {{ old('recruiter_id', $worker->recruiter_id) == $recruiter->id ? 'selected' : '' }}>
                                            {{ $recruiter->name }}</option>
                                    @endforeach
                                </select>
                                @error('recruiter_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nguồn ứng viên</label>
                                <input type="text" name="source"
                                    class="form-control @error('source') is-invalid @enderror"
                                    value="{{ old('source', $worker->source) }}" placeholder="VD: FB, Zalo, Website...">
                                @error('source')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Thị trường</label>
                                <input type="text" name="market"
                                    class="form-control @error('market') is-invalid @enderror"
                                    value="{{ old('market', $worker->market) }}" placeholder="VD: Nhật Bản, Hàn Quốc...">
                                @error('market')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Ngày phỏng vấn</label>
                                <input type="datetime-local" name="interview_time"
                                    class="form-control @error('interview_time') is-invalid @enderror"
                                    value="{{ old('interview_time', $worker->interview_time ? \Carbon\Carbon::parse($worker->interview_time)->format('Y-m-d\TH:i') : '') }}">
                                @error('interview_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Ngày nhận việc</label>
                                <input type="date" name="onboarding_date"
                                    class="form-control @error('onboarding_date') is-invalid @enderror"
                                    value="{{ old('onboarding_date', $worker->onboarding_date ? \Carbon\Carbon::parse($worker->onboarding_date)->format('Y-m-d') : '') }}">
                                @error('onboarding_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Ngày liên hệ</label>
                                <input type="date" name="contact_date"
                                    class="form-control @error('contact_date') is-invalid @enderror"
                                    value="{{ old('contact_date', $worker->contact_date ? \Carbon\Carbon::parse($worker->contact_date)->format('Y-m-d') : '') }}">
                                @error('contact_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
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
                                <label class="form-label fw-bold small text-muted text-uppercase">Nhà máy</label>
                                <select name="factory_id"
                                    class="form-select tom-select @error('factory_id') is-invalid @enderror">
                                    <option value="">— Chưa gắn nhà máy —</option>
                                    @foreach ($factories as $factory)
                                        <option value="{{ $factory->id }}"
                                            {{ old('factory_id', $worker->factory_id) == $factory->id ? 'selected' : '' }}>
                                            {{ $factory->name }}</option>
                                    @endforeach
                                </select>
                                @error('factory_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Thời gian tính
                                    phí</label>
                                <select name="charge_time"
                                    class="form-select @error('charge_time') is-invalid @enderror">
                                    <option value="">— Chưa xác định —</option>
                                    <option value="Đang tính phí"
                                        {{ old('charge_time', $worker->charge_time) == 'Đang tính phí' ? 'selected' : '' }}>
                                        Đang tính phí</option>
                                    <option value="Hết thời gian tính phí"
                                        {{ old('charge_time', $worker->charge_time) == 'Hết thời gian tính phí' ? 'selected' : '' }}>
                                        Hết thời gian tính phí</option>
                                </select>
                                @error('charge_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Đánh giá</label>
                                <select name="evaluation" class="form-select @error('evaluation') is-invalid @enderror">
                                    <option value="">— Chưa đánh giá —</option>
                                    <option value="Data chất lượng"
                                        {{ old('evaluation', $worker->evaluation) == 'Data chất lượng' ? 'selected' : '' }}>
                                        Data chất lượng</option>
                                    <option value="Data không chất lượng"
                                        {{ old('evaluation', $worker->evaluation) == 'Data không chất lượng' ? 'selected' : '' }}>
                                        Data không chất lượng</option>
                                    <option value="Data khác"
                                        {{ old('evaluation', $worker->evaluation) == 'Data khác' ? 'selected' : '' }}>Data
                                        khác</option>
                                </select>
                                @error('evaluation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Mô tả cuộc gọi</label>
                                <textarea name="call_description" rows="2"
                                    class="form-control @error('call_description') is-invalid @enderror"
                                    placeholder="Ghi chú nội dung trao đổi khi gọi điện...">{{ old('call_description', $worker->call_description) }}</textarea>
                                @error('call_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4" style="border-top: 1px dashed #e3e6f0;">

                            <div class="d-grid gap-2">
                                <button type="submit"
                                    class="btn btn-primary py-2 fw-bold d-flex justify-content-center align-items-center">
                                    <i class="fas fa-save me-2"></i> Lưu thay đổi
                                </button>
                                <a href="{{ route('admin.applicants.index') }}"
                                    class="btn btn-light text-muted border py-2 fw-bold d-flex justify-content-center align-items-center">
                                    Hủy & Quay lại
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.tom-select').forEach(el => {
                new TomSelect(el, {
                    allowEmptyOption: true,
                    placeholder: '— Chọn —'
                });
            });
        });

        async function scanCCCD() {
            const frontImage = document.getElementById('id_card_front').files[0];

            if (!frontImage) {
                alert('Vui lòng chọn ảnh CCCD mặt trước để đọc thông tin!');
                return;
            }

            const feedback = document.getElementById('scan-feedback');
            feedback.classList.remove('d-none');
            feedback.innerHTML =
                '<i class="fas fa-spinner fa-spin me-1"></i> Đang gửi lên AI trích xuất thông tin... Vui lòng đợi trong giây lát.';

            const formData = new FormData();
            formData.append('image', frontImage);

            try {
                const response = await fetch('{{ route('admin.api.ocr.cccd') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    feedback.innerHTML =
                        '<i class="fas fa-check-circle text-success me-1"></i> <strong>Xong!</strong> Đã tự động điền thông tin.';
                    setTimeout(() => feedback.classList.add('d-none'), 5000);

                    const data = result.data;
                    if (data.name) document.getElementById('name').value = data.name;
                    if (data.id_card) document.getElementById('id_card').value = data.id_card;
                    if (data.address) document.getElementById('address').value = data.address;

                    if (data.gender) {
                        let mappedGender = 'nam';
                        if (data.gender.toLowerCase().includes('nữ')) mappedGender = 'nữ';
                        const genderSelect = document.getElementById('gender');
                        if (genderSelect) {
                            genderSelect.value = mappedGender;
                            // Update TomSelect if initialized
                            if (genderSelect.tomselect) genderSelect.tomselect.setValue(mappedGender);
                        }
                    }
                } else {
                    feedback.innerHTML =
                        `<i class="fas fa-exclamation-triangle text-danger me-1"></i> Thất bại: ${result.message || 'Lỗi nhận diện ảnh'}`;
                }
            } catch (error) {
                console.error('OCR Error:', error);
                feedback.innerHTML =
                    '<i class="fas fa-exclamation-triangle text-danger me-1"></i> Lỗi mạng hoặc máy chủ không phản hồi.';
            }
        }

        // Preview image CCCD function
        function previewCCCD(input, previewId, iconId, filenameId) {
            const preview = document.getElementById(previewId);
            const icon = document.getElementById(iconId);
            const filename = document.getElementById(filenameId);

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                filename.textContent = input.files[0].name;

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    icon.style.display = 'none';
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                // If user cancels file selection, we should probably hide the preview if there wasn't a previous image
                // But considering it's an edit form, hiding it completely might hide the existing image if they cancel.
                // For simplicity, we just keep the current preview.
                filename.textContent = 'Đã hủy chọn file mới';
            }
        }
    </script>
@endsection
