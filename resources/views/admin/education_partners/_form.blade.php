{{-- Shared form partial for create & edit --}}
@php $isEdit = !is_null($partner); @endphp

@if($errors->any())
<div class="alert alert-danger border-0 mb-4" style="border-left: 4px solid #e74a3b !important;">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Vui lòng kiểm tra lại:</strong>
    <ul class="mb-0 mt-1 ps-3">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- === THÔNG TIN CHUNG === --}}
<div class="tech-card">
    <div class="tech-header">
        <h5 class="m-0 fw-bold"><i class="fas fa-info-circle me-2"></i> Thông tin chung</h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    Tên tiếng Việt <span class="text-danger">*</span>
                </label>
                <input type="text" name="name_vi"
                       class="form-control modern-form-control @error('name_vi') is-invalid @enderror"
                       value="{{ old('name_vi', $isEdit ? $partner->name_vi : '') }}"
                       placeholder="VD: Đại học Quốc gia Hà Nội" required>
                @error('name_vi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Tên tiếng Anh</label>
                <input type="text" name="name_en"
                       class="form-control modern-form-control @error('name_en') is-invalid @enderror"
                       value="{{ old('name_en', $isEdit ? $partner->name_en : '') }}"
                       placeholder="VD: Vietnam National University">
                @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Tên chính thức</label>
                <input type="text" name="name_official"
                       class="form-control modern-form-control @error('name_official') is-invalid @enderror"
                       value="{{ old('name_official', $isEdit ? $partner->name_official : '') }}"
                       placeholder="Tên đầy đủ chính thức của trường">
                @error('name_official') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Quốc gia</label>
                <input type="text" name="country"
                       class="form-control modern-form-control @error('country') is-invalid @enderror"
                       value="{{ old('country', $isEdit ? $partner->country : '') }}"
                       placeholder="VD: Việt Nam, Nhật Bản...">
                @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Tỉnh / Thành phố</label>
                <input type="text" name="city"
                       class="form-control modern-form-control @error('city') is-invalid @enderror"
                       value="{{ old('city', $isEdit ? $partner->city : '') }}"
                       placeholder="VD: Hà Nội, Tokyo...">
                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Địa chỉ trường</label>
                <input type="text" name="specific_address"
                       class="form-control modern-form-control @error('specific_address') is-invalid @enderror"
                       value="{{ old('specific_address', $isEdit ? $partner->specific_address : '') }}"
                       placeholder="VD: 2-15-1, Honcho, Nakano-ku, Tokyo">
                @error('specific_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-0">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    <i class="fas fa-globe me-1"></i> Website
                </label>
                <input type="text" name="website"
                       class="form-control modern-form-control @error('website') is-invalid @enderror"
                       value="{{ old('website', $isEdit ? $partner->website : '') }}"
                       placeholder="https://example.edu.vn">
                @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-0">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    <i class="fab fa-facebook me-1"></i> Facebook (trang trường)
                </label>
                <input type="text" name="facebook"
                       class="form-control modern-form-control @error('facebook') is-invalid @enderror"
                       value="{{ old('facebook', $isEdit ? $partner->facebook : '') }}"
                       placeholder="https://facebook.com/...">
                @error('facebook') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

{{-- === THÔNG TIN LIÊN HỆ & KÝ TÚC XÁ === --}}
<div class="row mt-4 g-4">

    {{-- Cột trái: Thông tin liên hệ --}}
    <div class="col-md-6 d-flex flex-column">
        <div class="tech-card h-100">
            <div class="tech-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                <h5 class="m-0 fw-bold"><i class="fas fa-address-card me-2"></i> Thông tin liên hệ / Gửi hồ sơ</h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Người phụ trách</label>
                    <input type="text" name="contact_person"
                           class="form-control modern-form-control @error('contact_person') is-invalid @enderror"
                           value="{{ old('contact_person', $isEdit ? $partner->contact_person : '') }}"
                           placeholder="Họ tên người phụ trách">
                    @error('contact_person') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">Số điện thoại</label>
                    <input type="text" name="contact_phone"
                           class="form-control modern-form-control @error('contact_phone') is-invalid @enderror"
                           value="{{ old('contact_phone', $isEdit ? $partner->contact_phone : '') }}"
                           placeholder="VD: 0912 345 678">
                    @error('contact_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">
                        <i class="fas fa-envelope me-1"></i> Email
                    </label>
                    <input type="email" name="contact_email"
                           class="form-control modern-form-control @error('contact_email') is-invalid @enderror"
                           value="{{ old('contact_email', $isEdit ? $partner->contact_email : '') }}"
                           placeholder="email@example.com">
                    @error('contact_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">
                        <i class="fas fa-comment me-1"></i> Zalo
                    </label>
                    <input type="text" name="contact_zalo"
                           class="form-control modern-form-control @error('contact_zalo') is-invalid @enderror"
                           value="{{ old('contact_zalo', $isEdit ? $partner->contact_zalo : '') }}"
                           placeholder="Số điện thoại / tên Zalo">
                    @error('contact_zalo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase text-muted">
                        <i class="fab fa-facebook-messenger me-1"></i> Facebook cá nhân
                    </label>
                    <input type="text" name="contact_fb"
                           class="form-control modern-form-control @error('contact_fb') is-invalid @enderror"
                           value="{{ old('contact_fb', $isEdit ? $partner->contact_fb : '') }}"
                           placeholder="Link FB hoặc tên Facebook">
                    @error('contact_fb') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small text-uppercase text-muted">
                        <i class="fab fa-microsoft me-1"></i> Microsoft Teams
                    </label>
                    <input type="text" name="contact_teams"
                           class="form-control modern-form-control @error('contact_teams') is-invalid @enderror"
                           value="{{ old('contact_teams', $isEdit ? $partner->contact_teams : '') }}"
                           placeholder="Email hoặc link Teams">
                    @error('contact_teams') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Cột phải: KTX & Trạng thái --}}
    <div class="col-md-6 d-flex flex-column">
        <div class="tech-card h-100">
            <div class="tech-header" style="background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);">
                <h5 class="m-0 fw-bold"><i class="fas fa-cog me-2"></i> Ký túc xá & Trạng thái hợp tác</h5>
            </div>
            <div class="card-body p-4">
                {{-- KTX --}}
                <label class="form-label fw-bold small text-uppercase text-muted d-block mb-3">
                    <i class="fas fa-bed me-1"></i> Ký túc xá
                </label>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" role="switch"
                           id="has_dormitory" name="has_dormitory" value="1"
                           {{ old('has_dormitory', $isEdit && $partner->has_dormitory ? '1' : '0') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="has_dormitory">Có ký túc xá</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch"
                           id="dormitory_required" name="dormitory_required" value="1"
                           {{ old('dormitory_required', $isEdit && $partner->dormitory_required ? '1' : '0') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="dormitory_required">Bắt buộc ở KTX</label>
                </div>

                <hr class="my-3">

                {{-- Trạng thái --}}
                <label class="form-label fw-bold small text-uppercase text-muted d-block mb-3">
                    <i class="fas fa-toggle-on me-1"></i> Trạng thái hợp tác <span class="text-danger">*</span>
                </label>
                @php $currentStatus = old('status', $isEdit ? $partner->status : 'active'); @endphp
                @foreach([
                    'active'  => ['label' => 'Đang hợp tác',     'color' => 'success'],
                    'paused'  => ['label' => 'Tạm dừng hợp tác', 'color' => 'warning'],
                    'stopped' => ['label' => 'Dừng hợp tác',     'color' => 'danger'],
                ] as $val => $opt)
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="status"
                           id="status_{{ $val }}" value="{{ $val }}"
                           {{ $currentStatus === $val ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold text-{{ $opt['color'] }}" for="status_{{ $val }}">
                        {{ $opt['label'] }}
                    </label>
                </div>
                @endforeach
                @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                <hr class="my-3">

                {{-- Ghi chú --}}
                <label class="form-label fw-bold small text-uppercase text-muted">Ghi chú</label>
                <textarea name="notes" rows="4"
                          class="form-control modern-form-control @error('notes') is-invalid @enderror"
                          placeholder="Ghi chú thêm về đối tác...">{{ old('notes', $isEdit ? $partner->notes : '') }}</textarea>
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

</div>{{-- end row --}}

@php
    $policies = $isEdit ? $partner->financialPolicies : collect();
    $tuitionPolicies = $policies->where('policy_group', 'tuition')->values();
    $dormitoryPolicies = $policies->where('policy_group', 'dormitory')->values();
    $scholarshipPolicies = $policies->where('policy_group', 'scholarship')->values();
    $feeRulePolicies = $policies->where('policy_group', 'fee_rule')->values();
@endphp

<div class="tech-card mt-4">
    <div class="tech-header">
        <h5 class="m-0 fw-bold"><i class="fas fa-sliders-h me-2"></i>Điều kiện tuyển sinh</h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Điểm học bạ tối thiểu</label>
                <input type="number" step="0.1" min="0" max="10" name="transcript_score_min" class="form-control modern-form-control"
                       value="{{ old('transcript_score_min', $isEdit ? $partner->transcript_score_min : '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Độ tuổi từ</label>
                <input type="number" min="0" max="100" name="age_min" class="form-control modern-form-control"
                       value="{{ old('age_min', $isEdit ? $partner->age_min : '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small text-uppercase text-muted">đến</label>
                <input type="number" min="0" max="100" name="age_max" class="form-control modern-form-control"
                       value="{{ old('age_max', $isEdit ? $partner->age_max : '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Trình độ tiếng</label>
                <input type="text" name="language_requirement" class="form-control modern-form-control"
                       value="{{ old('language_requirement', $isEdit ? $partner->language_requirement : '') }}"
                       placeholder="JLPT N4 / TOPIK 2 / IELTS 5.5...">
            </div>
            <div class="col-md-6">
                <div class="form-check form-switch mt-3">
                    <input type="hidden" name="accepts_continuing_education" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="accepts_continuing_education" name="accepts_continuing_education" value="1"
                        {{ old('accepts_continuing_education', $isEdit ? (int) $partner->accepts_continuing_education : 1) == 1 ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="accepts_continuing_education">Nhận hồ sơ giáo dục thường xuyên (GDTX)</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold small text-uppercase text-muted">Lưu ý khi gửi học sinh</label>
                <textarea name="student_submission_notes" rows="3" class="form-control modern-form-control"
                          placeholder="VD: Không nhận GDTX, ưu tiên hồ sơ có thời gian học liên tục...">{{ old('student_submission_notes', $isEdit ? $partner->student_submission_notes : '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<div class="tech-card mt-4">
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
        <h5 class="m-0 fw-bold"><i class="fas fa-money-check-alt me-2"></i>Học phí, KTX, học bổng và hoàn/phạt phí</h5>
    </div>
    <div class="card-body p-4">
        <style>
            .policy-card {
                border: 1px solid #dbeafe;
                border-radius: 12px;
                background: #f8fbff;
                padding: 0.9rem;
            }
            .policy-row {
                border: 1px dashed #bfdbfe;
                border-radius: 10px;
                padding: 0.7rem;
                background: #fff;
            }
            .btn-policy-add {
                border-radius: 999px;
                font-weight: 600;
                padding-inline: 0.85rem;
            }
            .btn-policy-remove {
                border-radius: 10px;
                font-weight: 600;
            }
        </style>

        <h6 class="fw-bold text-primary mb-2">1) Học phí</h6>
        <div id="tuition-wrapper" class="mb-3 policy-card">
            @forelse(old('tuition_title', $tuitionPolicies->pluck('title')->all() ?: ['']) as $idx => $row)
            <div class="row g-2 align-items-end mb-2 tuition-row policy-row dynamic-entry">
                <div class="col-md-4">
                    <input class="form-control" name="tuition_title[]" placeholder="Tên học phí" value="{{ old('tuition_title.'.$idx, $tuitionPolicies[$idx]->title ?? '') }}">
                </div>
                <div class="col-md-4">
                    @php
                        $rawAmount = old('tuition_amount.'.$idx, $tuitionPolicies[$idx]->amount ?? '');
                        $tuitionAmount = is_numeric($rawAmount) ? number_format($rawAmount, 0, ',', '.') : $rawAmount;
                    @endphp
                    <input type="text" class="form-control js-money-input" name="tuition_amount[]" placeholder="Số tiền" value="{{ $tuitionAmount }}">
                </div>
                <div class="col-md-3">
                    @php $tuitionPeriod = old('tuition_period.'.$idx, $tuitionPolicies[$idx]->period_unit ?? 'yearly'); @endphp
                    <select class="form-select" name="tuition_period[]">
                        <option value="yearly" {{ $tuitionPeriod === 'yearly' ? 'selected' : '' }}>Theo 1 năm</option>
                        <option value="semiannual" {{ $tuitionPeriod === 'semiannual' ? 'selected' : '' }}>Theo 6 tháng</option>
                        <option value="semester" {{ $tuitionPeriod === 'semester' ? 'selected' : '' }}>Theo kỳ</option>
                        <option value="monthly" {{ $tuitionPeriod === 'monthly' ? 'selected' : '' }}>Theo tháng</option>
                        <option value="one_time" {{ $tuitionPeriod === 'one_time' ? 'selected' : '' }}>Một lần</option>
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="button" class="btn btn-outline-danger btn-sm btn-policy-remove remove-dynamic-row" title="Xóa dòng"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
            @empty @endforelse
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm btn-policy-add mb-4" id="add-tuition-row">
            <i class="fas fa-plus me-1"></i>Thêm dòng
        </button>

        <h6 class="fw-bold text-primary mb-2 mt-4">2) Phí ký túc xá</h6>
        <div id="dormitory-wrapper" class="mb-3 policy-card">
            @forelse(old('dormitory_title', $dormitoryPolicies->pluck('title')->all() ?: ['']) as $idx => $row)
            <div class="row g-2 align-items-end mb-2 dormitory-row policy-row dynamic-entry">
                <div class="col-md-4">
                    <input class="form-control" name="dormitory_title[]" placeholder="Tên loại phí KTX" value="{{ old('dormitory_title.'.$idx, $dormitoryPolicies[$idx]->title ?? '') }}">
                </div>
                <div class="col-md-4">
                    @php
                        $rawAmount = old('dormitory_amount.'.$idx, $dormitoryPolicies[$idx]->amount ?? '');
                        $dormitoryAmount = is_numeric($rawAmount) ? number_format($rawAmount, 0, ',', '.') : $rawAmount;
                    @endphp
                    <input type="text" class="form-control js-money-input" name="dormitory_amount[]" placeholder="Số tiền" value="{{ $dormitoryAmount }}">
                </div>
                <div class="col-md-3">
                    <input type="number" min="0" class="form-control" name="dormitory_mandatory_months[]" placeholder="Thời gian ở bắt buộc (tháng)" value="{{ old('dormitory_mandatory_months.'.$idx, $dormitoryPolicies[$idx]->mandatory_months ?? '') }}">
                </div>
                <div class="col-md-1 d-grid">
                    <button type="button" class="btn btn-outline-danger btn-sm btn-policy-remove remove-dynamic-row" title="Xóa dòng"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
            @empty @endforelse
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm btn-policy-add mb-4" id="add-dormitory-row">
            <i class="fas fa-plus me-1"></i>Thêm dòng
        </button>

        <h6 class="fw-bold text-primary mb-2 mt-4">3) Học bổng</h6>
        <div id="scholarship-wrapper" class="mb-3 policy-card">
            @forelse(old('scholarship_title', $scholarshipPolicies->pluck('title')->all() ?: ['']) as $idx => $row)
            <div class="row g-2 align-items-end mb-2 scholarship-row policy-row dynamic-entry">
                <div class="col-md-4">
                    <input class="form-control" name="scholarship_title[]" placeholder="Tên học bổng" value="{{ old('scholarship_title.'.$idx, $scholarshipPolicies[$idx]->title ?? '') }}">
                </div>
                <div class="col-md-3">
                    @php
                        $rawAmount = old('scholarship_amount.'.$idx, $scholarshipPolicies[$idx]->amount ?? '');
                        $scholarshipAmount = is_numeric($rawAmount) ? number_format($rawAmount, 0, ',', '.') : $rawAmount;
                    @endphp
                    <input type="text" class="form-control js-money-input" name="scholarship_amount[]" placeholder="Số tiền" value="{{ $scholarshipAmount }}">
                </div>
                <div class="col-md-4">
                    <input class="form-control" name="scholarship_conditions[]" placeholder="Điều kiện nhận" value="{{ old('scholarship_conditions.'.$idx, $scholarshipPolicies[$idx]->conditions ?? '') }}">
                </div>
                <div class="col-md-1 d-grid">
                    <button type="button" class="btn btn-outline-danger btn-sm btn-policy-remove remove-dynamic-row" title="Xóa dòng"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
            @empty @endforelse
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm btn-policy-add mb-4" id="add-scholarship-row">
            <i class="fas fa-plus me-1"></i>Thêm dòng
        </button>

        <h6 class="fw-bold text-primary mb-2 mt-4">4) Quy định hoàn phí / phạt phí</h6>
        <div id="fee-rule-wrapper" class="policy-card">
            @forelse(old('fee_rule_title', $feeRulePolicies->pluck('title')->all() ?: ['']) as $idx => $row)
            <div class="row g-2 align-items-end mb-2 fee-rule-row policy-row dynamic-entry">
                <div class="col-md-3">
                    <input class="form-control" name="fee_rule_title[]" placeholder="Tên loại phí" value="{{ old('fee_rule_title.'.$idx, $feeRulePolicies[$idx]->title ?? '') }}">
                </div>
                <div class="col-md-2">
                    @php $feeAction = old('fee_rule_action.'.$idx, $feeRulePolicies[$idx]->action_type ?? 'refund'); @endphp
                    <select class="form-select" name="fee_rule_action[]">
                        <option value="refund" {{ $feeAction === 'refund' ? 'selected' : '' }}>Hoàn</option>
                        <option value="penalty" {{ $feeAction === 'penalty' ? 'selected' : '' }}>Phạt</option>
                    </select>
                </div>
                <div class="col-md-2">
                    @php
                        $rawAmount = old('fee_rule_amount.'.$idx, $feeRulePolicies[$idx]->amount ?? '');
                        $feeRuleAmount = is_numeric($rawAmount) ? number_format($rawAmount, 0, ',', '.') : $rawAmount;
                    @endphp
                    <input type="text" class="form-control js-money-input" name="fee_rule_amount[]" placeholder="Số tiền" value="{{ $feeRuleAmount }}">
                </div>
                <div class="col-md-4">
                    <input class="form-control" name="fee_rule_reason[]" placeholder="Lý do" value="{{ old('fee_rule_reason.'.$idx, $feeRulePolicies[$idx]->reason ?? '') }}">
                </div>
                <div class="col-md-1 d-grid">
                    <button type="button" class="btn btn-outline-danger btn-sm btn-policy-remove remove-dynamic-row" title="Xóa dòng"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
            @empty @endforelse
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm btn-policy-add mt-3" id="add-fee-rule-row">
            <i class="fas fa-plus me-1"></i>Thêm dòng
        </button>
    </div>
</div>

{{-- Actions --}}
<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.education-partners.index') }}" class="btn btn-tech-outline">
        <i class="fas fa-times me-1"></i> Hủy bỏ
    </a>
    <button type="submit" class="btn btn-tech-primary">
        <i class="fas fa-save me-1"></i> {{ $isEdit ? 'Lưu thay đổi' : 'Thêm đối tác' }}
    </button>
</div>

<script>
function formatMoney(value) {
    const cleanValue = value.toString().replace(/\D/g, '');
    if (cleanValue === '') return '';
    return cleanValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function unformatMoney(value) {
    return value.toString().replace(/\D/g, '');
}

function initMoneyInputs() {
    const moneyInputs = document.querySelectorAll('.js-money-input');
    moneyInputs.forEach(input => {
        if (input.dataset.moneyInit === '1') return;
        input.dataset.moneyInit = '1';

        input.addEventListener('input', function(e) {
            const cursorPosition = this.selectionStart;
            const originalLength = this.value.length;
            const cleanValue = this.value.replace(/\D/g, '');
            const formattedValue = formatMoney(cleanValue);
            this.value = formattedValue;

            const newLength = this.value.length;
            const positionDiff = newLength - originalLength;
            this.setSelectionRange(cursorPosition + positionDiff, cursorPosition + positionDiff);
        });

        input.addEventListener('blur', function() {
            if (this.value) {
                this.value = formatMoney(this.value);
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initMoneyInputs();

    const form = document.querySelector('form[action*="education-partners"]');
    if (form) {
        form.addEventListener('submit', function() {
            form.querySelectorAll('.js-money-input').forEach(input => {
                input.value = unformatMoney(input.value);
            });
        });
    }
});

document.addEventListener('click', function (event) {
    const removeBtn = event.target.closest('.remove-dynamic-row');
    if (removeBtn) {
        const row = removeBtn.closest('.dynamic-entry');
        const container = row?.parentElement;
        if (row && container && container.querySelectorAll('.dynamic-entry').length > 1) {
            row.remove();
        }
    }
});

function appendRow(containerId, html) {
    const wrapper = document.getElementById(containerId);
    if (!wrapper) return;
    const temp = document.createElement('div');
    temp.innerHTML = html.trim();
    wrapper.appendChild(temp.firstElementChild);
}

document.getElementById('add-tuition-row')?.addEventListener('click', function () {
    appendRow('tuition-wrapper', `
        <div class="row g-2 align-items-end mb-2 tuition-row policy-row dynamic-entry">
            <div class="col-md-4"><input class="form-control" name="tuition_title[]" placeholder="Tên học phí"></div>
            <div class="col-md-4"><input type="text" class="form-control js-money-input" name="tuition_amount[]" placeholder="Số tiền"></div>
            <div class="col-md-3">
                <select class="form-select" name="tuition_period[]">
                    <option value="yearly">Theo 1 năm</option>
                    <option value="semiannual">Theo 6 tháng</option>
                    <option value="semester">Theo kỳ</option>
                    <option value="monthly">Theo tháng</option>
                    <option value="one_time">Một lần</option>
                </select>
            </div>
            <div class="col-md-1 d-grid"><button type="button" class="btn btn-outline-danger btn-sm btn-policy-remove remove-dynamic-row" title="Xóa dòng"><i class="fas fa-trash-alt"></i></button></div>
        </div>
    `);
    initMoneyInputs();
});

document.getElementById('add-dormitory-row')?.addEventListener('click', function () {
    appendRow('dormitory-wrapper', `
        <div class="row g-2 align-items-end mb-2 dormitory-row policy-row dynamic-entry">
            <div class="col-md-4"><input class="form-control" name="dormitory_title[]" placeholder="Tên loại phí KTX"></div>
            <div class="col-md-4"><input type="text" class="form-control js-money-input" name="dormitory_amount[]" placeholder="Số tiền"></div>
            <div class="col-md-3"><input type="number" min="0" class="form-control" name="dormitory_mandatory_months[]" placeholder="Thời gian ở bắt buộc (tháng)"></div>
            <div class="col-md-1 d-grid"><button type="button" class="btn btn-outline-danger btn-sm btn-policy-remove remove-dynamic-row" title="Xóa dòng"><i class="fas fa-trash-alt"></i></button></div>
        </div>
    `);
    initMoneyInputs();
});

document.getElementById('add-scholarship-row')?.addEventListener('click', function () {
    appendRow('scholarship-wrapper', `
        <div class="row g-2 align-items-end mb-2 scholarship-row policy-row dynamic-entry">
            <div class="col-md-4"><input class="form-control" name="scholarship_title[]" placeholder="Tên học bổng"></div>
            <div class="col-md-3"><input type="text" class="form-control js-money-input" name="scholarship_amount[]" placeholder="Số tiền"></div>
            <div class="col-md-4"><input class="form-control" name="scholarship_conditions[]" placeholder="Điều kiện nhận"></div>
            <div class="col-md-1 d-grid"><button type="button" class="btn btn-outline-danger btn-sm btn-policy-remove remove-dynamic-row" title="Xóa dòng"><i class="fas fa-trash-alt"></i></button></div>
        </div>
    `);
    initMoneyInputs();
});

document.getElementById('add-fee-rule-row')?.addEventListener('click', function () {
    appendRow('fee-rule-wrapper', `
        <div class="row g-2 align-items-end mb-2 fee-rule-row policy-row dynamic-entry">
            <div class="col-md-3"><input class="form-control" name="fee_rule_title[]" placeholder="Tên loại phí"></div>
            <div class="col-md-2"><select class="form-select" name="fee_rule_action[]"><option value="refund">Hoàn</option><option value="penalty">Phạt</option></select></div>
            <div class="col-md-2"><input type="text" class="form-control js-money-input" name="fee_rule_amount[]" placeholder="Số tiền"></div>
            <div class="col-md-4"><input class="form-control" name="fee_rule_reason[]" placeholder="Lý do"></div>
            <div class="col-md-1 d-grid"><button type="button" class="btn btn-outline-danger btn-sm btn-policy-remove remove-dynamic-row" title="Xóa dòng"><i class="fas fa-trash-alt"></i></button></div>
        </div>
    `);
    initMoneyInputs();
});
</script>
