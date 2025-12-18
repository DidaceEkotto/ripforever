<?php

namespace App\Http\Controllers\Admin;

use App\Models\Aide;
use App\Models\Dece;
use App\Models\Admin;
use App\Models\Morgue;
use App\Models\Setting;
use App\Models\BankData;
use App\Models\Banniere;
use App\Models\BanqueDonnee;
use Illuminate\Http\Request;
use App\Models\Documentation;
use App\Models\CommentPublier;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminEspaceController extends Controller
{
    public function index()
    {
        return view("admin.dashboard");
    }
    public function mon_profile()
    {
        $admin = Admin::find(Auth::guard('admin')->user()->id);
        return view('admin.mon_profile',compact('admin'));
    }

    public function role()
    {
        return view('admin.role');
    }
    public function permission()
    {
        return view('admin.permission');
    }
    public function admin_liste()
    {
        $admins = Admin::with(['roles', 'permissions'])->where('role_user','!=','1')->get();
        return view('admin.liste_des_admin',compact('admins'));
    }
    public function create_admin()
    {
        $admins = Admin::with(['roles', 'permissions'])->where('role_user','!=','1')->get();
        return view('admin.create_admin',compact('admins'));
    }

    public function edit_admin()
    {
        $admin = Admin::find(request('id'));
        return view('admin.edite_admin',compact('admin'));
    }
    public function setting()
    {
        $setting = Setting::first();
        return view('admin.setting',compact('setting'));
    }

    public function banniere()
    {
        $bannieres = Banniere::latest()->get();
        return view('admin.banniere',compact('bannieres'));
    }

    public function comment_publier()
    {
        $commentPublier = CommentPublier::first();
        return view('admin.comment_publier',compact('commentPublier'));
    }

    public function all_users()
    {
        return view('admin.all_users');
    }

    public function morgue()
    {
        $morgues = Morgue::latest()->get();
        return view('admin.morgue',compact('morgues'));
    }
    public function morgue_create()
    {
        return view('admin.morgue_create');
    }
    public function morgue_edite()
    {
        $morgue = Morgue::find(request('id'));
        return view('admin.morgue_edite',compact('morgue'));
    }
    public function dece()
    {
        $deces = Dece::latest()->get();
        return view('admin.dece',compact('deces'));
    }

    public function dece_create()
    {
        return view('admin.dece_create');
    }
    public function dece_edite()
    {
        $dece = Dece::find(request('id'));
        return view('admin.dece_edite',compact('dece'));
    }
    public function photo_create()
    {
        $dece = Dece::find(request('id'));
        return view('admin.photo_create',compact('dece'));
    }
    public function dece_programme()
    {
        $dece = Dece::find(request('id'));
        return view('admin.dece_programme',compact('dece'));
    }
    public function aides()
    {
        $aides = Aide::latest()->get();
        return view('admin.aides',compact('aides'));
    }

    public function aides_create()
    {
        return view('admin.aides_create');
    }

    public function aides_edite()
    {
        $aide = Aide::find(request('id'));
        return view('admin.aides_edite',compact('aide'));
    }

    public function documents()
    {
        $documentations = Documentation::latest()->get();
        return view('admin.documents',compact('documentations'));
    }

    public function documents_create()
    {
        return view('admin.documents_create');
    }

    public function documents_edite()
    {
        $document = Documentation::find(request('id'));
        return view('admin.documents_edite',compact('document'));
    }

    public function admin_logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', "Vous êtes maintenant déconnecter");
    }
}
