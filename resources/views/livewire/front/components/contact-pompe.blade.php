<div>
    <form wire:submit.prevent="sendMessage">
        <div class="">
            <div class="col-md-12 col-lg-12">
                <label for="nom">Votre nom</label>
                <input type="text" class="form-control" wire:model="nom" placeholder="Votre nom" id="nom">
                @error('nom')
                    <span style="color: red!important;">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-12 col-lg-12">
                <label for="prenom">Votre prenom</label>
                <input type="text" class="form-control" wire:model="prenom" placeholder="Votre prenom"
                    id="prenom">
                @error('prenom')
                    <span style="color: red!important;">{{ $message }}</span>
                @enderror
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-6 ">
                    <label for="telephone">Votre téléphone avec l'indicatif</label>
                    <input type="text" class="form-control" wire:model="telephone" placeholder="Votre téléphone"
                        id="telephone">
                    @error('telephone')
                        <span style="color: red!important;">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6 col-lg-6">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" wire:model="email" placeholder="Votre email"
                        id="email">
                    @error('email')
                        <span style="color: red!important;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="col-md-12 col-lg-12">
                <label for="message">Message</label>
                <textarea class="form-control" wire:model="message" id="message"
                    style="resize:none !important;width:100% !important;height:150px !important;"></textarea>
                @error('message')
                    <span style="color: red!important;">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-12 col-lg-12 mt-1">
                <button type="submit" class="btn  btn-primary">Nous contacter</button>
            </div>
        </div>
    </form>
</div>
