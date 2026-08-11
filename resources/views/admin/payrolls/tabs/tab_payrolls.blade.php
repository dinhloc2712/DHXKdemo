<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-money-check-alt me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Bảng Lương Nhân Sự
            </h6>

            <form method="GET" action="{{ route('admin.payrolls.index') }}"
                class="d-flex align-items-center flex-wrap gap-2">
                <input type="hidden" name="tab" value="payrolls">

                {{-- Tháng --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Tháng</small>
                    <select name="month"
                        class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                        style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}"
                                {{ request('month', \Carbon\Carbon::now()->month) == $i ? 'selected' : '' }}>
                                {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                {{-- Năm --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Năm</small>
                    <select name="year"
                        class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                        style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        <option value="{{ \Carbon\Carbon::now()->year - 1 }}"
                            {{ request('year', \Carbon\Carbon::now()->year) == \Carbon\Carbon::now()->year - 1 ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::now()->year - 1 }}</option>
                        <option value="{{ \Carbon\Carbon::now()->year }}"
                            {{ request('year', \Carbon\Carbon::now()->year) == \Carbon\Carbon::now()->year ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::now()->year }}</option>
                        <option value="{{ \Carbon\Carbon::now()->year + 1 }}"
                            {{ request('year', \Carbon\Carbon::now()->year) == \Carbon\Carbon::now()->year + 1 ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::now()->year + 1 }}</option>
                    </select>
                </div>

                {{-- Search (Chỉ hiện nếu có quyền xem tất cả) --}}
                @can('view_payroll')
                <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                            style="z-index: 5;"></i>
                        <input type="text" name="search"
                            class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                            placeholder="Tìm nhân viên..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Xuất Excel Button --}}
                <a href="{{ route('admin.payrolls.export-excel', request()->all()) }}"
                    class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center">
                    <i class="fas fa-file-excel me-1"></i> Xuất Excel
                </a>

                {{-- Cài Công Chuẩn Button --}}
                <button type="button"
                    class="btn btn-sm btn-light text-primary rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center"
                    data-bs-toggle="modal" data-bs-target="#configStandardDaysModal">
                    <i class="fas fa-calendar-check me-1"></i> Cài Công Chuẩn
                </button>

                {{-- Sinh Lương Button --}}
                <button type="button"
                    class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold shadow-sm d-flex align-items-center"
                    data-bs-toggle="modal" data-bs-target="#generatePayrollModal">
                    <i class="fas fa-cogs me-1"></i> Sinh Lương
                </button>
                @endcan
            </form>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0" style="font-size: 0.82rem;">
                <thead>
                    <tr style="white-space: nowrap;">
                        <th class="ps-4">Mã NV</th>
                        <th>Nhân viên</th>
                        <th class="text-center">Tháng/Năm</th>
                        <th class="text-center">Công Chuẩn</th>
                        <th class="text-center">Công Thực Tế</th>
                        <th class="text-end">Lương CT</th>
                        <th class="text-end">Lương CB</th>
                        <th class="text-end">Lương KPI</th>
                        <th class="text-end">Thưởng ĐN</th>
                        <th class="text-end">PC Chức vụ <small class="text-white-50 fw-normal">(theo công)</small></th>
                        <th class="text-end">PC Trách nhiệm <small class="text-white-50 fw-normal">(theo công)</small>
                        </th>
                        <th class="text-end">PC Học việc <small class="text-white-50 fw-normal">(theo CTT)</small>
                        </th>
                        <th class="text-end">PC Hỗ trợ CV <small class="text-white-50 fw-normal">(theo công)</small>
                        </th>
                        <th class="text-end">Lương công ngày <small class="text-white-50 fw-normal">(CB theo
                                công)</small></th>
                        <th class="text-end">Lương TC Thường</th>
                        <th class="text-end">Lương TC Lễ</th>
                        <th class="text-end">Lương Phép</th>
                        <th class="text-end text-success">+ Thưởng</th>
                        <th class="text-end text-danger">- Phạt/Ứng</th>
                        <th class="text-end text-danger">- BHXH</th>
                        <x-admin.table-header key="net_salary" label="Thực Nhận" :sortColumn="$sortColumn" :sortOrder="$sortOrder"
                            class="text-end" />
                        <x-admin.table-header key="status" label="Trạng thái" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <th class="text-end pe-4">Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payrolls as $pr)
                        @php
                            // Đọc giá trị đã được lưu vào DB khi Sinh Lương
                            $officialSalary = $pr->official_salary;
                            $baseSalary = $pr->base_salary;
                            $kpiSalary = $pr->kpi_salary;
                            $defaultBonusConfig = $pr->default_bonus_config;
                            $positionAllowance = $pr->position_allowance;
                            $responsibilityAllowance = $pr->responsibility_allowance;
                            $positionEarned = $pr->position_earned;
                            $responsibilityEarned = $pr->responsibility_earned;
                            $probationAllowance = $pr->probation_allowance;
                            $probationEarned = $pr->probation_earned;
                            $supportEarned = $pr->support_earned;
                            $baseDayEarned = $pr->base_day_earned;
                            $overtimeNormalEarned = $pr->overtime_normal_earned;
                            $overtimeHolidayEarned = $pr->overtime_holiday_earned;
                            $paidLeaveEarned = $pr->paid_leave_earned;

                            // Tính support_base để kiểm tra âm/dương khi hiển thị
                            $supportBase =
                                $officialSalary - $baseSalary - $positionAllowance - $responsibilityAllowance;
                        @endphp
                        <tr>
                            {{-- Mã NV --}}
                            <td class="ps-4 fw-bold text-secondary">
                                {{ $pr->user->code ?? '---' }}
                            </td>

                            {{-- Nhân viên --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    @if ($pr->user->avatar)
                                        <img src="{{ asset('storage/' . $pr->user->avatar) }}"
                                            class="rounded-circle me-2 shadow-sm" width="36" height="36"
                                            style="object-fit:cover; border: 2px solid #fff;">
                                    @else
                                        <span
                                            class="rounded-circle d-inline-flex align-items-center justify-content-center bg-light text-secondary fw-bold shadow-sm me-2"
                                            style="width: 36px; height: 36px; border: 2px solid #fff; flex-shrink:0;">
                                            {{ strtoupper(substr($pr->user->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark">{{ $pr->user->name }}</div>
                                        <small class="text-muted">{{ $pr->user->phone ?? $pr->user->email }}</small>
                                    </div>
                                </div>
                            </td>

                            {{-- Tháng/Năm --}}
                            <td class="text-center text-muted">
                                {{ $pr->month }}/{{ $pr->year }}
                            </td>

                            {{-- Công chuẩn --}}
                            <td class="text-center">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 rounded-pill">
                                    {{ floatval($pr->standard_days) }}
                                </span>
                            </td>

                            {{-- Công thực tế --}}
                            <td class="text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-2 rounded-pill fw-bold">
                                    {{ floatval($pr->actual_working_days) }}
                                </span>
                            </td>

                            {{-- Lương CT (từ config, không tính theo công) --}}
                            <td class="text-end fw-bold text-dark">
                                {!! $officialSalary ? number_format($officialSalary, 0, ',', '.') : '<span class="text-muted">—</span>' !!}
                            </td>

                            {{-- Lương CB (từ config, không tính theo công) --}}
                            <td class="text-end fw-bold text-dark">
                                {!! $baseSalary ? number_format($baseSalary, 0, ',', '.') : '<span class="text-muted">—</span>' !!}
                            </td>

                            {{-- Lương KPI (từ config) --}}
                            <td class="text-end fw-bold text-dark">
                                {!! $kpiSalary ? number_format($kpiSalary, 0, ',', '.') : '<span class="text-muted">—</span>' !!}
                            </td>

                            {{-- Thưởng ĐN (snapshot) --}}
                            <td class="text-end text-success fw-bold">
                                {!! $defaultBonusConfig ? number_format($defaultBonusConfig, 0, ',', '.') : '<span class="text-muted">—</span>' !!}
                            </td>

                            {{-- PC Chức vụ theo công (stored) --}}
                            <td class="text-end">
                                @if ($positionAllowance > 0)
                                    <span
                                        class="fw-bold text-dark">{{ number_format($positionEarned, 0, ',', '.') }}</span>
                                    <br><small class="text-muted">(gốc:
                                        {{ number_format($positionAllowance, 0, ',', '.') }})</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- PC Trách nhiệm theo công (stored) --}}
                            <td class="text-end">
                                @if ($responsibilityAllowance > 0)
                                    <span
                                        class="fw-bold text-dark">{{ number_format($responsibilityEarned, 0, ',', '.') }}</span>
                                    <br><small class="text-muted">(gốc:
                                        {{ number_format($responsibilityAllowance, 0, ',', '.') }})</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- PC Học việc theo công thực tế (stored) --}}
                            <td class="text-end">
                                @if ($probationAllowance > 0)
                                    <span
                                        class="fw-bold text-dark">{{ number_format($probationEarned, 0, ',', '.') }}</span>
                                    <br><small class="text-muted">(gốc:
                                        {{ number_format($probationAllowance, 0, ',', '.') }})</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- PC Hỗ trợ CV theo công --}}
                            <td class="text-end">
                                @if ($supportEarned != 0)
                                    <span class="fw-bold {{ $supportEarned < 0 ? 'text-danger' : 'text-dark' }}">
                                        {{ number_format($supportEarned, 0, ',', '.') }}
                                    </span>
                                    <br><small class="text-muted">(gốc:
                                        {{ number_format($supportBase, 0, ',', '.') }})</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Lương công ngày (CB theo công) --}}
                            <td class="text-end">
                                @if ($baseSalary > 0)
                                    <span
                                        class="fw-bold text-primary">{{ number_format($baseDayEarned, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Lương TC Thường --}}
                            <td class="text-end">
                                @if ($overtimeNormalEarned > 0)
                                    <span
                                        class="fw-bold text-dark">{{ number_format($overtimeNormalEarned, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Lương TC Lễ --}}
                            <td class="text-end">
                                @if ($overtimeHolidayEarned > 0)
                                    <span
                                        class="fw-bold text-dark">{{ number_format($overtimeHolidayEarned, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Lương Phép --}}
                            <td class="text-end">
                                @if ($paidLeaveEarned > 0)
                                    <span
                                        class="fw-bold text-info">{{ number_format($paidLeaveEarned, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Thưởng --}}
                            <td class="text-end text-success fw-bold">
                                {{ number_format($pr->total_bonus, 0, ',', '.') }}
                            </td>

                            {{-- Phạt/Ứng --}}
                            <td class="text-end text-danger fw-bold">
                                {{ number_format($pr->total_penalty + $pr->total_advance, 0, ',', '.') }}
                            </td>

                            {{-- BHXH --}}
                            @php
                                $insPercent = $pr->user->salaryConfig->health_insurance_percent ?? 0;
                                $insAmount = $pr->user->salaryConfig->insurance_amount ?? 0;
                                $insDeduction = ($insPercent * $insAmount) / 100;
                            @endphp
                            <td class="text-end text-danger">
                                @if ($insDeduction > 0)
                                    <span class="fw-bold">{{ number_format($insDeduction, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            {{-- Thực nhận --}}
                            <td class="text-end fw-bold text-primary" style="font-size: 1rem;">
                                {{ number_format($pr->net_salary, 0, ',', '.') }} <small>đ</small>
                            </td>

                            {{-- Trạng thái --}}
                            <td>
                                @if ($pr->status == 'draft')
                                    <span
                                        class="badge bg-secondary bg-opacity-10 text-secondary border rounded-pill px-2">Nháp</span>
                                @elseif($pr->status == 'approved')
                                    <span
                                        class="badge bg-success bg-opacity-10 text-success border rounded-pill px-2">Đã
                                        chốt</span>
                                @elseif($pr->status == 'paid')
                                    <span
                                        class="badge bg-primary bg-opacity-10 text-primary border rounded-pill px-2">Đã
                                        thanh toán</span>
                                @endif
                            </td>

                            {{-- Chi tiết --}}
                            <td class="text-end pe-4">
                                <div class="d-flex gap-1 justify-content-end">
                                    @can('approve_payroll')
                                        @if($pr->status != 'paid')
                                            <form action="{{ route('admin.payrolls.updateStatus', $pr->id) }}" method="POST" onsubmit="confirmApprove(event, this);" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="paid">
                                                <button type="submit" class="btn btn-sm btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center"
                                                    style="width: 32px; height: 32px;" title="Duyệt Lương (Thanh toán & Tạo phiếu chi)">
                                                    <i class="fas fa-check-double"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                    <a href="{{ route('admin.payrolls.payslip', $pr->id) }}" target="_blank"
                                        class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px;" title="In phiếu lương (PDF)">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="18" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="bg-light rounded-circle p-4 mb-3">
                                        <i class="fas fa-folder-open fa-3x text-secondary opacity-50"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold">Chưa có bảng lương tháng này.</h6>
                                    <p class="text-muted small mb-0">Nhấn nút "Sinh Lương" để hệ thống tính toán tự
                                        động.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $payrolls->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmApprove(e, form) {
        e.preventDefault();
        Swal.fire({
            title: 'Xác nhận duyệt?',
            text: "Bạn có chắc chắn muốn duyệt và thanh toán phiếu lương này? Phiếu chi sẽ được tạo tự động.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        })
    }
</script>
@endpush
