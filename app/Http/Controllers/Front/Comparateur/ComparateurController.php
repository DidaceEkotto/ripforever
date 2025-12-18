<?php

namespace App\Http\Controllers\Front\Comparateur;

use App\Http\Controllers\Controller;
use App\Models\BankData;
use App\Models\BanqueDonnee;
use Illuminate\Http\Request;

class ComparateurController extends Controller
{

    public function index()
    {
        return view('front.comparateur.index');
    }

    public function banque_details()
    {
        $banque = BanqueDonnee::where('slug',request('slug'))->first();
        return view('front.comparateur.banque_details',compact('banque'));
    }

    public function souscrire()
    {
        $banque = BanqueDonnee::where('slug',request('slug'))->first();
        return view('front.comparateur.souscrire',compact('banque'));
    }
}
