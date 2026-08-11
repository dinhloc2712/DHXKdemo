@extends('layouts.admin')

@section('title', 'Chỉnh sửa thông báo')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Chỉnh sửa thông báo</h1>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.news.index') }}" class="btn btn-tech-outline">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="tech-card mb-4">
        <div class="tech-header">
            <div><i class="fas fa-edit text-white-50 me-2"></i> Chỉnh sửa thông báo</div>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="title" class="form-label fw-bold">Tiêu đề thông báo <span
                            class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                        name="title" value="{{ old('title', $news->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="content" class="form-label fw-bold">Nội dung <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="6"
                        required>{{ old('content', $news->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="attachment" class="form-label fw-bold">File đính kèm (Hình ảnh, PDF, Word, v.v...)</label>

                    @if ($news->attachment && is_array($news->attachment) && count($news->attachment) > 0)
                        <div class="mb-3">
                            <p class="mb-2 fw-medium">File hiện tại:</p>
                            <div class="d-flex flex-column gap-2">
                                @foreach ($news->attachment as $index => $path)
                                    <div class="d-flex align-items-center p-2 bg-light rounded border"
                                        style="max-width: 500px;">
                                        <i class="fas fa-paperclip text-muted me-2"></i>
                                        <span class="text-truncate flex-grow-1"
                                            title="{{ basename($path) }}">{{ basename($path) }}</span>
                                        <div class="form-check mb-0 ms-3 text-nowrap">
                                            <input class="form-check-input" type="checkbox"
                                                name="remove_attachments[{{ $index }}]" value="1"
                                                id="removeAttachment{{ $index }}">
                                            <label class="form-check-label text-danger"
                                                for="removeAttachment{{ $index }}">Xóa file này</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <p class="mb-2 fw-medium">Thêm file mới:</p>
                    <input
                        class="form-control @error('attachments') is-invalid @enderror @error('attachments.*') is-invalid @enderror"
                        type="file" id="attachment" name="attachments[]" multiple>
                    <div class="form-text text-muted"><i class="fas fa-info-circle me-1"></i> Chọn thêm file mới để đính
                        kèm. Dung lượng tối đa mỗi file 10MB.</div>
                    @error('attachments')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('attachments.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="card bg-light border-0 mb-4 p-4 rounded-4 shadow-sm">
                    <h5 class="fw-bold fs-6 mb-4"><i class="fas fa-users text-primary me-2"></i> Đối tượng nhận thông báo
                    </h5>

                    <div class="mb-3">
                        <div class="d-flex flex-wrap gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recipient_type" id="recipientAll"
                                    value="all"
                                    {{ old('recipient_type', $news->recipient_type) == 'all' ? 'checked' : '' }}
                                    onchange="toggleRecipientOptions()">
                                <label class="form-check-label fw-medium cursor-pointer" for="recipientAll">
                                    <i class="fas fa-globe text-success me-1"></i> Tất cả mọi người
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recipient_type" id="recipientRole"
                                    value="role"
                                    {{ old('recipient_type', $news->recipient_type) == 'role' ? 'checked' : '' }}
                                    onchange="toggleRecipientOptions()">
                                <label class="form-check-label fw-medium cursor-pointer" for="recipientRole">
                                    <i class="fas fa-user-tie text-info me-1"></i> Theo chức vụ
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recipient_type" id="recipientUser"
                                    value="user"
                                    {{ old('recipient_type', $news->recipient_type) == 'user' ? 'checked' : '' }}
                                    onchange="toggleRecipientOptions()">
                                <label class="form-check-label fw-medium cursor-pointer" for="recipientUser">
                                    <i class="fas fa-user text-secondary me-1"></i> Cá nhân cụ thể
                                </label>
                            </div>
                        </div>
                    </div>

                    @php
                        $oldRoleIds =
                            old('recipient_type') == 'role'
                                ? old('recipient_ids', [])
                                : ($news->recipient_type == 'role'
                                    ? $news->recipient_ids
                                    : []);
                        $oldUserIds =
                            old('recipient_type') == 'user'
                                ? old('recipient_ids', [])
                                : ($news->recipient_type == 'user'
                                    ? $news->recipient_ids
                                    : []);
                    @endphp

                    <div id="roleSelectWrapper" class="mt-4"
                        style="display: {{ old('recipient_type', $news->recipient_type) == 'role' ? 'block' : 'none' }};">
                        <label class="form-label fw-bold">Chọn các chức vụ</label>
                        <select class="form-select select2" name="recipient_ids[]" id="rolesSelect" multiple>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ in_array($role->id, $oldRoleIds ?? []) ? 'selected' : '' }}>
                                    {{ $role->display_name }} ({{ $role->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="userSelectWrapper" class="mt-4"
                        style="display: {{ old('recipient_type', $news->recipient_type) == 'user' ? 'block' : 'none' }};">
                        <label class="form-label fw-bold">Chọn các cá nhân</label>
                        <select class="form-select select2" name="recipient_ids[]" id="usersSelect" multiple>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ in_array($user->id, $oldUserIds ?? []) ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="pinOptionWrapper" class="mt-4 pt-3 border-top"
                        style="display: {{ old('recipient_type', $news->recipient_type) == 'all' ? 'block' : 'none' }};">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="isPinned"
                                value="1" {{ old('is_pinned', $news->is_pinned) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-primary" for="isPinned">
                                <i class="fas fa-thumbtack me-1"></i> Ghim thông báo này lên đầu danh sách
                            </label>
                        </div>
                        <div class="form-text text-muted ms-4">Thông báo được ghim sẽ luôn hiển thị ở vị trí đầu tiên cho
                            đến khi bỏ ghim.</div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-tech-primary px-4 py-2">
                        <i class="fas fa-save me-1"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/bfc0ulvfo0qc9sk6dj9lheh9hd2c4c78t2nys85amgq72h4r/tinymce/8/tinymce.min.js"
        referrerpolicy="origin" crossorigin="anonymous"></script>

    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>

    <script>
        function toggleRecipientOptions() {
            const type = document.querySelector('input[name="recipient_type"]:checked').value;
            const roleWrapper = document.getElementById('roleSelectWrapper');
            const userWrapper = document.getElementById('userSelectWrapper');
            const pinWrapper = document.getElementById('pinOptionWrapper');
            const rolesSelect = $('#rolesSelect');
            const usersSelect = $('#usersSelect');
            const isPinned = document.getElementById('isPinned');

            if (type === 'all') {
                roleWrapper.style.display = 'none';
                userWrapper.style.display = 'none';
                pinWrapper.style.display = 'block';
                rolesSelect.prop('disabled', true);
                usersSelect.prop('disabled', true);
                isPinned.disabled = false;
            } else {
                roleWrapper.style.display = type === 'role' ? 'block' : 'none';
                userWrapper.style.display = type === 'user' ? 'block' : 'none';
                pinWrapper.style.display = 'none';
                rolesSelect.prop('disabled', type !== 'role');
                usersSelect.prop('disabled', type !== 'user');
                isPinned.checked = false;
                isPinned.disabled = true;
            }
        }

        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Vui lòng click để chọn (có thể chọn nhiều)...',
                allowClear: true
            });

            // Initialize state
            toggleRecipientOptions();

            // Initialize TinyMCE
            tinymce.init({
                selector: '#content',
                height: 500,
                menubar: true,
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount',
                    'emoticons', 'accordion'
                ],
                toolbar: 'undo redo | blocks fontfamily fontsize | ' +
                    'bold italic underline strikethrough forecolor backcolor | alignleft aligncenter ' +
                    'alignright alignjustify | bullist numlist outdent indent | ' +
                    'image media link | table charmap emoticons | ' +
                    'removeformat fullscreen code | help',
                font_family_formats: 'Montserrat=montserrat,sans-serif; Inter=inter,sans-serif; Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Tahoma=tahoma,arial,helvetica,sans-serif; Times New Roman=times new roman,times; Verdana=verdana,geneva; Georgia=georgia,times new roman,times,serif;',
                content_style: 'body { font-family:Inter,Montserrat,Helvetica,Arial,sans-serif; font-size:14px }',
                language: 'vi',
                setup: function(editor) {
                    editor.on('change', function() {
                        editor.save();
                    });
                }
            });
        });
    </script>
@endsection
