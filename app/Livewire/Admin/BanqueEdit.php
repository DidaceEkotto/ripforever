<?php


namespace App\Livewire\Admin;

use Image;
use App\Models\Country;
use Livewire\Component;
use App\Models\BankData;
use App\Models\Organisme;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class BanqueEdit extends Component
{
    use WithFileUploads;

    public $bank;
    public $banque;
    public $page;
    public $organisme_id, $countrie_id, $name, $description, $logo_url, $new_logo, $digital_index,$slug;
    public array $account_types = [];
    public array $products = [];
    public $opening_fees, $monthly_fees, $interest_rate, $has_mobile_app, $has_bank_card, $has_mobile_payment;
    public $national_transaction_fees, $international_transaction_fees, $atm_withdrawal_fees;
    public $mobile_apps = [];
    public $bank_to_wallet = [];
    public $key_information = [];
    public $account_services = [];
    public $digital_banking = [];
    public $link_website,$link_google_play,$link_app_store;

    public function mount($page, $banque)
    {
        $this->page = $page;
        $this->bank = $banque;
        // $this->bank = BankData::findOrFail($id);

            // Remplir les propriétés scalaires normalement
            $this->fill($this->bank->only([
                'organisme_id', 'countrie_id', 'name', 'description',
                'logo_url', 'digital_index', 'opening_fees', 'monthly_fees',
                'interest_rate', 'has_mobile_app', 'has_bank_card', 'has_mobile_payment',
                'national_transaction_fees', 'international_transaction_fees', 'atm_withdrawal_fees'
            ]));

            // Convertir les champs JSON en tableaux de manière sécurisée
            $this->account_types = $this->convertToArray($this->bank->account_types) ?: [];
            $this->products = $this->convertToArray($this->bank->products) ?: [['name' => '', 'description' => '', 'features' => []]];
            $this->mobile_apps = $this->convertToArray($this->bank->mobile_apps) ?: [
                'ios' => ['description' => '', 'link' => ''],
                'android' => ['description' => '', 'link' => '']
            ];
            $this->bank_to_wallet = $this->convertToArray($this->bank->bank_to_wallet) ?: ['description' => '', 'features' => []];
            $this->key_information = $this->convertToArray($this->bank->key_information) ?: [
                'headquarters' => '',
                'regionCoverage' => [],
                'branchesCount' => 0,
                'atmsCount' => 0,
                'bankType' => ''
            ];
            $this->account_services = $this->convertToArray($this->bank->account_services) ?: [
                'minimumDeposit' => 0,
                'internationalTransfersAvailable' => false
            ];
            $this->digital_banking = $this->convertToArray($this->bank->digital_banking) ?: [
                'internetBanking' => false,
                'internetBankingUrl' => '',
                'smsAlerts' => false,
                'apiIntegration' => false,
                'apiPartners' => []
            ];
    }

    // Ajoutez cette méthode helper à la classe
    private function convertToArray($value)
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value)) {
            return json_decode($value, true) ?: [];
        }

        return [];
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

    public function updateBank()
    {
        $rules = [
            // Les mêmes règles que dans BanqueCreate, mais avec sometimes pour le logo
            "organisme_id" => "required",
            "countrie_id" => "required",
            "name" => "required|min:2|unique:bank_data,name,".$this->bank->id,
            "description" => "required|min:10|unique:bank_data,description,".$this->bank->id,
            "new_logo" => "nullable|mimes:jpeg,jpg,webp,png|max:6999",
            "digital_index" => "required|numeric|unique:bank_data,digital_index,".$this->bank->id,
            // ... autres règles identiques à BanqueCreate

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
        ];

        $validated = $this->validate($rules);

        // Traitement du nouveau logo
        if ($this->new_logo) {
            // Supprimer l'ancien logo si existe
            // if ($this->logo_url && file_exists(storage_path('app/public/'.$this->logo_url))) {
            //     unlink(storage_path('app/public/'.$this->logo_url));
            // }

            // $imageName = time().'.'.$this->new_logo->extension();
            // $this->new_logo->storeAs('public/bank-logos', $imageName);
            // $validated['logo_url'] = 'bank-logos/'.$imageName;

            $imageName = time().'-pays-'.Auth::guard('admin')->user()->id.'.'.$this->new_logo->getClientOriginalExtension();
            $logo_resize = Image::make($this->new_logo->getRealPath());
            $logo_resize->save('storage/front/assets/imgs/'.$imageName);
            $validated['logo_url'] = 'storage/front/assets/imgs/'.$imageName;

        } else {
            $validated['logo_url'] = $this->logo_url;
        }

        // Convertir les tableaux en JSON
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

        // Mise à jour de la banque
        $this->bank->update($validated);

        session()->flash('success', 'Banque mise à jour avec succès');
        return redirect()->route('admin.banque.index');
    }


    public function render()
    {
        $organismes = Organisme::where('status','1')->get();
        $countries = Country::where('status','1')->get();
        return view('livewire.admin.banque-edit',compact('organismes','countries'));
    }
}
