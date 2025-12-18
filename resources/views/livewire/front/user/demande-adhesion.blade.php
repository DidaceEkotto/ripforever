<div>
    <div class="container-fluid">
        <div class="row g-0">
            <!-- Colonne image -->
            <div class="col-md-6 d-none d-md-block bg-image">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Logo_de_la_R%C3%A9publique_du_Cameroun.svg/1200px-Logo_de_la_R%C3%A9publique_du_Cameroun.svg.png"
                    alt="Logo" class="logo-top-right">
            </div>

            <!-- Colonne formulaire -->
            <div class="col-md-6 form-container">
                <div class="form-box">

                    <h2 class="mb-4 text-center">Adhésion</h2>
                    <h5 class="mb-4 text-center">Veuillez remplir le formulaire d’adhésion</h5>

                    <!-- Barre d’étapes -->
                    <div class="mb-4 text-center">
                        <span class="badge {{ $step >= 1 ? 'bg-success' : 'bg-secondary' }}">1</span>
                        <span class="badge {{ $step >= 2 ? 'bg-success' : 'bg-secondary' }}">2</span>
                        <span class="badge {{ $step >= 3 ? 'bg-success' : 'bg-secondary' }}">3</span>
                    </div>

                    <!-- Étape 1 -->
                    @if ($step == 1)
                        <div>
                            <div class="mb-3">
                                <label class="form-label">Nom</label>
                                <input type="text" class="form-control" wire:model="nom">
                                @error('nom')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Prénom</label>
                                <input type="text" class="form-control" wire:model="prenom">
                                @error('prenom')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success" wire:click='nextStep'
                                    wire:target='nextStep'>
                                    <span wire:loading.remove wire:target="nextStep">Suivant</span>
                                    <span wire:loading wire:target="nextStep">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        En cours...
                                    </span>
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Étape 2 -->
                    @if ($step == 2)
                        <div>
                            <div class="mb-3">
                                <label class="form-label">Nom de la structure</label>
                                <input type="text" class="form-control" wire:model="structure">
                                @error('structure')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" wire:model="email">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <button class="btn btn-secondary" wire:click="previousStep">
                                    Retour
                                </button>
                                <button type="submit" class="btn btn-success" wire:click='nextStep'
                                    wire:target='nextStep'>
                                    <span wire:loading.remove wire:target="nextStep">Suivant</span>
                                    <span wire:loading wire:target="nextStep">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        En cours...
                                    </span>
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Étape 3 -->
                    @if ($step == 3)
                        <div>
                            <div class="mb-3">
                                <label class="form-label">Date de naissance</label>
                                <input type="date" class="form-control" wire:model="date_naissance">
                                @error('date_naissance')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Téléphone</label>
                                <div class="input-group">
                                    <select class="form-select" wire:model="countryCode" style="max-width: 120px;">
                                        <option value="+237">🇨🇲 +237</option>
                                        <option value="+33">🇫🇷 +33</option>
                                        <option value="+241">🇬🇦 +241</option>
                                        <option value="+242">🇨🇬 +242</option>
                                        <option value="+1">🇺🇸 +1</option>
                                    </select>

                                    <input type="tel" class="form-control" wire:model="telephone"
                                        placeholder="6 12 34 56 78">
                                </div>
                                @error('telephone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ville</label>
                                <select class="form-select" wire:model="ville">
                                    <option value="">-- Sélectionnez une ville --</option>
                                    <option value="yaounde">Yaoundé</option>
                                    <option value="douala">Douala</option>
                                    <option value="bafoussam">Bafoussam</option>
                                    <option value="garoua">Garoua</option>
                                    <option value="bamenda">Bamenda</option>
                                    <option value="maroua">Maroua</option>
                                    <option value="ngaoundere">Ngaoundéré</option>
                                </select>
                                @error('ville')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Quartier</label>
                                <input type="text" class="form-control" wire:model="quartier"
                                    placeholder="Ex. Nkolndongo">
                                @error('quartier')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <button class="btn btn-secondary" wire:click="previousStep">
                                    Retour
                                </button>
                                <button type="submit" class="btn btn-success" wire:click='submit'
                                    wire:target='submit'>
                                    <span wire:loading.remove wire:target="submit">Soumettre</span>
                                    <span wire:loading wire:target="submit">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        En cours...
                                    </span>
                                </button>
                            </div>
                        </div>
                    @endif

                    @if (session()->has('success'))
                        <div class="alert alert-success mt-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="text-center mt-3">
                        <small>Déjà un compte ?
                            <a href="{{ route('user.login') }}" class="text-decoration-none">Se connecter</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
