<?php

use App\Http\Controllers\Admin\BienController as AdminBienController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MessageContactController;
use App\Http\Controllers\Admin\ParametreController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Agent\BienController as AgentBienController;
use App\Http\Controllers\Agent\DashboardController as AgentDashboard;
use App\Http\Controllers\Agent\VisiteController as AgentVisiteController;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Client\FavoriController;
use App\Http\Controllers\Client\VisiteController as ClientVisiteController;
use App\Http\Controllers\Comptable\DashboardController as ComptableDashboard;
use App\Http\Controllers\Comptable\DepenseController;
use App\Http\Controllers\Comptable\PaiementController;
use App\Http\Controllers\Comptable\ReversementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Proprietaire\BienController as ProprietaireBienController;
use App\Http\Controllers\Proprietaire\DashboardController as ProprietaireDashboard;
use App\Http\Controllers\Public\BienController as PublicBienController;
use App\Http\Controllers\Public\ContactController as PublicContactController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

// ═══════════════════════════════════════════════
//  ROUTES PUBLIQUES
// ═══════════════════════════════════════════════
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/biens', [PublicBienController::class, 'index'])->name('biens.index');
Route::get('/biens/{bien}', [PublicBienController::class, 'show'])->name('biens.show');

// Pages statiques
Route::get('/a-propos', function () {
    return view('public.about');
})->name('about');

Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');
Route::post('/contact', [PublicContactController::class, 'store']);

// ═══════════════════════════════════════════════
//  ROUTES AUTH (Breeze)
// ═══════════════════════════════════════════════
require __DIR__.'/auth.php';

// ═══════════════════════════════════════════════
//  REDIRECTION APRÈS CONNEXION
// ═══════════════════════════════════════════════
Route::get('/dashboard', function () {
    return match(auth()->user()->role) {
        'agent'        => redirect()->route('agent.dashboard'),
        'proprietaire' => redirect()->route('proprietaire.dashboard'),
        'comptable'    => redirect()->route('comptable.dashboard'),
        'admin'        => redirect()->route('admin.dashboard'),
        default        => redirect()->route('client.dashboard'),
    };
})->middleware('auth')->name('dashboard');

// ═══════════════════════════════════════════════
//  PROFIL (tous rôles authentifiés)
// ═══════════════════════════════════════════════
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ═══════════════════════════════════════════════
//  ESPACE CLIENT
// ═══════════════════════════════════════════════
Route::prefix('client')->name('client.')->middleware(['auth', 'role:client'])->group(function () {
    Route::get('/dashboard', [ClientDashboard::class, 'index'])->name('dashboard');

    Route::get('/visites', [ClientVisiteController::class, 'index'])->name('visites.index');
    Route::post('/visites', [ClientVisiteController::class, 'store'])->name('visites.store');
    Route::delete('/visites/{visite}', [ClientVisiteController::class, 'destroy'])->name('visites.destroy');

    Route::post('/favoris/{bien}', [FavoriController::class, 'toggle'])->name('favoris.toggle');
    Route::get('/favoris', [FavoriController::class, 'index'])->name('favoris.index');
});

// ═══════════════════════════════════════════════
//  ESPACE PROPRIÉTAIRE
// ═══════════════════════════════════════════════
Route::prefix('proprietaire')->name('proprietaire.')->middleware(['auth', 'role:proprietaire'])->group(function () {
    Route::get('/dashboard', [ProprietaireDashboard::class, 'index'])->name('dashboard');
    Route::resource('biens', ProprietaireBienController::class);
});

// ═══════════════════════════════════════════════
//  ESPACE AGENT
// ═══════════════════════════════════════════════
Route::prefix('agent')->name('agent.')->middleware(['auth', 'role:agent'])->group(function () {
    Route::get('/dashboard', [AgentDashboard::class, 'index'])->name('dashboard');

    Route::resource('biens', AgentBienController::class);
    Route::post('/biens/{bien}/valider', [AgentBienController::class, 'valider'])->name('biens.valider');

    Route::resource('visites', AgentVisiteController::class);
    Route::post('/visites/{visite}/confirmer', [AgentVisiteController::class, 'confirmer'])->name('visites.confirmer');
    Route::post('/visites/{visite}/finaliser', [AgentVisiteController::class, 'finaliser'])->name('visites.finaliser');
    Route::post('/visites/{visite}/annuler', [AgentVisiteController::class, 'annuler'])->name('visites.annuler');

    Route::get('/visites/{visite}/bon-visite', [AgentVisiteController::class, 'bonVisite'])->name('visites.bon-visite');
    Route::get('/transactions/{transaction}/contrat', [AgentVisiteController::class, 'contrat'])->name('transactions.contrat');
});

// ═══════════════════════════════════════════════
//  ESPACE COMPTABLE
// ═══════════════════════════════════════════════
Route::prefix('comptable')->name('comptable.')->middleware(['auth', 'role:comptable'])->group(function () {
    Route::get('/dashboard', [ComptableDashboard::class, 'index'])->name('dashboard');

    Route::get('/paiements/{paiement}/quittance', [PaiementController::class, 'quittance'])->name('paiements.quittance');
    Route::resource('paiements', PaiementController::class)->only(['index', 'store', 'destroy']);
    Route::post('/paiements/{paiement}/valider', [PaiementController::class, 'valider'])->name('paiements.valider');

    Route::resource('depenses', DepenseController::class)->only(['index', 'store', 'destroy']);

    Route::resource('reversements', ReversementController::class)->only(['index', 'store', 'destroy']);
    Route::post('/reversements/{reversement}/marquer-effectue', [ReversementController::class, 'marquerEffectue'])->name('reversements.marquer-effectue');
});

// ═══════════════════════════════════════════════
//  ESPACE ADMIN
// ═══════════════════════════════════════════════
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/restore', [AdminUserController::class, 'restore'])->name('users.restore');

    Route::get('/biens', [AdminBienController::class, 'index'])->name('biens.index');
    Route::post('/biens/{bien}/toggle-actif', [AdminBienController::class, 'toggleActif'])->name('biens.toggle-actif');
    Route::delete('/biens/{bien}', [AdminBienController::class, 'destroy'])->name('biens.destroy');

    Route::get('/messages', [MessageContactController::class, 'index'])->name('messages.index');
    Route::post('/messages/{message}/lu', [MessageContactController::class, 'marquerLu'])->name('messages.lu');
    Route::delete('/messages/{message}', [MessageContactController::class, 'destroy'])->name('messages.destroy');

    Route::get('/parametres', [ParametreController::class, 'edit'])->name('parametres.edit');
    Route::put('/parametres', [ParametreController::class, 'update'])->name('parametres.update');
});

Route::post('/chatbot', [ChatbotController::class, 'chat']);
