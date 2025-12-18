<div>
    <div class="section bg-light-grey text-medium-grey">
        <div class="container">

            <div class="row g-5">
                <div class="col-md-6 col-lg-3">
                    <span class="h2 text-dark">🪦⚰️</span>
                </div>
            </div>

            <div class="row mb-4">

                <!-- FILTRE DATE -->
                <div class="col-md-6">
                    <div x-data x-init="flatpickr($refs.input, {
                        dateFormat: 'd-m-Y',
                        locale: 'fr',
                        defaultDate: @js($date),
                        onChange: function(selectedDates, dateStr) {
                            @this.set('date', dateStr);
                        }
                    })">

                        <label class="fw-bold">Date :</label>
                        <input x-ref="input" type="text" class="form-control" placeholder="jj-mm-aaaa">
                    </div>
                </div>

                <!-- FILTRE DE RECHERCHE -->
                <div class="col-md-6">
                    <label class="fw-bold">Recherche :</label>
                    <div class="position-relative">
                        <input type="text" wire:model.live.debounce.500ms="search" class="form-control"
                            placeholder="Nom ou prénom">

                        @if ($search)
                            <button wire:click="resetFilters"
                                class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2">
                                <i class="bi bi-x"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bouton reset global -->
            @if ($date || $search)
                <div class="mb-3">
                    <button wire:click="resetFilters" class="btn btn-outline-danger btn-sm">
                        Réinitialiser les filtres
                    </button>
                </div>
            @endif


            <div class="mb-3">
                <strong>{{ $deces->total() }} décès trouvés</strong>
            </div>

            @foreach ($deces as $dece)
                <a href="{{ route('deces.details', ['identifiant' => $dece->identifiant]) }}"
                    class="text-decoration-none">

                    <div class="bg-white p-3 p-md-4 p-lg-5 mb-3">

                        <div class="pb-4 border-bottom">
                            <img src="{{ asset($dece->photo) }}" width="100" height="100">
                        </div>

                        <div class="py-4 border-bottom d-flex justify-content-between">
                            <div>
                                <span class="fw-bold fs-5 text-secondary">
                                    {{ $dece->nom }} {{ $dece->prenom }}
                                </span>
                                <br>

                                <span class="d-block fs-8 text-medium-grey">
                                    Décédé le {{ date('d/m/Y', strtotime($dece->date_dece)) }} suite à
                                    {{ $dece->cause_deces }}
                                </span>
                            </div>
                        </div>

                        <span class="pt-2 d-flex justify-content-end fs-8 obflink">
                            Plus de détails ici.
                        </span>

                    </div>

                </a>
            @endforeach

            <!-- PAGINATION -->
            <div class="py-4">
                {{ $deces->links() }}
            </div>

        </div>
    </div>
</div>
