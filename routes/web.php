<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JeuController;
use App\Http\Controllers\RechercheJeuController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\BibliothequeController;
use App\Http\Middleware\EnsureManager;
use App\Http\Controllers\AdministrationController;

Route::get('/', [JeuController::class, 'index'])->name('home');

Route::get('/compte', [CompteController::class, 'show'])
    ->middleware('auth')->name('account.show');

Route::get('/recherche/jeux', RechercheJeuController::class)
    ->name('recherche.jeux');

Route::resource('jeux', JeuController::class)
    ->parameters(['jeux' => 'jeu'])
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth');

Route::middleware('auth')->group(function () {
    Route::post('/jeux/{jeu}/bibliotheque', [BibliothequeController::class, 'store'])
        ->name('bibliotheque.store');
    Route::delete('/jeux/{jeu}/bibliotheque', [BibliothequeController::class, 'destroy'])
        ->name('bibliotheque.destroy');
});

Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');

Route::get('/inscription', [InscriptionController::class, 'create'])
    ->middleware('guest')->name('register');
Route::post('/inscription', [InscriptionController::class, 'store'])
    ->middleware('guest')->name('register.store');

Route::get('/connexion', [AuthController::class, 'create'])
    ->middleware('guest')->name('login');
Route::post('/connexion', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1'])->name('login.store');
Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware(['auth', EnsureManager::class])->group(function () {
    Route::get('/administration', [AdministrationController::class, 'index'])
        ->name('admin.index');
});
Route::view('/app/{path?}', 'spa')
    ->where('path', '.*')
    ->name('spa');
