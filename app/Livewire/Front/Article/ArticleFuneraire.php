<?php

namespace App\Livewire\Front\Article;

use App\Models\Product;
use Livewire\Component;

class ArticleFuneraire extends Component
{

    public $page;

    public function mount($page)
    {
        $this->page = $page;
    }
    public function render()
    {
        $produits = Product::all();
        return view('livewire.front.article.article-funeraire', compact('produits'));
    }
}
