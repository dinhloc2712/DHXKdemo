@extends('layouts.admin')

@section('title', 'Khách hàng Tour')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
@endsection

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

    <div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Khách hàng Tour</h1>
                <p class="text-muted small mb-0">Quản lý và chuyển đổi khách hàng tiềm năng cho mảng điều hành tour.</p>
            </div>
        </div>

        <div class="tech-card h-100">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #0d9488 0%, #065f46 100%); padding: 20px 25px;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-map-marked-alt me-2 bg-white bg-opacity-25 rounded-circle p-2"
                            style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                        Danh sách khách hàng
                    </h6>
                    <form method="GET" action="{{ route('admin.tour-customers.index') }}"
                        class="d-flex align-items-center flex-wrap gap-2">
                        <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 250px; max-width: 300px;">
                            <div class="position-relative">
                                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                                    style="z-index: 5;"></i>
                                <input type="text" name="search"
                                    class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                                    placeholder="Tìm tên, số điện thoại..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <a href="javascript:void(0)"
                            class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center"
                            data-bs-toggle="modal" data-bs-target="#createTourCustomerModal">
                            <i class="fas fa-plus me-2"></i> Tạo khách mới
                        </a>
                    </form>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4" style="min-width: 200px;">Họ và Tên</th>
                                <th style="min-width: 140px;">Số điện thoại</th>
                                <th style="min-width: 180px;">Tour quan tâm</th>
                                <th style="min-width: 150px;">Đi / Liên hệ</th>
                                <th style="min-width: 150px;">Điểm đón</th>
                                <th style="min-width: 130px;">Số lượng</th>
                                <th style="min-width: 130px;">Đánh giá</th>
                                <th style="min-width: 130px;">Trạng thái</th>
                                <th style="min-width: 200px;">Mô tả cuộc gọi</th>
                                <th style="min-width: 200px;">Ghi chú</th>
                                <th style="min-width: 150px;">Người phụ trách</th>
                                <th class="text-end pe-4" style="min-width: 100px;">Tác vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $customer->name }}</div>
                                        <div class="small text-muted">{{ $customer->email ?? '' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $customer->phone ?? '-' }}</div>
                                    </td>
                                    <td>
                                        @if($customer->tour)
                                            <div class="fw-bold text-primary small">
                                                <i class="fas fa-route me-1"></i> {{ $customer->tour->name }}
                                            </div>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small text-dark fw-bold">
                                            <i class="fas fa-plane-departure me-1 text-muted"></i>
                                            {{ $customer->departure_time ? date('d/m/Y H:i', strtotime($customer->departure_time)) : '-' }}
                                        </div>
                                        <div class="small text-primary fw-bold mt-1">
                                            <i class="fas fa-calendar-check me-1"></i>
                                            {{ $customer->contact_date ? date('d/m/Y', strtotime($customer->contact_date)) : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-dark small">{{ $customer->pickup_location ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="small text-dark">
                                            NL: <strong>{{ $customer->adult_count ?? 1 }}</strong><br>
                                            TE: <strong>{{ $customer->child_count ?? 0 }}</strong><br>
                                            EB: <strong>{{ $customer->infant_count ?? 0 }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($customer->evaluation == 'Data chất lượng')
                                            <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.7rem;">Chất lượng</span>
                                        @elseif($customer->evaluation == 'Data không chất lượng')
                                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.7rem;">Không đạt</span>
                                        @elseif($customer->evaluation == 'Data tiềm năng')
                                            <span class="badge bg-info text-white px-2 py-1" style="font-size: 0.7rem;">Tiềm năng</span>
                                        @elseif($customer->evaluation)
                                            <span class="badge bg-secondary text-white px-2 py-1" style="font-size: 0.7rem;">{{ $customer->evaluation }}</span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-2"
                                            style="background: {{ $customer->status == 'Đang chờ xử lý' ? '#fef3c7' : '#dcfce7' }}; 
                                                     color: {{ $customer->status == 'Đang chờ xử lý' ? '#b45309' : '#15803d' }};
                                                     font-size: 0.75rem; font-weight: 600;">
                                            {{ $customer->status ?? 'Đang chờ xử lý' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small text-muted">
                                            {!! $customer->call_description ? \Illuminate\Support\Str::limit($customer->call_description, 100) : '<span class="text-muted italic">-</span>' !!}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-dark">
                                            {!! $customer->note ? \Illuminate\Support\Str::limit($customer->note, 100) : '<span class="text-muted italic">-</span>' !!}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-bold text-primary">
                                            <i class="fas fa-user-tie me-1"></i>
                                            {{ $customer->user->name ?? 'Chưa phân công' }}
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button"
                                                class="btn btn-sm bg-white rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px; border: 1.5px solid #0d9488; color: #0d9488;"
                                                data-bs-toggle="modal" data-bs-target="#editTourCustomerModal"
                                                data-customer='@json($customer)'
                                                data-action="{{ route('admin.tour-customers.update', $customer->id) }}"
                                                onclick="prepareEditModal(this)">
                                                <i class="fas fa-pencil-alt" style="font-size: 0.8rem;"></i>
                                            </button>
                                            <form action="{{ route('admin.tour-customers.destroy', $customer->id) }}"
                                                method="POST" class="d-inline delete-customer-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete(this)"
                                                    class="btn btn-sm btn-outline-danger rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 32px; height: 32px;">
                                                    <i class="fas fa-trash-alt" style="font-size: 0.8rem;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center py-5 text-muted">Chưa có khách hàng nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-top">
                    {{ $customers->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Create Modal --}}
    <div class="modal fade" id="createTourCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 650px;">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-header px-4 py-3 text-white" style="background-color: #0d9488;">
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-user-plus me-2"></i> Thêm Khách Hàng Tour</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <form action="{{ route('admin.tour-customers.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Đánh giá <span class="text-danger">*</span></label>
                                <select name="evaluation" class="form-select" required>
                                    <option value="">-- Chọn Đánh giá --</option>
                                    <option value="Data chất lượng">Data chất lượng</option>
                                    <option value="Data không chất lượng">Data không chất lượng</option>
                                    <option value="Data tiềm năng">Data tiềm năng</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Họ và Tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required placeholder="NGUYỄN VĂN A">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" required placeholder="0912345678">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Tour quan tâm</label>
                                <select name="tour_id" class="form-select">
                                    <option value="">-- Chọn Tour --</option>
                                    @foreach ($tours as $t)
                                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Phòng ban</label>
                                <select name="department_id" class="form-select">
                                    <option value="">-- Chọn phòng ban --</option>
                                    @foreach ($departments as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="example@gmail.com">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Giới tính</label>
                                <select name="gender" class="form-select">
                                    <option value="">-- Chọn --</option>
                                    <option value="Nam">Nam</option>
                                    <option value="Nữ">Nữ</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Điểm đón</label>
                                <input type="text" name="pickup_location" class="form-control" placeholder="VD: Sân bay Tân Sơn Nhất">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold small">Người lớn</label>
                                <input type="number" name="adult_count" class="form-control" min="1" value="1">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold small">Trẻ em</label>
                                <input type="number" name="child_count" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold small">Em bé</label>
                                <input type="number" name="infant_count" class="form-control" min="0" value="0">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Thời gian đi</label>
                                <input type="datetime-local" name="departure_time" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Liên hệ lại</label>
                                <input type="date" name="contact_date" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Người phụ trách</label>
                                <select name="user_id" class="form-select tomselect-user">
                                    <option value="">-- Chưa phân công --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Trạng thái</label>
                                <select name="status" class="form-select">
                                    <option value="Đang chờ xử lý">Đang chờ xử lý</option>
                                    <option value="Đã liên hệ">Đã liên hệ</option>
                                    <option value="Tiềm năng">Tiềm năng</option>
                                    <option value="Đã chốt">Đã chốt</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Mô tả cuộc gọi</label>
                                <textarea name="call_description" class="form-control" rows="2" placeholder="Nội dung cuộc trao đổi..."></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Ghi chú chú ý</label>
                                <textarea name="note" class="form-control" rows="2" placeholder="Các lưu ý quan trọng..."></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn text-white fw-bold" style="background-color: #0d9488;">Lưu khách hàng</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade" id="editTourCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 650px;">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-header px-4 py-3 text-white" style="background-color: #0d9488;">
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-user-edit me-2"></i> Chỉnh sửa Khách Hàng Tour</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <form id="editTourCustomerForm" action="#" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Đánh giá <span class="text-danger">*</span></label>
                                <select name="evaluation" id="edit_tour_evaluation" class="form-select" required>
                                    <option value="">-- Chọn Đánh giá --</option>
                                    <option value="Data chất lượng">Data chất lượng</option>
                                    <option value="Data không chất lượng">Data không chất lượng</option>
                                    <option value="Data tiềm năng">Data tiềm năng</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Họ và Tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_tour_name" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="edit_tour_phone" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Tour quan tâm</label>
                                <select name="tour_id" id="edit_tour_tour_id" class="form-select">
                                    <option value="">-- Chọn Tour --</option>
                                    @foreach ($tours as $t)
                                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Phòng ban</label>
                                <select name="department_id" id="edit_tour_department_id" class="form-select">
                                    <option value="">-- Chọn phòng ban --</option>
                                    @foreach ($departments as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Email</label>
                                <input type="email" name="email" id="edit_tour_email" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Giới tính</label>
                                <select name="gender" id="edit_tour_gender" class="form-select">
                                    <option value="">-- Chọn --</option>
                                    <option value="Nam">Nam</option>
                                    <option value="Nữ">Nữ</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Điểm đón</label>
                                <input type="text" name="pickup_location" id="edit_tour_pickup_location" class="form-control" placeholder="VD: Sân bay Tân Sơn Nhất">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold small">Người lớn</label>
                                <input type="number" name="adult_count" id="edit_tour_adult_count" class="form-control" min="1" value="1">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold small">Trẻ em</label>
                                <input type="number" name="child_count" id="edit_tour_child_count" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label fw-bold small">Em bé</label>
                                <input type="number" name="infant_count" id="edit_tour_infant_count" class="form-control" min="0" value="0">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Thời gian đi</label>
                                <input type="datetime-local" name="departure_time" id="edit_tour_departure_time" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Liên hệ lại</label>
                                <input type="date" name="contact_date" id="edit_tour_contact_date" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Người phụ trách</label>
                                <select name="user_id" id="edit_tour_user_id" class="form-select tomselect-user">
                                    <option value="">-- Chưa phân công --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Trạng thái</label>
                                <select name="status" id="edit_tour_status" class="form-select">
                                    <option value="Đang chờ xử lý">Đang chờ xử lý</option>
                                    <option value="Đã liên hệ">Đã liên hệ</option>
                                    <option value="Tiềm năng">Tiềm năng</option>
                                    <option value="Đã chốt">Đã chốt</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Mô tả cuộc gọi</label>
                                <textarea name="call_description" id="edit_tour_call_description" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Ghi chú chú ý</label>
                                <textarea name="note" id="edit_tour_note" class="form-control" rows="2"></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn text-white fw-bold" style="background-color: #0d9488;">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(button) {
            Swal.fire({
                title: 'Xóa khách hàng?',
                text: "Dữ liệu sẽ bị xóa vĩnh viễn!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Xóa ngay',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('.delete-customer-form').submit();
                }
            })
        }

        function prepareEditModal(btn) {
            const customer = JSON.parse(btn.getAttribute('data-customer'));
            const action = btn.getAttribute('data-action');
            
            document.getElementById('edit_tour_name').value = customer.name || '';
            document.getElementById('edit_tour_phone').value = customer.phone || '';
            document.getElementById('edit_tour_tour_id').value = customer.tour_id || '';
            document.getElementById('edit_tour_email').value = customer.email || '';
            document.getElementById('edit_tour_gender').value = customer.gender || '';
            document.getElementById('edit_tour_department_id').value = customer.department_id || '';
            if (document.getElementById('edit_tour_user_id').tomselect) {
                document.getElementById('edit_tour_user_id').tomselect.setValue(customer.user_id || '');
            } else {
                document.getElementById('edit_tour_user_id').value = customer.user_id || '';
            }
            document.getElementById('edit_tour_status').value = customer.status || 'Đang chờ xử lý';
            document.getElementById('edit_tour_evaluation').value = customer.evaluation || '';
            document.getElementById('edit_tour_pickup_location').value = customer.pickup_location || '';
            document.getElementById('edit_tour_adult_count').value = customer.adult_count !== null ? customer.adult_count : 1;
            document.getElementById('edit_tour_child_count').value = customer.child_count !== null ? customer.child_count : 0;
            document.getElementById('edit_tour_infant_count').value = customer.infant_count !== null ? customer.infant_count : 0;
            document.getElementById('edit_tour_call_description').value = customer.call_description || '';
            document.getElementById('edit_tour_note').value = customer.note || '';
            
            if (customer.departure_time) {
                let dt = customer.departure_time.replace(' ', 'T').substring(0, 16);
                document.getElementById('edit_tour_departure_time').value = dt;
            } else {
                document.getElementById('edit_tour_departure_time').value = '';
            }

            if (customer.contact_date) {
                document.getElementById('edit_tour_contact_date').value = customer.contact_date.substring(0, 10);
            } else {
                document.getElementById('edit_tour_contact_date').value = '';
            }

            document.getElementById('editTourCustomerForm').action = action;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.tomselect-user').forEach(function(el) {
                new TomSelect(el, {
                    create: false,
                    placeholder: '-- Chưa phân công --',
                    allowEmptyOption: true
                });
            });
        });
    </script>
@endsection
