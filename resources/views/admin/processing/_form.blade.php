@php
    $isLocked = $isLocked ?? false;
    $student = $student ?? null;
@endphp

@if(request()->has('worker_id') && !isset($student))
    <input type="hidden" name="converted_from_worker_id" value="{{ request('worker_id') }}">
@endif

<div class="col-md-6 mb-3">
    <label class="form-label d-block text-center fw-bold">Ảnh đại diện (Avatar)</label>
    <div class="d-flex flex-column align-items-center gap-3 border rounded p-3 bg-light h-100">
        <div class="flex-grow-1 d-flex gap-3 align-items-center justify-content-center w-100">
            @if (isset($student) && $student->avatar)
                <img id="main-avatar-img"
                    src="{{ Str::startsWith($student->avatar, 'http') ? $student->avatar : Storage::url($student->avatar) }}"
                    alt="Avatar" class="img-thumbnail rounded shadow-sm d-block"
                    style="height: 280px; width: 280px; object-fit: cover;">
                <div id="avatar-placeholder"
                    class="img-thumbnail rounded shadow-sm d-none align-items-center justify-content-center bg-white text-secondary"
                    style="height: 280px; width: 280px;">
                    <i class="fas fa-image" style="font-size: 5rem; opacity: 0.3;"></i>
                </div>
            @else
                <img id="main-avatar-img" src="#" alt="Avatar" class="img-thumbnail rounded shadow-sm d-none"
                    style="height: 280px; width: 280px; object-fit: cover;">
                <div id="avatar-placeholder"
                    class="img-thumbnail rounded shadow-sm d-flex align-items-center justify-content-center bg-white text-secondary"
                    style="height: 280px; width: 280px;">
                    <i class="fas fa-image" style="font-size: 5rem; opacity: 0.3;"></i>
                </div>
            @endif
        </div>

        <div class="upload-box w-100 text-center mt-auto border-top pt-3">
            <div class="file-picker d-flex flex-column align-items-center">
                <input id="avatar" type="file" class="file-input js-file-input" name="avatar" accept="image/*"
                    data-file-label-id="avatar-label" data-file-preview-id="avatar-preview" data-max-files="1"
                    {{ $isLocked ? 'disabled' : '' }}
                    onchange="if(this.files && this.files[0]) { 
                        const reader = new FileReader(); 
                        reader.onload = function(e) { 
                            const img = document.getElementById('main-avatar-img'); 
                            img.src = e.target.result; 
                            img.classList.remove('d-none'); 
                            img.classList.add('d-block'); 
                            const placeholder = document.getElementById('avatar-placeholder'); 
                            if(placeholder) { placeholder.classList.remove('d-flex'); placeholder.classList.add('d-none'); } 
                            document.getElementById('delete_avatar').value = '0';
                            const delBtn = document.getElementById('btn-delete-avatar');
                            if(delBtn) { delBtn.classList.remove('d-none'); }
                        }; 
                        reader.readAsDataURL(this.files[0]); 
                    }">
                <div class="d-flex gap-2 justify-content-center w-100">
                    <label for="avatar" class="file-btn mb-1"
                        style="padding: 4px 16px; font-size: 13px; line-height: 1.5; border-radius: 20px; cursor: pointer;"><i
                            class="fas fa-upload me-1"></i>Chọn ảnh</label>
                    
                    <button type="button" id="btn-delete-avatar" class="btn btn-outline-danger btn-sm mb-1 {{ (isset($student) && $student->avatar) ? '' : 'd-none' }}"
                        style="padding: 4px 16px; font-size: 13px; line-height: 1.5; border-radius: 20px;"
                        {{ $isLocked ? 'disabled' : '' }}
                        onclick="removeAvatar()">
                        <i class="fas fa-trash-alt me-1"></i>Xóa ảnh
                    </button>
                </div>
                <input type="hidden" name="delete_avatar" id="delete_avatar" value="0">
                <span id="avatar-label" class="file-hint small text-muted">Chưa chọn ảnh</span>
            </div>
            <div id="avatar-preview" class="file-preview mt-2 w-100 text-start"></div>
        </div>

        <script>
            function removeAvatar() {
                document.getElementById('delete_avatar').value = '1';
                
                // Clear file input
                const fileInput = document.getElementById('avatar');
                fileInput.value = '';
                
                // Clear preview img
                const img = document.getElementById('main-avatar-img');
                img.src = '#';
                img.classList.remove('d-block');
                img.classList.add('d-none');
                
                // Show placeholder
                const placeholder = document.getElementById('avatar-placeholder');
                if (placeholder) {
                    placeholder.classList.remove('d-none');
                    placeholder.classList.add('d-flex');
                }
                
                // Update label text
                const label = document.getElementById('avatar-label');
                if (label) {
                    label.textContent = 'Chưa chọn ảnh';
                }
                
                // Hide delete button
                const deleteBtn = document.getElementById('btn-delete-avatar');
                if (deleteBtn) {
                    deleteBtn.classList.add('d-none');
                }
            }
        </script>
    </div>
</div>

