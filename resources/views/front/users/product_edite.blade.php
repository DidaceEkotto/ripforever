@extends('layouts.user.template_user')
@php
    $title = $product->name . ' :: ' . env('APP_NAME');
    $title2 = $product->name;
@endphp
@section('container')
    @livewire('front.user.edition-product', ['productId' => $product->id, 'page' => request()->fullUrl()])
@endsection
