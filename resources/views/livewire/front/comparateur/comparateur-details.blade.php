<div>
    <div class="container">
        <a href="{{ route('comparateur.index') }}" wire:navigate class="text-muted"><span
                class="glyphicon glyphicon-arrow-left"></span> Retour</a>
        <!-- Header -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <div class="text-center">
                    <br>
                    <img src="{{ asset($bank->logo) }}" class="logo" alt="{{ $bank->name }}">
                    <h3>{{ $bank->name }}</h3>
                    <p>{{ $bank->description }}</p>
                    <div>
                        @foreach (json_decode($bank->type_de_compte) as $type)
                            <span class="badge-tag">{{ $type }}</span>
                        @endforeach
                    </div>
                    <br>
                </div>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="row info-grid text-center" style="margin-top: 30px;">
            <div class="col-xs-6 col-sm-4">
                <div class="panel panel-custom">
                    <div class="panel-body">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-circle-dollar-sign h-6 w-6">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path>
                            <path d="M12 18V6"></path>
                        </svg>
                        <br>

                        <strong>Indice Digital</strong><br>{{ $bank->digital_index }}
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4">
                <div class="panel panel-custom">
                    <div class="panel-body">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-banknote h-6 w-6">
                            <rect width="20" height="12" x="2" y="6" rx="2"></rect>
                            <circle cx="12" cy="12" r="2"></circle>
                            <path d="M6 12h.01M18 12h.01"></path>
                        </svg>
                        <br>
                        <strong>Frais de dossier</strong><br>{{ number_format($bank->frais_de_dossier, 0, ',', ' ') }}
                        FCFA
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4">
                <div class="panel panel-custom">
                    <div class="panel-body">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-folder-off">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M8 4h1l3 3h7a2 2 0 0 1 2 2v8m-2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 1.189 -1.829" />
                            <path d="M3 3l18 18" />
                        </svg>
                        <br>
                        <strong>Frais d'annulation</strong><br>{{ number_format($bank->frais_annulation, 0, ',', ' ') }}
                        FCFA
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4">
                <div class="panel panel-custom">
                    <div class="panel-body">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-percent h-6 w-6">
                            <line x1="19" x2="5" y1="5" y2="19"></line>
                            <circle cx="6.5" cy="6.5" r="2.5"></circle>
                            <circle cx="17.5" cy="17.5" r="2.5"></circle>
                        </svg>
                        <br>
                        <strong>Taux d'intérêt crédit</strong><br>{{ $bank->taux_interet_credit }}%
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4">
                <div class="panel panel-custom">
                    <div class="panel-body">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-arrow-right-left h-6 w-6">
                            <path d="m16 3 4 4-4 4"></path>
                            <path d="M20 7H4"></path>
                            <path d="m8 21-4-4 4-4"></path>
                            <path d="M4 17h16"></path>
                        </svg>
                        <br>
                        <strong>Frais transaction
                            nationaux</strong><br>{{ number_format($bank->prix_transaction_national, 0, ',', ' ') }}
                        FCFA
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4">
                <div class="panel panel-custom">
                    <div class="panel-body">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-building2 h-6 w-6">
                            <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"></path>
                            <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"></path>
                            <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path>
                            <path d="M10 6h4"></path>
                            <path d="M10 10h4"></path>
                            <path d="M10 14h4"></path>
                            <path d="M10 18h4"></path>
                        </svg>
                        <br>
                        <strong>Frais de retrait
                            GAB</strong><br>{{ number_format($bank->retrait_gab, 0, ',', ' ') }} FCFA
                    </div>
                </div>
            </div>
        </div>


        <!-- nos produits début -->
        {{-- <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <h4 class="section-title">Produits et Services</h4>
                <p>
                    Découvrez notre gamme de produits financiers
                </p>
                <div class="row">
                    @foreach (json_decode($bank->products) as $product)
                        <div class="col-sm-4">
                            <div class="feature-box">
                                <strong>{{ $product->name }}</strong><br>
                                <span>{{ $product->description }}</span>
                                <ul style="list-style: none !important;">
                                    @foreach ($product->features as $feature)
                                        <li>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-badge-check h-4 w-4 text-primary">
                                                <path
                                                    d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z">
                                                </path>
                                                <path d="m9 12 2 2 4-4"></path>
                                            </svg>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                </ul>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div> --}}
        <!-- nos produits fin -->

        <!-- Services Numériques -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <h4 class="section-title">Services Numériques</h4>
                <div class="row text-center">

                    <div class="col-sm-3">
                        <div class="feature-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-smartphone h-5 w-5 text-primary">
                                <rect width="14" height="20" x="5" y="2" rx="2" ry="2">
                                </rect>
                                <path d="M12 18h.01"></path>
                            </svg>
                            <br>
                            <strong>Application
                                Mobile</strong><br>
                            @if ($bank->application_mobile)
                                @if ($bank->lien_google_play || $bank->lien_app_store)
                                    Disponible
                                @else
                                    Non disponible
                                @endif

                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-xs-6 col-sm-6">
                                        @if ($bank->lien_google_play)
                                            <a href="{!! $bank->lien_google_play !!}" target="_blank"
                                                title="Télécharger l'application sur le Google play">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-brand-google-play">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M4 3.71v16.58a.7 .7 0 0 0 1.05 .606l14.622 -8.42a.55 .55 0 0 0 0 -.953l-14.622 -8.419a.7 .7 0 0 0 -1.05 .607z" />
                                                    <path d="M15 9l-10.5 11.5" />
                                                    <path d="M4.5 3.5l10.5 11.5" />
                                                </svg>
                                                {{-- <img src="{{ asset('storage/front/assets/imgs/play.jpg') }}"
                                                        style="width:100% !important;height:50px !important;"> --}}
                                            </a>
                                        @endif
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-xs-6 col-sm-6">
                                        @if ($bank->lien_app_store)
                                            <a href="{!! $bank->lien_app_store !!}" target="_blank"
                                                title="Télécharger l'application sur l'appStore">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-brand-appstore">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                    <path d="M8 16l1.106 -1.99m1.4 -2.522l2.494 -4.488" />
                                                    <path d="M7 14h5m2.9 0h2.1" />
                                                    <path d="M16 16l-2.51 -4.518m-1.487 -2.677l-1 -1.805" />
                                                </svg>
                                                {{-- <img src="{{ asset('storage/front/assets/imgs/app.png') }}"
                                                            style="width:100% !important;height:50px !important;"> --}}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @else
                                Non
                            @endif



                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="feature-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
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
                            <br>
                            <strong>Site web</strong><br>
                            @if ($bank->application_web)
                                @if ($bank->lien_site_internet)
                                    Disponible
                                @else
                                    Non disponible
                                @endif

                                <div class="row">
                                    <div class="">
                                        <a href="{!! $bank->lien_site_internet !!}" target="_blank"
                                            title="Accedez au site web">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-device-desktop">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M3 5a1 1 0 0 1 1 -1h16a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-16a1 1 0 0 1 -1 -1v-10z" />
                                                <path d="M7 20h10" />
                                                <path d="M9 16v4" />
                                                <path d="M15 16v4" />
                                            </svg>
                                            {{-- <img src="{{ asset('storage/front/assets/imgs/play.jpg') }}"
                                                        style="width:100% !important;height:50px !important;"> --}}
                                        </a>
                                    </div>

                                </div>
                            @else
                                Non
                            @endif



                        </div>
                    </div>


                    <div class="col-sm-3">
                        <div class="feature-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-credit-card h-5 w-5 text-primary">
                                <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                                <line x1="2" x2="22" y1="10" y2="10"></line>
                            </svg>
                            <br>
                            <strong>Carte
                                Bancaire</strong><br>
                            {{-- {{ $bank->has_bank_card ? 'Disponible' : 'Non disponible' }} --}}
                            {{ $bank->visa_ou_mastercard }}

                            <div class="row">
                                <div class="col-md-12 col-lg-12">
                                    @if ($bank->visa_ou_mastercard == 'Visa')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-brand-visa">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M21 15l-1 -6l-2.5 6" />
                                            <path d="M9 15l1 -6" />
                                            <path d="M3 9h1v6h.5l2.5 -6" />
                                            <path
                                                d="M16 9.5a.5 .5 0 0 0 -.5 -.5h-.75c-.721 0 -1.337 .521 -1.455 1.233l-.09 .534a1.059 1.059 0 0 0 1.045 1.233a1.059 1.059 0 0 1 1.045 1.233l-.09 .534a1.476 1.476 0 0 1 -1.455 1.233h-.75a.5 .5 0 0 1 -.5 -.5" />
                                            <path d="M18 14h2.7" />
                                        </svg>
                                    @elseif ($bank->visa_ou_mastercard == 'Mastercard')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-brand-mastercard">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M14 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                            <path d="M12 9.765a3 3 0 1 0 0 4.47" />
                                            <path
                                                d="M3 5m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                        </svg>
                                    @elseif ($bank->visa_ou_mastercard == 'Les deux')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-brand-visa">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M21 15l-1 -6l-2.5 6" />
                                            <path d="M9 15l1 -6" />
                                            <path d="M3 9h1v6h.5l2.5 -6" />
                                            <path
                                                d="M16 9.5a.5 .5 0 0 0 -.5 -.5h-.75c-.721 0 -1.337 .521 -1.455 1.233l-.09 .534a1.059 1.059 0 0 0 1.045 1.233a1.059 1.059 0 0 1 1.045 1.233l-.09 .534a1.476 1.476 0 0 1 -1.455 1.233h-.75a.5 .5 0 0 1 -.5 -.5" />
                                            <path d="M18 14h2.7" />
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-brand-mastercard">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M14 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                            <path d="M12 9.765a3 3 0 1 0 0 4.47" />
                                            <path
                                                d="M3 5m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                        </svg>
                                    @elseif ($bank->visa_ou_mastercard == 'Aucun')
                                    @endif
                                    {{-- <img src="{{ asset('storage/front/assets/imgs/visa-mastercard-logos-wh429a8o742pgm38.svg') }}"
                                        style="width: 100% !important;height:50px !important;"> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="feature-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-wallet h-5 w-5 text-primary">
                                <path
                                    d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1">
                                </path>
                                <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"></path>
                            </svg>
                            <br>
                            <strong>Paiement
                                Mobile</strong><br>{{ $bank->mobile_money == '1' ? 'Oui' : 'Non' }}
                            <div>
                                @foreach (json_decode($bank->service_mobile_money) as $type)
                                    <span class="badge-tag"
                                        style="margin-top: 2px !important;display:inline-block">{{ $type }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- @if ($bank->bank_to_wallet)
            <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
                @php
                    $wallet = json_decode($bank->bank_to_wallet);
                @endphp
                <div class="panel-body">
                    <h4 class="section-title">Service Bank to Wallet</h4>
                    <p>{{ $wallet->description }}</p>
                    <div class="row text-center">
                        @foreach (json_decode($bank->bank_to_wallet)->features as $option)
                            <div class="col-sm-4">
                                <div class="feature-box">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-shield-check h-5 w-5 text-primary">
                                        <path
                                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z">
                                        </path>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>

                                    <strong>{{ $option }}</strong>

                                </div>
                            </div>
                        @endforeach


                    </div>
                </div>
            </div>
        @endif --}}

        <!-- Services Bancaires -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <h4 class="section-title">Services Bancaires et Comptes</h4>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Types de Compte</strong><br>
                            {{ implode(', ', json_decode($bank->type_de_compte)) }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Dépôt Minimum</strong><br>
                            {{ number_format($bank->deposite_minimum, 0, ',', ' ') }} FCFA (frais d'ouverture)
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Frais Mensuels</strong><br>
                            {{ number_format($bank->frais_mensuel, 0, ',', ' ') }} FCFA
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Frais de fonctionnement</strong><br>
                            {{ number_format($bank->frais_de_fonctionnement, 0, ',', ' ') }} FCFA<br>

                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Transferts Internationaux</strong><br>
                            @if ($bank->transfert_international == 'Oui')
                                Via SWIFT, Western Union, MoneyGram<br>
                                Frais : {{ number_format($bank->prix_transaction_national, 0, ',', ' ') }} FCFA
                            @else
                                Indisponible
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Depot et retrait agence </strong><br>
                            {{ number_format($bank->depot_retrait_agence, 0, ',', ' ') }} FCFA

                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Services Bancaires Numériques -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <h4 class="section-title">Services Bancaires Numériques</h4>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Application Mobile</strong><br>
                            @if ($bank->application_mobile)
                                Gérez vos comptes, effectuez des transactions et suivez vos finances depuis votre
                                smartphone
                            @else
                                Service non disponible
                            @endif
                            {{-- {{ $bank->has_mobile_app ? 'Gérez vos comptes, effectuez des transactions et suivez vos finances depuis votre smartphone.' : 'Service non disponible' }} --}}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Banque en Ligne</strong><br>
                            @if ($bank->ouverture_ligne_physique == 'Oui')
                                Service de banque en ligne disponible
                            @else
                                Service de banque en ligne non disponible
                            @endif
                        </div>
                        <br>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Alertes SMS</strong><br>
                            @if ($bank->service_sms == '1')
                                Service SMS et notification disponible
                            @else
                                Service non disponible
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>API & Applications Tiers</strong><br>
                            @if ($bank->integration_api == '1')
                                Intégration avec les Api tiers disponible
                            @else
                                Intégration API non disponible
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
