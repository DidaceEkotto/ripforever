@extends('layouts.admin.template_admin')
@php
    $title = 'Ajouter un  administrateur :: ' . env('APP_NAME');
    $title2 = 'Ajouter un administrateur ';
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
                <!-- Page body -->
                <div class="page-body">
                    <div class="container-xl">
                        <div class="row row-deck row-cards">
                            @livewire('admin.create-admin', ['page' => request()->fullUrl(), 'admins' => $admins, 'title' => $title2])
                        </div>
                    </div>
                </div>
                {{-- @include("layouts.admin.include.footer") --}}
            </div>
        </div>
    @endsection
