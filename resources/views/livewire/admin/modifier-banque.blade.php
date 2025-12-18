<div>
    <div class="mt-4"></div>
    <div class="container-fluid">
        <form wire:submit.prevent="updateBank">
            <div class="row">
                <!-- Informations de base -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Informations de base</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Nom de la banque</label>
                                    <input type="text" wire:model="name" class="form-control">
                                    @error('name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Organisme</label>
                                    <select wire:model="organisme_id" class="form-select">
                                        <option value="">Sélectionner un organisme</option>
                                        @foreach ($organismes as $organisme)
                                            <option value="{{ $organisme->id }}" @selected($organisme->id == $organisme_id)>
                                                {{ $organisme->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('organisme_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Pays</label>
                                    <select wire:model="countrie_id" class="form-select">
                                        <option value="">Sélectionner un pays</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" @selected($country->id == $countrie_id)>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('countrie_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4"></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Logo de la structure</label>
                                    <input type="file" wire:model="logo" class="form-control">
                                    @error('logo')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                    @if ($logo)
                                        <div class="mt-2">
                                            <img src="{{ $logo->temporaryUrl() }}" alt="Preview" class="img-thumbnail"
                                                style="max-height: 100px;">
                                        </div>
                                    @elseif($current_logo)
                                        <div class="mt-2">
                                            <img src="{{ asset($current_logo) }}" alt="Current Logo"
                                                class="img-thumbnail" style="max-height: 100px;">
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Digital Index</label>
                                    <input type="text" wire:model="digital_index" class="form-control">
                                </div>
                            </div>
                            <div class="mb-4"></div>
                            <div class="mb-3">
                                <label class="form-label">Description de la banque</label>
                                <textarea wire:model="description" rows="4" class="form-control" style="resize: none !important;"></textarea>
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fonctionnement du compte -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Fonctionnement du compte</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Coût fonctionnement du compte (FCFA)</label>
                                    <input type="number" wire:model="cout_fonctionnement_du_compte"
                                        class="form-control">
                                    @error('cout_fonctionnement_du_compte')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Dépôt minimum (FCFA)</label>
                                    <input type="number" wire:model="deposite_minimum" class="form-control">
                                    @error('deposite_minimum')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3"></div>
                                <div class="col-md-6">
                                    <label class="form-label">Ouverture ligne physique</label>
                                    <select wire:model="ouverture_ligne_physique" class="form-select">
                                        <option value="">Choisir une option</option>
                                        @foreach ($optionsLignePhysique as $option)
                                            <option value="{{ $option }}" @selected($option == $ouverture_ligne_physique)>
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('ouverture_ligne_physique')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations sur les comptes -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Packages</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Type de compte</label>
                                        <div class="btn-group" role="group" aria-label="Types de compte">
                                            @foreach ($typesCompte as $type)
                                                <input type="checkbox" class="btn-check"
                                                    id="type_{{ $loop->index }}" wire:model="type_de_compte"
                                                    value="{{ $type }}" @checked(in_array($type, $type_de_compte))
                                                    autocomplete="off">
                                                <label class="btn btn-outline-primary"
                                                    for="type_{{ $loop->index }}">
                                                    {{ $type }}
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('type_de_compte')
                                            <div class="text-danger small">Veuillez sélectionner au moins un type de compte
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="service_decouvert">Découvert</label>
                                    <select wire:model="service_decouvert" class="form-select">
                                        <option value="">Choisir une option</option>
                                        <option value="oui" @selected('oui' == $service_decouvert)>Oui</option>
                                        <option value="non" @selected('non' == $service_decouvert)>Non</option>
                                    </select>
                                    @error('service_decouvert')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Service à distance</label>
                                <select wire:model="ouverture_ligne_physique" class="form-select">
                                    <option value="">Choisir une option</option>
                                    @foreach ($optionsLignePhysique as $option)
                                        <option value="{{ $option }}" @selected($option == $ouverture_ligne_physique)>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ouverture_ligne_physique')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- banque a distance -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Banque à distance</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3 form-check form-switch">
                                        <input type="checkbox" wire:model="integration_api" class="form-check-input"
                                            id="integration_api" @checked($integration_api)>
                                        <label class="form-check-label" for="integration_api">Intégration API</label>
                                    </div>
                                    <div class="mb-3 form-check form-switch">
                                        <input type="checkbox" wire:model.live="service_sms" class="form-check-input"
                                            id="service_sms" @checked($service_sms)>
                                        <label class="form-check-label" for="service_sms">Service SMS</label>
                                    </div>

                                    @if ($service_sms)
                                        <div class="mb-3 form-check form-switch">
                                            <input type="checkbox" wire:model="notification_sms"
                                                class="form-check-input" id="notification_sms"
                                                @checked($notification_sms)>
                                            <label class="form-check-label" for="notification_sms">
                                                Notification SMS
                                            </label>
                                        </div>
                                    @else
                                        <div class="mb-3 text-muted small">
                                            Notification SMS (désactivé car service SMS n'est pas activé)
                                        </div>
                                    @endif

                                    <div class="mb-3 form-check form-switch">
                                        <input type="checkbox" wire:model.live="application_web"
                                            class="form-check-input" id="application_web"
                                            @checked($application_web)>
                                        <label class="form-check-label" for="application_web">Application Web</label>
                                    </div>

                                    @if ($application_web)
                                        <div class="mb-3">
                                            <label class="form-label">Lien site internet <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" wire:model="lien_site_internet"
                                                class="form-control" required>
                                            @error('lien_site_internet')
                                                <div class="text-danger small">Le lien du site internet est obligatoire
                                                </div>
                                            @enderror
                                        </div>
                                    @endif

                                    <div class="mb-3 form-check form-switch">
                                        <input type="checkbox" wire:model.live="application_mobile"
                                            class="form-check-input" id="application_mobile"
                                            @checked($application_mobile)>
                                        <label class="form-check-label" for="application_mobile">Application
                                            Mobile</label>
                                    </div>

                                    @if ($application_mobile)
                                        <div class="mb-3">
                                            <label class="form-label">Lien Google Play <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" wire:model="lien_google_play" class="form-control"
                                                required>
                                            @error('lien_google_play')
                                                <div class="text-danger small">Le lien Google Play est obligatoire</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Lien App Store <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" wire:model="lien_app_store" class="form-control"
                                                required>
                                            @error('lien_app_store')
                                                <div class="text-danger small">Le lien App Store est obligatoire</div>
                                            @enderror
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-check form-switch">
                                        <input type="checkbox" wire:model.live="mobile_money"
                                            class="form-check-input" id="mobile_money" @checked($mobile_money)>
                                        <label class="form-check-label" for="mobile_money">Mobile Money</label>
                                    </div>

                                    @if ($mobile_money)
                                        <div class="mb-3">
                                            <label class="form-label">Services Mobile Money <span
                                                    class="text-danger">*</span></label>
                                            <div class="btn-group" role="group" aria-label="Services Mobile Money">
                                                @foreach ($servicesMobileMoney as $service)
                                                    <input type="checkbox" class="btn-check"
                                                        id="mobile_money_{{ $loop->index }}"
                                                        wire:model="service_mobile_money" value="{{ $service }}"
                                                        @checked(in_array($service, $service_mobile_money)) autocomplete="off">
                                                    <label class="btn btn-outline-primary"
                                                        for="mobile_money_{{ $loop->index }}">
                                                        {{ $service }}
                                                    </label>
                                                @endforeach
                                            </div>
                                            @error('service_mobile_money')
                                                <div class="text-danger small">Veuillez sélectionner au moins un service
                                                </div>
                                            @enderror
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cartes -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Cartes</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Visa ou Mastercard</label>
                                        <select wire:model="visa_ou_mastercard" class="form-select">
                                            <option value="">Choisir une option</option>
                                            @foreach ($optionsVisaMastercard as $option)
                                                <option value="{{ $option }}" @selected($option == $visa_ou_mastercard)>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('visa_ou_mastercard')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Frais de fonctionnement (FCFA)</label>
                                        <input type="number" wire:model="frais_de_fonctionnement"
                                            class="form-control">
                                        @error('frais_de_fonctionnement')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-2"></div>
                                <div class="col-md-6">
                                    <label class="form-label">Transfert international</label>
                                    <select wire:model.live="transfert_international" class="form-select">
                                        <option value="">Choisir une option</option>
                                        @foreach ($optionsTransfertInternational as $option)
                                            <option value="{{ $option }}" @selected($option == $transfert_international)>
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('transfert_international')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    @if ($this->transfert_international == 'Oui' || $this->transfert_international == 'oui')
                                        <label class="form-label">Frais de transaction international</label>
                                        <input type="number" wire:model='prix_transaction_national'
                                            class="form-control" placeholder="Frais de transaction international">
                                        @error('prix_transaction_national')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- crédit -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Crédit</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Taux intérêt crédit (%)</label>
                                        <input type="number" wire:model="taux_interet_credit" class="form-control">
                                        @error('taux_interet_credit')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Frais de dossier crédit (FCFA)</label>
                                    <input type="number" wire:model="frais_de_dossier" class="form-control">
                                    @error('frais_de_dossier')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Court terme/Auto/Immobilier <span
                                            class="text-danger">*</span></label>
                                    <div class="border p-3 rounded">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                wire:model="court_terme_auto_immobilier.court_terme" id="court_terme"
                                                value="1" @checked($court_terme_auto_immobilier['court_terme'] ?? false)>
                                            <label class="form-check-label" for="court_terme">
                                                Court terme
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                wire:model="court_terme_auto_immobilier.auto" id="auto"
                                                value="1" @checked($court_terme_auto_immobilier['auto'] ?? false)>
                                            <label class="form-check-label" for="auto">
                                                Auto
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                wire:model="court_terme_auto_immobilier.immobilier" id="immobilier"
                                                value="1" @checked($court_terme_auto_immobilier['immobilier'] ?? false)>
                                            <label class="form-check-label" for="immobilier">
                                                Immobilier
                                            </label>
                                        </div>
                                    </div>
                                    @error('court_terme_auto_immobilier')
                                        <div class="text-danger small">Veuillez sélectionner au moins une option</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Operation de caisse -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Opération de caisse</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Dépôt/Retrait agence (FCFA)</label>
                                    <input type="number" wire:model="depot_retrait_agence" class="form-control">
                                    @error('depot_retrait_agence')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Retrait GAB (FCFA)</label>
                                    <input type="number" wire:model="retrait_gab" class="form-control">
                                    @error('retrait_gab')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Virement bancaire (FCFA)</label>
                                    <input type="number" wire:model="virement_bancaire" class="form-control">
                                    @error('virement_bancaire')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- compte epargne -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Compte d'épargne</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Taux intérêt compte épargne (%)</label>
                                    <input type="number" wire:model="taux_interet_compte_epargne"
                                        class="form-control">
                                    @error('taux_interet_compte_epargne')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Frais dossier compte épargne (FCFA)</label>
                                    <input type="number" wire:model="frais_dossier" class="form-control">
                                    @error('frais_dossier')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Frais annulation (FCFA)</label>
                                    <input type="number" wire:model="frais_annulation" class="form-control">
                                    @error('frais_annulation')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bon de caisse -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="h4 mb-0">Bon de caisse</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Durée minimum</label>
                                    <input type="number" wire:model="duree_minimum" class="form-control">
                                    @error('duree_minimum')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Taux intérêt bon de caisse (%)</label>
                                    <input type="number" wire:model="taux_interet_bon_de_caisse"
                                        class="form-control">
                                    @error('taux_interet_bon_de_caisse')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Frais dossier bon de caisse (FCFA)</label>
                                    <input type="number" wire:model="frais_dossier_bon_de_caisse"
                                        class="form-control">
                                    @error('frais_dossier_bon_de_caisse')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i> Mettre à jour
                </button>
            </div>
            <br><br>
        </form>
    </div>
</div>
