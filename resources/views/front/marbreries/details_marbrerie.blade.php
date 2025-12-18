@extends('layouts.front.template_front')
@php
    $title = $entreprise->nom . ' :: ' . env('APP_NAME');
    $title2 = $entreprise->nom;
@endphp
@push('maps')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
@endpush
@section('container')
    <div id="content" class="bg-white">
        <div id="breadcrumb" class="bg-white">
            <div class="container-fluid py-3">
                <ol itemscope="" itemtype="https://schema.org/BreadcrumbList">
                    <li itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ route('home.homePage') }}"><span itemprop="name">Accueil</span></a>
                        <meta itemprop="position" content="1">
                    </li>

                    <li itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ route('deces.index') }}"><span
                                itemprop="name">{{ $title2 }}</span></a>
                        <meta itemprop="position" content="2">
                    </li>
                </ol>
            </div><!-- .container-fluid -->
        </div><!-- #breadcrumb -->


        <div class="page-title bg-white">
            <div class="container">
                <div class="single-header row flex-row-reverse justify-content-lg-between">
                    <div class="col-lg-6">
                        <div class="single-header-title">
                            <h1 class="section-title section-title--large text-uppercase text-secondary lh-1">
                                {{ $entreprise->nom }}</h1>
                            <h2 class="fs-3 fw-normal mb-2">Pompes funèbres à <span
                                    class="text-uppercase">{{ $user->ville }}</span></h2>
                        </div><!-- .single-header-title -->
                    </div>
                    <div class="col-lg-6">
                        <div class="single-header-thumbnail position-relative zi-2">
                            <div class="agency-carousel pe-xl-4">




                                <div id=""
                                    class="lumo carousel-container classic-carousel bg-transparent text-dark"
                                    data-slidestoshow="1" data-slidestoscroll="1" data-dots="true" data-arrows="true">

                                    <div class="carousel slick-initialized slick-slider">
                                        <div class="slick-list draggable" style="height: 348.531px;">
                                            <div class="slick-track"
                                                style="opacity: 1; width: 522px; transform: translate3d(0px, 0px, 0px);">
                                                <div class="slick-slide slick-current slick-active" data-slick-index="0"
                                                    aria-hidden="false" style="width: 522px;">
                                                    <div>
                                                        <div class="slider-item"
                                                            style="width: 100%; display: inline-block;">
                                                            <div class="thumbnail">
                                                                <img src="{{ asset($entreprise->logo) }}"
                                                                    alt="Anemone funeraire saint-georges-les-baillargeaux"
                                                                    loading="lazy" class="lazyload" width="600"
                                                                    height="400">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- .carousel -->
                                    <div class="slick-nav-vertical-container mt-3 mt-lg-0 zi-3">
                                        <div class="slick-arrows-container d-flex flex-column-reverse"></div>
                                    </div><!-- .slick-nav-vertical-container -->


                                </div><!-- .carousel-container -->
                            </div>
                        </div><!-- .single-header-thumbnail -->
                    </div>
                </div><!-- .row -->
            </div><!-- .container -->
        </div>

        <!---  --->


        <div class="section agency-contact bg-light-grey pt-0">
            <div class="container">
                <div class="row justify-content-end">
                    <div class="col-xl-6 col-lg-5">
                        <div class="py-3 py-md-5">
                            <div class="mb-3 mb-md-4">
                                <div class="row g-2 ">
                                    <div class="col-auto">
                                        <a href="tel:+33 5 49 41 08 04" class="btn btn-primary"><i
                                                class="fa-regular fa-phone" aria-hidden="true"></i>
                                            05 49 41 08 04
                                        </a>
                                    </div>

                                    <div class="col-auto">
                                        <a href="/contact" class="btn btn-transparent-primary"><i
                                                class="fa-regular fa-envelope" aria-hidden="true"></i> Nous
                                            contacter</a>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div><!-- .row -->
            </div><!-- .container -->
        </div>

        <!-- debut -->

        <div class="section agency-calendar bg-light-grey pt-0">
            <div class="container">
                <h3 class="section-title section-title--large text-secondary mb-4">
                    Nos produits
                </h3>
                <div class="row g-3 mb-4">

                    <div class="container mt-5">
                        <div class="row">

                            @foreach ($produits as $produit)
                                <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                                    <div class="card h-100 shadow-sm border-0">

                                        <img src="{{ asset($produit->images->first()->path) }}" class="card-img-top"
                                            alt="Nom du Produit 1" style="height: 200px; object-fit: cover;">

                                        <div class="card-body d-flex flex-column">

                                            <h5 class="card-title fw-bold">{{ $produit->name }}</h5>

                                            <p class="card-text fs-4 text-danger fw-bolder mt-auto">{{ $produit->prix }}F
                                                CFA
                                            </p>

                                            <a href="{{ route('marbreries.details.produit', ['slug' => $entreprise->slug, 'slug_produit' => $produit->slug]) }}"
                                                class="btn btn-primary mt-3" wire:navigate>
                                                Détails sur nos produits
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>




                </div>

            </div><!-- .container -->
        </div>

        <!-- fin -->



    </div>
@endsection
