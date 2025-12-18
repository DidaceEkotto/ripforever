<div>
    <div class="container">
        <a href="{{ route('comparateur.index') }}" wire:navigate class="text-muted"><span
                class="glyphicon glyphicon-arrow-left"></span> Retour</a>
        <!-- Header -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <div class="text-center">
                    <br>
                    <img src="{{ asset($bank->logo_url) }}" class="logo" alt="{{ $bank->name }}">
                    <h3>{{ $bank->name }}</h3>
                    <p>{{ $bank->description }}</p>
                    <div>
                        @foreach (json_decode($bank->account_types) as $type)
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

                        <strong>Indice Digital</strong><br>{{ $bank->digital_index }}/10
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
                        <strong>Frais d'ouverture</strong><br>{{ number_format($bank->opening_fees, 0, ',', ' ') }} FCFA
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-sm-4">
                <div class="panel panel-custom">
                    <div class="panel-body">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-calendar h-6 w-6">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                        </svg>
                        <br>
                        <strong>Frais mensuels</strong><br>{{ number_format($bank->monthly_fees, 0, ',', ' ') }} FCFA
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
                        <strong>Taux d'intérêt</strong><br>{{ $bank->interest_rate }}%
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
                            nationaux</strong><br>{{ number_format($bank->national_transaction_fees, 0, ',', ' ') }}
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
                            DAB</strong><br>{{ number_format($bank->atm_withdrawal_fees, 0, ',', ' ') }} FCFA
                    </div>
                </div>
            </div>
        </div>


        <!-- nos produits début -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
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
        </div>
        <!-- nos produits fin -->

        <!-- Services Numériques -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <h4 class="section-title">Services Numériques</h4>
                <div class="row text-center">
                    <div class="col-sm-4">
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
                            @if ($bank->link_google_play || $bank->link_app_store)
                                Disponible
                            @else
                                Non disponible
                            @endif

                            {{-- {{ $bank->has_mobile_app ? 'Disponible' : 'Non disponible' }} --}}
                            <div class="row">
                                <div class="col-md-6 col-lg-6 col-xs-6 col-sm-6">
                                    @if ($bank->link_google_play)
                                        <a href="{!! $bank->link_google_play !!}" target="_blank"
                                            title="Télécharger l'application sur le Google play">
                                            <img src="{{ asset('storage/front/assets/imgs/play.jpg') }}"
                                                style="width:100% !important;height:50px !important;">
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-6 col-lg-6 col-xs-6 col-sm-6">
                                    @if ($bank->link_app_store)
                                        <a href="{!! $bank->link_app_store !!}" target="_blank"
                                            title="Télécharger l'application sur l'appStore">
                                            <img src="{{ asset('storage/front/assets/imgs/app.png') }}"
                                                style="width:100% !important;height:50px !important;">
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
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
                            Disponible
                            <div class="row">
                                <div class="col-md-12 col-lg-12">
                                    <img src="{{ asset('storage/front/assets/imgs/visa-mastercard-logos-wh429a8o742pgm38.svg') }}"
                                        style="width: 100% !important;height:50px !important;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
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
                                Mobile</strong><br>{{ $bank->has_mobile_payment ? 'Disponible' : 'Non disponible' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($bank->bank_to_wallet)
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
        @endif

        <!-- Services Bancaires -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <h4 class="section-title">Services Bancaires et Comptes</h4>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Types de Compte</strong><br>
                            {{ implode(', ', json_decode($bank->account_types)) }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Dépôt Minimum</strong><br>
                            {{ number_format($bank->opening_fees, 0, ',', ' ') }} FCFA (frais d'ouverture)
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Frais Mensuels</strong><br>
                            {{ number_format($bank->monthly_fees, 0, ',', ' ') }} FCFA
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Frais de Transaction</strong><br>
                            National : {{ number_format($bank->national_transaction_fees, 0, ',', ' ') }} FCFA<br>
                            International : {{ number_format($bank->international_transaction_fees, 0, ',', ' ') }}
                            FCFA
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="feature-box">
                            <strong>Transferts Internationaux</strong><br>
                            Via SWIFT, Western Union, MoneyGram<br>
                            Frais : {{ number_format($bank->international_transaction_fees, 0, ',', ' ') }} FCFA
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
                            @if ($bank->link_app_store || $bank->link_google_play)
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
                            Service de banque en ligne non disponible
                        </div>
                        <br>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Alertes SMS</strong><br>
                            Service non disponible
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>API & Applications Tiers</strong><br>
                            Intégration API non disponible
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Services de localisation -->
        <div class="panel" style="border-radius: 20px !important;margin-top:30px !important;">
            <div class="panel-body">
                <h4 class="section-title">Informations Clés</h4>
                <p>Découvrez les informations essentielles sur {{ $bank->name }}</p>
                <div class="row">
                    @php
                        $info = json_decode($bank->key_information);
                    @endphp
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Siège social</strong><br>
                            {{ $info->headquarters }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Couverture Régionale</strong><br>
                            {{ $info->branchesCount }} agences et {{ $info->atmsCount }} guichets automatiques
                        </div>
                        <br>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Agences et Guichets</strong><br>
                            @foreach (json_decode($bank->key_information)->regionCoverage as $region)
                                <span class="badge-tag">{{ $region }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-box">
                            <strong>Type de Banque</strong><br>
                            {{ $info->bankType }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
