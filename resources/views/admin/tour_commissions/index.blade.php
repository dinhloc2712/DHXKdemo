@extends('layouts.admin')

@section('title', 'Quản lý Hoa hồng Tour')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3 border-0 shadow-sm" role="alert" style="background-color: #ecfdf5; color: #065f46;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3 border-0 shadow-sm" role="alert" style="background-color: #fef2f2; color: #991b1b;">
            <i class="fas fa-exclamation-circle me-2"></i>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div x-data="{
        tab: 'list'
    }" class="d-flex flex-column">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Hoa hồng Tour</h1>
                <p class="mb-0 text-muted small">Xem báo cáo hoa hồng tư vấn Tour của nhân viên tư vấn</p>
            </div>
        </div>

        {{-- Content Area --}}
        <div class="flex-grow-1">
            <div class="animate__animated animate__fadeIn">
                
                {{-- Search & Filters --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3">
                        <form action="{{ route('admin.tour-commissions.index') }}" method="GET" class="row g-2">
                            
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted" style="border: 1px solid #cbd5e1; border-radius: 8px 0 0 8px;">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control border-start-0 ps-0" 
                                        placeholder="Tìm mã hoặc tên Tour..." value="{{ request('search') }}"
                                        style="border: 1px solid #cbd5e1; border-radius: 0 8px 8px 0; font-size: 0.9rem;">
                                </div>
                            </div>
                            
                            @can('view_all_business_results')
                            <div class="col-md-2">
                                <select name="consultant_id" class="form-select" style="border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; height: 38px;">
                                    <option value="">-- Nhân viên tư vấn --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ request('consultant_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endcan

                            <div class="col-md-2">
                                <input type="date" name="start_date" class="form-control" 
                                    value="{{ request('start_date') }}" style="border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; height: 38px;"
                                    title="Khởi hành từ ngày">
                            </div>

                            <div class="col-md-2">
                                <input type="date" name="end_date" class="form-control" 
                                    value="{{ request('end_date') }}" style="border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; height: 38px;"
                                    title="Khởi hành đến ngày">
                            </div>
                            
                            <div class="col-md-3 d-flex gap-2">
                                <button type="submit" class="btn btn-primary rounded-3 px-3 fw-semibold w-100" style="font-size: 0.9rem; background-color: #0f172a; border-color: #0f172a; height: 38px;">
                                    Lọc
                                </button>
                                <a href="{{ route('admin.tour-commissions.export', request()->query()) }}" class="btn btn-success rounded-3 px-3 fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center w-100" style="font-size: 0.9rem; height: 38px; background-color: #10b981; border-color: #10b981;">
                                    <i class="fas fa-file-excel me-1"></i> Xuất Excel
                                </a>
                                @if(request()->filled('search') || request()->filled('consultant_id') || request()->filled('start_date') || request()->filled('end_date'))
                                    <a href="{{ route('admin.tour-commissions.index') }}" class="btn btn-light rounded-3 px-3 fw-semibold border text-secondary animate__animated animate__fadeIn w-100" style="font-size: 0.9rem; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                        Xóa
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                @php
                    $totalTours = collect($consultantData)->sum('tour_count');
                    $totalRevenue = collect($consultantData)->sum('total_revenue');
                    $totalCommission = collect($consultantData)->sum('total_commission');
                    $totalPoints = collect($consultantData)->sum('total_points');
                @endphp
                {{-- Statistics Cards --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fas fa-route fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tổng số lượng Tour</div>
                                    <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalTours) }} Tour</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fas fa-dollar-sign fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tổng doanh thu</div>
                                    <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalRevenue) }}đ</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fas fa-wallet fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tổng hoa hồng</div>
                                    <h4 class="fw-bold mb-0 text-success">{{ number_format($totalCommission) }}đ</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fas fa-star fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tổng điểm tích lũy</div>
                                    <h4 class="fw-bold mb-0 text-warning">{{ number_format($totalPoints, 0, ',', '.') }} điểm</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Consultants Accordion Table --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" x-data="{ activeConsultant: null }">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase fw-bold text-secondary" style="font-size: 0.75rem; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <tr>
                                    <th class="ps-4 py-3" style="width: 70px;">STT</th>
                                    <th class="py-3">Nhân viên tư vấn</th>
                                    <th class="py-3 text-center">Số lượng Tour</th>
                                    <th class="py-3 text-end" style="width: 200px;">Tổng doanh thu</th>
                                    <th class="py-3 text-center" style="width: 150px;">Tổng điểm</th>
                                    <th class="py-3 text-end pe-4" style="width: 200px;">Tổng hoa hồng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($consultantData as $index => $data)
                                    <!-- Main Row -->
                                    <tr class="align-middle" @click="activeConsultant = (activeConsultant === {{ $index }} ? null : {{ $index }})" style="cursor: pointer; transition: all 0.2s;">
                                        <td class="ps-4 py-3 text-secondary">{{ $index + 1 }}</td>
                                        <td class="py-3 fw-bold text-dark d-flex align-items-center gap-2">
                                            <i class="fas fa-chevron-right text-muted transition" :class="activeConsultant === {{ $index }} ? 'rotate-90' : ''" style="font-size: 0.8rem; width: 12px; transition: transform 0.2s;"></i>
                                            <span>{{ $data['consultant_name'] }}</span>
                                        </td>
                                        <td class="py-3 text-center fw-semibold text-secondary">{{ $data['tour_count'] }} Tour</td>
                                        <td class="py-3 text-end fw-semibold text-dark">{{ number_format($data['total_revenue']) }}đ</td>
                                        <td class="py-3 text-center fw-bold text-warning">{{ number_format($data['total_points'], 0, ',', '.') }}</td>
                                        <td class="py-3 text-end pe-4 fw-bold text-success" style="font-size: 1rem;">
                                            {{ number_format($data['total_commission']) }}đ
                                        </td>
                                    </tr>
                                    
                                    <!-- Details Dropdown Row -->
                                    <tr x-show="activeConsultant === {{ $index }}" x-cloak>
                                        <td colspan="6" class="p-0" style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                            <div class="px-4 py-3 border-top">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="fw-bold text-secondary text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                                        <i class="fas fa-info-circle me-1"></i>Danh sách Tour tư vấn chi tiết
                                                    </span>
                                                </div>
                                                <div class="table-responsive rounded-3 border bg-white shadow-sm">
                                                    <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                                                        <thead class="table-light text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; background-color: #f1f5f9;">
                                                            <tr>
                                                                <th class="ps-3 py-2">Mã Tour</th>
                                                                <th class="py-2">Tên Tour</th>
                                                                <th class="py-2">Ngày khởi hành</th>
                                                                <th class="py-2 text-end" style="width: 150px;">Doanh thu</th>
                                                                <th class="py-2 text-center" style="width: 100px;">Tỉ lệ (%)</th>
                                                                <th class="py-2 text-center" style="width: 100px;">Điểm</th>
                                                                <th class="py-2 text-end pe-3" style="width: 150px;">Hoa hồng</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($data['tours'] as $t)
                                                                <tr>
                                                                    <td class="ps-3 py-2 fw-bold text-primary">{{ $t['tour_code'] }}</td>
                                                                    <td class="py-2 fw-semibold text-dark">{{ $t['name'] }}</td>
                                                                    <td class="py-2 text-secondary">{{ $t['departure_date'] }}</td>
                                                                    <td class="py-2 text-end fw-semibold text-dark">{{ number_format($t['revenue']) }}đ</td>
                                                                    <td class="py-2 text-center fw-semibold text-primary">{{ number_format($t['commission_percent'], 2) }}%</td>
                                                                    <td class="py-2 text-center fw-bold text-warning">{{ number_format($t['points'], 2, ',', '.') }}</td>
                                                                    <td class="py-2 text-end pe-3 fw-bold text-success">{{ number_format($t['commission']) }}đ</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-secondary">
                                            <div class="d-flex flex-column align-items-center justify-content-center">
                                                <i class="fas fa-route text-muted mb-3" style="font-size: 2.5rem;"></i>
                                                <h6 class="fw-semibold">Không tìm thấy dữ liệu hoa hồng Tour nào</h6>
                                                <p class="text-muted small mb-0">Vui lòng thử tìm kiếm hoặc điều chỉnh bộ lọc khác.</p>
                                            </div>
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

    <style>
        [x-cloak] {
            display: none !important;
        }
        .rotate-90 {
            transform: rotate(90deg);
        }
    </style>
@endsection
