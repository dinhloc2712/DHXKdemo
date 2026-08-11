@extends('layouts.admin')

@section('title', 'Thống kê báo cáo hồ sơ du học')

@section('content')
<style>
.report-hero {
    background: linear-gradient(135deg, #1f2937 0%, #0f766e 55%, #0ea5e9 100%);
    border-radius: 18px;
    color: #fff;
    padding: 1.25rem 1.4rem;
    box-shadow: 0 16px 40px rgba(15, 118, 110, 0.25);
}
.report-hero .subtitle { color: rgba(255, 255, 255, 0.86); }
.report-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 8px 24px rgba(2, 8, 23, 0.06);
    height: 100%;
}
.report-kpi-label {
    font-size: 0.76rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
}
.report-kpi-value {
    font-size: 1.55rem;
    font-weight: 800;
    color: #0f172a;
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
.stage-legend-item {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    margin-right: 0.8rem;
    margin-bottom: 0.35rem;
    color: #334155;
    font-size: 0.8rem;
}
.stage-legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
}
.report-chart-area {
    position: relative;
    height: 250px;
    max-height: 250px;
}
.report-chart-area canvas {
    width: 100% !important;
    height: 100% !important;
}
</style>

<div class="report-hero mb-4">
    <h1 class="h3 mb-1 fw-bold">Thống kê báo cáo hồ sơ du học</h1>
    <p class="mb-0 subtitle">Theo dõi trực quan theo trạng thái hồ sơ, giai đoạn xử lý, chương trình và nhân sự phụ trách.</p>
</div>

