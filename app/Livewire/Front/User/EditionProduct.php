<?php

namespace App\Livewire\Front\User;

use Image;
use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Models\Image as ImageProduct;

class EditionProduct extends Component
{
    use WithFileUploads;


    public $product,$page;
    public $productId;

    // Champs du produit
    public $identifiant;
    public $sku;
    public $name;
    public $slug;
    public $type_product;
    public $prix;
    public $description;
    public $status;
    public $content;

    // Images
    public $images = [];
    public $imageInputs = [0];
    public $existingImages = [];
    public $imagesToDelete = [];

    // Validation
    protected $rules = [
        'identifiant' => 'required|string|max:255',
        'sku' => 'required|string|max:255|unique:products,sku',
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:products,slug',
        'type_product' => 'required|in:cerceuil,marbrerie',
        'prix' => 'required|string|max:255',
        'status' => 'required|in:0,1',
        'content' => 'nullable|string',
        'images.*' => 'nullable|image|max:2048',
    ];

    protected $messages = [
        'images.*.image' => 'Le fichier doit être une image.',
        'images.*.max' => 'L\'image ne doit pas dépasser 2MB.',
    ];

    public function mount($productId, $page)
    {
        $this->productId = $productId;
        $this->product = Product::with('images')->findOrFail($productId);
        $this->page = $page;

        // Charger les données du produit
        $this->identifiant = $this->product->identifiant;
        $this->sku = $this->product->sku;
        $this->name = $this->product->name;
        $this->slug = $this->product->slug;
        $this->type_product = $this->product->type_product;
        $this->prix = $this->product->prix;
        $this->status = $this->product->status;
        $this->content = $this->product->content;

        // Charger les images existantes
        $this->existingImages = $this->product->images->toArray();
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

    public function deleteExistingImage($imageId)
    {
        $image = ImageProduct::find($imageId);
        if ($image) {
            // Ajouter à la liste des images à supprimer
            $this->imagesToDelete[] = $imageId;

            // Retirer de la liste des images existantes affichées
            $this->existingImages = array_filter($this->existingImages, function($img) use ($imageId) {
                return $img['id'] != $imageId;
            });
            $this->existingImages = array_values($this->existingImages);
        }
    }

    public function restoreImage($imageId)
    {
        // Retirer de la liste des images à supprimer
        $this->imagesToDelete = array_filter($this->imagesToDelete, function($id) use ($imageId) {
            return $id != $imageId;
        });
        $this->imagesToDelete = array_values($this->imagesToDelete);

        // Remettre dans la liste des images existantes
        $image = ImageProduct::find($imageId);
        if ($image) {
            $this->existingImages[] = $image->toArray();
        }
    }

    public function update()
    {
        // Ajuster la validation pour le SKU et slug en excluant le produit actuel
        $this->rules['sku'] = 'required|string|max:255|unique:products,sku,' . $this->productId;
        $this->rules['slug'] = 'required|string|max:255|unique:products,slug,' . $this->productId;

        $this->validate();

        try {
            // Mettre à jour le produit
            $this->product->update([
                'identifiant' => $this->identifiant,
                'sku' => $this->sku,
                'name' => $this->name,
                'slug' => $this->slug,
                'type_product' => $this->type_product,
                'prix' => $this->prix,
                'content' => $this->content,
                'status' => $this->status,
            ]);

            // Supprimer les images marquées pour suppression
            foreach ($this->imagesToDelete as $imageId) {
                $image = ImageProduct::find($imageId);
                if ($image) {
                    // Supprimer le fichier physique
                   // Storage::disk('public')->delete($image->path);
                    // Supprimer l'enregistrement
                    $image->delete();
                }
            }

            // Ajouter les nouvelles images
            $i= 1;
            foreach ($this->images as $image) {
                if ($image) {
                    $photo = $image;
                    $photo_name = $i++.'-'.time() . '-product-' . auth()->id() . '.' . $photo->getClientOriginalExtension();
                    $photo_resize = Image::make($photo->getRealPath());
                    $photo_resize->save('storage/front/build/images/' . $photo_name);

                    ImageProduct::create([
                        'product_id' => $this->product->id,
                        'path' => "storage/front/build/images/{$photo_name}",
                        'status' => '1',
                    ]);
                }
            }

            return redirect()->route('user.product.index')->with('success', 'Produit mis à jour avec succès!');

            // Recharger les images existantes
            // $this->existingImages = $this->product->fresh(['images'])->images->toArray();
            // $this->imagesToDelete = [];
            // $this->images = [];
            // $this->imageInputs = [0];

        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la mise à jour du produit: ' . $e->getMessage());
        }
    }
    public function render()
    {
        return view('livewire.front.user.edition-product');
    }
}
