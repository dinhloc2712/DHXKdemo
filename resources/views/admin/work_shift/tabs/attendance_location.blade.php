<!-- Attendance Location Content -->
<div class="tech-card h-100">
    <div class="tech-header" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); padding: 20px 25px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h6 class="mb-0 fw-bold text-white d-flex align-items-center">
                <i class="fas fa-map-marked-alt me-2 bg-white bg-opacity-25 rounded-circle p-2" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"></i>
                Danh sách Nơi chấm công
            </h6>

            <form method="GET" action="{{ url('admin/work-shifts') }}" class="d-flex align-items-center flex-wrap gap-2">
                <input type="hidden" name="tab" value="locations">
                {{-- Per Page --}}
                <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                    <small class="text-muted fw-bold me-2 text-uppercase" style="font-size: 0.65rem;">Hiển thị</small>
                    <select name="per_page_loc" class="form-select form-select-sm border-0 bg-transparent fw-bold text-dark py-0 pe-4" style="width: auto; box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                        <option value="20" {{ request('per_page_loc') == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page_loc') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page_loc') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>

                {{-- Search --}}
                <div class="bg-white rounded-pill shadow-sm" style="flex: 1; min-width: 200px; max-width: 300px;">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3" style="z-index: 5;"></i>
                        <input type="text" name="search_loc" class="form-control form-select-sm border-0 bg-transparent rounded-pill ps-5 pe-3 py-2" placeholder="Tìm tên vị trí..." value="{{ request('search_loc') }}">
                    </div>
                </div>

                {{-- Add Button --}}
                @can('create_attendance_location')
                <a href="javascript:void(0)" class="text-white fw-bold px-2 text-decoration-none d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#locationModal" onclick="resetLocationForm()">
                    <i class="fas fa-plus me-1"></i> Thêm mới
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
                        <th class="ps-4">Tên Vị trí</th>
                        <th>Mô tả</th>
                        <th>Tọa độ (Lat, Lng)</th>
                        <th>Bán kính (m)</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locations ?? [] as $loc)
                    <tr>
                        <td class="ps-4 fw-bold text-dark">{{ $loc->name }}</td>
                        <td><small class="text-muted">{{ Str::limit($loc->description, 50) }}</small></td>
                        <td>
                            <code>{{ $loc->latitude }}, {{ $loc->longitude }}</code>
                            <a href="https://maps.google.com/?q={{ $loc->latitude }},{{ $loc->longitude }}" target="_blank" class="ms-1 text-primary text-decoration-none" title="Xem trên bản đồ"><i class="fas fa-external-link-alt small"></i></a>
                        </td>
                        <td><span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill small fw-bold">{{ $loc->radius }} m</span></td>
                        <td class="text-end pe-4">
                            @can('update_attendance_location')
                            <button type="button" class="btn btn-sm btn-outline-info rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" onclick="editLocation({{ $loc->toJson() }})" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </button>
                            @endcan
                            
                            @can('delete_attendance_location')
                            <form action="{{ url('admin/attendance-locations/' . ($loc->id ?? 0)) }}" method="POST" class="d-inline-block" id="delete-location-{{ $loc->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" onclick="confirmDeleteLocation({{ $loc->id }})" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <div class="bg-light rounded-circle p-4 mb-3">
                                    <i class="fas fa-map-marker-alt fa-3x text-secondary opacity-50"></i>
                                </div>
                                <h6 class="text-muted fw-bold">Không tìm thấy vị trí chấm công nào</h6>
                                <p class="text-muted small mb-0">Thử thay đổi bộ lọc hoặc thêm vị trí mới.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Thêm/Sửa Vị Trí -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 px-4 py-4" style="background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%); border-radius: 16px 16px 0 0;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-1" id="locationModalTitle"><i class="fas fa-map-marker-alt me-2"></i>Thêm Vị trí chấm công mới</h5>
                    <p class="small text-white-50 mb-0">Thiết lập tọa độ và bán kính cho địa điểm chấm công</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="locationForm" action="{{ url('admin/attendance-locations') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="locationMethod" value="POST">
                    <input type="hidden" name="id" id="locationId">

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Tên chi nhánh/vị trí <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="loc_name" class="form-control bg-light border-0 px-3 py-2" required placeholder="Vd: Văn phòng chính, Công trường A...">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Vĩ độ (Latitude) <span class="text-danger">*</span></label>
                            <input type="number" step="0.00000001" name="latitude" id="loc_lat" class="form-control bg-light border-0 px-3 py-2" required placeholder="10.82309890">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Kinh độ (Longitude) <span class="text-danger">*</span></label>
                            <input type="number" step="0.00000001" name="longitude" id="loc_lng" class="form-control bg-light border-0 px-3 py-2" required placeholder="106.62966380">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Bán kính (m) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="radius" id="loc_radius" class="form-control bg-light border-0 px-3 py-2" value="50" min="1" required>
                                <span class="input-group-text border-0 bg-secondary text-white fw-bold">mét</span>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold text-muted small text-uppercase">Mô tả thêm</label>
                            <textarea name="description" id="loc_desc" class="form-control bg-light border-0 px-3 py-2" rows="2" placeholder="Địa chỉ chi tiết hoặc ghi chú về vị trí này"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-0">Bản đồ (Click để chọn vị trí) <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" onclick="getCurrentLocationMap()" id="btnGetCurrentLoc">
                                    <i class="fas fa-crosshairs me-1"></i> Vị trí của tôi
                                </button>
                            </div>
                            <div id="locationMap" style="height: 350px; width: 100%; border-radius: 12px; border: 2px solid #e3e6f0; z-index: 1;"></div>
                            <small class="text-muted mt-2 d-inline-block"><i class="fas fa-info-circle text-info me-1"></i> Tìm kiếm địa chỉ ở góc trên bên phải bản đồ, hoặc click trực tiếp vào bản đồ để ghim tọa độ mong muốn.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold"><i class="fas fa-save me-1"></i> Lưu lại</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let locationMap, locationMarker;

    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('locationModal');
        if (modalEl) {
            modalEl.addEventListener('shown.bs.modal', function () {
                if (!locationMap) {
                    locationMap = L.map('locationMap').setView([10.82309890, 106.62966380], 12);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(locationMap);

                    // Add CSS override for geocoder inside modal
                    const geocoderStyle = document.createElement('style');
                    geocoderStyle.innerHTML = '.leaflet-control-geocoder-alternatives { z-index: 9999 !important; } .leaflet-container { cursor: crosshair !important; }';
                    document.head.appendChild(geocoderStyle);

                    L.Control.geocoder({
                        defaultMarkGeocode: false,
                        collapsed: false, // Always show the search bar
                        placeholder: 'Tìm kiếm địa chỉ...'
                    }).on('markgeocode', function(e) {
                        var latlng = e.geocode.center;
                        updateMapMarker(latlng.lat, latlng.lng);
                        locationMap.fitBounds(e.geocode.bbox);
                    }).addTo(locationMap);

                    locationMap.on('click', function(e) {
                        updateMapMarker(e.latlng.lat, e.latlng.lng);
                    });
                } else {
                    locationMap.invalidateSize();
                }

                // If editing and has coordinates, map will try to set it
                let lat = parseFloat(document.getElementById('loc_lat').value);
                let lng = parseFloat(document.getElementById('loc_lng').value);
                
                if (!isNaN(lat) && !isNaN(lng)) {
                    updateMapMarker(lat, lng);
                    locationMap.setView([lat, lng], 16);
                } else if(locationMarker) {
                    locationMap.removeLayer(locationMarker);
                    locationMarker = null;
                }
            });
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
                if(locationMap) {
                    locationMap.setView([lat, lng], 16);
                }
                
                btn.innerHTML = originalText;
                btn.classList.remove('disabled');
            }, function(error) {
                console.error("Error getting location: ", error);
                alert("Không thể tự động lấy vị trí do trình duyệt từ chối hoặc bị lỗi. Vui lòng cấp quyền truy cập vị trí trên trình duyệt hoặc thu phóng bản đồ bằng tay.");
                btn.innerHTML = originalText;
                btn.classList.remove('disabled');
            }, {
                enableHighAccuracy: true,
                timeout: 10000
            });
        } else {
            alert("Trình duyệt của bạn không hỗ trợ tự động lấy vị trí.");
        }
    }

    function resetLocationForm() {
        document.getElementById('locationForm').reset();
        document.getElementById('locationForm').action = "{{ url('admin/attendance-locations') }}";
        document.getElementById('locationMethod').value = "POST";
        document.getElementById('locationId').value = "";
        document.getElementById('locationModalTitle').innerHTML = '<i class="fas fa-map-marker-alt text-success me-2"></i>Thêm Vị trí chấm công mới';
        document.getElementById('loc_radius').value = 50;
    }

    function editLocation(loc) {
        resetLocationForm();
        document.getElementById('locationModalTitle').innerHTML = '<i class="fas fa-edit text-info me-2"></i>Cập nhật Vị trí';
        document.getElementById('locationForm').action = `/admin/attendance-locations/${loc.id}`;
        document.getElementById('locationMethod').value = "PUT";
        
        document.getElementById('locationId').value = loc.id;
        document.getElementById('loc_name').value = loc.name;
        document.getElementById('loc_lat').value = loc.latitude;
        document.getElementById('loc_lng').value = loc.longitude;
        document.getElementById('loc_radius').value = loc.radius;
        document.getElementById('loc_desc').value = loc.description || '';

        new bootstrap.Modal(document.getElementById('locationModal')).show();
    }

    function confirmDeleteLocation(id) {
        Swal.fire({
            title: 'Khẳng định xóa?',
            text: "Sẽ xóa vĩnh viễn vị trí này!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-location-' + id).submit();
            }
        });
    }
</script>