<div class="tech-card filter-panel mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.processing.reports', array_merge(request()->except(['from', 'to', 'preset']), ['preset' => '7d'])) }}" class="btn btn-sm preset-btn {{ $activePreset === '7d' ? 'btn-primary' : 'btn-outline-primary' }}">7 ngày gần đây</a>
                    <a href="{{ route('admin.processing.reports', array_merge(request()->except(['from', 'to', 'preset']), ['preset' => '30d'])) }}" class="btn btn-sm preset-btn {{ $activePreset === '30d' ? 'btn-primary' : 'btn-outline-primary' }}">30 ngày gần đây</a>
                    <a href="{{ route('admin.processing.reports', array_merge(request()->except(['from', 'to', 'preset']), ['preset' => 'quarter'])) }}" class="btn btn-sm preset-btn {{ $activePreset === 'quarter' ? 'btn-primary' : 'btn-outline-primary' }}">Quý này</a>
                    <a href="{{ route('admin.processing.reports', array_merge(request()->except(['from', 'to', 'preset']), ['preset' => 'month'])) }}" class="btn btn-sm preset-btn {{ $activePreset === 'month' ? 'btn-primary' : 'btn-outline-primary' }}">Tháng này</a>
                </div>
            </div>
            <div class="col-md-2">
                <label for="processing-report-from" class="form-label small fw-bold text-muted">Từ ngày</label>
                <input id="processing-report-from" type="date" name="from" value="{{ request('from', $from->toDateString()) }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label for="processing-report-to" class="form-label small fw-bold text-muted">Đến ngày</label>
                <input id="processing-report-to" type="date" name="to" value="{{ request('to', $to->toDateString()) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="processing-report-program-type" class="form-label small fw-bold text-muted">Diện chương trình</label>
                <select id="processing-report-program-type" name="program_type" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach($programTypes as $type)
                    <option value="{{ $type }}" {{ request('program_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="processing-report-intake-year" class="form-label small fw-bold text-muted">Năm kỳ</label>
                <select id="processing-report-intake-year" name="intake_year" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach($years as $year)
                    <option value="{{ $year }}" {{ (string) request('intake_year') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="processing-report-processor" class="form-label small fw-bold text-muted">Nhân sự xử lý</label>
                <select id="processing-report-processor" name="processor_id" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach($processors as $p)
                    <option value="{{ $p->id }}" {{ (string) request('processor_id') === (string) $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 d-grid">
                <button class="btn btn-primary">Lọc</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="report-card p-3"><div class="report-kpi-label">Tổng hồ sơ trong kỳ báo cáo</div><div class="report-kpi-value">{{ $total }}</div></div></div>
    <div class="col-md-4"><div class="report-card p-3"><div class="report-kpi-label">Cùng kỳ trước đó</div><div class="report-kpi-value">{{ $previousTotal }}</div></div></div>
    <div class="col-md-4"><div class="report-card p-3"><div class="report-kpi-label">So sánh cùng kỳ</div><div class="report-kpi-value {{ is_null($comparisonRate) ? '' : ($comparisonRate >= 0 ? 'text-success' : 'text-danger') }}">{{ is_null($comparisonRate) ? 'N/A' : ($comparisonRate . '%') }}</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="report-card h-100">
            <div class="tech-header"><h6 class="mb-0 fw-bold">Biểu đồ trạng thái hồ sơ</h6></div>
            <div class="card-body">
                <div class="report-chart-area">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="report-card h-100">
            <div class="tech-header"><h6 class="mb-0 fw-bold">Biểu đồ theo giai đoạn xử lý</h6></div>
            <div class="card-body">
                <div class="report-chart-area">
                    <canvas id="stageChart"></canvas>
                </div>
                <div id="stageLegend" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="report-card h-100">
            <div class="tech-header"><h6 class="mb-0 fw-bold">Theo giai đoạn xử lý</h6></div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Giai đoạn</th><th class="text-end">Số lượng</th></tr></thead>
                    <tbody>
                        @forelse($stageStats as $label => $count)
                        <tr><td><span class="stage-pill">{{ $label }}</span></td><td class="text-end fw-semibold">{{ $count }}</td></tr>
                        @empty
                        <tr><td colspan="2" class="text-center py-3 text-muted">Không có dữ liệu</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="report-card h-100">
            <div class="tech-header"><h6 class="mb-0 fw-bold">Theo kỳ nhập học / diện chương trình</h6></div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Kỳ / Chương trình</th><th class="text-end">Số lượng</th></tr></thead>
                    <tbody>
                        @forelse($admissionStats as $label => $count)
                        <tr><td>{{ $label }}</td><td class="text-end fw-semibold">{{ $count }}</td></tr>
                        @empty
                        <tr><td colspan="2" class="text-center py-3 text-muted">Không có dữ liệu</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="report-card h-100">
            <div class="tech-header"><h6 class="mb-0 fw-bold">Theo nhân viên xử lý hồ sơ</h6></div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Nhân viên</th><th class="text-end">Số lượng</th></tr></thead>
                    <tbody>
                        @forelse($processorStats as $label => $count)
                        <tr><td>{{ $label }}</td><td class="text-end fw-semibold">{{ $count }}</td></tr>
                        @empty
                        <tr><td colspan="2" class="text-center py-3 text-muted">Không có dữ liệu</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const statusLabels = @json($statusStats->keys()->values());
const statusValues = @json($statusStats->values());
const stageLabels = @json($stageStats->keys()->values());
const stageValues = @json($stageStats->values());

function stageColorForLabel(label) {
    const palette = {
        'Tiếp nhận': '#4e73df',
        'Xử lý & Gửi trường': '#1cc88a',
        'Trình Cục/ĐSQ': '#9b59b6',
        'Đã có COE': '#06b6d4',
        'Trượt COE/CODE/VISA': '#f39c12',
        'Bảo lưu': '#f6c23e',
        'Đã có Visa/Vé': '#36b9cc',
        'Xuất cảnh': '#20c997',
        'Phát sinh / Đã rút hồ sơ': '#e74a3b',
    };

    return palette[label] || '#858796';
}

const statusCtx = document.getElementById('statusChart');
if (statusCtx) {
    new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: statusLabels,
            datasets: [{
                label: 'Số lượng hồ sơ',
                data: statusValues,
                backgroundColor: '#2563eb'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
}

const stageCtx = document.getElementById('stageChart');
if (stageCtx) {
    const stageColors = stageLabels.map(stageColorForLabel);

    new Chart(stageCtx, {
        type: 'doughnut',
        data: {
            labels: stageLabels,
            datasets: [{
                data: stageValues,
                backgroundColor: stageColors
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    const stageLegend = document.getElementById('stageLegend');
    if (stageLegend) {
        stageLegend.innerHTML = stageLabels.map((label, idx) => {
            const color = stageColors[idx] || '#94a3b8';
            return `<span class="stage-legend-item"><span class="stage-legend-dot" style="background:${color}"></span>${label}</span>`;
        }).join('');
    }
}
</script>
@endsection
