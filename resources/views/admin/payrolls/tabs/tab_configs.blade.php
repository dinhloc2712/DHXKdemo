<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-sliders-h me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Cơ Cấu Lương Nhân Sự
            </h6>
            <form method="GET" action="{{ route('admin.payrolls.index') }}" class="d-flex align-items-center gap-2">
                <input type="hidden" name="tab" value="configs">
                <div class="bg-white rounded-pill shadow-sm" style="min-width: 220px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                            style="z-index:5;"></i>
                        <input type="text" name="search"
                            class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                            placeholder="Tìm nhân viên..." value="{{ request('search') }}">
                    </div>
                </div>
                <button class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm">
                    <i class="fas fa-search me-1"></i> Tìm
                </button>
            </form>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr style="white-space: nowrap;">
                        <th class="ps-4">Nhân viên</th>
                        <th class="text-end">Lương CT</th>
                        <th class="text-end">Lương CB</th>
                        <th class="text-end">Lương KPI</th>
                        <th class="text-end">Thưởng ĐN</th>
                        <th class="text-end">PC Chức vụ</th>
                        <th class="text-end">PC Trách nhiệm</th>
                        <th class="text-end">PC Học việc</th>
                        <th class="text-center">TC Thường</th>
                        <th class="text-center">TC Lễ</th>
                        <th class="text-center">Phép/tháng</th>
                        <th class="text-center">BHXH%</th>
                        <th class="text-end">Định mức BH</th>
                        <th class="text-center pe-4">Cập nhật</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salaryConfigUsers as $u)
                        @php $cfg = $u->salaryConfig; @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if ($u->avatar)
                                        <img src="{{ asset('storage/' . $u->avatar) }}"
                                            class="rounded-circle me-2 shadow-sm" width="38" height="38"
                                            style="object-fit:cover; border: 2px solid #eee;">
                                    @else
                                        <span
                                            class="rounded-circle d-inline-flex align-items-center justify-content-center
                                bg-light text-secondary fw-bold shadow-sm me-2"
                                            style="width:38px; height:38px; border:2px solid #eee; flex-shrink:0;">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                                            {{ $u->name }}</div>
                                        <small
                                            class="text-muted">{{ $u->department->name ?? ($u->code ?? '—') }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end fw-bold text-dark">
                                {!! $cfg && $cfg->official_salary
                                    ? number_format($cfg->official_salary, 0, ',', '.')
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-end fw-bold text-dark">
                                {!! $cfg && $cfg->base_salary
                                    ? number_format($cfg->base_salary, 0, ',', '.')
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-end fw-bold text-dark">
                                {!! $cfg && $cfg->kpi_salary
                                    ? number_format($cfg->kpi_salary, 0, ',', '.')
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-end text-success fw-bold">
                                {!! $cfg && $cfg->default_bonus
                                    ? number_format($cfg->default_bonus, 0, ',', '.')
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-end text-dark">
                                {!! $cfg && $cfg->position_allowance
                                    ? number_format($cfg->position_allowance, 0, ',', '.')
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-end text-dark">
                                {!! $cfg && $cfg->responsibility_allowance
                                    ? number_format($cfg->responsibility_allowance, 0, ',', '.')
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-end text-dark">
                                {!! $cfg && $cfg->probation_allowance
                                    ? number_format($cfg->probation_allowance, 0, ',', '.')
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-center">
                                {!! $cfg && $cfg->overtime_normal_hours
                                    ? '<span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2">' .
                                        floatval($cfg->overtime_normal_hours) .
                                        'h</span>'
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-center">
                                {!! $cfg && $cfg->overtime_holiday_hours
                                    ? '<span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2">' .
                                        floatval($cfg->overtime_holiday_hours) .
                                        'h</span>'
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2">
                                    {{ floatval($cfg->paid_leave_days ?? 1) }} ngày
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2">
                                    {{ $cfg->health_insurance_percent ?? 0 }}%
                                </span>
                            </td>
                            <td class="text-end text-dark">
                                {!! $cfg && $cfg->insurance_amount
                                    ? number_format($cfg->insurance_amount, 0, ',', '.') . 'đ'
                                    : '<span class="text-muted">—</span>' !!}
                            </td>
                            <td class="text-center pe-4">
                                <button type="button"
                                    class="btn btn-sm btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px;" title="Chỉnh cơ cấu lương"
                                    onclick="openConfigModal({{ $u->id }}, '{{ addslashes($u->name) }}', {{ json_encode($cfg) }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="bg-light rounded-circle p-4 mb-3">
                                        <i class="fas fa-users fa-3x text-secondary opacity-50"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold">Không tìm thấy nhân viên nào.</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $salaryConfigUsers->links() }}
        </div>
    </div>
</div>

{{-- Modal Cập Nhật Cơ Cấu Lương --}}
<div class="modal fade" id="salaryConfigModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 rounded-top-4 text-white"
                style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-sliders-h me-2"></i>Cơ Cấu Lương: <span id="configModalUserName"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="salaryConfigForm" method="POST" action="">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">

                        {{-- Lương chính thức --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Lương Chính Thức</label>
                            <div class="input-group">
                                <input type="text" name="official_salary" id="cfg_official_salary"
                                    class="form-control border-0 bg-light money-input" placeholder="0">
                                <span class="input-group-text border-0 bg-light text-muted">đ</span>
                            </div>
                        </div>

                        {{-- Lương cơ bản --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Lương Cơ Bản</label>
                            <div class="input-group">
                                <input type="text" name="base_salary" id="cfg_base_salary"
                                    class="form-control border-0 bg-light money-input" placeholder="0">
                                <span class="input-group-text border-0 bg-light text-muted">đ</span>
                            </div>
                        </div>

                        {{-- Lương KPI --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Lương Chỉ Tiêu (KPI)</label>
                            <div class="input-group">
                                <input type="text" name="kpi_salary" id="cfg_kpi_salary"
                                    class="form-control border-0 bg-light money-input" placeholder="0">
                                <span class="input-group-text border-0 bg-light text-muted">đ</span>
                            </div>
                        </div>

                        {{-- Thưởng mặc định --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Thưởng Định Kỳ</label>
                            <div class="input-group">
                                <input type="text" name="default_bonus" id="cfg_default_bonus"
                                    class="form-control border-0 bg-light money-input" placeholder="0">
                                <span class="input-group-text border-0 bg-light text-muted">đ</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <small class="text-muted fw-bold text-uppercase"
                                style="font-size:0.7rem; letter-spacing: 1px;">
                                <i class="fas fa-plus-circle me-1"></i> Phụ Cấp
                            </small>
                        </div>

                        {{-- PC Chức vụ --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">PC Chức Vụ</label>
                            <div class="input-group">
                                <input type="text" name="position_allowance" id="cfg_position_allowance"
                                    class="form-control border-0 bg-light money-input" placeholder="0">
                                <span class="input-group-text border-0 bg-light text-muted">đ</span>
                            </div>
                        </div>

                        {{-- PC Trách nhiệm --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">PC Trách Nhiệm</label>
                            <div class="input-group">
                                <input type="text" name="responsibility_allowance"
                                    id="cfg_responsibility_allowance" class="form-control border-0 bg-light money-input"
                                    placeholder="0">
                                <span class="input-group-text border-0 bg-light text-muted">đ</span>
                            </div>
                        </div>

                        {{-- PC Học việc --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">PC Học Việc (Theo công thực tế)</label>
                            <div class="input-group">
                                <input type="text" name="probation_allowance" id="cfg_probation_allowance"
                                    class="form-control border-0 bg-light money-input" placeholder="0">
                                <span class="input-group-text border-0 bg-light text-muted">đ/ngày</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <small class="text-muted fw-bold text-uppercase"
                                style="font-size:0.7rem; letter-spacing: 1px;">
                                <i class="fas fa-clock me-1"></i> Tăng Ca & Thời Gian
                            </small>
                        </div>

                        {{-- Tăng ca thường --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Giờ Tăng Ca (Thường)</label>
                            <div class="input-group">
                                <input type="number" step="any" name="overtime_normal_hours"
                                    id="cfg_overtime_normal_hours" class="form-control border-0 bg-light"
                                    placeholder="0" min="0">
                                <span class="input-group-text border-0 bg-light text-muted">giờ</span>
                            </div>
                        </div>

                        {{-- Tăng ca lễ --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Giờ Tăng Ca (Lễ/Chủ nhật)</label>
                            <div class="input-group">
                                <input type="number" step="any" name="overtime_holiday_hours"
                                    id="cfg_overtime_holiday_hours" class="form-control border-0 bg-light"
                                    placeholder="0" min="0">
                                <span class="input-group-text border-0 bg-light text-muted">giờ</span>
                            </div>
                        </div>

                        {{-- Ngày phép --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Số ngày phép / Tháng</label>
                            <div class="input-group">
                                <input type="number" step="any" name="paid_leave_days" id="cfg_paid_leave_days"
                                    class="form-control border-0 bg-light" placeholder="1" min="0">
                                <span class="input-group-text border-0 bg-light text-muted">ngày</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                            <small class="text-muted fw-bold text-uppercase"
                                style="font-size:0.7rem; letter-spacing: 1px;">
                                <i class="fas fa-umbrella me-1"></i> Quyền Lợi Khác
                            </small>
                        </div>

                        {{-- BHXH --}}
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">% Bảo Hiểm Xã Hội (trừ vào
                                lương)</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="health_insurance_percent"
                                    id="cfg_health_insurance_percent" class="form-control border-0 bg-light"
                                    placeholder="1.5" min="0" max="100">
                                <span class="input-group-text border-0 bg-light text-muted">%</span>
                            </div>
                        </div>

                        {{-- Định mức BH --}}
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Định Mức Đóng Bảo Hiểm</label>
                            <div class="input-group">
                                <input type="text" name="insurance_amount"
                                    id="cfg_insurance_amount" class="form-control border-0 bg-light money-input"
                                    placeholder="0">
                                <span class="input-group-text border-0 bg-light text-muted">đ</span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                        <i class="fas fa-save me-1"></i> Lưu Cơ Cấu Lương
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
