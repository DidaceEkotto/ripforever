<?php

namespace App\Http\Controllers\Front\Article;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ArticleFuneraireController extends Controller
{
    public function index()
    {
        return view('front.articles.index');
    }
}
