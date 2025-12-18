<?php

namespace App\Livewire\Front\User;

use Image;
use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\Image as ImageProduct;

class AjouterProduct extends Component
{
    use WithFileUploads;
    public $page;
    public $identifiant;
    public $sku;
    public $name;
    public $slug;
    public $type_product;
    public $prix;
    public $content = '';
    public $status = '0';

    // Images
    public $images = [];
    public $imageInputs = [0]; // Au moins un champ requis

        // Validation
    protected $rules = [
        'identifiant' => 'required|string|max:255',
        'sku' => 'required|string|max:255|unique:products',
        'name' => 'required|string|max:255',
        'type_product' => 'required|in:cerceuil,marbrerie',
        'prix' => 'required|string|max:255',
        'content' => 'nullable|string',
        'status' => 'required|in:0,1',
        'images.*' => 'required|image|max:2048', // 2MB max
    ];

    protected $messages = [
        'identifiant.required' => 'L\'identifiant est obligatoire.',
        'sku.required' => 'Le SKU est obligatoire.',
        'name.required' => 'Le nom est obligatoire.',
        'type_product.required' => 'Le type de produit est obligatoire.',
        'prix.required' => 'Le prix est obligatoire.',
        'content.required' => 'La description est obligatoire.',
        'status.required' => 'Le statut est obligatoire.',
        'images.*.required' => 'Une image est obligatoire.',
        'images.*.image' => 'Le fichier doit être une image.',
        'images.*.max' => 'L\'image ne doit pas dépasser 2MB.',
    ];

    public function mount()
    {
        $this->sku = 'SKU-' . strtoupper(Str::random(6));
        $this->identifiant = 'ID-' . strtoupper(Str::random(6));
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function addImageInput()
    {
        $this->imageInputs[] = count($this->imageInputs);
    }

    public function removeImageInput($index)
    {
        if (count($this->imageInputs) > 1) {
            unset($this->imageInputs[$index]);
            unset($this->images[$index]);
            $this->imageInputs = array_values($this->imageInputs);
            $this->images = array_values($this->images);
        }
    }

    public function save()
    {
        $this->validate();

        try {
            // Créer le produit
            $product = Product::create([
                'identifiant' => $this->identifiant,
                'sku' => $this->sku,
                'user_id' => Auth::guard('web')->user()->id,
                'name' => $this->name,
                'slug' => Str::slug($this->name),
                'type_product' => $this->type_product,
                'prix' => $this->prix,
                'content' => $this->content,
                'status' => "1",
            ]);

            // Traiter les images
            $i = 1;
            foreach ($this->images as $index => $image) {
                if ($image) {
                    $photo = $image;
                    $photo_name = $i++.'-'.time() . '-product-' . auth()->id() . '.' . $photo->getClientOriginalExtension();
                    $photo_resize = Image::make($photo->getRealPath());
                    $photo_resize->save('storage/front/build/images/' . $photo_name);

                    // Créer l'enregistrement image
                    ImageProduct::create([
                        'product_id' => $product->id,
                        'path' => "storage/front/build/images/{$photo_name}",
                        'status' => '1', // active par défaut
                    ]);
                }
            }

           return redirect()->route('user.product.index')->with('success', 'Produit créé avec succès!');

            // Réinitialiser le formulaire
            // $this->reset();
            // $this->imageInputs = [0];
            // $this->mount();

        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la création du produit: ' . $e->getMessage());
        }
    }


    public function render()
    {
        return view('livewire.front.user.ajouter-product');
    }
}
