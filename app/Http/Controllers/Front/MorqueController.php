<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Morgue;
use Illuminate\Http\Request;

class MorqueController extends Controller
{

    public function index()
    {
        $morgues = Morgue::where('status','1')->get();
        return view("front.morgue.index", compact('morgues'));
    }
}
