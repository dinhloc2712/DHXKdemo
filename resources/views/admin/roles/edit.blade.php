@extends('layouts.admin')

@section('title', 'Cập nhật chức vụ')

@section('content')
    {{-- Breadcrumb Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Cập nhật chức vụ</h1>
            <p class="mb-0 text-muted small">Chỉnh sửa: {{ $role->display_name }}</p>
        </div>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.roles._form')
    </form>

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new TomSelect('#department_id', {
                placeholder: 'Chọn phòng ban...',
                allowEmptyOption: true,
            });
        });

        // Toggle checkbox when clicking anywhere in the cell
        function toggleCheckbox(event, checkboxId) {
            // Prevent double-toggle if clicking directly on checkbox
            if (event.target.type === 'checkbox') return;

            const checkbox = document.getElementById(checkboxId);
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
            }
        }

        // Select all permissions for a specific module
        document.querySelectorAll('.select-all-module').forEach(button => {
            button.addEventListener('click', function() {
                const module = this.dataset.module;
                const checkboxes = document.querySelectorAll(
                    `input.module-permission[data-module="${module}"]`);

                // Check if all are already checked
                const allChecked = Array.from(checkboxes).every(cb => cb.checked);

                // Toggle: if all checked, uncheck all; otherwise check all
                checkboxes.forEach(cb => {
                    cb.checked = !allChecked;
                });

                // Update button text and icon
                const icon = this.querySelector('i');
                const text = this.querySelector('i').nextSibling;
                if (!allChecked) {
                    icon.className = 'fas fa-times me-1';
                    text.textContent = ' Bỏ chọn';
                } else {
                    icon.className = 'fas fa-check-double me-1';
                    text.textContent = ' Tất cả';
                }
            });
        });
    </script>
@endsection
@endsection
