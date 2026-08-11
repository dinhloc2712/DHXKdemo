@extends('layouts.student')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Hồ sơ học viên</h5>
                    <a href="{{ route('student.profile.edit') }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                    </a>
                </div>
                <div class="card-body">
                    @if($student)
                    <div class="row">
                        <div class="col-md-3 text-center mb-4">
                            @if($student->avatar)
                                <img src="{{ asset('storage/' . $student->avatar) }}" alt="Avatar" class="img-fluid rounded-circle" style="max-width: 150px;">
                            @else
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 150px; height: 150px; margin: 0 auto;">
                                    <i class="fas fa-user fa-4x text-white"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 30%;">Mã học viên</th>
                                    <td>{{ $student->student_code }}</td>
                                </tr>
                                <tr>
                                    <th>Loại hồ sơ</th>
                                    <td>{{ \App\Models\StudentProfile::getProfileTypesMetadata()[$student->profile_type]['label'] ?? $student->profile_type }}</td>
                                </tr>
                                <tr>
                                    <th>Họ tên</th>
                                    <td>{{ $student->full_name }}</td>
                                </tr>
                                <tr>
                                    <th>Ngày sinh</th>
                                    <td>{{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Số điện thoại</th>
                                    <td>{{ $student->student_phone }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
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
@endsection
