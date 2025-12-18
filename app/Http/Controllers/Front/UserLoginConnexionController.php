<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserLoginConnexionController extends Controller
{

    public function login()
    {
        return view('front.users.user-login');
    }

    public function demande_adhesion()
    {
        return view('front.users.demande_adhesions');
    }
    public function demande_envoyer()
    {
        return view('front.users.demande_envoyer');
    }



    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.login')->with('success', "Vous êtes maintenant déconnecter");
    }
}
