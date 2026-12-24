@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
@endpush

@section('content')
    <div class="body">
        <div class="container">
            <div class="form-wrapper">
                <div class="tabs">
                    @yield('tabs')
                </div>
                @yield('form')
            </div>
        </div>
    </div>
@endsection
