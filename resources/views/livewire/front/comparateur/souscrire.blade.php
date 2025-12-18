<div>
    <style>
        .form-container {
            background-color: #f7f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }

        .form-group label {
            font-weight: normal;
        }

        .btn-submit {
            width: 100%;
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-submit:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .centered-container {
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        @media (max-width: 768px) {
            .centered-container {
                max-width: 100%;
            }
        }
    </style>
    <div class="my_container centered-container">
        <a href="{{ route('comparateur.index') }}" wire:navigate class="text-muted"><span
                class="glyphicon glyphicon-arrow-left"></span> Retour</a>
        <div class="text-center" style="margin: 20px 0;">
            <img src="{{ asset($this->banque->logo) }}" alt="{{ $this->banque->name }}" class="img-responsive center-block"
                style="width: 50px !important;height:50px !important;">
            <h2>Souscrire à {{ $this->banque->name }}</h2>
        </div>
        <div class="form-container">
            <form wire:submit.prevent='sendSouscription' autocomplete="off">
                <div class="form-group">
                    <label for="nomComplet">Nom complet</label>
                    <input type="text" class="form-control" wire:model='nom' id="nomComplet"
                        placeholder="Entrez votre nom complet">
                    @error('nom')
                        <span style="color:red !important">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="telephone">Numéro de téléphone</label>
                    <input type="text" class="form-control" id="telephone"
                        placeholder="Entrez votre numéro de téléphone" wire:model='telephone'>
                    @error('telephone')
                        <span style="color:red !important">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" class="form-control" id="email" wire:model='email'
                        placeholder="Entrez votre adresse e-mail">
                    @error('email')
                        <span style="color:red !important">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="localisation">Localisation</label>
                    <input type="text" class="form-control" id="localisation"
                        placeholder="Entrez votre ville ou région" wire:model='localisation'>
                    @error('localisation')
                        <span style="color:red !important">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="typeProduit">Type de produit</label>
                    <select class="form-control" id="typeProduit" wire:model='type_produit'>
                        <option>Sélectionnez un type de produit</option>
                        @foreach (['Épargne', 'Courant', 'Premium'] as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('type_produit')
                        <span style="color:red !important">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="btn btn-lg btn-success btn-submit"
                    style="font-weight: bold !important;">Soumettre la demande</button>
            </form>
            <p class="text-muted text-center" style="margin-top: 20px;">
                En soumettant ce formulaire, vous acceptez que vos informations soient transmises à
                {{ $this->banque->name }}. La banque
                vous contactera pour les exigences supplémentaires et la finalisation de votre demande.
            </p>
        </div>
    </div>

    </html>
</div>
