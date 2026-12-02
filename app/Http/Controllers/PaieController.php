<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Notification;
use App\Models\Paie;
use Illuminate\Http\Request;

class PaieController extends Controller
{
    public function index()
    {
        $paies = Paie::with('employe')->latest()->get();
        $employes = Employe::orderBy('nom')->get();

        return view('Administrateur.paie', compact('paies', 'employes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'mois' => 'required|string|max:20',
            'salaire_base' => 'required|numeric|min:0',
            'primes' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'statut' => 'required|in:en_attente,paye',
        ]);

        $primes = $request->primes ?? 0;
        $retenues = $request->deductions ?? 0;
        $netAPayer = max(0, ($request->salaire_base + $primes) - $retenues);

        $paie = new Paie();
        $paie->employe_id = $request->employe_id;
        $paie->mois = $request->mois;
        $paie->salaire_base = $request->salaire_base;
        $paie->primes = $primes;
        $paie->retenues = $retenues;
        $paie->salaire_net = $netAPayer;
        $paie->statut = $request->statut;
        $paie->date_paiement = $request->statut === 'paye' ? now() : null;
        $paie->save();

        // Notification à l'employé si la paie est validée/payée
        if ($request->statut === 'paye' && $paie->employe && $paie->employe->user_id) {
            Notification::create([
                'user_id' => $paie->employe->user_id,
                'titre' => 'Bulletin de paie disponible',
                'message' => "Votre fiche de paie pour le mois {$request->mois} (" . number_format($netAPayer, 0, ',', ' ') . " FCFA) a été émise.",
                'type' => 'paie',
            ]);
        }

        return back()->with('success', 'La fiche de paie a été générée avec succès !');
    }

   public function update(Request $request, Paie $paie)
{
    $request->validate([
        'mois' => 'required|string|max:50',
        'salaire_base' => 'required|numeric|min:0',
        'primes' => 'nullable|numeric|min:0',
        'retenues' => 'nullable|numeric|min:0',
        'statut' => 'required|in:en_attente,paye',
    ]);

    $primes = $request->primes ?? 0;
    $retenues = $request->retenues ?? 0;
    $salaireNet = ($request->salaire_base + $primes) - $retenues;

    $paie->update([
        'mois' => $request->mois,
        'salaire_base' => $request->salaire_base,
        'primes' => $primes,
        'retenues' => $retenues,
        'salaire_net' => $salaireNet,
        'statut' => $request->statut,
    ]);

    return back()->with('success', 'Bulletin de paie mis à jour !');
}

public function destroy(Paie $paie)
{
    $paie->delete();
    return back()->with('success', 'Bulletin de paie supprimé.');
}
}