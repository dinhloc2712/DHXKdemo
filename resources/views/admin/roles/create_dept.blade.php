@extends('layouts.admin')

@section('title', 'Thêm chức vụ phòng ban')

@section('content')
    {{-- Breadcrumb Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Thêm chức vụ phòng ban</h1>
            <p class="mb-0 text-muted small">Tạo chức vụ mới trong phòng ban {{ auth()->user()->department->name ?? '' }}</p>
        </div>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf
        @include('admin.roles._form', ['isDeptDelegation' => true])
    </form>
@endsection

@section('scripts')
    <script>
        // Toggle checkbox when clicking anywhere in the cell
        function toggleCheckbox(event, checkboxId) {
            // Prevent double-toggle if clicking directly on checkbox
            if (event.target.type === 'checkbox') return;

            const checkbox = document.getElementById(checkboxId);
            if (checkbox && !checkbox.disabled) {
                checkbox.checked = !checkbox.checked;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Select all permissions for a specific module
            document.querySelectorAll('.select-all-module').forEach(button => {
                button.addEventListener('click', function() {
                    const module = this.dataset.module;
                    const checkboxes = document.querySelectorAll(
                        `input.module-permission[data-module="${module}"]:not(:disabled)`);

                    if (checkboxes.length === 0) return;

                    // Check if all are already checked
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);

                    // Toggle: if all checked, uncheck all; otherwise check all
                    checkboxes.forEach(cb => {
                        cb.checked = !allChecked;
                    });

                    // Update button text and icon
                    const icon = this.querySelector('i');
                    const text = this.querySelector('span') || this.querySelector('i').nextSibling;
                    if (!allChecked) {
                        icon.className = 'fas fa-times me-1';
                        if (text.nodeType === 3) text.textContent = ' Bỏ chọn';
                        else text.textContent = 'Bỏ chọn';
                    } else {
                        icon.className = 'fas fa-check-double me-1';
                        if (text.nodeType === 3) text.textContent = ' Tất cả';
                        else text.textContent = 'Tất cả';
                    }
                });
            });
        });
    </script>
@endsection