<div class="col-md-6 mb-3">
    <div class="row g-3">
        <div class="col-md-5">
            <label class="form-label" for="student_code">Mã học viên</label>
            <input id="student_code" name="student_code" class="form-control"
                value="{{ old('student_code', $student->student_code ?? '') }}" 
                placeholder="Tự động tạo nếu để trống"
                {{ $isLocked ? 'readonly' : '' }}>
        </div>

        <div class="col-md-7">
            <label class="form-label" for="full_name">Họ tên <span class="required-marker">*</span></label>
            <input id="full_name" name="full_name" class="form-control"
                value="{{ old('full_name', $student->full_name ?? request('name', '')) }}" placeholder="Ví dụ: Nguyễn Văn A" required
                {{ $isLocked ? 'readonly' : '' }}>
        </div>

        <div class="col-12">
            <label class="form-label" for="foreign_name">Tên nước ngoài</label>
            <input id="foreign_name" name="foreign_name" class="form-control"
                value="{{ old('foreign_name', $student->foreign_name ?? '') }}" placeholder="Ví dụ: グエン ヴァン A"
                {{ $isLocked ? 'readonly' : '' }}>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="profile_type">Loại hồ sơ <span class="required-marker">*</span></label>
            <select id="profile_type" class="form-select tomselect-tags" name="profile_type" {{ $isLocked ? 'disabled' : '' }}
                required>
                <option value="">-- Chọn loại hồ sơ --</option>
                @php
                    $selectedProfileType = old(
                        'profile_type',
                        $student->profile_type ?? \App\Models\StudentProfile::PROFILE_TYPE_PROCESSING,
                    );
                    $profileTypesMetadata = \App\Models\StudentProfile::getProfileTypesMetadata();
                @endphp
                @foreach($profileTypesMetadata as $type => $data)
                    <option value="{{ $type }}" {{ $selectedProfileType === $type ? 'selected' : '' }}>
                        {{ $data['label'] }}
                    </option>
                @endforeach
                @if($student && $student->profile_type && !array_key_exists($student->profile_type, $profileTypesMetadata))
                    <option value="{{ $student->profile_type }}" selected>{{ $student->profile_type }}</option>
                @endif
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="marital_status">Tình trạng hôn nhân</label>
            <select id="marital_status" class="form-select" name="marital_status" {{ $isLocked ? 'disabled' : '' }}>
                <option value="">-- Chọn tình trạng hôn nhân --</option>
                <option value="độc thân" {{ old('marital_status', $student->marital_status ?? '') === 'độc thân' ? 'selected' : '' }}>Độc thân</option>
                <option value="đã kết hôn" {{ old('marital_status', $student->marital_status ?? '') === 'đã kết hôn' ? 'selected' : '' }}>Đã kết hôn</option>
                <option value="ly hôn" {{ old('marital_status', $student->marital_status ?? '') === 'ly hôn' ? 'selected' : '' }}>Ly hôn</option>
                <option value="góa" {{ old('marital_status', $student->marital_status ?? '') === 'góa' ? 'selected' : '' }}>Góa</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="student_phone">SĐT học viên <span class="required-marker">*</span></label>
            <input id="student_phone" name="student_phone" class="form-control"
                value="{{ old('student_phone', $student->student_phone ?? request('phone', '')) }}" placeholder="Ví dụ: 098xxxxxxx"
                inputmode="tel" pattern="^(?:\+84|0)(?:[1-9])[0-9]{8,9}$" required {{ $isLocked ? 'readonly' : '' }}>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="date_of_birth">Ngày sinh <span class="required-marker">*</span></label>
            <input id="date_of_birth" type="date" name="date_of_birth" class="form-control"
                value="{{ old('date_of_birth', optional($student?->date_of_birth)->format('Y-m-d') ?? '') }}" required
                {{ $isLocked ? 'readonly' : '' }}>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="registration_date">Ngày đăng ký</label>
            <input id="registration_date" type="date" name="registration_date" class="form-control"
                value="{{ old('registration_date', optional($student?->registration_date)->format('Y-m-d') ?? '') }}"
                {{ $isLocked ? 'readonly' : '' }}>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="address">Địa chỉ <span class="required-marker">*</span></label>
            <input id="address" name="address" class="form-control"
                value="{{ old('address', $student->address ?? request('address', '')) }}" placeholder="Ví dụ: TP. Vinh, Nghệ An" required
                {{ $isLocked ? 'readonly' : '' }}>
        </div>
    </div>
</div>
<div class="col-md-3 mb-3">
    <label class="form-label" for="cccd_number">Số CCCD</label>
    <input id="cccd_number" name="cccd[number]" class="form-control"
        value="{{ old('cccd.number', $student->cccd['number'] ?? '') }}" placeholder="Nhập số CCCD"
        {{ $isLocked ? 'readonly' : '' }}>
</div>
<div class="col-md-3 mb-3">
    <label class="form-label" for="cccd_issued_date">Ngày cấp</label>
    <input id="cccd_issued_date" type="date" name="cccd[issued_date]" class="form-control"
        value="{{ old('cccd.issued_date', $student->cccd['issued_date'] ?? '') }}"
        {{ $isLocked ? 'readonly' : '' }}>
</div>
<div class="col-md-3 mb-3">
    <label class="form-label" for="ethnicity">Dân tộc</label>
    <input id="ethnicity" name="ethnicity" class="form-control"
        value="{{ old('ethnicity', $student->ethnicity ?? '') }}" placeholder="Ví dụ: Kinh"
        {{ $isLocked ? 'readonly' : '' }}>
</div>
<div class="col-md-3 mb-3">
    <label class="form-label" for="religion">Tôn giáo</label>
    <input id="religion" name="religion" class="form-control"
        value="{{ old('religion', $student->religion ?? '') }}" placeholder="Ví dụ: Không"
        {{ $isLocked ? 'readonly' : '' }}>
</div>

@php
    $educationList = old('education', $student->education ?? []);
    if (!is_array($educationList)) {
        $educationList = json_decode($educationList, true) ?? [];
    }

    $familyList = old('family', $student->family ?? []);
    if (!is_array($familyList)) {
        $familyList = json_decode($familyList, true) ?? [];
    }

    $workHistory = old('work_history', $student->work_history ?? []);
    if (!is_array($workHistory)) {
        $workHistory = json_decode($workHistory, true) ?? [];
    }
    $domesticList = $workHistory['domestic'] ?? [];
    $internationalList = $workHistory['international'] ?? [];
@endphp

<div class="col-12 mb-3">
    <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
        <label class="form-label fw-bold text-secondary small text-uppercase mb-0"><i class="fas fa-users me-2 text-primary"></i>Thông tin người thân</label>
        @if(!$isLocked)
            <button type="button" class="btn btn-sm btn-light rounded-pill border py-0 px-2" id="toggle-family-btn" onclick="toggleFamilyRows()" style="font-size: 0.7rem; {{ count($familyList) > 1 ? '' : 'display: none;' }}">
                <i class="fas fa-chevron-down me-1" id="toggle-family-icon"></i>
                <span id="toggle-family-text">Mở rộng ({{ count($familyList) - 1 }})</span>
            </button>
        @endif
    </div>
