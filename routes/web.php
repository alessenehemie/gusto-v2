<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\CompteController;
use App\Http\Controllers\Admin\PlatController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\TableRestaurantController;
use App\Http\Controllers\Client\MenuController;
use App\Http\Controllers\Client\PanierController;
use App\Http\Controllers\Cuisinier\DashboardController as CuisinierDashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Serveur\DashboardController as ServeurDashboardController;
use App\Http\Middleware\VerifierTableQr;
use App\Models\Categorie;
use App\Models\Plat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $ordreCategories = [
        'Entrées' => 1,
        'Plats principaux' => 2,
        'Desserts' => 3,
        'Boissons' => 4,
    ];

    $categories = Categorie::all()->sortBy(function ($cat) use ($ordreCategories) {
        return $ordreCategories[$cat->nom] ?? 99;
    })->values();

    $platsPhares = Plat::query()
        ->with('categorie')
        ->where('disponible', true)
        ->orderBy('id')
        ->take(4)
        ->get();

    return view('frontend.accueil', [
        'categories' => $categories,
        'platsPhares' => $platsPhares,
    ]);
});

Route::get('/carte/categorie/{categorie}', [MenuController::class, 'vitrineCategorie'])
    ->name('vitrine.categorie');

Route::middleware(VerifierTableQr::class)->group(function () {
    Route::get('/table/{jeton}', [MenuController::class, 'show'])
        ->name('client.menu.table');

    Route::get('/table/categorie/{categorie}', [MenuController::class, 'categorie'])
        ->name('client.menu.categorie');

    Route::post('/panier/ajouter/{plat}', [PanierController::class, 'ajouter'])
        ->name('client.panier.ajouter');

    Route::patch('/panier/lignes/{plat}', [PanierController::class, 'modifier'])
        ->name('client.panier.modifier');

    Route::delete('/panier/lignes/{plat}', [PanierController::class, 'supprimer'])
        ->name('client.panier.supprimer');

    Route::delete('/panier/vider', [PanierController::class, 'vider'])
        ->name('client.panier.vider');

    Route::post('/panier/valider', [PanierController::class, 'valider'])
        ->name('client.panier.valider');
});

Route::get('/commande/suivi/{code_suivi}', [PanierController::class, 'suivi'])
    ->name('client.commande.suivi');

Route::get('/commande/suivi/{code_suivi}/statut', [PanierController::class, 'statutJson'])
    ->name('client.commande.statut');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    $role = $user?->role instanceof \BackedEnum ? $user->role->value : ($user?->role ?? '');

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'serveur' => redirect()->route('serveur.dashboard'),
        'cuisinier' => redirect()->route('cuisinier.dashboard'),
        default => view('dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::patch('/{notification}/lire', [NotificationController::class, 'markAsRead'])->name('lire');
        Route::post('/tout-lire', [NotificationController::class, 'markAllAsRead'])->name('tout-lire');
    });
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
        Route::resource('categories', CategorieController::class)->parameters(['categories'=>'categorie'])->except(['show']);

        Route::resource('plats', PlatController::class)->except(['show']);
        Route::patch('plats/{plat}/disponibilite', [PlatController::class, 'toggleDisponibilite'])
            ->name('plats.toggle-disponibilite');

        Route::get('tables', [TableRestaurantController::class, 'index'])->name('tables.index');
        Route::post('tables', [TableRestaurantController::class, 'store'])->name('tables.store');
        Route::get('tables/imprimer', [TableRestaurantController::class, 'imprimer'])->name('tables.print');
        Route::post('tables/{table}/regenerer-qr', [TableRestaurantController::class, 'regenererQr'])->name('tables.regenerer-qr');
        Route::get('tables/{table}/qr.svg', [TableRestaurantController::class, 'telechargerQr'])->name('tables.qr.svg');
        Route::delete('tables/{table}', [TableRestaurantController::class, 'destroy'])->name('tables.destroy');

        Route::get('stocks', [StockController::class, 'index'])->name('stocks.index');
        Route::post('ingredients', [StockController::class, 'storeIngredient'])->name('ingredients.store');
        Route::put('ingredients/{ingredient}', [StockController::class, 'updateIngredient'])->name('ingredients.update');
        Route::delete('ingredients/{ingredient}', [StockController::class, 'destroyIngredient'])->name('ingredients.destroy');
        Route::post('ingredients/{ingredient}/ajustement', [StockController::class, 'ajusterStock'])->name('ingredients.ajustement');

        Route::post('plats/{plat}/recettes', [StockController::class, 'storeRecette'])->name('plats.recettes.store');
        Route::put('recettes/{recette}', [StockController::class, 'updateRecette'])->name('recettes.update');
        Route::delete('recettes/{recette}', [StockController::class, 'destroyRecette'])->name('recettes.destroy');

        Route::patch('comptes/{compte}/toggle-actif', [CompteController::class, 'toggleActif'])
            ->name('comptes.toggle-actif');
        Route::resource('comptes', CompteController::class)
            ->except(['show'])
            ->parameters(['comptes' => 'compte']);

        Route::get('audit', [AuditController::class, 'index'])->name('audit.index');
    });

Route::middleware(['auth', 'role:serveur'])
    ->prefix('serveur')
    ->name('serveur.')
    ->group(function () {
        Route::get('/dashboard', [ServeurDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/commandes/{commande}/valider', [ServeurDashboardController::class, 'valider'])->name('commandes.valider');
        Route::patch('/commandes/{commande}/refuser', [ServeurDashboardController::class, 'refuser'])->name('commandes.refuser');
        Route::patch('/commandes/{commande}/servir', [ServeurDashboardController::class, 'servir'])->name('commandes.servir');
    });

Route::middleware(['auth', 'role:cuisinier'])
    ->prefix('cuisinier')
    ->name('cuisinier.')
    ->group(function () {
        Route::get('/dashboard', [CuisinierDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/commandes/{commande}/preparer', [CuisinierDashboardController::class, 'preparer'])->name('commandes.preparer');
        Route::patch('/commandes/{commande}/pret', [CuisinierDashboardController::class, 'pret'])->name('commandes.pret');
    });

require __DIR__.'/auth.php';