{{-- Shared form partial for create & edit education admissions --}}
@php $isEdit = isset($admission); @endphp

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
@endsection

@if($errors->any())
<div class="alert alert-danger border-0 mb-4" style="border-left: 4px solid #e74a3b !important;">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Vui lòng kiểm tra lại:</strong>
    <ul class="mb-0 mt-1 ps-3">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

{{-- === THÔNG TIN TUYỂN SINH === --}}
<div class="tech-card">
    <div class="tech-header">
        <h5 class="m-0 fw-bold"><i class="fas fa-calendar-alt me-2"></i> Thông tin tuyển sinh</h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    Thị trường <span class="text-danger small font-monospace">(VD: Nhật Bản, Hàn Quốc...)</span>
                </label>
                <select name="market" class="form-select modern-form-control tomselect-tags @error('market') is-invalid @enderror">
                    <option value="">— Chọn hoặc nhập thị trường —</option>
                    @foreach($markets as $m)
                    <option value="{{ $m }}" {{ old('market', $isEdit ? $admission->market : '') == $m ? 'selected' : '' }}>
                        {{ $m }}
                    </option>
                    @endforeach
                </select>
                @error('market') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    Diện chương trình <span class="text-danger">*</span>
                </label>
                <input type="text" name="program_type"
                       class="form-control modern-form-control @error('program_type') is-invalid @enderror"
                       value="{{ old('program_type', $isEdit ? $admission->program_type : '') }}"
                       placeholder="VD: Du học nghề, Đại học chính quy, Thạc sĩ liên kết..." required>
                @error('program_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Tháng nhập học</label>
                <select name="intake_month" class="form-select modern-form-control @error('intake_month') is-invalid @enderror">
                    <option value="">— Chọn tháng —</option>
                    @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ old('intake_month', $isEdit ? $admission->intake_month : '') == $m ? 'selected' : '' }}>
                        Tháng {{ $m }}
                    </option>
                    @endfor
                </select>
                @error('intake_month') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Năm nhập học</label>
                <select name="intake_year" class="form-select modern-form-control @error('intake_year') is-invalid @enderror">
                    <option value="">— Chọn năm —</option>
                    @for($y = 2025; $y <= 2032; $y++)
                    <option value="{{ $y }}" {{ old('intake_year', $isEdit ? $admission->intake_year : '') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                    @endfor
                </select>
                @error('intake_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    Chỉ tiêu <span class="text-danger">*</span>
                </label>
                @php $qs = old('quota_status', $isEdit ? $admission->quota_status : 'open'); @endphp
                <div class="d-flex gap-3 mt-2">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="quota_status"
                               id="quota_open" value="open" {{ $qs === 'open' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold text-success" for="quota_open">
                            <i class="fas fa-circle-check me-1"></i> Còn tuyển
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="quota_status"
                               id="quota_closed" value="closed" {{ $qs === 'closed' ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold text-danger" for="quota_closed">
                            <i class="fas fa-ban me-1"></i> Đóng tuyển
                        </label>
                    </div>
                </div>
                @error('quota_status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    <i class="fas fa-calendar me-1"></i> Thời hạn nhận hồ sơ
                </label>
                <input type="date" name="application_deadline"
                       class="form-control modern-form-control @error('application_deadline') is-invalid @enderror"
                       value="{{ old('application_deadline', $isEdit && $admission->application_deadline ? $admission->application_deadline->format('Y-m-d') : '') }}">
                @error('application_deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    <i class="fas fa-passport me-1"></i> Thời gian dự kiến ra COE / Visa
                </label>
                <input type="text" name="coe_visa_timeline"
                       class="form-control modern-form-control @error('coe_visa_timeline') is-invalid @enderror"
                       value="{{ old('coe_visa_timeline', $isEdit ? $admission->coe_visa_timeline : '') }}"
                       placeholder="VD: 4–6 tuần sau khi nộp, tháng 3/2026...">
                @error('coe_visa_timeline') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

{{-- === ĐIỀU KIỆN TUYỂN SINH === --}}
<div class="tech-card mt-4">
    <div class="tech-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
        <h5 class="m-0 fw-bold"><i class="fas fa-clipboard-check me-2"></i> Điều kiện tuyển sinh</h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Độ tuổi</label>
                <input type="text" name="age_requirement"
                       class="form-control modern-form-control @error('age_requirement') is-invalid @enderror"
                       value="{{ old('age_requirement', $isEdit ? $admission->age_requirement : '') }}"
                       placeholder="VD: 18 – 30 tuổi">
                @error('age_requirement') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Trình độ học vấn</label>
                <input type="text" name="education_level"
                       class="form-control modern-form-control @error('education_level') is-invalid @enderror"
                       value="{{ old('education_level', $isEdit ? $admission->education_level : '') }}"
                       placeholder="VD: Tốt nghiệp THPT, CĐ/ĐH...">
                @error('education_level') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    <i class="fas fa-language me-1"></i> Yêu cầu tiếng
                </label>
                <input type="text" name="language_requirement"
                       class="form-control modern-form-control @error('language_requirement') is-invalid @enderror"
                       value="{{ old('language_requirement', $isEdit ? $admission->language_requirement : '') }}"
                       placeholder="VD: N4 tiếng Nhật, IELTS 5.5+, TOPIK 2...">
                @error('language_requirement') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Thời gian trống cho phép</label>
                <input type="text" name="gap_time_allowed"
                       class="form-control modern-form-control @error('gap_time_allowed') is-invalid @enderror"
                       value="{{ old('gap_time_allowed', $isEdit ? $admission->gap_time_allowed : '') }}"
                       placeholder="VD: Tối đa 3 năm kể từ tốt nghiệp">
                @error('gap_time_allowed') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    <i class="fas fa-wallet me-1"></i> Điều kiện tài chính
                </label>
                <input type="text" name="financial_requirement"
                       class="form-control modern-form-control @error('financial_requirement') is-invalid @enderror"
                       value="{{ old('financial_requirement', $isEdit ? $admission->financial_requirement : '') }}"
                       placeholder="VD: Chứng minh tài chính 200 triệu VND">
                @error('financial_requirement') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    <i class="fas fa-map-marked-alt me-1"></i> Khu vực ưu tiên / hạn chế
                </label>
                <textarea name="priority_regions" rows="3"
                          class="form-control modern-form-control @error('priority_regions') is-invalid @enderror"
                          placeholder="VD: Ưu tiên các tỉnh miền Trung. Hạn chế: Hà Nội, TP.HCM...">{{ old('priority_regions', $isEdit ? $admission->priority_regions : '') }}</textarea>
                @error('priority_regions') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mb-0">
                <label class="form-label fw-bold small text-uppercase text-muted">Ghi chú</label>
                <textarea name="notes" rows="3"
                          class="form-control modern-form-control @error('notes') is-invalid @enderror"
                          placeholder="Ghi chú thêm...">{{ old('notes', $isEdit ? $admission->notes : '') }}</textarea>
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

{{-- Actions --}}
<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.admissions.index') }}" class="btn btn-tech-outline">
        <i class="fas fa-times me-1"></i> Hủy bỏ
    </a>
    <button type="submit" class="btn btn-tech-primary">
        <i class="fas fa-save me-1"></i> {{ $isEdit ? 'Lưu thay đổi' : 'Thêm đợt tuyển sinh' }}
    </button>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.tomselect-tags').forEach(function(el) {
            if (el.tomselect) return;
            new TomSelect(el, {
                create: true,
                persist: false,
                allowEmptyOption: true,
                placeholder: el.placeholder || '-- Chọn hoặc nhập mới --'
            });
        });
    });
</script>
@endsection