<style>
    #family-table th, #education-table th, #domestic-table th, #international-table th {
        position: relative;
    }
    .col-resizer {
        position: absolute;
        top: 0;
        right: 0;
        width: 8px;
        cursor: col-resize;
        user-select: none;
        height: 100%;
        z-index: 10;
    }
    .col-resizer:hover {
        background: rgba(0, 123, 255, 0.15);
        border-right: 2px solid #007bff;
    }
</style>

    <div class="table-responsive rounded border bg-white shadow-sm">
        <table class="table table-sm table-bordered align-middle mb-0" id="family-table" style="font-size: 0.85rem; min-width: 900px;">
            <thead class="table-light text-center small fw-bold">
                <tr>
                    <th style="min-width: 150px;">Họ và tên<div class="col-resizer"></div></th>
                    <th style="width: 140px;">Ngày tháng năm sinh<div class="col-resizer"></div></th>
                    <th style="width: 120px;">Quan hệ<div class="col-resizer"></div></th>
                    <th>Địa chỉ<div class="col-resizer"></div></th>
                    <th>Công việc<div class="col-resizer"></div></th>
                    <th style="width: 140px;">Điện thoại<div class="col-resizer"></div></th>
                    @if(!$isLocked)
                        <th style="width: 40px;"></th>
                    @endif
                </tr>
            </thead>
            <tbody id="family-tbody">
                @php
                    if (!$isLocked && empty($familyList)) {
                        $familyList[] = [
                            'name' => '',
                            'dob' => '',
                            'relation' => '',
                            'address' => '',
                            'job' => '',
                            'phone' => '',
                        ];
                    }
                @endphp
                @foreach($familyList as $index => $member)
                    <tr class="family-row {{ $index > 0 ? 'd-none family-collapsible-row' : '' }}">
                        <td>
                            <input type="text" name="family[{{ $index }}][name]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $member['name'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                        </td>
                        <td>
                            <input type="date" name="family[{{ $index }}][dob]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $member['dob'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                        </td>
                        <td>
                            <input type="text" name="family[{{ $index }}][relation]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $member['relation'] ?? '' }}" placeholder="Bố, Mẹ..." {{ $isLocked ? 'readonly' : '' }}>
                        </td>
                        <td>
                            <input type="text" name="family[{{ $index }}][address]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $member['address'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                        </td>
                        <td>
                            <input type="text" name="family[{{ $index }}][job]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $member['job'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                        </td>
                        <td>
                            <input type="text" name="family[{{ $index }}][phone]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $member['phone'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                        </td>
                        @if(!$isLocked)
                            <td class="text-center">
                                <button type="button" class="btn btn-sm text-danger border-0 p-1 remove-family-row-btn" onclick="removeFamilyRow(this)">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if(!$isLocked)
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill mt-2" onclick="addFamilyRow()">
            <i class="fas fa-plus me-1"></i>Thêm người thân
        </button>
    @endif
</div>

<!-- Thông tin người bảo lãnh -->
<div class="col-12 mt-3 mb-2">
    <label class="form-label fw-bold text-secondary small text-uppercase mb-0"><i class="fas fa-user-shield me-2 text-primary"></i>Thông tin người bảo lãnh</label>
</div>

@php
    $guarantor = old('guarantor', $student->guarantor ?? []);
    if (!is_array($guarantor)) {
        $guarantor = json_decode($guarantor, true) ?? [];
    }
@endphp

<div class="col-md-4 mb-3">
    <label class="form-label" for="guarantor_name">Họ tên người bảo lãnh</label>
    <input id="guarantor_name" name="guarantor[name]" class="form-control"
        value="{{ $guarantor['name'] ?? '' }}" placeholder="Nhập họ tên người bảo lãnh"
        {{ $isLocked ? 'readonly' : '' }}>
</div>

<div class="col-md-4 mb-3">
    <label class="form-label" for="guarantor_job">Công việc</label>
    <input id="guarantor_job" name="guarantor[job]" class="form-control"
        value="{{ $guarantor['job'] ?? '' }}" placeholder="Nhập công việc"
        {{ $isLocked ? 'readonly' : '' }}>
</div>

<div class="col-md-4 mb-3">
    <label class="form-label" for="guarantor_cccd_number">Số CCCD</label>
    <input id="guarantor_cccd_number" name="guarantor[cccd_number]" class="form-control"
        value="{{ $guarantor['cccd_number'] ?? '' }}" placeholder="Nhập số CCCD"
        {{ $isLocked ? 'readonly' : '' }}>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label" for="guarantor_cccd_issued_date">Ngày cấp</label>
    <input id="guarantor_cccd_issued_date" type="date" name="guarantor[cccd_issued_date]" class="form-control"
        value="{{ $guarantor['cccd_issued_date'] ?? '' }}"
        {{ $isLocked ? 'readonly' : '' }}>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label" for="guarantor_cccd_issued_place">Nơi cấp</label>
    <input id="guarantor_cccd_issued_place" name="guarantor[cccd_issued_place]" class="form-control"
        value="{{ $guarantor['cccd_issued_place'] ?? '' }}" placeholder="Nhập nơi cấp CCCD"
        {{ $isLocked ? 'readonly' : '' }}>
</div>

<div class="col-md-6">
    <label class="form-label" for="program_country">Thị trường</label>
    <select id="program_country" class="form-select tomselect-tags" name="program_country" {{ $isLocked ? 'disabled' : '' }}>
        <option value="">-- Chọn thị trường --</option>
        @foreach ($markets as $country)
            <option value="{{ $country }}"
                {{ old('program_country', $student->program_country ?? '') === $country ? 'selected' : '' }}>
                {{ $country }}</option>
        @endforeach
    </select>
</div>
@php
    $isProcessingType = old('profile_type', $student->profile_type ?? \App\Models\StudentProfile::PROFILE_TYPE_PROCESSING) === 'processing';
@endphp

<!-- Đối tác / Trường cho Du học -->
<div class="col-md-6" id="education-partner-select-container" style="{{ $isProcessingType ? '' : 'display: none !important;' }}">
    <label class="form-label" for="education_partner_id_processing">Đối tác / Trường</label>
    <select id="education_partner_id_processing" class="form-select" name="education_partner_id"
        {{ $isLocked ? 'disabled' : '' }} {{ $isProcessingType ? '' : 'disabled' }}>
        <option value="">-- Chọn đối tác --</option>
        @foreach ($partners as $partner)
            <option value="{{ $partner->id }}" data-city="{{ $partner->city }}"
                data-name="{{ $partner->name_vi }}"
                {{ (string) old('education_partner_id', $student->education_partner_id ?? '') === (string) $partner->id ? 'selected' : '' }}>
                {{ $partner->name_vi }}
            </option>
        @endforeach
    </select>
