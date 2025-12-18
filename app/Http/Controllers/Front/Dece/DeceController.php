<?php

namespace App\Http\Controllers\Front\Dece;

use App\Http\Controllers\Controller;
use App\Models\Dece;
use App\Models\Photo;
use Illuminate\Http\Request;

class DeceController extends Controller
{

    public function index()
    {
        return view('front.dece.index');
    }
    public function details_dece()
    {
        $dece = Dece::where('identifiant', request ('identifiant'))->first();
        return view('front.dece.details_dece',compact('dece'));
    }
    public function details_dece_photo()
    {
        $dece = Dece::where('identifiant', request ('identifiant'))->first();
        $photos = Photo::where('dece_id',$dece->id)->get();
        return view('front.dece.details_dece_photo',compact('dece','photos'));
    }
    public function details_dece_programme()
    {
        $dece = Dece::where('identifiant', request ('identifiant'))->first();
        $photos = Photo::where('dece_id',$dece->id)->get();
        return view('front.dece.details_dece_programme',compact('dece','photos'));
    }
    public function details_dece_temoignage()
    {
        $dece = Dece::where('identifiant', request ('identifiant'))->first();
        return view('front.dece.details_dece_temoignage',compact('dece'));
    }
}
