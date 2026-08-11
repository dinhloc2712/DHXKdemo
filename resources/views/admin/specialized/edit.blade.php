@extends('layouts.admin')
@section('title', $title)
@section('content')

    <div class="container-fluid py-4 col-lg-11">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1 text-gray-800 fw-bold">{{ $title }}</h4>
                <p class="text-muted small mb-0">Cập nhật hồ sơ ứng viên {{ $demand ?? '' }}</p>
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

        <form action="{{ route($routePrefix . '.update', $worker) }}" method="POST" enctype="multipart/form-data" id="form-specialized-edit">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-lg-8">
                    {{-- Card: Thông tin cá nhân --}}
                    <div class="tech-card mb-4">
                        <div class="tech-header" style="background: linear-gradient(135deg, #36b9cc 0%, #1a8a9c 100%); padding: 16px 20px;">
                            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                                <i class="fas fa-user-edit me-2"></i> Thông tin khách hàng
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Họ và tên <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $worker->name) }}" required placeholder="Ví dụ: Nguyễn Văn A">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Số điện thoại</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                        value="{{ old('phone', $worker->phone) }}" placeholder="09xxxxxxxx">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Giới tính</label>
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">— Chọn —</option>
                                        <option value="nam" {{ old('gender', $worker->gender) == 'nam' ? 'selected' : '' }}>Nam</option>
                                        <option value="nữ" {{ old('gender', $worker->gender) == 'nữ' ? 'selected' : '' }}>Nữ</option>
                                        <option value="khác" {{ old('gender', $worker->gender) == 'khác' ? 'selected' : '' }}>Khác</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Email</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $worker->email) }}" placeholder="email@example.com">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Trường học</label>
                                    <input type="text" name="school" class="form-control @error('school') is-invalid @enderror"
                                        value="{{ old('school', $worker->school) }}" placeholder="Tên trường THPT">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Lớp</label>
                                    <input type="text" name="class" class="form-control @error('class') is-invalid @enderror"
                                        value="{{ old('class', $worker->class) }}" placeholder="Ví dụ: 12A1">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Họ tên Phụ huynh</label>
                                    <input type="text" name="parent_name" class="form-control @error('parent_name') is-invalid @enderror"
                                        value="{{ old('parent_name', $worker->parent_name) }}" placeholder="Tên bố hoặc mẹ">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">SĐT Phụ huynh</label>
                                    <input type="text" name="parent_phone" class="form-control @error('parent_phone') is-invalid @enderror"
                                        value="{{ old('parent_phone', $worker->parent_phone) }}" placeholder="Số điện thoại phụ huynh">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Tin tuyển dụng</label>
                                    <select name="job_posting_id" class="form-select tom-select @error('job_posting_id') is-invalid @enderror">
                                        <option value="">— Chọn tin tuyển dụng —</option>
                                        @if(isset($jobPostings))
                                            @foreach ($jobPostings as $job)
                                                <option value="{{ $job->id }}" {{ old('job_posting_id', $worker->job_posting_id) == $job->id ? 'selected' : '' }}>{{ $job->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Ngày phỏng vấn</label>
                                    <input type="datetime-local" name="interview_time" class="form-control @error('interview_time') is-invalid @enderror"
                                        value="{{ old('interview_time', $worker->interview_time ? \Carbon\Carbon::parse($worker->interview_time)->format('Y-m-d\TH:i') : '') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Ngày liên hệ</label>
                                    <input type="date" name="contact_date" class="form-control @error('contact_date') is-invalid @enderror"
                                        value="{{ old('contact_date', $worker->contact_date ? \Carbon\Carbon::parse($worker->contact_date)->format('Y-m-d') : '') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">CCCD</label>
                                    <input type="text" name="id_card" class="form-control @error('id_card') is-invalid @enderror"
                                        value="{{ old('id_card', $worker->id_card) }}" placeholder="Nhập số CCCD">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Địa chỉ liên hệ</label>
                                    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                                        value="{{ old('address', $worker->address) }}" placeholder="Số nhà, đường, tỉnh thành...">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">File CV (PDF)</label>
                                    @if($worker->cv_file)
                                        <div class="mb-2 small"><a href="{{ asset('storage/' . $worker->cv_file) }}" target="_blank" class="text-primary fw-bold"><i class="fas fa-file-pdf me-1"></i>Xem CV hiện tại</a></div>
                                    @endif
                                    <input type="file" name="cv_file" class="form-control @error('cv_file') is-invalid @enderror" accept=".pdf">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Ghi chú chi tiết</label>
                                    <textarea name="note" rows="3" class="form-control @error('note') is-invalid @enderror" placeholder="Ghi chú thêm về nhu cầu khách hàng...">{{ old('note', $worker->note) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="tech-card mb-4">
                        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 16px 20px;">
                            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                                <i class="fas fa-cog me-2"></i> Trạng thái & Quản lý
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nhu cầu (Danh mục)</label>
                                <select name="demand" class="form-select @error('demand') is-invalid @enderror" required>
                                    <option value="Việc làm trong nước" {{ old('demand', $worker->demand) == 'Việc làm trong nước' ? 'selected' : '' }}>Việc làm trong nước</option>
                                    <option value="Xuất khẩu" {{ old('demand', $worker->demand) == 'Xuất khẩu' ? 'selected' : '' }}>Xuất khẩu</option>
                                    <option value="Du học" {{ old('demand', $worker->demand) == 'Du học' ? 'selected' : '' }}>Du học</option>
                                    <option value="Khóa học" {{ old('demand', $worker->demand) == 'Khóa học' ? 'selected' : '' }}>Khóa học</option>
                                    <option value="Ứng viên CTV" {{ old('demand', $worker->demand) == 'Ứng viên CTV' ? 'selected' : '' }}>Ứng viên CTV</option>
                                    <option value="CTV" {{ old('demand', $worker->demand) == 'CTV' ? 'selected' : '' }}>CTV</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Trạng thái xử lý <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @php $statuses = ['khách phát sinh', 'Đang chăm sóc', 'không có nhu cầu nữa', 'đã đăng kí']; @endphp
                                    @foreach($statuses as $st)
                                        <option value="{{ $st }}" {{ old('status', $worker->status) == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nhân viên phụ trách</label>
                                <select name="recruiter_id" class="form-select tom-select @error('recruiter_id') is-invalid @enderror">
                                    <option value="">— Không có —</option>
                                    @if(isset($recruiters))
                                        @foreach ($recruiters as $recruiter)
                                            <option value="{{ $recruiter->id }}" {{ old('recruiter_id', $worker->recruiter_id) == $recruiter->id ? 'selected' : '' }}>{{ $recruiter->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Phòng ban phụ trách</label>
                                @php
                                    $selectedDepts = old('department_id', is_array($worker->department_id) ? $worker->department_id : (is_numeric($worker->department_id) ? [$worker->department_id] : []));
                                @endphp
                                <select name="department_id[]" class="form-select tom-select @error('department_id') is-invalid @enderror" multiple>
                                    @if(isset($departments))
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ in_array($dept->id, $selectedDepts) ? 'selected' : '' }}>{{ $dept->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nguồn thông tin</label>
                                <input type="text" name="source" class="form-control @error('source') is-invalid @enderror"
                                    value="{{ old('source', $worker->source) }}" placeholder="VD: Facebook, Website, Giới thiệu...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Thị trường</label>
                                <input type="text" name="market" class="form-control @error('market') is-invalid @enderror"
                                    value="{{ old('market', $worker->market) }}" placeholder="VD: Nhật Bản, Hàn Quốc...">
                                @error('market')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Đánh giá</label>
                                <select name="evaluation" class="form-select @error('evaluation') is-invalid @enderror">
                                    <option value="">— Chưa đánh giá —</option>
                                    <option value="Data chất lượng" {{ old('evaluation', $worker->evaluation) == 'Data chất lượng' ? 'selected' : '' }}>Data chất lượng</option>
                                    <option value="Data không chất lượng" {{ old('evaluation', $worker->evaluation) == 'Data không chất lượng' ? 'selected' : '' }}>Data không chất lượng</option>
                                    <option value="Data khác" {{ old('evaluation', $worker->evaluation) == 'Data khác' ? 'selected' : '' }}>Data khác</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Mô tả cuộc gọi</label>
                                <textarea name="call_description" rows="2" class="form-control @error('call_description') is-invalid @enderror" placeholder="Ghi chú nội dung trao đổi khi gọi điện...">{{ old('call_description', $worker->call_description) }}</textarea>
                            </div>

                            <hr class="my-4" style="border-top: 1px dashed #e3e6f0;">

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary py-2 fw-bold d-flex justify-content-center align-items-center">
                                    <i class="fas fa-save me-2"></i> Cập nhật hồ sơ
                                </button>
                                <a href="{{ route($routePrefix . '.index') }}" class="btn btn-light text-muted border py-2 fw-bold d-flex justify-content-center align-items-center">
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
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.tom-select').forEach(el => {
            new TomSelect(el, { allowEmptyOption: true, placeholder: '— Chọn —' });
        });
    });
</script>
@endsection
