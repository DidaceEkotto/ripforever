@extends('layouts.front.template_front')
@php
    $title = '';
    $title2 = '';
@endphp
@push('styles')
    <style>
        .announcement {
            max-width: 600px;
            margin: 40px auto;
            padding: 40px;
            background-color: #ffffff;
            border: 2px solid #d3d3d3;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #000;
            text-align: center;
            margin-bottom: 20px;
        }

        .subtitle {
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 10px;
            color: #555;
        }

        .dates {
            font-size: 1.2rem;
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .services-title {
            font-size: 1.8rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            color: #000;
        }

        .service-item {
            margin-bottom: 15px;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .highlight {
            font-weight: bold;
        }

        .footer-note {
            text-align: center;
            margin-top: 30px;
            font-style: italic;
            color: #666;
        }
    </style>
@endpush
@section('container')
    <div id="content" class="bg-white">
        <div id="" class="lumo carousel-container fullwidth-carousel" data-dots="true" data-arrows="true"
            data-autoplayspeed="6000">
            <div class="carousel">
                @foreach ($bannieres as $banniere)
                    <div class="slider-item">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-11 col-xl-10">
                                    <div class="row justify-content-start">
                                        <div class="col-lg-7 col-xl-6">
                                            <div
                                                class="text-secondary  p-3 p-sm-4 p-lg-5 bg-white bg-opacity-75 shadow-lg ">
                                                <span
                                                    class="display-5 lh-1 mb-2 mb-lg-3 d-block">{{ $banniere->petit_text }}</span>
                                                <span class="fs-5 lh-sm d-block mb-3">{{ $banniere->grand_text }}</span>

                                                @if ($banniere->lien != null)
                                                    <a href="{!! $banniere->lien !!}" class="btn btn-primary" rel=""
                                                        target="_self">
                                                        {{ $banniere->text_bouton }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div><!-- .row -->
                                </div>
                            </div><!-- .row -->
                        </div><!-- .container -->


                        <img src="{{ url($banniere->image) }}" alt="{{ $banniere->petit_text }}" loading="lazy"
                            class="carousel-background-image lazyload d-block">
                    </div><!-- .slider-item -->
                @endforeach
            </div><!-- .carousel -->
            <div class="slick-arrows-container"></div><!-- .slick-arrows-container -->
            <div class="slick-nav-vertical-container"></div><!-- .slick-nav-vertical-container -->
        </div><!-- .carousel-container -->

        <div class="section bg-secondary text-white">
            <div class="container">
                <div class="row justify-content-between g-4">
                    <div class="col-xl-4 col-lg-5">
                        <h2 class="section-title">{{ env('APP_NAME') }}.</h2>
                        <div class="d-flex lh-sm">
                            <i class="fa-light fa-location-dot fs-4 mt-1 me-3"></i>
                            <p>Découvre nos partenaires fiables sur l’étendue du Cameroun, parmi plus <strong></strong></p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="pb-4 dg-white dg-b dg-e dg-sm">
                            <a href="{{ route('pompe.index') }}" wire:navigate
                                class="d-block position-relative link-underline link-underline-opacity-0">
                                <div type="search" class="form-control " id="store-locator-search">
                                    Voir la liste de nos partenaires
                                </div>

                            </a>
                        </div>
                    </div>
                </div><!-- .row  -->
            </div><!-- .container -->
        </div><!-- .section -->

        <div id="" class="container mt-4">
            <div class="row">
                <div class="spacer-50"></div>
                <div class="col-md-4">
                    <h1>
                        Bienvenue à <strong class="accent-color">RIP4EVER</strong> Services funéraires et crématoires
                    </h1>
                </div>
                <div class="col-md-4">
                    <h1 style="text-transform: capitalize">M. Mbock Joseph</h1>

                    <h3>11/12/1990, 01/10/2024</h3>
                    <p>
                    </p>
                    <p><strong>Vendredi</strong><br>
                        15 Septembre 2024<br>
                        13 heure<br>
                        Lévé de corps a l'hopital central de Yaoundé<br>
                        <br>
                        <strong>Vendredi soir</strong><br>
                        Grande veuillez au quartier essos face mobile essos<br>
                        de 22:30 jusqu'au matin<br>
                        6:00 Départ pour le village dans la région de l'EST Cameroun<br>
                        <br>
                        <strong>Dimanche 16 Septembre 2024</strong><br>
                        10H Début de cérémonie<br>
                        11:00 Grande messe
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="text-align-center">
                        <img style="width: 360px !important;height:540px !important;"
                            src="https://rip4ever.djocka.com/storage/front/images/1727747871-slider-1.jpeg" alt="">
                    </div>
                </div>

                <div class="spacer-50"></div>
            </div>
        </div><!-- .section -->

        <div id="" class="lumo section bg-white text-secondary default">
            <div class="container">
                <div class="row justify-content-between align-items-start flex-row g-4">

                    <div class="col-lg-6 col-md-5">
                        <div class="thumbnail dg-secondary dg-b dg-s">


                            <img src="public/medias/shared/Illustrations/illustration_gerer-apres-obseques_LCF.png"
                                alt="Des obsèques sur mesure " loading="lazy" class="lazyload d-block">

                        </div>
                    </div>

                    <div class="col-md-7 col-lg-6 col-xl-5">
                        <h2 class="section-title mb-3 mb-lg-4">
                            Des obsèques sur mesure
                        </h2>

                        <div class="mb-4">
                            <p>{{ env('APP_NAME') }} est le premier r&eacute;seau de <strong>pompes
                                    fun&egrave;bres</strong> et de marbriers ind&eacute;pendants en Cameroun, avec
                                ses dizaines de partenaires. Depuis toujours, nous nous engageons &agrave;
                                offrir des <strong>services fun&eacute;raires</strong> de confiance, bas&eacute;s
                                sur la fiabilit&eacute;, le respect et l&rsquo;accompagnement personnalis&eacute;.
                            </p>
                            <p>Nous vous &eacute;clairons sur votre <strong>devis obs&egrave;ques</strong> pour que
                                vous le comprenniez et que vous puissiez faire les meilleurs choix pour votre
                                defunt. Nos agences vous proposent le meilleur tarif, adapter r&eacute;ellement
                                &agrave; votre besoin.&nbsp;</p>
                            <p>&nbsp;</p>
                        </div>

                        <div class="mb-4">
                            <a href="offre-commerciale-standard.html" class="btn btn-primary" rel="" target="_self">
                                Devis Obsèques personnalisé
                            </a>
                        </div>
                    </div>

                </div><!-- .row  -->
            </div><!-- .container -->
        </div><!-- .section -->


        <div id="" class="lumo section bg-white text-secondary ">
            <div class="container">
                <div class="row justify-content-between align-items-start flex-row-reverse g-4">

                    <div class="col-lg-6 col-md-5">
                        <div class="thumbnail dg-secondary dg-t dg-e">


                            <img src="public/medias/shared/Illustrations/entretien-de-sepulture-02.png"
                                alt="expert marbrier funéraire" loading="lazy" class="lazyload d-block">

                        </div>
                    </div>

                    <div class="col-md-7 col-lg-6 col-xl-5">
                        <h2 class="section-title mb-3 mb-lg-4">
                            Experts en marbrerie funéraire
                        </h2>

                        <div class="mb-4">
                            <p>Chez chacun de nos partenaires, vous trouverez un large choix de monuments
                                fn&eacute;raires pour tous les budgets. Notre savoir faire, et nos produits
                                <strong>100% fabriqu&eacute;s au Cameroun </strong>vous permettent un choix
                                &eacute;thique et de qualit&eacute;.&nbsp;
                            </p>
                            <p>Nous dessinons des monuments fun&eacute;raire sur mesure ou au contraire vous offrons
                                des possibilit&eacute;s tout en simplicit&eacute;. Nous avons des solutions pour
                                tous les budgets pour que vous puissiez rendre l'hommage esp&eacute;r&eacute;
                                &agrave; votre proche.&nbsp;</p>
                        </div>

                        <div class="mb-4">
                            <a href="{{ route('contact.index') }}" wire:navigate class="btn btn-primary" rel=""
                                target="_self">
                                Nous contacter
                            </a>
                        </div>
                    </div>

                </div><!-- .row  -->
            </div><!-- .container -->
        </div><!-- .section -->

        <div id="" class="lumo section bg-white text-secondary ">
            <div class="container">
                <div class="row justify-content-between align-items-start flex-row g-4">

                    <div class="col-lg-6 col-md-5">
                        <div class="thumbnail dg-secondary dg-b dg-s">


                            <img src="public/medias/shared/Illustrations/pourquoi-anticiper-ses-obseques.webp"
                                alt="La meilleure offre prévoyance" loading="lazy" class="lazyload d-block">

                        </div>
                    </div>

                    <div class="col-md-7 col-lg-6 col-xl-5">
                        <h2 class="section-title mb-3 mb-lg-4">
                            La meilleure offre prévoyance
                        </h2>

                        <div class="mb-4">
                            <p>Anticiper des obs&egrave;ques c'est possible pour vous et vos proches. Se soucier
                                aujourd'hui de ses obs&egrave;ques c'est all&eacute;ger la peine de nos proches
                                demain. En vous adressant &agrave; des professionnels du fun&eacute;raire, vous
                                &ecirc;tes ceratins de faire des choix au juste prix.&nbsp;</p>
                            <p>Nos conseillers fun&eacute;raire du r&eacute;seau Le Choix sauront r&eacute;pondre
                                &agrave; toutes vos questions et vous &eacute;clairer parfaitement sur un devis de
                                pr&eacute;voyance.&nbsp;</p>
                            <p>Faites confiance &agrave; des experts du m&eacute;tier pour le choix de votre
                                pr&eacute;voyance obs&egrave;ques au sein de notre coop&eacute;rative.&nbsp;</p>
                        </div>

                        <div class="mb-4">
                            <a href="{{ route('contact.index') }}" wire:navigate class="btn btn-primary" rel=""
                                target="_self">
                                Prévoir ses obsèques
                            </a>
                        </div>
                    </div>

                </div><!-- .row  -->
            </div><!-- .container -->
        </div><!-- .section -->

        <div class="section bg-light-grey square-background-primary">
            <div class="container">
                <div class="row g-lg-5 mb-5">
                    <div class="col-lg-6">
                        <h3 class="section-title text-secondary mb-5">
                            Témoignages
                        </h3>

                        <div class="carousel-container testimony-carousel">
                            <div class="carousel">
                                @foreach ($temoignages as $temoignage)
                                    <?php
                                    $dece = \App\Models\Dece::find($temoignage->dece_id);
                                    ?>
                                    <div class="slider-item mb-3 mb-lg-4">
                                        <div class="testimony pb-4 border-bottom border-light">
                                            <blockquote class="text-medium-grey mb-0">
                                                {!! $temoignage->temoignage !!}
                                            </blockquote>
                                        </div>
                                        <div class="py-4 border-bottom border-light">
                                            <span
                                                class="fw-bold fs-5 text-secondary">{{ $temoignage->nom . ' ' . $temoignage->prenom }}</span>
                                            <br>

                                            <span class="d-block text-medium-grey mb-2">
                                                Publié le {{ $temoignage->created_at->format('d/m/Y') }}
                                            </span>

                                            <div class="star-rating">


                                                <span class="fw-bold">Pour les obsèque de
                                                    {{ $dece->nom . ' ' . $dece->prenom }}</span>
                                            </div><!-- .star-rating -->
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="slick-nav-vertical-container mt-lg-5 zi-3">
                                <div class="slick-arrows-container d-flex flex-column-reverse"></div>
                            </div>
                        </div><!-- .testimony-carousel -->

                        {{-- <a href="temoignages.html" class="btn btn-primary">Voir tous les témoignages</a> --}}
                    </div>
                    <div class="col-xl-5 col-lg-6 d-none d-lg-block">
                        <div class="thumbnail">
                            <img src="public/build/images/temoignages/header.jpg" alt="Témoignages des familles"
                                loading="lazy" class="lazyload">
                        </div>
                    </div>
                </div><!-- .row -->
            </div><!-- .container -->
        </div><!-- .section -->





        <div id="" class="lumo section bg-light-grey text-secondary">
            <div class="container">
                <div class="row justify-content-center g-4">
                    <div class="col-lg-6 d-flex flex-column justify-content-center">
                        <p class="fw-bold fs-3 lh-1 mb-0 mb-lg-3">Avis de décès {{ env('APP_NAME') }}</p>
                        <p class="mb-0">Trouver un avis de décès partout au Cameroun</p>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="pb-4 dg-secondary dg-b dg-e dg-sm">
                            <a href="{{ route('deces.index') }}" wire:navigate class="btn-card-inline btn-card-primary"
                                rel="">
                                Avis de décès
                            </a>
                        </div>
                    </div>
                </div><!-- .row  -->
            </div><!-- .container -->
        </div><!-- .section -->

    </div><!-- #content -->
@endsection
