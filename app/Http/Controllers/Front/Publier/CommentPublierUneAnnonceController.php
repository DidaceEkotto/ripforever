<?php

namespace App\Http\Controllers\Front\Publier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommentPublierUneAnnonceController extends Controller
{

    public function index()
    {
        return view('front.publier.index');
    }


}
