@extends('layouts.admin')

@section('title', 'Thêm Phiếu Thu/Chi')

@section('content')

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Thêm Phiếu Thu / Chi</h1>
            <p class="text-muted small mb-0">Tạo phiếu thu hoặc phiếu chi mới trong hệ thống</p>
        </div>
        <a href="{{ route('admin.finance.index') }}" class="btn btn-tech-outline">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <form action="{{ route('admin.finance.store') }}" method="POST">
        @csrf
        <input type="hidden" name="reference_type" id="referenceType" value="{{ old('reference_type') }}">
        <input type="hidden" name="person_type" id="hiddenPersonType" value="{{ old('person_type', $prefill['person_type'] ?? 'external') }}">
        <input type="hidden" name="worker_id" id="hiddenWorkerId" value="{{ old('worker_id', $prefill['worker_id'] ?? '') }}">

        {{-- === CARD 1: LOẠI PHIẾU + NGÀY + TRẠNG THÁI === --}}
        <div class="tech-card mb-4">
            <div class="tech-header">
                <i class="fas fa-file-invoice me-2"></i>
                Thông tin chung
            </div>
            <div class="card-body p-4">
                <div class="row g-4 align-items-end">
                    {{-- Loại phiếu --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">
                            Loại phiếu <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-2 mt-1">
                            <label for="typeIncome" class="flex-fill">
                                <input type="radio" name="type" id="typeIncome" value="income"
                                    class="d-none finance-type-radio"
                                    {{ old('type', 'income') == 'income' ? 'checked' : '' }}>
                                <div class="finance-type-card text-center py-3 rounded-3 border fw-bold small"
                                    style="cursor:pointer;">
                                    <i class="fas fa-arrow-circle-down fa-lg d-block mb-2"></i>
                                    Phiếu Thu
                                </div>
                            </label>
                            <label for="typeExpense" class="flex-fill">
                                <input type="radio" name="type" id="typeExpense" value="expense"
                                    class="d-none finance-type-radio" {{ old('type') == 'expense' ? 'checked' : '' }}>
                                <div class="finance-type-card text-center py-3 rounded-3 border fw-bold small"
                                    style="cursor:pointer;">
                                    <i class="fas fa-arrow-circle-up fa-lg d-block mb-2"></i>
                                    Phiếu Chi
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Ngày ghi nhận --}}
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="date" name="transaction_date" id="transDate"
                                class="form-control @error('transaction_date') is-invalid @enderror"
                                value="{{ old('transaction_date', now()->format('Y-m-d')) }}" required>
                            <label for="transDate">Ngày ghi nhận <span class="text-danger">*</span></label>
                            @error('transaction_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Trạng thái --}}
                    <div class="col-md-4">
                        <div class="form-floating">
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror"
                                required>
                                <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Chờ
                                    duyệt</option>
                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Đã duyệt
                                </option>
                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Từ chối
                                </option>
                            </select>
                            <label for="status">Trạng thái <span class="text-danger">*</span></label>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- === BẢNG AUTO-FILL TỪ ĐỀ XUẤT === --}}
        <div class="tech-card mb-4" style="border-left: 4px solid #4e73df;">
            <div class="card-body p-3">
                <label class="form-label fw-bold text-primary mb-2" for="proposalSelect">
                    <i class="fas fa-magic me-1"></i> Chọn Đề xuất đăng kiểm để tự động điền thông tin phiếu thu
                </label>
                <select id="proposalSelect" class="form-select"
                    placeholder="Tìm kiếm theo mã, tên tàu, hoặc tên đề xuất...">
                    <option value="">-- Không chọn (Nhập tay) --</option>
                    @foreach ($proposals as $p)
                        <option value="{{ $p->id }}" data-amount="{{ $p->amount }}"
                            data-customer="{{ optional($p->ship)->owner_name ?? '' }}"
                            data-address="{{ collect([optional($p->ship)->address, optional($p->ship)->ward_id, optional($p->ship)->province_id])->filter()->implode(', ') }}"
                            data-title="{{ $p->title }}">
                            Mã ĐX: {{ $p->id }} - {{ $p->title }}
                            ({{ number_format($p->amount, 0, ',', '.') }} đ) - HĐ: {{ $p->created_at->format('d/m/Y') }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- === CARD 2: THÔNG TIN CHI TIẾT (2 CỘT) === --}}
        <div class="tech-card mb-4">
            <div class="tech-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                <i class="fas fa-user-edit me-2"></i>
                Thông tin người nộp / nhận
            </div>
            <div class="card-body p-4">
                <div class="row g-0">

                    {{-- CỘT TRÁI --}}
                    <div class="col-md-7 pe-md-4" style="border-right: 1px solid #eaecf4;">

                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase text-muted">
                                    Loại người nộp/nhận
                                </label>
                                <div class="d-flex gap-4 mt-1">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="person_type" id="personTypeExternal"
                                            value="external" {{ old('person_type', $prefill['person_type'] ?? 'external') == 'external' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="personTypeExternal">
                                            Người ngoài
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="person_type"
                                            id="personTypeEmployee" value="employee"
                                            {{ old('person_type', $prefill['person_type'] ?? '') == 'employee' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="personTypeEmployee">
                                            Nhân viên
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="person_type"
                                            id="personTypeStudent" value="student"
                                            {{ old('person_type', $prefill['person_type'] ?? '') == 'student' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="personTypeStudent">
                                            Học viên
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="person_type"
                                            id="personTypeWorker" value="worker"
                                            {{ old('person_type', $prefill['person_type'] ?? '') == 'worker' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-success" for="personTypeWorker">
                                            <i class="fas fa-hard-hat me-1"></i>Lao động
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="customer_name" id="customerName"
                                        class="form-control @error('customer_name') is-invalid @enderror"
                                        value="{{ old('customer_name', $prefill['customer_name'] ?? '') }}" placeholder="Họ tên...">
                                    <label for="customerName">Họ tên người nộp/nhận <span
                                            class="text-danger">*</span></label>
                                    @error('customer_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" name="address" id="address" class="form-control"
                                        value="{{ old('address') }}" placeholder="Địa chỉ...">
                                    <label for="address">Địa chỉ</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-7">
                                <div class="form-floating">
                                    <input type="text" name="company_name" id="companyName" class="form-control"
                                        value="{{ old('company_name') }}" placeholder="Công ty...">
                                    <label for="companyName">Đơn vị (Company)</label>
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="form-floating">
                                    <input type="text" name="tax_code" id="taxCode" class="form-control"
                                        value="{{ old('tax_code') }}" placeholder="MST...">
                                    <label for="taxCode">Mã số thuế</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">
                                Nội dung / Lý do <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                rows="4" placeholder="Nhập nội dung phiếu..."
                                style="border: 2px solid #eaecf4; border-radius: 12px; font-weight: 500; color: #5a5c69; resize: vertical;">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Hình thức thanh toán --}}
                        <div>
                            <label class="form-label fw-bold small text-uppercase text-muted">Hình thức thanh toán</label>
                            <div class="d-flex gap-4 mt-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payCash"
                                        value="cash" {{ old('payment_method', 'cash') == 'cash' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="payCash">
                                        <i class="fas fa-money-bill-wave me-1 text-success"></i> Tiền mặt
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method"
                                        id="payTransfer" value="transfer"
                                        {{ old('payment_method') == 'transfer' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="payTransfer">
                                        <i class="fas fa-university me-1 text-primary"></i> Chuyển khoản
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CỘT PHẢI --}}
                    <div class="col-md-5 ps-md-4 pt-3 pt-md-0">
 
                        {{-- Số tiền --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted d-block text-end">
                                Số tiền <span class="text-danger">*</span>
                            </label>
                            <div class="rounded-3 p-3 text-end" style="background: #f8f9fc; border: 2px solid #eaecf4;">
                                <div class="text-muted mb-1"
                                    style="font-size: 0.7rem; letter-spacing: 1px; text-transform: uppercase;">Tổng số tiền
                                </div>
                                <input type="text" id="amountInput"
                                    class="border-0 bg-transparent text-end fw-bold w-100 @error('amount') is-invalid @enderror"
                                    style="font-size: 2.2rem; color: #4e73df; outline: none; line-height: 1.2;"
                                    value="{{ old('amount') ? number_format(old('amount'), 0, '', '.') : '0' }}" required placeholder="0">
                                <input type="hidden" name="amount" id="amountInputRaw" value="{{ old('amount', 0) }}">
                                <div class="text-muted mt-1" id="amountWords"
                                    style="font-size: 0.72rem; min-height: 16px;"></div>
                            </div>
                        </div>

                        {{-- Đơn vị tiền tệ --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted" for="currencySelect">
                                Đơn vị tiền tệ <span class="text-danger">*</span>
                            </label>
                            <select name="currency" id="currencySelect" class="form-select @error('currency') is-invalid @enderror" required>
                                <option value="VND" {{ old('currency', 'VND') == 'VND' ? 'selected' : '' }}>VND (Việt Nam Đồng)</option>
                                <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD (Đô la Mỹ)</option>
                                <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                                @if(old('currency') && !in_array(old('currency'), ['VND', 'USD', 'EUR']))
                                    <option value="{{ old('currency') }}" selected>{{ old('currency') }}</option>
                                @endif
                            </select>
                            @error('currency')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Mã tham chiếu --}}
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="text" name="reference_id" id="referenceId" class="form-control"
                                    value="{{ old('reference_id') }}" placeholder="Số biên lai...">
                                <label for="referenceId">Mã tham chiếu / Số biên lai</label>
                            </div>
                        </div>

                        {{-- Chọn ngân hàng hệ thống --}}
                        <div class="mb-4 d-none" id="bankSelectGroup">
                            <label class="form-label fw-bold small text-uppercase text-muted" for="bankSelect">
                                Tài khoản ngân hàng hệ thống <span class="text-danger">*</span>
                            </label>
                            <select name="bank_id" id="bankSelect" class="form-select @error('bank_id') is-invalid @enderror">
                                <option value="">-- Chọn ngân hàng nhận/chi tiền --</option>
                                @foreach($banks as $b)
                                    <option value="{{ $b->id }}" {{ old('bank_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->name }} - {{ $b->account_number }} ({{ $b->account_holder }})
                                    </option>
                                @endforeach
                            </select>
                            @error('bank_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Thông tin ngân hàng --}}
                        <div class="rounded-3 p-3" style="background: #f8f9fc; border: 2px solid #eaecf4;">
                            <div class="fw-bold small text-uppercase text-muted text-end mb-3">
                                <i class="fas fa-university me-1"></i> Thông tin ngân hàng đối tác (nếu có)
                            </div>
                            <div class="form-floating mb-2">
                                <input type="text" name="bank_name" id="bankName" class="form-control"
                                    value="{{ old('bank_name') }}" placeholder="Ngân hàng...">
                                <label for="bankName">Tên ngân hàng đối tác</label>
                            </div>
                            <div class="form-floating">
                                <input type="text" name="bank_account" id="bankAccount" class="form-control"
                                    value="{{ old('bank_account') }}" placeholder="Số tài khoản...">
                                <label for="bankAccount">Số tài khoản đối tác</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.finance.index') }}" class="btn btn-tech-outline px-4">
                <i class="fas fa-times me-2"></i>Hủy bỏ
            </a>
            <button type="submit" class="btn btn-tech-primary px-4">
                <i class="fas fa-save me-2"></i>Tạo Phiếu
            </button>
        </div>
    </form>
@endsection

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        /* Finance Type Selector Cards */
        .finance-type-card {
            color: #858796;
            border-color: #eaecf4 !important;
            background: #f8f9fc;
            transition: all 0.2s ease;
        }

        .finance-type-radio:checked+.finance-type-card {
            border-color: currentColor !important;
        }

        label:has(#typeIncome:checked) .finance-type-card {
            color: #1cc88a;
            border-color: #1cc88a !important;
            background: #f0fdf9;
            box-shadow: 0 4px 15px rgba(28, 200, 138, 0.15);
        }

        label:has(#typeExpense:checked) .finance-type-card {
            color: #e74a3b;
            border-color: #e74a3b !important;
            background: #fff5f5;
            box-shadow: 0 4px 15px rgba(231, 74, 59, 0.15);
        }

        /* Remove number spinner */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        /* form-floating inside bank info box */
        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            font-size: 0.75rem;
        }
    </style>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script>
        // Type card visual update via JS (fallback for older browsers)
        function refreshTypeCards() {
            const cards = document.querySelectorAll('.finance-type-card');
            const radios = document.querySelectorAll('.finance-type-radio');
            cards.forEach(c => {
                c.style.color = '#858796';
                c.style.borderColor = '#eaecf4';
                c.style.background = '#f8f9fc';
                c.style.boxShadow = 'none';
            });
            radios.forEach(r => {
                if (r.checked) {
                    const card = r.nextElementSibling;
                    if (r.value === 'income') {
                        card.style.color = '#1cc88a';
                        card.style.borderColor = '#1cc88a';
                        card.style.background = '#f0fdf9';
                        card.style.boxShadow = '0 4px 15px rgba(28,200,138,0.15)';
                    } else {
                        card.style.color = '#e74a3b';
                        card.style.borderColor = '#e74a3b';
                        card.style.background = '#fff5f5';
                        card.style.boxShadow = '0 4px 15px rgba(231,74,59,0.15)';
                    }
                }
            });
        }
        document.querySelectorAll('.finance-type-radio').forEach(r => r.addEventListener('change', refreshTypeCards));
        refreshTypeCards();

        // Amount live display
        const amountInput = document.getElementById('amountInput');
        const amountInputRaw = document.getElementById('amountInputRaw');
        const amountWords = document.getElementById('amountWords');

        function formatNumber(val) {
            let clean = val.replace(/\D/g, '');
            if (clean === '') return '';
            let num = parseInt(clean, 10);
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function updateAmount() {
            let rawVal = amountInput.value.replace(/\D/g, '');
            if (rawVal === '') rawVal = '0';
            
            let formatted = formatNumber(amountInput.value);
            amountInputRaw.value = rawVal;
            
            if (document.activeElement === amountInput) {
                let cursorPosition = amountInput.selectionStart;
                let originalLength = amountInput.value.length;
                amountInput.value = formatted;
                let newLength = formatted.length;
                let diff = newLength - originalLength;
                let newCursorPosition = cursorPosition + diff;
                amountInput.setSelectionRange(newCursorPosition, newCursorPosition);
            } else {
                amountInput.value = formatted;
            }
            
            const v = parseFloat(rawVal) || 0;
            const currencyVal = document.getElementById('currencySelect')?.value || 'VND';
            let currencyLabel = 'đồng';
            if (currencyVal === 'USD') currencyLabel = 'USD';
            else if (currencyVal === 'EUR') currencyLabel = 'EUR';
            else currencyLabel = currencyVal;
            amountWords.textContent = v > 0 ? v.toLocaleString('vi-VN') + ' ' + currencyLabel : '';
        }
        amountInput.addEventListener('input', updateAmount);
        
        let currencyTomSelect = null;
        if (typeof TomSelect !== 'undefined') {
            try {
                currencyTomSelect = new TomSelect('#currencySelect', {
                    create: true,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    },
                    onChange: function() {
                        updateAmount();
                    }
                });
            } catch (e) {
                console.error('TomSelect currency initialization error:', e);
            }
        }
        if (!currencyTomSelect) {
            document.getElementById('currencySelect')?.addEventListener('change', updateAmount);
        }
        updateAmount();

        // Person type autocomplete
        const personTypeRadios = document.querySelectorAll('input[name="person_type"]');
        const customerNameInput = document.getElementById('customerName');
        const addressInput = document.getElementById('address');
        let tomSelectInstance = null;

        function initAutocomplete(type) {
            // Destroy existing instance
            if (tomSelectInstance) {
                try {
                    tomSelectInstance.destroy();
                } catch (e) {
                    // Ignore destroy errors
                }
                tomSelectInstance = null;
            }

            if (type === 'external') {
                // Remove autocomplete, allow free text
                customerNameInput.disabled = false;
                customerNameInput.readOnly = false;
                return;
            }

            const apiUrl = type === 'employee'
                ? '/admin/api/employees/search'
                : (type === 'worker' ? '/admin/api/workers/search' : '/admin/api/students/search');

            if (typeof TomSelect !== 'undefined') {
                try {
                    tomSelectInstance = new TomSelect('#customerName', {
                        create: false,
                        valueField: 'text',
                        labelField: 'text',
                        searchField: ['text', 'name', 'code'],
                        sortField: {
                            field: "text",
                            direction: "asc"
                        },
                        load: function(query, callback) {
                            if (!query.length || query.length < 1) return callback();
                            console.log('Fetching from:', apiUrl, 'with query:', query);
                            fetch(apiUrl + '?q=' + encodeURIComponent(query))
                                .then(response => {
                                    console.log('Response status:', response.status);
                                    return response.json();
                                })
                                .then(json => {
                                    console.log('API response:', json);
                                    callback(json.results);
                                })
                                .catch(err => {
                                    console.error('API error:', err);
                                    callback();
                                });
                        },
                        render: {
                            option: function(data, escape) {
                                return '<div>' + escape(data.text) + '</div>';
                            }
                        },
                        onChange: function(value) {
                            console.log('Selected value:', value);
                            // Extract selected data and fill address if available
                            if (value && tomSelectInstance.options[value]) {
                                const selected = tomSelectInstance.options[value];
                                console.log('Selected data:', selected);
                                if (selected.address && !addressInput.value) {
                                    addressInput.value = selected.address;
                                }
                                // Lưu worker_id nếu là loại lao động
                                const personType = document.querySelector('input[name="person_type"]:checked')?.value;
                                if (personType === 'worker' && selected.id) {
                                    document.getElementById('hiddenWorkerId').value = selected.id;
                                }
                            }
                        }
                    });
                } catch (e) {
                    console.error('TomSelect initialization error:', e);
                }
            }
        }

        // Initialize autocomplete based on selected radio
        function handlePersonTypeChange() {
            const selectedType = document.querySelector('input[name="person_type"]:checked')?.value;
            initAutocomplete(selectedType);
        }

        personTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('hiddenPersonType').value = this.value;
                // Reset worker_id nếu chọn loại khác
                if (this.value !== 'worker') {
                    document.getElementById('hiddenWorkerId').value = '';
                }
                handlePersonTypeChange();
            });
        });

        // Initialize on page load after TomSelect is loaded
        if (typeof TomSelect !== 'undefined') {
            handlePersonTypeChange();
        } else {
            // Fallback if TomSelect takes time to load
            setTimeout(() => {
                if (typeof TomSelect !== 'undefined') {
                    handlePersonTypeChange();
                }
            }, 500);
        }

        // Auto-fill form from selected proposal
        const proposalSelect = document.getElementById('proposalSelect');
        if (proposalSelect) {
            if (typeof TomSelect !== 'undefined') {
                try {
                    new TomSelect('#proposalSelect', {
                        create: false,
                        sortField: {
                            field: "text",
                            direction: "asc"
                        },
                        onChange: function(value) {
                            if (!value) return;

                            // Access the original selected option element to read data attributes
                            const option = proposalSelect.querySelector(`option[value="${value}"]`);

                            if (option) {
                                // Set to Income
                                document.getElementById('typeIncome').checked = true;
                                refreshTypeCards();

                                // Fill Data
                                document.getElementById('customerName').value = option.dataset.customer;
                                document.getElementById('address').value = option.dataset.address;
                                document.getElementById('description').value = "Thu phí đăng kiểm cho Đề xuất: " +
                                    option.dataset.title;
                                document.getElementById('amountInput').value = option.dataset.amount;
                                document.getElementById('referenceType').value = "proposal";
                                document.getElementById('referenceId').value = option.value;

                                updateAmount();
                            }
                        }
                    });
                } catch (e) {
                    console.error('TomSelect proposalSelect initialization error:', e);
                }
            } else {
                // Fallback for native select if TomSelect fails to load
                proposalSelect.addEventListener('change', function() {
                    const value = this.value;
                    if (!value) return;

                    const option = this.querySelector(`option[value="${value}"]`);
                    if (option) {
                        document.getElementById('typeIncome').checked = true;
                        refreshTypeCards();
                        document.getElementById('customerName').value = option.dataset.customer;
                        document.getElementById('address').value = option.dataset.address;
                        document.getElementById('description').value = "Thu phí đăng kiểm cho Đề xuất: " + option
                            .dataset.title;
                        document.getElementById('amountInput').value = option.dataset.amount;
                        document.getElementById('referenceType').value = "proposal";
                        document.getElementById('referenceId').value = option.value;
                        updateAmount();
                    }
                });
            }
        }
        // Toggle bank selection depending on payment method
        const payCash = document.getElementById('payCash');
        const payTransfer = document.getElementById('payTransfer');
        const bankSelectGroup = document.getElementById('bankSelectGroup');
        const bankSelect = document.getElementById('bankSelect');

        function toggleBankSelect() {
            if (payTransfer && payTransfer.checked) {
                bankSelectGroup.classList.remove('d-none');
                bankSelect.required = true;
            } else {
                bankSelectGroup.classList.add('d-none');
                bankSelect.required = false;
                bankSelect.value = '';
            }
        }
        if (payCash && payTransfer) {
            payCash.addEventListener('change', toggleBankSelect);
            payTransfer.addEventListener('change', toggleBankSelect);
            toggleBankSelect();
        }
    </script>
@endsection
