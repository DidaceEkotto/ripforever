<div>

    <form class="d-flex" wire:submit.prevent='sendNewsletter'>
        <input type="email" class="form-control me-2" placeholder="Votre email" wire:model='email'>
        <button type="submit" class="btn btn-primary">OK</button>
    </form>

    {{-- <form class="mc-form subscribe-form" wire:submit.prevent='sendNewsletter'>
        <input type="email" wire:model='email' class="email" id="mc-email" placeholder="Votre adresse email">
        <button type="submit">
            <i class="bi bi-send-fill"></i>
        </button>

    </form> --}}
    @error('email')
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>
