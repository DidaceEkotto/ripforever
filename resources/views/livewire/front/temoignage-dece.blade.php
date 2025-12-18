<div>

    <div class="container mt-6">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="negative-margin-top dg-primary dg-b dg-e dg-sm">

                    <div class="row justify-content-between align-items-end pb-3 pb-lg-4">
                        <div class="col-auto text-dark ">
                            <strong>{{ $this->temoignages->count() }} témoignages</strong>
                        </div>

                    </div>

                    @forelse ($this->temoignages as $temoignage)
                        <div class="bg-white  p-md-4 p-lg-5 mb-3" style="border: 1px solid #ccc">
                            <div class="testimony pb-4 border-bottom border-light-grey">
                                <blockquote class="text-medium-grey mb-0">
                                    {!! $temoignage->temoignage !!}
                                </blockquote>
                            </div>

                            <div
                                class="py-4 border-bottom border-light-grey d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="fw-bold fs-5 text-secondary">
                                        {{ $temoignage->nom . ' ' . $temoignage->prenom }}
                                    </span> <br>

                                    <span class="d-block fs-8 text-medium-grey mb-2">
                                        Publié {{ date('d/m/Y H:i', strtotime($temoignage->created_at)) }},
                                        {{ $temoignage->pays }}
                                    </span>


                                </div>

                            </div>


                        </div>
                    @empty
                        <p>Pas de témoignage pour le moment</p>
                    @endforelse


                    <form wire:submit.prevent='addTemoignage'>
                        <div class="row">

                            <div class="col-md-6 col-lg-6">
                                <label for="nom">Votre nom<sup style="color: red !important;">*</sup></label>
                                <input type="text" id="nom" class="form-control" wire:model='nom'
                                    placeholder="Votre nom">
                                @error('nom')
                                    <span style="color: red !important;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 col-lg-6">
                                <label for="prenom">Votre prenom</label>
                                <input type="text" id="prenom" class="form-control" wire:model='prenom'
                                    placeholder="Votre prenom">
                                @error('prenom')
                                    <span style="color: red !important;">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                        <div class="row mt-4">
                            <div class="col-md-12 col-lg-12">
                                <label for="pays">Votre pays<sup style="color: red !important;">*</sup></label>
                                @php
                                    $json = file_get_contents(public_path('data/all_countries.json'));
                                    $pays = json_decode($json, true)['all_countries'];
                                @endphp

                                <select id="pays" class="form-control js-example-basic-single" wire:model='pays'>
                                    <option value="">-- Sélectionner un pays --</option>
                                    @foreach ($pays as $p)
                                        <option value="{{ $p }}">{{ $p }}</option>
                                    @endforeach
                                </select>
                                @error('pays')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-12 col-lg-12">
                                <label for="temoignage">Temoignage</label>
                                <textarea class="form-control" wire:model='temoignage' id="temoignage"
                                    style="resize: none !important;width:100% !important;height:250px !important;"></textarea>
                                @error('temoignage')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-4"></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" wire:target="addTemoignage" class="btn btn-primary ms-auto">
                                <span wire:loading.remove wire:target="addTemoignage">Publier le témoignage</span>
                                <span wire:loading wire:target="addTemoignage">
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                    Publication en cours...
                                </span>
                            </button>

                        </div>
                        <div class="mt-4"></div>
                        <div class="mt-4"></div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
