<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #f6c23e 0%, #d89f1a 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-star me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Quản Lý Ngày Lễ / Nghỉ
            </h6>
            <div class="d-flex align-items-center gap-2">
                <form method="GET" action="{{ route('admin.work-shifts.index') }}"
                    class="d-flex align-items-center gap-2 m-0">
                    <input type="hidden" name="tab" value="holidays">
                    <div class="bg-white rounded-pill shadow-sm">
                        <select name="holiday_year"
                            class="form-select form-select-sm border-0 bg-transparent rounded-pill px-3 py-2 fw-bold"
                            onchange="this.form.submit()">
                            @for ($y = \Carbon\Carbon::now()->year - 2; $y <= \Carbon\Carbon::now()->year + 2; $y++)
                                <option value="{{ $y }}" {{ $holidayYear == $y ? 'selected' : '' }}>Năm
                                    {{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </form>
                @if ($canCreateHoliday)
                    <button type="button" class="btn btn-sm btn-light rounded-pill px-3 fw-bold shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#holidayModal">
                        <i class="fas fa-plus me-1"></i> Thêm mới
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr style="white-space: nowrap;">
                        <th class="ps-4">Tên Ngày Lễ/Nghỉ</th>
                        <th>Loại</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th class="text-center">Lặp lại hằng năm</th>
                        <th>Ghi chú</th>
                        <th class="text-center pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($holidays as $h)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                {{ $h->name }}
                            </td>
                            <td>
                                @if ($h->type == 'national')
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2">Lễ Quốc
                                        Gia</span>
                                @elseif($h->type == 'company')
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2">Nghỉ
                                        Công Ty</span>
                                @else
                                    <span
                                        class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2">Khác</span>
                                @endif
                            </td>
                            <td class="text-dark fw-bold">
                                {{ \Carbon\Carbon::parse($h->date)->format('d/m/Y') }}
                            </td>
                            <td class="text-dark fw-bold">
                                {{ $h->date_end ? \Carbon\Carbon::parse($h->date_end)->format('d/m/Y') : '--' }}
                            </td>
                            <td class="text-center">
                                @if ($h->is_recurring)
                                    <i class="fas fa-check-circle text-success" title="Có lặp lại"></i>
                                @else
                                    <i class="fas fa-minus text-muted" title="Không lặp lại"></i>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted small text-truncate d-inline-block" style="max-width: 150px;"
                                    title="{{ $h->note }}">
                                    {{ $h->note ?? '--' }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                @if ($canDeleteHoliday)
                                    <form action="{{ route('admin.work-shifts.holidays.destroy', $h->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Bạn có chắc chắn muốn xoá ngày nghỉ này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Xoá">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">--</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="bg-light rounded-circle p-4 mb-3">
                                        <i class="fas fa-calendar-times fa-3x text-secondary opacity-50"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold">Chưa có ngày lễ/nghỉ nào trong năm
                                        {{ $holidayYear }}.</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($holidays->hasPages())
            <div class="p-3 border-top">
                {{ $holidays->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Thêm Ngày Nghỉ / Lễ --}}
<div class="modal fade" id="holidayModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.work-shifts.holidays.store') }}" method="POST"
            class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header border-bottom-0 rounded-top-4 text-white"
                style="background: linear-gradient(135deg, #f6c23e 0%, #d89f1a 100%);">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-calendar-plus me-2"></i>Thêm Ngày Nghỉ / Lễ
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Tên Ngày Nghỉ/Lễ <span
                            class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control border-0 bg-light" required
                        placeholder="VD: Tết Nguyên Đán, Giỗ Tổ...">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-muted">Ngày bắt đầu <span
                                class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control border-0 bg-light" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-muted">Ngày kết thúc</label>
                        <input type="date" name="date_end" class="form-control border-0 bg-light">
                        <div class="form-text" style="font-size: 0.75rem;">(Bỏ trống nếu chỉ 1 ngày)</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Loại Ngày Lễ <span
                            class="text-danger">*</span></label>
                    <select name="type" class="form-select border-0 bg-light" required>
                        <option value="national">Lễ Quốc Gia</option>
                        <option value="company">Nghỉ Công Ty</option>
                        <option value="other">Khác</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Ghi chú thêm</label>
                    <textarea name="note" class="form-control border-0 bg-light" rows="2" placeholder="Chi tiết..."></textarea>
                </div>

                <div class="form-check form-switch mt-3">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_recurring"
                        name="is_recurring" value="1" checked>
                    <label class="form-check-label fw-bold text-dark" for="is_recurring">Lặp lại hằng năm cùng ngày
                        (Dương lịch)</label>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-warning rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-save me-1"></i> Thêm mới
                </button>
            </div>
        </form>
    </div>
</div>
