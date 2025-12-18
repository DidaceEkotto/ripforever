<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Front\MorqueController;
use App\Http\Controllers\Bank\BankLoginController;
use App\Http\Controllers\Bank\BankEspaceController;
use App\Http\Controllers\Front\Dece\DeceController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Front\UserEspaceController;
use App\Http\Controllers\Admin\AdminEspaceController;
use App\Http\Controllers\Front\Aides\AidesController;
use App\Http\Controllers\Front\Home\HomePageController;
use App\Http\Controllers\Front\Contact\ContactController;
use App\Http\Controllers\Front\Pompe\PompeFunebreController;
use App\Http\Controllers\Front\UserLoginConnexionController;
use App\Http\Controllers\Front\Marbreries\MarbrerieController;
use App\Http\Controllers\Front\Comparateur\ComparateurController;
use App\Http\Controllers\Front\Documents\DocumentationController;
use App\Http\Controllers\Front\Article\ArticleFuneraireController;
use App\Http\Controllers\Front\HomeController as FrontHomeController;
use App\Http\Controllers\Front\Publier\CommentPublierUneAnnonceController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/create-symlink', function () {
    if (is_link(public_path('storage'))) {
        return 'Le lien symbolique existe déjà !';
    }

    try {
        symlink(
            storage_path('app/public'),
            public_path('storage')
        );
        return 'Lien symbolique créé avec succès !';
    } catch (\Exception $e) {
        return 'Erreur : ' . $e->getMessage();
    }
}); // Par exemple, middleware pour admin


Route::get('/',[HomePageController::class, 'index'])->name('home.homePage');
Route::prefix("deces")->group(function(){
    Route::get('/',[DeceController::class, 'index'])->name('deces.index');
    Route::get('/details/{identifiant}',[DeceController::class, 'details_dece'])->name('deces.details');
    Route::get('/details/photos/{identifiant}',[DeceController::class, 'details_dece_photo'])->name('deces.details.photo');
    Route::get('/details/programme/{identifiant}',[DeceController::class, 'details_dece_programme'])->name('deces.details.programme');
    Route::get('/details/temoignage/{identifiant}',[DeceController::class, 'details_dece_temoignage'])->name('deces.details.temoignage');
});

Route::prefix("morgues")->group(function(){
    Route::get('/',[MorqueController::class, 'index'])->name('morgue.index');
});
Route::prefix('aides-conseils')->group(function () {
    Route::get('/',[AidesController::class, 'index'])->name('aides.index');
    Route::get('/details/{slug}',[AidesController::class, 'details'])->name('aides.details');
});

Route::prefix("pompes")->group(function(){
    Route::get('/',[PompeFunebreController::class, 'index'])->name('pompe.index');
    Route::get('/details/{slug}',[PompeFunebreController::class, 'details_pompe'])->name('pompe.details');
    Route::get('/details/produit/{slug}/{slug_produit}',[PompeFunebreController::class, 'details_pompe_produit'])->name('pompe.details.produit');
});


Route::prefix("marbreries")->group(function(){
    Route::get('/',[MarbrerieController::class, 'index'])->name('marbreries.index');
    Route::get('/details/{slug}',[MarbrerieController::class, 'details_marbrerie'])->name('marbreries.details');
    Route::get('/details/produit/{slug}/{slug_produit}',[MarbrerieController::class, 'details_marbreries_produit'])->name('marbreries.details.produit');
});

Route::prefix("article-funeraires")->group(function(){
    Route::get('/',[ArticleFuneraireController::class, 'index'])->name('article_funeraires.index');
});

Route::prefix("documents")->group(function(){
    Route::get('/',[DocumentationController::class, 'index'])->name('documents.index');
    Route::get('/details/{slug}',[DocumentationController::class, 'details_documentation'])->name('documents.details');
});

Route::prefix("contact")->group(function(){
    Route::get('/',[ContactController::class, 'index'])->name('contact.index');
});

Route::prefix("comment-publier-une-annonce")->group(function(){
    Route::get('/',[CommentPublierUneAnnonceController::class, 'index'])->name('comment-publier-une-annonce.index');
});



// User Routes
Route::middleware('redirect.auth.user')->group(function () {
    Route::get('/user/login', [UserLoginConnexionController::class, 'login'])->name('user.login');
    Route::get('/user/demande-adhesion', [UserLoginConnexionController::class, 'demande_adhesion'])->name('user.demande_adhesion');
    Route::get('/user/demande-envoyer/{identifiant}', [UserLoginConnexionController::class, 'demande_envoyer'])->name('user.demande_envoyer');
    // Route::post('/user/login', [UserLoginConnexionController::class, 'loginPost'])->name('user.login.post');
    Route::get('/user/register', [UserLoginConnexionController::class, 'register'])->name('user.register');
    // Route::post('/user/register', [UserLoginConnexionController::class, 'registerPost'])->name('user.register.post');
});
Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', [UserEspaceController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/profile', [UserEspaceController::class, 'profile'])->name('user.profile');
    Route::get('/user/password', [UserEspaceController::class, 'password'])->name('user.password');
    Route::get('/user/entreprise', [UserEspaceController::class, 'entreprise'])->name('user.entreprise');
    Route::get('/product/list', [UserEspaceController::class, 'product_list'])->name('user.product.index');
    Route::get('/product/ajouter', [UserEspaceController::class, 'product_ajouter'])->name('user.product.ajouter');
    Route::get('/product/modifier/{identifiant}', [UserEspaceController::class, 'product_edite'])->name('user.product.modifier');
    Route::post('/user/logout', [UserLoginConnexionController::class, 'logout'])->name('user.logout');
});

