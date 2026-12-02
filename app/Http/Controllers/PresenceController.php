<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Models\Employe;
use App\Models\Presence;
use Illuminate\Http\Request;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $departement = $request->get('departement', 'all');

        $query = Presence::with('employe')->whereDate('date_presence', $date);

        if ($departement !== 'all') {
            $query->whereHas('employe', fn($q) => $q->where('departement', $departement));
        }

        $presences = $query->orderBy('heure_arrivee')->get();

        // Statistiques du jour sélectionné
        $totalEmployes = Employe::count();
        $nbPresents = Presence::whereDate('date_presence', $date)->where('statut', 'present')->count();
        $nbRetards = Presence::whereDate('date_presence', $date)->where('statut', 'retard')->count();
        $nbAbsents = Presence::whereDate('date_presence', $date)->where('statut', 'absent')->count();
        $nbConges = Presence::whereDate('date_presence', $date)->where('statut', 'conge')->count();

        $employes = Employe::orderBy('nom')->get();
        $departements = Employe::select('departement')->distinct()->pluck('departement')->filter();

        return view('Administrateur.presences', compact(
            'presences',
            'date',
            'departement',
            'totalEmployes',
            'nbPresents',
            'nbRetards',
            'nbAbsents',
            'nbConges',
            'employes',
            'departements'
        ));
    }

    // Enregistrer ou mettre à jour manuellement une présence / absence
    public function store(Request $request)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'date_presence' => 'required|date',
            'statut' => 'required|in:present,retard,absent,conge',
            'heure_arrivee' => 'nullable',
            'heure_depart' => 'nullable',
            'motif' => 'nullable|string|max:255',
        ]);

        Presence::updateOrCreate(
            [
                'employe_id' => $request->employe_id,
                'date_presence' => $request->date_presence,
            ],
            [
                'statut' => $request->statut,
                'heure_arrivee' => in_array($request->statut, ['present', 'retard']) ? ($request->heure_arrivee ?? '08:00:00') : null,
                'heure_depart' => in_array($request->statut, ['present', 'retard']) ? $request->heure_depart : null,
                'motif' => $request->motif,
            ]
        );

        return back()->with('success', 'Le pointage / statut a été enregistré avec succès.');
    }

    // Générer automatiquement les absents du jour (hors ceux qui ont pointé ou sont en congé approuvé)
    public function genererAbsents(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $employes = Employe::all();
        $compteur = 0;

        foreach ($employes as $emp) {
            $dejaEnregistre = Presence::where('employe_id', $emp->id)
                ->whereDate('date_presence', $date)
                ->exists();

            if ($dejaEnregistre) {
                continue;
            }

            // Vérifier si l'employé a un congé approuvé couvrant cette date
            $enConge = Conge::where('employe_id', $emp->id)
                ->where('statut', 'approuve')
                ->whereDate('date_debut', '<=', $date)
                ->whereDate('date_fin', '>=', $date)
                ->exists();

            Presence::create([
                'employe_id' => $emp->id,
                'date_presence' => $date,
                'statut' => $enConge ? 'conge' : 'absent',
                'motif' => $enConge ? 'Congé approuvé' : 'Absence non justifiée (détectée automatiquement)',
            ]);

            $compteur++;
        }

        return back()->with('success', "Vérification terminée : {$compteur} statut(s) généré(s) pour le " . \Carbon\Carbon::parse($date)->format('d/m/Y') . ".");
    }
}
