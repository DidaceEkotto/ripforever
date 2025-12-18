<!DOCTYPE html>
<html class="" lang="fr">

<head>
    <title>
        {{ isset($title) ? $title : '' }}
    </title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="{{ isset($description) ? $description : '' }}">

    <link rel="icon" href="favicon.ico">
    <link rel="canonical" href="{{ request()->fullUrl() }}">

    {{-- <link rel="preconnect" href="https://maps.googleapis.com"> --}}

    <link rel="stylesheet" href="{{ asset('storage/front/build/804.cb26f559.css') }}">
    <!-- -->
    <link rel="stylesheet" href="{{ asset('storage/front/build/app.3f9b75bb.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/front/build/flatpickr.min.css') }}">
    @stack('styles')
    <!-- LEAFLET CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <!-- LEAFLET JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- -->

    <link rel="preload" href="{{ asset('storage/front/build/fonts.f8854175.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('storage/front/build/fonts.f8854175.css') }}">
    </noscript>

    <link rel="preload" href="{{ asset('storage/front/build/geolocmap.1be4a2e7.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('storage/front/build/geolocmap.1be4a2e7.css') }}">
    </noscript>

    <script src="{{ asset('storage/front/build/runtime.2c5b4660.j') }}s" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/323.d94a5058.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/146.c0a3baf3.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/136.134529dd.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/804.29c9d141.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/app.50a8cc7e.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/425.f5d3d936.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/200.9baa6196.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/645.166ce1e0.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/flatpickr.js') }}" defer="" preload=""></script>
    <script src="{{ asset('storage/front/build/fr.js') }}" defer="" preload=""></script>

    <script src="https://kit.fontawesome.com/81430da064.js" crossorigin="anonymous" defer=""></script>
    @stack('scripts')

    @livewireStyles()




</head>

