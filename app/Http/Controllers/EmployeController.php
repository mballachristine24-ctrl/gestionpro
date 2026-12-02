<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\Employe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EmployeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employe::with(['user', 'contrats']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('poste', 'like', "%{$search}%");
            });
        }

        if ($request->filled('departement')) {
            $query->where('departement', $request->departement);
        }

        $employes = $query->latest()->get();

        return view('Administrateur.employés', compact('employes'));
    }

    public function store(Request $request)
    {
        $hasEmailCol = Schema::hasColumn('employes', 'email');

        $rules = [
            'nom_complet' => 'required|string|max:255',
            'email' => $hasEmailCol ? 'required|email|unique:employes,email' : 'required|email',
            'poste' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'type_contrat' => 'required|string',
            'statut' => 'required|string',
            'photo' => 'nullable|image|max:2048',
        ];

        $request->validate($rules);

        $parts = explode(' ', trim($request->nom_complet), 2);
        $nom = $parts[0];
        $prenom = $parts[1] ?? '';

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('employes', 'public');
        }

        // Rattache automatiquement un user existant s'il a déjà été créé, sinon null
        $existingUser = User::where('email', $request->email)->first();

        $employeData = [
            'user_id' => $existingUser ? $existingUser->id : null,
            'matricule' => 'EMP-' . strtoupper(Str::random(5)),
            'nom' => $nom,
            'prenom' => $prenom,
            'poste' => $request->poste,
            'departement' => $request->departement,
            'date_embauche' => now(),
            'photo' => $photoPath,
        ];

        if ($hasEmailCol) {
            $employeData['email'] = $request->email;
        }

        $employe = Employe::create($employeData);

        Contrat::create([
            'employe_id' => $employe->id,
            'type_contrat' => $request->type_contrat,
            'date_debut' => now(),
            'salaire_base' => 0,
            'statut' => $request->statut,
        ]);

        return back()->with('success', "La fiche administrative de {$request->nom_complet} a été ajoutée avec succès !");
    }

    public function update(Request $request, Employe $employe)
    {
        $hasEmailCol = Schema::hasColumn('employes', 'email');

        $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email' => 'required|email' . ($employe->user_id ? '|unique:users,email,' . $employe->user_id : ''),
            'poste' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'type_contrat' => 'required|string',
            'statut' => 'required|string',
        ]);

        $parts = explode(' ', trim($request->nom_complet), 2);
        $nom = $parts[0];
        $prenom = $parts[1] ?? '';

        // 1. Mise à jour du compte utilisateur uniquement s'il existe déjà
        if ($employe->user) {
            $employe->user->update([
                'name' => $request->nom_complet,
                'email' => $request->email,
            ]);
        }

        // 2. Mise à jour de la fiche employé
        $updateData = [
            'nom' => $nom,
            'prenom' => $prenom,
            'poste' => $request->poste,
            'departement' => $request->departement,
        ];

        if ($hasEmailCol) {
            $updateData['email'] = $request->email;
        }

        $employe->update($updateData);

        // 3. Mise à jour du dernier contrat
        $dernierContrat = $employe->contrats->last();
        if ($dernierContrat) {
            $dernierContrat->update([
                'type_contrat' => $request->type_contrat,
                'statut' => $request->statut,
            ]);
        }

        return back()->with('success', 'Les informations de l’employé ont été modifiées avec succès !');
    }

    public function destroy(Employe $employe)
    {
        if ($employe->user) {
            $employe->user->delete();
        }
        $employe->delete();

        return back()->with('success', 'Employé supprimé avec succès.');
    }
}
