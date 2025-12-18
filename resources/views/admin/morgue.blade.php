@extends('layouts.admin.template_admin')
@php
    $title = 'Gestion des morgues :: ' . env('APP_NAME');
    $title2 = 'Gestion des morgues';
@endphp
@push('body')

    <body>
        <script src="{{ url('storage/admin/dist/js/demo-theme.min.js') }}"></script>
    @endpush
    @section('container')
        <div class="page">
            @include('layouts.admin.side_bar')
            @include('layouts.admin.header_admin')
            <div class="page-wrapper">
                <div class="page-header d-print-none">
                    <div class="container-xl">
                        <div class="row g-2 align-items-center">
                            <div class="col">
                                <h2 class="page-title">
                                    {{ $title2 }}
                                </h2>
                            </div>
                            <!-- Page title actions -->
                            <div class="col-auto ms-auto d-print-none">
                                <div class="btn-list">
                                    <a href="{{ route('admin.morgue.create') }}"
                                        class="btn btn-primary d-none d-sm-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M12 5l0 14"></path>
                                            <path d="M5 12l14 0"></path>
                                        </svg>
                                        Ajouter une morgue
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Page body -->
                <div class="page-body">
                    <div class="container-xl">
                        <div class="row row-deck row-cards">
                            <div class="col-md-12 col-lg-12">
                                @if ($morgues->count() > 0)
                                    <div class="card">
                                        <div class="table-responsive">
                                            <table class="table table-vcenter card-table">
                                                <thead>
                                                    <tr>
                                                        <th>Image</th>
                                                        <th>Nom de la morgue</th>
                                                        <th>Téléphone</th>
                                                        <th>Adresse</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($morgues as $morgue)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex py-1 align-items-center">
                                                                    <img src="{{ asset($morgue->logo) }}"
                                                                        style="width:50px !important;height:50px !important;">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <p>{{ $morgue->nom }}</p>
                                                            </td>



                                                            <td>
                                                                {{ $morgue->telephone }}
                                                            </td>
                                                            <td>
                                                                <p>{{ $morgue->adresse }}</p>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('admin.morgue.edition', ['id' => $morgue->id]) }}"
                                                                    wire:navigate>Modifier</a>

                                                            </td>
                                                            {{-- <td>
                                                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                    data-bs-target="#modal-edite"
                                                                    wire:click='showUpdate({{ $organisme->id }})'>Modifier</a>
                                                            </td>
                                                            <td>
                                                                @if ($organisme->status == '0')
                                                                    <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                        data-bs-target="#modal-small-{{ $organisme->id }}"
                                                                        style="color:green">Activer</a>
                                                                    <div wire:ignore.self class="modal modal-blur fade"
                                                                        data-bs-backdrop="static"
                                                                        id="modal-small-{{ $organisme->id }}" tabindex="-1"
                                                                        role="dialog" aria-hidden="true">
                                                                        <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                            role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-body">
                                                                                    <div class="modal-title">Est-vous sûr?
                                                                                    </div>
                                                                                    <div>
                                                                                        Voulez-vous vraiment activer
                                                                                        l'organisation
                                                                                        : {{ $organisme->name }}
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button"
                                                                                        class="btn btn-link link-secondary me-auto"
                                                                                        data-bs-dismiss="modal">Fermer</button>
                                                                                    <button
                                                                                        wire:click='showOrganisme({{ $organisme->id }})'
                                                                                        class="btn btn-success"
                                                                                        data-bs-dismiss="modal">Oui
                                                                                        activer</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <a href="javascript:void(0);" data-bs-toggle="modal"
                                                                        data-bs-target="#modal-small-{{ $organisme->id }}"
                                                                        style="color:red !important;">Désactiver</a>
                                                                    <div wire:ignore.self class="modal modal-blur fade"
                                                                        data-bs-backdrop="static"
                                                                        id="modal-small-{{ $organisme->id }}"
                                                                        tabindex="-1" role="dialog" aria-hidden="true">
                                                                        <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                            role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-body">
                                                                                    <div class="modal-title">Est-vous sûr?
                                                                                    </div>
                                                                                    <div>
                                                                                        Voulez-vous vraiment désactiver
                                                                                        l'organisme:
                                                                                        {{ $organisme->name }}
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button"
                                                                                        class="btn btn-link link-secondary me-auto"
                                                                                        data-bs-dismiss="modal">Fermer</button>
                                                                                    <button
                                                                                        wire:click='hideOrganisme({{ $organisme->id }})'
                                                                                        class="btn btn-danger"
                                                                                        data-bs-dismiss="modal">Oui
                                                                                        désactiver</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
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
                                            Pas de morgue pour le moment
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    @endsection
