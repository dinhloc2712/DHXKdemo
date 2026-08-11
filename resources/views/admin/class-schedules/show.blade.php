@extends('layouts.admin')

@section('title', $classSchedule->title)

@section('content')

    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
        <div>
            <a href="{{ route('admin.class-schedules.index') }}"
                class="text-muted small text-decoration-none mb-1 d-inline-block">
                <i class="fas fa-chevron-left me-1"></i> Danh sách lịch
            </a>
            <h1 class="h3 mb-1 fw-bold text-dark">{{ $classSchedule->title }}</h1>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if ($classSchedule->week_label)
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill">
                        <i class="fas fa-layer-group me-1"></i>{{ $classSchedule->week_label }}
                    </span>
                @endif
                @if ($classSchedule->week_start)
                    <span class="text-muted small">
                        <i class="fas fa-calendar me-1"></i>
                        {{ $classSchedule->week_start->format('d/m/Y') }}
                        @if ($classSchedule->week_end)
                            → {{ $classSchedule->week_end->format('d/m/Y') }}
                        @endif
                    </span>
                @endif
                <span
                    class="badge bg-{{ $classSchedule->status_color }} bg-opacity-15 text-white px-3 py-1 rounded-pill fw-semibold"
                    style="font-size:.75rem;">
                    {{ $classSchedule->status_label }}
                </span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @can('update_class_schedule')
                <form action="{{ route('admin.class-schedules.toggle-publish', $classSchedule) }}" method="POST"
                    class="d-inline">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="btn btn-sm btn-outline-{{ $classSchedule->is_published ? 'warning' : 'success' }} rounded-pill px-3 fw-bold shadow-sm">
                        <i class="fas fa-{{ $classSchedule->is_published ? 'eye-slash' : 'eye' }} me-1"></i>
                        {{ $classSchedule->is_published ? 'Chuyển về Nháp' : 'Công bố' }}
                    </button>
                </form>
                <a href="{{ route('admin.class-schedules.edit', $classSchedule) }}"
                    class="btn btn-sm btn-primary rounded-pill px-3 fw-bold shadow-sm">
                    <i class="fas fa-edit me-1"></i> Chỉnh sửa
                </a>
            @endcan
        </div>
    </div>



    {{-- Main Table --}}
    <div class="tech-card shadow-sm border-0 rounded-4 overflow-hidden mb-5">
        <div class="tech-header" style="background: linear-gradient(135deg, #e74a3b 0%, #c0392b 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar-alt text-white me-3 bg-white bg-opacity-25 rounded-circle"
                        style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;"></i>
                    <div>
                        <h6 class="mb-0 fw-bold text-white text-uppercase" style="letter-spacing: 0.5px;">Bảng Lịch Khai
                            Giảng Chi Tiết</h6>
                        <small class="text-white-50">Danh sách đầy đủ các lớp học theo thời gian</small>
                    </div>
                </div>
                <div>
                    <button type="button"
                        class="btn btn-light rounded-pill px-4 fw-bold shadow-sm btn-sm d-flex align-items-center"
                        onclick="window.print()">
                        <i class="fas fa-print me-2 text-danger"></i> In Lịch
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0 bg-white">
            @if (empty($byDate))
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                    <p>Chưa có dữ liệu chi tiết. <a href="{{ route('admin.class-schedules.edit', $classSchedule) }}"
                            class="text-primary text-decoration-none fw-bold">Thêm ngay</a></p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 align-middle" style="min-width: 900px; font-size: 0.9rem;">
                        <thead style="background: #f8fafc;">
                            <tr style="border-bottom: 2px solid #e2e8f0;">
                                <th class="text-center align-middle px-3 py-3 text-secondary"
                                    style="width: 50px; font-weight: 700; letter-spacing: 0.5px;">STT</th>
                                <th class="text-center align-middle px-3 py-3 text-secondary"
                                    style="width: 110px; font-weight: 700; letter-spacing: 0.5px;">NGÀY</th>
                                <th class="text-center align-middle px-3 py-3 text-secondary"
                                    style="width: 120px; font-weight: 700; letter-spacing: 0.5px;">SỐ LỚP KG</th>
                                <th class="text-center align-middle px-3 py-3 text-secondary"
                                    style="width: 140px; font-weight: 700; letter-spacing: 0.5px;">THỜI GIAN</th>
                                @php
                                    $subjectLabels = [
                                        'jp' => 'Tiếng Nhật',
                                        'en' => 'Tiếng Anh',
                                        'kr' => 'Tiếng Hàn',
                                        'cn' => 'Tiếng Trung',
                                        'khác' => 'Khác',
                                    ];
                                @endphp
                                @foreach ($subjects as $subject)
                                    @php
                                        $lowerSubject = mb_strtolower($subject);
                                        $labelText = isset($subjectLabels[$lowerSubject]) ? $subjectLabels[$lowerSubject] : $subject;
                                    @endphp
                                    <th class="text-center align-middle px-3 py-3 text-secondary"
                                        style="font-weight: 700; letter-spacing: 0.5px;">{{ mb_strtoupper($labelText) }}
                                    </th>
                                @endforeach
                                <th class="text-center align-middle px-3 py-3 text-secondary"
                                    style="width: 250px; font-weight: 700; letter-spacing: 0.5px;">GHI CHÚ CHUNG</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $stt = 1; 
                                $totalRows = collect($byDate)->reduce(function($carry, $item) {
                                    return $carry + count($item['sessions']);
                                }, 0);
                            @endphp
                            @foreach ($byDate as $dateStr => $dateData)
                                @php
                                    $rowCount = count($dateData['sessions']);
                                @endphp
                                @foreach ($dateData['sessions'] as $idx => $session)
                                    <tr class="table-row-hover">
                                        @if ($idx === 0)
                                            <td class="text-center align-middle fw-bold text-dark"
                                                rowspan="{{ $rowCount }}" style="background: #fdfdfd;">
                                                {{ $stt++ }}
                                            </td>
                                            <td class="text-center align-middle" rowspan="{{ $rowCount }}"
                                                style="background: #fdfdfd; white-space: nowrap;">
                                                <div class="fw-bold fs-6 text-primary">
                                                    {{ $dateData['date_obj']->format('d/m') }}</div>
                                                <div class="text-muted small fw-semibold">{{ $dateData['day_of_week'] }}
                                                </div>
                                            </td>
                                            <td class="text-center align-middle" rowspan="{{ $rowCount }}"
                                                style="background: #fdfdfd;">
                                                @if ($dateData['total_classes'] > 0)
                                                    <span
                                                        class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-bold shadow-sm">
                                                        KG {{ $dateData['total_classes'] }} lớp
                                                    </span>
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                        @endif

                                        {{-- Thời gian --}}
                                        <td class="px-3 py-3 text-center align-middle"
                                            style="white-space: nowrap; background: #ffffff;">
                                            <div class="badge bg-light text-dark border px-3 py-2 fw-bold"
                                                style="font-size: 0.85rem;"><i class="far fa-clock me-1 text-primary"></i>
                                                {{ $session['time_range'] }}</div>
                                        </td>

                                        {{-- Cột Động theo Subject --}}
                                        @foreach ($subjects as $subject)
                                            @php
                                                $item = $session['items_by_subject']->get($subject);
                                            @endphp
                                            <td class="px-3 py-3 text-center align-middle" style="background: #ffffff;">
                                                @if ($item)
                                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">
                                                        {{ $item->classroom->name ?? '' }}</div>
                                                    @if ($item->classroom && $item->classroom->teacher)
                                                        <div class="text-muted small mb-1" style="font-size: 0.8rem;">
                                                            <i class="fas fa-user-tie me-1 opacity-75"></i>GVCN: {{ $item->classroom->teacher->name }}
                                                        </div>
                                                    @endif
                                                    @if ($item->note)
                                                        <div
                                                            class="text-danger small fw-semibold bg-danger bg-opacity-10 rounded px-2 py-1 d-inline-block">
                                                            <i
                                                                class="fas fa-exclamation-circle me-1"></i>{{ $item->note }}
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="text-muted opacity-25">—</span>
                                                @endif
                                            </td>
                                        @endforeach

                                        @if ($loop->parent->first && $idx === 0)
                                            <td class="px-3 py-3 align-top" rowspan="{{ $totalRows }}" style="background: #fdfdfd; border-left: 2px solid #e2e8f0; border-right: none;">
                                                @if ($classSchedule->notes)
                                                    <div class="text-dark" style="white-space: pre-wrap; font-size: 0.9rem; line-height: 1.5;">{{ $classSchedule->notes }}</div>
                                                @else
                                                    <div class="text-muted opacity-50 small fst-italic text-center mt-3">Không có ghi chú</div>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <style>
        .table-row-hover:hover td {
            background-color: #f8fafc !important;
            transition: all 0.2s ease;
        }

        @media print {
            .tech-card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
            }

            .tech-header {
                background: #fff !important;
                color: #000 !important;
                padding: 10px !important;
            }

            .tech-header * {
                color: #000 !important;
                text-shadow: none !important;
            }

            .btn,
            .icon-box,
            nav,
            header,
            footer,
            .sidebar {
                display: none !important;
            }

            body {
                padding: 0 !important;
                margin: 0 !important;
                background: #fff !important;
            }

            .table {
                border: 1px solid #000 !important;
            }

            .table th,
            .table td {
                border: 1px solid #000 !important;
            }

            .badge {
                border: 1px solid #000 !important;
                color: #000 !important;
                background: transparent !important;
            }
        }
    </style>

@endsection
