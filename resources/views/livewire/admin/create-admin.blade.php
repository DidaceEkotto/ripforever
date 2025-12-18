<div>
    <form wire:submit.prevent='saveAdmin' autocomplete="off">
        <div class="card">
            <div class="card-header">
                {{ $title }}
            </div>
            <div class="card-body">
                <h2 class="mb-4">{{ $title }}</h2>
                <h3 class="card-title">Détails du profiles</h3>
                <div class="row align-items-center">
                    <div class="col-auto">
                        @if ($photo)
                            <span class="avatar avatar-xl"
                                style="background-image: url({{ $photo->temporaryUrl() }})"></span>
                        @else
                            <span class="avatar avatar-xl"
                                style="background-image: url(https://semantic-ui.com/images/avatar2/large/molly.png)"></span>
                        @endif

                    </div>
                    <div class="col-auto">
                        <input type="file" wire:model='photo' accept=".jpg,.jpeg,.webp,.png">
                        @error('photo')
                            <span style="color: red !important;display:block !important;">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
                <h3 class="card-title mt-4">Business Profile</h3>
                <div class="row g-3">
                    <div class="col-md">
                        <div class="form-label">Nom</div>
                        <input type="text" class="form-control" wire:model="nom">
                        @error('nom')
                            <span style="color: red !important;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md">
                        <div class="form-label">Prenom</div>
                        <input type="text" class="form-control" wire:model="prenom">
                        @error('prenom')
                            <span style="color: red !important;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md">
                        <div class="form-label">Nom d'utilisateur</div>
                        <input type="text" class="form-control" wire:model='user_name'>
                        @error('user_name')
                            <span style="color: red !important;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="mt-4"></div>
                <div>
                    <div class="row">
                        <div class="col-md-4 col-lg-4">
                            <div class="form-label">Localisation</div>
                            <select class="form-select" wire:model='pays'>
                                <option value="">Choisir le pays</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                            @error('pays')
                                <span style="color: red !important;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 col-lg-4">
                            <div class="form-label">Genre</div>
                            <select class="form-control" wire:model='genre'>
                                <option value="">Choisir le genre</option>
                                <option value="f">Féminin</option>
                                <option value="m">Masculin</option>
                            </select>
                            @error('genre')
                                <span style="color: red !important;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 col-lg-4">
                            <div class="form-label">Email</div>
                            <input type="text" class="form-control" wire:model='email'>
                            @error('email')
                                <span style="color: red !important;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-4"></div>
                <div class="row">
                    <div class="col-md-4 col-g-4">
                        <div class="form-label">Téléphone</div>
                        <input type="number" class="form-control" wire:model='telephone'>
                        @error('telephone')
                            <span style="color: red !important;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4 col-lg-4">
                        <div class="form-label">Voici un role pour l'admin</div>
                        <select class="form-control" wire:model='roles' multiple>
                            <option value="">Choisir une option</option>
                            @foreach ($roleAdmins as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('roles')
                            <span style="color: red !important;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4 col-lg-4">
                        <div class="form-label">Choisir une ou des permission</div>
                        <select class="form-control" wire:model='permissions' multiple>
                            <option value="">Choisir une option</option>
                            @foreach ($permissionAdmins as $permission)
                                <option value="{{ $permission->name }}">{{ $permission->name }}</option>
                            @endforeach
                        </select>
                        @error('permissions')
                            <span style="color: red !important;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 col-lg-4">
                        <div class="form-label">Poste</div>
                        <input type="text" class="form-control" wire:model='poste'>
                        @error('poste')
                            <span style="color: red !important;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <h3 class="card-title mt-4">Rendre actif</h3>
                <div>
                    <label class="form-check form-switch form-switch-lg">
                        <input class="form-check-input" type="checkbox" value="1" wire:model="status">
                        {{-- <span class="form-check-label form-check-label-on">You're currently visible</span>
                        <span class="form-check-label form-check-label-off">You're
                            currently invisible
                        </span> --}}
                        <span class="form-check-label ">Activer l'administrateur</span>
                    </label>
                    <p style="clear:both !important;"></p>
                    @error('status')
                        <span style="color: red !important;display:block !important;">{{ $message }}</span>
                    @enderror
                </div>

                <div class='row'>
                    <div class="col-md-4 col-lg-4">
                        <button type="submit" class="btn btn-6 btn-ghost-dark active w-100">Enregister</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
