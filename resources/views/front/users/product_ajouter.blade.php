@extends('layouts.user.template_user')
@php
    $title = 'Ajouter un produit :: ' . env('APP_NAME');
    $title2 = 'Ajouter un produit';
@endphp
@section('container')
    @livewire('front.user.ajouter-product', ['page' => request()->fullUrl()])
@endsection
