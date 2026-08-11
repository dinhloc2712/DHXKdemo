@extends('layouts.admin')
@section('title', 'Quản lý Bảng Lương')
@section('page-title', 'Bảng Lương & Cơ Cấu Lương')

@section('content')

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Bảng Lương</h1>
            <p class="mb-0 text-muted small">Xem bảng lương và cấu hình cơ cấu lương nhân sự</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tab Navigation --}}
    @can('view_payroll')
    <div class="mb-4">
        <ul class="nav nav-pills nav-pills-tech" id="payrollTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link mt-2 {{ $tab === 'payrolls' ? 'active' : '' }}" id="payrolls-tab" data-bs-toggle="tab" data-bs-target="#payrolls"
                    type="button" role="tab">
                    <i class="fas fa-file-invoice-dollar"></i> Bảng Lương
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link mt-2 {{ $tab === 'configs' ? 'active' : '' }}" id="configs-tab" data-bs-toggle="tab" data-bs-target="#configs" type="button"
                    role="tab">
                    <i class="fas fa-sliders-h"></i> Cơ Cấu Lương
                </button>
            </li>
        </ul>
    </div>
    @endcan

    <div class="tab-content" id="payrollTabsContent">
        {{-- Tab Bảng Lương --}}
        <div class="tab-pane fade {{ $tab === 'payrolls' ? 'show active' : '' }}" id="payrolls" role="tabpanel" tabindex="0">
            @include('admin.payrolls.tabs.tab_payrolls')
        </div>

        {{-- Tab Cơ Cấu Lương --}}
        @can('view_payroll')
        <div class="tab-pane fade {{ $tab === 'configs' ? 'show active' : '' }}" id="configs" role="tabpanel" tabindex="0">
            @include('admin.payrolls.tabs.tab_configs')
        </div>
        @endcan
    </div>

    {{-- Modal Sinh Lương (dùng chung ở cả 2 tabs) --}}
    <div class="modal fade" id="generatePayrollModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="fas fa-calculator me-2"></i>Tính & Sinh Bảng Lương</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        tabindex="-1"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-3 small">
                        <i class="fas fa-info-circle me-1"></i> Quá trình sinh lương sẽ đọc <strong>Số Công Chuẩn</strong>
                        đã cài đặt, sau đó lọc toàn bộ dữ liệu chấm công và
                        các giao dịch thưởng, phạt, ứng lương của nhân sự trong kỳ. Phiếu lương tạo ra sẽ ở trạng thái
                        "Nháp". Những phiếu đã Chốt sẽ không bị ghi đè!
                    </div>
                    <form action="{{ route('admin.payrolls.generate') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">Của Tháng <span
                                        class="text-danger">*</span></label>
                                <select name="month" class="form-select border-0 bg-light" required>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}"
                                            {{ \Carbon\Carbon::now()->month == $i ? 'selected' : '' }}>Tháng
                                            {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">Kỳ Năm <span
                                        class="text-danger">*</span></label>
                                <select name="year" class="form-select border-0 bg-light" required>
                                    <option value="{{ \Carbon\Carbon::now()->year - 1 }}">
                                        {{ \Carbon\Carbon::now()->year - 1 }}</option>
                                    <option value="{{ \Carbon\Carbon::now()->year }}" selected>
                                        {{ \Carbon\Carbon::now()->year }}</option>
                                </select>
                            </div>
                        </div>

                </div>

                <div class="d-flex justify-content-end gap-2 border-top p-3">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="fas fa-bolt me-1"></i> Bắt đầu tính
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>

    {{-- Modal Cài Công Chuẩn --}}
    <div class="modal fade" id="configStandardDaysModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 bg-secondary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="fas fa-calendar-check me-2"></i>Cài Đặt Công Chuẩn</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        tabindex="-1"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-light border-0 rounded-3 small text-muted">
                        <i class="fas fa-info-circle me-1"></i> Cài đặt số công chuẩn cho một tháng cụ thể. Dữ liệu này sẽ
                        được lưu cố định làm căn cứ để sinh lương.
                    </div>
                    <form action="{{ route('admin.payrolls.storeStandardDays') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">Của Tháng <span
                                        class="text-danger">*</span></label>
                                <select name="month" class="form-select border-0 bg-light" required>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}"
                                            {{ \Carbon\Carbon::now()->month == $i ? 'selected' : '' }}>Tháng
                                            {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">Kỳ Năm <span
                                        class="text-danger">*</span></label>
                                <select name="year" class="form-select border-0 bg-light" required>
                                    <option value="{{ \Carbon\Carbon::now()->year - 1 }}">
                                        {{ \Carbon\Carbon::now()->year - 1 }}</option>
                                    <option value="{{ \Carbon\Carbon::now()->year }}" selected>
                                        {{ \Carbon\Carbon::now()->year }}</option>
                                    <option value="{{ \Carbon\Carbon::now()->year + 1 }}">
                                        {{ \Carbon\Carbon::now()->year + 1 }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Số Công Chuẩn <span
                                    class="text-danger">*</span></label>
                            <input type="number" step="any" min="1" name="standard_days" value="26"
                                class="form-control border-0 bg-light fw-bold" required>
                            <div class="form-text mt-1" style="font-size: 0.8rem;">
                                Ví dụ: Tháng này có 26 ngày làm việc thì nhập 26. Hệ thống sẽ căn cứ vào đây để chia lương
                                <strong>(Lương cứng / Công Chuẩn) * Thực Tế</strong>.
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 border-top pt-3">
                            <button type="button" class="btn btn-light rounded-pill px-4"
                                data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Lưu Cài Đặt
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var triggerTabList = [].slice.call(document.querySelectorAll('#payrollTabs button'));

            triggerTabList.forEach(function(triggerEl) {
                triggerEl.addEventListener('show.bs.tab', function(event) {
                    let targetId = triggerEl.getAttribute('data-bs-target');
                    localStorage.setItem('activePayrollTab', targetId);

                    // Cập nhật URL với query param ?tab=
                    let tabName = targetId.replace('#', '');
                    let url = new URL(window.location.href);
                    url.searchParams.set('tab', tabName);
                    window.history.pushState({}, '', url);
                });
            });

            // Ưu tiên đọc từ URL query parameter trước
            const urlParams = new URLSearchParams(window.location.search);
            const tabFromUrl = urlParams.get('tab');

            let tabToActivate = null;

            if (tabFromUrl) {
                tabToActivate = document.querySelector('#payrollTabs button[data-bs-target="#' + tabFromUrl + '"]');
            }

            // Nếu URL không có hoặc tab không hợp lệ, fallback sang localStorage
            if (!tabToActivate) {
                let savedTab = localStorage.getItem('activePayrollTab');
                if (savedTab) {
                    tabToActivate = document.querySelector('#payrollTabs button[data-bs-target="' + savedTab +
                        '"]');
                }
            }

            // Fallback tab đầu tiên
            if (!tabToActivate) {
                tabToActivate = document.querySelector('#payrollTabs button');
            }

            if (tabToActivate) {
                var tab = new bootstrap.Tab(tabToActivate);
                tab.show();

                if (!tabFromUrl) {
                    let tabName = tabToActivate.getAttribute('data-bs-target').replace('#', '');
                    let url = new URL(window.location.href);
                    url.searchParams.set('tab', tabName);
                    window.history.replaceState({}, '', url);
                }
            }
        });

        // Helper to format string numbers with dots
        function formatNumberString(val) {
            if (val === null || val === undefined || val === '') return '';
            let str = val.toString();
            // Handle DB decimal strings like "15000000.00"
            if (/^\d+\.\d{1,2}$/.test(str)) {
                str = Math.round(parseFloat(str)).toString();
            }
            // Remove everything except digits
            let clean = str.replace(/\D/g, '');
            if (clean === '') return '';
            // Format with dots
            return parseInt(clean, 10).toLocaleString('vi-VN');
        }

        // Helper to strip dots
        function stripNumberString(val) {
            if (!val) return '';
            return val.toString().replace(/\./g, '');
        }

        // Format input value as user types
        document.addEventListener('input', function(e) {
            if (e.target && e.target.classList.contains('money-input')) {
                let cursorPosition = e.target.selectionStart;
                let oldLength = e.target.value.length;
                
                let formatted = formatNumberString(e.target.value);
                e.target.value = formatted;
                
                let newLength = formatted.length;
                cursorPosition = cursorPosition + (newLength - oldLength);
                e.target.setSelectionRange(cursorPosition, cursorPosition);
            }
        });

        // Strip dots before form submission
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('salaryConfigForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    document.querySelectorAll('.money-input').forEach(function(el) {
                        el.value = stripNumberString(el.value);
                    });
                });
            }
        });

        function openConfigModal(userId, userName, cfg) {
            document.getElementById('configModalUserName').textContent = userName;
            document.getElementById('salaryConfigForm').action = `/admin/payrolls/config/${userId}`;

            const fields = ['official_salary', 'base_salary', 'kpi_salary', 'default_bonus',
                'position_allowance', 'responsibility_allowance', 'probation_allowance',
                'paid_leave_days', 'health_insurance_percent', 'insurance_amount', 'overtime_normal_hours', 'overtime_holiday_hours'
            ];

            fields.forEach(f => {
                const el = document.getElementById('cfg_' + f);
                if (el) {
                    let val = (cfg && cfg[f] !== null && cfg[f] !== undefined) ? cfg[f] : '';
                    if (el.classList.contains('money-input')) {
                        el.value = formatNumberString(val);
                    } else {
                        el.value = val;
                    }
                }
            });

            new bootstrap.Modal(document.getElementById('salaryConfigModal')).show();
        }
    </script>
@endsection
