@extends('layouts.admin')
@section('title', $title)
@section('content')

    <div class="container-fluid py-4 col-lg-11">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1 text-gray-800 fw-bold">{{ $title }}</h4>
                <p class="text-muted small mb-0">Nhập thông tin cho danh mục {{ $demand }}</p>
            </div>
            <a href="{{ route($routePrefix . '.index') }}" class="btn btn-light border text-muted fw-bold rounded-pill px-4">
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

        <form action="{{ route($routePrefix . '.store') }}" method="POST" enctype="multipart/form-data"
            id="form-specialized">
            @csrf
            <div class="row g-4">
                <div class="col-lg-8">
                    {{-- Card: Thông tin cá nhân --}}
                    <div class="tech-card mb-4">
                        <div class="tech-header"
                            style="background: linear-gradient(135deg, #36b9cc 0%, #1a8a9c 100%); padding: 16px 20px;">
                            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                                <i class="fas fa-user-edit me-2"></i> Thông tin khách hàng
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Họ và tên <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                        required placeholder="Ví dụ: Nguyễn Văn A">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Tin tuyển dụng</label>
                                    <select name="job_posting_id"
                                        class="form-select tom-select @error('job_posting_id') is-invalid @enderror">
                                        <option value="">— Chọn tin tuyển dụng —</option>
                                        @foreach ($jobPostings as $job)
                                            <option value="{{ $job->id }}"
                                                {{ old('job_posting_id') == $job->id ? 'selected' : '' }}>
                                                {{ $job->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('job_posting_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Số điện thoại</label>
                                    <input type="text" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        value="{{ old('phone') }}" placeholder="09xxxxxxxx">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Email</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="email@example.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Giới tính</label>
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">— Chọn —</option>
                                        <option value="nam" {{ old('gender') == 'nam' ? 'selected' : '' }}>Nam</option>
                                        <option value="nữ" {{ old('gender') == 'nữ' ? 'selected' : '' }}>Nữ</option>
                                        <option value="khác" {{ old('gender') == 'khác' ? 'selected' : '' }}>Khác
                                        </option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Ngày phỏng vấn</label>
                                    <input type="datetime-local" name="interview_time"
                                        class="form-control @error('interview_time') is-invalid @enderror"
                                        value="{{ old('interview_time') }}">
                                    @error('interview_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Ngày liên hệ</label>
                                    <input type="date" name="contact_date"
                                        class="form-control @error('contact_date') is-invalid @enderror"
                                        value="{{ old('contact_date') }}">
                                    @error('contact_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Địa chỉ liên
                                        hệ</label>
                                    <input type="text" name="address"
                                        class="form-control @error('address') is-invalid @enderror"
                                        value="{{ old('address') }}" placeholder="Số nhà, đường, tỉnh thành...">
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">File CV (PDF)</label>
                                    <input type="file" name="cv_file"
                                        class="form-control @error('cv_file') is-invalid @enderror" accept=".pdf">
                                    @error('cv_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Ghi chú chi
                                        tiết</label>
                                    <textarea name="note" rows="3" class="form-control @error('note') is-invalid @enderror"
                                        placeholder="Ghi chú thêm về nhu cầu khách hàng...">{{ old('note') }}</textarea>
                                    @error('note')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="tech-card mb-4">
                        <div class="tech-header"
                            style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                                <i class="fas fa-cog me-2"></i> Trạng thái & Quản lý
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Trạng thái xử lý <span
                                        class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror"
                                    required>
                                    @php $statuses = ['khách phát sinh', 'Đang chăm sóc', 'không có nhu cầu nữa', 'đã đăng kí']; @endphp
                                    @foreach ($statuses as $st)
                                        <option value="{{ $st }}"
                                            {{ old('status', 'khách phát sinh') == $st ? 'selected' : '' }}>
                                            {{ $st }}</option>
                                    @endforeach
                                </select>
                                @error('status')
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
                                            {{ old('recruiter_id') == $recruiter->id ? 'selected' : '' }}>
                                            {{ $recruiter->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Phòng ban phụ trách</label>
                                @php
                                    $selectedDepts = old('department_id', []);
                                    if (!is_array($selectedDepts)) {
                                        $selectedDepts = [$selectedDepts];
                                    }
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
                                <label class="form-label fw-bold small text-muted text-uppercase">Nguồn thông tin</label>
                                <input type="text" name="source"
                                    class="form-control @error('source') is-invalid @enderror"
                                    value="{{ old('source') }}" placeholder="VD: Facebook, Website, Giới thiệu...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Thị trường</label>
                                <input type="text" name="market"
                                    class="form-control @error('market') is-invalid @enderror"
                                    value="{{ old('market') }}" placeholder="VD: Nhật Bản, Hàn Quốc...">
                                @error('market')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Đánh giá</label>
                                <select name="evaluation" class="form-select @error('evaluation') is-invalid @enderror">
                                    <option value="">— Chưa đánh giá —</option>
                                    <option value="Data chất lượng"
                                        {{ old('evaluation') == 'Data chất lượng' ? 'selected' : '' }}>Data chất lượng
                                    </option>
                                    <option value="Data không chất lượng"
                                        {{ old('evaluation') == 'Data không chất lượng' ? 'selected' : '' }}>Data không
                                        chất lượng</option>
                                    <option value="Data khác" {{ old('evaluation') == 'Data khác' ? 'selected' : '' }}>
                                        Data khác</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Mô tả cuộc gọi</label>
                                <textarea name="call_description" rows="2"
                                    class="form-control @error('call_description') is-invalid @enderror"
                                    placeholder="Ghi chú nội dung trao đổi khi gọi điện...">{{ old('call_description') }}</textarea>
                            </div>

                            <hr class="my-4" style="border-top: 1px dashed #e3e6f0;">

                            <div class="d-grid gap-2">
                                <button type="submit"
                                    class="btn btn-primary py-2 fw-bold d-flex justify-content-center align-items-center">
                                    <i class="fas fa-save me-2"></i> Lưu hồ sơ
                                </button>
                                <a href="{{ route($routePrefix . '.index') }}"
                                    class="btn btn-light text-muted border py-2 fw-bold d-flex justify-content-center align-items-center">
                                    Hủy bỏ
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
    </script>
@endsection
