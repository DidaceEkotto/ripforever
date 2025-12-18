@extends('layouts.comparateur.template_comparateur')
@php
    $title = $banque->name . '- Détails :: ' . env('APP_NAME');
    $title2 = $banque->name . '- Détails';
@endphp
@push('tailwindscss')
    <style>
        body {
            background-color: #f5f6fa;
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        }

        .panel-custom {
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .section-title {
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .feature-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #fff;
        }

        .text-icon {
            font-size: 18px;
            margin-right: 10px;
        }

        .badge-tag {
            background: #eee;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin-right: 5px;
        }

        .logo {
            max-height: 100px;
            margin-bottom: 10px;
        }

        .info-grid>.col-xs-6 {
            margin-bottom: 15px;
        }

        .icon-blue {
            color: #007bff;
        }
    </style>
@endpush
@section('container')
    @livewire('front.comparateur.comparateur-details', ['bankId' => $banque->id])
    {{-- @livewire('front.comparateur.details-banque', ['bankId' => $banque->id]) --}}
@endsection
