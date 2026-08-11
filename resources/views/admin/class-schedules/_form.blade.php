@section('styles')
    <!-- TomSelect CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .ts-wrapper.form-select-sm {
            padding: 0;
            border: 0;
            min-width: 180px;
        }
        .ts-wrapper.form-select-sm .ts-control {
            font-size: 0.875rem;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            background-color: #ffffff;
            border: 1.5px solid #e2e8f0;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .ts-wrapper.form-select-sm.focus .ts-control {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        .ts-dropdown {
            font-size: 0.875rem;
            border-radius: 0.375rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-color: #e2e8f0;
            z-index: 2000 !important;
        }
    </style>
@endsection

@php
    $classSchedule = $classSchedule ?? new \App\Models\ClassSchedule();
    $items = $classSchedule->exists ? $classSchedule->items : collect();
    $users = \App\Models\User::orderBy('name')->get();
@endphp

<div class="row gx-4">
    <div class="col-12 mb-4">
        <div class="tech-card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="tech-header d-flex align-items-center"
                style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); padding: 1.25rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1);">
                <div class="icon-box me-3 rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); backdrop-filter: blur(4px);">
                    <i class="fas fa-info-circle text-white fs-4"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold text-white text-uppercase" style="letter-spacing: 0.5px;">Thông Tin Chung</h6>
                    <small class="text-white-50">Thiết lập cơ bản cho lịch</small>
                </div>
            </div>
            <div class="card-body p-4 bg-white">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">Tiêu đề lịch <span
                                class="text-danger">*</span></label>
                        <input type="text" name="title"
                            class="form-control bg-light border-0 shadow-none"
                            placeholder="VD: Lịch khai giảng tuần 1..." required
                            value="{{ old('title', $classSchedule->title) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-dark small text-uppercase">Nhãn tuần</label>
                        <input type="text" name="week_label" class="form-control bg-light border-0 shadow-none"
                            placeholder="VD: Tuần 1" value="{{ old('week_label', $classSchedule->week_label) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-dark small text-uppercase">Ngày bắt đầu</label>
                        <input type="date" name="week_start" class="form-control bg-light border-0 shadow-none"
                            value="{{ old('week_start', $classSchedule->week_start?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-dark small text-uppercase">Ngày kết thúc</label>
                        <input type="date" name="week_end" class="form-control bg-light border-0 shadow-none"
                            value="{{ old('week_end', $classSchedule->week_end?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-dark small text-uppercase">Trạng thái hiển thị</label>
                        <div class="form-check form-switch fs-5 mt-1">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_published"
                                value="1" id="isPublished"
                                {{ old('is_published', $classSchedule->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label fs-6 mt-1 text-muted" for="isPublished">Công bố</label>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold text-dark small text-uppercase">Ghi chú chung</label>
                        <textarea name="notes" class="form-control bg-light border-0 shadow-none" rows="2"
                            placeholder="Ghi chú hiển thị cho toàn bộ lịch...">{{ old('notes', $classSchedule->notes) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 mb-4">
        <div class="tech-card">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); padding: 15px 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold d-flex align-items-center">
                        <i class="fas fa-list-ol me-2 opacity-75"></i> Chi Tiết Lịch Học
                    </h6>
                    <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold shadow-sm"
                        id="btn-add-item">
                        <i class="fas fa-plus me-1"></i> Thêm Dòng Lịch
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle" id="items-table" style="font-size: 0.875rem;">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th style="width: 130px;">Ngày</th>
                                <th style="width: 80px;">Thứ</th>
                                <th style="width: 110px;">Giờ bắt đầu</th>
                                <th style="width: 110px;">Giờ kết thúc</th>
                                <th>Lớp học</th>
                                <th style="width: 150px;">Ngôn ngữ / Môn</th>
                                <th>Giáo viên chủ nhiệm</th>
                                <th>Ghi chú</th>
                                <th style="width: 80px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Dòng mẫu để clone (ẩn) --}}
                            <tr class="item-template d-none">
                                <td><input type="date" class="form-control form-control-sm i-date"></td>
                                <td><input type="text" class="form-control form-control-sm i-day bg-light"
                                        placeholder="Tự động" readonly></td>
                                <td><input type="text" class="form-control form-control-sm i-start" placeholder="HH:MM"></td>
                                <td><input type="text" class="form-control form-control-sm i-end" placeholder="HH:MM"></td>
                                <td>
                                    <select class="form-select form-select-sm i-classroom">
                                        <option value="">-- Chọn Lớp --</option>
                                        @foreach (\App\Models\Classroom::orderBy('created_at', 'desc')->get() as $cr)
                                            <option value="{{ $cr->id }}" data-teacher-id="{{ $cr->teacher_id ?? '' }}" data-teacher="{{ $cr->teacher?->name ?? '—' }}" data-subject="{{ $cr->subject ?? '' }}">{{ $cr->name }}
                                                ({{ mb_strtoupper($cr->subject) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select class="form-select form-select-sm i-subject">
                                        <option value="">-- Chọn --</option>
                                        <option value="jp">Tiếng Nhật (JP)</option>
                                        <option value="en">Tiếng Anh (EN)</option>
                                        <option value="kr">Tiếng Hàn (KR)</option>
                                        <option value="cn">Tiếng Trung (CN)</option>
                                                              <td>
                                    <select class="form-select form-select-sm i-teacher">
                                        <option value="">— Chưa phân công —</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="text" class="form-control form-control-sm i-note"
                                        placeholder="Note...">
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-copy-item rounded-circle"
                                            style="width:28px;height:28px;padding:0;" title="Copy dòng này">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-remove-item rounded-circle"
                                            style="width:28px;height:28px;padding:0;" title="Xóa dòng này">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @foreach ($items as $idx => $item)
                                <tr class="item-row">
                                    <td><input type="date" class="form-control form-control-sm i-date"
                                            name="items[{{ $idx }}][schedule_date]" required
                                            value="{{ $item->schedule_date->format('Y-m-d') }}"></td>
                                    <td><input type="text" class="form-control form-control-sm i-day bg-light"
                                            name="items[{{ $idx }}][day_of_week]" placeholder="Tự động"
                                            readonly value="{{ $item->day_of_week }}"></td>
                                    <td><input type="text" class="form-control form-control-sm i-start"
                                            name="items[{{ $idx }}][start_time]" placeholder="HH:MM"
                                            value="{{ $item->start_time ? \Carbon\Carbon::parse($item->start_time)->format('H:i') : '' }}">
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm i-end"
                                            name="items[{{ $idx }}][end_time]" placeholder="HH:MM"
                                            value="{{ $item->end_time ? \Carbon\Carbon::parse($item->end_time)->format('H:i') : '' }}">
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm i-classroom"
                                            name="items[{{ $idx }}][classroom_id]">
                                            <option value="">-- Chọn Lớp --</option>
                                            @foreach (\App\Models\Classroom::orderBy('created_at', 'desc')->get() as $cr)
                                                <option value="{{ $cr->id }}" data-teacher-id="{{ $cr->teacher_id ?? '' }}" data-teacher="{{ $cr->teacher?->name ?? '—' }}" data-subject="{{ $cr->subject ?? '' }}"
                                                    {{ $item->classroom_id == $cr->id ? 'selected' : '' }}>
                                                    {{ $cr->name }} ({{ mb_strtoupper($cr->subject) }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm i-subject"
                                            name="items[{{ $idx }}][subject]">
                                            <option value="">-- Chọn --</option>
                                            <option value="Tiếng Nhật" {{ ($item->classroom?->subject ?? '') === 'jp' ? 'selected' : '' }}>Tiếng Nhật (JP)</option>
                                            <option value="Tiếng Anh" {{ ($item->classroom?->subject ?? '') === 'en' ? 'selected' : '' }}>Tiếng Anh (EN)</option>
                                            <option value="Tiếng Hàn" {{ ($item->classroom?->subject ?? '') === 'kr' ? 'selected' : '' }}>Tiếng Hàn (KR)</option>
                                            <option value="Tiếng Trung" {{ ($item->classroom?->subject ?? '') === 'cn' ? 'selected' : '' }}>Tiếng Trung (CN)</option>
                                            <option value="khác" {{ ($item->classroom?->subject ?? '') === 'khác' ? 'selected' : '' }}>Khác</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm i-teacher"
                                            name="items[{{ $idx }}][teacher_id]">
                                            <option value="">— Chưa phân công —</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ old('items.'.$idx.'.teacher_id', $item->classroom?->teacher_id) == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm i-note"
                                            name="items[{{ $idx }}][note]" placeholder="Note..."
                                            value="{{ $item->note }}"></td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary btn-copy-item rounded-circle"
                                                style="width:28px;height:28px;padding:0;" title="Copy dòng này">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger btn-remove-item rounded-circle"
                                                style="width:28px;height:28px;padding:0;" title="Xóa dòng này">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="text-end mb-5">
    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
        <i class="fas fa-save me-2"></i> Lưu Lịch Khai Giảng
    </button>
</div>

@section('scripts')
    <!-- TomSelect JS -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let itemIndex = {{ $items->count() }};

            function getDayName(dateString) {
                if (!dateString) return '';
                let d = new Date(dateString);
                let days = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
                return days[d.getDay()];
            }

            function initTomSelect(el) {
                if (el.tomselect) return;
                let ts = new TomSelect(el, {
                    allowEmptyOption: true,
                    create: true,
                    placeholder: '-- Chọn Lớp --',
                    dropdownParent: 'body'
                });
                
                ts.on('change', function(value) {
                    let row = el.closest('tr');
                    let teacherSelect = row.querySelector('.i-teacher');
                    let subjectSelect = row.querySelector('.i-subject');
                    if (!value) {
                        if (teacherSelect && teacherSelect.tomselect) {
                            teacherSelect.tomselect.setValue('');
                            teacherSelect.tomselect.enable();
                        }
                        if (subjectSelect) {
                            subjectSelect.value = '';
                        }
                        return;
                    }
                    let opt = el.querySelector('option[value="' + value.replace(/"/g, '\\"') + '"]');
                    let teacherId = opt ? opt.getAttribute('data-teacher-id') : '';
                    let subject = opt ? opt.getAttribute('data-subject') : '';
                    
                    if (teacherSelect && teacherSelect.tomselect) {
                        if (teacherId) {
                            teacherSelect.tomselect.setValue(teacherId);
                            teacherSelect.tomselect.disable();
                        } else {
                            teacherSelect.tomselect.setValue('');
                            teacherSelect.tomselect.enable();
                        }
                    }
                    if (subjectSelect && subject) {
                        subjectSelect.value = subject;
                    }
                });
            }

            function initTeacherSelect(el) {
                if (el.tomselect) return;
                new TomSelect(el, {
                    allowEmptyOption: true,
                    create: false,
                    placeholder: '— Chưa phân công —',
                    dropdownParent: 'body'
                });
            }

            function formatTime(value) {
                if (!value) return '';
                // Replace spaces, dots, commas, dashes with colons
                let clean = value.replace(/[\s\.,\-]/g, ':').trim();
                
                if (!clean.includes(':')) {
                    if (clean.length === 3) {
                        // "730" -> "07:30"
                        clean = "0" + clean.substring(0, 1) + ":" + clean.substring(1);
                    } else if (clean.length === 4) {
                        // "1930" -> "19:30"
                        clean = clean.substring(0, 2) + ":" + clean.substring(2);
                    } else if (clean.length === 1 || clean.length === 2) {
                        let hour = parseInt(clean, 10);
                        if (hour >= 0 && hour <= 23) {
                            clean = String(hour).padStart(2, '0') + ":00";
                        }
                    }
                }
                
                // Now parse parts
                let parts = clean.split(':');
                if (parts.length >= 2) {
                    let hour = parseInt(parts[0], 10);
                    let minStr = parts[1];
                    // If they typed a single digit like "3" in "7:3", treat it as "30"
                    if (minStr.length === 1) {
                        minStr = minStr + "0";
                    }
                    let min = parseInt(minStr, 10) || 0;
                    
                    if (isNaN(hour) || hour < 0 || hour > 23) hour = 0;
                    if (isNaN(min) || min < 0 || min > 59) min = 0;
                    
                    clean = String(hour).padStart(2, '0') + ":" + String(min).padStart(2, '0');
                }
                
                let match = clean.match(/^([01]\d|2[0-3]):([0-5]\d)$/);
                return match ? clean : '';
            }

            // Init TomSelect for all existing rows
            document.querySelectorAll('.item-row .i-classroom').forEach(selectEl => {
                initTomSelect(selectEl);
            });
            document.querySelectorAll('.item-row .i-teacher').forEach(selectEl => {
                initTeacherSelect(selectEl);
            });

            // Format existing time inputs on load
            document.querySelectorAll('.item-row .i-start, .item-row .i-end').forEach(input => {
                let formatted = formatTime(input.value);
                if (formatted) input.value = formatted;
            });

            // Event delegation for formatting time inputs on blur
            document.querySelector('#items-table').addEventListener('blur', function(e) {
                if (e.target.classList.contains('i-start') || e.target.classList.contains('i-end')) {
                    let formatted = formatTime(e.target.value);
                    if (formatted) {
                        e.target.value = formatted;
                    }
                }
            }, true); // Use capture phase because blur does not bubble

            // Attach event listener for existing rows
            document.querySelectorAll('.item-row').forEach(row => {
                let dateInput = row.querySelector('.i-date');
                let dayInput = row.querySelector('.i-day');
                if (dateInput && dayInput) {
                    dateInput.addEventListener('change', function() {
                        dayInput.value = getDayName(this.value);
                    });
                }
            });

            function addItem() {
                let template = document.querySelector('.item-template').cloneNode(true);
                template.classList.remove('item-template', 'd-none');
                template.classList.add('item-row');

                // Update names
                let dateInput = template.querySelector('.i-date');
                dateInput.setAttribute('name', `items[${itemIndex}][schedule_date]`);
                dateInput.required = true;

                let dayInput = template.querySelector('.i-day');
                dayInput.setAttribute('name', `items[${itemIndex}][day_of_week]`);

                template.querySelector('.i-start').setAttribute('name', `items[${itemIndex}][start_time]`);
                template.querySelector('.i-end').setAttribute('name', `items[${itemIndex}][end_time]`);
                
                let classroomSelect = template.querySelector('.i-classroom');
                classroomSelect.setAttribute('name', `items[${itemIndex}][classroom_id]`);
                
                let subjectSelect = template.querySelector('.i-subject');
                subjectSelect.setAttribute('name', `items[${itemIndex}][subject]`);
                
                let teacherSelect = template.querySelector('.i-teacher');
                teacherSelect.setAttribute('name', `items[${itemIndex}][teacher_id]`);
                
                template.querySelector('.i-note').setAttribute('name', `items[${itemIndex}][note]`);

                // Auto calculate day on change
                dateInput.addEventListener('change', function() {
                    dayInput.value = getDayName(this.value);
                });

                // If there are previous rows, auto-fill date/day/session/time based on the last visible row to speed up entry
                let rows = document.querySelectorAll('.item-row');
                if (rows.length > 0) {
                    let lastRow = rows[rows.length - 1];
                    dateInput.value = lastRow.querySelector('.i-date').value;
                    dayInput.value = lastRow.querySelector('.i-day').value;
                    template.querySelector('.i-start').value = lastRow.querySelector('.i-start').value;
                    template.querySelector('.i-end').value = lastRow.querySelector('.i-end').value;
                }

                document.querySelector('#items-table tbody').appendChild(template);
                initTomSelect(classroomSelect);
                initTeacherSelect(teacherSelect);
                itemIndex++;
            }

            function cloneRow(rowToCopy) {
                let template = document.querySelector('.item-template').cloneNode(true);
                template.classList.remove('item-template', 'd-none');
                template.classList.add('item-row');

                // Update names
                let dateInput = template.querySelector('.i-date');
                dateInput.setAttribute('name', `items[${itemIndex}][schedule_date]`);
                dateInput.required = true;

                let dayInput = template.querySelector('.i-day');
                dayInput.setAttribute('name', `items[${itemIndex}][day_of_week]`);

                template.querySelector('.i-start').setAttribute('name', `items[${itemIndex}][start_time]`);
                template.querySelector('.i-end').setAttribute('name', `items[${itemIndex}][end_time]`);
                
                let classroomSelect = template.querySelector('.i-classroom');
                let subjectSelect = template.querySelector('.i-subject');
                let teacherSelect = template.querySelector('.i-teacher');
                
                classroomSelect.setAttribute('name', `items[${itemIndex}][classroom_id]`);
                subjectSelect.setAttribute('name', `items[${itemIndex}][subject]`);
                teacherSelect.setAttribute('name', `items[${itemIndex}][teacher_id]`);
                
                template.querySelector('.i-note').setAttribute('name', `items[${itemIndex}][note]`);

                // Auto calculate day on change
                dateInput.addEventListener('change', function() {
                    dayInput.value = getDayName(this.value);
                });

                // Copy values from rowToCopy
                dateInput.value = rowToCopy.querySelector('.i-date').value;
                dayInput.value = rowToCopy.querySelector('.i-day').value;
                template.querySelector('.i-start').value = rowToCopy.querySelector('.i-start').value;
                template.querySelector('.i-end').value = rowToCopy.querySelector('.i-end').value;
                template.querySelector('.i-note').value = rowToCopy.querySelector('.i-note').value;
                
                // For classroom_id:
                let classroomVal = '';
                let selectEl = rowToCopy.querySelector('.i-classroom');
                if (selectEl) {
                    if (selectEl.tomselect) {
                        classroomVal = selectEl.tomselect.getValue();
                    } else {
                        classroomVal = selectEl.value;
                    }
                }
                
                // For subject:
                let subjectVal = '';
                let subjectSelectEl = rowToCopy.querySelector('.i-subject');
                if (subjectSelectEl) {
                    subjectVal = subjectSelectEl.value;
                }
                
                // For teacher_id:
                let teacherVal = '';
                let teacherDisabled = false;
                let teacherSelectEl = rowToCopy.querySelector('.i-teacher');
                if (teacherSelectEl) {
                    if (teacherSelectEl.tomselect) {
                        teacherVal = teacherSelectEl.tomselect.getValue();
                        teacherDisabled = teacherSelectEl.tomselect.isDisabled;
                    } else {
                        teacherVal = teacherSelectEl.value;
                        teacherDisabled = teacherSelectEl.disabled;
                    }
                }
                
                if (teacherDisabled) {
                    teacherSelect.setAttribute('disabled', 'disabled');
                } else {
                    teacherSelect.removeAttribute('disabled');
                }

                // Insert right after rowToCopy
                rowToCopy.parentNode.insertBefore(template, rowToCopy.nextSibling);
                
                initTomSelect(classroomSelect);
                initTeacherSelect(teacherSelect);
                
                if (classroomVal && classroomSelect.tomselect) {
                    // Check if option exists in the new tomselect
                    if (!classroomSelect.tomselect.options[classroomVal]) {
                        classroomSelect.tomselect.addOption({value: classroomVal, text: classroomVal});
                    }
                    classroomSelect.tomselect.setValue(classroomVal);
                }
                
                if (subjectVal) {
                    subjectSelect.value = subjectVal;
                }
                
                if (teacherVal && teacherSelect.tomselect) {
                    teacherSelect.tomselect.setValue(teacherVal);
                }

                itemIndex++;
            }

            document.getElementById('btn-add-item').addEventListener('click', addItem);

            // Delegations for table actions
            document.querySelector('#items-table').addEventListener('click', function(e) {
                if (e.target.closest('.btn-remove-item')) {
                    e.target.closest('tr').remove();
                } else if (e.target.closest('.btn-copy-item')) {
                    let row = e.target.closest('tr');
                    cloneRow(row);
                }
            });

            // Add an initial empty row if new
            if (itemIndex === 0) {
                addItem();
            }
        });
    </script>
@endsection
