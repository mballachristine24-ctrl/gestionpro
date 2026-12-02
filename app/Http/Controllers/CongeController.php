<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CongeController extends Controller
{
    public function index(Request $request)
    {
        $query = Conge::with('employe.user');

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $conges = $query->latest()->get();

        return view('Administrateur.congés', compact('conges'));
    }

    public function updateStatut(Request $request, Conge $conge)
    {
        $request->validate([
            'statut' => 'required|in:approuve,refuse',
            'commentaire_validation' => $request->statut === 'refuse'
                ? 'required|string|max:500'
                : 'nullable|string|max:500',
        ]);

        $conge->update([
            'statut' => $request->statut,
            'valide_par' => Auth::id(),
            'commentaire_validation' => $request->commentaire_validation,
        ]);

        // Notification automatique à l'employé
        if ($conge->employe && $conge->employe->user_id) {
            $etat = $request->statut === 'approuve' ? 'approuvée' : 'refusée';
            Notification::create([
                'user_id' => $conge->employe->user_id,
                'titre' => "Demande de congé {$etat}",
                'message' => "Votre demande de congé ({$conge->type_conge}) du {$conge->date_debut} au {$conge->date_fin} a été {$etat}.",
                'type' => 'conge',
            ]);
        }

        $msg = $request->statut === 'approuve'
            ? 'La demande de congé a été approuvée !'
            : 'La demande de congé a été refusée.';

        return back()->with('success', $msg);
    }
}
