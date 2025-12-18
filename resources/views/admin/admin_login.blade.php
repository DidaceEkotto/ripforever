@extends('layouts.admin.template_admin')
@php
    $title = 'Espace de connexion :: ' . env('APP_NAME');
    $title2 = 'Espace de connexion';
@endphp
@push('body')

    <body class=" d-flex flex-column">
        <script src="{{ url('storage/admin/dist/js/demo-theme.min.js') }}"></script>
    @endpush

    @section('container')
        <div class="page page-center">
            <div class="container container-tight py-4">
                <?php
                $setting = \App\Models\Setting::first();
                ?>
                <div class="text-center mb-4">
                    @if (empty($setting))
                        <a href="{{ route('admin.login') }}" class="navbar-brand navbar-brand-autodark">
                            <img src="{{ asset('storage/front/assets/imgs/logo.jpg') }}" alt="{{ env('APP_NAME') }}"
                                class="navbar-brand-image">
                        </a>
                    @else
                        <a href="." class="navbar-brand navbar-brand-autodark">
                            <img src="{{ url($setting->logo) }}" alt="{{ env('APP_NAME') }}" class="navbar-brand-image">
                        </a>
                    @endif
                </div>
                @livewire('admin.admin-login')


            </div>
        </div>
    @endsection
