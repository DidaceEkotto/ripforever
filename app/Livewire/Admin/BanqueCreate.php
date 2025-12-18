<?php

namespace App\Livewire\Admin;
use Image;
use App\Models\Country;
use Livewire\Component;
use App\Models\BankData;
use App\Models\Organisme;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class BanqueCreate extends Component
{
    use WithFileUploads;

    public $page;
    public $organisme_id, $countrie_id, $name, $description, $logo_url, $digital_index,$slug;
    public array $account_types = [];
    public $link_website,$link_google_play,$link_app_store;
    public array $products = [
        [
            'name' => '',
            'description' => '',
            'features' => [],
        ],
    ];

    public $opening_fees, $monthly_fees, $interest_rate, $has_mobile_app, $has_bank_card, $has_mobile_payment;
    public $national_transaction_fees, $international_transaction_fees, $atm_withdrawal_fees;
    public $mobile_apps = [
        'ios' => [
            'description' => '',
            'link' => ''
        ],
        'android' => [
            'description' => '',
            'link' => ''
        ]
    ];
    public $bank_to_wallet = [
        'description' => '',
        'features' => []
    ];
    public $key_information = [
        'headquarters' => '',
        'regionCoverage' => [],
        'branchesCount' => 0,
        'atmsCount' => 0,
        'bankType' => ''
    ];
    public $account_services = [
        'minimumDeposit' => 0,
        'internationalTransfersAvailable' => false
    ];
    public $digital_banking = [
        'internetBanking' => false,
        'internetBankingUrl' => '',
        'smsAlerts' => false,
        'apiIntegration' => false,
        'apiPartners' => []
    ];

    public function mount($page)
    {
        $this->page = $page;
    }

    public function addProduct()
    {
        $this->products[] = [
            'name' => '',
            'description' => '',
            'features' => [],
        ];
    }

    public function removeProduct($index)
    {
        unset($this->products[$index]);
        $this->products = array_values($this->products);
    }

    public function addFeature($productIndex)
    {
        $this->products[$productIndex]['features'][] = '';
    }

    public function removeFeature($productIndex, $featureIndex)
    {
        unset($this->products[$productIndex]['features'][$featureIndex]);
        $this->products[$productIndex]['features'] = array_values($this->products[$productIndex]['features']);
    }

    public function addBankToWalletFeature()
    {
        $this->bank_to_wallet['features'][] = '';
    }

    public function removeBankToWalletFeature($index)
    {
        unset($this->bank_to_wallet['features'][$index]);
        $this->bank_to_wallet['features'] = array_values($this->bank_to_wallet['features']);
    }

    public function addRegionCoverage()
    {
        $this->key_information['regionCoverage'][] = '';
    }

    public function removeRegionCoverage($index)
    {
        unset($this->key_information['regionCoverage'][$index]);
        $this->key_information['regionCoverage'] = array_values($this->key_information['regionCoverage']);
    }

    public function addApiPartner()
    {
        $this->digital_banking['apiPartners'][] = '';
    }

    public function removeApiPartner($index)
    {
        unset($this->digital_banking['apiPartners'][$index]);
        $this->digital_banking['apiPartners'] = array_values($this->digital_banking['apiPartners']);
    }

    public function storeBank()
    {
        $this->validate([
            "organisme_id" => "required",
            "countrie_id" => "required",
            "name" => "required|min:2|unique:bank_data,name",
            "description" => "required|min:10|unique:bank_data,description",
            "logo_url" => "required|mimes:jpeg,jpg,webp,png|max:6999",
            "digital_index" => "required|numeric|unique:bank_data,digital_index",
            "account_types" => "required|array|min:1",
            "account_types.*" => "string|in:Épargne,Courant,Premium",
            "opening_fees" => "required|min:4",
            "monthly_fees" => "required|min:4",
            "interest_rate" => "required",
            'products' => ['required', 'array', 'min:1'],
            'products.*.name' => ['required', 'string', 'min:3'],
            'products.*.description' => ['required', 'string', 'min:10'],
            'products.*.features' => ['required', 'array', 'min:1'],
            'products.*.features.*' => ['required', 'string', 'min:3'],
            // "has_mobile_app" => "required|boolean",
            // "has_bank_card" => "required|boolean",
            // "has_mobile_payment" => "required|boolean",
            "national_transaction_fees" => "required|numeric|min:0",
            "international_transaction_fees" => "required|numeric|min:0",
            "atm_withdrawal_fees" => "required|numeric|min:0",

            // mobileApps
            // 'mobile_apps.ios.description' => 'required_if:has_mobile_app,true|string|min:10',
            // 'mobile_apps.ios.link' => 'required_if:has_mobile_app,true|nullable|url',
            // 'mobile_apps.android.description' => 'required_if:has_mobile_app,true|string|min:10',
            // 'mobile_apps.android.link' => 'required_if:has_mobile_app,true|nullable|url',

            // bankToWallet
            'bank_to_wallet.description' => 'required_if:has_mobile_payment,true|string|min:10',
            'bank_to_wallet.features' => 'required_if:has_mobile_payment,true|array|min:1',
            'bank_to_wallet.features.*' => 'required_if:has_mobile_payment,true|string|min:3',

            // keyInformation
            'key_information.headquarters' => 'required|string|min:3',
            'key_information.regionCoverage' => 'required|array|min:1',
            'key_information.regionCoverage.*' => 'required|string|min:2',
            'key_information.branchesCount' => 'required|integer|min:0',
            'key_information.atmsCount' => 'required|integer|min:0',
            'key_information.bankType' => 'required|string|min:3',

            // accountServices
            // 'account_services.minimumDeposit' => 'required|numeric|min:0',
            // 'account_services.internationalTransfersAvailable' => 'required|boolean',

            // digitalBanking
            'digital_banking.internetBanking' => 'required|boolean',
            'digital_banking.internetBankingUrl' => 'nullable|url',
            'digital_banking.smsAlerts' => 'required|boolean',
            'digital_banking.apiIntegration' => 'required|boolean',
            'digital_banking.apiPartners' => 'nullable|array',
            'digital_banking.apiPartners.*' => 'string|min:2',

            'link_website' => "nullable|url|",
            'link_google_play' => "nullable|url|",
            'link_app_store' => "nullable|url|",
        ],[
            'link_website.url'=> "Lien du site est incorrect",
            'link_google_play.url'=> "Lien du google play est incorrect",
            'link_app_store.url'=> "Lien de l'appStore est incorrect",
            "organisme_id.required"=>"Choisir une organisation",
            "countrie_id.required"=>"Choisir un pays",
            "name.required"=>"Nom de la banque",
            "name.min"=>"Deux caractères minimum",
            "name.unique"=>"Cette banque existe déjà",
            "description.required"=>"Une description",
            "description.min"=>"Dix caractères minimum",
            "description.unique"=>"Cette description existe déjà",
            "logo_url.required"=>"Logo obligatoire",
            "logo_url.mimes"=>"Le logo doit être au format jpeg,jpeg,webp ou png",
            "logo_url.max"=>"Le logo trop lourd 6MO (Mega maximum",
            "digital_index.required"=>"Donner un index digital",
            "digital_index.numeric"=>"L'index digital doit être un nombre",
            "digital_index.unique"=>"L'index digital existe déjà",
            'account_types.required' => 'Sélectionner au moins un type de compte.',
            'account_types.array' => 'Le format des compte sélectionnés est invalide.',
            'account_types.min' => 'Sélectionner au moins un type de compte.',
            'account_types.*.in' => "Un des compte sélectionnés n’est pas valide.",
            "opening_fees.required"=>"Frais d'ouverture obligatoire",
            "opening_fees.min"=>"4 chiffres minimum",
            "monthly_fees.required"=>"Frais mensuels obligatoire",
            "monthly_fees.min"=>"4 chiffres minimum",
            "interest_rate.required"=>"Taux d'intérêt obligatoire",

            'products.required' => 'Vous devez fournir au moins un produit.',
            'products.*.name.required' => 'Le nom du produit est requis.',
            'products.*.name.min' => 'Le nom du produit doit contenir au moins :min caractères.',
            'products.*.description.required' => 'La description du produit est requise.',
            'products.*.description.min' => 'La description doit contenir au moins :min caractères.',
            'products.*.features.required' => 'Chaque produit doit avoir au moins une fonctionnalité.',
            'products.*.features.*.required' => 'Chaque fonctionnalité est requise.',
            'products.*.features.*.min' => 'Chaque fonctionnalité doit contenir au moins :min caractères.',
            'has_mobile_app.required'=>"A t'il une application mobile ?",
            'has_bank_card.required'=>"A t'il des cartes bancaires",
            'has_mobile_payment.required'=>"Accepe t'il des paiements mobiles",
            "national_transaction_fees.required"=>"Frais de transaction nationaux obligatoire",
            "national_transaction_fees.numeric"=>"Des nombres chiffre obligatoire",
            "national_transaction_fees.min"=>"Trois chiffre obligatoire",

            "international_transaction_fees.required"=>"Frais de transaction internationaux obligatoire",
            "international_transaction_fees.numeric"=>"Des nombres chiffre obligatoire",
            "international_transaction_fees.min"=>"Trois chiffre obligatoire",

            "atm_withdrawal_fees.required"=>"Frais de retrait au guichet automatique obligatoire",
            "atm_withdrawal_fees.numeric"=>"Des nombres chiffre obligatoire",
            "atm_withdrawal_fees.min"=>"Trois chiffre obligatoire",

            // mobileApps
            'mobile_apps.ios.description.required' => 'La description iOS est requise.',
            'mobile_apps.ios.link.required' => "Le lien de l’application iOS est requis.",
            'mobile_apps.ios.link.url' => 'Le lien iOS doit être une URL valide.',
            'mobile_apps.android.description.required' => 'La description Android est requise.',
            'mobile_apps.android.link.required' => "Le lien de l’application Android est requis.",
            'mobile_apps.android.link.url' => 'Le lien Android doit être une URL valide.',

            // bankToWallet
            'bank_to_wallet.description.required' => 'La description du service banque vers portefeuille est requise.',
            'bank_to_wallet.features.required' => 'Au moins une fonctionnalité pour le portefeuille est requise.',
            'bank_to_wallet.features.*.required' => 'Chaque fonctionnalité doit être renseignée.',

            // keyInformation
            'key_information.headquarters.required' => 'Le siège social est requis.',
            'key_information.regionCoverage.required' => 'La couverture régionale est requise.',
            'key_information.regionCoverage.*.required' => 'Chaque zone géographique est requise.',
            'key_information.branchesCount.required' => "Le nombre d’agences est requis.",
            'key_information.atmsCount.required' => 'Le nombre de distributeurs est requis.',
            'key_information.bankType.required' => 'Le type de banque est requis.',

            // accountServices
            'account_services.minimumDeposit.required' => 'Le dépôt minimum est requis.',
            'account_services.internationalTransfersAvailable.required' => 'Indiquez si les transferts internationaux sont disponibles.',

            // digitalBanking
            'digital_banking.internetBanking.required' => 'Précisez si la banque offre un service internet.',
            'digital_banking.internetBankingUrl.url' => "L’URL de la banque en ligne doit être valide.",
            'digital_banking.smsAlerts.required' => 'Précisez si les alertes SMS sont disponibles.',
            'digital_banking.apiIntegration.required' => "Indiquez si l’API est disponible.",
            'digital_banking.apiPartners.*.min' => 'Chaque partenaire API doit contenir au moins :min caractères.',
        ]);

    // Traitement du logo
    if ($this->logo_url) {
        $imageName = time().'-pays-'.Auth::guard('admin')->user()->id.'.'.$this->logo_url->getClientOriginalExtension();
        $logo_resize = Image::make($this->logo_url->getRealPath());
        $logo_resize->save('storage/front/assets/imgs/'.$imageName);
        $validated['logo_url'] = 'storage/front/assets/imgs/'.$imageName;
    }

    $jsonFields = [
        'account_types',
        'products',
        'mobile_apps',
        'bank_to_wallet',
        'key_information',
        'account_services',
        'digital_banking'
    ];

    foreach ($jsonFields as $field) {
        $validated[$field] = json_encode($this->$field);
    }

    // Création de la banque
    $bank = new BankData();
    $bank->admin_id = Auth::guard('admin')->user()->id;
    $bank->organisme_id = $this->organisme_id;
    $bank->countrie_id = $this->countrie_id;
    $bank->name = $this->name;
    $bank->slug = Str::slug($this->name);
    $bank->description = $this->description;
    $bank->logo_url = $validated['logo_url'];
    $bank->digital_index = $this->digital_index;
    $bank->account_types = $validated['account_types'];
    $bank->opening_fees = $this->opening_fees;
    $bank->monthly_fees = $this->monthly_fees;
    $bank->interest_rate = $this->interest_rate;
    // $bank->has_mobile_app = $this->has_mobile_app;
    // $bank->has_bank_card = $this->has_bank_card;
    $bank->has_mobile_payment = $this->has_mobile_payment;
    $bank->national_transaction_fees = $this->national_transaction_fees;
    $bank->international_transaction_fees = $this->international_transaction_fees;
    $bank->atm_withdrawal_fees = $this->atm_withdrawal_fees;
    $bank->products = $validated['products'];
    $bank->mobile_apps = $validated['mobile_apps'];
    $bank->bank_to_wallet = $validated['bank_to_wallet'];
    $bank->key_information = $validated['key_information'];
    $bank->account_services = $validated['account_services'];
    $bank->digital_banking = $validated['digital_banking'];
    $bank->link_website = $this->link_website;
    $bank->link_google_play = $this->link_google_play;
    $bank->link_app_store = $this->link_app_store;
    if($bank->link_google_play != null || $bank->link_app_store != null)
    {
        $bank->has_mobile_app = true;
        $bank->has_bank_card = true;
    }
    $bank->status = "1";
    $bank->save();


    // $bank = BankData::create([
    //     'admin_id'=>Auth::guard('admin')->user()->id,
    //     'organisme_id' => $this->organisme_id,
    //     'countrie_id' => $this->countrie_id,
    //     'name' => $this->name,
    //     'slug' => Str::slug($this->name),
    //     'description' => $this->description,
    //     'logo_url' => $validated['logo_url'],
    //     'digital_index' => $this->digital_index,
    //     'account_types' => $validated['account_types'],
    //     'opening_fees' => $this->opening_fees,
    //     'monthly_fees' => $this->monthly_fees,
    //     'interest_rate' => $this->interest_rate,
    //     'has_mobile_app' => $this->has_mobile_app,
    //     'has_bank_card' => $this->has_bank_card,
    //     'has_mobile_payment' => $this->has_mobile_payment,
    //     'national_transaction_fees' => $this->national_transaction_fees,
    //     'international_transaction_fees' => $this->international_transaction_fees,
    //     'atm_withdrawal_fees' => $this->atm_withdrawal_fees,
    //     'products' => $validated['products'],
    //     'mobile_apps' => $validated['mobile_apps'],
    //     'bank_to_wallet' => $validated['bank_to_wallet'],
    //     'key_information' => $validated['key_information'],
    //     'account_services' => $validated['account_services'],
    //     'digital_banking' => $validated['digital_banking'],
    //     'link_website'=> $this->link_website,
    //     'link_google_play'=> $this->link_google_play,
    //     'link_app_store'=> $this->link_app_store,
    //     'status'=>"1"
    // ]);



    session()->flash('success', 'Banque créée avec succès');
    return redirect()->route('admin.banque.index');
    }
    public function render()
    {
        $organismes = Organisme::where('status','1')->get();
        $countries = Country::where('status','1')->get();
        return view('livewire.admin.banque-create',compact('organismes','countries'));
    }
}
