@extends('layouts.admin.template_admin')
@php
    $title = 'Comment publier un avis :: ' . env('APP_NAME');
    $title2 = 'Comment publier un avis ';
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
                            @livewire('admin.comment-publier-avis', ['page' => request()->fullUrl(), 'commentPublier' => $commentPublier])
                        </div>
                    </div>
                </div>
                {{-- @include("layouts.admin.include.footer") --}}
            </div>
        </div>
    @endsection
