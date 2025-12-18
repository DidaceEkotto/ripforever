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
                                    <strong>{{ $funebres->total() }} Pompe(s) Funebre(s)</strong>
                                </div>
                            </div>
                        </div>

                        <!-- LISTE DES MORGUES -->
                        @forelse ($funebres as $funebre)
                            <?php
                            $user = \App\Models\User::find($funebre->user_id);
                            ?>
                            <div class="glm-list-item">
                                <div class="p-3 p-md-4 p-xl-5 mb-3 bg-white">
                                    <div class="row g-3 justify-content-between">

                                        <div class="col-md-6 col-xl-7">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($funebre->logo) }}" alt=""
                                                    class="img-responsive rounded" width="50" height="50"
                                                    style="margin-right:10px !important;">
                                                <h2 class="h4 text-uppercase fw-bold">{{ $funebre->nom }}</h2>
                                            </div>

                                            <div>{{ $user->ville }}</div>
                                            <div>{{ $funebre->adresse }}, <span class="text-uppercase">+237
                                                    {{ $funebre->telephone }}</span></div>
                                        </div>

                                        <div class="col-md-6 col-xl-5 text-center">
                                            <a href="{{ route('pompe.details', $funebre->slug) }}" wire:navigate
                                                class="btn w-100 mt-3 btn-primary">
                                                <i class="fal fa-phone me-2"></i> Plus de détails
                                            </a>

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
                @foreach ($funebres as $pompe_funebre)
                    @if ($pompe_funebre->latitude && $pompe_funebre->longitude)
                        L.marker([{{ $pompe_funebre->latitude }}, {{ $pompe_funebre->longitude }}])
                            .addTo(window.leafletMap)
                            .bindPopup(
                                "<b>{{ $pompe_funebre->nom }}</b><br>{{ $pompe_funebre->adresse }}<br>Tél: {{ $pompe_funebre->telephone }}"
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
