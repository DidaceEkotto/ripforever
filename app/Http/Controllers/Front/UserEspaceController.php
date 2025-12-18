<?php

namespace App\Http\Controllers\Front;

use App\Models\User;
use App\Models\Product;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserEspaceController extends Controller
{

    public function dashboard()
    {
        return view('front.users.dashboard');
    }

    public function profile()
    {
        $user = User::find(Auth::guard('web')->user()->id);
        return view('front.users.profile', compact('user'));
    }

    public function password()
    {
        $user = User::find(Auth::guard('web')->user()->id);
        return view('front.users.password', compact('user'));
    }

    public function entreprise()
    {
        $entreprise = Entreprise::where('user_id', Auth::guard('web')->user()->id)->first();
        return view('front.users.entreprise', compact('entreprise'));
    }

    public function product_list()
    {
        $products = Product::where('user_id', Auth::guard('web')->user()->id)->get();
        return view('front.users.product_list', compact('products'));
    }

    public function product_ajouter()
    {
        return view('front.users.product_ajouter');
    }

    public function product_edite()
    {
        $product = Product::where('identifiant', request('identifiant'))->first();
        return view('front.users.product_edite',compact('product'));
    }
}
