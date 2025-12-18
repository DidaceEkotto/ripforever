<div>
    <div class="page-header d-print-none p-2">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <h2 class="page-title">
                        {{ $this->title }}
                    </h2>
                </div>
                <!-- Page title actions -->
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="javascript:void(0);" class="btn btn-primary d-none d-sm-inline-block"
                            data-bs-toggle="modal" data-bs-target="#modal-large">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M12 5l0 14"></path>
                                <path d="M5 12l14 0"></path>
                            </svg>
                            Ajouter une permission.
                        </a>
                    </div>

                    <div wire:ignore.self class="modal modal-blur fade" id="modal-large" data-bs-backdrop="static"
                        tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <form wire:submit.prevent='savePermission' autocomplete="off">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Ajouter un permission.</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="name">Nom</label>
                                                    <div class="row g-2">
                                                        <div class="col">
                                                            <input type="text" wire:model='name' class="form-control"
                                                                placeholder="Titre" id="name">
                                                            @error('name')
                                                                <span style="color: red !important;">{{ $message }}
                                                                </span>
                                                            @enderror
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>



                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn me-auto"
                                            data-bs-dismiss="modal">Fermer</button>
                                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <div class="row row-cards  p-2">
        <div class="col-lg-6">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($permissions as $permission)
                                <tr>
                                    <td>{{ $permission->name }}</td>

                                    {{-- <td>
                                @if ($signalement->status == '1')
                                    <a href="javascript:void(0);" class="text-danger" data-bs-toggle="modal" data-bs-target="#modal-simple_desactiver{{ $signalement->id }}">Desactiver</a>
                                    <div wire:ignore.self class="modal modal-blur fade" id="modal-simple_desactiver{{ $signalement->id }}"  data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <form wire:submit.prevent='desactiverPreferrence({{ $signalement->id }})' autocomplete="off">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                <h5 class="modal-title">Désactiver le signalement : {{ $signalement->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="edit_name">Voulez vraiment désactiver le signalement : {{ $signalement->name }}</label>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">fermer</button>
                                                    <button type="submit" class="btn btn-danger">Désactiver</button>
                                                </div>
                                            </form>
                                          </div>


                                        </div>
                                    </div>
                                @else
                                <a href="javascript:void(0);" class="text-success" data-bs-toggle="modal" data-bs-target="#modal-simple_activer{{ $signalement->id }}">Activer</a>
                                <div wire:ignore.self class="modal modal-blur fade" id="modal-simple_activer{{ $signalement->id }}"  data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <form wire:submit.prevent='activerPreferrence({{ $signalement->id }})' autocomplete="off">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                            <h5 class="modal-title">Activer le signalement : {{ $signalement->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label" for="edit_name">Voulez vraiment activer le signalement : {{ $signalement->name }}</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn me-auto" data-bs-dismiss="modal">fermer</button>
                                                <button type="submit" class="btn btn-success">Activer</button>
                                            </div>
                                        </form>
                                      </div>


                                    </div>
                                </div>
                                @endif
                            </td>
                            <td>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#modal-simple"  wire:click='showPreference({{ $signalement->id }})'>Modifier</a>
                            </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- @if ($this->signalement_id)
    <div wire:ignore.self class="modal modal-blur fade" id="modal-simple"  data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form wire:submit.prevent='editePreference({{ $this->signalement_id }})' autocomplete="off">
                <div class="modal-content">
                    <div class="modal-header">
                    <h5 class="modal-title">Modifier le signalement: {{ $this->name_edit }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="name_edit">Titre</label>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input type="text" wire:model='name_edit' class="form-control" placeholder="Nom du pays…" id="name_edit">
                                                @error('name_edit')
                                                    <span style="color: red !important;">{{ $message }} </span>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="name_edit">Titre</label>
                                        <div class="row g-2">
                                            <div class="col">
                                                <textarea wire:model='description_edit' class="form-control"  id="description_edit">{{ $this->description_edit }}</textarea>
                                                @error('description_edit')
                                                    <span style="color: red !important;">{{ $message }} </span>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>

                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                    </div>
                </div>
            </form>
          </div>
        </div>
    </div>
    @endif --}}
</div>
