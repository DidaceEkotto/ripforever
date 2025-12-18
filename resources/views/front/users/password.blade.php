@extends('layouts.user.template_user')
@php
    $title = 'Mot de passe :: ' . env('APP_NAME');
    $title2 = 'Mot de passe';
@endphp
@section('container')
    @livewire('front.user.user-password', ['user' => $user, 'page' => request()->fullUrl()])
@endsection
