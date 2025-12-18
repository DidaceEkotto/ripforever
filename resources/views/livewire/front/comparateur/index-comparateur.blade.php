<div>
    <header class="headernav">
        <div class="container">
            <div class="row">
                <div class="col-lg-1 col-xs-3 col-sm-2 col-md-2 logo">
                    <a href="{{ route('home.homePage') }}"><img src="{{ asset('storage/front/assets/imgs/logo.jpg') }}"
                            alt="Logo" style="width: 50px !important;height:50px !important;"></a>
                </div>
                <div class="col-lg-3 col-xs-9 col-sm-5 col-md-3 selecttopic">
                    <div class="dropdown">
                        <a class="dropdown-toggle" href="{{ route('home.homePage') }}"
                            style="font-weight: bold !important;">JAMAFINANCE</a>
                        {{-- <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="topic.html?game=borderlands1">Borderlands 1</a></li>
                            <li><a class="dropdown-item" href="topic.html?game=borderlands2">Borderlands 2</a></li>
                            <li><a class="dropdown-item" href="topic.html?game=borderlands3">Borderlands 3</a></li>
                        </ul> --}}
                    </div>
                </div>
                <div class="col-lg-4 search hidden-xs hidden-sm col-md-3">
                    <div class="wrap">
                        <form wire:submit.prevent class="form">
                            <div class="pull-left txt">
                                <input type="text" class="form-control" wire:model.live.debounce.500ms="search"
                                    placeholder="Rechercher une banque" aria-label="Rechercher une banque">
                            </div>
                            <div class="clearfix"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="content">
        <br><br>
        <div class="container">
            <div class="row">
                <!-- Filtres -->
                <!-- Bouton Filtre Mobile -->
                <div class="visible-xs visible-sm text-center" style="margin-bottom: 15px; padding: 0 15px;">
                    <button class="btn btn-primary btn-block" wire:click="toggleFilters">
                        <i class="glyphicon glyphicon-filter"></i> Filtres
                    </button>
                </div>

                <!-- Filtres Desktop -->
                <div class="col-lg-4 col-md-4 hidden-xs hidden-sm">
                    <div class="sidebarblock">
                        <h2 style="font-size: 20px !important;">Filtre
                            <button style="font-size: 14px !important;text-decoration:underline !important;"
                                wire:click="resetFilters" class="btn btn-sm btn-link">Réinitialiser x</button>
                        </h2>
                        <div class="divline"></div>
                        <div class="blocktxt">
                            <label
                                style="font-size:15px !important;font-weight:bold !important;text-transform:uppercase !important;display:block !important;">
                                Institution.
                            </label>
                            <div class="form-group">
                                @foreach ($organismes as $organisme)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" wire:model.live="organisme_id"
                                            id="org_{{ $organisme->id }}" value="{{ $organisme->id }}"
                                            @checked($organisme->id == $organisme_id)>
                                        <label class="form-check-label" for="org_{{ $organisme->id }}"
                                            style="text-transform: uppercase">{{ $organisme->name }}</label>
                                    </div>
                                @endforeach
                            </div>

                            <label
                                style="font-size:15px !important;font-weight:bold !important;text-transform:uppercase !important;display:block !important;">
                                Type de compte
                            </label>
                            <div class="form-group">
                                @foreach (['Epargne', 'Courant', 'Premium', 'Platinum'] as $type)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" wire:model.live="type_de_compte"
                                            id="type_{{ $loop->index }}" value="{{ $type }}"
                                            @checked(in_array($type, $type_de_compte))>
                                        <label class="form-check-label" for="type_{{ $loop->index }}">
                                            {{ $type }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <div class="row" style="padding: 0 15px;">
                                <label>Fonctionnement du compte</label>
                                <label
                                    class="pull-right">{{ number_format($cout_fonctionnement_du_compte_min, 0, ',', ' ') }}
                                    -
                                    {{ number_format($cout_fonctionnement_du_compte_max, 0, ',', ' ') }} XAF</label>
                            </div>
                            <div class="form-group">
                                <input type="range" class="form-control-range" min="0" max="500000"
                                    step="1000" wire:model.lazy="cout_fonctionnement_du_compte_max"
                                    wire:change="$refresh">
                            </div>

                            <div class="row" style="padding: 0 15px;">
                                <label>Deposite minimum</label>
                                <label class="pull-right">{{ number_format($deposite_minimum_min, 0, ',', ' ') }} -
                                    {{ number_format($deposite_minimum_max, 0, ',', ' ') }} XAF</label>
                            </div>
                            <div class="form-group">
                                <input type="range" class="form-control-range" min="0" max="100000"
                                    step="1000" wire:model.lazy="deposite_minimum_max" wire:change="$refresh">
                            </div>
                            <div class="row" style="padding: 0 15px;">
                                <label>frais de fonctionnement</label>
                                <label
                                    class="pull-right">{{ number_format($frais_de_fonctionnement_min, 0, ',', ' ') }} -
                                    {{ number_format($frais_de_fonctionnement_max, 0, ',', ' ') }} XAF</label>
                            </div>
                            <div class="form-group">
                                <input type="range" class="form-control-range" min="0" max="100000"
                                    step="1000" wire:model.lazy="frais_de_fonctionnement_max" wire:change="$refresh">
                            </div>
                            <div class="row" style="padding: 0 15px;">
                                <label>Frais de dossier</label>
                                <label class="pull-right">{{ number_format($frais_de_dossier_min, 0, ',', ' ') }} -
                                    {{ number_format($frais_de_dossier_max, 0, ',', ' ') }} XAF</label>
                            </div>
                            <div class="form-group">
                                <input type="range" class="form-control-range" min="0" max="50000"
                                    step="1000" wire:model.lazy="frais_de_dossier_max" wire:change="$refresh">
                            </div>

                            <div class="row" style="padding: 0 15px;">
                                <label>Taux d'intérêt crédit</label>
                                <label class="pull-right">{{ $interest_rate_min }}% -
                                    {{ $interest_rate_max }}%</label>
                            </div>
                            <div class="form-group">
                                <input type="range" class="form-control-range" min="0" max="15"
                                    step="0.5" wire:model.lazy="interest_rate_max" wire:change="$refresh">
                            </div>
                            <div class="row" style="padding: 0 15px;">
                                <label>Taux d'intérêt compte épargne</label>
                                <label class="pull-right">{{ $taux_interet_compte_epargne_min }}% -
                                    {{ $taux_interet_compte_epargne_max }}%</label>
                            </div>
                            <div class="form-group">
                                <input type="range" class="form-control-range" min="0" max="20"
                                    step="0.5" wire:model.lazy="taux_interet_compte_epargne_max"
                                    wire:change="$refresh">
                            </div>

                            <label
                                style="font-size:15px !important;font-weight:bold !important;text-transform:uppercase !important;display:block !important;">
                                Fonctionnalité
                            </label>
                            <div class="form-group">
                                <label class="switch">
                                    <input type="checkbox" wire:model.live="application_web" id="mobile-web">
                                    <span class="slider"></span>
                                </label>
                                <span class="switch-label">Site web</span>
                            </div>
                            <div class="form-group">
                                <label class="switch">
                                    <input type="checkbox" wire:model.live="service_decouvert"
                                        id="application-mobile">
                                    <span class="slider"></span>
                                </label>
                                <span class="switch-label">Découverte</span>
                            </div>
                            <div class="form-group">
                                <label class="switch">
                                    <input type="checkbox" wire:model.live="application_mobile"
                                        id="application-mobile">
                                    <span class="slider"></span>
                                </label>
                                <span class="switch-label">Application mobile</span>
                            </div>
                            <div class="form-group">
                                <label class="switch">
                                    <input type="checkbox" wire:model.live="has_bank_card" id="carte-bancaire">
                                    <span class="slider"></span>
                                </label>
                                <span class="switch-label">Carte bancaire</span>
                            </div>
                            {{-- <div class="form-group">
                                <label class="switch">
                                    <input type="checkbox" wire:model.live="has_mobile_payment" id="paiement-mobile">
                                    <span class="slider"></span>
                                </label>
                                <span class="switch-label">Paiement mobile</span>
                            </div> --}}

                            <label
                                style="font-size:15px !important;font-weight:bold !important;text-transform:uppercase !important;display:block !important;">
                                Pays
                            </label>
                            <div class="row">
                                @foreach ($countries as $country)
                                    <div class="col-xs-6 col-sm-6 flag-option">
                                        <input type="radio" wire:model.live="countrie_id"
                                            id="country_{{ $country->id }}" value="{{ $country->id }}"
                                            @checked($country->id == $countrie_id)>
                                        <label for="country_{{ $country->id }}">
                                            <img src="{{ asset($country->flag) }}" alt="{{ $country->name }}"
                                                class="flag-img">
                                            <div class="country-name">{{ $country->name }}</div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overlay Mobile -->
                @if ($showFilters)
                    <div class="mobile-filter-overlay">
                        <div class="mobile-filter-container">
                            <div class="mobile-filter-header">
                                <h2>Filtres</h2>
                                <button wire:click="toggleFilters" class="close-filter-btn">
                                    &times;
                                </button>
                            </div>

                            <div class="blocktxt" style="padding: 15px;">
                                <!-- Institution -->
                                <label
                                    style="font-size:15px !important;font-weight:bold !important;text-transform:uppercase !important;display:block !important;">
                                    Institution.
                                </label>
                                <div class="form-group">
                                    @foreach ($organismes as $organisme)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio"
                                                wire:model.live="organisme_id" id="mobile_org_{{ $organisme->id }}"
                                                value="{{ $organisme->id }}" @checked($organisme->id == $organisme_id)>
                                            <label class="form-check-label" for="mobile_org_{{ $organisme->id }}"
                                                style="text-transform: uppercase">{{ $organisme->name }}</label>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Type de compte -->
                                <label
                                    style="font-size:15px !important;font-weight:bold !important;text-transform:uppercase !important;display:block !important;">
                                    Type de compte
                                </label>
                                <div class="form-group">
                                    @foreach (['Épargne', 'Courant', 'Premium'] as $type)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                wire:model.live="type_de_compte" id="mobile_type_{{ $loop->index }}"
                                                value="{{ $type }}" @checked(in_array($type, $type_de_compte))>
                                            <label class="form-check-label" for="mobile_type_{{ $loop->index }}">
                                                {{ $type }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Frais d'ouverture -->
                                <div class="row" style="padding: 0 15px;">
                                    <label>Frais d'ouverture</label>
                                    <label class="pull-right">{{ number_format($opening_fees_min, 0, ',', ' ') }} -
                                        {{ number_format($opening_fees_max, 0, ',', ' ') }} XAF</label>
                                </div>
                                <div class="form-group">
                                    <input type="range" class="form-control-range" min="0" max="50000"
                                        step="1000" wire:model.lazy="opening_fees_max">
                                </div>

                                <!-- Frais mensuels -->
                                <div class="row" style="padding: 0 15px;">
                                    <label>Frais mensuels</label>
                                    <label class="pull-right">{{ number_format($monthly_fees_min, 0, ',', ' ') }} -
                                        {{ number_format($monthly_fees_max, 0, ',', ' ') }} XAF</label>
                                </div>
                                <div class="form-group">
                                    <input type="range" class="form-control-range" min="0" max="100000"
                                        step="1000" wire:model.lazy="monthly_fees_max">
                                </div>

                                <!-- Taux d'intérêt -->
                                <div class="row" style="padding: 0 15px;">
                                    <label>Taux d'intérêt crédit</label>
                                    <label class="pull-right">{{ $interest_rate_min }}% -
                                        {{ $interest_rate_max }}%</label>
                                </div>
                                <div class="form-group">
                                    <input type="range" class="form-control-range" min="0" max="15"
                                        step="0.5" wire:model.lazy="interest_rate_max">
                                </div>

                                <!-- Fonctionnalités -->
                                <label
                                    style="font-size:15px !important;font-weight:bold !important;text-transform:uppercase !important;display:block !important;">
                                    Fonctionnalité
                                </label>
                                <div class="form-group">
                                    <label class="switch">
                                        <input type="checkbox" wire:model.live="has_mobile_app"
                                            id="mobile-mobile-web">
                                        <span class="slider"></span>
                                    </label>
                                    <span class="switch-label">Appli mobile et web</span>
                                </div>
                                <div class="form-group">
                                    <label class="switch">
                                        <input type="checkbox" wire:model.live="has_bank_card"
                                            id="mobile-carte-bancaire">
                                        <span class="slider"></span>
                                    </label>
                                    <span class="switch-label">Carte bancaire</span>
                                </div>
                                <div class="form-group">
                                    <label class="switch">
                                        <input type="checkbox" wire:model.live="has_mobile_payment"
                                            id="mobile-paiement-mobile">
                                        <span class="slider"></span>
                                    </label>
                                    <span class="switch-label">Paiement mobile</span>
                                </div>

                                <!-- Pays -->
                                <label
                                    style="font-size:15px !important;font-weight:bold !important;text-transform:uppercase !important;display:block !important;">
                                    Pays
                                </label>
                                <div class="row">
                                    @foreach ($countries as $country)
                                        <div class="col-xs-6 col-sm-6 flag-option">
                                            <input type="radio" wire:model.live="countrie_id"
                                                id="mobile_country_{{ $country->id }}" value="{{ $country->id }}"
                                                @checked($country->id == $countrie_id)>
                                            <label for="mobile_country_{{ $country->id }}">
                                                <img src="{{ asset($country->flag) }}" alt="{{ $country->name }}"
                                                    class="flag-img">
                                                <div class="country-name">{{ $country->name }}</div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Boutons d'action -->
                                <div class="mobile-filter-actions" style="margin-top: 20px;">
                                    <button wire:click="resetFilters" class="btn btn-link btn-block">
                                        Réinitialiser les filtres
                                    </button>
                                    <button wire:click="toggleFilters" class="btn btn-primary btn-block">
                                        Appliquer les filtres
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif


                <!-- Résultats -->
                <div class="col-lg-8 col-md-8">
                    @forelse ($banques as $banque)
                        <div class="post">
                            <div class="wrap-ut pull-left">
                                <div class="userinfo pull-left">
                                    <div class="avatar">
                                        <img src="{{ asset($banque->logo) }}" alt="{{ $banque->name }}"
                                            style="width: 60px !important;height:60px !important;">
                                    </div>

                                </div>
                                <div class="posttext pull-left">
                                    <h2>{{ $banque->name }}</h2>
                                    <p>{{ $banque->description }}</p>
                                    <div class="btn-group" role="group">
                                        @foreach (json_decode($banque->type_de_compte) as $type)
                                            <button type="button"
                                                class="btn btn-default">{{ $type }}</button>
                                        @endforeach
                                    </div>

                                    <div class="row" style="margin-top: 10px;">
                                        <div class="col-xs-5"
                                            style="padding-left: 10px !important;padding-top:0px;padding-right:0px !important;">
                                            <strong>Frais de dossier: </strong>
                                            {{ number_format($banque->frais_de_dossier, 0, ',', '') }}F
                                        </div>

                                        <div class="col-xs-4"
                                            style="padding-left: 10px !important;padding-top:0px;padding-right:0px !important;">
                                            <strong>Frais annulation: </strong>
                                            {{ number_format($banque->frais_annulation, 0, ',', '') }}F
                                        </div>
                                        <div class="col-xs-3"
                                            style="padding-left: 10px !important;padding-top:0px;padding-right:0px !important;">
                                            <strong>Taux d'intérêt: </strong>
                                            {{ number_format($banque->taux_interet_credit, 0, ',', '') }}%
                                        </div>



                                        {{-- <div class="col-xs-3"
                                            style="padding-left: 10px !important;padding-top:0px;padding-right:0px !important;">
                                            <strong>Digital index</strong>
                                            {{ (int) $banque->digital_index }}
                                        </div>
                                        <div class="col-xs-3">

                                        </div> --}}
                                    </div>
                                    <div class="row button_mobile_hide">
                                        <div class="col-xs-6 col-sm-6 col-md-6">
                                            <a wire:navigate
                                                href="{{ route('comparateur.souscrire', ['slug' => $banque->slug]) }}"
                                                class="button_mobile primary"
                                                style="display: block !important;">Souscrire</a>
                                        </div>
                                        <div class="col-xs-6 col-sm-6 col-md-6">
                                            <a wire:navigate
                                                href="{{ route('comparateur.banque_details', ['slug' => $banque->slug]) }}"
                                                class="button_mobile secondary"
                                                style="display: block !important;">Détails</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="postinfo pull-left" style="border: none !important;">
                                <div class="button-container">

                                    <a wire:navigate
                                        href="{{ route('comparateur.souscrire', ['slug' => $banque->slug]) }}"
                                        class="button primary" style="display: block !important;">Souscrire</a>

                                    <div class="clearfix"></div>


                                    <a wire:navigate
                                        href="{{ route('comparateur.banque_details', ['slug' => $banque->slug]) }}"
                                        class="button secondary" style="display: block !important;">Détails</a>

                                    <div class="clearfix"></div>

                                    @if ($banque->application_mobile)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-smartphone h-4 w-4">
                                            <rect width="14" height="20" x="5" y="2" rx="2"
                                                ry="2"></rect>
                                            <path d="M12 18h.01"></path>
                                        </svg>
                                        &nbsp;
                                    @endif
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-credit-card h-4 w-4">
                                        <rect width="20" height="14" x="2" y="5" rx="2">
                                        </rect>
                                        <line x1="2" x2="22" y1="10" y2="10">
                                        </line>
                                    </svg>
                                    &nbsp;
                                    @if ($banque->application_web)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-world-www">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M19.5 7a9 9 0 0 0 -7.5 -4a8.991 8.991 0 0 0 -7.484 4" />
                                            <path d="M11.5 3a16.989 16.989 0 0 0 -1.826 4" />
                                            <path d="M12.5 3a16.989 16.989 0 0 1 1.828 4" />
                                            <path d="M19.5 17a9 9 0 0 1 -7.5 4a8.991 8.991 0 0 1 -7.484 -4" />
                                            <path d="M11.5 21a16.989 16.989 0 0 1 -1.826 -4" />
                                            <path d="M12.5 21a16.989 16.989 0 0 0 1.828 -4" />
                                            <path d="M2 10l1 4l1.5 -4l1.5 4l1 -4" />
                                            <path d="M17 10l1 4l1.5 -4l1.5 4l1 -4" />
                                            <path d="M9.5 10l1 4l1.5 -4l1.5 4l1 -4" />
                                        </svg>
                                    @endif
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    @empty
                        <div class="alert alert-info">Aucune banque ne correspond à vos critères de recherche.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <style>
            /* Styles pour la version mobile */
            .mobile-filter-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 1050;
                display: flex;
                justify-content: center;
                align-items: flex-start;
                padding-top: 20px;
                overflow-y: auto;
            }

            .mobile-filter-container {
                background: white;
                width: 95%;
                max-width: 500px;
                border-radius: 8px;
                padding: 15px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
                margin-bottom: 20px;
            }

            .mobile-filter-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 15px;
                border-bottom: 1px solid #eee;
                padding-bottom: 10px;
            }

            .close-filter-btn {
                background: none;
                border: none;
                font-size: 24px;
                color: #333;
                line-height: 1;
            }

            .mobile-filter-actions {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            /* Masquer les filtres desktop sur mobile */
            @media (max-width: 991px) {
                .hidden-xs.hidden-sm {
                    display: none !important;
                }
            }

            /* Ajustements pour les petits écrans */
            @media (max-width: 767px) {
                .flag-option {
                    margin-bottom: 10px;
                }

                .form-control-range {
                    width: 100%;
                }
            }
        </style>
    </section>
</div>
