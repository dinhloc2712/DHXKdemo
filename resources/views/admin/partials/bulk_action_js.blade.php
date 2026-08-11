<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('select-all');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const bulkActionToolbar = document.getElementById('bulk-action-toolbar');
        const selectedCountSpan = document.getElementById('selected-count');
        const bulkActionForm = document.getElementById('bulk-action-form');
        const bulkActionTypeInput = document.getElementById('bulk-action-type');

        function updateToolbar() {
            const checkedCount = document.querySelectorAll('.item-checkbox:checked').length;
            if (checkedCount > 0) {
                bulkActionToolbar?.classList.remove('d-none');
                if (selectedCountSpan) selectedCountSpan.textContent = checkedCount;
            } else {
                bulkActionToolbar?.classList.add('d-none');
            }
            
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = (checkedCount === itemCheckboxes.length && itemCheckboxes.length > 0);
            }
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                itemCheckboxes.forEach(cb => {
                    cb.checked = selectAllCheckbox.checked;
                });
                updateToolbar();
            });
        }

        itemCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateToolbar);
        });

        // Handle bulk delete selected
        window.bulkDeleteSelected = function() {
            const selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(cb => cb.value);
            if (selectedIds.length === 0) {
                Swal.fire('Thông báo', 'Vui lòng chọn ít nhất một mục để xóa.', 'info');
                return;
            }

            Swal.fire({
                title: 'Xóa các mục đã chọn?',
                text: `Bạn có chắc chắn muốn xóa ${selectedIds.length} mục đã chọn? Hành động này không thể hoàn tác!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Vâng, xóa ngay!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    if (bulkActionForm) {
                        bulkActionTypeInput.value = 'selected';
                        // Remove existing dynamic inputs
                        bulkActionForm.querySelectorAll('input[name="selected_ids[]"]').forEach(el => el.remove());
                        // Create hidden inputs for each ID
                        selectedIds.forEach(id => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'selected_ids[]';
                            input.value = id;
                            bulkActionForm.appendChild(input);
                        });
                        bulkActionForm.submit();
                    }
                }
            });
        };

        // Handle bulk delete all filtered
        window.bulkDeleteAll = function() {
            Swal.fire({
                title: 'Xóa TẤT CẢ mục đã lọc?',
                html: '<div class="text-danger fw-bold mb-2">CẢNH BÁO NGUY HIỂM!</div>Hành động này sẽ xóa toàn bộ dữ liệu đang khớp với bộ lọc hiện tại (vượt ra ngoài trang hiện tại).<br>Hành động này <strong>KHÔNG THỂ HOÀN TÁC!</strong>',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'TÔI HIỂU, XÓA TẤT CẢ!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Xác nhận cuối cùng',
                        text: 'Bạn thực sự chắc chắn? Đây là hành động xóa hàng loạt dữ liệu lớn.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'XÓA NGAY LẬP TỨC',
                        cancelButtonText: 'Dừng lại'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (bulkActionForm) {
                                bulkActionTypeInput.value = 'all';
                                bulkActionForm.submit();
                            }
                        }
                    });
                }
            });
        };
    });
</script>
