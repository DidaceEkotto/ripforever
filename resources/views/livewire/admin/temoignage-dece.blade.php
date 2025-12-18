<div>

    <div class="container mt-6">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="negative-margin-top dg-primary dg-b dg-e dg-sm">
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
                            <button type="submit" class="btn btn-primary ms-auto">Publier le témoignage</button>
                        </div>
                        <div class="mt-4"></div>
                        <div class="mt-4"></div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
