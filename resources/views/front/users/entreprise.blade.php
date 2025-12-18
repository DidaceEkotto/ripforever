@extends('layouts.user.template_user')
@php
    $title = "Information de l'entreprise :: " . env('APP_NAME');
    $title2 = "Information de l'entreprise";
@endphp
@section('container')
    @livewire('front.user.information-entreprise', ['page' => request()->fullUrl(), 'entreprise' => $entreprise])
@endsection
