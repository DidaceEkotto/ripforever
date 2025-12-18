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

                    <a href="{{ route('admin.documents.create') }}" wire:navigate
                        class="btn btn-primary d-none d-sm-inline-block">
                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 5l0 14"></path>
                            <path d="M5 12l14 0"></path>
                        </svg>
                        Ajouter une documentation
                    </a>

                </div>
            </div>
        </div>
    </div>
    <!-- Page body -->
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-md-12 col-lg-12">
                    @if ($this->documentations->count() > 0)
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>Covert</th>
                                            <th>Titre</th>
                                            <th>Auteur</th>
                                            <th>Maison d'edition</th>
                                            <th>Nombre de pages</th>
                                            <th>Nombre de chapitres</th>
                                            <th>Annee de parution</th>
                                            <th>Gratuit ou payant</th>
                                            <th>Prix</th>
                                            <th>Lien</th>
                                            <th>Libreries</th>
                                            <th>Documents</th>
                                            <th>Statut</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($this->documentations as $documentation)
                                            <tr>
                                                <th>
                                                    <img src="{{ asset($documentation->image) }}" alt="">
                                                </th>
                                                <td>
                                                    <p>{{ $documentation->title }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->auteur }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->maison_edition }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->nombre_de_pages }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->nombre_de_chapitre }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->anne_de_parution }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->gratuit_ou_payant }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->prix }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->lien }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->libreries }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $documentation->documents }}</p>
                                                </td>

                                                <td>
                                                    <a href="javascript:void(0);" data-bs-toggle="modal"
                                                        data-bs-target="#modal-large{{ $documentation->id }}">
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
                                                        id="modal-large{{ $documentation->id }}"
                                                        data-bs-backdrop="static" tabindex="-1" role="dialog"
                                                        aria-hidden="true">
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
                                                                            <td>{{ $documentation->title }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Auteur</th>
                                                                            <td>{{ $documentation->auteur }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Email</th>
                                                                            <td>{{ $documentation->email }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Structure</th>
                                                                            <td>{{ $documentation->structure }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Date de naissance</th>
                                                                            <td>{{ $documentation->date_naissance }}
                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <th>Statut</th>
                                                                            <td>{{ $documentation->statut }}</td>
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
                                                {{-- <td>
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
                                                </td> --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="card">
                            <div class="card-body">
                                Pas de document pour le moment
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
