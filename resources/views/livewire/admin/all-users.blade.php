<div>
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        {{ $this->title }}
                    </h2>
                </div>

            </div>
        </div>
    </div>

    <!-- Page header -->
    <div class="d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">

                <!-- Page title actions -->
                <div class="col-auto ms-auto d-print-none">



                </div>
            </div>
        </div>
    </div>
    <!-- Page body -->
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-md-12 col-lg-12">
                    @if ($users->count() > 0)
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>Nom</th>
                                            <th>Téléphone</th>
                                            <th>Email</th>
                                            <th>Entreprise</th>
                                            <th>Statut</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>
                                                <td>
                                                    <p>{{ $user->name . ' ' . $user->prenom }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $user->telephone }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $user->email }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $user->structure }}</p>
                                                </td>
                                                <td>
                                                    <p>
                                                        @if ($user->statut == 1)
                                                            Valider
                                                        @else
                                                            Non valider
                                                        @endif
                                                    </p>
                                                </td>

                                                <td>
                                                    <a href="javascript:void(0);" data-bs-toggle="modal"
                                                        data-bs-target="#modal-large{{ $user->id }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                            </path>
                                                            <path d="M12 5l0 14"></path>
                                                            <path d="M5 12l14 0"></path>
                                                        </svg>
                                                        Voir
                                                    </a>
                                                    <div wire:ignore.self class="modal modal-blur fade"
                                                        id="modal-large{{ $user->id }}" data-bs-backdrop="static"
                                                        tabindex="-1" role="dialog" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg modal-dialog-centered"
                                                            role="document">

                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Ajouter une bannière</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <table class='table table-responsive'>
                                                                        <tr>
                                                                            <th>Nom</th>
                                                                            <td>{{ $user->name . ' ' . $user->prenom }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Telephone</th>
                                                                            <td>{{ $user->telephone }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Email</th>
                                                                            <td>{{ $user->email }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Structure</th>
                                                                            <td>{{ $user->structure }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Date de naissance</th>
                                                                            <td>{{ $user->date_naissance }}</td>
                                                                        </tr>

                                                                        <tr>
                                                                            <th>Statut</th>
                                                                            <td>{{ $user->statut }}</td>
                                                                        </tr>

                                                                    </table>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button"
                                                                        class="btn btn-link link-secondary"
                                                                        data-bs-dismiss="modal">
                                                                        Fermer
                                                                    </button>

                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if ($user->statut == '0' || $user->statut == 0)
                                                        <button data-bs-toggle="modal"
                                                            data-bs-target="#modal-validate({{ $user->id }})"
                                                            class="btn btn-success">Valider</button>
                                                        <div wire:ignore.self class="modal fade"
                                                            id="modal-validate({{ $user->id }})" tabindex="-1"
                                                            role="dialog" aria-hidden="true" data-bs-backdrop="static">
                                                            <div class="modal-dialog modal-lg modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Valider l'utilisateur
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p>Voulez-vous vraiment valider le compte de
                                                                            {{ $user->name . ' ' . $user->prenom }}</p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                            class="btn btn-link link-secondary"
                                                                            data-bs-dismiss="modal">
                                                                            Fermer
                                                                        </button>
                                                                        <button type="button" class="btn btn-primary"
                                                                            wire:click="validateUser({{ $user->id }})">
                                                                            <span wire:loading.remove
                                                                                wire:target="validateUser({{ $user->id }})">Valider
                                                                                le compte</span>
                                                                            <span wire:loading
                                                                                wire:target="validateUser({{ $user->id }})">
                                                                                <span
                                                                                    class="spinner-border spinner-border-sm"
                                                                                    role="status"
                                                                                    aria-hidden="true"></span>
                                                                                Validation en cours...
                                                                            </span>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <a href="" class="btn btn-danger">Détails</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="card">
                            <div class="card-body">
                                Pas d'utilisateurs pour le moment
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
