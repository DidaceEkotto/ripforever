@extends('layouts.front.template_front')
@php
    $title = 'Comment publier un avis et décè :: ' . env('APP_NAME');
    $title2 = 'Comment publier un avis et décè';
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
                        <a itemprop="item" href="{{ route('comment-publier-une-annonce.index') }}"><span
                                itemprop="name">{{ $title2 }}</span></a>
                        <meta itemprop="position" content="2">
                    </li>
                </ol>
            </div><!-- .container-fluid -->
        </div><!-- #breadcrumb -->







    </div>
@endsection
