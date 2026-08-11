@php
    /**
     * Chuyển đổi số thành chữ (Vietnamese)
     */
    function _convert_number_to_words($number)
    {
        $hyphen = ' ';
        $conjunction = ' ';
        $separator = ' ';
        $dictionary = [
            0 => 'không',
            1 => 'một',
            2 => 'hai',
            3 => 'ba',
            4 => 'bốn',
            5 => 'năm',
            6 => 'sáu',
            7 => 'bảy',
            8 => 'tám',
            9 => 'chín',
            10 => 'mười',
            11 => 'mười một',
            12 => 'mười hai',
            13 => 'mười ba',
            14 => 'mười bốn',
            15 => 'mười lăm',
            16 => 'mười sáu',
            17 => 'mười bảy',
            18 => 'mười tám',
            19 => 'mười chín',
            20 => 'hai mươi',
            30 => 'ba mươi',
            40 => 'bốn mươi',
            50 => 'năm mươi',
            60 => 'sáu mươi',
            70 => 'bảy mươi',
            80 => 'tám mươi',
            90 => 'chín mươi',
            100 => 'trăm',
            1000 => 'nghìn',
            1000000 => 'triệu',
            1000000000 => 'tỷ',
            1000000000000 => 'nghìn tỷ',
            1000000000000000 => 'triệu tỷ',
            1000000000000000000 => 'tỷ tỷ',
        ];

        if (!is_numeric($number)) {
            return false;
        }

        $string = $fraction = null;

        if (strpos($number, '.') !== false) {
            [$number, $fraction] = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens = ((int) ($number / 10)) * 10;
                $units = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    if ($units == 1) {
                        $string .= $hyphen . ($tens >= 20 ? 'mốt' : 'một');
                    } elseif ($units == 5) {
                        $string .= $hyphen . 'lăm';
                    } else {
                        $string .= $hyphen . $dictionary[$units];
                    }
                }
                break;
            case $number < 1000:
                $hundreds = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[(int) $hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . ($remainder < 10 ? 'lẻ ' : '') . _convert_number_to_words($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = _convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= _convert_number_to_words($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction) && (int) $fraction > 0) {
            $decimal = ' phẩy ';
            $string .= $decimal;
            $words = [];
            foreach (str_split((string) $fraction) as $num) {
                $words[] = $dictionary[$num];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }

    function convert_number_to_words($number, $currency = 'VND')
    {
        $suffix = match(strtoupper($currency)) {
            'USD' => ' đô la Mỹ.',
            'EUR' => ' euro.',
            'JPY' => ' yên Nhật.',
            'KRW' => ' won Hàn Quốc.',
            'CNY' => ' nhân dân tệ.',
            default => ' đồng.',
        };
        if ($number == 0) {
            return 'Không' . $suffix;
        }
        $negative = 'âm ';
        if ($number < 0) {
            return ucfirst($negative . _convert_number_to_words(abs($number))) . $suffix;
        }
        return ucfirst(_convert_number_to_words($number)) . $suffix;
    }

    $currency = $finance->currency ?: 'VND';
    $currencySymbol = match(strtoupper($currency)) {
        'USD' => '$',
        'EUR' => '€',
        'JPY' => '¥',
        'KRW' => '₩',
        'CNY' => '¥',
        default => 'đ',
    };
    $currencyLabel = strtoupper($currency);
@endphp
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>In Phiếu - {{ $finance->code }}</title>
    <style>
        @page {
            size: A5 landscape;
            margin: 10mm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 14px;
            line-height: 1.2;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            border: 1px solid #eee;
            padding: 15px;
            box-sizing: border-box;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .company-info {
            width: 60%;
        }

        .company-name {
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
        }

        .template-info {
            text-align: center;
            width: 40%;
        }

        .template-name {
            font-weight: bold;
            font-size: 12px;
        }

        .template-desc {
            font-size: 10px;
            font-style: italic;
        }

        .title-area {
            text-align: center;
            margin: 5px 0;
        }

        .main-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 0px;
        }

        .voucher-meta {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 5px;
        }

        .meta-box {
            width: 160px;
            text-align: left;
            font-size: 11px;
        }

        .form-row {
            margin-bottom: 3px;
            display: flex;
            align-items: flex-end;
        }

        .label {
            white-space: nowrap;
        }

        .dots {
            flex-grow: 1;
            margin-left: 5px;
            min-height: 1.2em;
        }

        .content-value {
            padding: 0 5px 0 0;
            font-weight: bold;
        }

        .signatures {
            margin-top: 10px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            text-align: center;
            gap: 5px;
        }

        .sig-box {
            font-size: 12px;
        }

        .sig-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .sig-name {
            font-weight: bold;
        }

        @media print {
            body {
                padding: 0;
            }

            .container {
                border: none;
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }

        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4e73df;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <button class="btn-print no-print" onclick="window.print()">In Phiếu</button>

    <div class="container">
        <div class="header">
            <div class="company-info">
                <div class="company-name">Công ty CP Hợp tác Quốc tế KBTECH</div>
                <div class="company-addr">Địa chỉ: 34 Võ Thúc Đồng, Phường Trường Vinh, Tỉnh Nghệ An</div>
            </div>
            <div class="template-info">
                <div class="template-name">Mẫu số 02 - TT</div>
                <div class="template-desc">(Ban hành theo TT số 133/2016/TT-BTC <br> ngày 26/08/2016 của Bộ Tài Chính)
                </div>
            </div>
        </div>

        <div class="title-area">
            <div class="main-title">{{ $finance->type == 'income' ? 'PHIẾU THU' : 'PHIẾU CHI' }}</div>
            <div class="date">Ngày {{ $finance->transaction_date->format('d') }} tháng
                {{ $finance->transaction_date->format('m') }} năm {{ $finance->transaction_date->format('Y') }}</div>
        </div>

        <div class="voucher-meta">
            <div class="meta-box">
                <div>Quyển số: </div>
                <div>Số: <span style="font-weight: bold;">{{ $finance->code }}</span></div>
                <div>Nợ: </div>
                <div>Có: </div>
            </div>
        </div>

        <div class="main-content">
            <div class="form-row">
                <div class="label">
                    {{ $finance->type == 'income' ? 'Họ và tên người nộp tiền' : 'Họ và tên người nhận tiền' }}:</div>
                <div class="dots"><span class="content-value">{{ $finance->customer_name }}</span>
                </div>
            </div>
            <div class="form-row">
                <div class="label">Địa chỉ:</div>
                <div class="dots"><span class="content-value">{{ $finance->address }}</span>
                </div>
            </div>
            <div class="form-row">
                <div class="label">Lý do {{ $finance->type == 'income' ? 'thu' : 'chi' }}:</div>
                <div class="dots"><span class="content-value">{{ $finance->description }}</span>
                </div>
            </div>
            <div class="form-row">
                <div class="label">Số tiền:</div>
                <div class="dots"><span class="content-value">{{ number_format($finance->amount, 0, ',', '.') }}
                        {{ $currencySymbol }} ({{ $currencyLabel }})</span></div>
            </div>
            <div class="form-row">
                <div class="label">(Viết bằng chữ):</div>
                <div class="dots"><span class="content-value"
                        style="font-style: italic;">{{ convert_number_to_words($finance->amount, $currency) }}</span></div>
            </div>
            <div class="form-row">
                <div class="label">Kèm theo:</div>
                <div class="dots"></div>
                <div class="label" style="margin-left: 20px;">Chứng từ gốc</div>
            </div>
        </div>

        <div class="signatures">
            <div class="sig-box">
                <div class="sig-title">Giám đốc</div>
                <div class="sig-note">(Ký, họ tên, đóng dấu)</div>
            </div>
            <div class="sig-box">
                <div class="sig-title">Kế toán trưởng</div>
                <div class="sig-note">(Ký, họ tên)</div>
            </div>
            <div class="sig-box">
                <div class="sig-title">Thủ quỹ</div>
                <div class="sig-note">(Ký, họ tên)</div>
            </div>
            <div class="sig-box">
                <div class="sig-title">Người lập phiếu</div>
                <div class="sig-note">(Ký, họ tên)</div>
                <div class="sig-name" style="margin-top: 80px;">{{ $finance->user->name ?? '' }}
                </div>
            </div>
            <div class="sig-box">
                <div class="sig-title">{{ $finance->type == 'income' ? 'Người nộp tiền' : 'Người nhận tiền' }}</div>
                <div class="sig-note">(Ký, họ tên)</div>
            </div>
        </div>

        <div style="margin-top: 15px; font-size: 11px; font-style: italic;">
            <div class="form-row">
                <div class="label">Đã nhận đủ số tiền (Viết bằng chữ):</div>
                <div class="dots"></div>
            </div>
            <div class="form-row">
                <div class="label">+ Tỷ giá ngoại tệ: </div>
            </div>
            <div class="form-row">
                <div class="label">+ Số tiền quy đổi: </div>
            </div>
        </div>
    </div>
</body>

</html>
