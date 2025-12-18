@extends('layouts.admin.template_admin')
@php
    $title = 'Photo de défunt :: ' . env('APP_NAME');
    $title2 = 'Photo de défunt';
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
                @livewire('admin.add-photo', ['page' => request()->fullUrl(), 'dece' => $dece])
            </div>
        </div>
    @endsection
