<div>
    <div class="section agency-calendar bg-light-grey pt-0">
        <div class="container">
            {{-- <h3 class="section-title section-title--large text-secondary mb-4">
                Nos produits
            </h3> --}}
            <div class="row g-3 mb-4">

                <div class="container mt-5">
                    <div class="row">

                        @foreach ($produits as $produit)
                            <?php
                            $user = \App\Models\User::find($produit->user_id);
                            $entreprise = \App\Models\Entreprise::where('user_id', $user->id)->first();
                            ?>
                            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                                <div class="card h-100 shadow-sm border-0">

                                    <img src="{{ asset($produit->images->first()->path) }}" class="card-img-top"
                                        alt="Nom du Produit 1" style="height: 200px; object-fit: cover;">

                                    <div class="card-body d-flex flex-column">

                                        <h5 class="card-title fw-bold">{{ $produit->name }}</h5>

                                        <p class="card-text fs-4 text-danger fw-bolder mt-auto">{{ $produit->prix }}F
                                            CFA
                                        </p>
                                        <h6>{{ $user->structure }}</h6>

                                        @if ($entreprise->activite == 'article_funebre')
                                            <a href="{{ route('pompe.details.produit', ['slug' => $entreprise->slug, 'slug_produit' => $produit->slug]) }}"
                                                class="btn btn-primary mt-3" wire:navigate>
                                                Détails sur nos produits
                                            </a>
                                        @else
                                            <a href="{{ route('marbreries.details.produit', ['slug' => $entreprise->slug, 'slug_produit' => $produit->slug]) }}"
                                                class="btn btn-primary mt-3" wire:navigate>
                                                Détails sur nos produits
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>




            </div>

        </div><!-- .container -->
    </div>
</div>
