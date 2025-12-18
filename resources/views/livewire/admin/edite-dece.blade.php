<div>
    <div class="card">
        <div class="card-body">
            <form wire:submit.prevent="editeDece">

                {{-- Photo --}}
                <div class="row">
                    <div class="col-md-12">
                        <label for="photo_edite">Choisir une image</label>
                        <input type="file" wire:model='photo_edite' class="form-control" accept=".jpg,.png,.jpeg,.webp">
                        @error('photo_edite')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3"></div>

                {{-- Nom & Prénom --}}
                <div class="row">
                    <div class="col-md-6">
                        <label>Nom</label>
                        <input type="text" wire:model='nom' class="form-control">
                        @error('nom')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label>Prénom</label>
                        <input type="text" wire:model='prenom' class="form-control">
                        @error('prenom')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3"></div>

                {{-- Genre & Âge --}}
                <div class="row">
                    <div class="col-md-6">
                        <label>Genre</label>
                        <select wire:model='genre' class="form-control">
                            <option value="">Sélectionner</option>
                            <option value="Masculin">Masculin</option>
                            <option value="Féminin">Féminin</option>
                        </select>
                        @error('genre')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label>Âge</label>
                        <input type="text" wire:model='age' class="form-control">
                        @error('age')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3"></div>

                {{-- Dates --}}
                <div class="row">
                    <div class="col-md-6">
                        <label>Date de naissance</label>
                        <input type="date" wire:model='date_naissance' class="form-control">
                        @error('date_naissance')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label>Date de décès</label>
                        <input type="date" wire:model='date_dece' class="form-control">
                        @error('date_dece')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3"></div>

                {{-- Cause de décès --}}
                <div class="row">
                    <div class="col-12">
                        <label>Cause de décès</label>
                        <input type="text" wire:model='cause_deces' class="form-control">
                        @error('cause_deces')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3"></div>

                {{-- QUILLJS ÉDITEUR --}}
                <div class="mb-3" wire:ignore>
                    <label>Description / Biographie</label>

                    <!-- Éditeur Quill -->
                    <div id="quill-editor" style="height: 200px;">{!! $content !!}</div>

                    <!-- Champ caché contenant le HTML -->
                    <input type="hidden" id="quill-content">

                    @error('content')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    Modification
                </button>
            </form>

            @if (session()->has('message'))
                <div class="alert alert-success mt-3">
                    {{ session('message') }}
                </div>
            @endif
        </div>
    </div>

    {{-- QUILL CSS --}}


    {{-- QUILL SCRIPT --}}
    @push('scripts')
        <script>
            document.addEventListener('livewire:initialized', () => {

                // Initialisation de Quill
                var quill = new Quill('#quill-editor', {
                    theme: 'snow'
                });

                // Mise à jour quand l'utilisateur tape
                quill.on('text-change', function() {
                    const html = quill.root.innerHTML;
                    document.getElementById('quill-content').value = html;
                    @this.set('content', html);
                });

                // Mise à jour après validation Livewire
                Livewire.hook('morph.updated', () => {
                    const serverContent = @this.get('content');
                    if (serverContent && quill.root.innerHTML !== serverContent) {
                        quill.root.innerHTML = serverContent;
                    }
                });
            });
        </script>
    @endpush
</div>
