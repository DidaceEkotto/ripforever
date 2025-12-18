@extends('layouts.admin.template_admin')
@php
    $title = 'Ajouter un programme des obsèques :: ' . env('APP_NAME');
    $title2 = 'Ajouter un programme des obsèques';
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
                @livewire('admin.dece-add-programme', ['page' => request()->fullUrl(), 'title' => $title2, 'dece' => $dece])
                {{-- @include("layouts.admin.include.footer") --}}
            </div>
        </div>
    @endsection
