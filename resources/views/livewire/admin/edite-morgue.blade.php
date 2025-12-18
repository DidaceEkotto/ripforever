<div class="container mt-4">

    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h2 class="mb-4">{{ $title }}</h2>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                    </div>
                    <div class="card-body">

                        <form wire:submit.prevent="edite">

                            <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nom de la morgue</label>
                                        <input type="text" wire:model="nom" class="form-control">
                                        @error('nom')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Image</label>
                                        <input type="file" wire:model="image_edite" class="form-control">
                                        @error('image_edite')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                        @if ($image_edite == null)
                                            <img src="{{ asset($this->logo) }}" class="mt-2" style="width:120px;">
                                        @else
                                            <img src="{{ $image_edite->temporaryUrl() }}" class="mt-2"
                                                style="width:120px;">
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="text" wire:model="telephone" class="form-control">
                                        @error('telephone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">Adresse</label>
                                        <input type="text" wire:model="adresse" class="form-control">
                                        @error('adresse')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="row">
            <div class="col-md-6 col-lg-6"></div>
            <div class="col-md-6 col-lg-6"></div>
        </div> --}}



                            <div class="mb-3" wire:ignore>
                                <label class="form-label">Ville</label>

                                @php
                                    $json = file_get_contents(public_path('data/villes_cameroun.json'));
                                    $villes = json_decode($json, true)['villes_cameroun'];
                                @endphp

                                <select id="select-ville" class="form-control js-example-basic-single"
                                    wire:model='ville'>
                                    <option value="">-- Sélectionner une ville --</option>
                                    @foreach ($villes as $v)
                                        <option value="{{ $v }}">{{ $v }}</option>
                                    @endforeach
                                </select>

                                @error('ville')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>





                            {{-- DESCRIPTION --}}
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea wire:model="description" class="form-control"
                                    style="width: 100% !important;height:200px !important;resize:none !important;"></textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Modifier la morgue
                            </button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:load', function() {

            // Initialisation de Select2 (mode SINGLE)
            $('#select-ville').select2();

            // Synchronisation vers Livewire
            $('#select-ville').on('change', function(e) {
                @this.set('ville', $(this).val());
            });

            // Ré-appliquer la valeur à chaque update Livewire
            Livewire.hook('message.processed', () => {
                $('#select-ville').val(@this.get('ville')).trigger('change.select2');
            });
        });
    </script>
@endpush
