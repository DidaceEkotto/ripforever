@extends('layouts.front.template_front')
@php
    $title = $aide->titre . ' :: ' . env('APP_NAME');
    $title2 = $aide->titre;
@endphp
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
                        <a itemprop="item" href="{{ route('aides.index') }}" wire:navigate><span itemprop="name">Aides
                                & Conseils</span></a>
                        <meta itemprop="position" content="1">
                    </li>

                    <li itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                        <span itemprop="name">{{ $aide->titre }}</span>
                        <meta itemprop="position" content="2">
                    </li>
                </ol>
            </div><!-- .container-fluid -->
        </div><!-- #breadcrumb -->

        <div id="" class="lumo page-title bg-mask-secondary text-white"
            style="background-image: url({{ asset($aide->image) }});">
            <div class="container ">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-xl-8">
                        <div class="page-title-text px-3 px-lg-5 text-center ">
                            <h1 class="section-title section-title--large lh-1">
                                Aides
                                & Conseils
                            </h1>
                            <p> {{ $aide->titre }}</p>
                        </div>
                    </div>
                </div><!-- .row -->
            </div><!-- .container -->
        </div><!-- .page-title -->

        <div id="001" class="lumo section bg-white text-secondary pb-0">
            <div class="container">
                <div class="row justify-content-center align-items-start flex-row g-4">


                    <div class="col-lg-10">
                        {!! $aide->content !!}

                        <div class="mb-4">
                            <a href="" class="btn btn-primary" rel="" target="_self">
                                Pour plus de détails nous contacter
                            </a>
                        </div>

                    </div>

                </div><!-- .row  -->
            </div><!-- .container -->
        </div>


    </div>
@endsection
