@extends('layouts.admin')

@section('title', 'Chi tiết kho: ' . $warehouse->name)

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1 text-primary">{{ $warehouse->name }}</h3>
                <p class="text-muted small mb-0">Quản lý nhập xuất và tồn kho hàng hóa: <strong>{{ $warehouse->item_name ?: 'Chưa thiết lập' }}</strong></p>
            </div>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.warehouses.destroy', $warehouse) }}" method="POST" onsubmit="return confirm('Xóa kho này sẽ mất vĩnh viễn toàn bộ lịch sử nhập xuất? Bạn có chắc chắn?')">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-4 shadow-sm fw-bold">
                        <i class="fas fa-trash-alt me-2"></i> Xóa kho
                    </button>
                </form>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#configWarehouseModal">
                    <i class="fas fa-cog me-2"></i> Cấu hình hàng hóa
                </button>
                @if($warehouse->item_name)
                    <button type="button" class="btn btn-outline-warning rounded-pill px-4 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                        <i class="fas fa-adjust me-2"></i> Điều chỉnh tồn kho
                    </button>
                    <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addRecordModal">
                        <i class="fas fa-plus me-2"></i> Thêm phiếu mới
                    </button>
                @endif
            </div>
        </div>

        @if(!$warehouse->item_name)
            <div class="alert alert-info rounded-4 border-0 shadow-sm p-4 text-center">
                <i class="fas fa-info-circle fa-3x mb-3 opacity-50"></i>
                <h5>Kho chưa được cấu hình!</h5>
                <p>Vui lòng nhấn vào nút <strong>"Cấu hình hàng hóa"</strong> để thiết lập tên sản phẩm và các kích thước (size) cần quản lý.</p>
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Bảng theo dõi xuất nhập tồn</h6>
                        <div class="d-flex align-items-center gap-2">
                            <div class="position-relative">
                                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                <input type="text" id="warehouseSearch" class="form-control form-control-sm rounded-pill ps-5 border-0 bg-light" 
                                    placeholder="Tìm kiếm phiếu, nội dung..." style="width: 250px;" onkeyup="filterWarehouseRecords()">
                            </div>
                            <div class="btn-group">
                                <button class="btn btn-light btn-sm rounded-pill px-3 me-2" type="button" data-bs-toggle="modal" data-bs-target="#importWarehouseModal">
                                    <i class="fas fa-file-import me-2 text-primary"></i> Nhập Excel
                                </button>
                                <button class="btn btn-light btn-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-download me-2"></i> Xuất dữ liệu
                                </button>
                                <ul class="dropdown-menu border-0 shadow">
                                    <li><a class="dropdown-item" href="{{ route('admin.warehouses.export-template', $warehouse) }}">
                                        <i class="far fa-file-alt me-2 text-info"></i> Tải file mẫu
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.warehouses.export-data', $warehouse) }}">
                                        <i class="far fa-file-excel me-2 text-success"></i> Export Excel
                                    </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive shadow-sm" style="max-height: 70vh; overflow: auto;">
                        <table class="table table-bordered align-middle text-center mb-0" style="min-width: 1500px; font-size: 0.85rem;">
                            <thead class="bg-light sticky-top" style="z-index: 10; top: 0;">
                                {{-- Row 1: Main Chapters --}}
                                <tr class="bg-info bg-opacity-10 text-uppercase fw-bold" style="border-bottom: 2px solid #dee2e6;">
                                    <th rowspan="3" style="width: 40px;">STT</th>
                                    <th rowspan="3" style="width: 80px;">Số phiếu</th>
                                    <th rowspan="3" style="width: 100px;">Ngày</th>
                                    <th rowspan="3" style="width: 200px;">Nội dung</th>
                                    <th rowspan="3" style="width: 150px;">Học viên/CBNV</th>
                                    <th rowspan="3" style="width: 120px;">Lớp/Phòng ban</th>
                                    <th rowspan="3" style="width: 80px;">Diện CT</th>
                                    
                                    @php $sizeCount = count($allSizes); @endphp
                                    <th colspan="{{ $sizeCount }}" class="bg-success bg-opacity-10 text-success border-bottom-0">NHẬP {{ $warehouse->item_name }}</th>
                                    <th colspan="{{ $sizeCount }}" class="bg-danger bg-opacity-10 text-danger border-bottom-0">XUẤT {{ $warehouse->item_name }}</th>
                                    <th colspan="{{ $sizeCount }}" class="bg-warning bg-opacity-10 text-warning border-bottom-0">TỒN {{ $warehouse->item_name }}</th>

                                    <th rowspan="3" style="width: 120px;">Người xuất</th>
                                    <th rowspan="3" style="width: 120px;">Người nhận</th>
                                    <th rowspan="3" style="width: 60px;"><i class="fas fa-ellipsis-v"></i></th>
                                </tr>
                                
                                {{-- Row 2: Size Groups --}}
                                <tr class="bg-white">
                                    @foreach(['in', 'out', 'stock'] as $type)
                                        @foreach($warehouse->sizes_config as $group)
                                            <th colspan="{{ count($group['sizes']) ?: 1 }}" 
                                                rowspan="{{ count($group['sizes']) ? 1 : 2 }}"
                                                class="small fw-bold border-top-0 py-1">
                                                {{ $group['name'] }}
                                            </th>
                                        @endforeach
                                    @endforeach
                                </tr>
                                
                                {{-- Row 3: Individual Sizes --}}
                                <tr class="bg-light">
                                    @foreach(['in', 'out', 'stock'] as $type)
                                        @foreach($warehouse->sizes_config as $group)
                                            @foreach($group['sizes'] as $size)
                                                <th class="py-1" style="width: 45px; font-size: 0.70rem;">{{ $size }}</th>
                                            @endforeach
                                        @endforeach
                                    @endforeach
                                </tr>
                                
                                {{-- Summary row (TỔNG CỘNG) at the TOP --}}
                        @if($records->count() > 0)
                            <tr class="bg-white fw-bold shadow-sm border-bottom-2 text-dark" style="border-bottom: 2px solid #4e73df !important;">
                                <td colspan="7" class="text-end py-3 px-3 bg-light text-primary">TỔNG CỘNG:</td>
                                
                                {{-- Total In --}}
                                @foreach($allSizes as $s)
                                    <td class="text-success py-3">{{ number_format($records->sum(fn($r) => $r->in_data[$s['key']] ?? 0)) }}</td>
                                @endforeach

                                {{-- Total Out --}}
                                @foreach($allSizes as $s)
                                    <td class="text-danger py-3">{{ number_format($records->sum(fn($r) => $r->out_data[$s['key']] ?? 0)) }}</td>
                                @endforeach

                                {{-- Current Stock (Latest record) --}}
                                @php
                                    $latest = $records->first();
                                @endphp
                                @foreach($allSizes as $s)
                                    <td class="text-primary bg-warning bg-opacity-25 py-3">{{ number_format($latest->stock_data[$s['key']] ?? 0) }}</td>
                                @endforeach

                                <td colspan="3" class="bg-light"></td>
                            </tr>
                        @endif
                    </thead>
                            <tbody id="warehouseTableBody">
                                @forelse($records as $index => $record)
                                    <tr>
                                        <td class="fw-bold">{{ $index + 1 }}</td>
                                        <td>{{ $record->voucher_no }}</td>
                                        <td>{{ $record->date ? $record->date->format('d/m/Y') : '-' }}</td>
                                        <td class="text-start truncate-text" title="{{ $record->content }}">{{ $record->content }}</td>
                                        <td class="fw-bold text-primary">{{ $record->target_name }}</td>
                                        <td>{{ $record->target_detail }}</td>
                                        <td><span class="badge bg-light text-dark">{{ $record->program }}</span></td>
                                        
                                        {{-- In Data --}}
                                        @foreach($allSizes as $s)
                                            <td class="bg-success bg-opacity-5">{{ $record->in_data[$s['key']] ?? '' }}</td>
                                        @endforeach
                                        
                                        {{-- Out Data --}}
                                        @foreach($allSizes as $s)
                                            <td class="bg-danger bg-opacity-5">{{ $record->out_data[$s['key']] ?? '' }}</td>
                                        @endforeach
                                        
                                        {{-- Stock Data --}}
                                        @foreach($allSizes as $s)
                                            <td class="bg-warning bg-opacity-10 fw-bold">{{ $record->stock_data[$s['key']] ?? 0 }}</td>
                                        @endforeach

                                        <td>{{ $record->exporter }}</td>
                                        <td>{{ $record->receiver }}</td>
                                        <td class="text-nowrap text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button type="button" class="btn btn-link text-warning p-0" title="Chỉnh sửa"
                                                    onclick='editRecord(@json($record))'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                @if(!empty($record->out_data) && collect($record->out_data)->filter()->sum() > 0)
                                                    <a href="{{ route('admin.warehouses.records.print', [$warehouse, $record]) }}" target="_blank" class="btn btn-link text-info p-0" title="In phiếu">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                @endif
                                                <form action="{{ route('admin.warehouses.records.destroy', [$warehouse, $record]) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa phiếu này? Hệ thống sẽ tự động tính lại tồn kho cho các phiếu sau.')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-link text-danger p-0" title="Xóa"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ 10 + (count($allSizes) * 3) }}" class="py-5 text-muted text-center">Chưa có dữ liệu giao dịch hóa đơn.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Modals (Config & Add Record) -->
    @include('admin.warehouses.partials.modals')
    @include('admin.warehouses.partials.import_modal')

    <script>
        function filterWarehouseRecords() {
            const input = document.getElementById('warehouseSearch');
            const filter = input.value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            const tbody = document.getElementById('warehouseTableBody');
            if(!tbody) return;
            const rows = tbody.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                if(cells.length < 2) continue; // Skip empty rows or loaders
                
                let found = false;
                // Track columns to search: Số phiếu (1), Nội dung (3), Học viên (4), Lớp (5), Chương trình (6)
                const searchCols = [1, 3, 4, 5, 6];
                
                for (let j of searchCols) {
                    if (cells[j]) {
                        const txtValue = cells[j].textContent || cells[j].innerText;
                        const normalizedValue = txtValue.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                        if (normalizedValue.indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                rows[i].style.display = found ? "" : "none";
            }
        }

        function editRecord(record) {
            const form = document.getElementById('editRecordForm');
            const warehouseId = '{{ $warehouse->id }}';
            form.action = `/admin/warehouses/${warehouseId}/records/${record.id}`;

            // Fill meta data
            document.getElementById('edit_voucher_no').value = record.voucher_no || '';
            document.getElementById('edit_date').value = record.date ? record.date.split('T')[0] : '';
            document.getElementById('edit_content').value = record.content || '';
            document.getElementById('edit_target_name').value = record.target_name || '';
            document.getElementById('edit_target_detail').value = record.target_detail || '';
            document.getElementById('edit_program').value = record.program || '';
            document.getElementById('edit_exporter').value = record.exporter || '';
            document.getElementById('edit_receiver').value = record.receiver || '';

            // Set In/Out data
            const inData = record.in_data || {};
            const outData = record.out_data || {};

            // Clear values first
            const allInputs = form.querySelectorAll('input[type="number"]');
            allInputs.forEach(input => input.value = '');

            for (const key in inData) {
                const input = document.getElementById(`edit_in_${key}`);
                if (input) input.value = inData[key] || '';
            }
            for (const key in outData) {
                const input = document.getElementById(`edit_out_${key}`);
                if (input) input.value = outData[key] || '';
            }

            // Show Modal
            const editModal = new bootstrap.Modal(document.getElementById('editRecordModal'));
            editModal.show();
        }
    </script>

    <style>
        .truncate-text {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .table-responsive::-webkit-scrollbar {
            height: 10px;
            width: 10px;
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 5px;
        }
        .bg-opacity-5 { --bs-bg-opacity: 0.05; }
        .bg-opacity-10 { --bs-bg-opacity: 0.1; }
        #warehouseTableBody tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
        }
    </style>
@endsection
