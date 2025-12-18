<div>

    <a href="{{ route('admin.profile.create_admin') }}" class="btn btn-primary btn-5 d-none d-sm-inline-block">
        <!-- Download SVG icon from http://tabler.io/icons/icon/plus -->
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
            <path d="M12 5l0 14"></path>
            <path d="M5 12l14 0"></path>
        </svg>
        Ajouter un admin
    </a>
    <p style="clear:both !important;"></p>
    <br>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $title2 }}</h3>
            </div>
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    {{-- <div class="text-secondary">
                Show
                <div class="mx-2 d-inline-block">
                  <input type="text" class="form-control form-control-sm" value="8" size="3" aria-label="Invoices count">
                </div>
                entries
              </div> --}}
                    <div class="ms-auto text-secondary">
                        Recherche:
                        <div class="ms-2 d-inline-block">
                            <input type="text" class="form-control form-control-sm"
                                aria-label="Rechercher un utilisateur">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-selectable card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Identifiant</th>
                            <th>Pseudo</th>
                            <th>Nom</th>
                            <th>Genre</th>
                            <th>Poste</th>
                            <th>Permissions</th>
                            <th>Rôle</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($admins as $admin)
                            <tr>
                                <td data-label="Name">
                                    <div class="d-flex py-1 align-items-center">
                                        <span class="avatar avatar-2 me-2"
                                            style="background-image: url({{ asset($admin->photo) }})"></span>

                                    </div>
                                </td>
                                <td>
                                    <span class="text-secondary">{{ $admin->identifiant }}</span>
                                </td>
                                <td>
                                    <span class="text-secondary">{{ $admin->user_name }}</span>
                                </td>
                                <td>
                                    <span class="text-secondary">{{ $admin->nom . ' ' . $admin->prenom }}</span>
                                </td>
                                <td>
                                    <span
                                        class="text-secondary">{{ $admin->genre == 'f' ? 'Féminin' : 'Masculin' }}</span>
                                </td>
                                <td><span class="text-secondary">{{ $admin->poste }}</span></td>
                                <td>
                                    @if ($admin->roles->isEmpty())
                                        Aucun rôle
                                    @else
                                        <ul>
                                            @foreach ($admin->roles as $role)
                                                <li>{{ $role->name }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td>
                                    @if ($admin->permissions->isEmpty())
                                        Aucune permission
                                    @else
                                        <ul>
                                            @foreach ($admin->permissions as $permission)
                                                <li>{{ $permission->name }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td>
                                    @if ($admin->est_banni == 'non')
                                        <span class="badge bg-success me-1"></span> Actif
                                </td>
                            @else
                                <span class="badge bg-danger me-1"></span> Innactif</td>
                        @endif
                        </td>
                        <td class="text-end">
                            <a class="" href="{{ route('admin.profile.edit_admin', ['id' => $admin->id]) }}">
                                Modifier
                            </a>
                        </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
            {{-- <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-secondary">Showing <span>1</span> to <span>8</span> of <span>16</span> entries</p>
            <ul class="pagination m-0 ms-auto">
              <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                  <!-- Download SVG icon from http://tabler.io/icons/icon/chevron-left -->
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                    <path d="M15 6l-6 6l6 6"></path>
                  </svg>
                  prev
                </a>
              </li>
              <li class="page-item"><a class="page-link" href="#">1</a></li>
              <li class="page-item active"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item"><a class="page-link" href="#">4</a></li>
              <li class="page-item"><a class="page-link" href="#">5</a></li>
              <li class="page-item">
                <a class="page-link" href="#">
                  next
                  <!-- Download SVG icon from http://tabler.io/icons/icon/chevron-right -->
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                    <path d="M9 6l6 6l-6 6"></path>
                  </svg>
                </a>
              </li>
            </ul>
          </div> --}}
        </div>
    </div>
</div>
