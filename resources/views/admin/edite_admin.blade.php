@extends('layouts.admin.template_admin')
@php
    $title = $admin->nom . ' ' . $admin->prenom . ' Edition :: ' . env('APP_NAME');
    $title2 = $admin->nom . ' ' . $admin->prenom . ' Edition ';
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
                            @livewire('admin.edition-admin', ['page' => request()->fullUrl(), 'admin' => $admin, 'title' => $title2])
                        </div>
                    </div>
                </div>
                {{-- @include("layouts.admin.include.footer") --}}
            </div>
        </div>
    @endsection
