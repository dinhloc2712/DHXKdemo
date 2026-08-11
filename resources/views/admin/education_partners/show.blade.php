@extends('layouts.admin')

@section('title', $educationPartner->name_vi . ' — Đợt Tuyển Sinh')

@section('content')
{{-- Breadcrumb header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ $educationPartner->name_vi }}</h1>
        <p class="text-muted small mb-0">
            <i class="fas fa-map-marker-alt me-1"></i>{{ $educationPartner->country }}{{ $educationPartner->city ? ' — ' . $educationPartner->city : '' }}
            &nbsp;|&nbsp;
            @php
                $s = ['active'=>['class'=>'text-success','label'=>'Đang hợp tác'],
                      'paused'=>['class'=>'text-warning','label'=>'Tạm dừng'],
                      'stopped'=>['class'=>'text-danger','label'=>'Dừng hợp tác']][$educationPartner->status]
                    ?? ['class'=>'text-muted','label'=>$educationPartner->status];
            @endphp
            <span class="{{ $s['class'] }} fw-semibold">{{ $s['label'] }}</span>
        </p>
    </div>
    <a href="{{ route('admin.education-partners.index') }}" class="btn btn-tech-outline">
        <i class="fas fa-arrow-left me-1"></i> Quay lại
    </a>
</div>

{{-- Partner info summary --}}
<div class="row g-3 mb-4">
    @if($educationPartner->contact_person)
    <div class="col-auto">
        <div class="d-flex align-items-center bg-white rounded-3 px-3 py-2 shadow-sm">
            <i class="fas fa-user text-primary me-2"></i>
            <span class="small fw-semibold">{{ $educationPartner->contact_person }}</span>
        </div>
    </div>
    @endif
    @if($educationPartner->contact_phone)
    <div class="col-auto">
        <div class="d-flex align-items-center bg-white rounded-3 px-3 py-2 shadow-sm">
            <i class="fas fa-phone text-success me-2"></i>
            <span class="small">{{ $educationPartner->contact_phone }}</span>
        </div>
    </div>
    @endif
    @if($educationPartner->contact_email)
    <div class="col-auto">
        <div class="d-flex align-items-center bg-white rounded-3 px-3 py-2 shadow-sm">
            <i class="fas fa-envelope text-info me-2"></i>
            <span class="small">{{ $educationPartner->contact_email }}</span>
        </div>
    </div>
    @endif
    @if($educationPartner->website)
    <div class="col-auto">
        <a href="{{ $educationPartner->website }}" target="_blank"
           class="d-flex align-items-center bg-white rounded-3 px-3 py-2 shadow-sm text-decoration-none">
            <i class="fas fa-globe text-secondary me-2"></i>
            <span class="small text-dark">Website</span>
        </a>
    </div>
    @endif
</div>

@endsection
