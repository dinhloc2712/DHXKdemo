@extends('layouts.admin')

@section('title', 'Báo cáo Tuyển dụng nước ngoài')

@section('content')
    <div class="d-flex flex-column">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Tuyển dụng nước ngoài</h1>
                <p class="mb-0 text-muted small">Thống kê hồ sơ học viên xử lý theo từng nhân sự và phân loại hồ sơ</p>
            </div>
            <div>
                <a href="{{ route('admin.business-results.abroad.export', request()->query()) }}" class="btn btn-success rounded-3 fw-bold px-3 py-2 shadow-sm">
                    <i class="fas fa-file-excel me-2"></i> Xuất Excel
                </a>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.business-results.abroad') }}" method="GET" class="row g-2 align-items-end">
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
                        <a href="{{ route('admin.business-results.abroad') }}" class="btn btn-light rounded-3 w-100 fw-semibold border text-secondary">
                            <i class="fas fa-undo me-2"></i> Xóa lọc
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tab Navigation --}}
        <ul class="nav nav-pills mb-4" id="abroadReportTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold px-4 py-2.5 rounded-pill shadow-sm border" id="consultant-tab" data-bs-toggle="pill" data-bs-target="#consultant-pane" type="button" role="tab" aria-controls="consultant-pane" aria-selected="true" style="transition: all 0.2s;">
                    <i class="fas fa-user-tie me-2"></i>Cán Bộ Tư Vấn
                </button>
            </li>
            <li class="nav-item ms-2" role="presentation">
                <button class="nav-link fw-bold px-4 py-2.5 rounded-pill shadow-sm border" id="source-tab" data-bs-toggle="pill" data-bs-target="#source-pane" type="button" role="tab" aria-controls="source-pane" aria-selected="false" style="transition: all 0.2s;">
                    <i class="fas fa-share-nodes me-2"></i>Nguồn Đầu Vào
                </button>
            </li>
        </ul>

        {{-- Tab Content --}}
        <div class="tab-content" id="abroadReportTabContent">
            <!-- TAB 1: CÁN BỘ TƯ VẤN -->
            <div class="tab-pane fade show active" id="consultant-pane" role="tabpanel" aria-labelledby="consultant-tab" tabindex="0">
                {{-- Table Card --}}
                <div class="card border-0 shadow-sm rounded-4" x-data="{ activeStaff: null }">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted uppercase small font-monospace">
                                    <tr>
                                        <th class="ps-4 py-3" style="width: 250px;">Nhân sự</th>
                                        @foreach($profileTypes as $type => $meta)
                                            <th class="text-center py-3">
                                                <span class="badge bg-{{ $meta['color'] ?? 'secondary' }}-subtle text-{{ $meta['color'] ?? 'secondary' }} rounded-3 px-2 py-1 small">
                                                    <i class="{{ $meta['icon'] ?? 'fas fa-file' }} me-1"></i> {{ $meta['label'] }}
                                                </span>
                                            </th>
                                        @endforeach
                                        <th class="text-center py-3" style="width: 120px;">Tổng hồ sơ</th>
                                        <th class="text-center py-3" style="width: 150px;">Tổng điểm tư vấn</th>
                                        <th class="text-end py-3 pe-4" style="width: 180px;">Tổng hoa hồng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reportDataConsultant as $row)
                                        <tr @click="activeStaff = (activeStaff === {{ $row['staff_id'] }} ? null : {{ $row['staff_id'] }})" style="cursor: pointer;">
                                            <td class="ps-4 py-3 fw-bold text-dark">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-chevron-right me-2 text-muted" :style="activeStaff === {{ $row['staff_id'] }} ? 'transform: rotate(90deg); transition: transform 0.2s;' : 'transition: transform 0.2s;'" style="font-size: 0.8rem; width: 12px;"></i>
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                                        {{ strtoupper(substr($row['staff_name'], 0, 1)) }}
                                                    </div>
                                                    <span>{{ $row['staff_name'] }}</span>
                                                </div>
                                            </td>
                                            @foreach($profileTypes as $type => $meta)
                                                <td class="text-center py-3">
                                                    @if($row['types'][$type] > 0)
                                                        <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-bold">
                                                            {{ $row['types'][$type] }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted opacity-50">-</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                            <td class="text-center py-3 fw-extrabold text-primary fs-5">
                                                {{ $row['total'] }}
                                            </td>
                                            <td class="text-center py-3 fw-bold text-warning fs-5">
                                                {{ number_format($row['total_points'], 2, ',', '.') }}
                                            </td>
                                            <td class="text-end py-3 pe-4 fw-bold text-success">
                                                {{ $row['formatted_total_commission'] }}
                                            </td>
                                        </tr>
                                        <tr x-show="activeStaff === {{ $row['staff_id'] }}" x-cloak>
                                            <td colspan="{{ count($profileTypes) + 4 }}" class="bg-light-subtle p-3">
                                                <div class="card border border-light-subtle shadow-sm rounded-3">
                                                    <div class="card-header bg-light py-2 fw-semibold small text-muted d-flex justify-content-between align-items-center">
                                                        <span>Danh sách hồ sơ học viên xử lý bởi {{ $row['staff_name'] }}</span>
                                                        <span class="badge bg-primary rounded-pill">{{ count($row['profiles']) }} hồ sơ</span>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm table-hover align-middle mb-0 text-muted small">
                                                                <thead class="bg-light-subtle border-bottom">
                                                                    <tr>
                                                                        <th class="ps-3 py-2" style="width: 50px;">#</th>
                                                                        <th class="py-2">Họ tên học viên</th>
                                                                        <th class="py-2">Loại hồ sơ</th>
                                                                        <th class="py-2">Ngày đăng ký</th>
                                                                        <th class="text-center py-2" style="width: 120px;">Điểm tư vấn</th>
                                                                        <th class="text-end py-2 pe-3" style="width: 150px;">Tổng hoa hồng</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse($row['profiles'] as $index => $profile)
                                                                        <tr class="border-bottom">
                                                                            <td class="ps-3 py-2">{{ $index + 1 }}</td>
                                                                            <td class="py-2">
                                                                                <a href="{{ route('admin.processing.show', $profile->id) }}" class="fw-bold text-decoration-none text-primary">
                                                                                    {{ $profile->full_name }}
                                                                                </a>
                                                                            </td>
                                                                            <td class="py-2">
                                                                                <span class="badge bg-{{ $profileTypes[$profile->profile_type]['color'] ?? 'secondary' }}-subtle text-{{ $profileTypes[$profile->profile_type]['color'] ?? 'secondary' }} rounded-pill px-2 py-0.5" style="font-size: 0.75rem;">
                                                                                    {{ $profileTypes[$profile->profile_type]['label'] ?? $profile->profile_type }}
                                                                                </span>
                                                                            </td>
                                                                            <td class="py-2">
                                                                                {{ $profile->registration_date ? $profile->registration_date->format('d/m/Y') : '-' }}
                                                                            </td>
                                                                            <td class="text-center py-2 fw-bold text-warning">
                                                                                {{ number_format($profile->consultant_point ?? 0, 2, ',', '.') }}
                                                                            </td>
                                                                            <td class="text-end py-2 pe-3 fw-bold text-dark">
                                                                                {{ $profile->formatted_commission }}
                                                                            </td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td colspan="6" class="text-center py-3 text-muted">Không có chi tiết hồ sơ nào.</td>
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
                                            <td colspan="{{ count($profileTypes) + 3 }}" class="text-center py-5 text-muted">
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

            <!-- TAB 2: NGUỒN ĐẦU VÀO -->
            <div class="tab-pane fade" id="source-pane" role="tabpanel" aria-labelledby="source-tab" tabindex="0">
                {{-- Table Card --}}
                <div class="card border-0 shadow-sm rounded-4" x-data="{ activeSource: null }">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted uppercase small font-monospace">
                                    <tr>
                                        <th class="ps-4 py-3" style="width: 250px;">Nguồn đầu vào</th>
                                        @foreach($profileTypes as $type => $meta)
                                            <th class="text-center py-3">
                                                <span class="badge bg-{{ $meta['color'] ?? 'secondary' }}-subtle text-{{ $meta['color'] ?? 'secondary' }} rounded-3 px-2 py-1 small">
                                                    <i class="{{ $meta['icon'] ?? 'fas fa-file' }} me-1"></i> {{ $meta['label'] }}
                                                </span>
                                            </th>
                                        @endforeach
                                        <th class="text-center py-3" style="width: 120px;">Tổng hồ sơ</th>
                                        <th class="text-end py-3 pe-4" style="width: 180px;">Tổng hoa hồng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reportDataSource as $row)
                                        <tr @click="activeSource = (activeSource === {{ $row['source_index'] }} ? null : {{ $row['source_index'] }})" style="cursor: pointer;">
                                            <td class="ps-4 py-3 fw-bold text-dark">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-chevron-right me-2 text-muted" :style="activeSource === {{ $row['source_index'] }} ? 'transform: rotate(90deg); transition: transform 0.2s;' : 'transition: transform 0.2s;'" style="font-size: 0.8rem; width: 12px;"></i>
                                                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 0.85rem; background-color: #f59e0b !important;">
                                                        <i class="fas fa-share-nodes" style="font-size: 0.8rem;"></i>
                                                    </div>
                                                    <span>{{ $row['source_name'] }}</span>
                                                </div>
                                            </td>
                                            @foreach($profileTypes as $type => $meta)
                                                <td class="text-center py-3">
                                                    @if($row['types'][$type] > 0)
                                                        <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-bold">
                                                            {{ $row['types'][$type] }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted opacity-50">-</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                            <td class="text-center py-3 fw-extrabold text-primary fs-5">
                                                {{ $row['total'] }}
                                            </td>
                                            <td class="text-end py-3 pe-4 fw-bold text-success">
                                                {{ $row['formatted_total_commission'] }}
                                            </td>
                                        </tr>
                                        <tr x-show="activeSource === {{ $row['source_index'] }}" x-cloak>
                                            <td colspan="{{ count($profileTypes) + 3 }}" class="bg-light-subtle p-3">
                                                <div class="card border border-light-subtle shadow-sm rounded-3">
                                                    <div class="card-header bg-light py-2 fw-semibold small text-muted d-flex justify-content-between align-items-center">
                                                        <span>Danh sách hồ sơ thuộc nguồn đầu vào: {{ $row['source_name'] }}</span>
                                                        <span class="badge bg-primary rounded-pill">{{ count($row['profiles']) }} hồ sơ</span>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm table-hover align-middle mb-0 text-muted small">
                                                                <thead class="bg-light-subtle border-bottom">
                                                                    <tr>
                                                                        <th class="ps-3 py-2" style="width: 50px;">#</th>
                                                                        <th class="py-2">Họ tên học viên</th>
                                                                        <th class="py-2">Cán bộ tư vấn</th>
                                                                        <th class="py-2">Loại hồ sơ</th>
                                                                        <th class="py-2">Ngày đăng ký</th>
                                                                        <th class="text-end py-2 pe-3">Tổng hoa hồng</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse($row['profiles'] as $index => $profile)
                                                                        <tr class="border-bottom">
                                                                            <td class="ps-3 py-2">{{ $index + 1 }}</td>
                                                                            <td class="py-2">
                                                                                <a href="{{ route('admin.processing.show', $profile->id) }}" class="fw-bold text-decoration-none text-primary">
                                                                                    {{ $profile->full_name }}
                                                                                </a>
                                                                            </td>
                                                                            <td class="py-2">
                                                                                {{ $profile->consultant->name ?? 'N/A' }}
                                                                            </td>
                                                                            <td class="py-2">
                                                                                <span class="badge bg-{{ $profileTypes[$profile->profile_type]['color'] ?? 'secondary' }}-subtle text-{{ $profileTypes[$profile->profile_type]['color'] ?? 'secondary' }} rounded-pill px-2 py-0.5" style="font-size: 0.75rem;">
                                                                                    {{ $profileTypes[$profile->profile_type]['label'] ?? $profile->profile_type }}
                                                                                </span>
                                                                            </td>
                                                                            <td class="py-2">
                                                                                {{ $profile->registration_date ? $profile->registration_date->format('d/m/Y') : '-' }}
                                                                            </td>
                                                                            <td class="text-end py-2 pe-3 fw-bold text-dark">
                                                                                {{ $profile->formatted_commission }}
                                                                            </td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td colspan="6" class="text-center py-3 text-muted">Không có chi tiết hồ sơ nào.</td>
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
                                            <td colspan="{{ count($profileTypes) + 3 }}" class="text-center py-5 text-muted">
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
        </div>
    </div>
@endsection
