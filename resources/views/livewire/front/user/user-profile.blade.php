<div>
    <div class="container-fluid p-4">
        @include('layouts.user.include.breadcrumb', ['title' => 'Modifier le profil'])

        <h1 class="mb-4">Modifier mon profil</h1>

        <div class="card profile-card">
            <div class="card-body p-4">
                <!-- Photo de profil section -->
                <div class="profile-photo-section">
                    <div class="profile-photo-wrapper">
                        @if ($this->image_show == null)
                            @if ($this->photo == null)
                                <img id="profileImage"
                                    src="https://ui-avatars.com/api/?name={{ $user->name }}+{{ $user->prenom }}&background=3498db&color=fff&size=256"
                                    alt="Photo de profil" class="profile-photo">
                            @else
                                <img id="profileImage" src="{{ $photo->temporaryUrl() }}" alt="Photo de profil"
                                    class="profile-photo">
                            @endif
                        @else
                            <img id="profileImage" src="{{ asset($this->image_show) }}" alt="Photo de profil"
                                class="profile-photo">
                        @endif
                        {{-- <label for="photoUpload" class="photo-upload-btn" title="Changer la photo">
                            <i class="bi bi-camera"></i>
                        </label> --}}
                        <input type="file" wire:model="photo" id="photoUpload" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <p class="text-muted mt-2">Cliquez sur l'icône pour changer votre photo</p>
                </div>

                <!-- Formulaire -->
                <form id="profileForm--" wire:submit.prevent="updateProfile" autocomplete="off">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="lastName" class="form-label">Nom</label>
                            <input type="text" wire:model="name" class="form-control" id="lastName">
                            @error('name')
                                <span style="color:red !important;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="firstName" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="firstName" wire:model="prenom">
                            @error('prenom')
                                <span style="color:red !important;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 col-lg-12">
                            <label for="structure" class="form-label">Nom de la structure</label>
                            <input type="text" class="form-control" id="structure" wire:model="structure">
                            @error('structure')
                                <span style="color:red !important;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" wire:model="email" required>
                            @error('email')
                                <span style="color:red !important;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="phone" wire:model="telephone" required>
                            @error('telephone')
                                <span style="color:red !important;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>



                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="location" class="form-label">Localisation</label>
                            <input type="text" class="form-control" id="location" value="Paris, France">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bio" class="form-label">Description</label>
                        <textarea class="form-control" id="bio" rows="3" wire:model="description"
                            placeholder="Décrivez-vous en quelques mots..."></textarea>
                        @error('description')
                            <span style="color:red !important;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary" wire:target='updateProfile'>
                            <span wire:loading.remove wire:target="updateProfile">
                                <i class="bi bi-check-circle me-1"></i> Enregistrer les modifications
                            </span>
                            <span wire:loading wire:target="updateProfile">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                Modification en cours...
                            </span>


                        </button>
                        <button type="reset" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i> Réinitialiser
                        </button>
                        <a href="#" class="btn btn-outline-danger ms-auto">
                            <i class="bi bi-trash me-1"></i> Supprimer le compte
                        </a>
                    </div>
                </form>
            </div>
        </div>


    </div>
</div>
