<div>
    <div class="container-fluid p-4">
        @include('layouts.user.include.breadcrumb', ['title' => "Informations de l'entreprise"])

        <h3 class="mb-4">Informations de l'entreprise</h3>

        <div class="card">
            <div class="card-body p-4">
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Logo entreprise section -->
                <div class="profile-photo-section mb-4">
                    <div class="profile-photo-wrapper">
                        @if ($this->image_show == null)
                            @if ($this->logo == null)
                                <img id="profileImage"
                                    src="https://ui-avatars.com/api/?name={{ urlencode($this->nom ?? 'Entreprise') }}&background=3498db&color=fff&size=256"
                                    alt="Logo entreprise" class="profile-photo">
                            @else
                                <img id="profileImage" src="{{ $logo->temporaryUrl() }}" alt="Logo entreprise"
                                    class="profile-photo">
                            @endif
                        @else
                            <img id="profileImage" src="{{ asset($this->image_show) }}" alt="Logo entreprise"
                                class="profile-photo">
                        @endif
                        <label for="photoUpload" class="photo-upload-btn" title="Changer la photo">
                            <i class="bi bi-camera"></i>
                        </label>
                        <input type="file" wire:model="logo" id="photoUpload" accept=".jpg,.jpeg,.png,.webp"
                            style="display: none;">
                    </div>
                    @error('logo')
                        <span style="color:red !important;" class="d-block mt-2">{{ $message }}</span>
                    @enderror
                    <p class="text-muted mt-2">Cliquez sur l'image pour changer le logo de l'entreprise</p>
                </div>

                <!-- Formulaire -->
                <form wire:submit.prevent="updateEntreprise" autocomplete="off">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="nom" class="form-label">Nom de la structure *</label>
                            <input type="text" wire:model="nom"
                                class="form-control @error('nom') is-invalid @enderror" id="nom">
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="type_entreprise" class="form-label">Type d'entreprise *</label>
                            <select wire:model="type_entreprise"
                                class="form-control @error('type_entreprise') is-invalid @enderror"
                                id="type_entreprise">
                                <option value="">Choisir le type</option>
                                <option value="sarl">SARL</option>
                                <option value="sa">SA</option>
                                <option value="snc">SNC</option>
                                <option value="autre">Autre</option>
                            </select>
                            @error('type_entreprise')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="activite" class="form-label">Activité *</label>
                            <select wire:model="activite" class="form-control @error('activite') is-invalid @enderror"
                                id="activite">
                                <option value="">Choisir l'activité</option>
                                <option value="marbreries">Marbreries</option>
                                <option value="article_funebre">Articles funéraires</option>
                            </select>
                            @error('activite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="numero_cni_password" class="form-label">Numéro CNI/Password *</label>
                            <input type="text" wire:model="numero_cni_password"
                                class="form-control @error('numero_cni_password') is-invalid @enderror"
                                id="numero_cni_password">
                            @error('numero_cni_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="numero_registre_commerce" class="form-label">Numéro registre de commerce
                                *</label>
                            <input type="text" wire:model="numero_registre_commerce"
                                class="form-control @error('numero_registre_commerce') is-invalid @enderror"
                                id="numero_registre_commerce">
                            @error('numero_registre_commerce')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12 mb-3">
                            <label for="adresse" class="form-label">Adresse *</label>
                            <input type="text" wire:model="adresse"
                                class="form-control @error('adresse') is-invalid @enderror" id="adresse">
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-2 mb-3">
                            <label for="indicatif" class="form-label">Indicatif</label>
                            <input type="text" wire:model="indicatif" class="form-control" id="indicatif"
                                placeholder="+237">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="telephone" class="form-label">Téléphone *</label>
                            <input type="tel" wire:model="telephone"
                                class="form-control @error('telephone') is-invalid @enderror" id="telephone">
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" wire:model="email"
                                class="form-control @error('email') is-invalid @enderror" id="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="site_web" class="form-label">Site web</label>
                            <input type="url" wire:model="site_web"
                                class="form-control @error('site_web') is-invalid @enderror" id="site_web"
                                placeholder="https://www.example.com">
                            @error('site_web')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="facebook" class="form-label">Facebook</label>
                            <input type="url" wire:model="facebook"
                                class="form-control @error('facebook') is-invalid @enderror" id="facebook"
                                placeholder="https://www.facebook.com/page">
                            @error('facebook')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 mb-3">
                            <label for="twitter" class="form-label">Twitter</label>
                            <input type="url" wire:model="twitter"
                                class="form-control @error('twitter') is-invalid @enderror" id="twitter"
                                placeholder="https://www.twitter.com/page">
                            @error('twitter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="instagram" class="form-label">Instagram</label>
                            <input type="url" wire:model="instagram"
                                class="form-control @error('instagram') is-invalid @enderror" id="instagram"
                                placeholder="https://www.instagram.com/page">
                            @error('instagram')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="linkedin" class="form-label">LinkedIn</label>
                            <input type="url" wire:model="linkedin"
                                class="form-control @error('linkedin') is-invalid @enderror" id="linkedin"
                                placeholder="https://www.linkedin.com/page">
                            @error('linkedin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary" wire:target='updateEntreprise'>
                            <span wire:loading.remove wire:target="updateEntreprise">
                                <i class="bi bi-check-circle me-1"></i> Enregistrer les modifications
                            </span>
                            <span wire:loading wire:target="updateEntreprise">
                                <span class="spinner-border spinner-border-sm" role="status"
                                    aria-hidden="true"></span>
                                Modification en cours...
                            </span>
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i> Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Script pour l'upload d'image --}}
    @push('scripts')
        <script>
            document.getElementById('profileImage').addEventListener('click', function() {
                document.getElementById('photoUpload').click();
            });
        </script>
    @endpush
</div>
