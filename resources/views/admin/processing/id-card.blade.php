<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thẻ học viên - {{ $student->full_name }}</title>
    <!-- Use Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&family=Noto+Sans+JP:wght@500;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --bg-color: {{ $config['bg_color'] ?? '#0084c8' }};
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            flex-direction: column;
        }

        .id-card-wrapper {
            position: relative;
            width: 380px;
            height: 620px;
            background-color: var(--bg-color);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
        }

        /* Decorative Background Waves */
        .wave-bg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        .wave-bg path {
            fill: rgba(255, 255, 255, 0.08);
        }

        .wave-bg path:nth-child(2) {
            fill: rgba(255, 255, 255, 0.04);
        }

        .card-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 24px;
            box-sizing: border-box;
        }

        .logo-container {
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-container img {
            max-height: 100%;
            max-width: 80%;
            object-fit: contain;
        }

        .logo-container .text-logo {
            font-size: 28px;
            font-weight: 800;
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
            letter-spacing: 1px;
        }

        .avatar-container {
            margin-bottom: 25px;
            display: flex;
            justify-content: center;
        }

        .avatar-container img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            background-color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .avatar-container .avatar-placeholder {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background-color: #dee2e6;
            border: 6px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: #adb5bd;
        }

        .student-name {
            color: #ffe620;
            /* Yellow */
            font-weight: 800;
            font-size: 24px;
            text-transform: uppercase;
            margin: 0 0 5px 0;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
            letter-spacing: 0.5px;
        }

        .foreign-name {
            font-family: 'Noto Sans JP', sans-serif;
            color: #ffe620;
            font-weight: 700;
            font-size: 20px;
            margin: 0 0 15px 0;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        .info-row {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.3px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .divider {
            width: 60%;
            height: 2px;
            background-color: rgba(255, 255, 255, 0.7);
            margin: 15px auto;
        }

        .footer {
            padding-top: 10px;
        }

        .company-name {
            color: #ffe620;
            font-weight: 800;
            font-size: 16px;
            text-transform: uppercase;
            margin: 0 0 5px 0;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .company-details {
            font-size: 13px;
            font-weight: 500;
            line-height: 1.5;
            margin: 0;
            opacity: 0.95;
        }

        /* Action buttons for preview container */
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 620;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-primary {
            background-color: var(--bg-color);
            color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: white;
            color: #333;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary:hover {
            background-color: #f8f9fa;
        }

        @media print {
            body {
                background: none;
                margin: 0;
                padding: 0;
            }

            .actions {
                display: none;
            }

            .id-card-wrapper {
                box-shadow: none;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <div class="id-card-wrapper" id="id-card">
        <!-- SVG Waves -->
        <svg class="wave-bg" viewBox="0 0 380 620" preserveAspectRatio="none">
            <path d="M0,350 Q95,450 190,350 T380,350 L380,620 L0,620 Z" />
            <path d="M0,450 Q95,350 190,450 T380,450 L380,620 L0,620 Z" />
        </svg>

        <div class="card-content">
            <!-- Logo -->
            <div class="logo-container">
                @if (!empty($config['logo_url']))
                    <img src="{{ $config['logo_url'] }}" alt="Logo">
                @else
                    <img src="{{ asset('logo-main.png') }}" alt="KBTECH">
                @endif
            </div>

            <!-- Avatar -->
            <div class="avatar-container">
                @if (!empty($student->avatar))
                    <img src="{{ Str::startsWith($student->avatar, 'http') ? $student->avatar : Storage::url($student->avatar) }}"
                        alt="Avatar">
                @else
                    <div class="avatar-placeholder">?</div>
                @endif
            </div>

            <!-- Name -->
            <h2 class="student-name">{{ $student->full_name }}</h2>

            @if (!empty($config['show_foreign_name']) && !empty($student->foreign_name))
                <h3 class="foreign-name">{{ $student->foreign_name }}</h3>
            @endif

            <!-- Info -->
            @if (!empty($config['show_birth_place']))
                <div class="info-row">
                    {{ $config['label_birth_place'] ?? '出身地:' }} {{ mb_strtoupper($student->address ?? 'N/A') }}
                </div>
            @endif

            @if (!empty($config['show_birth_year']) || !empty($config['show_student_code']))
                <div class="info-row">
                    @if (!empty($config['show_birth_year']))
                        {{ $config['label_birth_year'] ?? '年生:' }}
                        {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y') : '----' }}
                    @endif

                    @if (!empty($config['show_birth_year']) && !empty($config['show_student_code']))
                        -
                    @endif

                    @if (!empty($config['show_student_code']))
                        {{ $config['label_student_code'] ?? 'コード:' }}
                        {{ $student->student_code ?? 'VNYK' . str_pad($student->id, 5, '0', STR_PAD_LEFT) }}
                    @endif
                </div>
            @endif

            <div class="divider"></div>

            <!-- Footer -->
            <div class="footer">
                @if (!empty($config['company_name']))
                    <h4 class="company-name">{{ $config['company_name'] }}</h4>
                @endif

                @if (!empty($config['company_address']))
                    <p class="company-details">{{ $config['company_address'] }}</p>
                @endif

                @if (!empty($config['company_hotline']))
                    <p class="company-details">Hotline: {{ $config['company_hotline'] }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="actions">
        <button onclick="window.print()" class="btn btn-primary">
            In Thẻ
        </button>
        <button onclick="downloadAsImage()" class="btn btn-primary">
            Tải Ảnh (PNG)
        </button>
        <button onclick="window.close()" class="btn btn-secondary">
            Đóng
        </button>
    </div>

    <!-- html2canvas to save as image -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function downloadAsImage() {
            const card = document.getElementById('id-card');

            // Adjust scaling to ensure high quality download
            html2canvas(card, {
                scale: 2,
                backgroundColor: null,
                useCORS: true
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'ID_Card_' + '{{ Str::slug($student->full_name) }}.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            });
        }
    </script>
</body>

</html>
