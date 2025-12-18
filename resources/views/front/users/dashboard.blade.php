@extends('layouts.user.template_user')
@php
    $title = 'Tableau de bord :: ' . env('APP_NAME');
    $title2 = 'Tableau de bord';

@endphp

@section('container')
    <div class="container-fluid p-4">
        <h1 class="mb-4">{{ $title2 }}</h1>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Utilisateurs</h6>
                            <h2 class="mb-0">2,543</h2>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> +12%</small>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Revenus</h6>
                            <h2 class="mb-0">45,890€</h2>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> +8%</small>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-currency-euro"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Commandes</h6>
                            <h2 class="mb-0">1,234</h2>
                            <small class="text-danger"><i class="bi bi-arrow-down"></i> -3%</small>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-cart"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Messages</h6>
                            <h2 class="mb-0">89</h2>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> +15%</small>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-envelope"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Activité récente</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Utilisateur</th>
                                        <th>Action</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Marie Martin</td>
                                        <td>Nouvelle commande</td>
                                        <td>Il y a 5 min</td>
                                        <td><span class="badge bg-success">Complété</span></td>
                                    </tr>
                                    <tr>
                                        <td>Pierre Durand</td>
                                        <td>Mise à jour profil</td>
                                        <td>Il y a 15 min</td>
                                        <td><span class="badge bg-info">En cours</span></td>
                                    </tr>
                                    <tr>
                                        <td>Sophie Bernard</td>
                                        <td>Nouveau message</td>
                                        <td>Il y a 30 min</td>
                                        <td><span class="badge bg-warning">En attente</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Notifications</h5>
                        <div class="list-group list-group-flush">
                            <a href="#" class="list-group-item list-group-item-action border-0">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">Nouvelle commande</h6>
                                    <small>2m</small>
                                </div>
                                <p class="mb-1 small">Commande #12345 reçue</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action border-0">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">Message reçu</h6>
                                    <small>1h</small>
                                </div>
                                <p class="mb-1 small">Support client - Ticket #567</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action border-0">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">Mise à jour système</h6>
                                    <small>3h</small>
                                </div>
                                <p class="mb-1 small">Version 2.1.0 disponible</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
