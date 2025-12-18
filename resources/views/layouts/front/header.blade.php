<header class="page-header origin">
    <div class="container-fluid px-0">
        <div class="menu-desktop d-none d-xl-block">
            <div class="row g-0">
                <div class="col-2">
                    <div class="logo p-1">
                        <a href="{{ route('home.homePage') }}">
                            <img height="150" width="200" src="" alt="{{ env('APP_NAME') }}" loading="lazy"
                                class="lazyload">
                        </a>
                    </div><!-- .logo -->
                </div>
                <div class="col-10">
                    <div class="d-flex flex-column flex-xl-column-reverse">
                        <div class="d-flex justify-content-between">
                            <div>
                                <nav class="navbar navbar-header-top navbar-expand h-100">
                                    <ul class="navbar-nav h-100">
                                        <li class="nav-item dropdown">
                                            <a href="#" class="nav-link dropdown-toggle" role="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                Décès
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a href="{{ route('deces.index') }}" wire:navigate
                                                        class="dropdown-item">
                                                        Annonces et décès
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="obseques.html" class="dropdown-item">
                                                        Ephéméride
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="prevoyance.html" class="dropdown-item">
                                                        Agendas
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('aides.index') }}" target="_self" class="nav-link"
                                                wire:navigate>
                                                Aides & Conseils
                                            </a>
                                        </li>
                                        <li class="nav-item dropdown">
                                            <a href="#" class="nav-link dropdown-toggle" role="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                Arts funéraires
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a href="{{ route('pompe.index') }}" wire:navigate
                                                        class="dropdown-item">
                                                        Pompe funèbres
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('marbreries.index') }}" wire:navigate
                                                        class="dropdown-item">
                                                        Marbreries
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('article_funeraires.index') }}" wire:navigate
                                                        class="dropdown-item">
                                                        Articles funèbres
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('morgue.index') }}" class="dropdown-item"
                                                        wire:navigate>
                                                        Morgues
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0);" class="dropdown-item">
                                                        Rites & pratiques
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>
                                        {{-- <li class="nav-item">
                                            <a href="temoignages.html" target="_self" class="nav-link">
                                                Témoignages
                                            </a>
                                        </li> --}}
                                        <li class="nav-item">
                                            <a href="{{ route('documents.index') }}" wire:navigate target="_self"
                                                class="nav-link">
                                                Documentation
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="" target="_blank" class="nav-link">
                                                Avis de décès
                                            </a>
                                        </li>
                                    </ul>
                                </nav><!-- .navbar.navbar-header-top -->
                            </div>
                            <div
                                class="devis-cta bg-secondary text-white d-none d-xl-flex align-items-center justify-content-center ms-auto border-end border-white">
                                <a href="{{ route('comment-publier-une-annonce.index') }}" wire:navigate
                                    class="d-flex align-items-center text-white text-decoration-none px-4 py-3 w-100 h-100">
                                    <span class="fw-bold fs-5 lh-1">Comment publier un décès ?</span>
                                </a>
                            </div><!-- .devis-cta -->
                            <div class="call-center-cta bg-primary text-white d-none d-xl-block">
                                <a href="" data-bs-toggle="modal" data-bs-target="#contact-modal"
                                    class="d-flex align-items-center text-white text-decoration-none px-4 py-3 w-100 h-100">
                                    <i class="fa-light fa-messages fs-4"></i>
                                    <span class="visually-hidden">Nous contacter</span>
                                </a>
                            </div><!-- .call-center-cta -->
                        </div><!-- .row -->
                        <nav class="navbar navbar-header-bottom navbar-expand justify-content-end py-0 bg-light-grey">

                            {{-- <div class="mx-2 fs-8">
                                <div class="d-flex align-items-center gap-1">
                                    <img height="16px"
                                        src="{{ asset('storage/front/build/images/icons/icon-google.svg') }}">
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
                                        <span>4.71/5 - <a href="temoignages.html">9051 avis</a></span>
                                    </div><!-- .star-rating -->
                                </div>
                            </div> --}}



                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a href="tel:+33978357010"
                                        class="nav-link h-100 d-flex align-items-center justify-content-start lh-1">
                                        <i class="fa-light fa-phone me-2"></i>
                                        <div>
                                            <span class="fw-bold fs-7 text-dark-grey">+237 09 78 35 70 10</span>
                                            <span class="d-block fs-8">Prix d'appel normal</span>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('user.login') }}" wire:navigate
                                        class="nav-link h-100 d-flex align-items-center justify-content-start">
                                        <i class="fa-light fa-circle-info me-2"></i>
                                        Ouvrir un compte
                                    </a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a href="#accessibility-options-modal"
                                        class="nav-link h-100 d-flex align-items-center justify-content-start"
                                        data-bs-toggle="modal" role="button">
                                        <i class="fa-light fa-universal-access me-2"></i>
                                        Outils d'accessibilité
                                        <i class="fa-light fa-chevron-down ms-2"></i>
                                    </a>
                                </li> --}}
                            </ul>
                        </nav><!-- .navbar.navbar-header-bottom -->
                    </div>
                </div>
            </div><!-- .row -->
        </div><!-- .menu-desktop -->
        <div class="menu-mobile d-xl-none">
            <div class="row g-0 justify-content-md-between">
                <div class="col-2 col-lg-1">
                    <button class="btn-toggle-menu w-100 h-100" data-action="toggle-menu">
                        <i class="bi bi-filter-left"></i>
                        <span class="visually-hidden">Menu</span>
                    </button>
                </div>
                <div class="col-4 col-sm-5 col-md-3 me-md-auto">
                    <div class="logo py-2 px-3">
                        <a href="{{ route('home.homePage') }}">
                            <img height="150" width="200" src="public/build/admin/images/logo.jpg" alt="RIP4EVER"
                                loading="lazy" class="lazyload">
                        </a>
                    </div><!-- .logo -->
                </div>
                <div
                    class="col-6 col-sm-5 col-md-auto bg-primary text-white d-flex align-items-center justify-content-center">
                    <div class="call-center-cta h-100">
                        <a href="tel:+33978357010"
                            class="d-flex align-items-center justify-content-center text-white text-decoration-none p-2 py-md-3 px-md-5 w-100 h-100">
                            <i class="fa-light fa-phone fs-2 me-3"></i>
                            <div class="text">
                                <span class="fw-bold fs-4 lh-1">7j/7 Gratuit</span>
                                <span class="small d-block">+ prix d'appel</span>
                            </div>
                        </a>
                    </div><!-- .call-center-cta -->
                </div>
            </div><!-- .row -->
            <div class="menu-mobile-container">
                <nav class="navbar navbar-header-top">
                    {{-- <div id="mobile-reviews"
                        class="bg-secondary text-white fs-8 d-flex justify-content-between p-4 rounded m-4 w-100"
                        style="z-index: 10">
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
                                <span>4.71/5 - <a href="temoignages.html" class="text-white">9051
                                        avis</a></span>
                            </div><!-- .star-rating -->
                        </div>
                    </div> --}}



                    <ul class="navbar-nav w-100">
                        <li class="nav-item dropdown">
                            <a href="" class="nav-link dropdown-toggle" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Décés
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a href="{{ route('deces.index') }}" class="dropdown-item">
                                        Annonce & décès
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" class="dropdown-item">
                                        Ephémérides
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" class="dropdown-item">
                                        Agandas
                                    </a>
                                </li>

                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('aides.index') }}" target="_self" class="nav-link">Aides</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Arts funéraires
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a href="{{ route('pompe.index') }}" wire:navigate class="dropdown-item">
                                        Pompe funèbres
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('marbreries.index') }}" wire:navigate class="dropdown-item">
                                        Marbreries
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('article_funeraires.index') }}" wire:navigate
                                        class="dropdown-item">
                                        Articles funèbres
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('morgue.index') }}" wire:navigate class="dropdown-item">
                                        Morgues
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" class="dropdown-item">
                                        Rites & pratiques
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('documents.index') }}" wire:navigate target="_self"
                                class="nav-link">Documentations</a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void(0);" target="_blank" class="nav-link">Avis de décès</a>
                        </li>
                    </ul>
                </nav><!-- .navbar.navbar-header-top -->
                <nav class="navbar navbar-header-bottom bg-light-grey">
                    <ul class="navbar-nav w-100">
                        <li class="nav-item">
                            <a href="{{ route('user.login') }}" wire:navigate class="nav-link">Ouvrir un compte</a>
                        </li>
                        {{-- <li class="nav-item">
                            <a href="#accessibility-options-modal" class="nav-link" data-bs-toggle="modal"
                                role="button">Outils d'accessibilité</a>
                        </li> --}}
                    </ul>
                </nav><!-- .navbar.navbar-header-bottom -->
            </div><!-- .menu-mobile-container -->
        </div><!-- .menu-mobile -->
    </div><!-- .container-fluid -->
</header><!-- .page-header -->
