@extends('layouts.admin')
@section('title', 'Thêm Lao Động Mới')
@section('content')

    <div class="container-fluid py-4 col-lg-11">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1 text-gray-800 fw-bold">Thêm Lao động mới</h4>
                <p class="text-muted small mb-0">Nhập đầy đủ thông tin để tạo hồ sơ ứng viên</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger shadow-sm rounded-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.workers.store') }}" method="POST" id="form-worker">
            @csrf
            @include('admin.workers._form')
        </form>
        @include('admin.workers._modals')
    </div>
@endsection

@section('scripts')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.tom-select').forEach(el => {
            new TomSelect(el, {
                allowEmptyOption: true,
                placeholder: '— Chọn —'
            });
        });
    });
</script>
@endsection
