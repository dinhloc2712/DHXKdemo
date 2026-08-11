<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiếu Xuất Kho</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11px;
            color: #000;
            padding: 14px 20px;
            background: #fff;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 6px;
        }

        .company-info {
            font-size: 9.5px;
            line-height: 1.4;
            max-width: 170px;
        }

        .company-name {
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }

        .title-block {
            text-align: center;
            flex: 1;
        }

        .title-block .dept {
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .title-block h2 {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 4px 0 2px;
        }

        .title-block .subtitle {
            font-size: 9.5px;
        }

        .form-no {
            font-size: 9.5px;
            text-align: right;
            min-width: 100px;
        }

        .info-section {
            margin: 8px 0 6px;
            line-height: 1.8;
        }

        .info-row {
            display: flex;
            gap: 20px;
        }

        .info-row .field {
            display: flex;
            align-items: baseline;
            gap: 4px;
            flex: 1;
        }

        .info-row .field label {
            white-space: nowrap;
            font-weight: normal;
        }

        .info-row .field .line {
            flex: 1;
            border-bottom: 1px solid #000;
            min-width: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 3px 6px;
            text-align: center;
            font-size: 10.5px;
        }

        th {
            font-weight: bold;
            background: #f5f5f5;
        }

        td:nth-child(2) {
            text-align: left;
        }

        .sig-row {
            display: flex;
            justify-content: space-between;
            margin-top: 14px;
            text-align: center;
        }

        .sig-block {
            width: 30%;
        }

        .sig-block .title {
            font-weight: bold;
            font-size: 10.5px;
            margin-bottom: 1px;
        }

        .sig-block .sub {
            font-style: italic;
            font-size: 9.5px;
            color: #444;
        }

        .sig-space {
            height: 40px;
        }

        @media print {
            body {
                padding: 8px 12px;
            }

            @page {
                size: A5;
                margin: 8mm 10mm;
            }
        }
    </style>
</head>

<body>

    <div class="header-row">
        <div class="company-info">
            <div class="company-name">Công ty CPHTQT<br>Vina Yuuki</div>
        </div>

        <div class="title-block">
            <div class="dept">Phòng Hành Chính Nhân Sự</div>
            <h2>Phiếu Xuất Kho</h2>
            <div class="subtitle" style="margin-top:4px">
                Ngày {{ $record->date?->day }}, tháng {{ $record->date?->month }}, năm {{ $record->date?->year }}
            </div>
        </div>

        <div class="form-no">
            <div>Mẫu số 02 - VT</div>
            <div style="margin-top:6px">Số phiếu: <strong>{{ $record->voucher_no }}</strong></div>
        </div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <div class="field">
                <label>Họ tên người nhận:</label>
                <span class="line" style="min-width:200px">{{ $student->full_name }}</span>
            </div>
        </div>
        <div class="info-row">
            <div class="field">
                <label>Diện chương trình:</label>
                <span class="line">{{ \App\Models\StudentProfile::getProfileTypesMetadata()[$student->profile_type]['label'] ?? $student->profile_type }}</span>
            </div>
            <div class="field">
                <label>Học viên lớp:</label>
                <span class="line">{{ $student->student_code }}</span>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:45px">STT</th>
                <th>Nội dung</th>
                <th style="width:70px">Số lượng</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $i => $item)
                @php
                    // Tên loại hàng hóa + nhóm + size (nếu có)
                    $content = '';
                    if (!empty($item['item_name'])) {
                        $content .= $item['item_name'];
                    }
                    if (!empty($item['group'])) {
                        $content .= ($content ? ' - ' : '') . $item['group'];
                    }
                    if (!empty($item['size'])) {
                        $content .= ' (' . $item['size'] . ')';
                    }
                    if (!$content) {
                        $content = $item['label'] ?? '';
                    }
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="text-align:left">{{ $content }}</td>
                    <td>{{ $item['qty'] }}</td>
                </tr>
            @endforeach
            @for ($e = count($items); $e < 10; $e++)
                <tr>
                    <td>{{ $e + 1 }}</td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div class="sig-row">
        <div class="sig-block">
            <div class="title">Cán bộ phụ trách</div>
            <div class="sub">(Ký, họ tên)</div>
            <br>
            <br>
            <div class="sig-space">
                <div style="margin-top:10px; font-style:italic; font-size:11px">{{ $record->exporter }}</div>
            </div>
        </div>
        <div class="sig-block">
            <div class="title">Kế toán</div>
            <div class="sub">(Ký, họ tên)</div>
            <br>
            <br>
            <div class="sig-space"></div>
        </div>
        <div class="sig-block">
            <div class="title">Người nhận</div>
            <div class="sub">(Ký, họ tên)</div>
            <br>
            <br>
            <div class="sig-space">
                <div style="margin-top:10px; font-style:italic; font-size:11px">{{ $student->full_name }}</div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>

</html>
