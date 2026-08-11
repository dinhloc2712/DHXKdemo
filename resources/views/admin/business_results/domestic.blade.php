@extends('layouts.admin')

@section('title', 'Báo cáo Tuyển dụng Vinajob')

@section('content')
    <div class="d-flex flex-column">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Tuyển dụng Vinajob</h1>
                <p class="mb-0 text-muted small">Thống kê số lượng lao động đã tuyển dụng theo từng nhân sự</p>
            </div>
            <div>
                <a href="{{ route('admin.business-results.domestic.export', request()->query()) }}" class="btn btn-success rounded-3 fw-bold px-3 py-2 shadow-sm">
                    <i class="fas fa-file-excel me-2"></i> Xuất Excel
                </a>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.business-results.domestic') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Từ ngày</label>
                        <input type="date" name="start_date" class="form-control rounded-3" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Đến ngày</label>
                        <input type="date" name="end_date" class="form-control rounded-3" value="{{ $endDate }}">
                    </div>
                    @if(auth()->user()->can('view_all_business_results'))
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Nhân viên</label>
                            <select name="staff_id" class="form-select rounded-3">
                                <option value="">Tất cả nhân viên</option>
                                @foreach($allStaff as $staff)
                                    <option value="{{ $staff->id }}" {{ request('staff_id') == $staff->id ? 'selected' : '' }}>
                                        {{ $staff->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-3 w-100 fw-semibold">
                            <i class="fas fa-filter me-2"></i> Lọc
                        </button>
                        <a href="{{ route('admin.business-results.domestic') }}" class="btn btn-light rounded-3 w-100 fw-semibold border text-secondary">
                            <i class="fas fa-undo me-2"></i> Xóa lọc
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="card border-0 shadow-sm rounded-4" x-data="{ activeStaff: null }">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted uppercase small font-monospace">
                            <tr>
                                <th class="ps-4 py-3" style="width: 300px;">Nhân sự tuyển dụng</th>
                                <th class="text-center py-3">Số lượng lao động đã tuyển</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reportData as $row)
                                <tr @click="activeStaff = (activeStaff === {{ $row['staff_id'] }} ? null : {{ $row['staff_id'] }})" style="cursor: pointer;">
                                    <td class="ps-4 py-3 fw-bold text-dark">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-chevron-right me-2 text-muted" :style="activeStaff === {{ $row['staff_id'] }} ? 'transform: rotate(90deg); transition: transform 0.2s;' : 'transition: transform 0.2s;'" style="font-size: 0.8rem; width: 12px;"></i>
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                                {{ strtoupper(substr($row['staff_name'], 0, 1)) }}
                                            </div>
                                            <span>{{ $row['staff_name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge bg-success-subtle text-success fs-6 rounded-pill px-4 py-2 fw-extrabold">
                                            {{ $row['total'] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr x-show="activeStaff === {{ $row['staff_id'] }}" x-cloak>
                                    <td colspan="2" class="bg-light-subtle p-3">
                                        <div class="card border border-light-subtle shadow-sm rounded-3">
                                            <div class="card-header bg-light py-2 fw-semibold small text-muted d-flex justify-content-between align-items-center">
                                                <span>Danh sách lao động tuyển dụng bởi {{ $row['staff_name'] }}</span>
                                                <span class="badge bg-success rounded-pill">{{ count($row['workers']) }} lao động</span>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-hover align-middle mb-0 text-muted small">
                                                        <thead class="bg-light-subtle border-bottom">
                                                            <tr>
                                                                <th class="ps-3 py-2" style="width: 50px;">#</th>
                                                                <th class="py-2">Họ tên</th>
                                                                <th class="py-2">Số điện thoại</th>
                                                                <th class="py-2">CCCD</th>
                                                                <th class="py-2">Ngày nhận việc</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($row['workers'] as $index => $worker)
                                                                <tr class="border-bottom">
                                                                    <td class="ps-3 py-2">{{ $index + 1 }}</td>
                                                                    <td class="py-2 fw-bold text-dark">
                                                                        {{ $worker->name }}
                                                                    </td>
                                                                    <td class="py-2">
                                                                        {{ $worker->phone ?? '-' }}
                                                                    </td>
                                                                    <td class="py-2">
                                                                        {{ $worker->id_card ?? '-' }}
                                                                    </td>
                                                                    <td class="py-2">
                                                                        {{ $worker->onboarding_date ? $worker->onboarding_date->format('d/m/Y') : '-' }}
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="5" class="text-center py-3 text-muted">Không có chi tiết lao động nào.</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-2x mb-3 text-light"></i>
                                        <p class="mb-0">Không tìm thấy dữ liệu thống kê phù hợp.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
