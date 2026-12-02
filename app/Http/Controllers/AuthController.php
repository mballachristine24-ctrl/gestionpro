<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // --- 1. AFFICHAGE DES PAGES ---
    public function showLogin()
    {
        return view('Connexion.login');
    }

    public function showRegister()
    {
        return view('Administrateur.creationdecompte');
    }

    public function showVerifyOtp()
    {
        if (!session('otp_email')) {
            return redirect()->route('login');
        }
        return view('Connexion.verificationotp');
    }

    // --- 2. CRÉATION DE COMPTE PAR L'ADMIN + LIAISON EMPLOYÉ + ENVOI DES IDENTIFIANTS ---
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,manager,employe',
            'password' => 'nullable|min:6',
        ]);

        $plainPassword = $request->filled('password') ? $request->password : Str::random(10);
        $otp = rand(100000, 999999);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => $request->role,
            'otp_code' => $otp,
            'otp_expires_at' => now()->addHours(24),
            'is_verified' => false,
        ]);

        // Relie automatiquement le compte utilisateur à la fiche employé existante via l'email
        $employe = Employe::where('email', $user->email)->first();
        if ($employe) {
            $employe->update(['user_id' => $user->id]);
        }

        $messageEmail = "Bonjour {$user->name},\n\n"
            . "Votre compte ({$user->role}) a été créé par l'administrateur.\n"
            . "Voici vos identifiants de connexion :\n"
            . "- Email : {$user->email}\n"
            . "- Mot de passe temporaire : {$plainPassword}\n"
            . "- Code de vérification OTP : {$otp}\n\n"
            . "Lors de votre première connexion, saisissez ce code OTP pour activer votre accès.";

        Log::info("NOUVEAU COMPTE CRÉÉ :\n" . $messageEmail);

        try {
            Mail::raw($messageEmail, function ($message) use ($user) {
                $message->to($user->email)->subject('Vos identifiants de connexion - GestionPro');
            });
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Erreur SMTP : ' . $e->getMessage()]);
        }

        return back()->with('success', "Le compte ({$user->role}) de {$user->name} a été créé et les identifiants ont été envoyés à {$user->email} !");
    }

    // --- 3. VÉRIFICATION DU CODE OTP ---
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|digits:6',
        ]);

        $email = session('otp_email');
        $user = User::where('email', $email)->first();

        if (!$user || $user->otp_code !== $request->otp_code) {
            return back()->withErrors(['otp_code' => 'Code OTP invalide.']);
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp_code' => 'Ce code OTP a expiré.']);
        }

        $user->update([
            'is_verified' => true,
            'otp_code' => null,
            'otp_expires_at' => null,
            'email_verified_at' => now(),
        ]);

        session()->forget('otp_email');

        return redirect()->route('login')->with('success', 'Votre compte est vérifié ! Vous pouvez vous connecter.');
    }

    // --- 3 bis. RENVOYER UN NOUVEAU CODE OTP ---
    public function resendOtp()
    {
        $email = session('otp_email');

        if (!$email) {
            return redirect()->route('login')->withErrors(['email' => 'Session expirée, veuillez vous reconnecter.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Utilisateur introuvable.']);
        }

        $otp = rand(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addHours(24),
        ]);

        $messageEmail = "Bonjour {$user->name},\n\n"
            . "Voici votre nouveau code de vérification OTP pour activer votre compte GestionPro : {$otp}\n\n"
            . "Ce code est valable pendant 24 heures.";

        try {
            Mail::raw($messageEmail, function ($message) use ($user) {
                $message->to($user->email)->subject('Nouveau code de vérification OTP - GestionPro');
            });
        } catch (\Exception $e) {
            return back()->withErrors(['otp_code' => 'Erreur SMTP : ' . $e->getMessage()]);
        }

        return back()->with('success', "Un nouveau code OTP a été envoyé à {$user->email} !");
    }

    // --- 4. CONNEXION ET REDIRECTION SELON LE RÔLE ---
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && !$user->is_verified) {
            session(['otp_email' => $user->email]);
            return redirect()->route('otp.verify')->withErrors(['email' => 'Veuillez d’abord vérifier votre code OTP.']);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return match (Auth::user()->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'manager' => redirect()->route('manager.dashboard'),
                default => redirect()->route('employe.dashboard'),
            };
        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects.',
        ])->onlyInput('email');
    }

    // --- 5. MOT DE PASSE OUBLIÉ ---
    public function showForgotPassword()
    {
        return view('Connexion.forgot-password');
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Aucun compte GestionPro n\'est associé à cette adresse e-mail.',
        ]);

        $user = User::where('email', $request->email)->first();
        $otp = rand(100000, 999999);

        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(15),
        ]);

        $messageEmail = "Bonjour {$user->name},\n\n"
            . "Vous avez demandé la réinitialisation de votre mot de passe sur GestionPro.\n"
            . "Votre code de sécurité à 6 chiffres est : {$otp}\n\n"
            . "Ce code est valable pendant 15 minutes.\n"
            . "Si vous n'êtes pas à l'origine de cette demande, ignorez simplement ce message.";

        try {
            Mail::raw($messageEmail, function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Code de réinitialisation de mot de passe - GestionPro');
            });
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Erreur lors de l\'envoi de l\'e-mail : ' . $e->getMessage()]);
        }

        session(['reset_email' => $user->email]);

        return redirect()->route('password.reset.form')
            ->with('success', 'Un code de réinitialisation à 6 chiffres vient d\'être envoyé à votre adresse e-mail.');
    }

    public function showResetPassword()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request');
        }

        return view('Connexion.reset-password', [
            'email' => session('reset_email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp_code' => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'otp_code.digits' => 'Le code OTP doit contenir exactement 6 chiffres.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 6 caractères.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->otp_code !== $request->otp_code) {
            return back()->withErrors(['otp_code' => 'Le code de sécurité saisi est incorrect.'])->withInput();
        }

        if ($user->otp_expires_at && now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp_code' => 'Ce code a expiré. Veuillez recommencer la demande.'])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
            'otp_code' => null,
            'otp_expires_at' => null,
            'is_verified' => true,
        ]);

        session()->forget('reset_email');

        return redirect()->route('login')
            ->with('success', 'Votre mot de passe a été modifié avec succès ! Vous pouvez maintenant vous connecter.');
    }

    // --- 6. DÉCONNEXION ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Vous avez été déconnecté avec succès.');
    }
}
