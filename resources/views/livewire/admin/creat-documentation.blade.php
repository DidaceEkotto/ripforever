<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Créer une documentation</h4>
        </div>

        <div class="card-body">

            {{-- Message succès --}}
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit.prevent="store">

                {{-- Titre --}}
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Auteur --}}
                <div class="mb-3">
                    <label class="form-label">Auteur</label>
                    <input type="text" wire:model="auteur"
                        class="form-control @error('auteur') is-invalid @enderror">
                    @error('auteur')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Maison d’édition --}}
                <div class="mb-3">
                    <label class="form-label">Maison d’édition (facultatif)</label>
                    <input type="text" wire:model="maison_edition"
                        class="form-control @error('maison_edition') is-invalid @enderror">
                    @error('maison_edition')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Grille --}}
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nombre de pages</label>
                        <input type="number" wire:model="nombre_de_pages"
                            class="form-control @error('nombre_de_pages') is-invalid @enderror">
                        @error('nombre_de_pages')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nombre de chapitres</label>
                        <input type="number" wire:model="nombre_de_chapitre"
                            class="form-control @error('nombre_de_chapitre') is-invalid @enderror">
                        @error('nombre_de_chapitre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Année de parution</label>
                        <input type="number" wire:model="anne_de_parution"
                            class="form-control @error('anne_de_parution') is-invalid @enderror">
                        @error('anne_de_parution')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Image de couverture</label>
                    <input type="file" wire:model="image" accept=".png,.jpeg,.jpg,.webp,.svg"
                        class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($image)
                        <img src="{{ $image->temporaryUrl() }}" class="img-thumbnail mt-2" style="max-height: 150px;">
                    @endif
                </div>

                {{-- Gratuit / Payant --}}
                <div class="mb-3">
                    <label class="form-label">Gratuit ou Payant</label>
                    <select wire:model="gratuit_ou_payant"
                        class="form-select @error('gratuit_ou_payant') is-invalid @enderror">
                        <option value="">-- Sélectionner --</option>
                        <option value="gratuit">Gratuit</option>
                        <option value="payant">Payant</option>
                    </select>
                    @error('gratuit_ou_payant')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Prix --}}
                <div class="mb-3">
                    <label class="form-label">Prix</label>
                    <input type="text" wire:model="prix" class="form-control @error('prix') is-invalid @enderror">
                    @error('prix')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Librairies --}}
                <div class="mb-3">
                    <label class="form-label">Librairies (facultatif)</label>
                    <input type="text" wire:model="libreries"
                        class="form-control @error('libreries') is-invalid @enderror">
                    @error('libreries')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Lien --}}
                <div class="mb-3">
                    <label class="form-label">Lien externe (facultatif)</label>
                    <input type="url" wire:model="lien" class="form-control @error('lien') is-invalid @enderror">
                    @error('lien')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Document --}}
                <div class="mb-3">
                    <label class="form-label">Document (PDF, DOC)</label>
                    <input type="file" wire:model="documents" accept=".pdf,.doc,.docx"
                        class="form-control @error('documents') is-invalid @enderror">
                    @error('documents')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Contenu --}}
                <div class="mb-3">
                    <label class="form-label">Contenu (facultatif)</label>
                    <textarea wire:model="content" rows="6" class="form-control @error('content') is-invalid @enderror"></textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Bouton --}}
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
