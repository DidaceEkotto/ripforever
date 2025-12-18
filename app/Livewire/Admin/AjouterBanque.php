<?php

namespace App\Livewire\Admin;

use Image;
use App\Models\BanqueDonnee;
use App\Models\Country;
use Livewire\Component;
use App\Models\Organisme;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AjouterBanque extends Component
{
    use WithFileUploads;

    // Propriétés du formulaire
    public $page;
    public $bank_id;
    public $organisme_id;
    public $countrie_id;
    public $digital_index;
    public $name;
    public $logo;
    public $frais_ouverture;
    public $frais_mensuel;
    public $deposite_minimum;
    public $ouverture_ligne_physique;
    public $basic_premium_ou_platinum;
    public $service_sms = false;
    public $service_internet_banking;
    public $service_decouvert;
    public $notification_sms = false;
    public $application_web = false;
    public $lien_site_internet;
    public $application_mobile = false;
    public $lien_google_play;
    public $lien_app_store;
    public $integration_api = false;
    public $mobile_money = false;
    public $service_mobile_money = [];
    public $visa_ou_mastercard;
    public $frais_de_fonctionnement;
    public $transfert_international;
    public $taux_interet_credit;
    public $frais_de_dossier;
    public $court_terme_auto_immobilier = [
        'court_terme' => false,
        'auto' => false,
        'immobilier' => false
    ];

    public $type_de_compte = [];
    public $depot_retrait_agence;
    public $retrait_gab;
    public $virement_bancaire;
    public $taux_interet_compte_epargne;
    public $frais_dossier;
    public $frais_annulation;
    public $duree_minimum;
    public $taux_interet_bon_de_caisse;
    public $frais_dossier_bon_de_caisse;
    public $description;
    public $cout_fonctionnement_du_compte;
    public $prix_transaction_national;

    // Options pour les selects
    public $typesCompte = ['Courant', 'Epargne', 'Premium','Platinum'];
    public $optionsLignePhysique = ['Oui', 'Non'];
    public $optionsPremium = ['Basic', 'Premium', 'Platinum'];
    public $servicesMobileMoney = ['Mtn momo', 'Orange money', 'Moov money', 'Wave'];
    public $optionsVisaMastercard = ['Visa', 'Mastercard', 'Les deux', 'Aucun'];
    public $optionsTransfertInternational = ['Oui', 'Non'];

    protected $rules = [
        'organisme_id' => 'required|exists:organismes,id',
        'countrie_id' => 'required|exists:countries,id',
        'name' => 'required|string|max:255',
        'logo' => 'required|image|max:2048',
        'type_de_compte' => 'required|array|min:1',
        'type_de_compte.*' => 'string',
        'deposite_minimum' => 'required|numeric',
        'ouverture_ligne_physique' => 'required|string',
        'visa_ou_mastercard' => 'required|string',
        'frais_de_fonctionnement' => 'required|numeric',
        'transfert_international' => 'required|string',
        'taux_interet_credit' => 'required|numeric',
        'frais_de_dossier' => 'required|numeric',
        'depot_retrait_agence' => 'required|numeric',
        'retrait_gab' => 'required|numeric',
        'virement_bancaire' => 'required|numeric',
        'taux_interet_compte_epargne' => 'required|numeric',
        'frais_dossier' => 'required|numeric',
        'frais_annulation' => 'required|numeric',
        'duree_minimum' => 'required|numeric',
        'taux_interet_bon_de_caisse' => 'required|numeric',
        'frais_dossier_bon_de_caisse' => 'required|numeric',
        'court_terme_auto_immobilier' => 'required|array',
        'court_terme_auto_immobilier.court_terme' => 'required_without_all:court_terme_auto_immobilier.auto,court_terme_auto_immobilier.immobilier|boolean',
        'court_terme_auto_immobilier.auto' => 'required_without_all:court_terme_auto_immobilier.court_terme,court_terme_auto_immobilier.immobilier|boolean',
        'court_terme_auto_immobilier.immobilier' => 'required_without_all:court_terme_auto_immobilier.court_terme,court_terme_auto_immobilier.auto|boolean',
        'description' => 'required|string',
        'service_decouvert' => 'required|in:oui,non',
        'service_mobile_money' => 'required_if:mobile_money,true|array|min:1',
        'service_mobile_money.*' => 'string',
        'cout_fonctionnement_du_compte' => 'required|numeric',
        'prix_transaction_national' => 'required_if:transfert_international,Oui,oui|numeric|nullable',
    ];

    protected $messages = [
        'type_de_compte.required' => 'Veuillez sélectionner au moins un type de compte',
        'court_terme_auto_immobilier.required' => 'Veuillez sélectionner au moins une option',
        'service_mobile_money.required_if' => 'Veuillez sélectionner au moins un service Mobile Money',
        'service_decouvert.required' => 'Veuillez sélectionner une option pour le service découvert',
        'prix_transaction_national.required_if' => 'Les frais de transaction international sont obligatoires quand le transfert international est activé',
    ];

    public function mount($page)
    {
        $this->page = $page;
    }

    public function updatedServiceSms($value)
    {
        if (!$value) {
            $this->notification_sms = false;
        }
    }

    public function updatedApplicationWeb($value)
    {
        if (!$value) {
            $this->lien_site_internet = null;
        }
    }

    public function updatedApplicationMobile($value)
    {
        if (!$value) {
            $this->lien_google_play = null;
            $this->lien_app_store = null;
        }
    }

    public function updatedMobileMoney($value)
    {
        if (!$value) {
            $this->service_mobile_money = [];
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);

        if ($propertyName === 'service_sms' && !$this->service_sms) {
            $this->notification_sms = false;
        }

        if ($propertyName === 'application_mobile' && !$this->application_mobile) {
            $this->lien_google_play = null;
            $this->lien_app_store = null;
        }

        if ($propertyName === 'application_web' && !$this->application_web) {
            $this->lien_site_internet = null;
        }
    }

    public function saveBank()
    {
        $this->validate();

        // Vérification des liens obligatoires
        if ($this->application_web && empty($this->lien_site_internet)) {
            throw ValidationException::withMessages([
                'lien_site_internet' => 'Le lien du site internet est obligatoire'
            ]);
        }

        if ($this->application_mobile && (empty($this->lien_google_play) || empty($this->lien_app_store))) {
            throw ValidationException::withMessages([
                'lien_google_play' => 'Les liens mobiles sont obligatoires',
                'lien_app_store' => 'Les liens mobiles sont obligatoires'
            ]);
        }

        // Traitement du logo
        $imageName = time().'-banque-'.Auth::guard('admin')->user()->id.'.'.$this->logo->getClientOriginalExtension();
        $logo_resize = Image::make($this->logo->getRealPath());
        $logo_resize->save('storage/front/assets/imgs/'.$imageName);
        $validated['logo'] = 'storage/front/assets/imgs/'.$imageName;

        // Création de la banque
        $bank = BanqueDonnee::create([
            'admin_id'=> Auth::guard('admin')->user()->id,
            'organisme_id' => $this->organisme_id,
            'countrie_id' => $this->countrie_id,
            'digital_index' => $this->digital_index,
            'identifiant' => Str::random(10),
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'logo' => $validated['logo'],
            'type_de_compte' =>  json_encode($this->type_de_compte),
            'prix_transaction_national' => $this->prix_transaction_national,
            'deposite_minimum' => $this->deposite_minimum,
            'ouverture_ligne_physique' => $this->ouverture_ligne_physique,
            'service_sms' => $this->service_sms,
            'service_internet_banking' => $this->service_internet_banking,
            'service_decouvert' => $this->service_decouvert,
            'notification_sms' => $this->notification_sms,
            'application_web' => $this->application_web,
            'lien_site_internet' => $this->lien_site_internet,
            'application_mobile' => $this->application_mobile,
            'lien_google_play' => $this->lien_google_play,
            'lien_app_store' => $this->lien_app_store,
            'integration_api' => $this->integration_api,
            'mobile_money' => $this->mobile_money,
            'service_mobile_money' => json_encode($this->service_mobile_money),
            'visa_ou_mastercard' => $this->visa_ou_mastercard,
            'frais_de_fonctionnement' => $this->frais_de_fonctionnement,
            'transfert_international' => $this->transfert_international,
            'taux_interet_credit' => $this->taux_interet_credit,
            'frais_de_dossier' => $this->frais_de_dossier,
            'court_terme_auto_immobilier' => json_encode($this->court_terme_auto_immobilier),
            'depot_retrait_agence' => $this->depot_retrait_agence,
            'retrait_gab' => $this->retrait_gab,
            'virement_bancaire' => $this->virement_bancaire,
            'taux_interet_compte_epargne' => $this->taux_interet_compte_epargne,
            'frais_dossier' => $this->frais_dossier,
            'frais_annulation' => $this->frais_annulation,
            'duree_minimum' => $this->duree_minimum,
            'taux_interet_bon_de_caisse' => $this->taux_interet_bon_de_caisse,
            'frais_dossier_bon_de_caisse' => $this->frais_dossier_bon_de_caisse,
            'description' => $this->description,
            'cout_fonctionnement_du_compte' => $this->cout_fonctionnement_du_compte,
            'status' => "1",
        ]);

        session()->flash('success', 'Banque créée avec succès');
        return redirect()->route('admin.banque.index');
    }

    public function render()
    {
        $organismes = Organisme::where('status', '1')->get();
        $countries = Country::where('status', '1')->get();

        return view('livewire.admin.ajouter-banque', compact('organismes', 'countries'));
    }
}
