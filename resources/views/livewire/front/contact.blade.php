<div>

    <section id="contact" class="bg-light py-5" data-aos="fade-up">
        <div class="container">
            <h2 class="text-center mb-4">Contactez-nous</h2>
            <p class="text-center mb-5">Une question ? Une suggestion ? Remplissez le formulaire ci-dessous.</p>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form id="contact-form" wire:submit.prevent='sendContact'>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" wire:model='nom' class="form-control" id="nom"
                                    placeholder="Votre nom">
                                @error('nom')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="prenom" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="prenom" wire:model='prenom'
                                    placeholder="Votre prénom">
                                @error('prenom')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" wire:model='email'
                                placeholder="Votre adresse email">
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="objet" class="form-label">Objet</label>
                            <input type="text" class="form-control" id="objet"
                                placeholder="Sujet de votre message"wire:model="objet">
                            @error('objet')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" wire:model='message' rows="5" placeholder="Votre message..."></textarea>
                            @error('message')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-block text-center">
                            <button type="submit" class="btn btn-primary px-5"> Envoyer votre message </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

</div>
