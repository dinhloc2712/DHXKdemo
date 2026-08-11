@php
    $user = $user ?? null;
@endphp
<div class="tech-card">
    <div class="tech-header">
        <h5 class="m-0 fw-bold"><i class="fas fa-user-circle me-2"></i> Thông tin cá nhân</h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <!-- Avatar Section -->
            <div class="col-md-4 mb-4 text-center">
                <label class="form-label fw-bold small text-uppercase text-muted d-block mb-3">Ảnh đại diện</label>
                <div class="mb-3 d-flex justify-content-center">
                    @if (isset($user) && $user->avatar)
                        <img loading="lazy" src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar"
                            class="avatar-preview shadow-sm" id="avatarPreview"
                            style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;">
                    @else
                        <div class="avatar-placeholder d-flex align-items-center justify-content-center bg-primary text-white shadow-sm"
                            id="avatarPreview"
                            style="width: 120px; height: 120px; border-radius: 50%; font-size: 2.5rem; font-weight: bold; border: 3px solid #fff; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;">
                            @if (isset($user))
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @else
                                <i class="fas fa-user"></i>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="upload-area p-3 text-center border rounded-3 bg-light position-relative mx-auto"
                    id="drop-zone"
                    style="max-width: 200px; border: 2px dashed #cbd5e1 !important; cursor: pointer; transition: all 0.2s;">
                    <i class="fas fa-camera fa-2x text-secondary mb-2 opacity-50" id="upload-icon"></i>
                    <p class="mb-0 text-dark fw-bold small" id="upload-text">Nhấn để đổi ảnh</p>
                    <input type="file" name="avatar" class="form-control d-none" accept="image/*" id="avatarInput"
                        onchange="previewAvatar(this)">
                </div>

                <div class="form-text small mt-2">
                    <i class="fas fa-info-circle me-1"></i> JPG, PNG (Max 2MB)
                </div>
            </div>

            <!-- Info Section -->
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">
                            Họ tên <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="userNameInput" class="form-control modern-form-control"
                            value="{{ old('name', $user->name ?? '') }}" required placeholder="Nhập họ và tên đầy đủ">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" name="email" class="form-control modern-form-control"
                            value="{{ old('email', $user->email ?? '') }}" required placeholder="example@domain.com">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control modern-form-control"
                            value="{{ old('phone', $user->phone ?? '') }}" placeholder="0xxx xxx xxx">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Mã nhân viên</label>
                        <input type="text" name="code" class="form-control modern-form-control"
                            value="{{ old('code', $user->code ?? '') }}"
                            placeholder="Để trống hệ thống sẽ tự sinh (VD: IT001)">
                        <div class="form-text small"><i class="fas fa-info-circle me-1"></i>
                            @if (isset($user))
                                Xóa rỗng nếu muốn tạo lại mã mới theo Phòng ban.
                            @else
                                Nếu để trống và có chọn Phòng ban, hệ thống sẽ tự động tạo mã.
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Ngày sinh</label>
                        <input type="date" name="date_of_birth" class="form-control modern-form-control"
                            value="{{ old('date_of_birth', isset($user) && $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Bằng cấp</label>
                        <input type="text" name="degree" class="form-control modern-form-control"
                            value="{{ old('degree', $user->degree ?? '') }}" placeholder="VD: Cử nhân, Thạc sĩ...">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Chuyên ngành</label>
                        <input type="text" name="major" class="form-control modern-form-control"
                            value="{{ old('major', $user->major ?? '') }}"
                            placeholder="VD: Công nghệ thông tin, Quản trị kinh doanh...">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tech-card mt-4">
    <div class="tech-header" style="background: linear-gradient(135deg, #f6c23e 0%, #daa520 100%);">
        <h5 class="m-0 fw-bold"><i class="fas fa-lock me-2"></i> Bảo mật</h5>
    </div>
    <div class="card-body p-4">
        @if (isset($user))
            <div class="alert alert-info border-0"
                style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); border-left: 4px solid #2196f3 !important;">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Lưu ý:</strong> Để trống mật khẩu nếu không muốn thay đổi
            </div>
        @endif

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    Mật khẩu @if (!isset($user))
                        <span class="text-danger">*</span>
                    @endif
                </label>
                <input type="password" name="password" class="form-control modern-form-control"
                    @if (!isset($user)) required @endif placeholder="Nhập mật khẩu">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">
                    Xác nhận mật khẩu @if (!isset($user))
                        <span class="text-danger">*</span>
                    @endif
                </label>
                <input type="password" name="password_confirmation" class="form-control modern-form-control"
                    @if (!isset($user)) required @endif placeholder="Nhập lại mật khẩu">
            </div>
        </div>
    </div>
