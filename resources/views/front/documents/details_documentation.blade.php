@extends('layouts.front.template_front')
@php
    $title = $documentation->title . ' :: ' . env('APP_NAME');
    $title2 = $documentation->title;
@endphp
@push('maps')
    <style>
        .thumbnail-img {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .thumbnail-img:hover {
            border-color: #0d6efd;
            transform: scale(1.05);
        }

        .thumbnail-img.active {
            border-color: #0d6efd;
        }

        .main-image {
            max-height: 500px;
            object-fit: contain;
        }

        .price {
            font-size: 2rem;
            color: #198754;
            font-weight: bold;
        }

        .contact-icon {
            font-size: 1.5rem;
            margin-right: 10px;
        }
    </style>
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
                                itemprop="name">Documents</span></a>
                        <meta itemprop="position" content="1">
                    </li>

                    <li itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="javascript:void(0);"><span itemprop="name">{{ $title2 }}</span></a>
                        <meta itemprop="position" content="2">
                    </li>
                </ol>
            </div><!-- .container-fluid -->
        </div><!-- #breadcrumb -->

        <!-- debut du code -->

        <div class="container-fluid">
            <div>
                <div>
                    <div class="row">

                        <!-- LISTE -->
                        <div class="col-lg-7">
                            <div class="">
                                <!-- Section Images -->
                                <div class="col-lg-12 mb-4">
                                    <!-- Image principale -->
                                    <div class="mb-3 text-center bg-light p-3 rounded">
                                        <img id="mainImage" src="{{ asset($documentation->image) }}" alt="Produit"
                                            class="img-fluid main-image rounded">
                                    </div>


                                </div>

                                <!-- Section Détails du Produit -->
                                <div class="col-lg-12">
                                    <h1 class="mb-3">{{ $documentation->title }}</h1>

                                    <div class="mb-3">
                                        <span class="badge bg-primary">Auteur: {{ $documentation->auteur }}</span>
                                        <span class="badge bg-success">Pages: {{ $documentation->nombre_de_pages }}</span>
                                    </div>

                                    <!-- Prix -->
                                    @if ($documentation->prix)
                                        <div class="price mb-4">
                                            {{ $documentation->prix }} FCFA
                                        </div>
                                    @endif


                                    <!-- Description -->
                                    <div class="mb-4">
                                        <h5>Description</h5>
                                        {!! $documentation->content !!}
                                    </div>

                                    <!-- Boutons d'action -->
                                    {{-- <div class="d-grid gap-2 mb-4">
                                            <button class="btn btn-primary btn-lg">
                                                <i class="bi bi-cart-plus me-2"></i>Ajouter au Panier
                                            </button>
                                            <button class="btn btn-outline-secondary">
                                                <i class="bi bi-heart me-2"></i>Ajouter aux Favoris
                                            </button>
                                        </div> --}}


                                </div>
                            </div>
                        </div>

                        <!-- CARTE -->
                        <div class="col-lg-5 h-100 p-1">
                            <!-- Coordonnées de Contact -->
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-telephone-fill me-2"></i>Informations sur le document
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <i class="bi bi-telephone contact-icon text-primary"></i>
                                        <strong>Titre:</strong> {{ $documentation->title }}
                                    </div>
                                    <div class="mb-3">
                                        <i class="bi bi-whatsapp contact-icon text-success"></i>
                                        <strong>Auteur:</strong> {{ $documentation->auteur }}
                                    </div>
                                    <div class="mb-3">
                                        <i class="bi bi-envelope contact-icon text-danger"></i>
                                        <strong>Année de parution:</strong> {{ $documentation->anne_de_parution }}
                                    </div>
                                    @if ($documentation->prix)
                                        <div class="mb-3">
                                            <i class="bi bi-geo-alt contact-icon text-warning"></i>
                                            <strong>Prix:</strong> {{ $documentation->prix }} FCFA
                                        </div>
                                    @endif
                                    <div class="mb-3">
                                        <i class="bi bi-geo-alt contact-icon text-warning"></i>
                                        <strong>Nombre de pages:</strong> {{ $documentation->nombre_de_pages }} pages
                                    </div>
                                    <div class="mb-3">
                                        <i class="bi bi-geo-alt contact-icon text-warning"></i>
                                        <strong>Nombre de chapitre:</strong> {{ $documentation->nombre_de_chapitre }}
                                        chapitres
                                    </div>
                                    @if ($documentation->lien)
                                        <div class="mb-3">
                                            <i class="bi bi-geo-alt contact-icon text-warning"></i>
                                            <strong>Lien:</strong> <a href="{{ $documentation->lien }}"
                                                target="_blank">Acheter le livre</a>
                                        </div>
                                    @endif
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="p-2">
                                            <a href="{{ asset($documentation->documents) }}"
                                                download="{{ $documentation->documents }}"
                                                class="btn  btn-primary">Télécharger le livre</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- envoyer  nous un email-->
                            {{-- <div class="card border-primary mt-4">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-telephone-fill me-2"></i>Laissez-vous un Email
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @livewire('front.components.contact-pompe', ['user' => $user, 'produit' => $produit, 'page' => request()->fullUrl(), 'entreprise' => $entreprise, 'type' => 'marbreries'])
                                </div>

                            </div> --}}
                            <!-- fin -->
                        </div>

                    </div>
                </div>
            </div>
        </div>


        <!-- fin du code -->

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            function changeImage(element) {
                // Changer l'image principale
                document.getElementById('mainImage').src = element.src.replace('150x100', '600x400');

                // Retirer la classe active de toutes les miniatures
                document.querySelectorAll('.thumbnail-img').forEach(img => {
                    img.classList.remove('active');
                });

                // Ajouter la classe active à la miniature cliquée
                element.classList.add('active');
            }
        </script>

    </div>
@endsection
