@extends('layouts.admin')

@section('title', 'Khách hàng Vé')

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
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Khách hàng Vé</h1>
                <p class="text-muted small mb-0">Quản lý và chuyển đổi khách hàng tiềm năng cho mảng vé máy bay.</p>
            </div>
        </div>

        <div class="tech-card h-100">
            <div class="tech-header"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                        <i class="fas fa-ticket-alt me-2 bg-white bg-opacity-25 rounded-circle p-2"
                            style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                        Danh sách khách hàng
                    </h6>
                    <form method="GET" action="{{ route('admin.ticket-customers.index') }}"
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
                            data-bs-toggle="modal" data-bs-target="#createTicketCustomerModal">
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
                                <th style="min-width: 150px;">Người giới thiệu</th>
                                <th style="min-width: 100px;">Số người</th>
                                <th style="min-width: 120px;">Loại vé</th>
                                <th style="min-width: 180px;">Lịch trình</th>
                                <th style="min-width: 150px;">Đi / Liên hệ</th>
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
                                        <div class="text-dark">{{ $customer->referrer ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $customer->pax ?? '1' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $customer->type == 'khứ hồi' ? 'bg-primary' : 'bg-info' }} rounded-pill px-3 py-1">
                                            {{ $customer->type ?? '1 chiều' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small fw-bold text-dark">
                                            <i class="fas fa-sign-out-alt me-1 text-danger"></i> {{ $customer->departure_location ?? '...' }}
                                        </div>
                                        <div class="small fw-bold text-dark">
                                            <i class="fas fa-sign-in-alt me-1 text-success"></i> {{ $customer->destination_location ?? '...' }}
                                        </div>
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
                                        <select class="form-select form-select-sm status-select" data-id="{{ $customer->id }}" style="background-color: {{ $customer->status == 'Đang chờ xử lý' ? '#fef3c7' : ($customer->status == 'Đã chốt' ? '#dcfce7' : '#e0f2fe') }}; color: {{ $customer->status == 'Đang chờ xử lý' ? '#b45309' : ($customer->status == 'Đã chốt' ? '#15803d' : '#0369a1') }}; font-size: 0.75rem; font-weight: 600; border:none; border-radius: 50rem; padding: 0.25rem 0.75rem; min-width: 130px; cursor: pointer; text-align: center; background-position: right 0.5rem center;">
                                            <option value="Đang chờ xử lý" {{ $customer->status == 'Đang chờ xử lý' ? 'selected' : '' }} style="background-color: #fff; color: #000;">Đang chờ xử lý</option>
                                            <option value="Đã liên hệ" {{ $customer->status == 'Đã liên hệ' ? 'selected' : '' }} style="background-color: #fff; color: #000;">Đã liên hệ</option>
                                            <option value="Đã chốt" {{ $customer->status == 'Đã chốt' ? 'selected' : '' }} style="background-color: #fff; color: #000;">Đã chốt</option>
                                        </select>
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
                                                style="width: 32px; height: 32px; border: 1.5px solid #4e73df; color: #4e73df;"
                                                data-bs-toggle="modal" data-bs-target="#editTicketCustomerModal"
                                                data-customer='@json($customer)'
                                                data-action="{{ route('admin.ticket-customers.update', $customer->id) }}"
                                                onclick="prepareEditModal(this)">
                                                <i class="fas fa-pencil-alt" style="font-size: 0.8rem;"></i>
                                            </button>
                                            <form action="{{ route('admin.ticket-customers.destroy', $customer->id) }}"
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
    <div class="modal fade" id="createTicketCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 650px;">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-header px-4 py-3 text-white" style="background-color: #4e73df;">
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-user-plus me-2"></i> Thêm Khách Hàng Vé</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <form action="{{ route('admin.ticket-customers.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Đánh giá <span class="text-danger">*</span></label>
                                <select name="evaluation" class="form-select" required>
                                    <option value="">-- Chọn --</option>
                                    <option value="Data chất lượng">Data chất lượng</option>
                                    <option value="Data không chất lượng">Data không chất lượng</option>
                                    <option value="Data tiềm năng">Data tiềm năng</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Họ và Tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required placeholder="NGUYỄN VĂN A">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" required placeholder="0912345678">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Người giới thiệu</label>
                                <input type="text" name="referrer" class="form-control" placeholder="Tên người giới thiệu">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Số người</label>
                                <input type="number" name="pax" class="form-control" value="1" min="1">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Loại vé <span class="text-danger">*</span></label>
                                <select name="type" class="form-select" required>
                                    <option value="1 chiều">1 chiều</option>
                                    <option value="khứ hồi">khứ hồi</option>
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
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Nơi đi</label>
                                <input type="text" name="departure_location" class="form-control" placeholder="Hà Nội">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Nơi đến</label>
                                <input type="text" name="destination_location" class="form-control" placeholder="Nhật Bản">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Thời gian đi</label>
                                <input type="datetime-local" name="departure_time" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Người phụ trách</label>
                                <select name="user_id" class="form-select tomselect-user">
                                    <option value="">-- Chưa phân công --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Trạng thái</label>
                                <select name="status" class="form-select">
                                    <option value="Đang chờ xử lý">Đang chờ xử lý</option>
                                    <option value="Đã liên hệ">Đã liên hệ</option>
                                    <option value="Đã chốt">Đã chốt</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Liên hệ lại</label>
                                <input type="date" name="contact_date" class="form-control">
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
                            <button type="submit" class="btn text-white fw-bold" style="background-color: #4e73df;">Lưu khách hàng</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade" id="editTicketCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 650px;">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-header px-4 py-3 text-white" style="background-color: #4e73df;">
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-user-edit me-2"></i> Chỉnh sửa Khách Hàng Vé</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <form id="editTicketCustomerForm" action="#" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Đánh giá <span class="text-danger">*</span></label>
                                <select name="evaluation" id="edit_ticket_evaluation" class="form-select" required>
                                    <option value="">-- Chọn --</option>
                                    <option value="Data chất lượng">Data chất lượng</option>
                                    <option value="Data không chất lượng">Data không chất lượng</option>
                                    <option value="Data tiềm năng">Data tiềm năng</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Họ và Tên <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_ticket_name" class="form-control" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="edit_ticket_phone" class="form-control" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Người giới thiệu</label>
                                <input type="text" name="referrer" id="edit_ticket_referrer" class="form-control">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Số người</label>
                                <input type="number" name="pax" id="edit_ticket_pax" class="form-control" min="1">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Loại vé <span class="text-danger">*</span></label>
                                <select name="type" id="edit_ticket_type" class="form-select" required>
                                    <option value="1 chiều">1 chiều</option>
                                    <option value="khứ hồi">khứ hồi</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Phòng ban</label>
                                <select name="department_id" id="edit_ticket_department_id" class="form-select">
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
                                <input type="email" name="email" id="edit_ticket_email" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Giới tính</label>
                                <select name="gender" id="edit_ticket_gender" class="form-select">
                                    <option value="">-- Chọn --</option>
                                    <option value="Nam">Nam</option>
                                    <option value="Nữ">Nữ</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Nơi đi</label>
                                <input type="text" name="departure_location" id="edit_ticket_departure_location" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Nơi đến</label>
                                <input type="text" name="destination_location" id="edit_ticket_destination_location" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Thời gian đi</label>
                                <input type="datetime-local" name="departure_time" id="edit_ticket_departure_time" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Người phụ trách</label>
                                <select name="user_id" id="edit_ticket_user_id" class="form-select tomselect-user">
                                    <option value="">-- Chưa phân công --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Trạng thái</label>
                                <select name="status" id="edit_ticket_status" class="form-select">
                                    <option value="Đang chờ xử lý">Đang chờ xử lý</option>
                                    <option value="Đã liên hệ">Đã liên hệ</option>
                                    <option value="Đã chốt">Đã chốt</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Liên hệ lại</label>
                                <input type="date" name="contact_date" id="edit_ticket_contact_date" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Mô tả cuộc gọi</label>
                                <textarea name="call_description" id="edit_ticket_call_description" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Ghi chú chú ý</label>
                                <textarea name="note" id="edit_ticket_note" class="form-control" rows="2"></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn text-white fw-bold" style="background-color: #4e73df;">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Create Booking Modal (Xuất vé) --}}
    <div class="modal fade" id="createBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-header px-4 py-3 text-white" style="background-color: #10b981;">
                    <h5 class="modal-title fw-bold mb-0"><i class="fas fa-ticket-alt me-2"></i> Xuất vé (Booking)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <form action="{{ route('admin.travel-ticket.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Mã PNR <span class="text-danger">*</span></label>
                                <input type="text" name="pnr_code" class="form-control text-uppercase" required placeholder="VD: VN1234">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Hãng bay <span class="text-danger">*</span></label>
                                <select name="airline_code" class="form-select" required>
                                    @foreach (\App\Models\Booking::airlineNames() as $code => $name)
                                        <option value="{{ $code }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Tên khách hàng <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" id="booking_customer_name" class="form-control text-uppercase" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Hành trình <span class="text-danger">*</span></label>
                                <input type="text" name="itinerary" id="booking_itinerary" class="form-control text-uppercase" required placeholder="HAN - SGN">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Ngày bay <span class="text-danger">*</span></label>
                                <input type="date" name="flight_date" id="booking_flight_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Giá NET <span class="text-danger">*</span></label>
                                <input type="number" name="net_price" class="form-control" required min="0" value="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Giá bán <span class="text-danger">*</span></label>
                                <input type="number" name="selling_price" class="form-control" required min="0" value="0">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Người bán</label>
                                <input type="text" name="seller_name" id="booking_seller_name" class="form-control" value="{{ auth()->user()->name }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Nội địa/Quốc tế</label>
                                <select name="ticket_type" class="form-select">
                                    <option value="domestic">Nội địa</option>
                                    <option value="international">Quốc tế</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Chiều bay</label>
                                <select name="trip_type" id="booking_trip_type" class="form-select">
                                    <option value="1">1 chiều</option>
                                    <option value="2">Khứ hồi</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold small">Quỹ vé</label>
                                <select name="ticket_fund_id" class="form-select">
                                    <option value="">-- Không chọn quỹ --</option>
                                    @foreach($ticketFunds ?? [] as $fund)
                                        <option value="{{ $fund->id }}">{{ $fund->name }} (Dư: {{ number_format($fund->balance) }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Ghi chú</label>
                            <textarea name="note" id="booking_note" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn text-white fw-bold" style="background-color: #10b981;">Lưu & Xuất vé</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.status-select').forEach(select => {
                select.addEventListener('change', function() {
                    const id = this.getAttribute('data-id');
                    const status = this.value;
                    const url = `{{ url('admin/ticket-customers') }}/${id}/status`;
                    
                    if(status === 'Đang chờ xử lý') {
                        this.style.backgroundColor = '#fef3c7';
                        this.style.color = '#b45309';
                    } else if(status === 'Đã chốt') {
                        this.style.backgroundColor = '#dcfce7';
                        this.style.color = '#15803d';
                    } else {
                        // Đã liên hệ
                        this.style.backgroundColor = '#e0f2fe';
                        this.style.color = '#0369a1';
                    }

                    fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ status: status })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                icon: 'success',
                                title: data.message
                            });
                            
                            if (status === 'Đã chốt') {
                                const tr = this.closest('tr');
                                const editBtn = tr.querySelector('[data-bs-target="#editTicketCustomerModal"]');
                                if (editBtn) {
                                    const customerData = JSON.parse(editBtn.getAttribute('data-customer'));
                                    
                                    document.getElementById('booking_customer_name').value = customerData.name || '';
                                    
                                    let departure = customerData.departure_location || '';
                                    let destination = customerData.destination_location || '';
                                    let itinerary = '';
                                    if (departure && destination) {
                                        itinerary = departure + ' - ' + destination;
                                    } else {
                                        itinerary = departure || destination;
                                    }
                                    document.getElementById('booking_itinerary').value = itinerary;
                                    
                                    if (customerData.departure_time) {
                                        document.getElementById('booking_flight_date').value = customerData.departure_time.substring(0, 10);
                                    } else {
                                        document.getElementById('booking_flight_date').value = '';
                                    }
                                    
                                    if (customerData.type === 'khứ hồi') {
                                        document.getElementById('booking_trip_type').value = '2';
                                    } else {
                                        document.getElementById('booking_trip_type').value = '1';
                                    }
                                    
                                    if (customerData.note) {
                                        document.getElementById('booking_note').value = customerData.note;
                                    } else {
                                        document.getElementById('booking_note').value = '';
                                    }
                                    
                                    let bookingModal = new bootstrap.Modal(document.getElementById('createBookingModal'));
                                    bookingModal.show();
                                }
                            }
                        } else {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                icon: 'error',
                                title: 'Có lỗi xảy ra, vui lòng thử lại!'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            icon: 'error',
                            title: 'Có lỗi xảy ra, vui lòng thử lại!'
                        });
                    });
                });
            });
        });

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
            
            document.getElementById('edit_ticket_name').value = customer.name || '';
            document.getElementById('edit_ticket_phone').value = customer.phone || '';
            document.getElementById('edit_ticket_referrer').value = customer.referrer || '';
            document.getElementById('edit_ticket_pax').value = customer.pax || '1';
            document.getElementById('edit_ticket_type').value = customer.type || '1 chiều';
            document.getElementById('edit_ticket_email').value = customer.email || '';
            document.getElementById('edit_ticket_gender').value = customer.gender || '';
            document.getElementById('edit_ticket_department_id').value = customer.department_id || '';
            if (document.getElementById('edit_ticket_user_id').tomselect) {
                document.getElementById('edit_ticket_user_id').tomselect.setValue(customer.user_id || '');
            } else {
                document.getElementById('edit_ticket_user_id').value = customer.user_id || '';
            }
            document.getElementById('edit_ticket_status').value = customer.status || 'Đang chờ xử lý';
            document.getElementById('edit_ticket_departure_location').value = customer.departure_location || '';
            document.getElementById('edit_ticket_destination_location').value = customer.destination_location || '';
            document.getElementById('edit_ticket_evaluation').value = customer.evaluation || '';
            document.getElementById('edit_ticket_call_description').value = customer.call_description || '';
            document.getElementById('edit_ticket_note').value = customer.note || '';
            
            if (customer.departure_time) {
                let dt = customer.departure_time.replace(' ', 'T').substring(0, 16);
                document.getElementById('edit_ticket_departure_time').value = dt;
            } else {
                document.getElementById('edit_ticket_departure_time').value = '';
            }

            if (customer.contact_date) {
                document.getElementById('edit_ticket_contact_date').value = customer.contact_date.substring(0, 10);
            } else {
                document.getElementById('edit_ticket_contact_date').value = '';
            }

            document.getElementById('editTicketCustomerForm').action = action;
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
