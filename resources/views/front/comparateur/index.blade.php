@extends('layouts.comparateur.template_comparateur')
@php
    $title = 'Banque comparateur :: ' . env('APP_NAME');
@endphp
@section('container')
    @livewire('front.comparateur.index-comparateur')
    {{-- @livewire('front.comparateur.home-page') --}}
@endsection
