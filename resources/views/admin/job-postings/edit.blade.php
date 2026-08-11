@extends('layouts.admin')

@section('title', 'Cập nhật tin tuyển dụng')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<style>
    .ts-control { border-radius: 8px !important; min-height: 40px; }
    .ts-dropdown { border-radius: 8px !important; box-shadow: 0 8px 24px rgba(0,0,0,.1); }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">Cập nhật tin tuyển dụng</h1>
        <p class="mb-0 text-muted small">Chỉnh sửa: <strong>{{ $jobPosting->name }}</strong></p>
    </div>
    <a href="{{ route('admin.job-postings.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="fas fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

<form action="{{ route('admin.job-postings.update', $jobPosting) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.job-postings._form')
</form>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2/dist/js/tom-select.complete.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
    new TomSelect('#manager-select', {
        maxItems: 1,
        allowEmptyOption: true,
        placeholder: 'Tìm người quản lý...',
        searchField: ['text'],
        render: {
            option: function(data, escape) {
                if (!data.value) return `<div class="text-muted">${escape(data.text)}</div>`;
                const initials = escape(data.text).trim().split(' ').pop().substring(0, 2).toUpperCase();
                return `<div class="d-flex align-items-center gap-2 py-1">
                    <span class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold"
                          style="width:28px;height:28px;font-size:.65rem;flex-shrink:0;">${initials}</span>
                    <span class="fw-semibold">${escape(data.text)}</span>
                </div>`;
            },
            item: function(data, escape) {
                return `<div>${escape(data.text)}</div>`;
            }
        }
    });

    // Leaflet Map Initialization
    let locationMap, locationMarker;
    document.addEventListener('DOMContentLoaded', function() {
        let latInputs = document.getElementById('loc_lat');
        let lngInputs = document.getElementById('loc_lng');
        let defaultLat = 10.82309890;
        let defaultLng = 106.62966380;
        let lat = parseFloat(latInputs.value);
        let lng = parseFloat(lngInputs.value);
        if(isNaN(lat)) lat = defaultLat;
        if(isNaN(lng)) lng = defaultLng;

        locationMap = L.map('locationMap').setView([lat, lng], 12);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(locationMap);

        const geocoderStyle = document.createElement('style');
        geocoderStyle.innerHTML = '.leaflet-control-geocoder-alternatives { z-index: 9999 !important; } .leaflet-container { cursor: crosshair !important; }';
        document.head.appendChild(geocoderStyle);

        L.Control.geocoder({
            defaultMarkGeocode: false,
            collapsed: false,
            placeholder: 'Tìm kiếm địa chỉ...'
        }).on('markgeocode', function(e) {
            var latlng = e.geocode.center;
            updateMapMarker(latlng.lat, latlng.lng);
            locationMap.fitBounds(e.geocode.bbox);
        }).addTo(locationMap);

        locationMap.on('click', function(e) {
            updateMapMarker(e.latlng.lat, e.latlng.lng);
        });

        if (!isNaN(parseFloat(latInputs.value)) && !isNaN(parseFloat(lngInputs.value))) {
            updateMapMarker(lat, lng);
            locationMap.setView([lat, lng], 16);
        }
    });

    function updateMapMarker(lat, lng) {
        document.getElementById('loc_lat').value = lat.toFixed(8);
        document.getElementById('loc_lng').value = lng.toFixed(8);
        if (!locationMarker) {
            locationMarker = L.marker([lat, lng]).addTo(locationMap);
        } else {
            locationMarker.setLatLng([lat, lng]);
        }
    }

    function getCurrentLocationMap() {
        if (navigator.geolocation) {
            const btn = document.getElementById('btnGetCurrentLoc');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang tìm...';
            btn.classList.add('disabled');
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                updateMapMarker(lat, lng);
                if(locationMap) locationMap.setView([lat, lng], 16);
                btn.innerHTML = originalText;
                btn.classList.remove('disabled');
            }, function(error) {
                alert("Không thể lấy vị trí hiện tại.");
                btn.innerHTML = originalText;
                btn.classList.remove('disabled');
            }, { enableHighAccuracy: true, timeout: 10000 });
        } else {
            alert("Trình duyệt không hỗ trợ Geolocation.");
        }
    }
</script>
@endsection
