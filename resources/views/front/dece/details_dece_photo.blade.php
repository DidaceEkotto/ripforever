@extends('layouts.front.template_front')

@php
    $title = $dece->nom . ' ' . $dece->prenom . ' :: ' . env('APP_NAME');
    $title2 = $dece->nom . ' ' . $dece->prenom;
    $title3 = $dece->nom . ' ' . $dece->prenom;
@endphp

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/css/lightbox.min.css" rel="stylesheet">
    <style>
        .active_classe {
            text-decoration: underline;
            font-size: 1.3em !important;
            color: black !important;
            font-weight: bold !important;
        }

        .gallery-img {
            width: 100%;
            /* height: 350px; */
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .gallery-img:hover {
            transform: scale(1.05);
        }

        .gallery-item {
            margin-bottom: 24px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/js/lightbox-plus-jquery.min.js"></script>
@endpush

@section('container')
    <div id="content" class="bg-white">
        <div id="breadcrumb" class="bg-white">
            <div class="container-fluid py-3">
                <ol itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ route('home.homePage') }}"><span itemprop="name">Accueil</span></a>
                        <meta itemprop="position" content="1">
                    </li>
                    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ route('deces.details', ['identifiant' => $dece->identifiant]) }}">
                            <span itemprop="name">{{ $title3 }}</span>
                        </a>
                        <meta itemprop="position" content="2">
                    </li>
                </ol>
            </div>
        </div>

        <div class="lumo page-title text-white bg-secondary">
            <div class="row justify-content-lg-end flex-row-reverse g-0">
                <div class="col-xl-5 col-lg-8">
                    <div class="page-title-text px-3 px-lg-5 text-center text-lg-start container">
                        <h1 class="section-title section-title--large lh-1">{{ $title3 }}</h1>
                        <p>{{ date('d/m/Y', strtotime($dece->date_naissance)) }} -
                            {{ date('d/m/Y', strtotime($dece->date_dece)) }}</p>
                    </div>
                </div>
                <div class="page-title-thumbnail col-xl-5 col-lg-4"
                    style="background-image: url({{ asset($dece->photo) }});"></div>
            </div>
        </div>

        <div class="container">
            @include('layouts.front.include.menu_dece', ['dece' => $dece])

            <div class="row">
                @foreach ($photos as $photo)
                    <div class="col-md-4 col-lg-4 gallery-item">
                        <a href="{{ asset($photo->photo) }}" data-lightbox="galerie"
                            data-title="{{ $dece->nom . ' ' . $dece->prenom }}">
                            <img src="{{ asset($photo->photo) }}" alt="{{ $dece->nom }}" class="gallery-img">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
