<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-chalkboard-teacher me-2 bg-white bg-opacity-25 rounded-circle p-2"
                    style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Trường Hợp Giảng Dạy
            </h6>
        </div>
    </div>

    <div class="card-body p-4">
        <div class="alert alert-info border-0 rounded-3 small">
            <i class="fas fa-info-circle me-1"></i> Những chức vụ được bật <strong>Giảng Dạy</strong> sẽ có thêm khả năng
            chọn <span class="badge bg-success">Chấm công giảng dạy</span> trong màn hình Check-in. Nếu chấm công giảng
            dạy vào buổi đêm (sau 18:00), máy chấm công sẽ tự động nhân đôi thời gian làm việc để quy đổi ra công chuẩn.
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-modern mb-0">
                <thead>
                    <tr style="white-space: nowrap;">
                        <th class="ps-4">Chức vụ (Vai trò)</th>
                        <th>Trạng thái Giảng Dạy</th>
                        <th class="text-center pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                {{ $role->display_name ?? $role->name }}
                            </td>
                            <td>
                                @if ($role->is_teaching)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2"><i
                                            class="fas fa-chalkboard-teacher me-1"></i> Có giảng dạy</span>
                                @else
                                    <span
                                        class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2"><i
                                            class="fas fa-times-circle me-1"></i> Không</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <form action="{{ route('admin.work-shifts.roles.teaching', $role->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    @if ($role->is_teaching)
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold"
                                            title="Tắt tính năng giảng dạy">
                                            Hủy bỏ
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm"
                                            title="Kích hoạt tính năng giảng dạy">
                                            Kích hoạt
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="bg-light rounded-circle p-4 mb-3">
                                        <i class="fas fa-user-times fa-3x text-secondary opacity-50"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold">Không tìm thấy chức vụ nào.</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
