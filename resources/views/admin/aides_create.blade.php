@extends('layouts.admin.template_admin')
@php
    $title = 'Ajouter une aide :: ' . env('APP_NAME');
    $title2 = 'Ajouter une aide';
@endphp
@push('trix')
    <!-- <head> -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    </style>
@endpush
@push('body')

    <body>
        <script src="{{ url('storage/admin/dist/js/demo-theme.min.js') }}"></script>
    @endpush
    @section('container')
        <div class="page">
            @include('layouts.admin.side_bar')
            @include('layouts.admin.header_admin')
            <div class="page-wrapper">
                @livewire('admin.create-aides')
                {{-- @livewire('admin.banque-edit', ['page' => request()->fullUrl(), 'banque' => $banque]) --}}
                {{-- @include("layouts.admin.include.footer") --}}
            </div>
        </div>
    @endsection
