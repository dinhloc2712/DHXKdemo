@extends('layouts.admin')

@section('title', 'Chỉnh sửa lớp học')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .ts-control {
            border-radius: 8px !important;
            min-height: 44px;
        }

        .ts-dropdown {
            border-radius: 8px !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
        }

        .ts-wrapper.multi .ts-control>div {
            background: #4e73df;
            color: #fff;
            border-radius: 6px;
        }

        .ts-wrapper.multi .ts-control>div .remove {
            color: rgba(255, 255, 255, .7);
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Chỉnh sửa: {{ $classroom->name }}</h1>
            <p class="mb-0 text-muted small">Mã lớp: <strong>{{ $classroom->code }}</strong></p>
        </div>
        <a href="{{ route('admin.classrooms.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    @include('admin.classrooms._form')
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2/dist/js/tom-select.complete.min.js"></script>
    <script>
        new TomSelect('#teacher-select', {
            maxItems: 1,
            allowEmptyOption: true,
            placeholder: 'Tìm giáo viên...',
            searchField: ['text'],
            render: {
                option: function(data, escape) {
                    if (!data.value) return `<div class="text-muted">${escape(data.text)}</div>`;
                    const initials = escape(data.text).replace(/.*?(\S+)\s*$/, '$1').substring(0, 2)
                        .toUpperCase();
                    return `<div class="d-flex align-items-center gap-2 py-1">
                        <span class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold"
                              style="width:28px;height:28px;font-size:.65rem;flex-shrink:0;">
                            ${initials}
                        </span>
                        <span class="fw-semibold">${escape(data.text)}</span>
                    </div>`;
                },
                item: function(data, escape) {
                    return `<div>${escape(data.text)}</div>`;
                }
            }
        });

        new TomSelect('#student-select', {
            plugins: ['remove_button'],
            maxOptions: 500,
            placeholder: 'Gõ để tìm học viên...',
            searchField: ['text'],
            render: {
                option: function(data, escape) {
                    const parts = data.text.split(' — ');
                    const name = escape((parts[0] || '').trim());
                    const code = escape((parts[1] || '').trim());
                    return `<div class="d-flex justify-content-between align-items-center py-1 px-1">
                        <span class="fw-semibold">${name}</span>
                        ${code ? `<span class="badge bg-light text-muted border ms-3" style="font-size:.8rem;">${code}</span>` : ''}
                    </div>`;
                },
                item: function(data, escape) {
                    const parts = data.text.split(' — ');
                    return `<div>${escape((parts[0] || '').trim())}</div>`;
                }
            }
        });
    </script>
@endsection
