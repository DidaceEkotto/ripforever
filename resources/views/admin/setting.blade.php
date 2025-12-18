@extends('layouts.admin.template_admin')
@php
    $title = 'Paramettre :: ' . env('APP_NAME');
    $title2 = 'Paramettre';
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
                <!-- Page header -->
                <div class="page-header d-print-none">
                    <div class="container-xl">
                        <div class="row g-2 align-items-center">
                            <div class="col">
                                <h2 class="page-title">
                                    Paramètres
                                </h2>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Page body -->
                <div class="page-body">
                    <div class="container-xl">
                        <div class="row row-deck row-cards">
                            @livewire('admin.setting-app', ['setting' => $setting, 'page' => request()->fullUrl()])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
