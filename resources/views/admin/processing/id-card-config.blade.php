@extends('layouts.admin')

@section('title', 'Cấu hình thẻ học viên')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Cấu hình Thẻ học viên</h1>
            <p class="mb-0 text-muted small">Thiết lập các thông tin in trên mặt thẻ học viên</p>
        </div>
    </div>

    <div class="tech-card h-100 mb-4">
        <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                    <i class="fas fa-id-card me-2 bg-white bg-opacity-25 rounded-circle p-2"
                        style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                    Tùy chọn hiển thị thẻ học viên
                </h6>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="mb-4 pb-3 border-bottom">
                <form action="{{ route('admin.processing.id-card-config') }}" method="GET"
                    class="d-flex align-items-center gap-3">
                    <label class="fw-bold mb-0 text-nowrap">Cấu hình cho thị trường:</label>
                    <select name="market" class="form-select w-auto" onchange="this.form.submit()">
                        <option value="" {{ empty($market) ? 'selected' : '' }}>Mặc định
                        </option>
                        @foreach ($markets as $country)
                            <option value="{{ $country }}" {{ $market === $country ? 'selected' : '' }}>
                                {{ $country }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <form action="{{ route('admin.processing.id-card-config.save') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="market" value="{{ $market }}">

                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3 border-bottom pb-2">Thông tin Cơ bản</h6>

                        <div class="mb-3">
                            <label class="form-label">Tên Công ty</label>
                            <input type="text" name="company_name" class="form-control"
                                value="{{ old('company_name', $config['company_name'] ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Địa chỉ</label>
                            <input type="text" name="company_address" class="form-control"
                                value="{{ old('company_address', $config['company_address'] ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hotline</label>
                            <input type="text" name="company_hotline" class="form-control"
                                value="{{ old('company_hotline', $config['company_hotline'] ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Màu nền chính (Background)</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="color" name="bg_color" class="form-control form-control-color"
                                    value="{{ old('bg_color', $config['bg_color'] ?? '#0084c8') }}">
                                <span class="text-muted small">Khuyên dùng màu Đóng dấu/Nhận diện thương hiệu</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Logo Công ty</label>
                            @if (!empty($config['logo_url']))
                                <div class="mb-2">
                                    <img src="{{ $config['logo_url'] }}" alt="Logo" class="img-thumbnail"
                                        style="max-height: 80px;">
                                </div>
                            @else
                                <div class="mb-2">
                                    <img src="{{ asset('logo-main.png') }}" alt="Logo Default" class="img-thumbnail"
                                        style="max-height: 80px;">
                                    <span class="ms-2 small text-muted">(Logo hệ thống mặc định)</span>
                                </div>
                            @endif
                            <input type="file" name="logo_url" class="form-control" accept="image/*">
                            <small class="text-muted">Nên dùng Logo nền trong suốt (PNG)</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3 border-bottom pb-2">Tuỳ chọn Trường hiển thị</h6>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="show_foreign_name"
                                name="show_foreign_name" {{ !empty($config['show_foreign_name']) ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_foreign_name">Hiển thị Tên Nước ngoài
                                (Katakana/Romanji)</label>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="show_birth_place"
                                name="show_birth_place" {{ !empty($config['show_birth_place']) ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_birth_place">Hiển thị Địa chỉ / Quê quán</label>
                            <div class="mt-2 text-muted small">
                                <label class="mb-1">Nhãn hiển thị:</label>
                                <input type="text" name="label_birth_place" class="form-control form-control-sm"
                                    placeholder="VD: 出身地:"
                                    value="{{ old('label_birth_place', $config['label_birth_place'] ?? '出身地:') }}">
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="show_birth_year"
                                name="show_birth_year" {{ !empty($config['show_birth_year']) ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_birth_year">Hiển thị Năm sinh</label>
                            <div class="mt-2 text-muted small">
                                <label class="mb-1">Nhãn hiển thị:</label>
                                <input type="text" name="label_birth_year" class="form-control form-control-sm"
                                    placeholder="VD: 年生:"
                                    value="{{ old('label_birth_year', $config['label_birth_year'] ?? '年生:') }}">
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="show_student_code"
                                name="show_student_code" {{ !empty($config['show_student_code']) ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_student_code">Hiển thị Mã học viên</label>
                            <div class="mt-2 text-muted small">
                                <label class="mb-1">Nhãn hiển thị:</label>
                                <input type="text" name="label_student_code" class="form-control form-control-sm"
                                    placeholder="VD: コード:"
                                    value="{{ old('label_student_code', $config['label_student_code'] ?? 'コード:') }}">
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <i class="fas fa-info-circle me-2"></i> <strong>Lưu ý:</strong>
                            Các thông tin bắt buộc trên thẻ bao gồm:<br>
                            - Hình ảnh Đại diện (Avatar)<br>
                            - Họ tên (Tiếng Việt)
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i> Lưu Cấu hình Thẻ
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
