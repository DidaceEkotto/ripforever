<div>
    <div class="p-2">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ajouter une banque</h3>
                </div>
                <div class="card-body border-bottom py-3">
                    <!-- resources/views/livewire/admin/banque-create.blade.php -->

                    <div class="container-fluid">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h3 class="m-0 font-weight-bold text-primary">Modification de la banque:
                                    {{ $bank->name }}</h3>
                            </div>
                            <div class="card-body">
                                <form wire:submit.prevent="updateBank">
                                    <!-- Section Informations de base -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            Informations de base
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="organisme_id">Organisme</label>
                                                        <select wire:model="organisme_id" class="form-control"
                                                            id="organisme_id">
                                                            <option value="">Sélectionner un organisme</option>
                                                            @foreach ($organismes as $organisme)
                                                                <option value="{{ $organisme->id }}">
                                                                    {{ $organisme->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('organisme_id')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="countrie_id">Pays</label>
                                                        <select wire:model="countrie_id" class="form-control"
                                                            id="countrie_id">
                                                            <option value="">Sélectionner un pays</option>
                                                            @foreach ($countries as $country)
                                                                <option value="{{ $country->id }}">{{ $country->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('countrie_id')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name">Nom de la banque</label>
                                                        <input wire:model="name" type="text" class="form-control"
                                                            id="name">
                                                        @error('name')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="digital_index">Index digital</label>
                                                        <input wire:model="digital_index" type="number" step="0.01"
                                                            class="form-control" id="digital_index">
                                                        @error('digital_index')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                <textarea wire:model="description" class="form-control" id="description" rows="3"></textarea>
                                                @error('description')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <br>

                                            <div class="form-group">
                                                <label for="new_logo">Logo</label>
                                                <input wire:model="new_logo" type="file" class="form-control-file"
                                                    id="new_logo">
                                                @error('new_logo')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                                @if ($new_logo)
                                                    <div class="mt-2">
                                                        <img src="{{ $new_logo->temporaryUrl() }}" width="100">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Section Bank to Wallet -->
                                    <div class="card mb-4">
                                        <div
                                            class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                            <span>Service Banque vers Portefeuille</span>
                                            <button type="button" wire:click="addBankToWalletFeature"
                                                class="btn btn-sm btn-light">+ Ajouter une fonctionnalité</button>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Description du service</label>
                                                <textarea wire:model="bank_to_wallet.description" class="form-control" rows="3"></textarea>
                                                @error('bank_to_wallet.description')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <h5 class="mt-4">Fonctionnalités</h5>
                                            @foreach ($bank_to_wallet['features'] as $index => $feature)
                                                <div class="input-group mb-2">
                                                    <input wire:model="bank_to_wallet.features.{{ $index }}"
                                                        type="text" class="form-control">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-danger" type="button"
                                                            wire:click="removeBankToWalletFeature({{ $index }})">×</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            @error('bank_to_wallet.features')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Section Types de compte -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            Types de compte
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Sélectionnez les types de compte proposés</label>
                                                <div class="d-flex flex-wrap gap-3">
                                                    @foreach (['Épargne', 'Courant', 'Premium'] as $type)
                                                        <div class="form-check">
                                                            <input wire:model="account_types" class="form-check-input"
                                                                type="checkbox" value="{{ $type }}"
                                                                id="type-{{ $type }}">
                                                            <label class="form-check-label"
                                                                for="type-{{ $type }}">
                                                                {{ $type }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @error('account_types')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Section Informations clés -->
                                    <div class="card mb-4">
                                        <div
                                            class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                            <span>Informations clés</span>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Siège social</label>
                                                        <input wire:model="key_information.headquarters"
                                                            type="text" class="form-control">
                                                        @error('key_information.headquarters')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Type de banque</label>
                                                        <input wire:model="key_information.bankType" type="text"
                                                            class="form-control">
                                                        @error('key_information.bankType')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Nombre d'agences</label>
                                                        <input wire:model="key_information.branchesCount"
                                                            type="number" class="form-control" min="0">
                                                        @error('key_information.branchesCount')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Nombre de distributeurs</label>
                                                        <input wire:model="key_information.atmsCount" type="number"
                                                            class="form-control" min="0">
                                                        @error('key_information.atmsCount')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group mt-3">
                                                <label>Couverture régionale</label>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span>Zones couvertes</span>
                                                    <button type="button" wire:click="addRegionCoverage"
                                                        class="btn btn-sm btn-primary">+ Ajouter une région</button>
                                                </div>

                                                @foreach ($key_information['regionCoverage'] as $index => $region)
                                                    <div class="input-group mb-2">
                                                        <input
                                                            wire:model="key_information.regionCoverage.{{ $index }}"
                                                            type="text" class="form-control">
                                                        <div class="input-group-append">
                                                            <button class="btn btn-outline-danger" type="button"
                                                                wire:click="removeRegionCoverage({{ $index }})">×</button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                                @error('key_information.regionCoverage')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Section Produits et services -->
                                    <div class="card mb-4">
                                        <div
                                            class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                            <span>Produits et services</span>
                                            <button type="button" wire:click="addProduct"
                                                class="btn btn-sm btn-light">+ Ajouter un produit</button>
                                        </div>
                                        <div class="card-body">
                                            @foreach ($products as $index => $product)
                                                <div class="border p-3 mb-3">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <h5>Produit #{{ $index + 1 }}</h5>
                                                        @if ($index > 0)
                                                            <button type="button"
                                                                wire:click="removeProduct({{ $index }})"
                                                                class="btn btn-sm btn-danger">Supprimer</button>
                                                        @endif
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Nom du produit</label>
                                                                <input wire:model="products.{{ $index }}.name"
                                                                    type="text" class="form-control">
                                                                @error('products.' . $index . '.name')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Description</label>
                                                                <textarea wire:model="products.{{ $index }}.description" class="form-control" rows="2"></textarea>
                                                                @error('products.' . $index . '.description')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Fonctionnalités</label>
                                                        @foreach ($product['features'] as $fIndex => $feature)
                                                            <div class="input-group mb-2">
                                                                <input
                                                                    wire:model="products.{{ $index }}.features.{{ $fIndex }}"
                                                                    type="text" class="form-control">
                                                                <div class="input-group-append">
                                                                    <button class="btn btn-outline-danger"
                                                                        type="button"
                                                                        wire:click="removeFeature({{ $index }}, {{ $fIndex }})">×</button>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                        <button type="button"
                                                            wire:click="addFeature({{ $index }})"
                                                            class="btn btn-sm btn-secondary mt-2">+ Ajouter une
                                                            fonctionnalité</button>
                                                        @error('products.' . $index . '.features')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Section Banque digitale -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            Services bancaires digitaux
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input wire:model="digital_banking.internetBanking"
                                                            class="form-check-input" type="checkbox"
                                                            id="internetBanking">
                                                        <label class="form-check-label" for="internetBanking">
                                                            Banque en ligne disponible
                                                        </label>
                                                    </div>
                                                    @error('digital_banking.internetBanking')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror

                                                    <div class="form-group mt-3" wire:ignore.self>
                                                        <label>URL de la banque en ligne</label>
                                                        <input wire:model="digital_banking.internetBankingUrl"
                                                            type="url" class="form-control">
                                                        @error('digital_banking.internetBankingUrl')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input wire:model="digital_banking.smsAlerts"
                                                            class="form-check-input" type="checkbox" id="smsAlerts">
                                                        <label class="form-check-label" for="smsAlerts">
                                                            Alertes SMS
                                                        </label>
                                                    </div>
                                                    @error('digital_banking.smsAlerts')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input wire:model="digital_banking.apiIntegration"
                                                            class="form-check-input" type="checkbox"
                                                            id="apiIntegration">
                                                        <label class="form-check-label" for="apiIntegration">
                                                            Intégration API disponible
                                                        </label>
                                                    </div>
                                                    @error('digital_banking.apiIntegration')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-group mt-3" wire:ignore.self>
                                                <label>Partenaires API</label>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span>Liste des partenaires</span>
                                                    <button type="button" wire:click="addApiPartner"
                                                        class="btn btn-sm btn-primary">+ Ajouter un partenaire</button>
                                                </div>

                                                @foreach ($digital_banking['apiPartners'] as $index => $partner)
                                                    <div class="input-group mb-2">
                                                        <input
                                                            wire:model="digital_banking.apiPartners.{{ $index }}"
                                                            type="text" class="form-control">
                                                        <div class="input-group-append">
                                                            <button class="btn btn-outline-danger" type="button"
                                                                wire:click="removeApiPartner({{ $index }})">×</button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                                @error('digital_banking.apiPartners')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Section Frais -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            Frais bancaires
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Frais d'ouverture</label>
                                                        <input wire:model="opening_fees" type="number"
                                                            class="form-control">
                                                        @error('opening_fees')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Frais mensuels</label>
                                                        <input wire:model="monthly_fees" type="number"
                                                            class="form-control">
                                                        @error('monthly_fees')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Taux d'intérêt (%)</label>
                                                        <input wire:model="interest_rate" type="number"
                                                            step="0.01" class="form-control">
                                                        @error('interest_rate')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Frais transaction nationale</label>
                                                        <input wire:model="national_transaction_fees" type="number"
                                                            step="0.01" class="form-control">
                                                        @error('national_transaction_fees')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Frais transaction internationale</label>
                                                        <input wire:model="international_transaction_fees"
                                                            type="number" step="0.01" class="form-control">
                                                        @error('international_transaction_fees')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Frais retrait ATM</label>
                                                        <input wire:model="atm_withdrawal_fees" type="number"
                                                            step="0.01" class="form-control">
                                                        @error('atm_withdrawal_fees')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            Liens externes
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Lien du site web</label>
                                                        <input wire:model="link_website" type="text"
                                                            class="form-control">
                                                        @error('link_website')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Lien du Google play</label>
                                                        <input wire:model="link_google_play" type="text"
                                                            class="form-control">
                                                        @error('link_google_play')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Lien de l'app Strore</label>
                                                        <input wire:model="link_app_store" type="text"
                                                            class="form-control">
                                                        @error('link_app_store')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Bouton de soumission -->
                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-primary px-5">Modifier</button>
                                        <a href="{{ route('admin.banque.index') }}"
                                            class="btn btn-secondary ml-2">Annuler</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
