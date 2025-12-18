@extends('layouts.user.template_user')
@php
    $title = 'Liste des produits :: ' . env('APP_NAME');
    $title2 = 'Liste des produits';
@endphp
@section('container')
    @livewire('front.user.list-product', ['products' => $products, 'page' => request()->fullUrl()])
@endsection
