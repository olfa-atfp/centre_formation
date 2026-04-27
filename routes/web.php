<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\ApprenantController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\SessionFormationController;
use App\Http\Controllers\InscriptionController;

// ── Page d'accueil ────────────────────────────────────────────────────────────
//Route::get('/', fn () => view('welcome'));

// ── Auth (Breeze) ─────────────────────────────────────────────────────────────
require __DIR__.'/auth.php';

// ── Routes authentifiées ──────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard commun (redirige selon le rôle)
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isAdministrateur()) return redirect()->route('admin.dashboard');
        if ($user->isFormateur())      return redirect()->route('formateur.dashboard');
        return redirect()->route('apprenant.dashboard');
    })->name('dashboard');

    // ════════════════════════════════════════════════════════════════════
    //  ADMINISTRATEUR
    // ════════════════════════════════════════════════════════════════════
    Route::middleware('role:administrateur')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');

        // Gestion des rôles
        Route::resource('roles', RoleController::class);

        // Gestion des utilisateurs + changement de rôle
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/changer-role', [UserController::class, 'changerRole'])
             ->name('users.changer-role');

        // Gestion des formateurs
        Route::resource('formateurs', FormateurController::class)->except(['create', 'store']);
        Route::get('formateurs/{formateur}/apprenants', [FormateurController::class, 'apprenants'])
             ->name('formateurs.apprenants');

        // Gestion des apprenants
        Route::resource('apprenants', ApprenantController::class)->except(['create', 'store']);

        // Gestion des formations
        //Cette méthode crée automatiquement toutes les routes RESTful pour le contrôleur FormationController: pour le CRUD standard, très pratique.
        //Les routes générées sont :
       // | Méthode HTTP | URL                          | Action du controller | Nom de la route    |
       // | ------------ | ---------------------------- | -------------------- | ------------------ |
       // | GET          | /formations                  | index                | formations.index   |
       // | GET          | /formations/create           | create               | formations.create  |
       // | POST         | /formations                  | store                | formations.store   |
       // | GET          | /formations/{formation}      | show                 | formations.show    |
       // | GET          | /formations/{formation}/edit | edit                 | formations.edit    |
       // | PUT/PATCH    | /formations/{formation}      | update               | formations.update  |
       // | DELETE       | /formations/{formation}      | destroy              | formations.destroy |

        Route::resource('formations', FormationController::class);
        Route::get('formations/{formation}/sessions', [FormationController::class, 'sessionsActives'])
             ->name('formations.sessions');

        // Gestion des sessions
        Route::resource('sessions', SessionFormationController::class);
        Route::patch('sessions/{session}/ouvrir',  [SessionFormationController::class, 'ouvrir'])->name('sessions.ouvrir');
        Route::patch('sessions/{session}/fermer',  [SessionFormationController::class, 'fermer'])->name('sessions.fermer');
        Route::post('sessions/{session}/notifier', [SessionFormationController::class, 'notifierParticipants'])->name('sessions.notifier');

        // Gestion des inscriptions
        Route::resource('inscriptions', InscriptionController::class);
        Route::patch('inscriptions/{inscription}/valider',      [InscriptionController::class, 'valider'])->name('inscriptions.valider');
        Route::patch('inscriptions/{inscription}/annuler',      [InscriptionController::class, 'annuler'])->name('inscriptions.annuler');
        Route::patch('inscriptions/{inscription}/refuser',      [InscriptionController::class, 'refuser'])->name('inscriptions.refuser');
        Route::patch('inscriptions/{inscription}/marquer-payee',[InscriptionController::class, 'marquerPayee'])->name('inscriptions.marquer-payee');
    });

    // ════════════════════════════════════════════════════════════════════
    //  FORMATEUR
    // ════════════════════════════════════════════════════════════════════
   Route::middleware('role:formateur')->prefix('formateur')->name('formateur.')->group(function () {

    Route::get('/dashboard', fn () => view('formateurs.dashboard'))->name('dashboard');

    // Profil
    Route::get('profil',       [FormateurController::class, 'monProfil'])->name('profil');
    Route::put('profil',       [FormateurController::class, 'updateProfil'])->name('profil.update');

    // Sessions assignées
    Route::get('mes-sessions', [FormateurController::class, 'mesSessions'])->name('mes-sessions');

    
    Route::get('mes-apprenants', [FormateurController::class, 'mesApprenants'])->name('mes-apprenants');

    // Valider / refuser une inscription
    Route::patch('inscriptions/{inscription}/valider', [InscriptionController::class, 'valider'])
         ->name('inscriptions.valider');
    Route::patch('inscriptions/{inscription}/refuser', [InscriptionController::class, 'refuser'])
         ->name('inscriptions.refuser');
});

    // ════════════════════════════════════════════════════════════════════
    //  APPRENANT
    // ════════════════════════════════════════════════════════════════════
    Route::middleware('role:apprenant')->prefix('apprenant')->name('apprenant.')->group(function () {

        Route::get('/dashboard', [ApprenantController::class, 'dashboard'])->name('dashboard');

        // Profil
        Route::get('profil',          [ApprenantController::class, 'monProfil'])->name('profil');
        Route::put('profil',          [ApprenantController::class, 'updateProfil'])->name('profil.update');

        // Catalogue et inscriptions
        Route::get('catalogue',       [ApprenantController::class, 'catalogue'])->name('catalogue');
        Route::get('mes-inscriptions',[ApprenantController::class, 'mesInscriptions'])->name('mes-inscriptions');

        // S'inscrire / annuler une inscription
        Route::post('inscrire',       [InscriptionController::class, 'sInscrire'])->name('inscrire');
        Route::patch('inscriptions/{inscription}/annuler',
                     [InscriptionController::class, 'annulerMaInscription'])->name('inscriptions.annuler');
    });
});
// ════════════════════════════════════════════════════════════════════
    // inscription
    // ════════════════════════════════════════════════════════════════════
Route::get('/apprenant/inscrire/{session}', [InscriptionController::class, 'showForm'])
     ->name('apprenant.inscrire.form')
     ->middleware('auth');

Route::post('/apprenant/inscrire', [InscriptionController::class, 'inscrire'])
     ->name('apprenant.inscrire')
     ->middleware('auth');
// ════════════════════════════════════════════════════════════════════
    // FRONT
    // ════════════════════════════════════════════════════════════════════
Route::get('/',[FrontController::class,'index'])
        ->name('index');

Route::get('/about',[FrontController::class,'about'])
        ->name('about');

Route::get('/course',[FrontController::class,'course'])
        ->name('course');

Route::get('/contact',[FrontController::class,'contact'])
        ->name('contact');

Route::get('/team',[FrontController::class,'team'])
        ->name('team');

Route::get('/testimonial',[FrontController::class,'testimonial'])
        ->name('testimonial');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::get('/formations/{formation}', [FormationController::class, 'showPublic'])
     ->name('formation.show');