@extends('layouts.front.template_front')
@php
    $title = 'Nous contacter :: ' . env('APP_NAME');
    $title2 = 'Nous contacter';
@endphp
@section('container')
    <div id="content" class="bg-light-grey">
        <div id="" class="lumo page-title bg-mask-secondary text-white"
            style="background-image: url(/build/images/devis/nous-contacter.jpeg);">
            <div class="container pb-md-4 pb-lg-5">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-xl-8">
                        <div class="page-title-text px-3 px-lg-5 text-center ">
                            <h1 class="section-title section-title--large lh-1">
                                {{ $title2 }}
                            </h1>
                        </div>
                    </div>
                </div><!-- .row -->
            </div><!-- .container -->
        </div><!-- .page-title -->

        <div class="section bg-light-grey pt-3 pt-sm-4 pt-md-0 zi-2">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="negative-margin-top dg-primary dg-b dg-e dg-sm">
                            <form method="post" novalidate="novalidate">
                                <div class="bg-white p-3 p-md-4 p-lg-5">
                                    <div class="d-flex justify-content-lg-center text-lg-center pb-5">
                                        <p class="col-md-10 col-lg-8 col-xl-6">Merci de renseigner les informations
                                            ci-dessous afin qu'un conseiller vous recontacte dans les meilleurs délais.</p>
                                    </div>
                                    <div class="row g-4 mb-4">
                                        <div class="col-lg-6">
                                            <div class="mb-3"><label for="devis_contact_lead_firstname"
                                                    class="form-label required">Prénom</label><span
                                                    class="text-primary">*</span><input type="text"
                                                    id="devis_contact_lead_firstname" name="devis_contact[lead][firstname]"
                                                    required="required" autocomplete="LCF" pattern="[A-Za-zÀ-ÿ \-]{1,255}"
                                                    maxlength="55" placeholder="Votre prénom" class="form-control"></div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3"><label for="devis_contact_lead_lastname"
                                                    class="form-label required">Nom</label><span
                                                    class="text-primary">*</span><input type="text"
                                                    id="devis_contact_lead_lastname" name="devis_contact[lead][lastname]"
                                                    required="required" autocomplete="LCF" pattern="[A-Za-zÀ-ÿ \-]{1,255}"
                                                    maxlength="55" placeholder="Votre nom" class="form-control"></div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3"><label for="devis_contact_lead_email"
                                                    class="form-label required">Email</label><span
                                                    class="text-primary">*</span><input type="email"
                                                    id="devis_contact_lead_email" name="devis_contact[lead][email]"
                                                    required="required" autocomplete="LCF" maxlength="255"
                                                    placeholder="Votre e-mail" class="form-control"></div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3"><label for="devis_contact_lead_phone"
                                                    class="form-label required">Téléphone</label><span
                                                    class="text-primary">*</span>
                                                <input type="number" id="devis_contact_lead_phone"
                                                    name="devis_contact[lead][phone]" required="required" autocomplete="LCF"
                                                    pattern="[0-9]{10}" maxlength="10" placeholder="Votre téléphone"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3"><label for="devis_contact_subject"
                                                    class="form-label required">Objet</label><span
                                                    class="text-primary">*</span><input type="text"
                                                    id="devis_contact_subject" name="devis_contact[subject]"
                                                    required="required" placeholder="Objet de votre message"
                                                    class="form-control"></div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3"><label for="devis_contact_message"
                                                    class="form-label required">Message</label><span
                                                    class="text-primary">*</span>
                                                <textarea id="devis_contact_message" name="devis_contact[message]" required="required" placeholder="Votre message"
                                                    class="form-control"></textarea>
                                            </div>
                                        </div>


                                    </div><!-- .row -->
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button type="submit" class="btn btn-primary ms-auto">Envoyer ma
                                            demande</button>
                                    </div>
                                    <div class="pt-3 fs-8 text-medium-grey">
                                        <p class="text-center">* Champs obligatoires</p>
                                    </div>




                                </div>
                            </form>
                        </div>
                    </div>
                </div><!-- .row -->
            </div><!-- .container -->
        </div><!-- .section -->
    </div>
@endsection
