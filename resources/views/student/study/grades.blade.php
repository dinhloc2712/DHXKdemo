@extends('layouts.student')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            @if($classroom)
                {{-- Page header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-1 fw-bold">
                            <span class="badge me-2 px-3 py-1"
                                style="background:#4e73df;font-size:1rem;border-radius:10px;">{{ $classroom->code }}</span>
                            Bảng điểm
                        </h1>
                        <p class="mb-0 text-muted small">
                            <i class="fas fa-chalkboard-teacher me-1"></i>{{ $classroom->name }}
                            &bull; <i class="fas fa-user-tie me-1"></i>{{ $classroom->teacher->name ?? '—' }}
                        </p>
                    </div>
                </div>

                {{-- Final Grade Card --}}
                @if($finalGrade)
                <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">
                            <i class="fas fa-award me-2 text-warning"></i>Điểm tổng kết
                        </h5>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center p-3 rounded-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <div class="text-white small opacity-75">Điểm tổng kết</div>
                                    <div class="text-white fw-bold display-4">{{ number_format($finalGrade->total_score, 1) }}</div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="p-3 rounded-3 bg-light">
                                            <div class="small text-muted mb-1">Điểm 30%</div>
                                            <div class="fw-bold fs-5">{{ number_format($finalGrade->score_30, 1) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="p-3 rounded-3 bg-light">
                                            <div class="small text-muted mb-1">Điểm 50%</div>
                                            <div class="fw-bold fs-5">{{ number_format($finalGrade->score_50, 1) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="p-3 rounded-3 bg-light">
                                            <div class="small text-muted mb-1">Điểm 20%</div>
                                            <div class="fw-bold fs-5">{{ number_format($finalGrade->score_20, 1) }}</div>
                                        </div>
                                    </div>
                                </div>
                                @if($finalGrade->note)
                                <div class="mt-3">
                                    <small class="text-muted">Ghi chú:</small>
                                    <p class="mb-0 small">{{ $finalGrade->note }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Detailed Grades --}}
                @if($grades->isNotEmpty())
                <div class="card border-0 shadow-sm" style="border-radius:16px;">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">
                            <i class="fas fa-list-alt me-2 text-primary"></i>Chi tiết điểm số
                        </h5>
                        @foreach($grades as $grade)
                        <div class="mb-4 pb-4" style="border-bottom: 1px solid #e9ecef;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">
                                    <span class="badge bg-primary me-2">{{ $grade->grade_type }}</span>
                                    {{ $grade->config->group_name ?? '—' }}
                                </h6>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($grade->graded_at)->format('d/m/Y') }}
                                </small>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Hạng mục</th>
                                            <th>Điểm</th>
                                            <th>Trọng số</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($grade->config && $grade->config->columns)
                                            @foreach($grade->config->columns as $column)
                                            <tr>
                                                <td>{{ $column['name'] ?? '—' }}</td>
                                                <td>
                                                    <span class="fw-bold">{{ $grade->scores[$column['name']] ?? '—' }}</span>
                                                </td>
                                                <td>{{ $column['weight'] ?? 0 }}%</td>
                                            </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            @if($grade->note)
                            <div class="mt-2">
                                <small class="text-muted">Ghi chú:</small>
                                <p class="mb-0 small">{{ $grade->note }}</p>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Chưa có điểm số</h5>
                        <p class="text-muted small">Điểm số sẽ được cập nhật sau khi có kết quả thi.</p>
                    </div>
                </div>
                @endif
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Bạn chưa được phân vào lớp học nào</h5>
                        <p class="text-muted small">Vui lòng liên hệ quản lý để được phân lớp.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
