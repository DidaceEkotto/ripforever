<div>
    <!-- Page header -->
    <div class="d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        {{ $this->title }}
                    </h2>
                </div>
                <!-- Page title actions -->
                <div class="col-auto ms-auto d-print-none">
                    <br>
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
                            Ajouter un pays
                        </a>
                    </div>

                    <div wire:ignore.self class="modal modal-blur fade" id="modal-large" data-bs-backdrop="static"
                        tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <form wire:submit.prevent='store()' autocomplete="off">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Ajouter un pays</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="flag">Drapeau</label>
                                                    <input type="file" wire:model='flag'
                                                        accept=".jpg,.jpeg,.png,.webp" id="flag"
                                                        class="form-control">
                                                    {!! $errors->first('flag', '<span style="color:red;font-weight:bold">:message</span>') !!}
                                                </div>
                                                @if ($flag)
                                                    <div class="form-group">
                                                        <img src="{{ $flag->temporaryUrl() }}"
                                                            style="width: 108px !important;height:40px !important;">
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="name">Nom </label>
                                                    <input type="text" wire:model='name' id="name"
                                                        class="form-control">
                                                    {!! $errors->first('name', '<span style="color:red;font-weight:bold">:message</span>') !!}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="organisme_id">Veuillez choisir un organisme</label>
                                                    <select class="form-control" wire:model='organisme_id'
                                                        id="organisme_id">
                                                        <option>Choisir</option>
                                                        @foreach ($organismes as $organisme)
                                                            <option value="{{ $organisme->id }}">{{ $organisme->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    {!! $errors->first('organisme_id', '<span style="color:red;font-weight:bold">:message</span>') !!}
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="code">Code du pays </label>
                                                    <input type="text" wire:model='code' id="code"
                                                        class="form-control">
                                                    {!! $errors->first('code', '<span style="color:red;font-weight:bold">:message</span>') !!}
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
    <!-- Page body -->
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-md-7 col-lg-7">
                    @if ($organismes->count() > 0)
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Nom</th>
                                            <th>Organisation</th>
                                            <th>Statut</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($countries as $countrie)
                                            <tr>
                                                <td>
                                                    <div class="d-flex py-1 align-items-center">
                                                        <img src="{{ asset($countrie->flag) }}"
                                                            style="width:50px !important;height:50px !important;">
                                                    </div>
                                                </td>
                                                <td>
                                                    <p>{{ $countrie->name }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ $countrie->organisme->name }}</p>
                                                </td>



                                                <td>
                                                    <div>{{ $countrie->status == '0' ? 'Inactif' : 'Actif' }}</div>
                                                </td>
                                                <td>
                                                    <a href="javascript:void(0);" data-bs-toggle="modal"
                                                        data-bs-target="#modal-edite"
                                                        wire:click='showUpdate({{ $countrie->id }})'>Modifier</a>
                                                </td>
                                                <td>
                                                    @if ($countrie->status == '0')
                                                        <a href="javascript:void(0);" data-bs-toggle="modal"
                                                            data-bs-target="#modal-small-{{ $countrie->id }}"
                                                            style="color:green">Activer</a>
                                                        <div wire:ignore.self class="modal modal-blur fade"
                                                            data-bs-backdrop="static"
                                                            id="modal-small-{{ $countrie->id }}" tabindex="-1"
                                                            role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-body">
                                                                        <div class="modal-title">Est-vous sûr?</div>
                                                                        <div>
                                                                            Voulez-vous vraiment activer le pays
                                                                            : {{ $countrie->name }}
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                            class="btn btn-link link-secondary me-auto"
                                                                            data-bs-dismiss="modal">Fermer</button>
                                                                        <button
                                                                            wire:click='showPays({{ $countrie->id }})'
                                                                            class="btn btn-success"
                                                                            data-bs-dismiss="modal">Oui
                                                                            activer</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <a href="javascript:void(0);" data-bs-toggle="modal"
                                                            data-bs-target="#modal-small-{{ $countrie->id }}"
                                                            style="color:red !important;">Désactiver</a>
                                                        <div wire:ignore.self class="modal modal-blur fade"
                                                            data-bs-backdrop="static"
                                                            id="modal-small-{{ $countrie->id }}" tabindex="-1"
                                                            role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-body">
                                                                        <div class="modal-title">Est-vous sûr?</div>
                                                                        <div>
                                                                            Voulez-vous vraiment désactiver le pays:
                                                                            {{ $countrie->name }}
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                            class="btn btn-link link-secondary me-auto"
                                                                            data-bs-dismiss="modal">Fermer</button>
                                                                        <button
                                                                            wire:click='hidePays({{ $countrie->id }})'
                                                                            class="btn btn-danger"
                                                                            data-bs-dismiss="modal">Oui
                                                                            désactiver</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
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
                                Pas de pays pour le moment
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


    {{-- debut du modal pour modifier les données  --}}

    <div wire:ignore.self class="modal modal-blur fade" id="modal-edite" data-bs-backdrop="static" tabindex="-1"
        role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <form wire:submit.prevent='updatePays({{ $this->id_pays }})' autocomplete="off">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier le pays</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="flag_edit">Drapeau</label>
                                    <input type="file" wire:model='flag_edit' accept=".jpg,.jpeg,.png,.webp"
                                        id="flag_edit" class="form-control">
                                    {!! $errors->first('flag_edit', '<span style="color:red;font-weight:bold">:message</span>') !!}
                                </div>
                                @if ($flag_edit)
                                    <div class="form-group">
                                        <img src="{{ $flag_edit->temporaryUrl() }}"
                                            style="width: 108px !important;height:40px !important;">
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="name_edit">Nom </label>
                                    <input type="text" wire:model='name_edit' id="name_edit"
                                        class="form-control">
                                    {!! $errors->first('name_edit', '<span style="color:red;font-weight:bold">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="organisme_id_edit">Veuillez choisir un organisme</label>
                                    <select class="form-control" wire:model='organisme_id_edit'
                                        id="organisme_id_edit">
                                        <option>Choisir</option>
                                        @foreach ($organismes as $organisme)
                                            <option value="{{ $organisme->id }}">{{ $organisme->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {!! $errors->first('organisme_id_edit', '<span style="color:red;font-weight:bold">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="code_edit">Code du pays </label>
                                    <input type="text" wire:model='code_edit' id="code_edit"
                                        class="form-control">
                                    {!! $errors->first('code_edit', '<span style="color:red;font-weight:bold">:message</span>') !!}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <img src="{{ asset($this->flag_show) }}"
                                    style="width:100px !important;height:100px !important;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-auto" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- fin du modal pour modifier les données  --}}
</div>
