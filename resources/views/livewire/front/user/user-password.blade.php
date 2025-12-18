<div class="container-fluid p-4">
    @include('layouts.user.include.breadcrumb', ['title' => 'Modifier le mot de passe'])

    <h1 class="mb-4">Modifier le mot de passe</h1>

    <div class="card profile-card">
        <div class="card-body p-4">

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit.prevent="resetPassword">

                <!-- Ancien mot de passe -->
                <div class="mb-3">
                    <label class="form-label">Ancien mot de passe</label>
                    <div class="input-group">
                        <input type="password" class="form-control" wire:model.defer="current_password"
                            id="current_password">
                        <button type="button" class="btn btn-outline-secondary"
                            onclick="togglePassword('current_password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nouveau mot de passe -->
                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe</label>
                    <div class="input-group">
                        <input type="password" class="form-control" wire:model.defer="new_password" id="new_password">
                        <button type="button" class="btn btn-outline-secondary"
                            onclick="togglePassword('new_password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('new_password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirmation -->
                <div class="mb-3">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <div class="input-group">
                        <input type="password" class="form-control" wire:model.defer="new_password_confirmation"
                            id="new_password_confirmation">
                        <button type="button" class="btn btn-outline-secondary"
                            onclick="togglePassword('new_password_confirmation', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Bouton -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-success" wire:loading.attr="disabled">
                        <span wire:loading.remove>Modifier le mot de passe</span>
                        <span wire:loading>
                            <span class="spinner-border spinner-border-sm"></span>
                            Modification...
                        </span>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</div>