// Admin Routes
Route::middleware('redirect.auth.admin')->group(function () {
    Route::get('/admin/login', [AdminLoginController::class, 'admin_login'])->name('admin.login');
    // Route::post('/admin/login', [AdminLoginController::class, 'admin_login_post'])->name('admin.login.post');
});
Route::middleware('auth.admin')->group(function () {
    Route::get('admin/dashboard', [AdminEspaceController::class, 'index'])->name('admin.dashboard');
    Route::get('admin/profile/admin-list', [AdminEspaceController::class, 'admin_liste'])->name('admin.profile.admin_liste');
    Route::get('admin/profile/mon-profile', [AdminEspaceController::class, 'mon_profile'])->name('admin.profile.mon_profile');
    Route::get('admin/profile/role', [AdminEspaceController::class, 'role'])->name('admin.profile.role');
    Route::get('admin/profile/permission', [AdminEspaceController::class, 'permission'])->name('admin.profile.permission');
    Route::get('admin/profile/create-admin', [AdminEspaceController::class, 'create_admin'])->name('admin.profile.create_admin');
    Route::get('admin/profile/edit-admin/{id}', [AdminEspaceController::class, 'edit_admin'])->name('admin.profile.edit_admin');
    Route::get('admin/app/setting', [AdminEspaceController::class, 'setting'])->name('admin.app.setting');
    Route::get('admin/banniere', [AdminEspaceController::class, 'banniere'])->name('admin.banniere_image');
    Route::get('admin/comment-publier', [AdminEspaceController::class, 'comment_publier'])->name('admin.comment_publier');
    Route::get('admin/pays', [AdminEspaceController::class, 'pays'])->name('admin.app.pays');
    Route::get('admin/banque', [AdminEspaceController::class, 'banque'])->name('admin.banque.index');
    Route::get('admin/banque/add', [AdminEspaceController::class, 'ajouter_banque'])->name('admin.banque.create');
    Route::get('admin/banque/edition/{id}', [AdminEspaceController::class, 'edition_banque'])->name('admin.banque.edition');

    Route::get('admin/all-users', [AdminEspaceController::class, 'all_users'])->name('admin.all_users.index');
    Route::get('admin/morgue', [AdminEspaceController::class, 'morgue'])->name('admin.morgue.index');
    Route::get('admin/morgue/create', [AdminEspaceController::class, 'morgue_create'])->name('admin.morgue.create');
    Route::get('admin/morgue/edite/{id}', [AdminEspaceController::class, 'morgue_edite'])->name('admin.morgue.edition');

    Route::get('admin/dece', [AdminEspaceController::class, 'dece'])->name('admin.dece.index');
    Route::get('admin/dece/create', [AdminEspaceController::class, 'dece_create'])->name('admin.dece.create');
    Route::get('admin/dece/edite/{id}', [AdminEspaceController::class, 'dece_edite'])->name('admin.dece.edite');
    Route::get('admin/dece/photo/{id}', [AdminEspaceController::class, 'photo_create'])->name('admin.dece.photos');
    Route::get('admin/dece/programme/{id}', [AdminEspaceController::class, 'dece_programme'])->name('admin.dece.programme');
    Route::get('admin/aides/',[AdminEspaceController::class, 'aides'])->name('admin.aides.index');
    Route::get('admin/aides/create', [AdminEspaceController::class, 'aides_create'])->name('admin.aides.create');
    Route::get('admin/aides/edite/{id}', [AdminEspaceController::class, 'aides_edite'])->name('admin.aides.edite');

    Route::get('admin/documents/', [AdminEspaceController::class, 'documents'])->name('admin.documents.index');
    Route::get('admin/documents/create', [AdminEspaceController::class, 'documents_create'])->name('admin.documents.create');
    Route::get('admin/documents/edite/{id}', [AdminEspaceController::class, 'documents_edite'])->name('admin.documents.edite');

    Route::post('/admin/logout', [AdminEspaceController::class, 'admin_logout'])->name('admin.logout');
});

// Bank Routes
Route::middleware('redirect.auth.bank')->group(function () {
    Route::get('/bank/login', [BankLoginController::class, 'index'])->name('bank.login');
    Route::post('/bank/login', [BankLoginController::class, 'loginPost'])->name('bank.login.post');
});
Route::middleware('auth.bank')->group(function () {
    Route::get('/bank/dashboard', [BankEspaceController::class, 'index'])->name('bank.dashboard');
    Route::post('/bank/logout', [BankLoginController::class, 'logout'])->name('bank.logout');
});
