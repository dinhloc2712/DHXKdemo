@extends('layouts.labor')

@section('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .map-container {
        height: 220px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e1e8ed;
        margin-bottom: 1rem;
    }
    .dot-success {
        width: 8px;
        height: 8px;
        background: #1cc88a;
    }
    .dot-warning {
        width: 8px;
        height: 8px;
        background: #f79c42;
    }
    .dot-danger {
        width: 8px;
        height: 8px;
        background: #dc3545;
    }
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.5rem;
    }
    .calendar-cell {
        min-height: 85px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid p-4">
    @if (!empty($milestoneNotifications))
        <div class="row mb-3">
            <div class="col-12">
                @foreach ($milestoneNotifications as $msg)
                    <div class="marquee-box mb-2">
                        <i class="fas fa-bullhorn marquee-icon"></i>
                        <div class="marquee-text-wrap">
                            <div class="marquee-content">
                                <div class="marquee-item">{{ $msg }}</div>
                                <div class="marquee-item">{{ $msg }}</div>
                                <div class="marquee-item">{{ $msg }}</div>
                                <div class="marquee-item">{{ $msg }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <style>
            /* Marquee notification */
            .marquee-box {
                background-color: rgba(255, 193, 7, 0.08);
                border-radius: 12px;
                padding: 10px 16px;
                display: flex;
                align-items: center;
                overflow: hidden;
                border: 1px solid rgba(255, 193, 7, 0.25);
            }

            .marquee-icon {
                color: #ffbc14;
                font-size: 1.1rem;
                margin-right: 12px;
                z-index: 2;
                flex-shrink: 0;
                animation: pulse-icon 1.5s infinite;
            }

            @keyframes pulse-icon {
                0% { transform: scale(1); }
                50% { transform: scale(1.15); }
                100% { transform: scale(1); }
            }

            .marquee-text-wrap {
                overflow: hidden;
                width: 100%;
                display: flex;
            }

            .marquee-content {
                display: flex;
                width: max-content;
                animation: marquee-seamless 12s linear infinite;
            }

            .marquee-item {
                white-space: nowrap;
                padding-right: 120px;
                font-weight: 600;
                color: #856404;
                font-size: 0.9rem;
                line-height: 20px;
            }

            .marquee-box:hover .marquee-content {
                animation-play-state: paused;
            }

            @keyframes marquee-seamless {
                0% { transform: translateX(0); }
                100% { transform: translateX(-25%); }
            }
        </style>
    @endif

    <div class="row">
        <!-- Cột Trái: Bản đồ và Chấm công -->
        <div class="col-lg-4 col-xl-3 mb-4 mb-lg-0">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-primary text-white border-0 py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-calendar-day me-2"></i>Chấm công hôm nay</h5>
                </div>
                <div class="card-body">
                    <!-- Bản đồ định vị -->
                    <div id="gpsMap" class="map-container"></div>

                    @php
                        $today = now()->format('Y-m-d');
                        $dayAttendances = $attendances->filter(fn($att) => \Carbon\Carbon::parse($att->date)->format('Y-m-d') === $today)->sortByDesc('check_in')->values();
                        $activeAttendance = $activeAttendance ?? $dayAttendances->firstWhere('check_out', null);
                    @endphp

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Ngày: {{ \Carbon\Carbon::parse($today)->format('d/m/Y') }}</span>
                    </div>

                    @if ($activeAttendance)
                        <div class="alert alert-warning shadow-sm border-0">
                            <div class="fw-bold text-dark mb-2"><i class="fas fa-user-clock me-1"></i> Phiên làm việc đang mở</div>
                            <div class="text-muted mb-2">
                                Check-in lúc: {{ \Carbon\Carbon::parse($activeAttendance->check_in)->format('H:i') }}
                                @if (\Carbon\Carbon::parse($activeAttendance->date)->format('Y-m-d') !== $today)
                                    (Ngày {{ \Carbon\Carbon::parse($activeAttendance->date)->format('d/m/Y') }})
                                @endif
                            </div>
                            
                            <!-- Check Out (Combined) -->
                            <button type="button" class="btn btn-warning w-100 shadow-sm fw-bold border-0 rounded-3 py-2"
                                onclick="openCameraModal({{ $activeAttendance->id }}, 'checkout')">
                                <i class="fas fa-sign-out-alt me-1"></i> CHECK OUT
                            </button>
                        </div>
                    @else
                        <div class="alert alert-primary shadow-sm border-0">
                            <div class="text-primary fw-bold mb-2"><i class="fas fa-info-circle me-1"></i> Bạn chưa có phiên làm việc nào đang mở.</div>
                            
                            <!-- Check In (Combined) -->
                            <button type="button" id="btnOpenCheckInCamera" class="btn btn-primary w-100 shadow-sm fw-bold border-0 rounded-3 py-2"
                                onclick="openCameraModal(null, 'checkin')" disabled>
                                <i class="fas fa-spinner fa-spin me-1"></i> ĐANG TÌM VỊ TRÍ...
                            </button>
                        </div>
                    @endif

                    <div class="mt-3 mb-3">
                        <button type="button"
                            class="btn btn-outline-primary w-100 shadow-sm fw-bold border rounded-3 py-2 bg-white"
                            style="font-size: 0.85rem;"
                            onclick="reRequestLocation()">
                            <i class="fas fa-location-arrow me-1"></i> CẤP QUYỀN / TẢI LẠI VỊ TRÍ
                        </button>
                    </div>

                    @if ($dayAttendances->isNotEmpty())
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="fw-bold mb-3"><i class="fas fa-list-ul me-2"></i>Lịch sử hôm nay</h6>
                            @foreach ($dayAttendances as $index => $att)
                                <div class="p-2 mb-2 rounded bg-light border-start border-4 border-{{ $att->check_out ? 'success' : 'warning' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold" style="font-size: 0.85rem">Lượt {{ $dayAttendances->count() - $index }}</span>
                                        @if ($att->check_out)
                                            <span class="badge bg-success">Hoàn thành</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Đang chạy</span>
                                        @endif
                                    </div>
                                    <div class="d-flex align-items-center mt-2 small text-muted">
                                        <div class="me-3">
                                            <i class="fas fa-sign-in-alt text-primary me-1"></i>
                                            {{ $att->check_in ? \Carbon\Carbon::parse($att->check_in)->format('H:i') : '--:--' }}
                                        </div>
                                        <div>
                                            <i class="fas fa-sign-out-alt text-danger me-1"></i>
                                            {{ $att->check_out ? \Carbon\Carbon::parse($att->check_out)->format('H:i') : '--:--' }}
                                        </div>
                                    </div>
                                    @if ($att->attendanceLocation)
                                        <div class="small text-muted mt-1">
                                            <i class="fas fa-map-marker-alt text-secondary me-1"></i>
                                            {{ $att->attendanceLocation->name }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Cột Phải: Lịch chấm công tháng -->
        <div class="col-lg-8 col-xl-9">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-success text-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ request()->fullUrlWithQuery(['month' => $currentMonth->copy()->subMonth()->format('m'), 'year' => $currentMonth->copy()->subMonth()->format('Y')]) }}" class="btn btn-sm btn-light text-success fw-bold">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <span class="fw-bold">Tháng {{ $currentMonth->format('m/Y') }}</span>
                            <a href="{{ request()->fullUrlWithQuery(['month' => $currentMonth->copy()->addMonth()->format('m'), 'year' => $currentMonth->copy()->addMonth()->format('Y')]) }}" class="btn btn-sm btn-light text-success fw-bold">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-light text-dark"><span class="dot-success d-inline-block rounded-circle me-1"></span> Đúng giờ</span>
                            <span class="badge bg-light text-dark"><span class="dot-warning d-inline-block rounded-circle me-1"></span> Muộn/Sớm</span>
                            <span class="badge bg-light text-dark"><span class="dot-danger d-inline-block rounded-circle me-1"></span> Vắng</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="calendar-grid mb-2 text-center fw-bold text-muted small">
                        <div>CN</div>
                        <div>T2</div>
                        <div>T3</div>
                        <div>T4</div>
                        <div>T5</div>
                        <div>T6</div>
                        <div>T7</div>
                    </div>
                    <div class="calendar-grid">
                        @php
                            $startOfMonth = $currentMonth->copy()->startOfMonth();
                            $startDayOfWeek = $startOfMonth->dayOfWeek;
                            $daysInMonth = $startOfMonth->daysInMonth;
                            $cellCount = ceil(($startDayOfWeek + $daysInMonth) / 7) * 7;
                        @endphp
                        @for ($i = 0; $i < $cellCount; $i++)
                            @if ($i < $startDayOfWeek || $i >= $startDayOfWeek + $daysInMonth)
                                <div class="calendar-cell border-0 bg-transparent"></div>
                            @else
                                @php
                                    $currentDay = $i - $startDayOfWeek + 1;
                                    $currentDateStr = $startOfMonth->copy()->addDays($currentDay - 1)->format('Y-m-d');
                                    $dayAttendances = $attendances->filter(fn($att) => \Carbon\Carbon::parse($att->date)->format('Y-m-d') === $currentDateStr);
                                    $hasAttendance = $dayAttendances->count() > 0;
                                @endphp
                                <div class="calendar-cell bg-white border rounded p-2" style="@if ($currentDateStr == $today) border-color: #0d6efd !important; @endif">
                                    <div class="fw-bold @if ($currentDateStr == $today) text-primary @endif">{{ $currentDay }}</div>
                                    @if ($hasAttendance)
                                        @foreach ($dayAttendances as $att)
                                            @php
                                                $isLate = in_array($att->status, ['late', 'early_leave']);
                                                $isAbsent = $att->status == 'absent';
                                                $textColor = $isAbsent ? 'text-danger' : ($isLate ? 'text-warning' : 'text-success');
                                            @endphp
                                            <div class="small {{ $textColor }} fw-bold mt-1">
                                                @if ($att->check_in)
                                                    <div class="d-inline-block" title="Check-in">
                                                        <i class="fas fa-sign-in-alt me-1"></i>
                                                        {{ \Carbon\Carbon::parse($att->check_in)->format('H:i') }}
                                                        @if ($att->image_check_in)
                                                            <a href="javascript:void(0)"
                                                                onclick="viewAttendanceImage('{{ asset('storage/' . $att->image_check_in) }}', {{ $att->latitude ?? 'null' }}, {{ $att->longitude ?? 'null' }})"
                                                                class="ms-1 {{ $textColor }}">
                                                                <i class="fas fa-camera" style="font-size: 0.7rem;"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif
                                                @if ($att->check_out)
                                                    <div class="d-inline-block" title="Check-out">
                                                        - {{ \Carbon\Carbon::parse($att->check_out)->format('H:i') }}
                                                        <i class="fas fa-sign-out-alt ms-1"></i>
                                                        @if ($att->image_check_out)
                                                            <a href="javascript:void(0)"
                                                                onclick="viewAttendanceImage('{{ asset('storage/' . $att->image_check_out) }}', {{ $att->latitude ?? 'null' }}, {{ $att->longitude ?? 'null' }})"
                                                                class="ms-1 {{ $textColor }}">
                                                                <i class="fas fa-camera" style="font-size: 0.7rem;"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            @endif
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Camera Attendance Modal -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-bottom-0">
                <h5 class="modal-title fw-bold" id="cameraModalTitle"><i class="fas fa-camera me-2"></i>Chụp ảnh chấm công</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="stopCamera()"></button>
            </div>
            <div class="modal-body p-0 bg-dark position-relative" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
                <video id="webcam" autoplay playsinline class="w-100 h-100" style="object-fit: cover;"></video>
                <canvas id="photoCanvas" class="d-none"></canvas>
                <img id="photoPreview" class="d-none w-100 h-100" style="object-fit: cover;">
                <input type="file" id="attendanceFileInput" class="d-none" accept="image/*" onchange="handleFileSelect(event)">
                <div id="cameraLoading" class="position-absolute top-50 start-50 translate-middle text-white text-center">
                    <i class="fas fa-spinner fa-spin fa-3x mb-2"></i>
                    <p>Đang khởi động camera...</p>
                </div>
            </div>
            <div class="modal-footer border-top-0 justify-content-center py-3">
                <button type="button" id="btnCapture" class="btn btn-primary btn-lg rounded-pill px-4 shadow" onclick="capturePhoto()">
                    <i class="fas fa-camera me-2"></i> Chụp ảnh
                </button>
                <button type="button" id="btnUpload" class="btn btn-outline-primary btn-lg rounded-pill px-4 shadow ms-2" onclick="document.getElementById('attendanceFileInput').click()">
                    <i class="fas fa-upload me-2"></i> Tải ảnh từ máy
                </button>
                <div id="captureControls" class="d-none gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-lg rounded-pill px-4" onclick="retakePhoto()">
                        <i class="fas fa-redo me-1"></i> Chụp lại
                    </button>
                    <button type="button" id="btnSubmitAttendance" class="btn btn-success btn-lg rounded-pill px-4 shadow" onclick="submitAttendance()">
                        <i class="fas fa-check-circle me-1"></i> Xác nhận
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Viewer Modal -->
<div class="modal fade" id="viewImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold m-0"><i class="fas fa-id-badge me-2 text-primary"></i>Ảnh chấm công</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light text-center" style="min-height: 300px;">
                <img id="attendanceImageFull" src="" class="img-fluid w-100 shadow-sm" style="max-height: 70vh; object-fit: contain;">
                <div id="imageLoadingSpinner" class="py-5">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                </div>
                <div id="imageCoordinatesInfo" class="d-none p-3 border-top bg-white text-start">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                            <div>
                                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Tọa độ</small>
                                <div class="fw-bold text-dark" style="font-size: 0.85rem;" id="imageCoordText"></div>
                            </div>
                        </div>
                        <a id="imageCoordMapLink" href="#" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill ms-auto">
                            <i class="fas fa-external-link-alt me-1"></i>Mở Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const allowedLocations = @json($locations ?? []);
    let leafletMap = null;
    let userMarker = null;

    function showAlert(title, message, icon = 'info') {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: 'Đồng ý'
            });
        } else {
            alert(title + ": " + message);
        }
    }

    function isCheckInTimeValid() {
        const now = new Date();
        if (now.getHours() >= 17) return true;

        const morningStart = "{{ $attendanceSettings['morning_start_time'] ?? '08:00' }}";
        const afternoonStart = "{{ $attendanceSettings['afternoon_start_time'] ?? '13:30' }}";
        const morningEnd = "{{ $attendanceSettings['morning_end_time'] ?? '12:00' }}";

        const [mH, mM] = morningStart.split(':').map(Number);
        const [aH, aM] = afternoonStart.split(':').map(Number);
        const [eH, eM] = morningEnd.split(':').map(Number);

        const nowMin = now.getHours() * 60 + now.getMinutes();
        const morningStartMin = mH * 60 + mM;
        const afternoonStartMin = aH * 60 + aM;
        const morningEndMin = eH * 60 + eM;

        if (nowMin <= morningEndMin) {
            return nowMin >= (morningStartMin - 15);
        } else {
            return nowMin >= (afternoonStartMin - 15);
        }
    }

    function renderGpsMap() {
        if (!document.getElementById('gpsMap')) return;

        // Default center (Vietnam)
        leafletMap = L.map('gpsMap').setView([14.0583, 108.2772], 5);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(leafletMap);

        let bounds = [];
        allowedLocations.forEach(loc => {
            if (loc.latitude && loc.longitude) {
                let latLng = [loc.latitude, loc.longitude];
                L.marker(latLng).addTo(leafletMap).bindTooltip(`<b>${loc.name}</b><br>Bán kính: ${loc.radius}m`);
                L.circle(latLng, {
                    color: '#0d6efd',
                    fillColor: '#0d6efd',
                    fillOpacity: 0.2,
                    radius: loc.radius
                }).addTo(leafletMap);
                bounds.push(latLng);
            }
        });

        if (bounds.length > 0) {
            leafletMap.fitBounds(bounds);
        }

        reRequestLocation(true);
    }

    function reRequestLocation(silent = false) {
        if (!navigator.geolocation) {
            if (!silent) {
                showAlert('Không hỗ trợ định vị', 'Trình duyệt của bạn không hỗ trợ định vị GPS.', 'error');
            }
            return;
        }

        if (!silent) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Đang tìm vị trí...',
                    text: 'Hệ thống đang truy vấn tín hiệu GPS...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            }
        }

        const redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        navigator.geolocation.getCurrentPosition(position => {
            const myLat = position.coords.latitude;
            const myLng = position.coords.longitude;
            currentLat = myLat;
            currentLng = myLng;
            const userLatLng = L.latLng(myLat, myLng);

            if (leafletMap) {
                if (userMarker) {
                    leafletMap.removeLayer(userMarker);
                }
                userMarker = L.marker([myLat, myLng], { icon: redIcon }).addTo(leafletMap)
                    .bindPopup('<b>Vị trí hiện tại của bạn</b>').openPopup();

                leafletMap.setView([myLat, myLng], 16);
            }

            let validLocationId = null;
            let isValid = false;

            for (let loc of allowedLocations) {
                if (loc.latitude && loc.longitude) {
                    let locLatLng = L.latLng(loc.latitude, loc.longitude);
                    let distance = userLatLng.distanceTo(locLatLng);

                    if (distance <= loc.radius) {
                        isValid = true;
                        validLocationId = loc.id;
                        break;
                    }
                }
            }

            // Update check-in button state
            const cameraBtn = document.getElementById('btnOpenCheckInCamera');
            if (cameraBtn) {
                if (isValid) {
                    if (!isCheckInTimeValid()) {
                        cameraBtn.setAttribute('disabled', 'disabled');
                        cameraBtn.innerHTML = '<i class="fas fa-clock me-1"></i> CHƯA ĐẾN GIỜ';
                        cameraBtn.classList.remove('btn-primary', 'btn-danger');
                        cameraBtn.classList.add('btn-secondary');
                    } else {
                        cameraBtn.removeAttribute('disabled');
                        cameraBtn.innerHTML = '<i class="fas fa-camera me-1"></i> CHECK IN';
                        cameraBtn.classList.remove('btn-secondary', 'btn-danger');
                        cameraBtn.classList.add('btn-primary');
                        cameraBtn.setAttribute('data-lat', myLat);
                        cameraBtn.setAttribute('data-lng', myLng);
                        cameraBtn.setAttribute('data-loc-id', validLocationId);
                    }
                } else {
                    cameraBtn.setAttribute('disabled', 'disabled');
                    cameraBtn.innerHTML = '<i class="fas fa-ban me-1"></i> NGOÀI PHẠM VI';
                    cameraBtn.classList.remove('btn-primary', 'btn-danger');
                    cameraBtn.classList.add('btn-secondary');
                }
            }

            if (!silent) {
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: 'Đã cập nhật vị trí!',
                        text: 'Hệ thống đã nhận diện được vị trí của bạn.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    showAlert('Đã cập nhật', 'Hệ thống đã nhận diện được vị trí của bạn.', 'success');
                }
            }

        }, error => {
            console.error("GPS Error: ", error);
            const cameraBtn = document.getElementById('btnOpenCheckInCamera');
            if (cameraBtn) {
                cameraBtn.setAttribute('disabled', 'disabled');
                cameraBtn.innerHTML = '<i class="fas fa-map-marker-alt me-1"></i> LỖI VỊ TRÍ';
                cameraBtn.classList.remove('btn-primary', 'btn-secondary');
                cameraBtn.classList.add('btn-danger');
            }
            if (!silent) {
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                }
            }
            if (error.code === error.PERMISSION_DENIED) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Quyền truy cập vị trí bị chặn',
                        html: `
                            <div class="text-start" style="font-size: 0.9rem; line-height: 1.5; max-height: 60vh; overflow-y: auto;">
                                <p class="text-danger fw-bold">Trình duyệt đã bị chặn quyền truy cập vị trí. Để chấm công, vui lòng mở lại quyền theo hướng dẫn sau:</p>
                                
                                <h6 class="fw-bold mt-3 text-primary"><i class="fab fa-apple me-1"></i> Trên iPhone/iPad (iOS):</h6>
                                <ul class="ps-3 mb-2">
                                    <li class="mb-2"><strong>Nếu mở từ Zalo/Facebook/Messenger:</strong> Bấm vào nút <b>dấu 3 chấm (...)</b> hoặc biểu tượng chia sẻ ở góc trên bên phải màn hình → Chọn <b>Mở bằng trình duyệt mặc định (Open in Safari)</b>.</li>
                                    <li class="mb-2"><strong>Cách 1 (Safari):</strong> Bấm vào biểu tượng <b>aA</b> ở bên trái thanh địa chỉ trình duyệt → Chọn <b>Cài đặt trang web (Website Settings)</b> → Tại mục <b>Vị trí (Location)</b> chọn <b>Cho phép (Allow)</b>.</li>
                                    <li class="mb-2"><strong>Cách 2 (Cài đặt hệ thống Safari):</strong> Vào ứng dụng <b>Cài đặt (Settings)</b> của iPhone → <b>Safari</b> → Cuộn xuống tìm mục <b>Vị trí (Location)</b> → Chọn <b>Hỏi (Ask)</b> hoặc <b>Cho phép (Allow)</b>.</li>
                                    <li class="mb-2"><strong>Cách 3 (Xóa lịch sử & cookie web):</strong> Vào ứng dụng <b>Cài đặt (Settings)</b> → <b>Safari</b> → Cuộn xuống chọn <b>Xóa lịch sử và dữ liệu trang web (Clear History and Website Data)</b>.</li>
                                    <li class="mb-2"><strong>Cách 4 (Reset quyền định vị toàn máy):</strong> Vào <b>Cài đặt (Settings)</b> → <b>Cài đặt chung (General)</b> → <b>Chuyển hoặc đặt lại iPhone</b> → <b>Đặt lại (Reset)</b> → Chọn <b>Đặt lại vị trí & quyền riêng tư (Reset Location & Privacy)</b>.</li>
                                </ul>

                                <h6 class="fw-bold mt-3 text-success"><i class="fab fa-android me-1"></i> Trên Android / Google Chrome:</h6>
                                <ul class="ps-3">
                                    <li class="mb-2">Bấm vào biểu tượng <b>Cài đặt / Ổ khóa</b> bên trái thanh địa chỉ URL → Chọn <b>Quyền (Permissions)</b> → Bật tùy chọn <b>Vị trí (Location)</b> → Tải lại trang.</li>
                                </ul>
                            </div>
                        `,
                        confirmButtonText: 'Đã hiểu & cấp lại',
                        customClass: {
                            htmlContainer: 'text-start'
                        }
                    });
                } else {
                    showAlert('Quyền truy cập vị trí bị chặn', 'Vui lòng cấp quyền truy cập vị trí trong cài đặt trình duyệt để tiếp tục.', 'warning');
                }
            } else {
                showAlert('Lỗi vị trí', 'Không thể lấy vị trí của bạn. Vui lòng bật vị trí (GPS) và thử lại.', 'warning');
            }
        }, {
            enableHighAccuracy: true,
            timeout: 10000
        });
    }

    setTimeout(() => {
        if (typeof L !== 'undefined') {
            renderGpsMap();
        }
    }, 500);

    // Camera Attendance Logic
    let stream = null;
    let currentMode = ''; // 'checkin' or 'checkout'
    let currentAttendanceId = null;
    let capturedImageData = null;
    let currentLat = null;
    let currentLng = null;
    let currentLocId = null;

    async function openCameraModal(attendanceId, mode) {
        currentMode = mode;
        currentAttendanceId = attendanceId;
        
        // Use coordinates resolved from geolocation callback as first preference, fall back to button attributes
        const cameraBtn = document.getElementById('btnOpenCheckInCamera');
        if (cameraBtn) {
            if (!currentLat) currentLat = cameraBtn.getAttribute('data-lat');
            if (!currentLng) currentLng = cameraBtn.getAttribute('data-lng');
            if (!currentLocId) currentLocId = cameraBtn.getAttribute('data-loc-id');
        }

        document.getElementById('cameraModalTitle').innerHTML = mode === 'checkin' ?
            '<i class="fas fa-camera me-2"></i>Chụp ảnh Check-in' :
            '<i class="fas fa-camera me-2"></i>Chụp ảnh Check-out';

        // Reset UI
        document.getElementById('webcam').classList.remove('d-none');
        document.getElementById('photoPreview').classList.add('d-none');
        document.getElementById('btnCapture').classList.remove('d-none');
        document.getElementById('captureControls').classList.add('d-none');
        document.getElementById('cameraLoading').classList.remove('d-none');

        const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
        modal.show();

        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: "user" },
                audio: false
            });
            const video = document.getElementById('webcam');
            video.srcObject = stream;
            document.getElementById('cameraLoading').classList.add('d-none');
            document.getElementById('btnUpload').classList.remove('d-none');
        } catch (err) {
            console.error("Error accessing camera: ", err);
            document.getElementById('cameraLoading').innerHTML =
                '<div class="text-danger p-4"><i class="fas fa-video-slash fa-2x mb-2"></i><br>Không thể bật camera.<br>Vui lòng dùng tính năng "Tải ảnh từ máy".</div>';
            document.getElementById('btnCapture').classList.add('d-none');
        }
    }

    async function getAddressFromCoords(lat, lng) {
        try {
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 2500); // 2.5s timeout
            
            const response = await fetch(
                `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1&accept-language=vi`,
                {
                    signal: controller.signal
                }
            );
            clearTimeout(timeoutId);
            const data = await response.json();
            if (data && data.address) {
                const addr = data.address;
                const parts = [];
                const street = addr.road || addr.suburb || addr.quarter || addr.neighbourhood;
                if (street) parts.push(street);
                
                const ward = addr.village || addr.town || addr.suburb;
                if (ward && ward !== street) parts.push(ward);
                
                const district = addr.city_district || addr.district || addr.county;
                if (district) parts.push(district);
                
                const province = addr.city || addr.state || addr.province;
                if (province) parts.push(province);
                
                if (parts.length > 0) {
                    return parts.join(', ');
                }
            }
            return data.display_name ? data.display_name.split(',').slice(0, 3).join(',').trim() : null;
        } catch (err) {
            console.error("Reverse geocoding error: ", err);
            return null;
        }
    }

    async function applyWatermarkAndPreview(base64Image, previewElement) {
        const needsWatermark = ['checkin', 'checkout'].includes(currentMode);

        if (!needsWatermark) {
            capturedImageData = base64Image;
            previewElement.src = base64Image;
            return;
        }

        let addressText = 'Đang xác định địa chỉ...';
        if (currentLat && currentLng) {
            addressText = await getAddressFromCoords(currentLat, currentLng);
            if (!addressText) {
                let matchedLocation = null;
                for (let loc of allowedLocations) {
                    if (loc.latitude && loc.longitude) {
                        let distance = 0;
                        if (typeof L !== 'undefined' && L.latLng) {
                            distance = L.latLng(currentLat, currentLng).distanceTo(L.latLng(loc.latitude, loc.longitude));
                        } else {
                            const R = 6371e3;
                            const phi1 = currentLat * Math.PI/180;
                            const phi2 = loc.latitude * Math.PI/180;
                            const deltaPhi = (loc.latitude - currentLat) * Math.PI/180;
                            const deltaLambda = (loc.longitude - currentLng) * Math.PI/180;
                            const a = Math.sin(deltaPhi/2) * Math.sin(deltaPhi/2) +
                                      Math.cos(phi1) * Math.cos(phi2) *
                                      Math.sin(deltaLambda/2) * Math.sin(deltaLambda/2);
                            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                            distance = R * c;
                        }

                        if (distance <= loc.radius) {
                            matchedLocation = loc;
                            break;
                        }
                    }
                }
                
                if (matchedLocation) {
                    addressText = matchedLocation.name;
                } else {
                    addressText = `${parseFloat(currentLat).toFixed(6)}, ${parseFloat(currentLng).toFixed(6)}`;
                }
            }
        } else {
            addressText = 'Chưa xác định vị trí';
        }

        const img = new Image();
        img.src = base64Image;
        img.onload = function() {
            const canvas = document.createElement('canvas');
            canvas.width = img.width;
            canvas.height = img.height;
            const ctx = canvas.getContext('2d');

            ctx.drawImage(img, 0, 0);

            const bannerHeight = Math.max(90, img.height * 0.20);
            ctx.fillStyle = 'rgba(0, 0, 0, 0.6)';
            ctx.fillRect(0, img.height - bannerHeight, img.width, bannerHeight);

            ctx.fillStyle = '#ffffff';
            const fontSize = Math.max(12, Math.round(img.height * 0.024));
            ctx.font = `bold ${fontSize}px Arial`;
            ctx.textBaseline = 'middle';

            const now = new Date();
            const dateString = now.toLocaleDateString('vi-VN') + ' ' + now.toLocaleTimeString('vi-VN');

            const paddingLeft = 20;
            ctx.fillText(`Thời gian: ${dateString}`, paddingLeft, img.height - bannerHeight + (bannerHeight * 1 / 4));
            
            let drawLocationText = `Vị trí: ${addressText}`;
            const maxWidth = img.width - 40;
            if (ctx.measureText(drawLocationText).width > maxWidth) {
                while (ctx.measureText(drawLocationText + '...').width > maxWidth && drawLocationText.length > 0) {
                    drawLocationText = drawLocationText.slice(0, -1);
                }
                drawLocationText += '...';
            }
            ctx.fillText(drawLocationText, paddingLeft, img.height - bannerHeight + (bannerHeight * 2 / 4));

            let drawCoordsText = `Tọa độ: ${currentLat ? parseFloat(currentLat).toFixed(6) : '0.0'}, ${currentLng ? parseFloat(currentLng).toFixed(6) : '0.0'}`;
            ctx.fillText(drawCoordsText, paddingLeft, img.height - bannerHeight + (bannerHeight * 3 / 4));

            capturedImageData = canvas.toDataURL('image/jpeg', 0.85);
            previewElement.src = capturedImageData;
        };
    }

    function handleFileSelect(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const tempImageData = e.target.result;
                const preview = document.getElementById('photoPreview');
                
                applyWatermarkAndPreview(tempImageData, preview);

                document.getElementById('webcam').classList.add('d-none');
                preview.classList.remove('d-none');
                document.getElementById('btnCapture').classList.add('d-none');
                document.getElementById('btnUpload').classList.add('d-none');
                document.getElementById('captureControls').classList.remove('d-none');
                document.getElementById('cameraLoading').classList.add('d-none');

                stopCamera();
            };
            reader.readAsDataURL(file);
        }
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
    }

    function capturePhoto() {
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('photoCanvas');
        const preview = document.getElementById('photoPreview');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        const tempImageData = canvas.toDataURL('image/jpeg', 0.8);
        applyWatermarkAndPreview(tempImageData, preview);

        video.classList.add('d-none');
        preview.classList.remove('d-none');
        document.getElementById('btnCapture').classList.add('d-none');
        document.getElementById('captureControls').classList.remove('d-none');

        stopCamera();
    }

    function retakePhoto() {
        openCameraModal(currentAttendanceId, currentMode);
    }

    async function submitAttendance() {
        const btn = document.getElementById('btnSubmitAttendance');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang gửi...';

        const data = {
            _token: '{{ csrf_token() }}',
            image: capturedImageData,
            date: '{{ $today }}'
        };

        if (currentMode === 'checkin') {
            data.latitude = currentLat;
            data.longitude = currentLng;
            data.attendance_location_id = currentLocId;
        } else {
            data.attendance_id = currentAttendanceId;
            if (currentLat && currentLng) {
                data.latitude = currentLat;
                data.longitude = currentLng;
            }
        }

        const url = currentMode === 'checkin' ?
            '{{ route('labor.attendance.check-in') }}' :
            '{{ route('labor.attendance.check-out') }}';

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                showAlert('Thành công', result.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                throw new Error(result.message || 'Có lỗi xảy ra');
            }
        } catch (err) {
            console.error(err);
            showAlert('Lỗi', err.message, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Xác nhận';
        }
    }

    function viewAttendanceImage(imageUrl, lat, lng) {
        const modal = new bootstrap.Modal(document.getElementById('viewImageModal'));
        const img = document.getElementById('attendanceImageFull');
        const spinner = document.getElementById('imageLoadingSpinner');
        const coordInfo = document.getElementById('imageCoordinatesInfo');
        const coordText = document.getElementById('imageCoordText');
        const coordMapLink = document.getElementById('imageCoordMapLink');

        img.classList.add('d-none');
        spinner.classList.remove('d-none');
        img.src = imageUrl;

        // Hiển thị tọa độ
        if (lat && lng) {
            coordText.textContent = parseFloat(lat).toFixed(6) + ', ' + parseFloat(lng).toFixed(6);
            coordMapLink.href = 'https://www.google.com/maps?q=' + lat + ',' + lng;
            coordInfo.classList.remove('d-none');
        } else {
            coordInfo.classList.add('d-none');
        }

        img.onload = function() {
            spinner.classList.add('d-none');
            img.classList.remove('d-none');
        };

        img.onerror = function() {
            spinner.innerHTML =
                '<div class="text-danger p-4"><i class="fas fa-exclamation-triangle me-2"></i> Không tìm thấy ảnh</div>';
        };

        modal.show();
    }

    // No standard forms remaining to intercept (merged into camera flow)
</script>
@endsection
