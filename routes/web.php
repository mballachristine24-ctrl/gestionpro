<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContratController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\PaieController;
use App\Http\Controllers\FichePersonnelController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\EmployeSpaceController;
use App\Http\Controllers\ManagerSpaceController;
use App\Http\Controllers\PresenceController;


// --- 1. PAGES PUBLIQUES & AUTHENTIFICATION ---
Route::get('/', fn() => view('welcome'))->name('accueil');
Route::get('/contact', fn() => view('contact'))->name('contact');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('otp.verify');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify.post');
Route::post('/verify-otp/resend', [AuthController::class, 'resendOtp'])->name('otp.resend');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirection intelligente si quelqu'un tape /dashboard
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'manager' => redirect()->route('manager.dashboard'),
        default => redirect()->route('employe.dashboard'),
    };
})->name('dashboard');


// --- 2. MODULE ADMINISTRATEUR (/admin/...) ---
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Création de compte
    Route::get('/creation-de-compte', [AuthController::class, 'showRegister'])->name('admin.register.index');
    Route::post('/creation-de-compte', [AuthController::class, 'register'])->name('admin.register.store');

    // Employés
    Route::get('/employes', [EmployeController::class, 'index'])->name('admin.employes.index');
    Route::post('/employes', [EmployeController::class, 'store'])->name('admin.employes.store');
    Route::put('/employes/{employe}', [EmployeController::class, 'update'])->name('admin.employes.update');
    Route::delete('/employes/{employe}', [EmployeController::class, 'destroy'])->name('admin.employes.destroy');

    // Contrats
    Route::get('/contrats', [ContratController::class, 'index'])->name('admin.contrats.index');
    Route::post('/contrats', [ContratController::class, 'store'])->name('admin.contrats.store');
    Route::put('/contrats/{contrat}', [ContratController::class, 'update'])->name('admin.contrats.update');
    Route::delete('/contrats/{contrat}', [ContratController::class, 'destroy'])->name('admin.contrats.destroy');

    // Congés
    Route::get('/conges', [CongeController::class, 'index'])->name('admin.conges.index');
    Route::patch('/conges/{conge}/statut', [CongeController::class, 'updateStatut'])->name('admin.conges.statut');

    // Paie
    // Paie
Route::get('/paie', [PaieController::class, 'index'])->name('admin.paie.index');
Route::post('/paie', [PaieController::class, 'store'])->name('admin.paie.store');
Route::put('/paie/{paie}', [PaieController::class, 'update'])->name('admin.paie.update');
Route::patch('/paie/{paie}/payer', [PaieController::class, 'marquerPaye'])->name('admin.paie.payer');
Route::delete('/paie/{paie}', [PaieController::class, 'destroy'])->name('admin.paie.destroy');

    // Fiches du personnel
    Route::get('/fiches-personnel', [FichePersonnelController::class, 'index'])->name('admin.fiches.index');
    Route::post('/fiches-personnel/{employe}/evaluer', [FichePersonnelController::class, 'evaluer'])->name('admin.fiches.evaluer');

   // Rapports
Route::get('/rapports', [RapportController::class, 'index'])->name('admin.rapports.index');
Route::get('/rapports/export-excel', [RapportController::class, 'exportCsv'])->name('admin.rapports.excel');
Route::get('/rapports/export-csv', [RapportController::class, 'exportCsv'])->name('admin.rapports.csv');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('admin.notifications.index');
    Route::patch('/notifications/{notification}/lu', [NotificationController::class, 'markAsRead'])->name('admin.notifications.read');
    Route::post('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])->name('admin.notifications.readAll');
});


// --- 3. MODULE MANAGER (/manager/...) ---
Route::prefix('manager')->middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/dashboard', [ManagerSpaceController::class, 'dashboard'])->name('manager.dashboard');
    Route::get('/equipe', [ManagerSpaceController::class, 'equipe'])->name('manager.equipe');
    Route::post('/equipe', [ManagerSpaceController::class, 'storeMembre'])->name('manager.equipe.store');
    Route::get('/validation', [ManagerSpaceController::class, 'validation'])->name('manager.validation');
    Route::patch('/validation/{conge}/approuver', [ManagerSpaceController::class, 'approuverConge'])->name('manager.validation.approuver');
    Route::patch('/validation/{conge}/refuser', [ManagerSpaceController::class, 'refuserConge'])->name('manager.validation.refuser');
});


// --- 4. MODULE EMPLOYÉ (/employe/...) ---
Route::prefix('employe')->middleware(['auth', 'role:employe'])->group(function () {
    Route::get('/dashboard', [EmployeSpaceController::class, 'dashboard'])->name('employe.dashboard');
    Route::post('/pointer', [EmployeSpaceController::class, 'pointer'])->name('employe.pointer');

    Route::get('/profil', [EmployeSpaceController::class, 'profil'])->name('employe.profil');
    Route::put('/profil', [EmployeSpaceController::class, 'updateProfil'])->name('employe.profil.update');
    Route::post('/contacter-rh', [EmployeSpaceController::class, 'contacterRh'])->name('employe.contacterRh');

    Route::get('/conges', [EmployeSpaceController::class, 'conges'])->name('employe.conges.index');
    Route::post('/conges', [EmployeSpaceController::class, 'storeConge'])->name('employe.conges.store');

    Route::get('/documents', [EmployeSpaceController::class, 'documents'])->name('employe.documents');

    Route::get('/notifications', [EmployeSpaceController::class, 'notifications'])->name('employe.notifications.index');
    Route::patch('/notifications/{notification}/lu', [EmployeSpaceController::class, 'markNotificationRead'])->name('employe.notifications.read');
});
    // Création de compte
    Route::get('/creation-de-compte', [AuthController::class, 'showRegister'])->name('admin.register.index');
    Route::post('/creation-de-compte', [AuthController::class, 'register'])->name('admin.register.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/contact', function () {
    return view('contact'); // vérifiez le nom exact de votre vue contact.blade.php
})->name('contact');

Route::post('/contact', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'nom' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);

    return back()->with('success', 'Votre message a bien été envoyé !');
})->name('contact.send');

// Réinitialisation de mot de passe par code OTP
Route::get('/mot-de-passe-oublie', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/mot-de-passe-oublie', [AuthController::class, 'sendResetOtp'])->name('password.email');
Route::get('/reinitialiser-mot-de-passe', [AuthController::class, 'showResetPassword'])->name('password.reset.form');
Route::post('/reinitialiser-mot-de-passe', [AuthController::class, 'resetPassword'])->name('password.update');


    // Gestion des Présences et Absences
  Route::get('/admin/presences', [PresenceController::class, 'index'])->name('admin.presences.index');
Route::post('/admin/presences', [PresenceController::class, 'store'])->name('admin.presences.store');
Route::post('/admin/presences/generer-absents', [PresenceController::class, 'genererAbsents'])->name('admin.presences.genererAbsents');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
