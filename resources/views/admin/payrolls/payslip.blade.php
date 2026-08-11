<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiếu Lương - {{ $payroll->user->name }} - Tháng {{ $payroll->month }}/{{ $payroll->year }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
            color: #1f2937;
        }

        .payslip-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .company-name {
            font-size: 24px;
            font-weight: 700;
            color: #1d4ed8;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }

        .company-info {
            font-size: 13px;
            color: #6b7280;
            margin: 0 0 15px 0;
        }

        .payslip-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin: 0;
            text-transform: uppercase;
        }

        .payslip-subtitle {
            font-size: 14px;
            color: #4b5563;
            margin-top: 5px;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            background: #f9fafb;
            padding: 15px 20px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }

        .info-col {
            flex: 1;
        }

        .info-row {
            margin-bottom: 8px;
            font-size: 14px;
        }

        .info-label {
            font-weight: 600;
            color: #4b5563;
            display: inline-block;
            width: 120px;
        }

        .info-value {
            color: #111827;
            font-weight: 500;
        }

        .salary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .salary-table th {
            background-color: #f3f4f6;
            color: #374151;
            font-weight: 600;
            text-align: left;
            padding: 12px 15px;
            border-bottom: 2px solid #d1d5db;
            font-size: 14px;
        }

        .salary-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .salary-table td.amount {
            text-align: right;
            font-weight: 500;
            color: #111827;
        }

        .section-header td {
            background-color: #f9fafb;
            font-weight: 600;
            color: #1d4ed8;
        }

        .total-row td {
            background-color: #eff6ff;
            font-weight: 700;
            font-size: 16px;
            border-top: 2px solid #bfdbfe;
            border-bottom: 2px solid #bfdbfe;
        }

        .total-row td.amount {
            color: #1d4ed8;
        }

        .deduction td.amount {
            color: #dc2626;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            padding: 0 40px;
        }

        .signature-box {
            text-align: center;
        }

        .signature-title {
            font-weight: 600;
            color: #111827;
            font-size: 15px;
            margin-bottom: 80px;
        }

        .signature-name {
            font-weight: 600;
            color: #374151;
            border-top: 1px dashed #9ca3af;
            padding-top: 10px;
            width: 150px;
            margin: 0 auto;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .payslip-container {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }

            @page {
                size: A4;
                margin: 2cm;
            }
        }
    </style>
</head>

<body>
    @php
        $allowances =
            $payroll->position_earned +
            $payroll->responsibility_earned +
            $payroll->probation_earned +
            $payroll->support_earned;
        $overtime = $payroll->overtime_normal_earned + $payroll->overtime_holiday_earned;
    @endphp

    <div class="payslip-container">
        <!-- Header -->
        <div class="header">
            <h1 class="company-name">KBTECH</h1>
            <p class="company-info">11 Huỳnh Thúc Kháng, Phường Trường Vinh, Tỉnh Nghệ An, Việt Nam</p>
            <h2 class="payslip-title">PHIẾU LƯƠNG NHÂN VIÊN</h2>
            <p class="payslip-subtitle">Kỳ lương: Tháng {{ $payroll->month }} năm {{ $payroll->year }}</p>
        </div>

        <!-- Employee Info -->
        <div class="info-section">
            <div class="info-col">
                <div class="info-row">
                    <span class="info-label">Mã nhân viên:</span>
                    <span class="info-value">{{ $payroll->user->code ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Họ và tên:</span>
                    <span class="info-value">{{ $payroll->user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phòng ban:</span>
                    <span class="info-value">{{ $payroll->user->department->name ?? 'N/A' }}</span>
                </div>
            </div>
            <div class="info-col">
                <div class="info-row">
                    <span class="info-label">Lương cơ bản:</span>
                    <span class="info-value">{{ number_format($payroll->base_salary, 0, ',', '.') }} đ</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Công chuẩn:</span>
                    <span class="info-value">{{ floatval($payroll->standard_days) }} ngày</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Công thực tế:</span>
                    <span class="info-value">{{ floatval($payroll->actual_working_days) }} ngày</span>
                </div>
            </div>
        </div>

        <!-- Salary Details -->
        <table class="salary-table">
            <thead>
                <tr>
                    <th style="width: 70%;">Chi tiết các khoản</th>
                    <th style="width: 30%; text-align: right;">Số tiền (VNĐ)</th>
                </tr>
            </thead>
            <tbody>
                <!-- Thu nhập -->
                <tr class="section-header">
                    <td colspan="2">I. CÁC KHOẢN THU NHẬP</td>
                </tr>
                <tr>
                    <td>Lương theo thời gian (theo công thực tế)</td>
                    <td class="amount">{{ number_format($payroll->base_day_earned, 0, ',', '.') }}</td>
                </tr>
                @if ($allowances > 0)
                    <tr>
                        <td>Tổng phụ cấp (Chức vụ, trách nhiệm, học việc...)</td>
                        <td class="amount">{{ number_format($allowances, 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if ($overtime > 0)
                    <tr>
                        <td>Lương làm thêm giờ (Tăng ca thường, lễ)</td>
                        <td class="amount">{{ number_format($overtime, 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if ($payroll->paid_leave_earned > 0)
                    <tr>
                        <td>Lương nghỉ phép</td>
                        <td class="amount">{{ number_format($payroll->paid_leave_earned, 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if ($payroll->total_bonus > 0)
                    <tr>
                        <td>Các khoản thưởng</td>
                        <td class="amount">{{ number_format($payroll->total_bonus, 0, ',', '.') }}</td>
                    </tr>
                @endif

                <!-- Khấu trừ -->
                <tr class="section-header">
                    <td colspan="2">II. CÁC KHOẢN KHẤU TRỪ</td>
                </tr>
                @php
                    $insPercent = $payroll->user->salaryConfig->health_insurance_percent ?? 0;
                    $insAmount = $payroll->user->salaryConfig->insurance_amount ?? 0;
                    $insDeduction = ($insPercent * $insAmount) / 100;
                @endphp
                @if ($insDeduction > 0)
                    <tr class="deduction">
                        <td>Bảo hiểm xã hội</td>
                        <td class="amount">-{{ number_format($insDeduction, 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if ($payroll->total_advance > 0)
                    <tr class="deduction">
                        <td>Đã tạm ứng</td>
                        <td class="amount">-{{ number_format($payroll->total_advance, 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if ($payroll->total_penalty > 0)
                    <tr class="deduction">
                        <td>Các khoản phạt</td>
                        <td class="amount">-{{ number_format($payroll->total_penalty, 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if ($payroll->total_advance == 0 && $payroll->total_penalty == 0 && $insDeduction == 0)
                    <tr>
                        <td colspan="2" style="color: #6b7280; font-style: italic;">Không có khoản khấu trừ nào.</td>
                    </tr>
                @endif

                <!-- Tổng lãnh -->
                <tr class="total-row">
                    <td>III. THỰC LĨNH</td>
                    <td class="amount">{{ number_format($payroll->net_salary, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Signatures -->
        <div class="signatures">
            <div class="signature-box">
                <div class="signature-title">Người lập phiếu</div>
                <div class="signature-name">(Ký, ghi rõ họ tên)</div>
            </div>
            <div class="signature-box">
                <div class="signature-title">Người nhận</div>
                <div class="signature-name">(Ký, ghi rõ họ tên)</div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>

</html>
