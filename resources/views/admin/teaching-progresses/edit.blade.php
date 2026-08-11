@extends('layouts.admin')
@section('title', 'Chỉnh sửa tiến độ: ' . $teachingProgress->content)

@section('content')
    @include('admin.teaching-progresses._form', ['progress' => $teachingProgress])
@endsection
