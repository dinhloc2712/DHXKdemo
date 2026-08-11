@extends('layouts.student')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Chỉnh sửa hồ sơ học viên</h5>
                </div>
                <div class="card-body">
                    @if($student)
                    <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-3 text-center mb-4">
                                <div class="avatar-upload position-relative d-inline-block">
                                    <input type="file" id="avatar" name="avatar" accept="image/*" class="d-none" onchange="handleAvatarUpload(event)">
                                    @if($student->avatar)
                                        <img src="{{ asset('storage/' . $student->avatar) }}" alt="Avatar" id="avatarPreview" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover; cursor: pointer;" onclick="document.getElementById('avatar').click()">
                                    @else
                                        <div id="avatarPreview" class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 150px; height: 150px; margin: 0 auto; cursor: pointer;" onclick="document.getElementById('avatar').click()">
                                            <i class="fas fa-user fa-4x text-white"></i>
                                        </div>
                                    @endif
                                    <div class="text-muted small">
                                        <i class="fas fa-camera"></i> Nhấp để thay đổi avatar
                                    </div>
                                    @error('avatar')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="form-group mb-3">
                                    <label for="student_code" class="form-label">Mã học viên</label>
                                    <input type="text" class="form-control" id="student_code" name="student_code" value="{{ $student->student_code }}" disabled>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="profile_type" class="form-label">Loại hồ sơ</label>
                                    <input type="text" class="form-control" id="profile_type" name="profile_type" value="{{ \App\Models\StudentProfile::getProfileTypesMetadata()[$student->profile_type]['label'] ?? $student->profile_type }}" disabled>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="full_name" class="form-label">Họ tên <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name', $student->full_name) }}" required>
                                    @error('full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="date_of_birth" class="form-label">Ngày sinh</label>
                                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}">
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label for="student_phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('student_phone') is-invalid @enderror" id="student_phone" name="student_phone" value="{{ old('student_phone', $student->student_phone) }}" required>
                                    @error('student_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <a href="{{ route('student.profile') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Lưu thay đổi
                                </button>
                            </div>
                        </div>
                    </form>
                    @else
                    <div class="alert alert-warning">
                        Không tìm thấy thông tin hồ sơ.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Crop Modal -->
<div class="modal fade" id="cropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cắt ảnh avatar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="img-container" style="max-height: 400px; overflow: hidden;">
                    <img id="imageToCrop" src="" alt="Image to crop" style="max-width: 100%;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" onclick="cropAndSubmit()">Cắt và lưu</button>
            </div>
        </div>
    </div>
</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<script>
let cropper;
let originalFile;

function handleAvatarUpload(event) {
    const file = event.target.files[0];
    if (file) {
        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imageToCrop').src = e.target.result;
            const modal = new bootstrap.Modal(document.getElementById('cropModal'));
            modal.show();

            // Initialize cropper after modal is shown
            setTimeout(() => {
                if (cropper) {
                    cropper.destroy();
                }
                const image = document.getElementById('imageToCrop');
                cropper = new Cropper(image, {
                    aspectRatio: 1,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 0.8,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: false,
                });
            }, 500);
        }
        reader.readAsDataURL(file);
    }
}

function cropAndSubmit() {
    if (cropper) {
        const canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
        });
        
        canvas.toBlob(function(blob) {
            const file = new File([blob], 'avatar.jpg', { type: 'image/jpeg' });
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            document.getElementById('avatar').files = dataTransfer.files;

            // Update preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('avatarPreview');
                if (preview.tagName === 'DIV') {
                    preview.outerHTML = '<img src="' + e.target.result + '" alt="Avatar" id="avatarPreview" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover; cursor: pointer;" onclick="document.getElementById(\'avatar\').click()">';
                } else {
                    preview.src = e.target.result;
                }
            }
            reader.readAsDataURL(file);

            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('cropModal'));
            modal.hide();
        });
    }
}
</script>
@endsection
