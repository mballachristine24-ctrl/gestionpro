<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\Employe;
use Illuminate\Http\Request;

class ContratController extends Controller
{
    public function index(Request $request)
    {
        $query = Contrat::with('employe');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employe', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%");
            })->orWhere('type_contrat', 'like', "%{$search}%");
        }

        if ($request->expiration === 'indetermine') {
            $query->whereNull('date_fin');
        } elseif ($request->expiration === 'determine') {
            $query->whereNotNull('date_fin');
        }

        $contrats = $query->latest()->get();
        $employes = Employe::orderBy('nom')->get();

        return view('Administrateur.contrats', compact('contrats', 'employes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employe_id' => 'required|exists:employes,id',
            'type_contrat' => 'required|string|max:100',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'salaire_base' => 'nullable|numeric|min:0',
            'statut' => 'required|string',
        ]);

        Contrat::create([
            'employe_id' => $request->employe_id,
            'type_contrat' => $request->type_contrat,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'salaire_base' => $request->salaire_base ?? 0,
            'statut' => $request->statut,
        ]);

        return back()->with('success', 'Le contrat a été enregistré avec succès !');
    }

    public function update(Request $request, Contrat $contrat)
    {
        $request->validate([
            'type_contrat' => 'required|string|max:100',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'salaire_base' => 'nullable|numeric|min:0',
            'statut' => 'required|string',
        ]);

        $contrat->update([
            'type_contrat' => $request->type_contrat,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'salaire_base' => $request->salaire_base ?? 0,
            'statut' => $request->statut,
        ]);

        return back()->with('success', 'Le contrat a été modifié avec succès !');
    }

    public function destroy(Contrat $contrat)
    {
        $contrat->delete();
        return back()->with('success', 'Contrat supprimé avec succès.');
    }
}
