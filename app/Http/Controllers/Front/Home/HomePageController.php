<?php

namespace App\Http\Controllers\Front\Home;

use App\Models\Banniere;
use App\Models\Temoignage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomePageController extends Controller
{
    public function index()
    {
        $bannieres = Banniere::latest()->take(1)->get();
        $temoignages = Temoignage::latest()->take(10)->get();
        return view('front.home.home',compact('bannieres','temoignages'));
    }
}
