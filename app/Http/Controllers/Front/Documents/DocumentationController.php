<?php

namespace App\Http\Controllers\Front\Documents;

use Illuminate\Http\Request;
use App\Models\Documentation;
use App\Http\Controllers\Controller;

class DocumentationController extends Controller
{

    public function index()
    {
        $documentations = Documentation::latest()->get();
        return view('front.documents.index', compact('documentations'));
    }

    public function details_documentation($slug)
    {
        $documentation = Documentation::where('slug', $slug)->first();
        return view('front.documents.details_documentation', compact('documentation'));
    }
}
