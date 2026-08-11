@extends('layouts.admin')

@section('title', 'Quản lý Hoa hồng Vé máy bay')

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
        tab: (new URLSearchParams(window.location.search)).get('tab') || 'list',
        switchTab(name) {
            this.tab = name;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', name);
            history.replaceState(null, '', url.toString());
        },
        domestic_1: '{{ number_format($settings['domestic_1'] ?? 0, 0, ',', '.') }}',
        raw_domestic_1: '{{ $settings['domestic_1'] ?? 0 }}',
        domestic_2: '{{ number_format($settings['domestic_2'] ?? 0, 0, ',', '.') }}',
        raw_domestic_2: '{{ $settings['domestic_2'] ?? 0 }}',
        international_1: '{{ number_format($settings['international_1'] ?? 0, 0, ',', '.') }}',
        raw_international_1: '{{ $settings['international_1'] ?? 0 }}',
        international_2: '{{ number_format($settings['international_2'] ?? 0, 0, ',', '.') }}',
        raw_international_2: '{{ $settings['international_2'] ?? 0 }}',

        formatInputAmount(e, field) {
            let val = e.target.value.replace(/\D/g, '');
            let fieldName = 'raw_' + field;
            this[fieldName] = val;

            if (val) {
                let formatted = Number(val).toLocaleString('vi-VN');
                this[field] = formatted;
            } else {
                this[field] = '';
                e.target.value = '';
            }
        }
    }" class="d-flex flex-column">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Quản lý Hoa hồng</h1>
                <p class="mb-0 text-muted small">Cấu hình định mức hoa hồng và xem báo cáo hoa hồng bán vé máy bay</p>
            </div>
        </div>

        {{-- Tab Switcher --}}
        <div class="mb-4">
            <ul class="nav nav-pills" style="background-color: #e2e8f0; padding: 4px; border-radius: 12px; width: fit-content;">
                <li class="nav-item">
                    <button class="nav-link fw-semibold px-4 py-2"
                        :class="tab === 'list' ? 'bg-white text-dark shadow-sm' : 'text-secondary bg-transparent'"
                        style="border-radius: 10px; border: none; transition: all 0.2s;"
                        @click="switchTab('list')">
                        <i class="fas fa-list-ul me-2"></i>Danh sách hoa hồng
                    </button>
                </li>
                @can('view_finance')
                <li class="nav-item">
                    <button class="nav-link fw-semibold px-4 py-2"
                        :class="tab === 'settings' ? 'bg-white text-dark shadow-sm' : 'text-secondary bg-transparent'"
                        style="border-radius: 10px; border: none; transition: all 0.2s;"
                        @click="switchTab('settings')">
                        <i class="fas fa-cog me-2"></i>Cài đặt hoa hồng
                    </button>
                </li>
                @endcan
            </ul>
        </div>

        {{-- Content Area --}}
        <div class="flex-grow-1">

            {{-- TAB 1: Danh sách hoa hồng --}}
            <div x-show="tab === 'list'" x-cloak class="animate__animated animate__fadeIn">
                
                {{-- Search & Filters --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3">
                        <form action="{{ route('admin.ticket-commissions.index') }}" method="GET" class="row g-2">
                            <input type="hidden" name="tab" value="list">
                            
                            <div class="col-md-2">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted" style="border: 1px solid #cbd5e1; border-radius: 8px 0 0 8px;">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control border-start-0 ps-0" 
                                        placeholder="Tìm mã PNR hoặc tên khách..." value="{{ request('search') }}"
                                        style="border: 1px solid #cbd5e1; border-radius: 0 8px 8px 0; font-size: 0.9rem;">
                                </div>
                            </div>
                            
                            @can('view_all_business_results')
                            <div class="col-md-2">
                                <select name="seller_id" class="form-select" style="border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; height: 38px;">
                                    <option value="">-- Người bán --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ request('seller_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endcan

                            <div class="col-md-2">
                                <input type="date" name="start_date" class="form-control" 
                                    value="{{ request('start_date') }}" style="border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; height: 38px;"
                                    title="Từ ngày ghi nhận">
                            </div>

                            <div class="col-md-2">
                                <input type="date" name="end_date" class="form-control" 
                                    value="{{ request('end_date') }}" style="border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; height: 38px;"
                                    title="Đến ngày ghi nhận">
                            </div>
                            
                            <div class="col-md-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary rounded-3 px-3 fw-semibold w-100" style="font-size: 0.9rem; background-color: #0f172a; border-color: #0f172a; height: 38px;">
                                    Lọc
                                </button>
                                <a href="{{ route('admin.ticket-commissions.export', request()->query()) }}" class="btn btn-success rounded-3 px-3 fw-semibold shadow-sm d-inline-flex align-items-center justify-content-center w-100" style="font-size: 0.9rem; height: 38px; background-color: #10b981; border-color: #10b981;">
                                    <i class="fas fa-file-excel me-1"></i> Xuất Excel
                                </a>
                                @if(request()->filled('search') || request()->filled('seller_id') || request()->filled('start_date') || request()->filled('end_date'))
                                    <a href="{{ route('admin.ticket-commissions.index', ['tab' => 'list']) }}" class="btn btn-light rounded-3 px-3 fw-semibold border text-secondary animate__animated animate__fadeIn w-100" style="font-size: 0.9rem; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                        Xóa
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                @php
                    $totalTickets = collect($sellerData)->sum('ticket_count');
                    $totalRevenue = collect($sellerData)->sum('total_revenue');
                    $totalCommission = collect($sellerData)->sum('total_commission');
                    $totalPoints = collect($sellerData)->sum('total_points');
                @endphp
                {{-- Statistics Cards --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fas fa-ticket-alt fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tổng số lượng vé</div>
                                    <h4 class="fw-bold mb-0 text-dark">{{ number_format($totalTickets) }} vé</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fas fa-chart-line fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-muted small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tổng doanh thu</div>
                                    <h4 class="fw-bold mb-0 text-info">{{ number_format($totalRevenue) }}đ</h4>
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

                {{-- Sellers Accordion Table --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" x-data="{ activeSeller: null }">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase fw-bold text-secondary" style="font-size: 0.75rem; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <tr>
                                    <th class="ps-4 py-3" style="width: 70px;">STT</th>
                                    <th class="py-3">Người bán</th>
                                    <th class="py-3 text-center">Số lượng vé</th>
                                    <th class="py-3 text-center" style="width: 130px;">Tổng điểm</th>
                                    <th class="py-3 text-end" style="width: 180px;">Tổng doanh thu</th>
                                    <th class="py-3 text-end pe-4" style="width: 180px;">Tổng hoa hồng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sellerData as $index => $data)
                                    <!-- Main Row -->
                                    <tr class="align-middle" @click="activeSeller = (activeSeller === {{ $index }} ? null : {{ $index }})" style="cursor: pointer; transition: all 0.2s;">
                                        <td class="ps-4 py-3 text-secondary">{{ $index + 1 }}</td>
                                        <td class="py-3 fw-bold text-dark d-flex align-items-center gap-2">
                                            <i class="fas fa-chevron-right text-muted transition" :class="activeSeller === {{ $index }} ? 'rotate-90' : ''" style="font-size: 0.8rem; width: 12px; transition: transform 0.2s;"></i>
                                            <span>{{ $data['seller_name'] }}</span>
                                        </td>
                                        <td class="py-3 fw-semibold text-secondary text-center">{{ $data['ticket_count'] }} vé</td>
                                        <td class="py-3 text-center fw-bold text-warning">{{ number_format($data['total_points'], 0, ',', '.') }}</td>
                                        <td class="py-3 text-end fw-bold text-info" style="font-size: 0.95rem;">
                                            {{ number_format($data['total_revenue']) }}đ
                                        </td>
                                        <td class="py-3 text-end pe-4 fw-bold text-success" style="font-size: 1rem;">
                                            {{ number_format($data['total_commission']) }}đ
                                        </td>
                                    </tr>
                                    
                                    <!-- Details Dropdown Row -->
                                    <tr x-show="activeSeller === {{ $index }}" x-cloak>
                                        <td colspan="6" class="p-0" style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                            <div class="px-4 py-3 border-top">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="fw-bold text-secondary text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                                        <i class="fas fa-info-circle me-1"></i>Danh sách vé chi tiết
                                                    </span>
                                                </div>
                                                <div class="table-responsive rounded-3 border bg-white shadow-sm">
                                                    <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                                                        <thead class="table-light text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; background-color: #f1f5f9;">
                                                            <tr>
                                                                <th class="ps-3 py-2">Mã PNR</th>
                                                                <th class="py-2">Khách hàng</th>
                                                                <th class="py-2">Tuyến bay</th>
                                                                <th class="py-2">Loại vé</th>
                                                                <th class="py-2">Ngày ghi nhận</th>
                                                                <th class="py-2 text-center" style="width: 100px;">Điểm</th>
                                                                <th class="py-2 text-end" style="width: 130px;">Doanh thu</th>
                                                                <th class="py-2 text-end pe-3" style="width: 150px;">Hoa hồng</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($data['bookings'] as $b)
                                                                <tr>
                                                                    <td class="ps-3 py-2 fw-bold text-primary">{{ $b['pnr_code'] ?: '—' }}</td>
                                                                    <td class="py-2 fw-semibold text-dark">
                                                                        {{ $b['customer_name'] }}
                                                                        @if(!empty($b['txn_label']))
                                                                            <span class="badge {{ !empty($b['is_expense']) ? 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25' : 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25' }} ms-1" style="font-size: 0.68rem; padding: 2px 6px;">
                                                                                {{ $b['txn_label'] }}
                                                                            </span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="py-2">
                                                                        @if($b['ticket_type'] === 'domestic')
                                                                            <span class="badge rounded-pill bg-blue-100 text-blue-800" style="background-color: #dbeafe; color: #1e40af; font-size: 0.7rem; padding: 2px 8px;">Nội địa</span>
                                                                        @else
                                                                            <span class="badge rounded-pill bg-purple-100 text-purple-800" style="background-color: #f3e8ff; color: #6b21a8; font-size: 0.7rem; padding: 2px 8px;">Quốc tế</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="py-2">
                                                                        @if($b['trip_type'] == 2)
                                                                            <span class="text-dark"><i class="fas fa-exchange-alt me-1 text-muted" style="font-size: 0.75rem;"></i>Khứ hồi</span>
                                                                        @else
                                                                            <span class="text-dark"><i class="fas fa-long-arrow-alt-right me-1 text-muted" style="font-size: 0.75rem;"></i>Một chiều</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="py-2 text-secondary">{{ $b['sale_date'] }}</td>
                                                                    <td class="py-2 text-center fw-bold {{ $b['points'] < 0 ? 'text-danger' : 'text-warning' }}">{{ number_format($b['points'], 2, ',', '.') }}</td>
                                                                    <td class="py-2 text-end fw-semibold {{ !empty($b['is_expense']) ? 'text-danger' : 'text-dark' }}">{{ number_format($b['selling_price']) }}đ</td>
                                                                    <td class="py-2 text-end pe-3 fw-bold {{ $b['commission'] > 0 ? 'text-success' : 'text-muted' }}">{{ number_format($b['commission']) }}đ</td>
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
                                                <i class="fas fa-ticket-alt text-muted mb-3" style="font-size: 2.5rem;"></i>
                                                <h6 class="fw-semibold">Không tìm thấy dữ liệu hoa hồng nào</h6>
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
            
            {{-- TAB 2: Cài đặt hoa hồng --}}
            @can('view_finance')
            <div x-show="tab === 'settings'" x-cloak class="animate__animated animate__fadeIn">
                <div class="row">
                    <div class="col-xl-8 col-lg-10">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-header bg-white py-3 border-bottom-0">
                                <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                    <i class="fas fa-sliders-h text-primary"></i>
                                    Định mức hoa hồng theo Loại & Tuyến bay
                                </h5>
                            </div>
                            <div class="card-body p-4 pt-2">
                                <form action="{{ route('admin.ticket-commissions.update-settings') }}" method="POST">
                                    @csrf

                                    <h6 class="fw-bold text-primary mb-3 text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                                        <i class="fas fa-plane-departure me-1"></i>Vé Nội Địa (Domestic)
                                    </h6>
                                    
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-secondary small">Vé Một Chiều (One-way)</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control rounded-3 py-2 px-3 fw-medium border-slate" 
                                                    x-model="domestic_1" @input="formatInputAmount($event, 'domestic_1')" required placeholder="0">
                                                <span class="input-group-text bg-light text-secondary rounded-end-3 px-3 fw-semibold">đ</span>
                                            </div>
                                            <input type="hidden" name="domestic_1" :value="raw_domestic_1">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-secondary small">Vé Khứ Hồi (Round-trip)</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control rounded-3 py-2 px-3 fw-medium border-slate" 
                                                    x-model="domestic_2" @input="formatInputAmount($event, 'domestic_2')" required placeholder="0">
                                                <span class="input-group-text bg-light text-secondary rounded-end-3 px-3 fw-semibold">đ</span>
                                            </div>
                                            <input type="hidden" name="domestic_2" :value="raw_domestic_2">
                                        </div>
                                    </div>

                                    <hr class="my-4" style="border-top: 1px dashed #cbd5e1;">

                                    <h6 class="fw-bold text-primary mb-3 text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                                        <i class="fas fa-globe me-1"></i>Vé Quốc Tế (International)
                                    </h6>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-secondary small">Vé Một Chiều (One-way)</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control rounded-3 py-2 px-3 fw-medium border-slate" 
                                                    x-model="international_1" @input="formatInputAmount($event, 'international_1')" required placeholder="0">
                                                <span class="input-group-text bg-light text-secondary rounded-end-3 px-3 fw-semibold">đ</span>
                                            </div>
                                            <input type="hidden" name="international_1" :value="raw_international_1">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold text-secondary small">Vé Khứ Hồi (Round-trip)</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control rounded-3 py-2 px-3 fw-medium border-slate" 
                                                    x-model="international_2" @input="formatInputAmount($event, 'international_2')" required placeholder="0">
                                                <span class="input-group-text bg-light text-secondary rounded-end-3 px-3 fw-semibold">đ</span>
                                            </div>
                                            <input type="hidden" name="international_2" :value="raw_international_2">
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-2 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 fw-semibold shadow-sm" style="background-color: #0f172a; border-color: #0f172a;">
                                            <i class="fas fa-save me-2"></i>Lưu cấu hình
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endcan

        </div>

    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
        .border-slate {
            border: 1px solid #cbd5e1;
        }
        .border-slate:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 0.25rem rgba(15, 23, 42, 0.1);
        }
        .rotate-90 {
            transform: rotate(90deg);
        }
    </style>
@endsection
