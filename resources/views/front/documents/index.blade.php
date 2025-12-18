@extends('layouts.front.template_front')
@php
    $title = 'Documentations :: ' . env('APP_NAME');
    $title2 = 'Documentations';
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
                        <a itemprop="item" href="{{ route('home.homePage') }}" wire:navigate><span
                                itemprop="name">Accueil</span></a>
                        <meta itemprop="position" content="1">
                    </li>

                    <li itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ route('documents.index') }}" wire:navigate><span
                                itemprop="name">{{ $title2 }}</span></a>
                        <meta itemprop="position" content="2">
                    </li>
                </ol>
            </div><!-- .container-fluid -->
        </div><!-- #breadcrumb -->

        <div id="" class="lumo page-title text-white bg-secondary">
            <div class="row justify-content-lg-end flex-row-reverse g-0">
                <div class="col-xl-5 col-lg-8">
                    <div class="page-title-text px-3 px-lg-5 text-center text-lg-start container">
                        <h1 class="section-title section-title--large lh-1">
                            {{ $title2 }}
                        </h1>
                        {{-- <p>Les familles accompagnées par <span class="text-capitalize">Le Choix Funéraire</span> témoignent.
                            Découvrez leurs retours sur les prestations Le Choix Funéraire.</p> --}}
                    </div>
                </div>
                <div class="page-title-thumbnail col-xl-5 col-lg-4"
                    style="background-image: url(public/build/images/temoignages/header.jpg);"></div>
            </div><!-- .row -->
        </div><!-- .page-title -->

        <div class="bg-light-grey py-3 py-md-4">
            <div id="geoloc-app" class="bg-light-grey position-relative">
                <div class="glm-map-container">
                    <div class="row g-0 h-100">

                        <!-- LISTE -->
                        <div id="glm-list-container" class="col-lg-6 h-100 overflow-auto pt-0 px-3 pb-3 px-xxl-4 pb-xxl-4">

                            <!-- LISTE DES MORGUES -->
                            @forelse ($documentations as $documentation)
                                <div class="glm-list-item">
                                    <div class="p-3 p-md-4 p-xl-5 mb-3 bg-white">
                                        <div class="row g-3 justify-content-between">

                                            <div class="col-md-6 col-xl-7">
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset($documentation->image) }}" alt=""
                                                        class="img-responsive rounded" width="50" height="50"
                                                        style="margin-right:10px !important;">
                                                    <h2 class="h4 text-uppercase fw-bold">{{ $documentation->title }}</h2>
                                                </div>

                                                <div>{{ $documentation->auteur }}</div>
                                                <div>{{ $documentation->nombre_de_pages }}Pages</div>
                                                <div>{{ $documentation->nombre_de_chapitre }}Chapitres |
                                                    {{ $documentation->anne_de_parution }}</div>
                                            </div>

                                            <div class="col-md-6 col-xl-5 text-center">
                                                <a href="{{ route('documents.details', ['slug' => $documentation->slug]) }}"
                                                    wire:navigate class="btn w-100 mt-3 btn-primary">
                                                    <i class="fal fa-phone me-2"></i> Plus de détails
                                                </a>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p>Pas de morgue pour le moment</p>
                            @endforelse

                        </div>

                        <!-- CARTE -->
                        <div class="col-lg-6 h-100">
                            <div id="map" style="height: 600px; width: 100%;"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>



    </div>
@endsection