<body>
    <div id="page">









        @include('layouts.front.header')


        @yield('container')

        <footer id="footer">
            <div class="container">
                <div class="footer-reassurance bg-primary p-5 px-lg-4 px-xl-0 mb-3 mb-lg-5">
                    <div class="row justify-content-center">
                        <div class="col-xl-10">
                            <div class="d-flex flex-wrap justify-content-between">
                                {{-- <div
                                    class="col-lg-3 col-6 d-flex align-items-center justify-content-center pb-3 pb-lg-0">
                                    <div class="icon-bloc icon-bloc-heart">
                                        <span class="text-uppercase fs-8 mt-3 mt-md-4 mt-lg-0">Accompagnement
                                            <br>respectueux</span>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-3 col-6 d-flex align-items-center justify-content-center pb-3 pb-lg-0">
                                    <div class="icon-bloc icon-bloc-services">
                                        <span class="text-uppercase fs-8 mt-3 mt-md-4 mt-lg-0">Clarté des
                                            <br>prestations</span>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-3 col-6 d-flex align-items-center justify-content-center pb-3 pb-lg-0">
                                    <div class="icon-bloc icon-bloc-handshake">
                                        <span class="text-uppercase fs-8 mt-3 mt-md-4 mt-lg-0">Transparence <br>et
                                            confiance</span>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-3 col-6 d-flex align-items-center justify-content-center pb-3 pb-lg-0">
                                    <div class="icon-bloc icon-bloc-pins">
                                        <span class="text-uppercase fs-8 mt-3 mt-md-4 mt-lg-0">Sérénité <br>et
                                            proximité</span>
                                    </div>
                                </div> --}}
                            </div><!-- .row -->
                        </div>
                    </div><!-- .row -->
                </div><!-- .footer-reassurance -->
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="border-bottom border-white">
                            <div class="row justify-content-between g-4 pb-4">
                                <div class="col-lg-4">
                                    <div class="border-bottom border-white pb-3">
                                        {{-- <button class="btn btn-white d-block w-100 mb-3" data-bs-toggle="modal"
                                            data-bs-target="#devis-modal">
                                            Demander un devis
                                        </button> --}}
                                        <a href="{{ route('contact.index') }}" wire:navigate
                                            class="btn btn-transparent-light d-block mb-3">Nous
                                            contacter</a>
                                    </div>






                                    <div class="d-flex flex-wrap justify-content-between gap-3 py-3 align-items-center">
                                        <p class="text-uppercase fs-8 m-0">Suivez-nous</p>
                                        <div class="social-networks d-flex gap-2">
                                            <a href="https://www.facebook.com/choixfuneraire/?locale=fr_FR"
                                                target="_blank" rel="noreferrer noopener nofollow">
                                                <i class="fa-brands fa-facebook-f"></i>
                                                <span class="visually-hidden">Suivez-nous sur Facebook</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-7 col-lg-8">
                                    <div class="text-uppercase fs-8 pb-3">
                                        Questions fréquentes
                                    </div>
                                    <ul class="reset">
                                        <li class="mb-3">
                                            <a href="questions-frequentes.html#que-faire-en-cas-de-deces"
                                                class="btn-card-inline btn-card-primary text-medium-grey">
                                                <span>Que faire en cas de décès ?</span>
                                            </a>
                                        </li>
                                        <li class="mb-3">
                                            <a href="questions-frequentes.html#comment-choisir-un-cercueil-en-fonction-des-funerailles-des-materiaux-et-de-son-budget"
                                                class="btn-card-inline btn-card-primary text-medium-grey">
                                                <span>Comment choisir un cercueil en fonction des funérailles, des
                                                    matériaux et de son budget ?</span>
                                            </a>
                                        </li>
                                        <li class="mb-3">
                                            <a href="questions-frequentes.html#pourquoi-souscrire-a-un-contrat-de-prevoyance"
                                                class="btn-card-inline btn-card-primary text-medium-grey">
                                                <span>Pourquoi souscrire à un contrat de prévoyance ?</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <a href="questions-frequentes.html" class="text-light-grey text-decoration-none">
                                        <span class="text-decoration-underline">Voir toutes les questions <i
                                                class="fa-light fa-arrow-right ms-2"></i></span>
                                    </a>
                                </div>
                            </div><!-- .row -->
                        </div>
                        {{-- <div class="py-5 border-bottom border-white">
                            <div class="row">
                                <div class="">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 mb-3">
                                            <span
                                                class="d-block text-uppercase fs-8 fw-semibold mb-3">Prestations</span>
                                            <ul class="navbar-nav">
                                                <li class="nav-item">
                                                    <a href="obseques.html" target="_self" class="nav-link pt-0">
                                                        Obsèques
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="marbrerie.html" target="_self" class="nav-link pt-0">
                                                        Marbrerie
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="prevoyance.html" target="_self" class="nav-link pt-0">
                                                        Prévoyance
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="devis-obseques-web.html" target="_self"
                                                        class="nav-link pt-0">
                                                        Demande de devis
                                                    </a>
                                                </li>
                                            </ul><!-- .navbar-nav -->
                                        </div>
                                        <div class="col-lg-4 col-md-6 mb-3">
                                            <span class="d-block text-uppercase fs-8 fw-semibold mb-3">Informations
                                                pratiques</span>
                                            <ul class="navbar-nav">
                                                <li class="nav-item">
                                                    <a href="questions-frequentes.html" target="_self"
                                                        class="nav-link pt-0">
                                                        FAQ
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="conseils.html" target="_self" class="nav-link pt-0">
                                                        Nos conseils funéraires
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="le-choix-des-mots.html" target="_self"
                                                        class="nav-link pt-0">
                                                        Le choix des mots
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="avis-de-deces.html" target="_self"
                                                        class="nav-link pt-0">
                                                        Avis de décès
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="actualites.html" target="_self" class="nav-link pt-0">
                                                        Nos actualités
                                                    </a>
                                                </li>
                                            </ul><!-- .navbar-nav -->
                                        </div>
                                        <div class="col-lg-4 col-md-6 mb-3">
                                            <span class="d-block text-uppercase fs-8 fw-semibold mb-3">Le choix
                                                funéraire</span>
                                            <ul class="navbar-nav">
                                                <li class="nav-item">
                                                    <a href="agences.html" target="_self" class="nav-link pt-0">
                                                        Nos agences
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="qui-sommes-nous.html" target="_self"
                                                        class="nav-link pt-0">
                                                        Qui sommes-nous
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="qui-sommes-nous/espace-presse.html" target="_self"
                                                        class="nav-link pt-0">
                                                        Espace presse
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="temoignages.html" target="_self" class="nav-link pt-0">
                                                        Témoignages
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="contact-1.html" target="_self" class="nav-link pt-0">
                                                        Nous contacter
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="reclamations.html" target="_self" class="nav-link pt-0">
                                                        Réclamations
                                                    </a>
                                                </li>
                                            </ul><!-- .navbar-nav -->
                                        </div>
                                    </div><!-- .row -->
                                </div>
                            </div>
                        </div> --}}
                        {{-- <div
                            class="py-5 border-bottom border-white d-flex align-items-center justify-content-center flex-wrap gap-3">
                            <div>
                                <img src="public/build/images/partenaires/le-choix-funeraire-2.png"
                                    alt="Le Choix Funéraire" loading="lazy" class="lazyload" height="48"
                                    width="68">
                            </div>
                            <div>
                                <img src="public/build/images/partenaires/udife-formation-2.png" alt="Udife Formation"
                                    loading="lazy" class="lazyload" height="24" width="110">
                            </div>
                            <div>
                                <img src="public/build/images/partenaires/udife.png" alt="Udife" loading="lazy"
                                    class="lazyload" height="68" width="96">
                            </div>
                        </div> --}}
                        <div class="py-5 text-center">
                            <?php
                            $date_1 = 2025;
                            $date_2 = date('Y');
                            ?>
                            <p class="mb-2">

                                &copy;
                                @if ($date_1 == $date_2)
                                    {{ $date_1 }}
                                @else
                                    {{ $date_1 }} - {{ $date_2 }}
                                @endif
                                {{ env('APP_NAME') }}
                            </p>
                            <ul class="site-info">
                                <li><a href="javascript:void(0);">Mentions légales</a></li>
                                <li><a href="javascript:void(0);">CGU</a></li>
                                <li><a href="javascript:void(0);">Politique d'utilisation des données
                                        personnelles</a></li>
                                <li><a href="javascript:void(0);">Politique cookies</a></li>
                            </ul>
                        </div>
                    </div>
                </div><!-- .row -->
            </div>
        </footer>

        <div class="modal" id="contact-modal" aria-hidden="true" aria-labelledby="contact-modal-label" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content p-3 p-md-4">
                    <div class="d-flex justify-content-end mb-3 mb-md-4">
                        <button class="modal-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark fs-3 text-medium-grey"></i>
                            {{-- <span class="visually-hidden">Fermer</span> --}}
                            <span class=""
                                style="color:black;font-weight:bold;font-size:1.1em !important;">Fermer</span>
                        </button>
                    </div>
                    <div class="mb-3 mb-lg-4 border-bottom border-white">
                        <p class="fs-5 fw-bold mb-1"><i class="fa-regular fa-phone me-2"></i> Par téléphone</p>
                        <p class="text-medium-grey lh-sm">Nous sommes à votre disposition tous les jours de la semaine
                            au</p>
                        <a href="tel:+33978357010" class="btn btn-primary fw-bold fs-5 mb-2 d-block">09 78 35 70
                            10</a>
                        <p class="text-primary text-center mb-0"><span class="fw-bold">7j/7 - Service gratuit</span> +
                            prix d'appel</p>
                    </div>
                    <div class="my-3 my-lg-4 border-bottom border-white">
                        <p class="fs-5 fw-bold mb-1"><i class="fa-regular fa-envelope me-2"></i> Par email</p>
                        <p class="text-medium-grey lh-sm">Nous collaborateurs sont à votre disposition pour toutes vos
                            questions.</p>
                        <a href="contact-1.html" class="btn btn-primary mb-2 d-block">Nous contacter</a>
                    </div>
                    <div class="my-3 my-lg-4">
                        <p class="fs-5 fw-bold mb-1"><i class="fa-regular fa-location-dot me-2"></i> En agence</p>
                        <p class="text-medium-grey lh-sm">Trouvez l'agence la plus proche de chez vous.</p>
                        <a href="agences.html" class="btn btn-transparent-primary mb-2 d-block">Trouver votre
                            agence</a>
                    </div>
                </div>
            </div>
        </div>



        {{-- <div id="mobile-reviews-popup"
            class="bg-secondary text-white fs-8 d-flex justify-content-between p-4 roundedd-none d-xl-none mx-4 mb-4 border position-fixed bottom-0 end-0 start-0"
            style="z-index: 10">
            <div id="mobile-reviews-popup-close" class="position-absolute end-0 top-0 m-2">
                <i class="fa fa-close"></i>
            </div>
            <div class="d-flex align-items-center gap-1">
                <img height="16px" src="build/images/icons/icon-google.svg">
                Avis google
            </div>
            <div>
                <div class="star-rating average-score fs-8">
                    <div class="lvl me-0 active">
                        <i class="fa-solid fa-star"></i>
                        <span class="visually-hidden">1</span>
                    </div>
                    <div class="lvl me-0 active">
                        <i class="fa-solid fa-star"></i>
                        <span class="visually-hidden">2</span>
                    </div>
                    <div class="lvl me-0 active">
                        <i class="fa-solid fa-star"></i>
                        <span class="visually-hidden">3</span>
                    </div>
                    <div class="lvl me-0 active">
                        <i class="fa-solid fa-star"></i>
                        <span class="visually-hidden">4</span>
                    </div>
                    <div class="lvl me-0 active">
                        <i class="fa-solid fa-star"></i>
                        <span class="visually-hidden">5</span>
                    </div>
                    <span>4.71/5 - <a href="temoignages.html" class="text-white">9051 avis</a></span>
                </div><!-- .star-rating -->
            </div>
        </div> --}}


    </div><!-- #page -->
    @livewireScripts()
</body>



</html>
