<?php

namespace App\Http\Controllers\Front\Aides;

use App\Models\Aide;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AidesController extends Controller
{


    public function index()
    {
        $aides = Aide::all();
        return view('front.aides.index', compact('aides'));
    }

    public function details($slug)
    {
        $aide = Aide::where('slug', $slug)->first();
        return view('front.aides.details', compact('aide'));
    }
}
