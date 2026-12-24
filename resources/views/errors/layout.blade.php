@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="empty-state">
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
        <a href="{{ url('/') }}" class="empty-action">Về trang chủ</a>
    </div>
@endsection
