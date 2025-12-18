<div>
    <div class="login-form">
        <h2 class="mb-4 text-center">Connexion</h2>
        <h5 class="mb-4 text-center">Veuillez vous connecter à votre compte partenaire</h5>
        <form wire:submit.prevent="login">
            <!-- Numéro de téléphone -->
            <div class="mb-3">
                <label for="telephone" class="form-label">Numéro de téléphone</label>
                <div class="input-group">
                    <select class="form-select" id="countryCode"
                        style="max-width: 120px;height: 50px;padding: 15px !important;">
                        <option value="+237" selected>🇨🇲 +237</option>
                        {{-- <option value="+33">🇫🇷 +33</option>
                                    <option value="+241">🇬🇦 +241</option>
                                    <option value="+242">🇨🇬 +242</option>
                                    <option value="+1">🇺🇸 +1</option> --}}
                    </select>
                    <input type="tel" class="form-control" id="telephone" placeholder="6 12 34 56 78"
                        wire:model="telephone">
                </div>
                @error('telephone')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mot de passe -->

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" wire:model="password"
                        style="height: 50px;padding: 15px !important">
                    <button class="btn btn-outline-secondary" type="button" id="togglePwd"
                        style="padding: 10px !important">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Bouton -->
            <div class="d-grid">
                <button type="submit" class="btn btn-success" wire:target='login' style="height: 50px !important;">
                    <span wire:loading.remove wire:target="login">Connexion</span>
                    <span wire:loading wire:target="login">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Connexion en cours...
                    </span>
                </button>
            </div>

            <!-- Lien vers adhésion -->
            <div class="text-center mt-3">
                <small>Pas de compte ? <a href="{{ route('user.demande_adhesion') }}" wire:navigate
                        class="text-decoration-none">Veuillez remplir
                        le formulaire d’adhésion</a></small>
            </div>
        </form>
    </div>
</div>