</div>

<div class="tech-card mt-4">
    <div class="tech-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
        <h5 class="m-0 fw-bold"><i class="fas fa-building me-2"></i> Thông tin công việc</h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Vai trò (Chức vụ)</label>
                <input type="text" class="form-control modern-form-control"
                    value="{{ isset($user) ? $user->role->display_name ?? 'N/A' : 'Mặc định: Customer / Employee' }}"
                    disabled>
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i>
                    @if (isset($user))
                        Bạn không thể sửa chức vụ tại đây.
                    @else
                        Bạn có thể thay đổi chức vụ sau khi tạo.
                    @endif
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Extension (Số máy lẻ)</label>
                <input type="text" name="extension" class="form-control modern-form-control"
                    value="{{ old('extension', $user->extension ?? '') }}"
                    placeholder="VD: 106, 107...">
                <div class="form-text">
                    <i class="fas fa-info-circle me-1"></i> Số máy lẻ để gọi điện qua hệ thống Worldfone PBX
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Chi nhánh</label>
                <select name="branch_id" id="branch_select"
                    class="form-select modern-form-control @error('branch_id') is-invalid @enderror">
                    <option value="">-- Chưa chọn chi nhánh --</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}"
                            {{ old('branch_id', $user->branch_id ?? '') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}</option>
                    @endforeach
                </select>
                @error('branch_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Phòng ban</label>
                <select name="department_id" id="dept_select"
                    class="form-select modern-form-control @error('department_id') is-invalid @enderror">
                    <option value="">-- Chưa chọn phòng ban --</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}"
                            {{ old('department_id', $user->department_id ?? '') == $dept->id ? 'selected' : '' }}
                            data-branch="{{ $dept->branch_id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Cấp trên (Người quản lý)</label>
                @php
                    $managersList = \App\Models\User::query();
                    if (isset($user) && $user) {
                        $managersList->where('id', '!=', $user->id);
                    }
                    $managersList = $managersList->orderBy('name')->get(['id', 'name']);
                @endphp
                <select name="user_id" id="user_id_select"
                    class="form-select modern-form-control @error('user_id') is-invalid @enderror">
                    <option value=""></option>
                    @foreach ($managersList as $u)
                        <option value="{{ $u->id }}"
                            {{ old('user_id', $user->user_id ?? '') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }}</option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold small text-uppercase text-muted">Địa chỉ liên hệ</label>
            <div class="row g-3">
                <div class="col-md-6">
                    <select name="province_id" id="province" class="form-select modern-form-control">
                        <option value="">-- Tỉnh/Thành phố --</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <select name="ward_id" id="ward" class="form-select modern-form-control" disabled>
                        <option value="">-- Phường/Xã (Quận/Huyện) --</option>
                    </select>
                </div>
                <div class="col-12 mt-2">
                    <input type="text" name="street_address" id="street"
                        class="form-control modern-form-control"
                        value="{{ old('street_address', $user->street_address ?? '') }}"
                        placeholder="Số nhà, tên đường cụ thể...">
                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="activeCheck" name="is_active" value="1"
                    {{ old('is_active', isset($user) ? $user->is_active : true) ? 'checked' : '' }}>
                <label class="form-check-label fw-bold" for="activeCheck">
                    <i class="fas fa-check-circle me-1 text-success"></i> Kích hoạt tài khoản
                </label>
            </div>
        </div>
    </div>
</div>

<div class="tech-card mt-4">
    <div class="tech-header" style="background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);">
        <h5 class="m-0 fw-bold"><i class="fas fa-briefcase me-2"></i> Thông tin Doanh nghiệp</h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Tên Doanh nghiệp / Công
                    ty</label>
                <input type="text" name="company_name" class="form-control modern-form-control"
                    value="{{ old('company_name', $user->company_name ?? '') }}"
                    placeholder="Nhập tên công ty (nếu có)">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Mã số thuế</label>
                <input type="text" name="tax_code" class="form-control modern-form-control"
                    value="{{ old('tax_code', $user->tax_code ?? '') }}" placeholder="Nhập mã số thuế">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Số tài khoản ngân hàng</label>
                <input type="text" name="bank_account" class="form-control modern-form-control"
                    value="{{ old('bank_account', $user->bank_account ?? '') }}" placeholder="Nhập số tài khoản">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Tên ngân hàng</label>
                <input type="text" name="bank_name" class="form-control modern-form-control"
                    value="{{ old('bank_name', $user->bank_name ?? '') }}"
                    placeholder="Ví dụ: Techcombank, Vietcombank...">
            </div>
        </div>
    </div>
</div>

{{-- === CẤU HÌNH KÝ SỐ VIETTEL MYSIGN === --}}
<div class="tech-card mt-4">
    <div class="tech-header" style="background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);">
        <h5 class="m-0 fw-bold text-white"><i class="fas fa-signature me-2"></i> Cấu hình chữ ký số Viettel MySign
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="alert alert-warning border-0"
            style="background: #fff3cd; border-left: 4px solid #f6c23e !important;">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Thông tin nội bộ:</strong> Vui lòng liên hệ bộ phận kỹ thuật để được cấp phép thông tin API Cổng
            ký số Viettel MySign (chỉ áp dụng nếu người dùng có quyền Ký duyệt).
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Client ID</label>
                <input type="text" name="mysign_client_id" class="form-control modern-form-control"
                    value="{{ old('mysign_client_id', $user->mysign_client_id ?? '') }}"
                    placeholder="Nhập Client ID">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted d-flex align-items-center gap-2">
                    Client Secret
                    @if (isset($user) && $user->mysign_client_secret)
                        <span class="badge bg-success-subtle text-success fw-normal"
                            style="font-size: 0.7rem; border: 1px solid #198754;">
                            <i class="fas fa-check-circle me-1"></i>Đã lưu
                        </span>
                    @endif
                </label>
                <input type="password" name="mysign_client_secret" class="form-control modern-form-control"
                    placeholder="{{ isset($user) && $user->mysign_client_secret ? '•••••••••••••••••• (để trống = không đổi)' : 'Nhập Client Secret' }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">User ID</label>
                <input type="text" name="mysign_user_id" class="form-control modern-form-control"
                    value="{{ old('mysign_user_id', $user->mysign_user_id ?? '') }}" placeholder="Nhập User ID">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Profile ID <span
                        class="text-muted fw-normal">(mặc định: adss:ras:profile:001)</span></label>
                <input type="text" name="mysign_profile_id" class="form-control modern-form-control"
                    value="{{ old('mysign_profile_id', $user->mysign_profile_id ?? '') }}"
                    placeholder="adss:ras:profile:001">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Credential ID <span
                        class="text-muted fw-normal">(tuỳ chọn)</span></label>
                <input type="text" name="mysign_credential_id" class="form-control modern-form-control"
                    value="{{ old('mysign_credential_id', $user->mysign_credential_id ?? '') }}"
                    placeholder="Nhập Credential ID nếu có">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Ảnh chữ ký <span
                        class="text-muted fw-normal">(Nền trong suốt, .png)</span></label>
                <div class="d-flex align-items-center gap-3">
                    @if (isset($user) && $user->mysign_signature_image)
                        <div class="bg-light border rounded p-2"
                            style="width: 100px; height: 60px; display:flex; align-items:center; justify-content:center;">
                            <img loading="lazy" src="{{ asset('storage/' . $user->mysign_signature_image) }}"
                                alt="Chữ ký MySign" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                    @endif
                    <input type="file" name="mysign_signature_image"
                        class="form-control modern-form-control flex-grow-1" accept="image/png, image/jpeg">
                </div>
                <div class="form-text small mt-1">
                    <i class="fas fa-info-circle me-1"></i> Ảnh được đính vào tài liệu PDF khi ký số.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== HR & HỢP ĐỒNG ===== --}}
