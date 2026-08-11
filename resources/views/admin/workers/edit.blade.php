@extends('layouts.admin')
@section('title', 'Cập nhật Lao Động')
@section('content')

<div class="container-fluid py-4 col-lg-11">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-gray-800 fw-bold">Cập nhật: <span class="text-primary">{{ $worker->name }}</span></h4>
            <p class="text-muted small mb-0">Chỉnh sửa thông tin hồ sơ lao động</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm rounded-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.workers.update', $worker) }}" method="POST" id="form-worker">
        @csrf
        @method('PUT')
        @include('admin.workers._form')
    </form>

    {{-- Các khoản đã chi --}}
    <div class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="fas fa-file-invoice-dollar me-2"></i>Các khoản đã chi
            </h5>
        </div>
        <div class="card-body">
            @if($proposals->count() > 0 || $transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đề xuất/phiếu</th>
                                <th>Ngày tạo/chi</th>
                                <th>Số tiền</th>
                                <th>Phương thức</th>
                                <th>Mô tả</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proposals as $proposal)
                                @php
                                    $approvedTx = $proposal->transactions->where('status', 'approved')->first();
                                    $pendingTx = $proposal->transactions->where('status', 'pending')->first();
                                    
                                    $statusText = 'Chờ duyệt';
                                    $statusBadge = 'bg-warning';
                                    $showPaymentButton = false;
                                    
                                    if ($proposal->status === 'rejected') {
                                        $statusText = 'Từ chối';
                                        $statusBadge = 'bg-danger';
                                    } elseif ($proposal->status === 'approved') {
                                        if ($approvedTx) {
                                            $statusText = 'Đã chi';
                                            $statusBadge = 'bg-success';
                                        } elseif ($pendingTx) {
                                            $statusText = 'Chờ duyệt chi';
                                            $statusBadge = 'bg-info';
                                        } else {
                                            $statusText = 'Đã duyệt';
                                            $statusBadge = 'bg-primary';
                                            $showPaymentButton = true;
                                        }
                                    }
                                    
                                    $code = $approvedTx ? $approvedTx->code : ($pendingTx ? $pendingTx->code : '#DX-' . $proposal->id);
                                    $date = $approvedTx ? $approvedTx->transaction_date : ($pendingTx ? $pendingTx->transaction_date : $proposal->created_at);
                                    $method = $approvedTx ? $approvedTx->payment_method_label : ($pendingTx ? $pendingTx->payment_method_label : '—');
                                @endphp
                                <tr>
                                    <td class="fw-bold">{{ $code }}</td>
                                    <td>{{ $date ? $date->format('d/m/Y') : '-' }}</td>
                                    <td class="text-end fw-bold">{{ number_format($proposal->amount, 0, ',', '.') }} đ</td>
                                    <td>{{ $method }}</td>
                                    <td>{{ $proposal->content ?? $proposal->title }}</td>
                                    <td>
                                        <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                                        @if($showPaymentButton)
                                            <div class="mt-1">
                                                <button type="button" class="btn btn-xs btn-outline-success py-1 px-2 fw-bold text-xs btn-create-expense-voucher" 
                                                    style="font-size: 0.75rem;"
                                                    data-id="{{ $proposal->id }}"
                                                    data-amount="{{ $proposal->amount }}"
                                                    data-description="{{ $proposal->content ?? $proposal->title }}">
                                                    <i class="fas fa-file-invoice-dollar me-1"></i>Tạo phiếu chi
                                                </button>
                                            </div>
                                         @endif
                                     </td>
                                 </tr>
                             @endforeach
                             @foreach($transactions as $transaction)
                                 <tr>
                                     <td>{{ $transaction->code ?? '-' }}</td>
                                     <td>{{ $transaction->transaction_date ? $transaction->transaction_date->format('d/m/Y') : '-' }}</td>
                                     <td class="text-end fw-bold">{{ number_format($transaction->amount, 0, ',', '.') }} đ</td>
                                     <td>{{ $transaction->payment_method_label }}</td>
                                     <td>{{ $transaction->description ?? '-' }}</td>
                                     <td>
                                         @php
                                             $txLabel = match($transaction->status) {
                                                 'approved' => 'Đã chi',
                                                 'pending'  => 'Chờ duyệt',
                                                 'rejected' => 'Từ chối',
                                                 default    => $transaction->status,
                                             };
                                             $txBadge = match($transaction->status) {
                                                 'approved' => 'bg-success',
                                                 'pending'  => 'bg-warning',
                                                 'rejected' => 'bg-danger',
                                                 default    => 'bg-secondary',
                                             };
                                         @endphp
                                         <span class="badge {{ $txBadge }}">{{ $txLabel }}</span>
                                     </td>
                                 </tr>
                             @endforeach
                         </tbody>
                     </table>
                 </div>
             @else
                 <div class="alert alert-info">
                     <i class="fas fa-info-circle me-2"></i>Chưa có đề xuất hoặc khoản chi nào cho lao động này.
                 </div>
             @endif
         </div>
     </div>

     @include('admin.workers._modals')
 </div>
 @endsection

 @section('scripts')
 <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
 <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
 <script>
     document.addEventListener('DOMContentLoaded', function () {
         document.querySelectorAll('.tom-select').forEach(el => {
             new TomSelect(el, {
                 allowEmptyOption: true,
                 placeholder: '— Chọn —'
             });
         });
     });

     document.addEventListener('click', function(e) {
         const btn = e.target.closest('.btn-create-expense-voucher');
         if (btn) {
             const proposalId = btn.getAttribute('data-id');
             const amount = btn.getAttribute('data-amount');
             const description = btn.getAttribute('data-description');

             document.getElementById('expense_proposal_id').value = proposalId;
             document.getElementById('expense_amount').value = amount;
             document.getElementById('expense_customer_name').value = '{{ addslashes($worker->name) }}';
             document.getElementById('expense_description').value = description;

             const modal = new bootstrap.Modal(document.getElementById('expenseModal'));
             modal.show();
         }
     });
 </script>
@endsection
