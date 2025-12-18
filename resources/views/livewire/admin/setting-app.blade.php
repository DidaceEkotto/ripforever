<div>
    @if ($this->setting == null)
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Ajouter des paramètres</h3>
                </div>
                <div class="px-2 py-2">
                    @if (Session::get('success'))
                        <div class="alert alert-success">
                            {{ Session::get('success') }}
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    <form class="forms-sample" wire:submit.prevent='storeSetting' autocomplete="off">

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <label for="logo">Logo du site</label>
                                <input type="file" class="form-control" wire:model="logo" id="logo"
                                    accept=".jpg,.jpeg,.webp,.svg,.gif,.png">
                                {!! $errors->first('logo', '<span style="color: red !important;">:message</span>') !!}
                                @if ($logo)
                                    <img src="{{ $logo->temporaryUrl() }}"
                                        style="width: 100% !important;height:85px !important;">
                                @endif
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <label for="seo_image">Image SEO</label>
                                <input type="file" class="form-control" wire:model="seo_image" id="seo_image"
                                    accept=".jpg,.jpeg,.webp,.png">
                                {!! $errors->first('seo_image', '<span style="color: red !important;">:message</span>') !!}
                                @if ($seo_image)
                                    <img src="{{ $seo_image->temporaryUrl() }}"
                                        style="width: 100% !important;height:85px !important;">
                                @endif
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="company_name">Nom de l'entreprise</label>
                                    <input type="text" class="form-control" placeholder="Nom de l'entreprise"
                                        wire:model="company_name" id="company_name">
                                    {!! $errors->first('company_name', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="bp">Boite postale (Facultatif)</label>
                                    <input type="number" class="form-control" placeholder="Boite postale (Facultatif)"
                                        wire:model="bp" id="bp">
                                    {!! $errors->first('bp', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="email">Adresse email</label>
                                    <input type="text" class="form-control" placeholder="Adresse email"
                                        wire:model="email" id="email">
                                    {!! $errors->first('email', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="secondary_email">Seconde adresse email (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Seconde adresse email (Facultatif)" wire:model="secondary_email"
                                        id="email_secondaire">
                                    {!! $errors->first('secondary_email', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="phone">Téléphone principal</label>
                                    <input type="number" class="form-control" placeholder="Téléphone principal"
                                        wire:model="phone" id="phone">
                                    {!! $errors->first('phone', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="secondary_phone">Téléphone secondaire (Facultatif)</label>
                                    <input type="number" class="form-control" placeholder="Téléphone secondaire"
                                        wire:model="secondary_phone" id="secondary_phone">
                                    {!! $errors->first('secondary_phone', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="city">Ville</label>
                                    <input type="text" class="form-control" placeholder="Ville" wire:model="city"
                                        id="city">
                                    {!! $errors->first('city', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="location">Localisation</label>
                                    <input type="text" class="form-control" placeholder="Localisation"
                                        wire:model="location" id="location">
                                    {!! $errors->first('location', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="facebook">Lien page facebook (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Lien de votre page facebook" wire:model="facebook"
                                        id="facebook">
                                    {!! $errors->first('facebook', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="tiktok">Lien page tiktok (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Lien de votre page tiktok (Facultatif)" wire:model="tiktok"
                                        id="tiktok">
                                    {!! $errors->first('tiktok', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="instagram">Lien page instagram (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Lien de votre page instagram" wire:model="instagram"
                                        id="instagram">
                                    {!! $errors->first('instagram', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="youtube">Lien page youtube (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Lien de votre page youtube (Facultatif)" wire:model="youtube"
                                        id="youtube">
                                    {!! $errors->first('youtube', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="google_play_link">Lien vers Google play (Facultatif)</label>
                                    <input type="text" class="form-control" placeholder="Lien vers Google play"
                                        wire:model="google_play_link" id="google_play_link">
                                    {!! $errors->first('google_play_link', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="app_store_link">Lien vers l'AppStore (Facultatif)</label>
                                    <input type="text" class="form-control" placeholder="Lien vers l'AppStore"
                                        wire:model="app_store_link" id="app_store_link">
                                    {!! $errors->first('app_store_link', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="is_online">Le site est-il en ligne ? </label>
                                    <select class="form-control" wire:model="is_online">
                                        <option>Choisir une option</option>
                                        <option value="non">Non</option>
                                        <option value="oui">Oui</option>
                                    </select>
                                    {!! $errors->first('is_online', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="is_maintenance">Mettre l'app en maintenance ? </label>
                                    <select class="form-control" wire:model="is_maintenance">
                                        <option>Choisir une option</option>
                                        <option value="non">Non</option>
                                        <option value="oui">Oui</option>
                                    </select>
                                    {!! $errors->first('is_maintenance', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label for="keywords">Mots clées du site</label>
                            <input type="text" class="form-control" wire:model="keywords" id="keywords"
                                placeholder="Mots clées du site">
                            {!! $errors->first('keywords', '<span style="color: red !important;">:message</span>') !!}
                        </div>



                        <div class="form-group mb-3">
                            <label for="">Courte description</label>
                            <textarea class="form-control" wire:model="description" id="" placeholder="Courte description"
                                style="width: 100% !important;height:200px !important;resize:none !important;"></textarea>
                            {!! $errors->first('description', '<span style="color: red !important;">:message</span>') !!}
                        </div>

                        <button type="submit" class="btn btn-primary mr-2">Enregistrer les paramettres</button>

                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h3>Modifier les paramètres</h3>
                </div>
                <div class="px-2 py-2">
                    @if (Session::get('success'))
                        <div class="alert alert-success">
                            {{ Session::get('success') }}
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    <form class="forms-sample" wire:submit.prevent='updateSetting' autocomplete="off">

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <label for="new_logo">Logo du site</label>
                                <input type="file" class="form-control" wire:model="new_logo" id="new_logo"
                                    accept=".jpg,.jpeg,.webp,.svg,.gif,.png">
                                {!! $errors->first('new_logo', '<span style="color: red !important;">:message</span>') !!}
                                @if ($new_logo)
                                    <img src="{{ $new_logo->temporaryUrl() }}"
                                        style="width: 100% !important;height:85px !important;">
                                @endif
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <label for="new_seo_image">Image SEO</label>
                                <input type="file" class="form-control" wire:model="new_seo_image"
                                    id="new_seo_image" accept=".jpg,.jpeg,.webp,.svg,.gif,.png">
                                {!! $errors->first('new_seo_image', '<span style="color: red !important;">:message</span>') !!}
                                @if ($new_seo_image)
                                    <img src="{{ $new_seo_image->temporaryUrl() }}"
                                        style="width: 100% !important;height:85px !important;">
                                @endif
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="company_name">Nom de l'entreprise</label>
                                    <input type="text" class="form-control" placeholder="Nom de l'entreprise"
                                        wire:model="company_name" id="company_name">
                                    {!! $errors->first('company_name', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="bp">Boite postale (Facultatif)</label>
                                    <input type="number" class="form-control"
                                        placeholder="Boite postale (Facultatif)" wire:model="bp" id="bp">
                                    {!! $errors->first('bp', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="email">Adresse email</label>
                                    <input type="text" class="form-control" placeholder="Adresse email"
                                        wire:model="email" id="email">
                                    {!! $errors->first('email', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="secondary_email">Seconde adresse email (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Seconde adresse email (Facultatif)" wire:model="secondary_email"
                                        id="email_secondaire">
                                    {!! $errors->first('secondary_email', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="phone">Téléphone principal</label>
                                    <input type="number" class="form-control" placeholder="Téléphone principal"
                                        wire:model="phone" id="phone">
                                    {!! $errors->first('phone', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="secondary_phone">Téléphone secondaire (Facultatif)</label>
                                    <input type="number" class="form-control" placeholder="Téléphone secondaire"
                                        wire:model="secondary_phone" id="secondary_phone">
                                    {!! $errors->first('secondary_phone', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="city">Ville</label>
                                    <input type="text" class="form-control" placeholder="Ville" wire:model="city"
                                        id="city">
                                    {!! $errors->first('city', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="location">Localisation</label>
                                    <input type="text" class="form-control" placeholder="Localisation"
                                        wire:model="location" id="location">
                                    {!! $errors->first('location', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="facebook">Lien page facebook (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Lien de votre page facebook" wire:model="facebook"
                                        id="facebook">
                                    {!! $errors->first('facebook', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="tiktok">Lien page tiktok (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Lien de votre page tiktok (Facultatif)" wire:model="tiktok"
                                        id="tiktok">
                                    {!! $errors->first('tiktok', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="instagram">Lien page instagram (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Lien de votre page instagram" wire:model="instagram"
                                        id="instagram">
                                    {!! $errors->first('instagram', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="youtube">Lien page youtube (Facultatif)</label>
                                    <input type="text" class="form-control"
                                        placeholder="Lien de votre page youtube (Facultatif)" wire:model="youtube"
                                        id="youtube">
                                    {!! $errors->first('youtube', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="google_play_link">Lien vers Google play (Facultatif)</label>
                                    <input type="text" class="form-control" placeholder="Lien vers Google play"
                                        wire:model="google_play_link" id="google_play_link">
                                    {!! $errors->first('google_play_link', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="app_store_link">Lien vers l'AppStore (Facultatif)</label>
                                    <input type="text" class="form-control" placeholder="Lien vers l'AppStore"
                                        wire:model="app_store_link" id="app_store_link">
                                    {!! $errors->first('app_store_link', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="is_online">Le site est-il en ligne ? </label>
                                    <select class="form-control" wire:model="is_online">
                                        <option>Choisir une option</option>
                                        <option value="non">Non</option>
                                        <option value="oui">Oui</option>
                                    </select>
                                    {!! $errors->first('is_online', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <label for="is_maintenance">Mettre l'app en maintenance ? </label>
                                    <select class="form-control" wire:model="is_maintenance">
                                        <option>Choisir une option</option>
                                        <option value="non">Non</option>
                                        <option value="oui">Oui</option>
                                    </select>
                                    {!! $errors->first('is_maintenance', '<span style="color: red !important;">:message</span>') !!}
                                </div>
                            </div>
                        </div>


                        <div class="form-group mb-2">
                            <label for="keywords">Mots clées du site</label>
                            <input type="text" class="form-control" wire:model="keywords" id="keywords"
                                placeholder="Mots clées du site">
                            {!! $errors->first('keywords', '<span style="color: red !important;">:message</span>') !!}
                        </div>



                        <div class="form-group mb-3">
                            <label for="">Courte description</label>
                            <textarea class="form-control" wire:model="description" id="" placeholder="Courte description"
                                style="width: 100% !important;height:200px !important;resize:none !important;"></textarea>
                            {!! $errors->first('description', '<span style="color: red !important;">:message</span>') !!}
                        </div>
                        <button type="submit" class="btn btn-primary mr-2">Modifier les paramètres</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5 mt-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-lg-6">
                            <label>Logo du site</label>
                            <img src="{{ asset($this->logo) }}">
                        </div>
                        <div class="col-md-6 col-lg-6">
                            <label>Image S.E.0 (Pour le référencement)</label>
                            <img src="{{ asset($this->seo_image) }}"
                                style="width: 100% !important;height:200px !important;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif


</div>
