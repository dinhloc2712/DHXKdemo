@extends('layouts.labor')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        {{-- Danh sách lương thưởng --}}
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-money-bill-wave me-2"></i>Lương thưởng
                    </h5>
                </div>
                <div class="card-body">
                    @if($salaries->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tiêu đề</th>
                                        <th>Số tiền</th>
                                        <th>Loại</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($salaries as $salary)
                                        <tr>
                                            <td>{{ $salary->title }}</td>
                                            <td class="text-end fw-bold">{{ number_format((float) $salary->amount, 0, ',', '.') }} đ</td>
                                            <td>
                                                @if($salary->is_bonus)
                                                    <span class="badge bg-success">Thưởng</span>
                                                @else
                                                    <span class="badge bg-info">Lương</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>Chưa có thông tin lương thưởng.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Các khoản đã nhận --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-file-invoice-dollar me-2"></i>Các khoản đã nhận
                    </h5>
                </div>
                <div class="card-body">
                    @if($transactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Ngày nhận</th>
                                        <th>Số tiền</th>
                                        <th>Phương thức</th>
                                        <th>Mô tả</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                        <tr>
                                            <td>{{ $transaction->transaction_date ? $transaction->transaction_date->format('d/m/Y') : '-' }}</td>
                                            <td class="text-end fw-bold">{{ number_format((float) $transaction->amount, 0, ',', '.') }} đ</td>
                                            <td>{{ $transaction->payment_method_label }}</td>
                                            <td>{{ $transaction->description ?? '-' }}</td>
                                            <td>
                                                <span class="badge {{ $transaction->badge_class }}">{{ $transaction->status_label }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>Chưa nhận khoản nào.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
