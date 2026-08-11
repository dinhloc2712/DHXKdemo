@extends('layouts.admin')
@section('title', 'Quản lý Quy chế Phạt')
@section('page-title', 'Định nghĩa Quy chế Phạt')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Định nghĩa Quy chế Phạt</h1>
            <p class="mb-0 text-muted small">Thiết lập các mức phạt cho từng đầu mục vi phạm</p>
        </div>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal"
            data-bs-target="#createPolicyModal">
            <i class="fas fa-plus me-1"></i> Thêm Quy chế
        </button>
    </div>

    <div class="tech-card h-100">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-gavel me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Danh sách Quy chế
            </h6>
        </div>

        {{-- Bulk Action Form --}}
        <form id="bulk-action-form" action="{{ route('admin.fine-policies.bulk-delete', request()->all()) }}" method="POST" class="d-none">
            @csrf
            <input type="hidden" name="bulk_action_type" id="bulk-action-type">
        </form>

        {{-- Bulk Action Toolbar --}}
        <div id="bulk-action-toolbar" class="d-none animate__animated animate__fadeInDown mx-3 mt-3">
            <div class="tech-card border-0 shadow-sm rounded-pill px-4 py-2 bg-white">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center">
                        <span class="badge bg-primary rounded-pill me-3 px-3 py-2"><span id="selected-count">0</span> mục đã chọn</span>
                    </div>
                    <div>
                        <button type="button" onclick="bulkDeleteSelected()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold shadow-sm me-1" title="Xóa các mục đã chọn">
                            <i class="fas fa-trash-alt me-1"></i> Xóa đã chọn
                        </button>
                        <button type="button" onclick="bulkDeleteAll()" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" title="Xóa tất cả (đã lọc)">
                            <i class="fas fa-bomb me-1"></i> Xóa tất cả
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 40px;">
                                <input type="checkbox" id="select-all" class="form-check-input">
                            </th>
                            <th style="width: 60px;">ID</th>
                            <th>Tên lỗi vi phạm</th>
                            <th>Các mức phạt (theo lần)</th>
                            <th class="text-end">Mức phạt cố định (vượt mức)</th>
                            <th class="text-end pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($policies as $policy)
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" class="form-check-input item-checkbox" value="{{ $policy->id }}">
                                </td>
                                <td class="fw-bold text-dark">{{ $policy->id }}</td>
                                <td class="fw-bold text-dark">{{ $policy->name }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if ($policy->fine_amounts)
                                            @foreach ($policy->fine_amounts as $index => $amount)
                                                <span class="badge bg-light text-dark border rounded-pill px-3">
                                                    Lần {{ $index + 1 }}: <span
                                                        class="text-danger fw-bold">{{ number_format($amount, 0, ',', '.') }}
                                                        đ</span>
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted small italic">Chưa thiết lập</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-danger">
                                    {{ !is_null($policy->max_fine) ? number_format($policy->max_fine, 0, ',', '.') . ' đ' : 'Chưa thiết lập' }}
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-sm btn-outline-primary rounded-circle edit-policy-btn"
                                            data-policy="{{ json_encode($policy) }}" style="width: 32px; height: 32px;">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('admin.fine-policies.destroy', $policy->id) }}"
                                            method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa quy chế này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger rounded-circle"
                                                style="width: 32px; height: 32px;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <p class="text-muted mb-0">Chưa có quy chế nào được định nghĩa.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createPolicyModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('admin.fine-policies.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom-0 bg-light rounded-top-4">
                        <h5 class="modal-title fw-bold text-dark"><i class="fas fa-plus-circle text-primary me-2"></i>Thêm
                            Quy chế Mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tên lỗi vi phạm <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control border-0 bg-light py-2" required
                                placeholder="Ví dụ: Không hô khẩu hiệu đầu giờ">
                        </div>

                        <div class="mb-4">
                            <label
                                class="form-label small fw-bold text-muted text-uppercase d-flex justify-content-between">
                                Các mức phạt theo số lần
                                <button type="button" class="btn btn-sm btn-link text-primary p-0 add-amount-btn"
                                    data-container="#create-amounts-container">
                                    <i class="fas fa-plus-circle me-1"></i>Thêm lần vi phạm
                                </button>
                            </label>
                            <div id="create-amounts-container">
                                <div class="amount-row d-flex gap-2 mb-2">
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-white small fw-bold">Lần 1</span>
                                        <input type="number" name="fine_amounts[]"
                                            class="form-control border-0 bg-light py-2" placeholder="Số tiền phạt">
                                        <span class="input-group-text border-0 bg-white">VNĐ</span>
                                    </div>
                                    <button type="button" class="btn btn-outline-danger border-0 remove-amount-btn"
                                        style="display:none;"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <small class="text-muted">Nhấn "Thêm lần vi phạm" để định nghĩa cho Lần 2, Lần 3...</small>
                        </div>

                        <div>
                            <label class="form-label small fw-bold text-muted text-uppercase">Mức phạt cố định (khi vượt quá
                                các lần trên)</label>
                            <div class="input-group">
                                <input type="number" name="max_fine" class="form-control border-0 bg-light py-2"
                                    placeholder="Số tiền phạt cố định">
                                <span class="input-group-text border-0 bg-white text-danger fw-bold">VNĐ</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 p-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Lưu Quy chế</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editPolicyModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form id="edit-policy-form" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom-0 bg-light rounded-top-4">
                        <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit text-primary me-2"></i>Chỉnh sửa
                            Quy chế</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tên lỗi vi phạm <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit-name"
                                class="form-control border-0 bg-light py-2" required>
                        </div>

                        <div class="mb-4">
                            <label
                                class="form-label small fw-bold text-muted text-uppercase d-flex justify-content-between">
                                Các mức phạt theo số lần <span class="text-danger">*</span>
                                <button type="button" class="btn btn-sm btn-link text-primary p-0 add-amount-btn"
                                    data-container="#edit-amounts-container">
                                    <i class="fas fa-plus-circle me-1"></i>Thêm lần vi phạm
                                </button>
                            </label>
                            <div id="edit-amounts-container">
                                <!-- Dynamic rows -->
                            </div>
                        </div>

                        <div>
                            <label class="form-label small fw-bold text-muted text-uppercase">Mức phạt cố định (khi vượt
                                quá các lần trên) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="max_fine" id="edit-max-fine"
                                    class="form-control border-0 bg-light py-2">
                                <span class="input-group-text border-0 bg-white text-danger fw-bold">VNĐ</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 p-4">
                        <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Cập nhật Quy
                            chế</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle adding more amount rows
            document.querySelectorAll('.add-amount-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const container = document.querySelector(this.dataset.container);
                    const rowCount = container.querySelectorAll('.amount-row').length;
                    const newRow = document.createElement('div');
                    newRow.className = 'amount-row d-flex gap-2 mb-2';
                    newRow.innerHTML = `
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-white small fw-bold">Lần ${rowCount + 1}</span>
                        <input type="number" name="fine_amounts[]" class="form-control border-0 bg-light py-2" placeholder="Số tiền phạt">
                        <span class="input-group-text border-0 bg-white">VNĐ</span>
                    </div>
                    <button type="button" class="btn btn-outline-danger border-0 remove-amount-btn"><i class="fas fa-times"></i></button>
                `;
                    container.appendChild(newRow);
                    attachRemoveEvent(newRow.querySelector('.remove-amount-btn'));
                });
            });

            function attachRemoveEvent(btn) {
                btn.addEventListener('click', function() {
                    const container = this.closest('[id$="amounts-container"]');
                    this.closest('.amount-row').remove();
                    // Update labels
                    container.querySelectorAll('.amount-row').forEach((row, index) => {
                        row.querySelector('.input-group-text').textContent = `Lần ${index + 1}`;
                    });
                });
            }

            document.querySelectorAll('.remove-amount-btn').forEach(attachRemoveEvent);

            // Edit button click
            document.querySelectorAll('.edit-policy-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const policy = JSON.parse(this.dataset.policy);
                    const form = document.getElementById('edit-policy-form');
                    form.action = `{{ url('admin/fine-policies') }}/${policy.id}`;

                    document.getElementById('edit-name').value = policy.name;
                    document.getElementById('edit-max-fine').value = policy.max_fine;

                    const container = document.getElementById('edit-amounts-container');
                    container.innerHTML = '';

                    policy.fine_amounts.forEach((amount, index) => {
                        const row = document.createElement('div');
                        row.className = 'amount-row d-flex gap-2 mb-2';
                        row.innerHTML = `
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-white small fw-bold">Lần ${index + 1}</span>
                            <input type="number" name="fine_amounts[]" value="${amount}" class="form-control border-0 bg-light py-2">
                            <span class="input-group-text border-0 bg-white">VNĐ</span>
                        </div>
                        <button type="button" class="btn btn-outline-danger border-0 remove-amount-btn" ${index === 0 ? 'style="display:none;"' : ''}><i class="fas fa-times"></i></button>
                    `;
                        container.appendChild(row);
                        if (index > 0) {
                            attachRemoveEvent(row.querySelector('.remove-amount-btn'));
                        }
                    });

                    const editModal = new bootstrap.Modal(document.getElementById(
                        'editPolicyModal'));
                    editModal.show();
                });
            });
        });
    </script>
    @include('admin.partials.bulk_action_js')
@endpush
