@extends('layouts.admin')
@section('title', 'Tạo mới tiến độ giảng dạy')

@section('content')
    @include('admin.teaching-progresses._form', ['progress' => null])
@endsection
