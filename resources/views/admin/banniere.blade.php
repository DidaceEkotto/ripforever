@extends('layouts.admin.template_admin')
@php
    $title = 'Bannieres :: ' . env('APP_NAME');
    $title2 = 'Bannieres';
@endphp
@push('body')

    <body>
        <script src="{{ url('storage/admin/dist/js/demo-theme.min.js') }}"></script>
    @endpush
    @section('container')
        <div class="page">
            @include('layouts.admin.side_bar')
            @include('layouts.admin.header_admin')
            <div class="page-wrapper">
                @livewire('admin.banniere-image', ['title' => $title2, 'page' => request()->fullUrl(), 'bannieres' => $bannieres])
                {{-- @include("layouts.admin.include.footer") --}}
            </div>
        </div>
    @endsection
