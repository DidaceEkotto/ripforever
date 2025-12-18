@extends('layouts.admin.template_admin')
@php
    $title = 'Ajouter un avis et décès :: ' . env('APP_NAME');
    $title2 = 'Ajouter un avis et décès';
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
                @livewire('admin.add-deces', ['title' => $title2])
                {{-- @include("layouts.admin.include.footer") --}}
            </div>
        </div>
    @endsection
