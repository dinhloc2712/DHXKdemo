@extends('layouts.admin')

@section('title', 'Quản lý Đơn hàng')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="d-flex flex-column">
        {{-- header --}}
        <div>
            {{-- @dump($stats) --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-0 text-gray-800 fw-bold">Quản lý Đơn hàng</h1>
                    <p class="mb-0 text-muted small">
                        <i class="fas fa-circle text-success me-1" style="font-size: 10px;"></i>
                        Hệ thống quản trị kinh doanh & dịch vụ
                    </p>
                </div>
            </div>


        </div>
        <div class="flex-grow-1 my-2" style="overflow-y: auto;">
            @include('admin.orders-management.tabs.orders')
        </div>
    </div>

    <style>
        .transition {
            transition: all 0.2s ease;
        }

        .rounded-4 {
            border-radius: 12px !important;
        }

        /* Ẩn thanh scroll mặc định của trình duyệt để nhìn đẹp hơn (Tùy chọn) */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.02);
            border-radius: 10px;
        }
    </style>
@endsection

@section('scripts')
    @include('admin.partials.bulk_action_js')
@endsection
