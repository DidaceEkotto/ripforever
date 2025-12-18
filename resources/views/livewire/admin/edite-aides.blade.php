<div>
    <div class="card">
        <div class="card-body">
            <form wire:submit.prevent="editeAide">

                {{-- Photo --}}
                <div class="row">
                    <div class="col-md-12">
                        <label for="image_edite">Ajouter une image</label>
                        <input type="file" wire:model='image_edite' class="form-control"
                            accept=".jpg,.png,.jpeg,.webp,.gif">
                        @error('image_edite')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        @if ($image_edite)
                            <div class="mt-2">
                                <img src="{{ $image_edite->temporaryUrl() }}" alt="Image Preview" class="mt-2"
                                    width="100" height="100">
                            </div>
                        @else
                            <div class="mt-2">
                                <img src="{{ asset($this->image) }}" alt="Image Preview" class="mt-2" width="100"
                                    height="100">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mb-3"></div>

                {{-- Nom & Prénom --}}
                <div class="row">
                    <div class="col-md-6">
                        <label>Titre</label>
                        <input type="text" wire:model='titre' class="form-control">
                        @error('titre')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label>Type</label>
                        <select wire:model='type' class="form-control">
                            <option value="">-- Selectionner --</option>
                            <option @selected($type == 'avant_le_decès') value="avant_le_decès">Avant le décès</option>
                            <option @selected($type == 'apres_le_decès') value="apres_le_decès">Après le décès</option>
                            <option @selected($type == 'la_succession') value="la_succession">La succession</option>
                        </select>
                        @error('type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3"></div>




                <div class="mb-3"></div>

                {{-- QUILLJS ÉDITEUR --}}
                <div class="mb-3" wire:ignore>
                    <label>Description</label>

                    <!-- Éditeur Quill -->
                    <div id="quill-editor" style="height: 200px;">{!! $content !!}</div>

                    <!-- Champ caché contenant le HTML -->
                    <input type="hidden" id="quill-content">

                    @error('content')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    Mettre à jour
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
