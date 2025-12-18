@extends('layouts.comparateur.template_comparateur')
@php
    $title = $banque->name . '- souscrire :: ' . env('APP_NAME');
    $title2 = $banque->name . '- souscrire';
@endphp
@section('container')
    @livewire('front.comparateur.souscrire', ['page' => request()->fullUrl(), 'banque' => $banque])
@endsection