</div>

<!-- Nghiệp đoàn / Nhà máy cho các loại hồ sơ khác -->
<div class="col-md-6" id="export-factory-select-container" style="{{ !$isProcessingType ? '' : 'display: none !important;' }}">
    <label class="form-label" for="education_partner_id_factory">Nghiệp đoàn / Nhà máy</label>
    <select id="education_partner_id_factory" class="form-select" name="education_partner_id"
        {{ $isLocked ? 'disabled' : '' }} {{ !$isProcessingType ? '' : 'disabled' }}>
        <option value="">-- Chọn nhà máy xuất khẩu --</option>
        @foreach ($exportFactories ?? [] as $factory)
            <option value="{{ $factory->id }}" data-market="{{ $factory->market }}"
                {{ (string) old('education_partner_id', $student->education_partner_id ?? '') === (string) $factory->id ? 'selected' : '' }}>
                {{ $factory->name }} ({{ $factory->market ?? 'Không có thị trường' }})
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-6" id="intake-year-section" style="{{ (old('profile_type', $student->profile_type ?? \App\Models\StudentProfile::PROFILE_TYPE_PROCESSING) === 'processing') ? '' : 'display: none !important;' }}">
    <label class="form-label" for="intake_year_filter">Năm nhập học</label>
    <select id="intake_year_filter" class="form-select" {{ $isLocked ? 'disabled' : '' }}>
        <option value="">-- Chọn năm --</option>
    </select>
</div>

<!-- Chương trình / Kỳ tuyển cho Du học -->
<div class="col-md-6" id="education-admission-select-container" style="{{ $isProcessingType ? '' : 'display: none !important;' }}">
    <label class="form-label" for="education_admission_id_processing">Chương trình / Kỳ tuyển</label>
    <select id="education_admission_id_processing" class="form-select" name="education_admission_id"
        {{ $isLocked ? 'disabled' : '' }} {{ $isProcessingType ? '' : 'disabled' }}>
        <option value="">-- Chọn kỳ --</option>
        @foreach ($admissions as $admission)
            <option value="{{ $admission->id }}" 
                data-market="{{ $admission->market }}"
                data-year="{{ $admission->intake_year }}"
                data-program-type="{{ $admission->program_type }}"
                data-intake-label="{{ $admission->intake_label }}"
                {{ (string) old('education_admission_id', $student->education_admission_id ?? '') === (string) $admission->id ? 'selected' : '' }}>
                {{ $admission->program_type }} - Kỳ {{ $admission->intake_label }}
            </option>
        @endforeach
    </select>
</div>

