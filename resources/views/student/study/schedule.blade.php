@extends('layouts.student')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            @if($classroom)
                @php
                    $prevMonth = $currentMonth->copy()->subMonth()->format('Y-m');
                    $nextMonth = $currentMonth->copy()->addMonth()->format('Y-m');
                    $startDow = $currentMonth->dayOfWeek; // 0=CN,1=T2...6=T7
                    $daysCount = $currentMonth->daysInMonth;
                    $totalCells = ceil(($startDow + $daysCount) / 7) * 7;
                    $today = now()->format('Y-m-d');
                    $dayNames = ['CN', 'T.2', 'T.3', 'T.4', 'T.5', 'T.6', 'T.7'];
                @endphp

                {{-- Page header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-1 fw-bold">
                            <span class="badge me-2 px-3 py-1"
                                style="background:#4e73df;font-size:1rem;border-radius:10px;">{{ $classroom->code }}</span>
                            Lịch học
                        </h1>
                        <p class="mb-0 text-muted small">
                            <i class="fas fa-chalkboard-teacher me-1"></i>{{ $classroom->name }}
                            &bull; <i class="fas fa-user-tie me-1"></i>{{ $classroom->teacher->name ?? '—' }}
                        </p>
                    </div>
                </div>

                {{-- ===== CALENDAR CARD ===== --}}
                <div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">

                    {{-- Header điều hướng tháng --}}
                    <div class="tech-header" style="background: linear-gradient(135deg, #8234c2 0%, #ab23e0 100%); padding: 20px 25px;">
                        <a href="{{ route('student.schedule', ['month' => $prevMonth]) }}"
                            class="btn btn-light rounded-circle d-flex align-items-center justify-content-center"
                            style="width:38px;height:38px;" title="Tháng trước">
                            <i class="fas fa-chevron-left text-secondary"></i>
                        </a>

                        <div class="text-center">
                            <div class="fw-bold fs-5">Tháng {{ $currentMonth->format('m') }} / {{ $currentMonth->format('Y') }}</div>
                            <div class="text-warning small">{{ $sessions->sum(fn($g) => $g->count()) }} buổi học trong tháng</div>
                        </div>

                        <a href="{{ route('student.schedule', ['month' => $nextMonth]) }}"
                            class="btn btn-light rounded-circle d-flex align-items-center justify-content-center"
                            style="width:38px;height:38px;" title="Tháng sau">
                            <i class="fas fa-chevron-right text-secondary"></i>
                        </a>
                    </div>

                    <div class="card-body p-3 p-md-4" style="overflow-x:auto;">

                        {{-- Tên ngày --}}
                        <div class="teaching-grid mb-2">
                            @foreach ($dayNames as $d)
                                <div class="day-name {{ $d === 'CN' ? 'text-danger' : 'text-secondary' }}">{{ $d }}</div>
                            @endforeach
                        </div>

                        {{-- Grid ngày --}}
                        <div class="teaching-grid">
                            @for ($i = 0; $i < $totalCells; $i++)
                                @if ($i < $startDow || $i >= $startDow + $daysCount)
                                    {{-- Ô trống --}}
                                    <div class="teaching-cell empty"></div>
                                @else
                                    @php
                                        $day = $i - $startDow + 1;
                                        $dateStr = $currentMonth->copy()->setDay($day)->format('Y-m-d');
                                        $daySessions = $sessions->get($dateStr, collect());
                                        $isToday = $dateStr === $today;
                                        $isSunday = $i % 7 === 0;
                                    @endphp
                                    <div class="teaching-cell {{ $isToday ? 'is-today' : '' }} {{ $isSunday ? 'is-sunday' : '' }}">

                                        {{-- Số ngày --}}
                                        <div class="cell-day-number {{ $isToday ? 'today-badge' : '' }}">{{ $day }}</div>

                                        {{-- Danh sách buổi học --}}
                                        @foreach ($daySessions as $sess)
                                            <div class="session-chip">
                                                <div class="session-chip-title">
                                                    <div class="fw-bold">{{ $sess->title }}</div>
                                                    <div class="x-small opacity-75 mt-1">
                                                        <i class="fas fa-list-ul me-1"></i>{{ $sess->items->count() }} hạng mục
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            @endfor
                        </div>
                    </div>
                </div>

                {{-- CSS Styles --}}
                <style>
                    .teaching-grid {
                        display: grid;
                        grid-template-columns: repeat(7, 1fr);
                        gap: 8px;
                    }
                    .day-name {
                        text-align: center;
                        font-weight: 600;
                        font-size: 0.85rem;
                        padding: 8px;
                    }
                    .teaching-cell {
                        min-height: 100px;
                        border: 1px solid #e9ecef;
                        border-radius: 8px;
                        padding: 8px;
                        background: white;
                        position: relative;
                    }
                    .teaching-cell.empty {
                        background: transparent;
                        border: none;
                    }
                    .teaching-cell.is-today {
                        border: 2px solid #4e73df;
                    }
                    .teaching-cell.is-sunday {
                        background: #fff5f5;
                    }
                    .cell-day-number {
                        font-weight: 600;
                        font-size: 0.9rem;
                        color: #6c757d;
                        margin-bottom: 4px;
                    }
                    .cell-day-number.today-badge {
                        background: #4e73df;
                        color: white;
                        width: 24px;
                        height: 24px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }
                    .session-chip {
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        color: white;
                        padding: 6px 8px;
                        border-radius: 6px;
                        margin-bottom: 4px;
                        font-size: 0.8rem;
                    }
                    .session-chip-title {
                        font-size: 0.75rem;
                    }
                    .x-small {
                        font-size: 0.7rem;
                    }
                </style>
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Bạn chưa được phân vào lớp học nào</h5>
                        <p class="text-muted small">Vui lòng liên hệ quản lý để được phân lớp.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