<div class="tech-card mt-4">
    <div class="tech-header" style="background: linear-gradient(135deg, #6f42c1 0%, #4a1f8a 100%);">
        <h5 class="m-0 fw-bold"><i class="fas fa-id-card me-2"></i> Nhân sự & Hợp đồng</h5>
    </div>
    <div class="card-body p-4">

        {{-- Row 1: CCCD / Ngày cấp --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Số CCCD</label>
                <input type="text" name="cccd_number" class="form-control modern-form-control"
                    value="{{ old('cccd_number', $user->cccd_number ?? '') }}" placeholder="012 345 678 901">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Ngày cấp CCCD</label>
                <input type="date" name="cccd_issued_date" class="form-control modern-form-control"
                    value="{{ old('cccd_issued_date', isset($user) && $user->cccd_issued_date ? $user->cccd_issued_date->format('Y-m-d') : '') }}">
            </div>
        </div>

        {{-- Row 2: Ngày vào công ty / Ngày nghỉ việc / Tình trạng / Loại HĐ --}}
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Ngày vào công ty</label>
                <input type="date" name="joined_date" class="form-control modern-form-control"
                    value="{{ old('joined_date', isset($user) && $user->joined_date ? $user->joined_date->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Ngày nghỉ việc</label>
                <input type="date" name="resignation_date" class="form-control modern-form-control"
                    value="{{ old('resignation_date', isset($user) && $user->resignation_date ? $user->resignation_date->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Tình trạng</label>
                <select name="employment_status" class="form-select modern-form-control">
                    <option value="đang làm"
                        {{ old('employment_status', $user->employment_status ?? '') == 'đang làm' ? 'selected' : '' }}>
                        đang làm</option>
                    <option value="nghỉ làm"
                        {{ old('employment_status', $user->employment_status ?? '') == 'nghỉ làm' ? 'selected' : '' }}>
                        nghỉ làm</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Loại hợp đồng</label>
                <input type="text" name="contract_type" class="form-control modern-form-control"
                    value="{{ old('contract_type', $user->contract_type ?? '') }}"
                    placeholder="VD: HĐ lần 1, Không xác định...">
            </div>
        </div>

        <hr class="my-3">
        <p class="fw-bold text-uppercase text-muted small mb-3"><i class="fas fa-calendar-alt me-1"></i> Thời hạn
            hợp đồng</p>

        @php
            $contractRows = [
                ['label' => 'Học việc', 'from' => 'intern_from', 'to' => 'intern_to'],
                ['label' => 'Thử việc', 'from' => 'probation_from', 'to' => 'probation_to'],
                [
                    'label' => 'HĐ lần 1',
                    'from' => 'contract1_from',
                    'to' => 'contract1_to',
                    'to_label' => 'Hạn (đến ngày)',
                ],
                [
                    'label' => 'HĐ lần 2',
                    'from' => 'contract2_from',
                    'to' => 'contract2_to',
                    'to_label' => 'Hạn (đến ngày)',
                ],
            ];
        @endphp

        @foreach ($contractRows as $cr)
            <div class="row align-items-center mb-2">
                <div class="col-md-2 text-muted small fw-bold">{{ $cr['label'] }}</div>
                <div class="col-md-5 mb-2">
                    <label class="form-label small text-muted mb-1">Từ ngày</label>
                    <input type="date" name="{{ $cr['from'] }}" class="form-control modern-form-control"
                        value="{{ old($cr['from'], isset($user) && $user->{$cr['from']} ? $user->{$cr['from']}->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-5 mb-2">
                    <label class="form-label small text-muted mb-1">{{ $cr['to_label'] ?? 'Đến ngày' }}</label>
                    <input type="date" name="{{ $cr['to'] }}" class="form-control modern-form-control"
                        value="{{ old($cr['to'], isset($user) && $user->{$cr['to']} ? $user->{$cr['to']}->format('Y-m-d') : '') }}">
                </div>
            </div>
        @endforeach

        {{-- HĐ không xác định --}}
        <div class="row align-items-center mb-2">
            <div class="col-md-2 text-muted small fw-bold" style="line-height:1.2;">HĐ không xác định TH</div>
            <div class="col-md-5 mb-2">
                <label class="form-label small text-muted mb-1">Từ ngày</label>
                <input type="date" name="contract_indefinite_from" class="form-control modern-form-control"
                    value="{{ old('contract_indefinite_from', isset($user) && $user->contract_indefinite_from ? $user->contract_indefinite_from->format('Y-m-d') : '') }}">
            </div>
        </div>

    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-tech-outline">
        <i class="fas fa-times me-1"></i> Hủy bỏ
    </a>
    <button type="submit" class="btn btn-tech-primary">
        <i class="fas fa-save me-1"></i> {{ isset($user) ? 'Cập nhật' : 'Lưu lại' }}
    </button>
</div>

@section('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        /* Avatar Styles */
        .avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e3e6f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .avatar-placeholder {
            width: 150px;
            height: 150px;
            border: 4px solid #e3e6f0;
            border-radius: 50%;
            background: linear-gradient(135deg, #858796 0%, #60616f 100%);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>
    <script>
        function initializeAddressPicker() {
            const provinceSelect = document.getElementById('province');
            const wardSelect = document.getElementById('ward');

            if (!provinceSelect || !wardSelect) return;

            const oldProvince = "{{ old('province_id', $user->province_id ?? '') }}";
            const oldWard = "{{ old('ward_id', $user->ward_id ?? '') }}";

            // Fetch Provinces
            fetch('https://esgoo.net/api-tinhthanh-new/1/0.htm')
                .then(response => response.json())
                .then(data => {
                    if (data.error === 0) {
                        data.data.forEach(item => {
                            const option = document.createElement('option');
                            // Use the full_name directly as the value so the DB saves the string
                            option.value = item.full_name;
                            // Store ID in a data attribute in case we need it for the next API call
                            option.dataset.id = item.id;
                            option.textContent = item.full_name;

                            // Check if the saved text matches the API full_name text
                            if (item.full_name === oldProvince || item.id == oldProvince) {
                                option.selected = true;
                                // Trigger change to load wards if province is selected
                                setTimeout(() => {
                                    loadWards(item.id, oldWard);
                                }, 100);
                            }
                            provinceSelect.appendChild(option);
                        });
                    }
                });

            // Function to load wards
            function loadWards(provinceId, selectedWard = null) {
                wardSelect.innerHTML = '<option value="">-- Phường/Xã (Quận/Huyện) --</option>';
                wardSelect.disabled = true;

                if (!provinceId) return;

                fetch(`https://esgoo.net/api-tinhthanh-new/2/${provinceId}.htm`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error === 0) {
                            wardSelect.disabled = false;
                            data.data.forEach(item => {
                                const option = document.createElement('option');
                                // Use the full_name directly as the value so the DB saves the string
                                option.value = item.full_name;
                                // Store ID in a data attribute
                                option.dataset.id = item.id;
                                option.textContent = item.full_name;

                                // Check if the saved text matches the API full_name text
                                if (selectedWard && (item.full_name === selectedWard || item.id ==
                                        selectedWard)) {
                                    option.selected = true;
                                }
                                wardSelect.appendChild(option);
                            });
                        }
                    });
            }

            // Change Event
            provinceSelect.addEventListener('change', function() {
                // Retrieve the ID that we stored in a data attribute for the API call
                const selectedOption = this.options[this.selectedIndex];
                const provinceId = selectedOption.dataset.id;
                if (provinceId) {
                    loadWards(provinceId);
                } else {
                    wardSelect.innerHTML = '<option value="">-- Phường/Xã (Quận/Huyện) --</option>';
                    wardSelect.disabled = true;
                }
            });

            // Avatar Preview
            window.previewAvatar = function(input) {
                const file = input.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const avatarPreview = document.getElementById('avatarPreview');

                        if (avatarPreview.tagName === 'IMG') {
                            avatarPreview.src = e.target.result;
                        } else {
                            // Replace placeholder with image
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'avatar-preview shadow-sm';
                            img.id = 'avatarPreview';
                            img.style.cssText =
                                'width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;';
                            avatarPreview.replaceWith(img);
                        }

                        // Update text to indicate file is selected
                        document.getElementById('upload-text').textContent = 'Đã chọn ảnh mới';
                        document.getElementById('upload-text').classList.add('text-success');
                        document.getElementById('upload-icon').classList.replace('fa-camera', 'fa-check-circle');
                        document.getElementById('upload-icon').classList.replace('text-secondary', 'text-success');
                        document.getElementById('upload-icon').classList.remove('opacity-50');
                    };
                    reader.readAsDataURL(file);
                }
            };

            // Dynamic initial avatar name based on input
            const nameInput = document.getElementById('userNameInput');
            if (nameInput) {
                nameInput.addEventListener('input', function() {
                    const preview = document.getElementById('avatarPreview');
                    // Only update if it's still a placeholder (not an image)
                    if (preview && preview.tagName !== 'IMG' && this.value.trim().length > 0) {
                        preview.innerHTML = this.value.trim().charAt(0).toUpperCase();
                    } else if (preview && preview.tagName !== 'IMG') {
                        preview.innerHTML = '<i class="fas fa-user"></i>';
                    }
                });
            }

            // Drag and drop for avatar
            const dropZone = document.getElementById('drop-zone');
            const fileInput = document.getElementById('avatarInput');

            if (dropZone && fileInput) {
                dropZone.addEventListener('click', () => fileInput.click());

                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    dropZone.addEventListener(eventName, preventDefaults, false);
                });

                function preventDefaults(e) {
                    e.preventDefault();
                    e.stopPropagation();
                }

                ['dragenter', 'dragover'].forEach(eventName => {
                    dropZone.addEventListener(eventName, () => {
                        dropZone.classList.add('bg-white', 'border-primary');
                        dropZone.style.borderColor = '#4e73df';
                    }, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    dropZone.addEventListener(eventName, () => {
                        dropZone.classList.remove('bg-white', 'border-primary');
                        dropZone.style.borderColor = '#cbd5e1';
                    }, false);
                });

                dropZone.addEventListener('drop', (e) => {
                    const dt = e.dataTransfer;
                    const files = dt.files;

                    if (files && files.length > 0) {
                        fileInput.files = files;
                        window.previewAvatar(fileInput);
                    }
                }, false);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            initializeAddressPicker();

            // Flatpickr cho Ngày bắt đầu
            flatpickr(".date-picker", {
                dateFormat: "Y-m-d", // Định dạng gửi lên server
                altInput: true,
                altFormat: "d-m-Y", // Định dạng hiển thị cho người dùng
                locale: "vn"
            });

            // TomSelect - Chi nhánh
            const branchTs = new TomSelect('#branch_select', {
                placeholder: 'Chọn chi nhánh...',
                allowEmptyOption: true,
            });

            // TomSelect - Phòng ban
            const deptTs = new TomSelect('#dept_select', {
                placeholder: 'Chọn phòng ban...',
                allowEmptyOption: true,
            });

            // TomSelect - Cấp trên
            const managerTs = new TomSelect('#user_id_select', {
                placeholder: 'Chọn cấp trên...',
                allowEmptyOption: true,
                create: false,
            });

            // Khi đổi chi nhánh, lọc phòng ban tương ứng
            branchTs.on('change', function(val) {
                const currentDept = deptTs.getValue();
                deptTs.clear();
                deptTs.clearOptions();
                deptTs.addOption({
                    value: '',
                    text: '-- Chưa chọn phòng ban --'
                });
                document.querySelectorAll('#dept_select option').forEach(function(opt) {
                    const branchId = opt.dataset.branch;
                    if (!val || branchId == val || opt.value === '') {
                        deptTs.addOption({
                            value: opt.value,
                            text: opt.text
                        });
                    }
                });
                deptTs.refreshOptions(false);
            });
        });
    </script>
@endsection
