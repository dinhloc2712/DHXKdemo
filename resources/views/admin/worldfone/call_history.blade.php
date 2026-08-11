@extends('layouts.admin')

@section('title', 'Lịch sử Cuộc gọi - Worldfone')

@section('styles')
    <style>
        .call-table th {
            background: #f8f9fc;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6c757d;
            font-weight: 700;
            white-space: nowrap;
        }
        .call-table td {
            vertical-align: middle;
            font-size: 0.875rem;
        }
        .badge-ANSWERED   { background: #d1fae5; color: #065f46; }
        .badge-NO\ ANSWER { background: #fee2e2; color: #991b1b; }
        .badge-NO_ANSWER  { background: #fee2e2; color: #991b1b; }
        .badge-BUSY       { background: #fef3c7; color: #92400e; }
        .badge-FAILED     { background: #fce7f3; color: #9d174d; }
        .badge-UNKNOWN    { background: #f3f4f6; color: #374151; }
        .badge-outbound  { background: #dbeafe; color: #1e40af; }
        .badge-inbound   { background: #ede9fe; color: #5b21b6; }
        .duration-chip   { font-size: 0.75rem; color: #6b7280; }
        .filter-bar      { background: #fff; border-radius: 1rem; padding: 1rem 1.5rem; }
        .stat-card       { border-radius: 1rem; padding: 1.2rem 1.5rem; }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold text-gray-800">Lịch sử Cuộc gọi</h1>
            <p class="mb-0 text-muted small">
                <i class="fas fa-phone-alt me-1 text-primary"></i> Dữ liệu từ hệ thống Worldfone PBX
            </p>
        </div>
    </div>

    {{-- Error Alert --}}
    @if ($error)
        <div class="alert alert-danger rounded-4 shadow-sm border-0 mb-4">
            <i class="fas fa-exclamation-circle me-2"></i> {{ $error }}
        </div>
    @endif

    {{-- Stats Row --}}
    @php
        $answered  = collect($calls)->where('disposition', 'ANSWERED')->count();
        $noAnswer  = collect($calls)->where('disposition', 'NO ANSWER')->count();
        $totalSec  = collect($calls)->sum('billsec');
        $outbound  = collect($calls)->where('direction', 'outbound')->count();
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card bg-white shadow-sm border">
                <div class="small text-muted mb-1"><i class="fas fa-list text-primary me-1"></i> Tổng cuộc gọi</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalItems }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-white shadow-sm border">
                <div class="small text-muted mb-1"><i class="fas fa-check-circle text-success me-1"></i> Nghe máy</div>
                <div class="fs-4 fw-bold text-success">{{ $answered }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-white shadow-sm border">
                <div class="small text-muted mb-1"><i class="fas fa-times-circle text-danger me-1"></i> Không bắt</div>
                <div class="fs-4 fw-bold text-danger">{{ $noAnswer }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card bg-white shadow-sm border">
                <div class="small text-muted mb-1"><i class="fas fa-clock text-warning me-1"></i> Tổng thời lượng</div>
                <div class="fs-4 fw-bold text-warning">{{ gmdate('H:i:s', $totalSec) }}</div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="filter-bar shadow-sm border mb-4">
        <form method="GET" action="{{ route('admin.worldfone.call-history') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Từ ngày</label>
                <input type="date" name="startdate" class="form-control form-control-sm rounded-3"
                    value="{{ $startdate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Đến ngày</label>
                <input type="date" name="enddate" class="form-control form-control-sm rounded-3"
                    value="{{ $enddate }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Trạng thái</label>
                <select name="disposition" class="form-select form-select-sm rounded-3">
                    <option value="">— Tất cả —</option>
                    <option value="ANSWERED"  {{ request('disposition') == 'ANSWERED'  ? 'selected' : '' }}>Nghe máy</option>
                    <option value="NO ANSWER" {{ request('disposition') == 'NO ANSWER' ? 'selected' : '' }}>Không bắt</option>
                    <option value="BUSY"      {{ request('disposition') == 'BUSY'      ? 'selected' : '' }}>Bận</option>
                    <option value="FAILED"    {{ request('disposition') == 'FAILED'    ? 'selected' : '' }}>Thất bại</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Hướng gọi</label>
                <select name="direction" class="form-select form-select-sm rounded-3">
                    <option value="">— Tất cả —</option>
                    <option value="outbound" {{ request('direction') == 'outbound' ? 'selected' : '' }}>Gọi đi</option>
                    <option value="inbound"  {{ request('direction') == 'inbound'  ? 'selected' : '' }}>Gọi đến</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Số điện thoại</label>
                <input type="text" name="dst" class="form-control form-control-sm rounded-3"
                    placeholder="Nhập SĐT..." value="{{ request('dst') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm w-100">
                    <i class="fas fa-search me-1"></i> Lọc
                </button>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header border-0 py-3 px-4"
            style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
            <h6 class="mb-0 text-white fw-bold">
                <i class="fas fa-phone-volume me-2"></i> Danh sách Cuộc gọi
                <span class="badge bg-white bg-opacity-25 ms-2">{{ $totalItems }} kết quả</span>
            </h6>
        </div>

        <div class="table-responsive">
            <table class="table call-table mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Nhân viên (Ext)</th>
                        <th>Số khách hàng</th>
                        <th>Số đường dây (DID)</th>
                        <th>Hướng gọi</th>
                        <th>Nhà mạng</th>
                        <th>Trạng thái</th>
                        <th>Thời lượng</th>
                        <th>Thời gian gọi</th>
                        <th class="text-center">Ghi âm</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($calls as $i => $call)
                        @php
                            $disp       = strtoupper($call['disposition'] ?? 'UNKNOWN');
                            $dir        = strtolower($call['direction'] ?? 'outbound');
                            $isAnswered = $disp === 'ANSWERED';
                            $dispClass  = str_replace(' ', '_', $disp);
                            $calltime   = null;
                            if (!empty($call['calldate'])) {
                                try { $calltime = \Carbon\Carbon::parse($call['calldate']); } catch(\Exception $e) {}
                            }
                            $uniqueid = $call['uniqueid'] ?? '';
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted fw-bold">{{ ($currentPage - 1) * $pageSize + $i + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $call['src'] ?? '—' }}</div>
                                <div class="small text-muted">{{ $call['accountcode'] ?? '' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $call['dst'] ?? '—' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $call['did_number'] ?: '—' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $dir }} rounded-pill px-3 py-1 fw-bold"
                                    style="font-size:0.72rem;">
                                    <i class="fas fa-{{ $dir === 'outbound' ? 'arrow-up' : 'arrow-down' }} me-1"></i>
                                    {{ $dir === 'outbound' ? 'Gọi đi' : 'Gọi đến' }}
                                </span>
                            </td>
                            <td>
                                <span class="small text-muted">{{ ucfirst($call['carrier'] ?? '—') }}</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $dispClass }} rounded-pill px-3 py-1 fw-bold"
                                    style="font-size:0.72rem;">
                                    <i class="fas fa-{{ $isAnswered ? 'check-circle' : 'times-circle' }} me-1"></i>
                                    @if($isAnswered) Nghe máy
                                    @elseif($disp === 'NO ANSWER') Không bắt
                                    @elseif($disp === 'BUSY') Bận
                                    @elseif($disp === 'FAILED') Thất bại
                                    @else {{ $disp }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ gmdate('i:s', $call['billsec'] ?? 0) }}</div>
                                <div class="duration-chip">Tổng: {{ gmdate('i:s', $call['duration'] ?? 0) }}</div>
                            </td>
                            <td>
                                @if ($calltime)
                                    <div class="small fw-semibold text-dark">{{ $calltime->format('d/m/Y') }}</div>
                                    <div class="small text-muted">{{ $calltime->format('H:i:s') }}</div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($uniqueid && $isAnswered)
                                    @php $playUrl = route('admin.worldfone.playback', ['calluuid' => $uniqueid]); @endphp
                                    <button class="btn btn-sm btn-light border text-primary rounded-pill shadow-sm"
                                        onclick="toggleAudio(this, '{{ $playUrl }}')" title="Nghe ghi âm">
                                        <i class="fas fa-play me-1"></i> Nghe
                                    </button>
                                    <div class="audio-player-wrap mt-1" style="display:none; min-width:220px;">
                                        <audio controls style="width:100%; height:32px;" preload="none">
                                            <source src="" type="audio/mpeg">
                                        </audio>
                                    </div>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-phone-slash fs-1 text-muted opacity-50 mb-3 d-block"></i>
                                <div class="fw-bold text-dark">Không có cuộc gọi nào</div>
                                <p class="text-muted small mt-1">Thử thay đổi bộ lọc ngày tháng để tìm kiếm.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($totalPages > 1)
            <div class="card-footer bg-light border-0 px-4 py-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    Trang {{ $currentPage }} / {{ $totalPages }}
                    &bull; {{ $totalItems }} cuộc gọi
                </span>
                <div class="d-flex gap-2">
                    @if ($currentPage > 1)
                        <a href="{{ route('admin.worldfone.call-history', array_merge(request()->query(), ['page' => $currentPage - 1])) }}"
                            class="btn btn-sm btn-light border rounded-pill px-3">
                            <i class="fas fa-chevron-left"></i> Trước
                        </a>
                    @endif
                    @if ($currentPage < $totalPages)
                        <a href="{{ route('admin.worldfone.call-history', array_merge(request()->query(), ['page' => $currentPage + 1])) }}"
                            class="btn btn-sm btn-primary rounded-pill px-3">
                            Tiếp <i class="fas fa-chevron-right"></i>
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>

    @if (session('success'))
        <div class="position-fixed top-0 end-0 p-3" style="z-index:9999;">
            <div class="alert alert-success alert-dismissible fade show shadow-lg rounded-4">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        function toggleAudio(btn, url) {
            const wrap = btn.nextElementSibling;
            const isVisible = wrap.style.display !== 'none';

            document.querySelectorAll('.audio-player-wrap').forEach(w => {
                if (w !== wrap) {
                    w.style.display = 'none';
                    const a = w.querySelector('audio');
                    if (a) { a.pause(); a.currentTime = 0; }
                    const prevBtn = w.previousElementSibling;
                    if (prevBtn) prevBtn.innerHTML = '<i class="fas fa-play me-1"></i> Nghe';
                }
            });

            if (isVisible) {
                wrap.style.display = 'none';
                const audio = wrap.querySelector('audio');
                if (audio) { audio.pause(); audio.currentTime = 0; }
                btn.innerHTML = '<i class="fas fa-play me-1"></i> Nghe';
            } else {
                wrap.style.display = 'block';
                const audio = wrap.querySelector('audio');
                if (audio) {
                    const source = audio.querySelector('source');
                    if (!source.src || source.src === window.location.href) {
                        source.src = url;
                        audio.load();
                    }
                    audio.play();
                }
                btn.innerHTML = '<i class="fas fa-stop me-1"></i> Dừng';
            }
        }
    </script>
@endpush
