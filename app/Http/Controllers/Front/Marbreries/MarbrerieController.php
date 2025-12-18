<?php

namespace App\Http\Controllers\Front\Marbreries;

use App\Models\User;
use App\Models\Image;
use App\Models\Product;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MarbrerieController extends Controller
{
    public function index()
    {
        $users = User::where('status', '1')->get();
        return view("front.marbreries.index", compact('users'));
    }

    public function details_marbrerie()
    {
        $entreprise = Entreprise::where('slug', request('slug'))->first();
        $user = User::where('id', $entreprise->user_id)->first();
        $produits = Product::where('user_id', $user->id)->get();
        return view("front.marbreries.details_marbrerie", compact('entreprise', 'user', 'produits'));
    }

    public function details_marbreries_produit()
    {
        $entreprise = Entreprise::where('slug', request('slug'))->first();
        $user = User::where('id', $entreprise->user_id)->first();
        $produit = Product::where('user_id', $user->id)->where('slug',request('slug_produit'))->first();
        $images = Image::where('product_id',$produit->id)->get();
        return view("front.marbreries.details_marbreries_produit", compact('entreprise', 'user', 'produit','images'));
    }
}
