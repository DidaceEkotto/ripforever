@extends('layouts.front.template_front')
@php
    $title = $entreprise->nom . ' :: ' . env('APP_NAME');
    $title2 = $entreprise->nom;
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
                                        <img id="mainImage" src="{{ asset($produit->images()->first()->path) }}"
                                            alt="Produit" class="img-fluid main-image rounded">
                                    </div>

                                    <!-- Miniatures -->
                                    <div class="row g-2">
                                        @foreach ($images as $image)
                                            <div class="col-3">
                                                <img src="{{ asset($image->path) }}"
                                                    class="img-fluid thumbnail-img rounded active"
                                                    onclick="changeImage(this)" alt="Miniature 1">
                                            </div>
                                        @endforeach

                                    </div>
                                </div>

                                <!-- Section Détails du Produit -->
                                <div class="col-lg-12">
                                    <h1 class="mb-3">{{ $produit->name }}</h1>

                                    <div class="mb-3">
                                        <span class="badge bg-primary">Nouveau</span>
                                        <span class="badge bg-success">En Stock</span>
                                    </div>

                                    <!-- Prix -->
                                    <div class="price mb-4">
                                        {{ $produit->prix }} FCFA
                                    </div>

                                    <!-- Description -->
                                    <div class="mb-4">
                                        <h5>Description</h5>
                                        {!! $produit->content !!}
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
                                    <h5 class="mb-0"><i class="bi bi-telephone-fill me-2"></i>Contactez-nous
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <i class="bi bi-telephone contact-icon text-primary"></i>
                                        <strong>Téléphone:</strong> +237 {{ $entreprise->telephone }}
                                    </div>
                                    <div class="mb-3">
                                        <i class="bi bi-whatsapp contact-icon text-success"></i>
                                        <strong>WhatsApp:</strong> +237 {{ $entreprise->telephone }}
                                    </div>
                                    <div class="mb-3">
                                        <i class="bi bi-envelope contact-icon text-danger"></i>
                                        <strong>Email:</strong> {{ $user->email }}
                                    </div>
                                    <div class="mb-0">
                                        <i class="bi bi-geo-alt contact-icon text-warning"></i>
                                        <strong>Adresse:</strong> Douala, Cameroun
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="p-2">
                                            <a href="" class="btn  btn-primary">Nous contacter directement sur
                                                Whatsapp</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- envoyer  nous un email-->
                            <div class="card border-primary mt-4">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-telephone-fill me-2"></i>Laissez-vous un Email
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @livewire('front.components.contact-pompe', ['user' => $user, 'produit' => $produit, 'page' => request()->fullUrl(), 'entreprise' => $entreprise, 'type' => 'marbreries'])
                                </div>

                            </div>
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
