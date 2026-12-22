<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\MedecinController; 
use App\Http\Middleware\RoleMiddleware; 


Route::get('/', [UserController::class,'loginForm'])->name('login');
Route::get('/register', [UserController::class,'registerForm'])->name('register');
Route::post('/register', [UserController::class,'register']);

Route::get('/login', [UserController::class,'loginForm'])->name('login');
Route::post('/login', [UserController::class,'login']);

Route::get('/logout', [UserController::class,'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [RendezVousController::class,'index'])->name('user.dashboard');
    
    Route::get('/rendezvous/create', [RendezVousController::class,'create'])->name('rdv.create');
    Route::post('/rendezvous/store', [RendezVousController::class,'store'])->name('rdv.store');
    
    Route::delete('/rendezvous/{id}', [RendezVousController::class,'destroy'])->name('rdv.delete');

    Route::get('/paiement/recu/{rdv}', [RendezVousController::class, 'showRecu'])->name('paiement.recu');
    
});

Route::middleware(['auth', RoleMiddleware::class . ':secretaire'])->group(function () {
    
    Route::get('/secretariat', [RendezVousController::class,'secretariatIndex'])->name('dashboard');

    Route::get('/secretariat/medecins', [MedecinController::class, 'index'])->name('medecin.index'); 
    Route::post('/medecin/store', [MedecinController::class,'storeMedecin'])->name('medecin.store'); 
    Route::delete('/medecin/{id}', [MedecinController::class, 'destroyMedecin'])->name('medecin.delete');

    Route::get('/secretariat/specialites', [MedecinController::class, 'indexSpecialite'])->name('specialite.index');
    Route::post('/specialite/store', [MedecinController::class, 'storeSpecialite'])->name('specialite.store');
    Route::delete('/specialite/{id}', [MedecinController::class, 'destroySpecialite'])->name('specialite.delete');

    Route::post('/rendezvous/accept/{id}', [RendezVousController::class, 'acceptRdv'])->name('rdv.accept');
    Route::post('/rendezvous/refuse/{id}', [RendezVousController::class, 'refuseRdv'])->name('rdv.refuse');

    Route::post('/paiement/store/{rdv}', [RendezVousController::class, 'storePaiement'])->name('paiement.store');
}); 

Route::get('/api/medecins/{specialiteId}', [RendezVousController::class, 'getMedecinsBySpecialite'])->name('api.medecins');