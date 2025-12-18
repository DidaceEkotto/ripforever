<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container-fluid">
        <button class="btn btn-link" id="sidebarToggle">
            <i class="bi bi-list fs-3 text-dark"></i>
        </button>

        <div class="ms-auto user-info">
            <div class="d-none d-md-block text-end">
                <div class="fw-bold">{{ Auth::guard('web')->user()->name . ' ' . Auth::guard('web')->user()->prenom }}
                </div>
                <small class="text-muted">Administrateur</small>
            </div>
            @if (Auth::guard('web')->user()->photo == null)
                <img src="https://ui-avatars.com/api/?name={{ Auth::guard('web')->user()->name }}+{{ Auth::guard('web')->user()->prenom }}&background=3498db&color=fff&size=128"
                    alt="Photo de profil" class="user-avatar">
            @else
                <img src="{{ asset(Auth::guard('web')->user()->photo) }}" alt="Photo de profil" class="user-avatar">
            @endif
            <div class="dropdown">
                <button class="btn btn-link text-dark" data-bs-toggle="dropdown">
                    <i class="bi bi-chevron-down"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('user.profile') }}" wire:navigate><i
                                class="bi bi-person me-2"></i>Profil</a></li>
                    <li><a class="dropdown-item" href="{{ route('user.password') }}" wire:navigate><i
                                class="bi bi-lock me-2"></i>Mot
                            de passe</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Paramètres</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="#"><i
                                class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
