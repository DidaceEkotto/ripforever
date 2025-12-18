@extends('layouts.user.template_user')
@php
    $title = 'Mon profile :: ' . env('APP_NAME');
    $title2 = 'Mon profile';
@endphp
@section('container')
    @livewire('front.user.user-profile', ['user' => $user, 'page' => request()->fullUrl()])
@endsection
