@extends('layouts.admin')

@section('styles')
    <style>
        .rounded-4 {
            border-radius: 1rem !important;
        }
        .fa-chevron-down {
            transition: transform 0.25s ease-in-out;
        }
        button[aria-expanded="true"] .fa-chevron-down {
            transform: rotate(180deg);
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Danh sách Ngân hàng</h1>
        </div>
    </div>

    {{-- Bảng Danh sách Ngân hàng --}}
    <div class="tech-card mt-4 mb-4">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-university me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Danh sách tài khoản ngân hàng
                </h6>

                {{-- Add Button triggers Modal --}}
                <button type="button" class="btn btn-sm btn-light fw-bold px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#createBankModal">
                    <i class="fas fa-plus me-1"></i> Thêm mới
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">STT</th>
                            <th>TÊN NGÂN HÀNG</th>
                            <th>SỐ TÀI KHOẢN</th>
                            <th>CHỦ TÀI KHOẢN</th>
                            <th>SỐ DƯ (VND)</th>
                            <th class="text-end pe-4">HÀNH ĐỘNG</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banks as $index => $bank)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">
                                    <button class="btn btn-sm btn-link p-0 me-2 text-decoration-none" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#tx-collapse-{{ $bank->id }}"
                                            aria-expanded="false">
                                        <i class="fas fa-chevron-down text-muted"></i>
                                    </button>
                                    {{ $index + 1 }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary text-white fw-bold shadow-sm"
                                            style="width: 30px; height: 30px; font-size: 0.75rem;">
                                            <i class="fas fa-university"></i>
                                        </span>
                                        <span class="text-dark fw-bold">{{ $bank->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold">{{ $bank->account_number }}</span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold">{{ $bank->account_holder }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">
                                        {{ number_format($bank->balance, 0, ',', '.') }}đ
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center me-1"
                                        style="width: 32px; height: 32px;" title="Chỉnh sửa"
                                        data-bs-toggle="modal" data-bs-target="#editBankModal{{ $bank->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('admin.banks.destroy', $bank->id) }}" method="POST"
                                        class="d-inline-block" id="delete-bank-{{ $bank->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Xóa"
                                            onclick="confirmDeleteBank({{ $bank->id }}, '{{ $bank->name }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            {{-- Collapsible related transactions list --}}
                            <tr id="tx-collapse-{{ $bank->id }}" class="collapse bg-light">
                                <td colspan="6" class="p-4">
                                    <div class="px-4 py-3 bg-white rounded-3 shadow-sm border">
                                        <div class="row g-4">
                                            {{-- Cột bên trái: Phiếu Thu --}}
                                            <div class="col-md-6 border-end">
                                                <h6 class="fw-bold text-success mb-3"><i class="fas fa-arrow-circle-down me-1"></i> Phiếu Thu (Đã duyệt)</h6>
                                                <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                                    <table class="table table-sm table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Mã phiếu</th>
                                                                <th>Ngày ghi nhận</th>
                                                                <th class="text-end">Số tiền</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($bank->transactions->where('type', 'income')->where('status', 'approved') as $tx)
                                                                <tr>
                                                                    <td><strong class="text-dark">{{ $tx->code }}</strong></td>
                                                                    <td>{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                                                    <td class="text-end fw-bold text-success">+{{ number_format($tx->amount, 0, ',', '.') }} {{ $tx->currency ?: 'VND' }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="3" class="text-center text-muted py-2 small">Chưa có phiếu thu nào</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            {{-- Cột bên phải: Phiếu Chi --}}
                                            <div class="col-md-6">
                                                <h6 class="fw-bold text-danger mb-3"><i class="fas fa-arrow-circle-up me-1"></i> Phiếu Chi (Đã duyệt)</h6>
                                                <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                                    <table class="table table-sm table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Mã phiếu</th>
                                                                <th>Ngày ghi nhận</th>
                                                                <th class="text-end">Số tiền</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($bank->transactions->where('type', 'expense')->where('status', 'approved') as $tx)
                                                                <tr>
                                                                    <td><strong class="text-dark">{{ $tx->code }}</strong></td>
                                                                    <td>{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                                                    <td class="text-end fw-bold text-danger">-{{ number_format($tx->amount, 0, ',', '.') }} {{ $tx->currency ?: 'VND' }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="3" class="text-center text-muted py-2 small">Chưa có phiếu chi nào</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            {{-- Edit Modal for each bank --}}
                            <div class="modal fade" id="editBankModal{{ $bank->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold text-dark">Chỉnh sửa Tài khoản Ngân hàng</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.banks.update', $bank->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body py-4">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted mb-2">Tên ngân hàng</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $bank->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted mb-2">Số tài khoản</label>
                                                    <input type="text" name="account_number" class="form-control" value="{{ $bank->account_number }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted mb-2">Tên chủ tài khoản</label>
                                                    <input type="text" name="account_holder" class="form-control" value="{{ $bank->account_holder }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted mb-2">Số dư (VND)</label>
                                                    <input type="text" name="balance" class="form-control balance-amount-input" value="{{ $bank->balance }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-primary rounded-pill px-4">Lưu lại</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle p-4 mb-3">
                                            <i class="fas fa-university fa-3x text-secondary"></i>
                                        </div>
                                        <h6 class="text-muted fw-bold">Không tìm thấy tài khoản ngân hàng nào</h6>
                                        <p class="text-muted small mb-0">Thêm tài khoản ngân hàng để quản lý.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Create Modal --}}
    <div class="modal fade" id="createBankModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">Thêm Tài Khoản Ngân Hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.banks.store') }}" method="POST">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-2">Tên ngân hàng</label>
                            <input type="text" name="name" class="form-control" placeholder="Ví dụ: Vietcombank, Techcombank..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-2">Số tài khoản</label>
                            <input type="text" name="account_number" class="form-control" placeholder="Nhập số tài khoản" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-2">Tên chủ tài khoản</label>
                            <input type="text" name="account_holder" class="form-control" placeholder="Nhập tên chủ tài khoản" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-2">Số dư ban đầu (VND)</label>
                            <input type="text" name="balance" class="form-control balance-amount-input" value="0" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Thêm mới</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function confirmDeleteBank(id, name) {
            Swal.fire({
                title: 'Xóa tài khoản ' + name + '?',
                text: 'Hành động này không thể hoàn tác!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Vâng, xóa!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-bank-' + id).submit();
                }
            });
        }
    </script>
@endsection
