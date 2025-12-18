@extends('layouts.front.template_front')
@php
    $title = 'Articles funeraires :: ' . env('APP_NAME');
    $title2 = 'Articles funeraires';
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
                        <a itemprop="item" href="{{ route('article_funeraires.index') }}"><span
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

        @livewire('front.article.article-funeraire', ['page' => request()->fullUrl()])



    </div>
@endsection
