@extends('layouts.admin')

@section('title', 'Tạo hồ sơ học viên')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
@endsection

@section('content')
<div class="processing-create-page">
    <div class="page-head p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-start gap-3">
                <span class="icon-wrap"><i class="fas fa-file-medical"></i></span>
                <div>
                    <h1 class="h4 fw-bold mb-1 d-inline-flex align-items-center gap-2">
                        <span>Tạo hồ sơ học viên</span>
                        <span class="badge rounded-pill text-bg-primary">Mới</span>
                    </h1>
                    <p class="mb-0 small">Nhập liệu nhanh hồ sơ đầu vào, phần chương trình có thể bổ sung sau tư vấn.</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.processing.notification-config') }}" class="btn btn-back rounded-pill px-3">
                    <i class="fas fa-bell me-1"></i>Cấu hình nhận thông báo
                </a>
                <a href="{{ route('admin.processing.index') }}" class="btn btn-back rounded-pill px-3">
                    <i class="fas fa-arrow-left me-1"></i>Quay lại danh sách hồ sơ
                </a>
            </div>
        </div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm">
        <div class="fw-bold mb-1">Có lỗi dữ liệu:</div>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.processing.store') }}" enctype="multipart/form-data" class="d-flex flex-column gap-4 needs-validation" id="processing-create-form" novalidate>
        @csrf

        <div class="section-card card">
            <div class="card-header bg-white border-0 pt-4 px-4 section-header d-flex justify-content-between align-items-center">
                <h5 class="section-title">1) Thông tin và chương trình học viên</h5>
                <button type="button" class="btn btn-sm section-toggle" data-bs-toggle="collapse" data-bs-target="#create-section-student" aria-expanded="true" aria-controls="create-section-student" title="Thu gọn/Mở rộng section">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
            <div id="create-section-student" class="collapse show">
            <div class="card-body p-4">
                <div class="row g-3">
                    @include('admin.processing._form')
                </div>
            </div>
            </div>
        </div>

        <div class="section-card card">
            <div class="card-header bg-white border-0 pt-4 px-4 section-header d-flex justify-content-between align-items-center checklist-section-head">
                <h5 class="section-title">3) Checklist hồ sơ</h5>
                <div class="d-flex gap-2 checklist-section-actions">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" id="add-checklist-row">
                        <i class="fas fa-plus me-1"></i>Thêm mục
                    </button>
                    <button type="button" class="btn btn-sm section-toggle" data-bs-toggle="collapse" data-bs-target="#create-section-checklist" aria-expanded="true" aria-controls="create-section-checklist" title="Thu gọn/Mở rộng section">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>
            <div id="create-section-checklist" class="collapse show">
            <div class="card-body p-4">
                <div class="checklist-list" id="checklist-create-body">
                    @php
                        $oldTitles = old('checklist_titles', [0 => '']);
                        $oldStatuses = old('checklist_statuses', []);
                        $oldNotes = old('checklist_notes', []);
                    @endphp

                    @foreach($oldTitles as $idx => $oldTitle)
                    <div class="check-item" data-checklist-index="{{ $idx }}">
                        <div class="check-item-head">
                            <span class="check-index">#{{ $loop->iteration }}</span>
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill remove-checklist-row"><i class="fas fa-trash"></i></button>
                        </div>
                        <div class="check-item-grid">
                            <div>
                                <label class="form-label" for="checklist-title-{{ $idx }}">Hạng mục</label>
                                <input id="checklist-title-{{ $idx }}" type="text" name="checklist_titles[{{ $idx }}]" class="form-control" value="{{ $oldTitle }}" placeholder="Ví dụ: Hộ chiếu" />
                            </div>
                            <div>
                                <label class="form-label" for="checklist-status-{{ $idx }}">Trạng thái</label>
                                <select id="checklist-status-{{ $idx }}" name="checklist_statuses[{{ $idx }}]" class="form-select">
                                    @foreach($checklistStatusOptions as $value => $label)
                                    <option value="{{ $value }}" {{ ($oldStatuses[$idx] ?? 'missing') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="checklist-note-{{ $idx }}">Ghi chú</label>
                                <input id="checklist-note-{{ $idx }}" type="text" name="checklist_notes[{{ $idx }}]" class="form-control" value="{{ $oldNotes[$idx] ?? '' }}" placeholder="Ví dụ: Cần bổ sung trang công chứng" />
                            </div>
                        </div>
                        <div class="upload-box mt-2">
                            <div class="file-picker">
                                <input id="checklist-file-{{ $idx }}" type="file" name="checklist_attachments[{{ $idx }}][]" class="file-input checklist-file-input" data-file-label-id="checklist-file-label-{{ $idx }}" data-file-preview-id="checklist-file-preview-{{ $idx }}" data-max-files="5" multiple>
                                <label for="checklist-file-{{ $idx }}" class="file-btn"><i class="fas fa-upload"></i>Chọn file</label>
                                <span id="checklist-file-label-{{ $idx }}" class="file-hint">Chưa chọn file</span>
                                <span class="file-limit">Tối đa 5 file/mục</span>
                            </div>
                            <div id="checklist-file-preview-{{ $idx }}" class="file-preview"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            </div>
        </div>

        <div class="section-card card">
            <div class="card-header bg-white border-0 pt-4 px-4 section-header d-flex justify-content-between align-items-center">
                <h5 class="section-title">4) Hồ sơ hoàn thiện</h5>
                <button type="button" class="btn btn-sm section-toggle" data-bs-toggle="collapse" data-bs-target="#create-section-final-files" aria-expanded="true" aria-controls="create-section-final-files" title="Thu gọn/Mở rộng section">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
            <div id="create-section-final-files" class="collapse show">
            <div class="card-body p-4">
                <div class="upload-box">
                    <div class="file-picker">
                        <input id="initial-final-files" type="file" class="file-input" name="initial_final_files[]" data-file-label-id="initial-final-files-label" data-file-preview-id="initial-final-files-preview" data-max-files="15" multiple>
                        <label for="initial-final-files" class="file-btn"><i class="fas fa-upload"></i>Chọn file</label>
                        <span id="initial-final-files-label" class="file-hint">Chưa chọn file</span>
                        <span class="file-limit">Tối đa 15 file</span>
                    </div>
                    <div id="initial-final-files-preview" class="file-preview"></div>
                </div>
            </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.processing.index') }}" class="btn btn-light border rounded-pill px-4">Hủy</a>
            <button type="submit" class="btn btn-primary rounded-pill px-4">
                <i class="fas fa-save me-1"></i>Tạo hồ sơ
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script src="{{ asset('js/modules/file-picker-module.js') }}"></script>
<script>
    let checklistRowIndex = {{ count($oldTitles) ? max(array_keys($oldTitles)) : 0 }};
    const filePickerModule = globalThis.AdminFilePicker?.create();

    // Decoupled: Admissions are now standalone. No need to load by partner.
    function filterAdmissionsByMarket() {
        const marketSelect = document.getElementById('program_country');
        const yearSelect = document.getElementById('intake_year_filter');
        const admissionSelect = document.getElementById('education_admission_id_processing');
        
        if (!marketSelect || !yearSelect || !admissionSelect) return;

        const selectedMarket = marketSelect.value;
        const selectedYear = yearSelect.value;
        
        const allOptions = Array.from(admissionSelect.querySelectorAll('option')).filter(opt => opt.value !== "");

        // 1. Update Years
        const years = [...new Set(allOptions
            .filter(opt => !selectedMarket || opt.getAttribute('data-market') === selectedMarket)
            .map(opt => opt.getAttribute('data-year'))
        )].sort((a, b) => b - a);

        const currentYear = yearSelect.value;
        yearSelect.innerHTML = '<option value="">-- Chọn năm --</option>';
        years.forEach(y => {
            const opt = document.createElement('option');
            opt.value = y;
            opt.textContent = y;
            if (y === currentYear) opt.selected = true;
            yearSelect.appendChild(opt);
        });

        // 2. Update Final Admissions
        allOptions.forEach(opt => {
            const m = opt.getAttribute('data-market');
            const y = opt.getAttribute('data-year');

            const matchMarket = !selectedMarket || m === selectedMarket;
            const matchYear = !yearSelect.value || y === yearSelect.value;

            if (matchMarket && matchYear) {
                opt.hidden = false;
                opt.disabled = false;
            } else {
                opt.hidden = true;
                opt.disabled = true;
                if (opt.selected) admissionSelect.value = "";
            }
        });

        updateDerivedInfo();
    }

    document.getElementById('intake_year_filter')?.addEventListener('change', filterAdmissionsByMarket);

    function updateDerivedInfo() {
        const partnerSelect = document.getElementById('education_partner_id_processing');
        const admissionSelect = document.getElementById('education_admission_id_processing');

        const selectedPartner = partnerSelect?.options[partnerSelect.selectedIndex];
        const selectedAdmission = admissionSelect?.options[admissionSelect.selectedIndex];

        const schoolName = selectedPartner?.dataset?.name || '-';
        const region = selectedPartner ? ([selectedPartner.dataset.city, selectedPartner.dataset.country].filter(Boolean).join(', ') || '-') : (selectedAdmission?.dataset?.market || '-');
        const programTrack = selectedAdmission?.dataset?.programType || '-';
        const intake = selectedAdmission?.dataset?.intakeLabel || '-';

        document.getElementById('derived_school_name').textContent = schoolName;
        document.getElementById('derived_registration_region').textContent = region;
        document.getElementById('derived_program_track').textContent = programTrack;
        document.getElementById('derived_intake').textContent = intake;
    }

    function refreshChecklistIndices() {
        const items = document.querySelectorAll('#checklist-create-body .check-item');
        const canRemove = items.length > 1;

        items.forEach((item, idx) => {
            const indexEl = item.querySelector('.check-index');
            if (indexEl) indexEl.textContent = `#${idx + 1}`;

            const removeBtn = item.querySelector('.remove-checklist-row');
            if (removeBtn) {
                removeBtn.classList.toggle('d-none', !canRemove);
                removeBtn.disabled = !canRemove;
            }
        });
    }

    function buildChecklistItem(index) {
        return `
            <div class="check-item" data-checklist-index="${index}">
                <div class="check-item-head">
                    <span class="check-index">#0</span>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill remove-checklist-row"><i class="fas fa-trash"></i></button>
                </div>
                <div class="check-item-grid">
                    <div>
                        <label class="form-label" for="checklist-title-${index}">Hạng mục</label>
                        <input id="checklist-title-${index}" type="text" name="checklist_titles[${index}]" class="form-control" placeholder="Ví dụ: Hộ chiếu" />
                    </div>
                    <div>
                        <label class="form-label" for="checklist-status-${index}">Trạng thái</label>
                        <select id="checklist-status-${index}" name="checklist_statuses[${index}]" class="form-select">
                            @foreach($checklistStatusOptions as $value => $label)
                            <option value="{{ $value }}" {{ $value === 'missing' ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="checklist-note-${index}">Ghi chú</label>
                        <input id="checklist-note-${index}" type="text" name="checklist_notes[${index}]" class="form-control" placeholder="Ví dụ: Cần bổ sung trang công chứng" />
                    </div>
                </div>
                <div class="upload-box mt-2">
                    <div class="file-picker">
                        <input id="checklist-file-${index}" type="file" name="checklist_attachments[${index}][]" class="file-input checklist-file-input" data-file-label-id="checklist-file-label-${index}" data-file-preview-id="checklist-file-preview-${index}" data-max-files="5" multiple>
                        <label for="checklist-file-${index}" class="file-btn"><i class="fas fa-upload"></i>Chọn file</label>
                        <span id="checklist-file-label-${index}" class="file-hint">Chưa chọn file</span>
                        <span class="file-limit">Tối đa 5 file/mục</span>
                    </div>
                    <div id="checklist-file-preview-${index}" class="file-preview"></div>
                </div>
            </div>
        `;
    }

    function handleChecklistRowRemove(button) {
        const checklistBody = document.getElementById('checklist-create-body');
        const item = button.closest('.check-item');
        if (!checklistBody || !item) {
            return;
        }

        const items = checklistBody.querySelectorAll('.check-item');
        const fileInput = item.querySelector('input[type="file"]');

        if (items.length <= 1) {
            item.querySelectorAll('input[type="text"]').forEach((input) => {
                input.value = '';
            });

            const statusSelect = item.querySelector('select');
            if (statusSelect) {
                statusSelect.value = 'missing';
            }

            if (fileInput) {
                filePickerModule?.clearInput(fileInput);
            }

            return;
        }

        item.remove();
        refreshChecklistIndices();
    }

    function bindChecklistEvents() {
        document.querySelectorAll('.remove-checklist-row').forEach((button) => {
            if (button.dataset.bound === '1') {
                return;
            }

            button.addEventListener('click', function () {
                handleChecklistRowRemove(this);
            });
            button.dataset.bound = '1';
        });
    }

    document.getElementById('add-checklist-row')?.addEventListener('click', function () {
        checklistRowIndex += 1;
        const body = document.getElementById('checklist-create-body');
        if (!body) return;
        body.insertAdjacentHTML('beforeend', buildChecklistItem(checklistRowIndex));
        bindChecklistEvents();
        filePickerModule?.init(body);
        refreshChecklistIndices();
    });

    document.getElementById('education_admission_id_processing')?.addEventListener('change', updateDerivedInfo);
    document.getElementById('education_partner_id_processing')?.addEventListener('change', updateDerivedInfo);

    document.getElementById('processing-create-form')?.addEventListener('submit', function (event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            this.classList.add('was-validated');

            const firstInvalid = this.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.focus({ preventScroll: true });
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        const fullName = document.getElementById('full_name');
        const phone = document.getElementById('student_phone');
        if (fullName) fullName.value = fullName.value.trim();
        if (phone) phone.value = phone.value.trim();
    });

    bindChecklistEvents();
    filePickerModule?.init();
    refreshChecklistIndices();
    updateDerivedInfo();

    document.querySelectorAll('.section-toggle').forEach((toggleBtn) => {
        const targetId = toggleBtn.getAttribute('data-bs-target');
        if (!targetId) {
            return;
        }

        const targetEl = document.querySelector(targetId);
        if (!targetEl) {
            return;
        }

        targetEl.addEventListener('shown.bs.collapse', function () {
            toggleBtn.classList.remove('collapsed');
            toggleBtn.setAttribute('aria-expanded', 'true');
        });

        targetEl.addEventListener('hidden.bs.collapse', function () {
            toggleBtn.classList.add('collapsed');
            toggleBtn.setAttribute('aria-expanded', 'false');
        });
    });

    // Initialize TomSelect for Markets
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.tomselect-tags').forEach(function(el) {
            if (el.tomselect) return;
            const ts = new TomSelect(el, {
                create: true,
                persist: false,
                allowEmptyOption: true,
                placeholder: '-- Chọn hoặc nhập mới --'
            });

            if (el.id === 'program_country') {
                ts.on('change', filterAdmissionsByMarket);
            }
        });

        // Initial pre-fill from selected admission (for Edit mode)
        const admissionSelect = document.getElementById('education_admission_id_processing');
        if (admissionSelect && admissionSelect.value) {
            const selectedOpt = admissionSelect.options[admissionSelect.selectedIndex];
            const yearFilter = document.getElementById('intake_year_filter');
            if (selectedOpt && yearFilter) {
                // We need to run filter once to populate the year options first
                filterAdmissionsByMarket(); 
                yearFilter.value = selectedOpt.getAttribute('data-year');
                // Re-run filter to ensure final select matches the year
                filterAdmissionsByMarket();
            }
        }

        // Initial filter
        filterAdmissionsByMarket();
    });
</script>
@endsection
