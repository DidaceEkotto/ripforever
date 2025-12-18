<div>
    <div class="bg-light-grey py-3 py-md-4">
        <div id="geoloc-app" class="bg-light-grey position-relative">
            <div class="glm-map-container">
                <div class="row g-0 h-100">

                    <!-- LISTE -->
                    <div id="glm-list-container" class="col-lg-6 h-100 overflow-auto pt-0 px-3 pb-3 px-xxl-4 pb-xxl-4">

                        <div class="mb-3">
                            <div class="row mb-4">

                                <!-- FILTRE VILLE -->
                                <div class="col-md-6">
                                    <label class="fw-bold">Ville :</label>
                                    @php
                                        $json = file_get_contents(public_path('data/villes_cameroun.json'));
                                        $villes = json_decode($json, true)['villes_cameroun'];
                                    @endphp
                                    <select wire:model.live.debounce.500ms="ville" class="form-control">
                                        <option value="">-- Choisir une ville --</option>
                                        @foreach ($villes as $v)
                                            <option value="{{ $v }}">{{ $v }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- FILTRE RECHERCHE -->
                                <div class="col-md-6">
                                    <label class="fw-bold">Recherche :</label>
                                    <div class="position-relative">
                                        <input type="text" wire:model.live.debounce.500ms="search"
                                            class="form-control" placeholder="Nom de la morgue">

                                        @if ($search)
                                            <button wire:click="resetFilters"
                                                class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Bouton reset -->
                            @if ($ville || $search)
                                <div class="mb-3">
                                    <button wire:click="resetFilters" class="btn btn-outline-danger btn-sm">
                                        Réinitialiser les filtres
                                    </button>
                                </div>
                            @endif

                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                <div class="me-3">
                                    <strong>{{ $morgues->total() }} Morgue(s)</strong>
                                </div>
                            </div>
                        </div>

                        <!-- LISTE DES MORGUES -->
                        @forelse ($morgues as $morgue)
                            <div class="glm-list-item">
                                <div class="p-3 p-md-4 p-xl-5 mb-3 bg-white">
                                    <div class="row g-3 justify-content-between">

                                        <div class="col-md-6 col-xl-7">
                                            <h2 class="h4 text-uppercase fw-bold">{{ $morgue->nom }}</h2>
                                            <div>{{ $morgue->ville }}</div>
                                            <div>{{ $morgue->adresse }}, <span class="text-uppercase">+237
                                                    {{ $morgue->telephone }}</span></div>
                                        </div>

                                        <div class="col-md-6 col-xl-5 text-center">
                                            <a href="javascript:void(0);" class="btn w-100 mt-3 btn-primary">
                                                <i class="fal fa-phone me-2"></i> Plus de détails
                                            </a>
                                            <span class="fs-8 text-medium-grey">24/24 7/7</span>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>Pas de morgue pour le moment</p>
                        @endforelse

                    </div>

                    <!-- CARTE -->
                    <div class="col-lg-6 h-100">
                        <div id="map" style="height: 600px; width: 100%;"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT LEAFLET -->
    <script>
        document.addEventListener("livewire:load", () => {

            function initMap() {

                // Empêche plusieurs cartes d'être créées
                if (window.leafletMap) {
                    window.leafletMap.remove();
                }

                const center = [3.8480, 11.5021]; // Yaoundé
                window.leafletMap = L.map('map').setView(center, 12);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(window.leafletMap);

                // Marqueurs
                @foreach ($morgues as $morgue)
                    @if ($morgue->latitude && $morgue->longitude)
                        L.marker([{{ $morgue->latitude }}, {{ $morgue->longitude }}])
                            .addTo(window.leafletMap)
                            .bindPopup(
                                "<b>{{ $morgue->nom }}</b><br>{{ $morgue->adresse }}<br>Tél: {{ $morgue->telephone }}"
                                );
                    @endif
                @endforeach
            }

            // Charger au premier rendu
            initMap();

            // Recharger à chaque mise à jour Livewire
            Livewire.hook('message.processed', () => {
                initMap();
            });

        });
    </script>
</div>
