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
                    <span itemprop="name">Aides &Conseils</span>
                    <meta itemprop="position" content="2">
                </li>
            </ol>
        </div><!-- .container-fluid -->
    </div><!-- #breadcrumb -->

    <div id="" class="lumo page-title bg-mask-secondary text-white"
        style="background-image: url(/build/images/advices/header.png);">
        <div class="container ">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="page-title-text px-3 px-lg-5 text-center ">
                        <h1 class="section-title section-title--large lh-1">
                            Conseils
                        </h1>
                        <p>Retrouvez nos conseils et informations utiles concernant les étapes du deuil, les obsèques,
                            contrats d’obsèques et la marbrerie funéraire.</p>
                    </div>
                </div>
            </div><!-- .row -->
        </div><!-- .container -->
    </div><!-- .page-title -->

    <div class="bg-layer-light-grey py-3 py-md-4 py-lg-5">
        <div class="container">
            <div class="row mb-3 mb-md-4 mb-lg-5">
                <div class="col-xl-4">
                    <form wire:submit.prevent>
                        <div class="select-container">
                            <label for="advice-category" class="sr-only">Sélectionner une catégorie</label>
                            <select wire:model.live="category" id="advice-category" class="form-select">
                                <option value="">Toutes les catégories</option>
                                <option value="avant_le_deces">Avant le décès</option>
                                <option value="apres_le_deces">Après le décès</option>
                                <option value="la_succession">La succession</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-4 mb-3">
                @foreach ($aides as $aide)
                    <div class="list-item col-md-6 col-lg-4">
                        <a href="{{ route('aides.details', $aide->slug) }}"
                            class="bg-white d-block h-100 text-decoration-none text-body" wire:navigate>
                            <div class="thumbnail">
                                <img src="{{ asset($aide->image) }}" alt="{{ $aide->titre }}" loading="lazy"
                                    class="lazyload" width="400" height="280">
                            </div>
                            <div class="p-3 p-md-4">
                                <h2 class="fs-4 fw-bold">{{ $aide->titre }}</h2>
                                <p class="lh-sm">{!! Str::limit($aide->content, 200) !!}</p>
                            </div>
                        </a>
                    </div>
                @endforeach

                @if ($aides->isEmpty())
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Aucun conseil trouvé dans cette catégorie.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-light-grey mb-n5 pb-5">
        <div class="py-3 py-md-4 py-lg-5">
            <div class="container">
                <h2 class="h3 fw-bold text-secondary mb-3 mb-md-4">Catégories de conseils</h2>
                <ul class="departements-list-container reset">
                    <li>
                        <a href="/conseils/categorie/obseques" class="text-medium-grey">
                            Obsèques
                        </a>
                    </li>
                    <li>
                        <a href="/conseils/categorie/marbrerie" class="text-medium-grey">
                            Marbrerie
                        </a>
                    </li>
                    <li>
                        <a href="/conseils/categorie/prevoyance" class="text-medium-grey">
                            Prévoyance
                        </a>
                    </li>
                </ul>
            </div><!-- .container -->
        </div>
    </div>

</div>
