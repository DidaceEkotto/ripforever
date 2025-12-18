<?php

namespace App\Livewire\Admin;

use Image;
use App\Models\Setting;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class SettingApp extends Component
{

    use WithFileUploads;
    public $page;
    public $setting;
    public $logo,$seo_image,$company_name,$bp,
           $email,$secondary_email,$phone,$secondary_phone,
           $city,$location,$facebook,$twitter,$tiktok,$instagram,$youtube,
           $keywords,$description,$google_play_link,$app_store_link;
    public $new_logo,$new_seo_image;
    public $is_online,$is_maintenance,$prix_livraison,$gamification;

    public function mount($setting, $page)
    {
        $this->setting = $setting;

        if($this->setting != null)
        {
            $this->company_name = $this->setting->company_name;
            $this->email = $this->setting->email;
            $this->secondary_email = $this->setting->secondary_email;
            $this->phone = $this->setting->phone;
            $this->secondary_phone = $this->setting->secondary_phone;
            $this->city = $this->setting->city;
            $this->location = $this->setting->location;
            $this->keywords = $this->setting->keywords;
            $this->description = $this->setting->description;
            $this->facebook = $this->setting->facebook;
            $this->twitter = $this->setting->twitter;
            $this->tiktok = $this->setting->tiktok;
            $this->seo_image = $this->setting->seo_image;
            $this->logo = $this->setting->logo;
            $this->bp = $this->setting->bp;
            $this->instagram = $this->setting->instagram;
            $this->youtube = $this->setting->youtube;
            $this->google_play_link = $this->setting->google_play_link;
            $this->app_store_link = $this->setting->app_store_link;
            $this->is_online = $this->setting->is_online;
            $this->is_maintenance = $this->setting->is_maintenance;
        }

        $this->page = $page;
    }

    public function storeSetting()
    {
        $this->validate([
            "logo"=>"required|mimes:png,jpg,jpeg,webp|max:1999",
            "seo_image"=>"required|mimes:png,jpg,jpeg,webp|max:1999",
            "company_name"=>"required|min:2",
            "bp"=>"nullable|min:2|numeric",
            "email"=>"required|email",
            "secondary_email"=>"nullable|email",
            "phone"=>"required|numeric|min:9",
            "secondary_phone"=>"nullable|numeric|min:9",
            "city"=>"required|min:2",
            "location"=>"required|min:2",
            "facebook"=>"nullable|url",
            "youtube"=>"nullable|url",
            "twitter"=>"nullable|url",
            "instagram"=>"nullable|url",
            "tiktok"=>"nullable|url",
            "google_play_link"=>"nullable|url",
            "app_store_link"=>"nullable|url",
            "keywords"=>"required|min:20",
            "description"=>"required|min:20",
            "is_online"=>"required",
            "is_maintenance"=>"required",
        ],[
            "logo.required"=>"Logo obligatoire",
            "logo.mimes"=>"Image prise en charge: .png,.jpg,jpeg ou webp",
            "logo.max"=>"Image trop lourde 1 méga (MO) maximum ",
            "seo_image.required"=>"SEO Image obligatoire",
            "seo_image.mimes"=>"Image prise en charge: .png,.jpg,jpeg ou webp",
            "seo_image.max"=>"Image trop lourde 1 méga (MO) maximum",
            "company_name.required"=>"Nom de l'entreprise",
            "company_name.min"=>"Deux caractères minimum",
            // "bp.required"=>"Boite postale",
            "bp.min"=>"Deux caractères minimum",
            "bp.numeric"=>"Saisir des nombres uniquement",
            "email.required"=>"Email obligatoire",
            "email.email"=>"Format d'email incorrect",
            "secondary_email.email"=>"Format d'email incorrect",
            "phone.required"=>"Téléphone obligatoire",
            "phone.numeric"=>"Saisir des chiffres uniquement",
            "phone.min"=>"neuf (9) caractères minimum",
            "secondary_phone.numeric"=>"Saisir des chiffres uniquement",
            "secondary_phone.min"=>"neuf (9) caractères minimum",
            "city.required"=>"Ville obligatoire",
            "city.min"=>"2 (2) caractères minimum",
            "location.required"=>"Localisation obligatoire",
            "location.min"=>"2 (2) caractères minimum",
            "facebook.url"=>"Lien page facebook incorrect",
            "twitter.url"=>"Lien page twitter incorrect",
            "tiktok.url"=>"Lien page tiktok incorrect",
            "youtube.url"=>"Lien page youtube incorrect",
            "instagram.url"=>"Lien page instagram incorrect",
            "google_play_link.url"=>"Lien vers Google play incorrect",
            "app_store_link.url"=>"Lien vers l'AppStore incorrect",
            "keywords.required"=>"Mots clés obligatoire",
            "keywords.min"=>"20 caractères minimum",
            "description.required"=>"Description obligatoire",
            "description.min"=>"20 caractères minimum",
            "is_online.required"=>"Choisir une option",
            "is_maintenance.required"=>"Choisir une option",
            "prix_livraison.required"=>"Prix de livraison",
            "prix_livraison.numeric"=>"Des nombre uniquement",
        ]);

        //Logo

        $logo = $this->logo;
        $logo_name = time().'-logo-'.Auth::guard('admin')->user()->id.'.'.$logo->getClientOriginalExtension();
        // $logo_resize = Image::make($logo->getRealPath())->resize(112,37);
        $logo_resize = Image::make($logo->getRealPath());
        $logo_resize->save('storage/front/assets/imgs/'.$logo_name);

        //SEO

        $seo_image = $this->seo_image;
        $seo_image_name = time().'-image-seo-'.Auth::guard('admin')->user()->id.'.'.$seo_image->getClientOriginalExtension();
        $seo_image_resize = Image::make($seo_image->getRealPath())->resize(510,600);
        $seo_image_resize->save('storage/front/assets/imgs/'.$seo_image_name);

        $setting = new Setting();
        $setting->admin_id = Auth::guard('admin')->user()->id;
        $setting->logo = "storage/front/assets/imgs/{$logo_name}";
        $setting->seo_image = "storage/front/assets/imgs/{$seo_image_name}";
        $setting->company_name = $this->company_name;
        $setting->slug = Str::slug($this->company_name);
        $setting->email = $this->email;
        $setting->secondary_email = $this->secondary_email;
        $setting->phone = $this->phone;
        $setting->secondary_phone = $this->secondary_phone;
        $setting->location = $this->location;
        $setting->city = $this->city;
        $setting->keywords = $this->keywords;
        $setting->description = $this->description;
        $setting->facebook = $this->facebook;
        $setting->twitter = $this->twitter;
        $setting->tiktok = $this->tiktok;
        $setting->bp = $this->bp;
        $setting->instagram = $this->instagram;
        $setting->youtube = $this->youtube;
        $setting->google_play_link = $this->google_play_link;
        $setting->app_store_link = $this->app_store_link;
        $setting->is_online = $this->is_online;
        $setting->is_maintenance = $this->is_maintenance;
        $setting->status = "1";
        $setting->save();

        // return redirect($this->page)->with("success", "Paramettrage créé avec succès");
        // Display a success toast with no title
        flash()->success("Paramètre créé avec succès.");
        return redirect($this->page);
    }

    public function updateSetting()
    {
        $this->validate([
            "new_logo"=>"nullable|mimes:png,jpg,jpeg,webp|max:1999",
            "new_seo_image"=>"nullable|mimes:png,jpg,jpeg,webp|max:1999",
            "company_name"=>"required|min:2",
            "bp"=>"nullable|min:2|numeric",
            "email"=>"required|email",
            "secondary_email"=>"nullable|email",
            "phone"=>"required|numeric|min:9",
            "secondary_phone"=>"nullable|numeric|min:9",
            "city"=>"required|min:2",
            "location"=>"required|min:2",
            "facebook"=>"nullable|url",
            "youtube"=>"nullable|url",
            "twitter"=>"nullable|url",
            "instagram"=>"nullable|url",
            "tiktok"=>"nullable|url",
            "google_play_link"=>"nullable|url",
            "app_store_link"=>"nullable|url",
            "keywords"=>"required|min:20",
            "description"=>"required|min:20",
            "is_online"=>"required",
            "is_maintenance"=>"required",
        ],[
            "new_logo.mimes"=>"Image prise en charge: .png,.jpg,jpeg ou webp",
            "new_logo.max"=>"Image trop lourde 1 méga (MO) maximum ",
            "new_seo_image.mimes"=>"Image prise en charge: .png,.jpg,jpeg ou webp",
            "new_seo_image.max"=>"Image trop lourde 1 méga (MO) maximum",
            "company_name.required"=>"Nom de l'entreprise",
            "company_name.min"=>"Deux caractères minimum",
            // "bp.required"=>"Boite postale",
            "bp.min"=>"Deux caractères minimum",
            "bp.numeric"=>"Saisir des nombres uniquement",
            "email.required"=>"Email obligatoire",
            "email.email"=>"Format d'email incorrect",
            "secondary_email.email"=>"Format d'email incorrect",
            "phone.required"=>"Téléphone obligatoire",
            "phone.numeric"=>"Saisir des chiffres uniquement",
            "phone.min"=>"neuf (9) caractères minimum",
            "secondary_phone.numeric"=>"Saisir des chiffres uniquement",
            "secondary_phone.min"=>"neuf (9) caractères minimum",
            "city.required"=>"Ville obligatoire",
            "city.min"=>"2 (2) caractères minimum",
            "location.required"=>"Localisation obligatoire",
            "location.min"=>"2 (2) caractères minimum",
            "facebook.url"=>"Lien page facebook incorrect",
            "twitter.url"=>"Lien page twitter incorrect",
            "tiktok.url"=>"Lien page tiktok incorrect",
            "youtube.url"=>"Lien page youtube incorrect",
            "instagram.url"=>"Lien page instagram incorrect",
            "google_play_link.url"=>"Lien vers Google play incorrect",
            "app_store_link.url"=>"Lien vers l'AppStore incorrect",
            "keywords.required"=>"Mots clés obligatoire",
            "keywords.min"=>"20 caractères minimum",
            "description.required"=>"Description obligatoire",
            "description.min"=>"20 caractères minimum",
            "is_online.required"=>"Choisir une option",
            "is_maintenance.required"=>"Choisir une option",
        ]);

        $setting = Setting::where('id',"1")->first();

        if($this->new_logo != null)
        {
            //Logo
            $logo = $this->new_logo;
            $logo_name = time().'-logo-'.Auth::guard('admin')->user()->id.'.'.$logo->getClientOriginalExtension();
            $logo_resize = Image::make($logo->getRealPath());
            $logo_resize->save('storage/front/assets/imgs/'.$logo_name);

            $setting->update([
                "logo"=>"storage/front/assets/imgs/{$logo_name}",
                "company_name"=>$this->company_name,
                "slug"=>Str::slug($this->company_name),
                "email"=>$this->email,
                "secondary_email"=>$this->secondary_email,
                "phone"=>$this->phone,
                "secondary_phone"=>$this->secondary_phone,
                "location"=>$this->location,
                "city"=>$this->city,
                "keywords"=>$this->keywords,
                "description"=>$this->description,
                "facebook"=>$this->facebook,
                "twitter"=>$this->twitter,
                "tiktok"=>$this->tiktok,
                "bp"=>$this->bp,
                "instagram"=>$this->instagram,
                "youtube"=>$this->youtube,
                "google_play_link"=>$this->google_play_link,
                "app_store_link"=>$this->app_store_link,
                "is_online"=>$this->is_online,
                "is_maintenance"=>$this->is_maintenance,
            ]);
        }
        else if($this->new_seo_image != null)
        {
            $image_seo = $this->new_seo_image;
            $image_seo_name = time().'-image-seo-'.Auth::guard('admin')->user()->id.'.'.$image_seo->getClientOriginalExtension();
            $image_seo_resize = Image::make($image_seo->getRealPath())->resize(510,600);
            $image_seo_resize->save('storage/front/assets/imgs/'.$image_seo_name);

            $setting->update([
                "seo_image"=>"storage/front/assets/imgs/{$image_seo_name}",
                "company_name"=>$this->company_name,
                "slug"=>Str::slug($this->company_name),
                "email"=>$this->email,
                "secondary_email"=>$this->secondary_email,
                "phone"=>$this->phone,
                "secondary_phone"=>$this->secondary_phone,
                "location"=>$this->location,
                "city"=>$this->city,
                "keywords"=>$this->keywords,
                "description"=>$this->description,
                "facebook"=>$this->facebook,
                "twitter"=>$this->twitter,
                "tiktok"=>$this->tiktok,
                "bp"=>$this->bp,
                "instagram"=>$this->instagram,
                "youtube"=>$this->youtube,
                "google_play_link"=>$this->google_play_link,
                "app_store_link"=>$this->app_store_link,
                "is_online"=>$this->is_online,
                "is_maintenance"=>$this->is_maintenance,
            ]);

        }
        else if ($this->new_logo != null && $this->new_seo_image != null)
        {
            $image_seo2 = $this->new_seo_image;
            $image_seo_name2 = time().'-image-seo-'.Auth::guard('admin')->user()->id.'.'.$image_seo2->getClientOriginalExtension();
            $image_seo_resize = Image::make($image_seo2->getRealPath())->resize(510,600);
            $image_seo_resize->save('storage/front/assets/imgs/'.$image_seo_name2);

            //Logo
            $logo2 = $this->new_logo;
            $logo_name2 = time().'-logo-'.Auth::guard('admin')->user()->id.'.'.$logo2->getClientOriginalExtension();
            $logo_resize = Image::make($logo2->getRealPath());
            $logo_resize->save('storage/front/assets/imgs/'.$logo_name2);

            $setting->update([
                "logo" => "storage/front/assets/imgs/{$logo_name2}",
                "seo_image" => "storage/front/assets/imgs/{$image_seo_name2}",
                "company_name" => $this->company_name,
                "slug" => Str::slug($this->company_name),
                "email" => $this->email,
                "secondary_email"=> $this->secondary_email,
                "phone"=> $this->phone,
                "secondary_phone"=>$this->secondary_phone,
                "location"=> $this->location,
                "city"=> $this->city,
                "keywords"=> $this->keywords,
                "description"=> $this->description,
                "facebook"=> $this->facebook,
                "twitter"=> $this->twitter,
                "tiktok"=> $this->tiktok,
                "bp"=> $this->bp,
                "instagram"=> $this->instagram,
                "youtube"=> $this->youtube,
                "google_play_link"=>$this->google_play_link,
                "app_store_link"=>$this->app_store_link,
                "is_online"=>$this->is_online,
                "is_maintenance"=>$this->is_maintenance,
            ]);
        }
        else
        {
            $setting->update([
                "company_name"=>$this->company_name,
                "slug"=>Str::slug($this->company_name),
                "email"=>$this->email,
                "secondary_email"=>$this->secondary_email,
                "phone"=>$this->phone,
                "secondary_phone"=>$this->secondary_phone,
                "location"=>$this->location,
                "city"=>$this->city,
                "keywords"=>$this->keywords,
                "description"=>$this->description,
                "facebook"=>$this->facebook,
                "twitter"=>$this->twitter,
                "tiktok"=>$this->tiktok,
                "bp"=>$this->bp,
                "instagram"=>$this->instagram,
                "youtube"=>$this->youtube,
                "google_play_link"=>$this->google_play_link,
                "app_store_link"=>$this->app_store_link,
                "is_online"=>$this->is_online,
                "is_maintenance"=>$this->is_maintenance,
            ]);
        }
        // flash()->success("Paramètre modifier avec succès.");
        return redirect($this->page)->with("success","Paramètre modifier avec succès.");
    }
    public function render()
    {
        return view('livewire.admin.setting-app');
    }
}
