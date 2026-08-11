@extends('layouts.admin')

@section('title', 'Chi tiết thông báo')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h1 class="h3 mb-0 text-gray-800">Chi tiết thông báo</h1>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.news.index') }}" class="btn btn-tech-outline">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="tech-card mb-4" style="max-width: 800px; margin: 0 auto;">
    <div class="tech-header d-flex justify-content-between align-items-center">
        <div><i class="fas fa-newspaper text-white-50 me-2"></i> {{ $news->title }}</div>
    </div>
    <div class="card-body p-4 p-md-5">
        <h3 class="fw-bold mb-3 text-dark">{{ $news->title }}</h3>
        
        <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
            <div class="avatar-md bg-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 48px; height: 48px; font-size: 1.2rem;">
                {{ strtoupper(substr($news->creator->name ?? 'S', 0, 1)) }}
            </div>
            <div>
                <h6 class="mb-0 fw-bold">{{ $news->creator->name ?? 'Hệ thống' }}</h6>
                <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $news->created_at->format('d/m/Y H:i') }}</small>
            </div>
            
            @if(auth()->user()->can('update_news') || auth()->user()->can('delete_news'))
            <div class="ms-auto">
                <span class="badge bg-light text-dark border">
                    <i class="fas fa-users text-muted me-1"></i>
                    Gửi đến: 
                    @if($news->recipient_type == 'all')
                        Tất cả
                    @elseif($news->recipient_type == 'role')
                        Theo chức vụ
                    @else
                        Cá nhân cụ thể
                    @endif
                </span>
            </div>
            @endif
        </div>

        <div class="news-content mb-5" style="line-height: 1.6; font-size: 1.05rem;">{!! $news->content !!}</div>

        @if($news->attachment && is_array($news->attachment) && count($news->attachment) > 0)
        <div class="attachment-box mt-4 p-4 bg-light rounded-4 border">
            <h6 class="fw-bold mb-3"><i class="fas fa-paperclip text-primary me-2"></i> File đính kèm</h6>
            <div class="d-flex flex-wrap gap-3">
            @foreach($news->attachment as $index => $path)
            @php
                $isUrl = str_starts_with($path, 'http') || str_starts_with($path, 'admin');
                // Xác định nhãn hiển thị dựa trên URL
                $urlLabel = 'Xem hồ sơ ứng viên';
                $urlSubLabel = 'Đường dẫn hệ thống';
                if ($isUrl) {
                    if (str_contains($path, 'work-shifts') && str_contains($path, 'lr_id')) {
                        $urlLabel = 'Xem đề xuất nghỉ phép';
                        $urlSubLabel = 'Nhấn để xem & phê duyệt đơn';
                    } elseif (str_contains($path, 'work-shifts')) {
                        $urlLabel = 'Xem chấm công';
                        $urlSubLabel = 'Đường dẫn hệ thống';
                    }
                }
            @endphp
            <div class="d-flex align-items-center justify-content-between p-3 bg-white rounded-3 border-start border-4 border-primary shadow-sm" style="width: 100%; max-width: 400px;">
                <div class="d-flex align-items-center overflow-hidden w-100">
                    <div class="me-3 text-primary">
                        @php
                            $ext = pathinfo($path, PATHINFO_EXTENSION);
                            $icon = $isUrl ? 'fa-external-link-alt' : 'fa-file';
                            if(!$isUrl) {
                                if(in_array(strtolower($ext), ['pdf'])) $icon = 'fa-file-pdf';
                                elseif(in_array(strtolower($ext), ['doc', 'docx'])) $icon = 'fa-file-word text-primary';
                                elseif(in_array(strtolower($ext), ['xls', 'xlsx'])) $icon = 'fa-file-excel text-success';
                                elseif(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'svg'])) $icon = 'fa-file-image text-info';
                            }
                        @endphp
                        <i class="fas {{ $icon }} fa-2x"></i>
                    </div>
                    <div class="text-truncate flex-grow-1">
                        <div class="fw-medium text-truncate mb-0" style="font-size: 0.95rem;">
                            {{ $isUrl ? $urlLabel : basename($path) }}
                        </div>
                        <small class="text-muted">{{ $isUrl ? $urlSubLabel : 'Tài liệu đính kèm' }}</small>
                    </div>
                </div>
                <div class="ms-3 flex-shrink-0">
                    @if($isUrl)
                    <a href="{{ $path }}" class="btn btn-sm btn-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Xem ngay" target="_blank">
                        <i class="fas fa-eye mx-auto"></i>
                    </a>
                    @else
                    <a href="{{ route('admin.news.download', ['news' => $news->id, 'index' => $index]) }}" class="btn btn-sm btn-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Tải xuống">
                        <i class="fas fa-download mx-auto"></i>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
