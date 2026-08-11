@extends('layouts.admin')

@section('title', 'Cài đặt Ca làm & Chấm công')

@section('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <!-- Geocoder CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <!-- Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Cài đặt Ca làm & Chấm công</h1>
            <p class="mb-0 text-muted small">Quản lý các ca làm việc và vị trí cho phép chấm công</p>
        </div>
    </div>

    @php
        // Xác định tab nào được phép xem để tự động chọn tab đầu tiên
        $firstTabId = null;
        if ($canViewGps) {
            $firstTabId = $firstTabId ?? 'gps';
        }
        if ($canViewLocation) {
            $firstTabId = $firstTabId ?? 'locations';
        }
        if (isset($canViewHolidays) && $canViewHolidays) {
            $firstTabId = $firstTabId ?? 'holidays';
        }
        if (isset($canManageTeaching) && $canManageTeaching) {
            $firstTabId = $firstTabId ?? 'teaching';
        }
        $firstTabId = $firstTabId ?? 'leave-requests';
    @endphp

    <div class="mb-4">
        <ul class="nav nav-pills nav-pills-tech" id="workShiftTabs" role="tablist">
            @if ($canViewGps)
                <li class="nav-item" role="presentation">
                    <button class="nav-link mt-2" id="gps-tab" data-bs-toggle="tab" data-bs-target="#gps" type="button"
                        role="tab">
                        <i class="fas fa-circle-check"></i> Chấm công
                    </button>
                </li>
            @endif
            @if ($canViewLocation)
                <li class="nav-item" role="presentation">
                    <button class="nav-link mt-2" id="locations-tab" data-bs-toggle="tab" data-bs-target="#locations"
                        type="button" role="tab">
                        <i class="fas fa-map-marker-alt"></i> Vị trí chấm công
                    </button>
                </li>
            @endif
            @if ($canViewHolidays)
                <li class="nav-item" role="presentation">
                    <button class="nav-link mt-2" id="holidays-tab" data-bs-toggle="tab" data-bs-target="#holidays"
                        type="button" role="tab">
                        <i class="fas fa-star"></i> Ngày Lễ
                    </button>
                </li>
            @endif
            @if ($canManageTeaching)
                <li class="nav-item" role="presentation">
                    <button class="nav-link mt-2" id="teaching-tab" data-bs-toggle="tab" data-bs-target="#teaching"
                        type="button" role="tab">
                        <i class="fas fa-chalkboard-teacher"></i> Giảng Dạy
                    </button>
                </li>
            @endif
            <li class="nav-item" role="presentation">
                <button class="nav-link mt-2" id="leave-requests-tab" data-bs-toggle="tab" data-bs-target="#leave-requests"
                    type="button" role="tab">
                    <i class="fas fa-calendar-check"></i> Đề xuất
                </button>
            </li>
            @can('create_work_shift')
                <li class="nav-item" role="presentation">
                    <button class="nav-link mt-2" id="attendance-settings-tab" data-bs-toggle="tab"
                        data-bs-target="#attendance-settings" type="button" role="tab">
                        <i class="fas fa-sliders-h"></i> Cài đặt
                    </button>
                </li>
            @endcan
        </ul>
    </div>

    <div class="tab-content" id="workShiftTabsContent">
        {{-- Tab Chấm công GPS --}}
        @if ($canViewGps)
            <div class="tab-pane fade" id="gps" role="tabpanel" tabindex="0">
                @include('admin.work_shift.tabs.attendance_gps')
            </div>
        @endif

        {{-- Tab Nơi chấm công --}}
        @if ($canViewLocation)
            <div class="tab-pane fade" id="locations" role="tabpanel" tabindex="0">
                @include('admin.work_shift.tabs.attendance_location')
            </div>
        @endif

        {{-- Tab Ngày Lễ --}}
        @if ($canViewHolidays)
            <div class="tab-pane fade" id="holidays" role="tabpanel" tabindex="0">
                @include('admin.work_shift.tabs.tab_holidays')
            </div>
        @endif

        @if ($canManageTeaching)
            <div class="tab-pane fade" id="teaching" role="tabpanel" tabindex="0">
                @include('admin.work_shift.tabs.tab_teaching')
            </div>
        @endif

        {{-- Tab Đề xuất nghỉ phép --}}
        <div class="tab-pane fade" id="leave-requests" role="tabpanel" tabindex="0">
            @include('admin.work_shift.tabs.tab_leave_requests')
        </div>

        {{-- Tab Cài đặt Giờ vào làm --}}
        @can('create_work_shift')
            <div class="tab-pane fade" id="attendance-settings" role="tabpanel" tabindex="0">
                @include('admin.work_shift.tabs.attendance_settings')
            </div>
        @endcan
    </div>

    <!-- Global Image Viewer Modal -->
    <div class="modal fade" id="viewImageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-dark text-white border-0 py-3">
                    <h6 class="modal-title fw-bold m-0"><i class="fas fa-image me-2 text-primary"></i>Xem hình ảnh
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 bg-light text-center" style="min-height: 300px;">
                    <img id="globalImageViewerFull" src="" class="img-fluid w-100 shadow-sm"
                        style="max-height: 80vh; object-fit: contain;">
                    <div id="imageViewerSpinner" class="py-5">
                        <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <!-- Geocoder JS -->
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <!-- Tom Select Library -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>

    <script>
        const firstTabId = '{{ $firstTabId }}';

        document.addEventListener('DOMContentLoaded', function() {
            var triggerTabList = [].slice.call(document.querySelectorAll('#workShiftTabs button'));

            triggerTabList.forEach(function(triggerEl) {
                triggerEl.addEventListener('show.bs.tab', function(event) {
                    let targetId = triggerEl.getAttribute('data-bs-target');
                    localStorage.setItem('activeWorkShiftTab', targetId);

                    // Cập nhật URL với query param ?tab=
                    let tabName = targetId.replace('#', '');
                    let url = new URL(window.location.href);
                    url.searchParams.set('tab', tabName);
                    window.history.pushState({}, '', url);
                });
            });

            // Ưu tiên đọc từ URL query parameter trước
            const urlParams = new URLSearchParams(window.location.search);
            const tabFromUrl = urlParams.get('tab');

            let tabToActivate = null;

            if (tabFromUrl) {
                tabToActivate = document.querySelector('#workShiftTabs button[data-bs-target="#' + tabFromUrl +
                    '"]');
            } else if (urlParams.has('lr_id')) {
                tabToActivate = document.querySelector('#workShiftTabs button[data-bs-target="#leave-requests"]');
            }

            // Nếu không có URL param → luôn vào tab Chấm công (gps) nếu có, rồi mới fallback
            if (!tabToActivate) {
                tabToActivate = document.querySelector('#workShiftTabs button[data-bs-target="#gps"]') ||
                    (firstTabId ? document.querySelector('#workShiftTabs button[data-bs-target="#' + firstTabId +
                        '"]') : null);
            }

            if (tabToActivate) {
                var tab = new bootstrap.Tab(tabToActivate);
                tab.show();

                // Cập nhật URL nếu chưa có tab param
                if (!tabFromUrl) {
                    let tabName = tabToActivate.getAttribute('data-bs-target').replace('#', '');
                    let url = new URL(window.location.href);
                    url.searchParams.set('tab', tabName);
                    window.history.replaceState({}, '', url);
                }
            }
        });

        function viewGlobalImage(imageUrl) {
            const modal = new bootstrap.Modal(document.getElementById('viewImageModal'));
            const img = document.getElementById('globalImageViewerFull');
            const spinner = document.getElementById('imageViewerSpinner');

            img.classList.add('d-none');
            spinner.classList.remove('d-none');
            img.src = imageUrl;

            img.onload = function() {
                spinner.classList.add('d-none');
                img.classList.remove('d-none');
            };

            img.onerror = function() {
                spinner.innerHTML = '<span class="text-muted p-5 d-block">Không thể tải hình ảnh</span>';
            };

            modal.show();
        }
    </script>
@endsection
