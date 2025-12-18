@extends('layouts.admin.template_admin')
@php
    $title = 'Liste des utilisateurs :: ' . env('APP_NAME');
    $title2 = 'Liste des utilisateurs';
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
                @livewire('admin.all-users', ['title' => $title2, 'page' => request()->fullUrl()])
                {{-- @include("layouts.admin.include.footer") --}}
            </div>
        </div>
    @endsection