<!-- Đơn tuyển dụng ngoài nước cho các loại hồ sơ khác -->
<div class="col-md-6" id="job-posting-select-container" style="{{ !$isProcessingType ? '' : 'display: none !important;' }}">
    <label class="form-label" for="education_admission_id_job_posting">Đơn tuyển dụng ngoài nước</label>
    <select id="education_admission_id_job_posting" class="form-select" name="education_admission_id"
        {{ $isLocked ? 'disabled' : '' }} {{ !$isProcessingType ? '' : 'disabled' }}>
        <option value="">-- Chọn đơn tuyển dụng --</option>
        @foreach ($jobPostings ?? [] as $job)
            <option value="{{ $job->id }}" data-market="{{ $job->region }}"
                {{ (string) old('education_admission_id', $student->education_admission_id ?? '') === (string) $job->id ? 'selected' : '' }}>
                {{ $job->name }} ({{ $job->region ?? 'Không có khu vực' }})
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-6">
    <label class="form-label" for="consultant_id">Cán bộ tư vấn</label>
    <select id="consultant_id" class="form-select tomselect-user" name="consultant_id" {{ $isLocked ? 'disabled' : '' }}>
        <option value="">-- Chọn --</option>
        @foreach ($processors as $user)
            <option value="{{ $user->id }}"
                {{ (string) old('consultant_id', $student->consultant_id ?? request('consultant_id', '')) === (string) $user->id ? 'selected' : '' }}>
                {{ $user->name }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-6">
    <label class="form-label" for="source">Nguồn đầu vào</label>
    <input id="source" name="source" class="form-control"
        value="{{ old('source', $student->source ?? request('source', '')) }}"
        placeholder="Ví dụ: Facebook, Zalo, Giới thiệu..."
        list="sources-list"
        {{ $isLocked ? 'readonly' : '' }}>
    <datalist id="sources-list">
        @foreach($sources ?? [] as $src)
            <option value="{{ $src }}">
        @endforeach
    </datalist>
</div>
<div class="col-md-6">
    <label class="form-label" for="consultant_point">Điểm tư vấn</label>
    <input id="consultant_point" name="consultant_point" type="number" step="0.01" min="0" class="form-control"
        value="{{ old('consultant_point', isset($student) ? $student->consultant_point : '') }}"
        placeholder="Nhập số điểm tư vấn..."
        {{ $isLocked ? 'readonly' : '' }}>
</div>
<div class="col-md-6">
    <label class="form-label" for="processor_id">Cán bộ xử lý</label>
    <select id="processor_id" class="form-select tomselect-user" name="processor_id" {{ $isLocked ? 'disabled' : '' }}>
        <option value="">-- Chọn --</option>
        @foreach ($processors as $user)
            <option value="{{ $user->id }}"
                {{ (string) old('processor_id', $student->processor_id ?? '') === (string) $user->id ? 'selected' : '' }}>
                {{ $user->name }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-8">
    <label class="form-label" for="status">Trạng thái hồ sơ</label>
    <select id="status" name="status" class="form-select" {{ $isLocked ? 'disabled' : '' }}>
        @foreach ($statusOptions as $statusOption)
            <option value="{{ $statusOption }}"
                {{ old('status', $student->status ?? ($loop->first ? $statusOption : null)) === $statusOption ? 'selected' : '' }}>
                {{ $statusOption }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-4">
    <label class="form-label" for="risk_level">Mức rủi ro</label>
    <select id="risk_level" name="risk_level" class="form-select" {{ $isLocked ? 'disabled' : '' }}>
        <option value="low" {{ old('risk_level', $student->risk_level ?? 'low') === 'low' ? 'selected' : '' }}>Thấp
        </option>
        <option value="medium" {{ old('risk_level', $student->risk_level ?? '') === 'medium' ? 'selected' : '' }}>
            Trung bình</option>
        <option value="high" {{ old('risk_level', $student->risk_level ?? '') === 'high' ? 'selected' : '' }}>Cao
        </option>
    </select>
</div>

<div class="col-md-6">
    <label class="form-label" for="study_status">Trạng thái học tập</label>
    <select id="study_status" name="study_status" class="form-select" {{ $isLocked ? 'disabled' : '' }}>
        <option value="">-- Chọn trạng thái học tập --</option>
        <option value="Đang học" {{ old('study_status', $student->study_status ?? '') === 'Đang học' ? 'selected' : '' }}>Đang học</option>
        <option value="Bảo lưu" {{ old('study_status', $student->study_status ?? '') === 'Bảo lưu' ? 'selected' : '' }}>Bảo lưu</option>
        <option value="Đã tốt nghiệp" {{ old('study_status', $student->study_status ?? '') === 'Đã tốt nghiệp' ? 'selected' : '' }}>Đã tốt nghiệp</option>
        <option value="Nghỉ học" {{ old('study_status', $student->study_status ?? '') === 'Nghỉ học' ? 'selected' : '' }}>Nghỉ học</option>
    </select>
</div>

<div class="col-md-6">
    <label class="form-label" for="study_status_date">Ngày cập nhật trạng thái học tập</label>
    <input type="date" id="study_status_date" name="study_status_date" class="form-control"
        value="{{ old('study_status_date', isset($student->study_status_date) ? $student->study_status_date->format('Y-m-d') : '') }}"
        {{ $isLocked ? 'readonly' : '' }}>
</div>

@if (!isset($student))
    <div class="col-12">
        <div class="meta-grid" id="derived-info-grid">
            <div class="meta-item">
                <div class="k">Trường áp dụng</div>
                <div class="v" id="derived_school_name">-</div>
            </div>
            <div class="meta-item">
                <div class="k">Vùng đăng ký</div>
                <div class="v" id="derived_registration_region">-</div>
            </div>
            <div class="meta-item">
                <div class="k">Diện chương trình</div>
                <div class="v" id="derived_program_track">-</div>
            </div>
            <div class="meta-item">
                <div class="k">Kỳ nhập học</div>
                <div class="v" id="derived_intake">-</div>
            </div>
        </div>
    </div>
@endif

<div class="col-12">
    <label class="form-label" for="issue_note">Vấn đề / cảnh báo chính</label>
    <input id="issue_note" name="issue_note" class="form-control"
        value="{{ old('issue_note', $student->issue_note ?? '') }}" placeholder="Ví dụ: Thiếu hồ sơ tài chính"
        {{ $isLocked ? 'readonly' : '' }}>
</div>
<div class="col-12">
    <label class="form-label" for="result_summary">Kết quả đạt được</label>
    <input id="result_summary" name="result_summary" class="form-control"
        value="{{ old('result_summary', $student->result_summary ?? '') }}"
        placeholder="Ví dụ: Đã set lịch phỏng vấn trường" {{ $isLocked ? 'readonly' : '' }}>
</div>

<!-- Thông tin học vấn -->
<div class="col-12 mb-3">
    <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
        <label class="form-label fw-bold text-secondary small text-uppercase mb-0"><i class="fas fa-graduation-cap me-2 text-primary"></i>Thông tin học vấn</label>
        @if(!$isLocked)
            <button type="button" class="btn btn-sm btn-light rounded-pill border py-0 px-2" id="toggle-education-table-btn" onclick="toggleEducationTable()" style="font-size: 0.7rem;">
                <i class="fas fa-chevron-down me-1" id="toggle-education-table-icon"></i>
                <span id="toggle-education-table-text">Mở rộng</span>
            </button>
        @endif
    </div>

    <div id="education-table-container" style="display: none;">
        <div class="table-responsive rounded border bg-white shadow-sm">
            <table class="table table-sm table-bordered align-middle mb-0" id="education-table" style="font-size: 0.85rem; min-width: 800px;">
                <thead class="table-light text-center small fw-bold">
                    <tr>
                        <th style="min-width: 250px;">Tên trường<div class="col-resizer"></div></th>
                        <th style="width: 200px;">Thời gian học<div class="col-resizer"></div></th>
                        <th>Địa chỉ<div class="col-resizer"></div></th>
                        @if(!$isLocked)
                            <th style="width: 40px;"></th>
                        @endif
                    </tr>
                </thead>
                <tbody id="education-tbody">
                    @php
                        if (!$isLocked && empty($educationList)) {
                            $educationList[] = [
                                'school_name' => '',
                                'time' => '',
                                'address' => '',
                            ];
                        }
                    @endphp
                    @foreach($educationList as $index => $edu)
                        <tr class="education-row">
                            <td>
                                <input type="text" name="education[{{ $index }}][school_name]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $edu['school_name'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="education[{{ $index }}][time]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $edu['time'] ?? '' }}" placeholder="Ví dụ: 2018 - 2021" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="education[{{ $index }}][address]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $edu['address'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            @if(!$isLocked)
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm text-danger border-0 p-1 remove-education-row-btn" onclick="removeEducationRow(this)">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(!$isLocked)
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill mt-2" onclick="addEducationRow()">
                <i class="fas fa-plus me-1"></i>Thêm học vấn
            </button>
        @endif
    </div>
</div>

<!-- Kinh nghiệm làm việc trong nước -->
<div class="col-12 mb-3">
    <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
        <label class="form-label fw-bold text-secondary small text-uppercase mb-0"><i class="fas fa-briefcase me-2 text-primary"></i>Kinh nghiệm làm việc trong nước</label>
        @if(!$isLocked)
            <button type="button" class="btn btn-sm btn-light rounded-pill border py-0 px-2" id="toggle-domestic-table-btn" onclick="toggleDomesticTable()" style="font-size: 0.7rem;">
                <i class="fas fa-chevron-down me-1" id="toggle-domestic-table-icon"></i>
                <span id="toggle-domestic-table-text">Mở rộng</span>
            </button>
        @endif
    </div>

    <div id="domestic-table-container" style="display: none;">
        <div class="table-responsive rounded border bg-white shadow-sm">
            <table class="table table-sm table-bordered align-middle mb-0" id="domestic-table" style="font-size: 0.85rem; min-width: 800px;">
                <thead class="table-light text-center small fw-bold">
                    <tr>
                        <th style="width: 220px;">Thời gian (tháng/năm - tháng/năm)<div class="col-resizer"></div></th>
                        <th style="min-width: 200px;">Tên công ty<div class="col-resizer"></div></th>
                        <th style="width: 180px;">Lĩnh vực KD/SX<div class="col-resizer"></div></th>
                        <th>Mô tả công việc đã làm<div class="col-resizer"></div></th>
                        @if(!$isLocked)
                            <th style="width: 40px;"></th>
                        @endif
                    </tr>
                </thead>
                <tbody id="domestic-tbody">
                    @php
                        if (!$isLocked && empty($domesticList)) {
                            $domesticList[] = [
                                'time' => '',
                                'company_name' => '',
                                'industry' => '',
                                'job_description' => '',
                            ];
                        }
                    @endphp
                    @foreach($domesticList as $index => $item)
                        <tr class="domestic-row">
                            <td>
                                <input type="text" name="work_history[domestic][{{ $index }}][time]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['time'] ?? '' }}" placeholder="Ví dụ: 09/2021 - 12/2023" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="work_history[domestic][{{ $index }}][company_name]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['company_name'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="work_history[domestic][{{ $index }}][industry]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['industry'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="work_history[domestic][{{ $index }}][job_description]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['job_description'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            @if(!$isLocked)
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm text-danger border-0 p-1 remove-domestic-row-btn" onclick="removeDomesticRow(this)">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(!$isLocked)
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill mt-2" onclick="addDomesticRow()">
                <i class="fas fa-plus me-1"></i>Thêm kinh nghiệm
            </button>
        @endif
    </div>
</div>

<!-- Kinh nghiệm làm việc ngoài nước -->
<div class="col-12 mb-3" id="international-work-section" style="{{ (old('profile_type', $student->profile_type ?? \App\Models\StudentProfile::PROFILE_TYPE_PROCESSING) === 'processing') ? 'display: none !important;' : '' }}">
    <div class="d-flex justify-content-start align-items-center gap-2 mb-2">
        <label class="form-label fw-bold text-secondary small text-uppercase mb-0"><i class="fas fa-globe me-2 text-primary"></i>Kinh nghiệm làm việc ngoài nước</label>
        @if(!$isLocked)
            <button type="button" class="btn btn-sm btn-light rounded-pill border py-0 px-2" id="toggle-international-table-btn" onclick="toggleInternationalTable()" style="font-size: 0.7rem;">
                <i class="fas fa-chevron-down me-1" id="toggle-international-table-icon"></i>
                <span id="toggle-international-table-text">Mở rộng</span>
            </button>
        @endif
    </div>

    <div id="international-table-container" style="display: none;">
        <div class="table-responsive rounded border bg-white shadow-sm">
            <table class="table table-sm table-bordered align-middle mb-0" id="international-table" style="font-size: 0.85rem; min-width: 900px;">
                <thead class="table-light text-center small fw-bold">
                    <tr>
                        <th style="width: 180px;">Thời gian (tháng/năm - tháng/năm)<div class="col-resizer"></div></th>
                        <th style="width: 120px;">Tên nước<div class="col-resizer"></div></th>
                        <th style="width: 180px;">Tên công ty<div class="col-resizer"></div></th>
                        <th style="width: 150px;">Lĩnh vực KD & SX<div class="col-resizer"></div></th>
                        <th>Công việc cụ thể<div class="col-resizer"></div></th>
                        <th style="width: 150px;">Hình thức XNC<div class="col-resizer"></div></th>
                        @if(!$isLocked)
                            <th style="width: 40px;"></th>
                        @endif
                    </tr>
                </thead>
                <tbody id="international-tbody">
                    @php
                        if (!$isLocked && empty($internationalList)) {
                            $internationalList[] = [
                                'time' => '',
                                'country' => '',
                                'company_name' => '',
                                'industry' => '',
                                'job_description' => '',
                                'xnc_type' => '',
                            ];
                        }
                    @endphp
                    @foreach($internationalList as $index => $item)
                        <tr class="international-row">
                            <td>
                                <input type="text" name="work_history[international][{{ $index }}][time]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['time'] ?? '' }}" placeholder="Ví dụ: 09/2021 - 12/2023" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="work_history[international][{{ $index }}][country]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['country'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="work_history[international][{{ $index }}][company_name]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['company_name'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="work_history[international][{{ $index }}][industry]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['industry'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="work_history[international][{{ $index }}][job_description]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['job_description'] ?? '' }}" {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            <td>
                                <input type="text" name="work_history[international][{{ $index }}][xnc_type]" class="form-control form-control-sm border-0 bg-transparent" value="{{ $item['xnc_type'] ?? '' }}" placeholder="Ví dụ: Thực tập sinh..." {{ $isLocked ? 'readonly' : '' }}>
                            </td>
                            @if(!$isLocked)
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm text-danger border-0 p-1 remove-international-row-btn" onclick="removeInternationalRow(this)">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(!$isLocked)
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill mt-2" onclick="addInternationalRow()">
                <i class="fas fa-plus me-1"></i>Thêm kinh nghiệm
            </button>
        @endif
    </div>
</div>

@push('scripts')
<script>
    let familyIndex = {{ count($familyList) }};
    let familyExpanded = false;

    function toggleFamilyRows() {
        const rows = document.querySelectorAll('.family-collapsible-row');
        const icon = document.getElementById('toggle-family-icon');
        const text = document.getElementById('toggle-family-text');
        
        familyExpanded = !familyExpanded;
        
        rows.forEach(row => {
            if (familyExpanded) {
                row.classList.remove('d-none');
            } else {
                row.classList.add('d-none');
            }
        });
        
        if (familyExpanded) {
            if (icon) icon.className = 'fas fa-chevron-up me-1';
            if (text) text.innerText = 'Thu gọn';
        } else {
            if (icon) icon.className = 'fas fa-chevron-down me-1';
            if (text) text.innerText = `Mở rộng (${rows.length})`;
        }
    }

    function addFamilyRow() {
        const tbody = document.getElementById('family-tbody');
        const tr = document.createElement('tr');
        tr.className = 'family-row family-collapsible-row';
        // If currently collapsed, the newly added row should be visible anyway, so no d-none
        tr.innerHTML = `
            <td>
                <input type="text" name="family[${familyIndex}][name]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="date" name="family[${familyIndex}][dob]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="family[${familyIndex}][relation]" class="form-control form-control-sm border-0 bg-transparent" placeholder="Bố, Mẹ...">
            </td>
            <td>
                <input type="text" name="family[${familyIndex}][address]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="family[${familyIndex}][job]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="family[${familyIndex}][phone]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm text-danger border-0 p-1 remove-family-row-btn" onclick="removeFamilyRow(this)">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        familyIndex++;
        updateToggleBtn();
    }

    function removeFamilyRow(btn) {
        const row = btn.closest('tr');
        if (row) {
            row.remove();
            updateToggleBtn();
        }
    }

    function updateToggleBtn() {
        const rows = document.querySelectorAll('.family-collapsible-row');
        const btn = document.getElementById('toggle-family-btn');
        const text = document.getElementById('toggle-family-text');
        
        if (btn) {
            if (rows.length === 0) {
                btn.style.display = 'none';
            } else {
                btn.style.display = 'inline-block';
                if (!familyExpanded) {
                    text.innerText = `Mở rộng (${rows.length})`;
                }
            }
        }
    }

    let educationIndex = {{ count($educationList) }};
    let educationVisible = false;

    function toggleEducationTable() {
        const container = document.getElementById('education-table-container');
        const icon = document.getElementById('toggle-education-table-icon');
        const text = document.getElementById('toggle-education-table-text');
        
        educationVisible = !educationVisible;
        if (educationVisible) {
            container.style.display = 'block';
            if (icon) icon.className = 'fas fa-chevron-up me-1';
            if (text) text.innerText = 'Thu gọn';
        } else {
            container.style.display = 'none';
            if (icon) icon.className = 'fas fa-chevron-down me-1';
            if (text) text.innerText = 'Mở rộng';
        }
    }

    function addEducationRow() {
        const tbody = document.getElementById('education-tbody');
        const tr = document.createElement('tr');
        tr.className = 'education-row';
        tr.innerHTML = `
            <td>
                <input type="text" name="education[${educationIndex}][school_name]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="education[${educationIndex}][time]" class="form-control form-control-sm border-0 bg-transparent" placeholder="Ví dụ: 2018 - 2021">
            </td>
            <td>
                <input type="text" name="education[${educationIndex}][address]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm text-danger border-0 p-1 remove-education-row-btn" onclick="removeEducationRow(this)">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        educationIndex++;
    }

    function removeEducationRow(btn) {
        const row = btn.closest('tr');
        if (row) {
            row.remove();
        }
    }

    let domesticIndex = {{ count($domesticList) }};
    let domesticVisible = false;

    function toggleDomesticTable() {
        const container = document.getElementById('domestic-table-container');
        const icon = document.getElementById('toggle-domestic-table-icon');
        const text = document.getElementById('toggle-domestic-table-text');
        
        domesticVisible = !domesticVisible;
        if (domesticVisible) {
            container.style.display = 'block';
            if (icon) icon.className = 'fas fa-chevron-up me-1';
            if (text) text.innerText = 'Thu gọn';
        } else {
            container.style.display = 'none';
            if (icon) icon.className = 'fas fa-chevron-down me-1';
            if (text) text.innerText = 'Mở rộng';
        }
    }

    function addDomesticRow() {
        const tbody = document.getElementById('domestic-tbody');
        const tr = document.createElement('tr');
        tr.className = 'domestic-row';
        tr.innerHTML = `
            <td>
                <input type="text" name="work_history[domestic][${domesticIndex}][time]" class="form-control form-control-sm border-0 bg-transparent" placeholder="Ví dụ: 09/2021 - 12/2023">
            </td>
            <td>
                <input type="text" name="work_history[domestic][${domesticIndex}][company_name]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="work_history[domestic][${domesticIndex}][industry]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="work_history[domestic][${domesticIndex}][job_description]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm text-danger border-0 p-1 remove-domestic-row-btn" onclick="removeDomesticRow(this)">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        domesticIndex++;
    }

    function removeDomesticRow(btn) {
        const row = btn.closest('tr');
        if (row) {
            row.remove();
        }
    }

    let internationalIndex = {{ count($internationalList) }};
    let internationalVisible = false;

    function toggleInternationalTable() {
        const container = document.getElementById('international-table-container');
        const icon = document.getElementById('toggle-international-table-icon');
        const text = document.getElementById('toggle-international-table-text');
        
        internationalVisible = !internationalVisible;
        if (internationalVisible) {
            container.style.display = 'block';
            if (icon) icon.className = 'fas fa-chevron-up me-1';
            if (text) text.innerText = 'Thu gọn';
        } else {
            container.style.display = 'none';
            if (icon) icon.className = 'fas fa-chevron-down me-1';
            if (text) text.innerText = 'Mở rộng';
        }
    }

    function addInternationalRow() {
        const tbody = document.getElementById('international-tbody');
        const tr = document.createElement('tr');
        tr.className = 'international-row';
        tr.innerHTML = `
            <td>
                <input type="text" name="work_history[international][${internationalIndex}][time]" class="form-control form-control-sm border-0 bg-transparent" placeholder="Ví dụ: 09/2021 - 12/2023">
            </td>
            <td>
                <input type="text" name="work_history[international][${internationalIndex}][country]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="work_history[international][${internationalIndex}][company_name]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="work_history[international][${internationalIndex}][industry]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="work_history[international][${internationalIndex}][job_description]" class="form-control form-control-sm border-0 bg-transparent">
            </td>
            <td>
                <input type="text" name="work_history[international][${internationalIndex}][xnc_type]" class="form-control form-control-sm border-0 bg-transparent" placeholder="Ví dụ: Thực tập sinh...">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm text-danger border-0 p-1 remove-international-row-btn" onclick="removeInternationalRow(this)">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        internationalIndex++;
    }

    function removeInternationalRow(btn) {
        const row = btn.closest('tr');
        if (row) {
            row.remove();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const profileTypeSelect = document.getElementById('profile_type');
        const internationalSection = document.getElementById('international-work-section');
        const intakeYearSection = document.getElementById('intake-year-section');
        const educationPartnerContainer = document.getElementById('education-partner-select-container');
        const exportFactoryContainer = document.getElementById('export-factory-select-container');
        const educationPartnerSelect = document.getElementById('education_partner_id_processing');
        const exportFactorySelect = document.getElementById('education_partner_id_factory');
        const educationAdmissionContainer = document.getElementById('education-admission-select-container');
        const jobPostingContainer = document.getElementById('job-posting-select-container');
        const educationAdmissionSelect = document.getElementById('education_admission_id_processing');
        const jobPostingSelect = document.getElementById('education_admission_id_job_posting');
        
        function updateDynamicFieldsVisibility() {
            if (!profileTypeSelect) return;
            const isProcessing = profileTypeSelect.value === 'processing';
            
            if (internationalSection) {
                if (isProcessing) {
                    internationalSection.style.setProperty('display', 'none', 'important');
                } else {
                    internationalSection.style.removeProperty('display');
                }
            }
            
            if (intakeYearSection) {
                if (isProcessing) {
                    intakeYearSection.style.removeProperty('display');
                } else {
                    intakeYearSection.style.setProperty('display', 'none', 'important');
                }
            }

            if (isProcessing) {
                if (educationPartnerContainer) educationPartnerContainer.style.removeProperty('display');
                if (exportFactoryContainer) exportFactoryContainer.style.setProperty('display', 'none', 'important');
                if (educationPartnerSelect) educationPartnerSelect.removeAttribute('disabled');
                if (exportFactorySelect) exportFactorySelect.setAttribute('disabled', 'disabled');

                if (educationAdmissionContainer) educationAdmissionContainer.style.removeProperty('display');
                if (jobPostingContainer) jobPostingContainer.style.setProperty('display', 'none', 'important');
                if (educationAdmissionSelect) educationAdmissionSelect.removeAttribute('disabled');
                if (jobPostingSelect) jobPostingSelect.setAttribute('disabled', 'disabled');
            } else {
                if (educationPartnerContainer) educationPartnerContainer.style.setProperty('display', 'none', 'important');
                if (exportFactoryContainer) exportFactoryContainer.style.removeProperty('display');
                if (educationPartnerSelect) educationPartnerSelect.setAttribute('disabled', 'disabled');
                if (exportFactorySelect) exportFactorySelect.removeAttribute('disabled');

                if (educationAdmissionContainer) educationAdmissionContainer.style.setProperty('display', 'none', 'important');
                if (jobPostingContainer) jobPostingContainer.style.removeProperty('display');
                if (educationAdmissionSelect) educationAdmissionSelect.setAttribute('disabled', 'disabled');
                if (jobPostingSelect) jobPostingSelect.removeAttribute('disabled');
            }
        }
        
        if (profileTypeSelect) {
            profileTypeSelect.addEventListener('change', updateDynamicFieldsVisibility);
            // Run initially
            updateDynamicFieldsVisibility();
            // Hook into TomSelect if it gets initialized later
            setTimeout(() => {
                if (profileTypeSelect.tomselect) {
                    profileTypeSelect.tomselect.on('change', updateDynamicFieldsVisibility);
                }
            }, 100);
        }

        document.querySelectorAll('.tomselect-user').forEach(function(el) {
            if (el.tomselect) return;
            new TomSelect(el, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
        });

        // Tự động lấy tên Cán bộ tư vấn khi Nguồn đầu vào trống
        const consultantSelect = document.getElementById('consultant_id');
        const sourceInput = document.getElementById('source');
        if (consultantSelect && sourceInput) {
            const handleConsultantChange = function() {
                if (!sourceInput.value.trim()) {
                    let name = '';
                    if (consultantSelect.tomselect) {
                        const val = consultantSelect.tomselect.getValue();
                        if (val) {
                            name = consultantSelect.tomselect.options[val]?.text || '';
                        }
                    } else {
                        const selectedOption = consultantSelect.options[consultantSelect.selectedIndex];
                        name = selectedOption ? selectedOption.text : '';
                    }
                    if (name && !name.includes('-- Chọn --') && !name.includes('-- chọn --')) {
                        sourceInput.value = name.trim();
                    }
                }
            };

            consultantSelect.addEventListener('change', handleConsultantChange);
            setTimeout(() => {
                if (consultantSelect.tomselect) {
                    consultantSelect.tomselect.on('change', handleConsultantChange);
                }
            }, 200);
        }

        // Resizable Columns
        const tables = ['family-table', 'education-table', 'domestic-table', 'international-table'];
        tables.forEach(tableId => {
            const table = document.getElementById(tableId);
            if (table) {
                const cols = table.querySelectorAll('th');
                cols.forEach(col => {
                    const resizer = col.querySelector('.col-resizer');
                    if (!resizer) return;
                    
                    let x = 0;
                    let w = 0;
                    
                    const mouseMoveHandler = function(e) {
                        const dx = e.clientX - x;
                        col.style.width = `${w + dx}px`;
                    };
                    
                    const mouseUpHandler = function() {
                        resizer.classList.remove('resizing');
                        document.removeEventListener('mousemove', mouseMoveHandler);
                        document.removeEventListener('mouseup', mouseUpHandler);
                    };
                    
                    resizer.addEventListener('mousedown', function(e) {
                        x = e.clientX;
                        const styles = window.getComputedStyle(col);
                        w = parseInt(styles.width, 10);
                        
                        resizer.classList.add('resizing');
                        document.addEventListener('mousemove', mouseMoveHandler);
                        document.addEventListener('mouseup', mouseUpHandler);
                    });
                });
            }
        });
    });
</script>
@endpush
