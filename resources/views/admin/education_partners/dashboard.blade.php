@extends('layouts.admin')

@section('title', 'Dashboard Trường - ' . $partner->name_vi)

@section('content')
<style>
.partner-hero {
    background: linear-gradient(135deg, #0f766e 0%, #0ea5e9 48%, #1d4ed8 100%);
    border-radius: 18px;
    color: #fff;
    padding: 1.2rem 1.4rem;
    box-shadow: 0 16px 40px rgba(15, 118, 110, 0.28);
}
.partner-hero .subtitle { color: rgba(255, 255, 255, 0.85); }
.kpi-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(2, 8, 23, 0.07);
    height: 100%;
}
.kpi-label { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; }
.kpi-value { font-size: 1.45rem; font-weight: 800; color: #0f172a; }
.chart-wrap {
    background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);
    border: 1px solid #e2e8f0;
    border-radius: 14px;
}
.stage-pill {
    display: inline-block;
    padding: 0.22rem 0.58rem;
    border-radius: 999px;
    background: #e0f2fe;
    color: #075985;
    font-weight: 700;
    font-size: 0.78rem;
}
.tech-card .tech-header {
    border-bottom: 1px solid rgba(148, 163, 184, 0.28);
}
.filter-panel {
    border: 1px solid #dbeafe;
    border-radius: 14px;
    background: #f8fafc;
}
.filter-panel .card-body {
    padding: 1.1rem 1.2rem;
}
.preset-btn {
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="partner-hero flex-grow-1 d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <h1 class="h3 mb-1 fw-bold">Dashboard Trường</h1>
            <p class="mb-0 subtitle">{{ $partner->name_vi }}</p>
        </div>
        <a href="{{ route('admin.education-partners.index') }}" class="btn btn-light btn-sm fw-semibold text-primary">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="tech-card filter-panel mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary preset-btn" data-days="7">7 ngày gần đây</button>
                    <button type="button" class="btn btn-sm btn-outline-primary preset-btn" data-days="30">30 ngày gần đây</button>
                    <button type="button" class="btn btn-sm btn-outline-primary preset-btn" data-range="month">Tháng này</button>
                </div>
            </div>
            <div class="col-md-4">
                <label for="partner-dashboard-from" class="form-label small fw-bold text-muted">Từ ngày</label>
                <input id="partner-dashboard-from" type="date" name="from" value="{{ request('from', $fromDate->toDateString()) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label for="partner-dashboard-to" class="form-label small fw-bold text-muted">Đến ngày</label>
                <input id="partner-dashboard-to" type="date" name="to" value="{{ request('to', $toDate->toDateString()) }}" class="form-control">
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-primary">Áp dụng khoảng thời gian</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-6"><div class="kpi-card p-3"><div class="kpi-label">Tổng hồ sơ</div><div class="kpi-value">{{ $total }}</div></div></div>
    <div class="col-xl-2 col-md-4 col-6"><div class="kpi-card p-3"><div class="kpi-label">Đã bay</div><div class="kpi-value text-success">{{ $flown }}</div></div></div>
    <div class="col-xl-2 col-md-4 col-6"><div class="kpi-card p-3"><div class="kpi-label">Trượt / Rút</div><div class="kpi-value text-danger">{{ $failed }}</div></div></div>
    <div class="col-xl-2 col-md-4 col-6"><div class="kpi-card p-3"><div class="kpi-label">Đang xử lý</div><div class="kpi-value text-primary">{{ $inProgress }}</div></div></div>
    <div class="col-xl-2 col-md-4 col-6"><div class="kpi-card p-3"><div class="kpi-label">Chưa xử lý</div><div class="kpi-value text-warning">{{ $unprocessed }}</div></div></div>
    <div class="col-xl-2 col-md-4 col-6"><div class="kpi-card p-3"><div class="kpi-label">Tỉ lệ đậu</div><div class="kpi-value">{{ $passRate }}%</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="tech-card chart-wrap h-100">
            <div class="tech-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2"></i>Lịch sử hồ sơ</h6>
            </div>
            <div class="card-body">
                <canvas id="partnerHistoryChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="tech-card chart-wrap h-100">
            <div class="tech-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-chart-pie me-2"></i>Phân bố trạng thái hồ sơ</h6>
            </div>
            <div class="card-body">
                <canvas id="partnerStatusChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="tech-card chart-wrap">
            <div class="tech-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-table me-2"></i>Chi tiết thống kê theo giai đoạn</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                            <tr>
                                <th>Giai đoạn</th>
                                <th class="text-end">Số lượng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stageBreakdown as $row)
                            <tr>
                                <td><span class="stage-pill">{{ $row->label }}</span></td>
                                <td class="text-end fw-semibold">{{ $row->total }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-center text-muted py-4">Chưa có dữ liệu trong khoảng thời gian đã chọn.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const historyLabels = @json($history->pluck('period')->values());
const historyValues = @json($history->pluck('total')->values());
const statusLabels = @json($statusBreakdown->pluck('status')->values());
const statusValues = @json($statusBreakdown->pluck('total')->values());

const historyCtx = document.getElementById('partnerHistoryChart');
if (historyCtx) {
    new Chart(historyCtx, {
        type: 'line',
        data: {
            labels: historyLabels,
            datasets: [{
                label: 'Số hồ sơ',
                data: historyValues,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.16)',
                fill: true,
                tension: 0.35
            }]
        },
        options: {responsive: true, maintainAspectRatio: false}
    });
}

const statusCtx = document.getElementById('partnerStatusChart');
if (statusCtx) {
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusValues,
                backgroundColor: ['#1d4ed8', '#16a34a', '#f59e0b', '#ef4444', '#8b5cf6', '#0ea5e9']
            }]
        },
        options: {responsive: true, maintainAspectRatio: false}
    });
}

const fromInput = document.getElementById('partner-dashboard-from');
const toInput = document.getElementById('partner-dashboard-to');
document.querySelectorAll('.preset-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const now = new Date();
        const to = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        let from = new Date(to);

        if (btn.dataset.days) {
            from.setDate(from.getDate() - (parseInt(btn.dataset.days, 10) - 1));
        } else if (btn.dataset.range === 'month') {
            from = new Date(to.getFullYear(), to.getMonth(), 1);
        }

        const formatDate = (date) => {
            const pad = (num) => String(num).padStart(2, '0');
            return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
        };
        if (fromInput && toInput) {
            fromInput.value = formatDate(from);
            toInput.value = formatDate(to);
        }
    });
});
</script>
@endsection
