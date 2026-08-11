<!-- Tom-Select CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

@include('admin.orders-management.modal.order-management-modal')

{{-- Bulk Action Form --}}
<form id="bulk-action-form" action="{{ route('admin.orders.bulk-delete', request()->all()) }}" method="POST" class="d-none">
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
                @can('delete_orders')
                <button type="button" onclick="bulkDeleteSelected()" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold shadow-sm me-1" title="Xóa các mục đã chọn">
                    <i class="fas fa-trash-alt me-1"></i> Xóa đã chọn
                </button>
                @endcan
            </div>
        </div>
    </div>
</div>

<div class="tech-card h-100" x-data>
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fa-solid fa-file-invoice me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Danh sách Đơn hàng tuyển dụng
            </h6>

            <form method="GET" action="{{ route('admin.orders.index') }}"
                class="d-flex align-items-center flex-wrap gap-2">
                
                {{-- Market Filter --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Thị trường</small>
                    <select name="search_market"
                        class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                        style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        <option value="all" {{ request('search_market') == 'all' ? 'selected' : '' }}>Tất cả</option>
                        <option value="Hàn" {{ request('search_market') == 'Hàn' ? 'selected' : '' }}>Hàn Quốc</option>
                        <option value="Đài" {{ request('search_market') == 'Đài' ? 'selected' : '' }}>Đài Loan</option>
                        <option value="Nhật" {{ request('search_market') == 'Nhật' ? 'selected' : '' }}>Nhật Bản</option>
                        <option value="Đức" {{ request('search_market') == 'Đức' ? 'selected' : '' }}>Đức</option>
                    </select>
                </div>

                {{-- Type Filter --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Loại đơn</small>
                    <select name="search_type"
                        class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                        style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        <option value="all" {{ request('search_type') == 'all' ? 'selected' : '' }}>Tất cả</option>
                        <option value="Kỹ sư" {{ request('search_type') == 'Kỹ sư' ? 'selected' : '' }}>Kỹ sư</option>
                        <option value="XKLD" {{ request('search_type') == 'XKLD' ? 'selected' : '' }}>XKLD</option>
                        <option value="tokutei" {{ request('search_type') == 'tokutei' ? 'selected' : '' }}>Tokutei</option>
                        <option value="kỹ sư e71" {{ request('search_type') == 'kỹ sư e71' ? 'selected' : '' }}>Kỹ sư E7-1</option>
                        <option value="thợ điện e73" {{ request('search_type') == 'thợ điện e73' ? 'selected' : '' }}>Thợ điện E7-3</option>
                        <option value="thợ hàn e73" {{ request('search_type') == 'thợ hàn e73' ? 'selected' : '' }}>Thợ hàn E7-3</option>
                        <option value="thợ sơn e73" {{ request('search_type') == 'thợ sơn e73' ? 'selected' : '' }}>Thợ sơn E7-3</option>
                        <option value="18B" {{ request('search_type') == '18B' ? 'selected' : '' }}>18B</option>
                        <option value="Thời vụ" {{ request('search_type') == 'Thời vụ' ? 'selected' : '' }}>Thời vụ</option>
                    </select>
                </div>

                {{-- Status Filter --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Trạng thái</small>
                    <select name="search_status"
                        class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                        style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        <option value="all" {{ request('search_status') == 'all' ? 'selected' : '' }}>Tất cả</option>
                        <option value="recruiting" {{ request('search_status') == 'recruiting' ? 'selected' : '' }}>Đang Tuyển</option>
                        <option value="closed" {{ request('search_status') == 'closed' ? 'selected' : '' }}>Đã Đóng</option>
                    </select>
                </div>

                {{-- Per Page --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                    <select name="per_page_order"
                        class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4"
                        style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        <option value="20" {{ request('per_page_order') == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page_order') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page_order') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                {{-- Search Input --}}
                <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"
                            style="z-index: 5;"></i>
                        <input type="text" name="search_order"
                            class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2"
                            placeholder="Tìm mã đơn, tên đơn..." value="{{ request('search_order') }}">
                    </div>
                </div>
                @can('create_orders')
                    <a href="javascript:void(0)"
                        class="btn btn-light rounded-pill px-3 shadow-sm fw-bold ms-2 text-primary"
                        data-bs-toggle="modal" data-bs-target="#createOrderModal">
                        <i class="fas fa-plus me-1"></i> Tạo đơn mới
                    </a>
                @endcan
            </form>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 40px;">
                            <div class="form-check custom-checkbox">
                                <input type="checkbox" class="form-check-input" id="select-all">
                            </div>
                        </th>
                        <th style="width: 80px;">Hình ảnh</th>
                        <x-admin.table-header style="min-width:120px;" key="order_code" label="Mã đơn" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header style="min-width:120px;" key="status" label="Trạng thái" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header style="min-width:180px;" key="name" label="Tên đơn hàng" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header style="min-width:100px;" key="gender" label="Giới tính" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header style="min-width:180px;" key="order_type" label="Loại đơn & Thị trường" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header style="min-width:100px;" key="quantity" label="Chỉ tiêu" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <x-admin.table-header style="min-width:150px;" key="amount" label="Chi phí đơn" :sortColumn="$sortColumn" :sortOrder="$sortOrder" />
                        <th style="min-width:100px;">Ứng viên</th>
                        <th style="min-width:250px;">Danh sách ứng viên</th>
                        <th class="text-end pe-4" style="min-width:150px;">Tác vụ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders ?? [] as $order)
                        <tr>
                            <td class="ps-4">
                                <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input item-checkbox" value="{{ $order->id }}">
                                </div>
                            </td>
                            <td>
                                @if($order->images && count($order->images) > 0)
                                    <div class="position-relative d-inline-block">
                                        <img src="{{ asset('storage/' . $order->images[0]) }}" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://placehold.co/100x100?text=Order'">
                                        @if(count($order->images) > 1)
                                            <span class="position-absolute bottom-0 end-0 bg-dark bg-opacity-75 text-white rounded px-1 fw-bold" style="font-size: 0.65rem; z-index: 2;">+{{ count($order->images) - 1 }}</span>
                                        @endif
                                    </div>
                                @elseif($order->image)
                                    <img src="{{ asset('storage/' . $order->image) }}" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://placehold.co/100x100?text=Order'">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                        <i class="far fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark">{{ $order->order_code }}</span>
                                <div class="small text-muted">{{ $order->created_at->format('d/m/Y') }}</div>
                            </td>
                            <td>
                                @if($order->status == 'recruiting')
                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 fw-bold">Đang Tuyển</span>
                                @else
                                    <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2 fw-bold">Đã Đóng</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-primary">{{ $order->name ?? '---' }}</span>
                            </td>
                            <td>
                                <span class="text-dark fw-semibold">{{ $order->gender ?? '---' }}</span>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $order->order_type ?? '---' }} {{ $order->market ?? '' }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-dark">{{ $order->quantity }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    @if($order->currency === 'USD')
                                        ${{ number_format($order->amount, 0) }}
                                    @elseif($order->currency === 'EUR')
                                        €{{ number_format($order->amount, 0) }}
                                    @else
                                        {{ number_format($order->amount, 0) }}đ
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary rounded-pill px-2 py-1">{{ $order->candidates->count() }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1" style="max-width: 250px;">
                                    @forelse($order->candidates as $candidate)
                                        @php
                                            $cStatus = $candidate->pivot->status ?? 'pending';
                                            $statusClass = 'bg-secondary text-white';
                                            $statusLabel = 'Chờ PV';
                                            if ($cStatus === 'passed') {
                                                $statusClass = 'bg-success text-white';
                                                $statusLabel = 'Đỗ PV';
                                            } elseif ($cStatus === 'failed') {
                                                $statusClass = 'bg-danger text-white';
                                                $statusLabel = 'Trượt PV';
                                            } elseif ($cStatus === 'reserve') {
                                                $statusClass = 'bg-warning text-dark';
                                                $statusLabel = 'Dự bị';
                                            }
                                        @endphp
                                        <a href="{{ route('admin.processing.show', $candidate) }}" class="badge bg-light text-dark border text-decoration-none fw-semibold shadow-sm p-1.5 d-inline-flex align-items-center gap-1.5" title="Xem chi tiết hồ sơ ({{ $statusLabel }})">
                                            <span>{{ $candidate->full_name }}</span>
                                            <span class="badge {{ $statusClass }} py-0.5 px-1" style="font-size: 0.65rem;">{{ $statusLabel }}</span>
                                        </a>
                                    @empty
                                        <span class="small text-muted italic">Chưa có ứng viên</span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end align-items-center gap-1">
                                    <button class="btn btn-sm btn-outline-primary rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px;"
                                        title="Quản lý chi tiết"
                                        @click="$dispatch('open-order-detail', { id: {{ $order->id }} })">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @can('update_orders')
                                    <button class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px;" data-bs-toggle="modal"
                                        data-bs-target="#editOrderModal{{ $order->id }}"
                                        title="Chỉnh sửa đơn hàng">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @endcan
                                    @can('delete_orders')
                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline-block" id="delete-order-form-{{ $order->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;" title="Xóa đơn hàng"
                                            onclick="confirmDeleteOrder({{ $order->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="bg-light rounded-circle p-4 mb-3">
                                        <i class="fas fa-file-alt fa-3x text-secondary opacity-50"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold">Chưa có đơn hàng nào</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($orders) && method_exists($orders, 'links'))
            <div class="px-4 py-3 border-top bg-light text-end">
                {{ $orders->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal Thêm Đơn Hàng Mới -->
<div class="modal fade" id="createOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header border-bottom-0 px-4 py-3"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                <h5 class="modal-title fw-bold text-white mb-0"><i class="fas fa-plus me-2"></i>Tạo Đơn Hàng Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="createOrderForm" action="{{ route('admin.orders.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">Mã đơn hàng <span class="text-danger">*</span></label>
                                    <input type="text" name="order_code" class="form-control rounded-3" placeholder="Ví dụ: ORD-26-001" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold text-muted">Tên đơn hàng <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control rounded-3" placeholder="Ví dụ: Đơn hàng cơm hộp Tokyo" required>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Thị trường <span class="text-danger">*</span></label>
                                    <select name="market" class="form-select rounded-3" required>
                                        <option value="">-- Chọn thị trường --</option>
                                        <option value="Hàn">Hàn Quốc</option>
                                        <option value="Đài">Đài Loan</option>
                                        <option value="Nhật">Nhật Bản</option>
                                        <option value="Đức">Đức</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Loại đơn <span class="text-danger">*</span></label>
                                    <select name="order_type" class="form-select rounded-3" required>
                                        <option value="">-- Chọn loại đơn --</option>
                                        <option value="Kỹ sư">Kỹ sư</option>
                                        <option value="XKLD">XKLD</option>
                                        <option value="tokutei">Tokutei</option>
                                        <option value="kỹ sư e71">Kỹ sư E7-1</option>
                                        <option value="thợ điện e73">Thợ điện E7-3</option>
                                        <option value="thợ hàn e73">Thợ hàn E7-3</option>
                                        <option value="thợ sơn e73">Thợ sơn E7-3</option>
                                        <option value="18B">18B</option>
                                        <option value="Thời vụ">Thời vụ</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold text-muted">Chi phí đơn hàng <span class="text-danger">*</span></label>
                                    <input type="number" name="amount" class="form-control rounded-3" min="0" value="0" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">Đơn vị tệ <span class="text-danger">*</span></label>
                                    <select name="currency" class="form-select rounded-3" required>
                                        <option value="VND" selected>VND (đ)</option>
                                        <option value="USD">USD ($)</option>
                                        <option value="EUR">EUR (€)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Hình ảnh đơn hàng (Nhiều ảnh)</label>
                                <input type="file" name="images[]" class="form-control rounded-3" accept="image/*" multiple>
                                <small class="text-muted italic" style="font-size: 0.75rem;">Có thể chọn nhiều ảnh cùng lúc</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Số lượng chỉ tiêu <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control rounded-3" min="0" value="1" required>
                            </div>
                        </div>

                        <!-- Section: Chi tiết công việc & Chế độ đãi ngộ -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fas fa-briefcase me-2"></i>Chi tiết công việc & Chế độ đãi ngộ</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Địa điểm làm việc</label>
                            <input type="text" name="work_location" class="form-control rounded-3" placeholder="Ví dụ: Tokyo - Kanagawa">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Số lượng thi tuyển</label>
                            <input type="number" name="exam_quantity" class="form-control rounded-3" min="0" placeholder="Số lượng thi tuyển">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Nội dung công việc cụ thể</label>
                            <textarea name="job_description" class="form-control rounded-3" rows="3" placeholder="Lắp dây cho tủ điện và các sản phẩm khác..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Chế độ đãi ngộ / Lương</label>
                            <textarea name="salary_benefits" class="form-control rounded-3" rows="3" placeholder="- Lương cơ bản 190,000 yên/tháng&#10;- Nhà ở hỗ trợ 3 man/tháng..."></textarea>
                        </div>

                        <!-- Section: Điều kiện tuyển dụng -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fas fa-clipboard-list me-2"></i>Điều kiện tuyển dụng</h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Yêu cầu giới tính</label>
                            <select name="gender" class="form-select rounded-3">
                                <option value="">-- Chọn giới tính --</option>
                                <option value="Nam">Nam</option>
                                <option value="Nữ">Nữ</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Yêu cầu độ tuổi</label>
                            <input type="text" name="age_requirement" class="form-control rounded-3" placeholder="Ví dụ: Dưới 32 tuổi">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Chiều cao cân nặng</label>
                            <input type="text" name="height_weight" class="form-control rounded-3" placeholder="Ví dụ: 160cm, 50kg">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Yêu cầu thị lực</label>
                            <input type="text" name="eyesight" class="form-control rounded-3" placeholder="Ví dụ: Tốt">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Tình trạng hôn nhân</label>
                            <input type="text" name="marital_status" class="form-control rounded-3" placeholder="Ví dụ: Không yêu cầu">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Trình độ học vấn</label>
                            <input type="text" name="education_level" class="form-control rounded-3" placeholder="Ví dụ: Tốt nghiệp CĐ, ĐH chuyên ngành cơ khí...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Yêu cầu tiếng Nhật</label>
                            <textarea name="japanese_level" class="form-control rounded-3" rows="3" placeholder="Ví dụ: Jiko giới thiệu bản thân..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Yêu cầu kinh nghiệm</label>
                            <textarea name="experience_requirement" class="form-control rounded-3" rows="3" placeholder="Ví dụ: Ưu tiên ứng viên có kinh nghiệm..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small">Các yêu cầu khác</label>
                            <textarea name="other_requirements" class="form-control rounded-3" rows="2" placeholder="Ví dụ: Không mắc các bệnh truyền nhiễm..."></textarea>
                        </div>

                        <!-- Section: Thông tin thi tuyển & Nhập cảnh -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fas fa-calendar-check me-2"></i>Thông tin thi tuyển & Nhập cảnh</h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Thời gian thi tuyển dự kiến</label>
                            <input type="text" name="exam_date" class="form-control rounded-3" placeholder="Ví dụ: Sau khi đủ form">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Hình thức thi tuyển</label>
                            <input type="text" name="exam_method" class="form-control rounded-3" placeholder="Ví dụ: Phỏng vấn trực tiếp">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Dự kiến nhập cảnh</label>
                            <input type="text" name="entry_date" class="form-control rounded-3" placeholder="Ví dụ: 4 - 6 tháng sau khi đỗ">
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Trạng thái tuyển dụng <span class="text-danger">*</span></label>
                                <select name="status" class="form-select rounded-3" required>
                                    <option value="recruiting">Đang Tuyển</option>
                                    <option value="closed">Đã Đóng</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Ghi chú</label>
                                <textarea name="note" class="form-control rounded-3" rows="3" placeholder="Ghi chú thêm về đơn hàng..."></textarea>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Danh sách ứng viên (từ Processing)</label>
                                <select name="candidate_ids[]" class="tom-select-candidates form-select" multiple>
                                    @foreach($processingStudents ?? [] as $student)
                                        <option value="{{ $student->id }}">
                                            {{ $student->full_name }} ({{ $student->student_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="fas fa-save me-1"></i> Lưu Đơn Hàng
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modals Chỉnh Sửa Đơn Hàng -->
@foreach ($orders ?? [] as $order)
<div class="modal fade" id="editOrderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header border-bottom-0 px-4 py-3"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                <h5 class="modal-title fw-bold text-white mb-0"><i class="fas fa-edit me-2"></i>Chỉnh Sửa Đơn Hàng: {{ $order->order_code }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">Mã đơn hàng <span class="text-danger">*</span></label>
                                    <input type="text" name="order_code" class="form-control rounded-3" value="{{ $order->order_code }}" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold text-muted">Tên đơn hàng <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control rounded-3" value="{{ $order->name }}" required>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Thị trường <span class="text-danger">*</span></label>
                                    <select name="market" class="form-select rounded-3" required>
                                        <option value="Hàn" {{ $order->market == 'Hàn' ? 'selected' : '' }}>Hàn Quốc</option>
                                        <option value="Đài" {{ $order->market == 'Đài' ? 'selected' : '' }}>Đài Loan</option>
                                        <option value="Nhật" {{ $order->market == 'Nhật' ? 'selected' : '' }}>Nhật Bản</option>
                                        <option value="Đức" {{ $order->market == 'Đức' ? 'selected' : '' }}>Đức</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Loại đơn <span class="text-danger">*</span></label>
                                    <select name="order_type" class="form-select rounded-3" required>
                                        <option value="Kỹ sư" {{ $order->order_type == 'Kỹ sư' ? 'selected' : '' }}>Kỹ sư</option>
                                        <option value="XKLD" {{ $order->order_type == 'XKLD' ? 'selected' : '' }}>XKLD</option>
                                        <option value="tokutei" {{ $order->order_type == 'tokutei' ? 'selected' : '' }}>Tokutei</option>
                                        <option value="kỹ sư e71" {{ $order->order_type == 'kỹ sư e71' ? 'selected' : '' }}>Kỹ sư E7-1</option>
                                        <option value="thợ điện e73" {{ $order->order_type == 'thợ điện e73' ? 'selected' : '' }}>Thợ điện E7-3</option>
                                        <option value="thợ hàn e73" {{ $order->order_type == 'thợ hàn e73' ? 'selected' : '' }}>Thợ hàn E7-3</option>
                                        <option value="thợ sơn e73" {{ $order->order_type == 'thợ sơn e73' ? 'selected' : '' }}>Thợ sơn E7-3</option>
                                        <option value="18B" {{ $order->order_type == '18B' ? 'selected' : '' }}>18B</option>
                                        <option value="Thời vụ" {{ $order->order_type == 'Thời vụ' ? 'selected' : '' }}>Thời vụ</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold text-muted">Chi phí đơn hàng <span class="text-danger">*</span></label>
                                    <input type="number" name="amount" class="form-control rounded-3" min="0" value="{{ $order->amount }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">Đơn vị tệ <span class="text-danger">*</span></label>
                                    <select name="currency" class="form-select rounded-3" required>
                                        <option value="VND" {{ $order->currency == 'VND' ? 'selected' : '' }}>VND (đ)</option>
                                        <option value="USD" {{ $order->currency == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                        <option value="EUR" {{ $order->currency == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Tải thêm hình ảnh mới</label>
                                <input type="file" name="images[]" class="form-control rounded-3" accept="image/*" multiple>
                                <small class="text-muted italic d-block mb-2" style="font-size: 0.75rem;">Chọn nhiều ảnh mới</small>
                                @if($order->images && count($order->images) > 0)
                                    <div class="mt-2">
                                        <label class="form-label small fw-bold text-muted d-block" style="font-size: 0.75rem;">Ảnh hiện tại (Giữ ảnh muốn dùng):</label>
                                        <div class="row g-1">
                                            @foreach($order->images as $img)
                                                <div class="col-6 mb-2 text-center">
                                                    <img src="{{ asset('storage/' . $img) }}" class="img-thumbnail rounded" style="height: 50px; width: 100%; object-fit: cover;">
                                                    <div class="form-check custom-checkbox d-flex justify-content-center mt-1">
                                                        <input type="checkbox" name="retained_images[]" value="{{ $img }}" class="form-check-input" checked id="retain_img_{{ md5($img) }}">
                                                        <label class="form-check-label small text-muted ms-1" style="font-size: 0.7rem;" for="retain_img_{{ md5($img) }}">Giữ</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @elseif($order->image)
                                    <div class="mt-2 text-center">
                                        <img src="{{ asset('storage/' . $order->image) }}" class="img-thumbnail rounded" style="height: 50px; width: 100%; object-fit: cover;">
                                        <input type="hidden" name="retained_images[]" value="{{ $order->image }}">
                                    </div>
                                @endif
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Số lượng chỉ tiêu <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control rounded-3" min="0" value="{{ $order->quantity }}" required>
                            </div>
                        </div>

                        <!-- Section: Chi tiết công việc & Chế độ đãi ngộ -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fas fa-briefcase me-2"></i>Chi tiết công việc & Chế độ đãi ngộ</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Địa điểm làm việc</label>
                            <input type="text" name="work_location" class="form-control rounded-3" value="{{ $order->work_location }}" placeholder="Ví dụ: Tokyo - Kanagawa">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Số lượng thi tuyển</label>
                            <input type="number" name="exam_quantity" class="form-control rounded-3" min="0" value="{{ $order->exam_quantity }}" placeholder="Số lượng thi tuyển">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Nội dung công việc cụ thể</label>
                            <textarea name="job_description" class="form-control rounded-3" rows="3" placeholder="Lắp dây cho tủ điện và các sản phẩm khác...">{{ $order->job_description }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Chế độ đãi ngộ / Lương</label>
                            <textarea name="salary_benefits" class="form-control rounded-3" rows="3" placeholder="- Lương cơ bản 190,000 yên/tháng&#10;- Nhà ở hỗ trợ 3 man/tháng...">{{ $order->salary_benefits }}</textarea>
                        </div>

                        <!-- Section: Điều kiện tuyển dụng -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fas fa-clipboard-list me-2"></i>Điều kiện tuyển dụng</h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Yêu cầu giới tính</label>
                            <select name="gender" class="form-select rounded-3">
                                <option value="">-- Chọn giới tính --</option>
                                <option value="Nam" {{ $order->gender == 'Nam' ? 'selected' : '' }}>Nam</option>
                                <option value="Nữ" {{ $order->gender == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Yêu cầu độ tuổi</label>
                            <input type="text" name="age_requirement" class="form-control rounded-3" value="{{ $order->age_requirement }}" placeholder="Ví dụ: Dưới 32 tuổi">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Chiều cao cân nặng</label>
                            <input type="text" name="height_weight" class="form-control rounded-3" value="{{ $order->height_weight }}" placeholder="Ví dụ: 160cm, 50kg">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Yêu cầu thị lực</label>
                            <input type="text" name="eyesight" class="form-control rounded-3" value="{{ $order->eyesight }}" placeholder="Ví dụ: Tốt">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Tình trạng hôn nhân</label>
                            <input type="text" name="marital_status" class="form-control rounded-3" value="{{ $order->marital_status }}" placeholder="Ví dụ: Không yêu cầu">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Trình độ học vấn</label>
                            <input type="text" name="education_level" class="form-control rounded-3" value="{{ $order->education_level }}" placeholder="Ví dụ: Tốt nghiệp CĐ, ĐH chuyên ngành cơ khí...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Yêu cầu tiếng Nhật</label>
                            <textarea name="japanese_level" class="form-control rounded-3" rows="3" placeholder="Ví dụ: Jiko giới thiệu bản thân...">{{ $order->japanese_level }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Yêu cầu kinh nghiệm</label>
                            <textarea name="experience_requirement" class="form-control rounded-3" rows="3" placeholder="Ví dụ: Ưu tiên ứng viên có kinh nghiệm...">{{ $order->experience_requirement }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small">Các yêu cầu khác</label>
                            <textarea name="other_requirements" class="form-control rounded-3" rows="2" placeholder="Ví dụ: Không mắc các bệnh truyền nhiễm...">{{ $order->other_requirements }}</textarea>
                        </div>

                        <!-- Section: Thông tin thi tuyển & Nhập cảnh -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mb-3"><i class="fas fa-calendar-check me-2"></i>Thông tin thi tuyển & Nhập cảnh</h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Thời gian thi tuyển dự kiến</label>
                            <input type="text" name="exam_date" class="form-control rounded-3" value="{{ $order->exam_date }}" placeholder="Ví dụ: Sau khi đủ form">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Hình thức thi tuyển</label>
                            <input type="text" name="exam_method" class="form-control rounded-3" value="{{ $order->exam_method }}" placeholder="Ví dụ: Phỏng vấn trực tiếp">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-muted small">Dự kiến nhập cảnh</label>
                            <input type="text" name="entry_date" class="form-control rounded-3" value="{{ $order->entry_date }}" placeholder="Ví dụ: 4 - 6 tháng sau khi đỗ">
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Trạng thái tuyển dụng <span class="text-danger">*</span></label>
                                <select name="status" class="form-select rounded-3" required>
                                    <option value="recruiting" {{ $order->status == 'recruiting' ? 'selected' : '' }}>Đang Tuyển</option>
                                    <option value="closed" {{ $order->status == 'closed' ? 'selected' : '' }}>Đã Đóng</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Ghi chú</label>
                                <textarea name="note" class="form-control rounded-3" rows="3" placeholder="Ghi chú thêm về đơn hàng...">{{ $order->note }}</textarea>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Danh sách ứng viên (từ Processing)</label>
                                <select name="candidate_ids[]" class="tom-select-candidates form-select" multiple>
                                    @php
                                        $selectedCandidateIds = $order->candidates->pluck('id')->toArray();
                                    @endphp
                                    @foreach($processingStudents ?? [] as $student)
                                        <option value="{{ $student->id }}" {{ in_array($student->id, $selectedCandidateIds) ? 'selected' : '' }}>
                                            {{ $student->full_name }} ({{ $student->student_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @if($order->candidates->count() > 0)
                            <div class="col-12 mt-2">
                                <label class="form-label small fw-bold text-muted d-block">Trạng thái phỏng vấn của ứng viên hiện tại:</label>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle">
                                        <thead class="table-light">
                                            <tr style="font-size: 0.75rem;">
                                                <th class="ps-2 py-2">Ứng viên</th>
                                                <th class="py-2" style="width: 200px;">Trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->candidates as $cand)
                                                <tr>
                                                    <td class="small fw-bold ps-2">{{ $cand->full_name }} ({{ $cand->student_code }})</td>
                                                    <td>
                                                        <select name="candidate_statuses[{{ $cand->id }}]" class="form-select form-select-sm border-0 rounded-3">
                                                            <option value="pending" {{ $cand->pivot->status == 'pending' ? 'selected' : '' }}>Chờ phỏng vấn</option>
                                                            <option value="passed" {{ $cand->pivot->status == 'passed' ? 'selected' : '' }}>Đỗ phỏng vấn</option>
                                                            <option value="failed" {{ $cand->pivot->status == 'failed' ? 'selected' : '' }}>Trượt phỏng vấn</option>
                                                            <option value="reserve" {{ $cand->pivot->status == 'reserve' ? 'selected' : '' }}>Dự bị</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="fas fa-save me-1"></i> Lưu Thay Đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize TomSelect for all candidate selectors
        document.querySelectorAll('.tom-select-candidates').forEach(function (el) {
            new TomSelect(el, {
                plugins: ['remove_button'],
                create: false,
                placeholder: 'Chọn ứng viên...',
                maxOptions: null
            });
        });
    });

    function confirmDeleteOrder(id) {
        Swal.fire({
            title: 'Xóa đơn hàng này?',
            text: "Hành động này không thể hoàn tác!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Đồng ý xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-order-form-' + id).submit();
            }
        });
    }
</script>
