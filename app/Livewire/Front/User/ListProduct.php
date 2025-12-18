<?php

namespace App\Livewire\Front\User;

use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;

class ListProduct extends Component
{
    public $page,$products;

    public function mount($page,$products)
    {
        $this->page = $page;
        $this->products = $products;
    }

    // Dans votre composant ProductList ou équivalent

    public function deleteProduct($productId)
    {
        try {
            $product = Product::findOrFail($productId);

            // Supprimer les images associées
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }

            // Supprimer le produit
            $product->delete();

            session()->flash('success', 'Produit supprimé avec succès!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la suppression du produit.');
        }
    }
    public function render()
    {
        return view('livewire.front.user.list-product');
    }
}
