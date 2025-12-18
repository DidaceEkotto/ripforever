@extends('layouts.front.template_front')
@php
    $title = 'Aides & Conseils :: ' . env('APP_NAME');
    $title2 = 'Aides & Conseils';
@endphp
@section('container')
    @livewire('front.aides.aides-page')
@endsection
