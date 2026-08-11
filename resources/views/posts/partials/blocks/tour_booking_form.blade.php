<div class="{{ !empty($content['full_width']) ? 'container-fluid px-0' : 'container' }} py-5" style="background-color: {{ $content['bg_color'] ?? '#ffffff' }}; overflow: hidden;">
    <div class="row align-items-center">
        {{-- Left Image Region --}}
        <div class="col-lg-5 d-none d-lg-flex position-relative align-items-center justify-content-center" style="min-height: 450px;">
            @if(!empty($content['image']))
                <img src="{{ str_starts_with($content['image'], 'http') ? $content['image'] : asset($content['image']) }}" alt="Contact Illustration" class="img-fluid" style="max-height: 500px; object-fit: contain; z-index: 2; position: relative;">
            @endif
        </div>

        {{-- Right Form Region --}}
        <div class="col-lg-7 p-lg-5 p-4">
            <form action="{{ route('ticket-bookings.store') }}" method="POST" class="tour-booking-custom-form w-100">
                @csrf
                <input type="hidden" name="demand" value="Đặt Tour">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating tb-form-floating">
                            <input type="text" name="name" class="form-control bg-white shadow-sm tb-input" placeholder="Họ tên *" required>
                            <label>Họ tên <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating tb-form-floating">
                            <input type="email" name="email" class="form-control bg-white shadow-sm tb-input" placeholder="Email *" required>
                            <label>Email <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-floating tb-form-floating">
                            <input type="text" name="phone_number" class="form-control bg-white shadow-sm tb-input" placeholder="Số điện thoại *" required>
                            <label>Số điện thoại <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating tb-form-floating">
                            <input type="text" name="departure" class="form-control bg-white shadow-sm tb-input" placeholder="Nơi đi *" required>
                            <label>Nơi đi <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-floating tb-form-floating">
                            <input type="text" name="destination" class="form-control bg-white shadow-sm tb-input" placeholder="Nơi đến *" required>
                            <label>Nơi đến <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating tb-form-floating">
                            <input type="text" onfocus="(this.type='date')" onblur="if(!this.value) this.type='text'" name="departure_date" class="form-control bg-white shadow-sm tb-input" placeholder="Ngày đi *" required>
                            <label>Ngày đi <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating tb-form-floating">
                            <select name="ticket_type" class="form-select bg-white shadow-sm tb-input" required>
                                <option value="1 chiều">1 chiều</option>
                                <option value="khứ hồi">khứ hồi</option>
                            </select>
                            <label>Loại vé <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-floating tb-form-floating">
                            <input type="number" name="participant_count" class="form-control bg-white shadow-sm tb-input" placeholder="Số người đi *" required min="1">
                            <label>Số người đi <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating tb-form-floating">
                            <input type="text" name="referrer" class="form-control bg-white shadow-sm tb-input" placeholder="Người giới thiệu">
                            <label>Người giới thiệu</label>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="form-floating tb-form-floating">
                            <textarea name="address" class="form-control bg-white shadow-sm tb-input" style="height: 100px" placeholder="Ghi chú (nếu có)"></textarea>
                            <label>Ghi chú (nếu có)</label>
                        </div>
                    </div>
                    
                    <div class="col-12 mt-4 text-start">
                        <button type="submit" class="btn text-white py-3 px-5 fw-bold shadow js-tb-submit" style="background-color: #004a80; border-radius: 8px;">
                            {{ !empty($content['submit_label']) ? $content['submit_label'] : 'GỬI THÔNG TIN ĐẶT VÉ' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // No extra JS consolidation needed as fields are mapped directly in the controller
    });
</script>

<style>
    .tb-form-floating .tb-input {
        border: 1px solid #7cb9e8 !important;
        border-radius: 8px;
        color: #334155 !important;
        font-weight: 500;
    }
    .tb-form-floating label {
        color: #00a8cc !important;
        font-weight: 600;
        padding-left: 1rem;
        opacity: 1 !important;
    }
    .form-select.tb-input {
        color: #334155 !important;
        border: 1px solid #7cb9e8 !important;
    }
    .tb-form-floating .tb-input:focus {
        border-color: #004a80 !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 74, 128, 0.1) !important;
    }
</style>
