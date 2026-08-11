@php
    $job = null;
    if (!empty($content['job_posting_id'])) {
        $job = \App\Models\JobPosting::with('salaries')->find($content['job_posting_id']);
    }
    $mapId = 'map-job-' . uniqid();
    $modalId = 'applyModal-' . ($block->id ?? uniqid());
@endphp

@once
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        .job-detail-map {
            height: 350px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #dee2e6;
            margin-top: 1.5rem;
            z-index: 1;
        }
    </style>
@endonce

@if ($job)
    <div class="{{ !empty($content['full_width']) ? 'container-fluid px-0' : 'container' }} py-4">
        {{-- Header Section --}}
        <div class="rounded-4 overflow-hidden mb-4 shadow-sm"
            style="background-color: {{ $content['header_bg_color'] ?? '#054c73' }}; color: #fff;">
            <div class="row g-0 align-items-center">
                <div class="col-md-4 p-4 text-center">
                    @php
                        $displayImage = !empty($post->thumbnail)
                            ? asset($post->thumbnail)
                            : (!empty($content['image'])
                                ? $content['image']
                                : null);
                    @endphp

                    <!--Ảnh đại diện-->
                    @if ($displayImage)
                        <img src="{{ $displayImage }}" alt="Job Image" class="img-fluid rounded-3 shadow"
                            style="max-height: 250px; width: 100%; object-fit: cover;">
                    @else
                        <div class="bg-white bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center"
                            style="height: 250px;">
                            <i class="fas fa-image fa-4x opacity-25"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-8 p-4 p-lg-5">
                    <h2 class="fw-bold mb-4" style="line-height: 1.3;">{{ $job->name }}</h2>

                    <div class="row g-3">
                        <div class="col-sm-6 col-lg-4">
                            <div class="small opacity-75 text-uppercase fw-bold mb-1">Thị trường:</div>
                            <div class="fw-semibold text-warning">{{ $job->is_domestic ? 'Trong nước' : 'Quốc tế' }}
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <div class="small opacity-75 text-uppercase fw-bold mb-1">Địa điểm:</div>
                            <div class="fw-semibold text-warning">{{ $job->region ?? 'Chưa cập nhật' }}</div>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <div class="small opacity-75 text-uppercase fw-bold mb-1">Ngày bắt đầu:</div>
                            <div class="fw-semibold text-warning">
                                {{ $job->start_date ? $job->start_date->format('d/m/Y') : 'Chưa cập nhật' }}
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <div class="small opacity-75 text-uppercase fw-bold mb-1">Hạn cuối:</div>
                            <div class="fw-semibold text-warning">
                                {{ $job->end_date ? $job->end_date->format('d/m/Y') : 'Chưa cập nhật' }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-2">
                        <button type="button" class="btn btn-info text-white fw-bold px-4 py-2 rounded-3 shadow-sm"
                            style="background-color: #00bcd4; border: none;" data-bs-toggle="modal"
                            data-bs-target="#{{ $modalId }}">
                            {{ $content['apply_label'] ?? 'Ứng tuyển' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Content Boxes --}}
        <div class="row g-4">
            {{-- Section 1: Thông tin công việc --}}
            <div class="col-12">
                <div class="bg-white p-4 rounded-4 border shadow-sm">
                    <h5 class="fw-bold mb-4 d-flex align-items-center" style="color: #054c73;">
                        <i class="fas fa-info-circle me-2"></i> Thông tin công việc
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-3 fw-bold">Thị trường:</div>
                        <div class="col-md-9 fw-semibold" style="color: #034166;">
                            {{ $job->is_domestic ? 'Trong nước' : 'Quốc tế' }}</div>

                        <div class="col-md-3 fw-bold">Nơi làm việc:</div>
                        <div class="col-md-9 fw-semibold" style="color: #034166;">{{ $job->region }}</div>

                        <div class="col-md-3 fw-bold">Thời gian làm việc:</div>
                        <div class="col-md-9">
                            <div>
                                <span class="col-md-9 fw-semibold" style="color: #034166;">Ca làm việc:</span>
                                {{ $job->work_shift ?? 'Theo quy định' }}
                            </div>
                            @if ($job->ot_work_shift)
                                <div>
                                    <span class="col-md-9 fw-semibold" style="color: #034166;">Tăng ca:</span>
                                    {{ $job->ot_work_shift }}
                                </div>
                            @endif
                        </div>

                        <div class="col-md-3 fw-bold">Nội dung công việc:</div>
                        <div class="lh-lg" style="color: #034166;">
                            {!! nl2br(e($job->job_description)) !!}
                        </div>

                        <div class="col-md-3 fw-bold">Mức lương:</div>
                        <div class="col-md-9">
                            @if ($job->salaries->count() > 0)
                                @foreach ($job->salaries as $salary)
                                    <div><span class="col-md-9 fw-semibold"
                                            style="color: #034166;">{{ $salary->title }} </span>:
                                        {{ $salary->amount }}
                                        {{ $salary->is_bonus ? '(Thưởng)' : '' }}</div>
                                @endforeach
                            @else
                                Thỏa thuật
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 2: Yêu cầu & Quyền lợi --}}
            <div class="col-12">
                <div class="bg-white p-4 rounded-4 border shadow-sm">
                    <h5 class="fw-bold mb-4 d-flex align-items-center" style="color: #054c73;">
                        <i class="fas fa-edit me-2"></i> Yêu cầu & Quyền lợi
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-3 fw-bold">Số lượng:</div>
                        <div class="col-md-9 fw-semibold" style="color: #034166;">
                            {{ $job->quantity ?? 'Theo nhu cầu' }}</div>

                        <div class="col-md-3 fw-bold">Độ tuổi:</div>
                        <div class="col-md-9 fw-semibold" style="color: #034166;">
                            @if ($job->age)
                                {{ $job->age }}
                            @else
                                Không yêu cầu
                            @endif
                        </div>

                        <div class="col-md-3 fw-bold">Yêu cầu cụ thể:</div>
                        <div class="lh-lg" style="color: #034166;">
                            {!! $job->requirements !!}
                        </div>

                        <div class="col-md-3 fw-bold">Quyền lợi:</div>
                        <div class="lh-lg" style="color: #034166;">
                            {!! $job->benefits !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 3: Thông tin phỏng vấn --}}
            <div class="col-12">
                <div class="bg-white p-4 rounded-4 border shadow-sm">
                    <h5 class="fw-bold mb-4 d-flex align-items-center" style="color: #054c73;">
                        <i class="fas fa-edit me-2"></i> Thông tin phỏng vấn
                    </h5>
                    <div class="row g-3">
                        <div class="col-lg-4 col-md-12">
                            <div class="fw-bold">Địa điểm phỏng vấn:</div>
                            <div class="fw-semibold" style="color: #034166;">{{ $job->interview_location }}</div>
                        </div>
                        <div class="col-lg-4 col-md-12">
                            <div class="fw-bold">Thời gian phỏng vấn:</div>
                            <div class="fw-semibold" style="color: #034166;">{{ $job->interview_time }}</div>
                        </div>
                        <div class="col-lg-4 col-md-12">
                            <div class="fw-bold">Hồ sơ cần chuẩn bị:</div>
                            <div class="fw-semibold" style="color: #034166;">{{ $job->interview_bring }}</div>
                        </div>
                    </div>

                    {{-- Hiển thị map --}}
                    @if ($job->latitude && $job->longitude)
                        <div id="{{ $mapId }}" class="job-detail-map shadow-sm"></div>

                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                setTimeout(function() {
                                    if (document.getElementById('{{ $mapId }}')) {
                                        const map = L.map('{{ $mapId }}').setView([
                                            {{ $job->latitude }}, {{ $job->longitude }}
                                        ], 16);

                                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                            maxZoom: 19,
                                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                                        }).addTo(map);

                                        const markerIcon = L.icon({
                                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                                            iconSize: [25, 41],
                                            iconAnchor: [12, 41],
                                            popupAnchor: [1, -34],
                                            shadowSize: [41, 41]
                                        });

                                        L.marker([{{ $job->latitude }}, {{ $job->longitude }}], {
                                                icon: markerIcon
                                            })
                                            .addTo(map)
                                            .bindPopup(
                                                '<div style="min-width: 150px;">' +
                                                '<b style="color: #054c73; display: block; margin-bottom: 5px;">Địa điểm phỏng vấn</b>' +
                                                '<div style="font-size: 13px; color: #666; margin-bottom: 10px;">{{ addslashes($job->interview_location) }}</div>' +
                                                '<a href="https://www.google.com/maps?q={{ $job->latitude }},{{ $job->longitude }}" target="_blank" class="btn btn-sm btn-primary w-100 text-white" style="font-size: 12px; border-radius: 6px; background-color: #054c73; border: none;">' +
                                                '<i class="fas fa-directions me-1"></i> Chỉ đường (Google Maps)' +
                                                '</a>' +
                                                '</div>'
                                            )
                                            .openPopup();
                                    }
                                }, 200);
                            });
                        </script>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bottom Action --}}
        <div class="mt-5 text-center">
            <button type="button" class="btn btn-lg w-100 py-3 rounded-4 fw-bold shadow text-white"
                style="background-color: #054c73; text-transform: uppercase; letter-spacing: 1px;"
                data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                {{ $content['apply_label'] ?? 'Ứng tuyển ngay' }}
            </button>
        </div>

        @push('modals')
            {{-- Application Modal --}}
            <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="modal-header bg-primary text-white border-0 py-3 px-4">
                            <h5 class="modal-title fw-bold" id="{{ $modalId }}Label">
                                <i class="fas fa-paper-plane me-2"></i> Nộp hồ sơ ứng tuyển
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form id="applyForm" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4">
                                <p class="text-muted small mb-4">Vui lòng điền đầy đủ thông tin bên dưới để ứng tuyển vào
                                    vị trí <strong>{{ $job->name }}</strong>.</p>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted text-uppercase"
                                        style="font-size: 0.65rem;">Họ và tên <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control bg-light border-0 px-3 py-2"
                                        placeholder="Vd: Nguyễn Văn A" required>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted text-uppercase"
                                            style="font-size: 0.65rem;">Số điện thoại <span
                                                class="text-danger">*</span></label>
                                        <input type="tel" name="phone"
                                            class="form-control bg-light border-0 px-3 py-2" placeholder="090..."
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted text-uppercase"
                                            style="font-size: 0.65rem;">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email"
                                            class="form-control bg-light border-0 px-3 py-2"
                                            placeholder="email@example.com" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted text-uppercase"
                                        style="font-size: 0.65rem;">Vị trí ứng tuyển</label>
                                    <input type="text" name="position"
                                        class="form-control bg-light border-0 px-3 py-2" value="">
                                </div>

                                <div class="mb-0">
                                    <label class="form-label small fw-bold text-muted text-uppercase"
                                        style="font-size: 0.65rem;">Hồ sơ / CV (Bản PDF)</label>
                                    <div class="input-group">
                                        <input type="file" name="cv_file"
                                            class="form-control bg-light border-0 px-3 py-2" accept=".pdf">
                                    </div>
                                    <div class="form-text mt-1" style="font-size: 0.7rem;">Chấp nhận định dạng .pdf, dung
                                        lượng tối đa 5MB.</div>
                                </div>
                            </div>
                            <div class="modal-footer bg-light border-0 py-3 px-4">
                                <button type="button" class="btn btn-link link-secondary text-decoration-none fw-bold"
                                    data-bs-dismiss="modal">Hủy bỏ</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-5 shadow fw-bold"
                                    id="btnSubmitApply">
                                    Gửi hồ sơ ngay <i class="fas fa-chevron-right ms-2 small"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const modalEl = document.getElementById('{{ $modalId }}');
                    const applyForm = modalEl.querySelector('#applyForm');
                    const btnSubmit = modalEl.querySelector('#btnSubmitApply');

                    if (applyForm) {
                        applyForm.addEventListener('submit', async function(e) {
                            e.preventDefault();

                            // Disable button
                            btnSubmit.disabled = true;
                            btnSubmit.innerHTML =
                                '<span class="spinner-border spinner-border-sm me-2"></span> Đang gửi...';

                            const formData = new FormData(this);

                            try {
                                const response = await fetch('{{ route('jobs.apply', $job) }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: formData
                                });

                                const result = await response.json();

                                if (result.success) {
                                    // Close modal
                                    const modal = bootstrap.Modal.getInstance(modalEl);
                                    modal.hide();
                                    applyForm.reset();

                                    // Success alert
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Nộp hồ sơ thành công!',
                                        text: result.message,
                                        confirmButtonColor: '#0d6efd'
                                    });
                                } else {
                                    throw new Error(result.message || 'Có lỗi xảy ra khi nộp hồ sơ.');
                                }
                            } catch (error) {
                                console.error('Apply error:', error);
                                Swal.fire('Lỗi', error.message ||
                                    'Đã xảy ra lỗi khi gửi hồ sơ. Vui lòng thử lại sau.', 'error');
                            } finally {
                                btnSubmit.disabled = false;
                                btnSubmit.innerHTML =
                                    'Gửi hồ sơ ngay <i class="fas fa-chevron-right ms-2 small"></i>';
                            }
                        });
                    }
                });
            </script>
        @endpush
    </div>
@else
    <div class="container py-5">
        <div class="alert alert-warning rounded-4 border-0 shadow-sm d-flex align-items-center gap-3">
            <i class="fas fa-exclamation-triangle fs-4"></i>
            <div>
                <div class="fw-bold">Chưa chọn tin tuyển dụng</div>
                <div class="small">Vui lòng chọn một tin tuyển dụng trong phần chỉnh sửa block để hiển thị nội dung.
                </div>
            </div>
        </div>
    </div>
@endif
