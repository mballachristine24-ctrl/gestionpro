<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Models\Employe;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Presence;


class EmployeSpaceController extends Controller
{
    private function getEmployeConnecte()
    {
        $user = Auth::user();
        $employe = Employe::where('user_id', $user->id)->first();

        // Si le compte a été créé via "Création de compte" sans fiche employé encore liée, on la crée automatiquement
        if (!$employe) {
            $partiesNom = explode(' ', trim($user->name), 2);
            $employe = Employe::create([
                'user_id' => $user->id,
                'matricule' => 'EMP-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'nom' => $partiesNom[0],
                'prenom' => $partiesNom[1] ?? '',
                'poste' => 'Collaborateur',
                'departement' => 'Général',
                'date_embauche' => now(),
                'solde_conges' => 25,
            ]);
        }

        return $employe;
    }
        public function dashboard()
    {
        $employe = $this->getEmployeConnecte();

        $presenceAujourdhui = DB::table('presences')
            ->where('employe_id', $employe->id)
            ->whereDate('date_presence', now()->toDateString())
            ->first();

        $presenceJour = $presenceAujourdhui;
        $contratActuel = $employe->contrats()->latest()->first();
        $dernierContrat = $contratActuel;
        $dernieresPaies = $employe->paies()->latest()->take(3)->get();
        $dernierePaie = $dernieresPaies->first();
        $dernierBulletin = $dernierePaie;

        $congesPris = $employe->conges()
            ->where('statut', 'approuve')
            ->sum('nombre_jours');

        $congesEnAttente = $employe->conges()->where('statut', 'en_attente')->count();
        $derniersConges = $employe->conges()->latest()->take(3)->get();
        $nbNotificationsNonLues = Notification::where('user_id', Auth::id())->where('lu', false)->count();

        return view('Employés.tableaudebord', compact(
            'employe',
            'presenceAujourdhui',
            'presenceJour',
            'contratActuel',
            'dernierContrat',
            'dernieresPaies',
            'dernierePaie',
            'dernierBulletin',
            'congesPris',
            'congesEnAttente',
            'derniersConges',
            'nbNotificationsNonLues'
        ));
    }

    public function pointer()
    {
        $employe = $this->getEmployeConnecte();
        $aujourdhui = now()->toDateString();
        $heureActuelle = now()->format('H:i:s');

        $presence = Presence::where('employe_id', $employe->id)
            ->whereDate('date_presence', $aujourdhui)
            ->first();

        // 1. Cas où l'employé n'a pas encore pointé aujourd'hui (Arrivée)
        if (!$presence) {
            // Seuil officiel : 08h30 (30 min de tolérance après 08h00)
            $estEnRetard = $heureActuelle > '08:30:00';
            $statut = $estEnRetard ? 'retard' : 'present';

            $motif = null;
            if ($estEnRetard) {
                $minutesRetard = \Carbon\Carbon::parse('08:00:00')->diffInMinutes(\Carbon\Carbon::parse($heureActuelle));
                $motif = "Arrivée à " . now()->format('H\hi') . " ({$minutesRetard} min de retard)";
            }

            Presence::create([
                'employe_id' => $employe->id,
                'date_presence' => $aujourdhui,
                'heure_arrivee' => $heureActuelle,
                'statut' => $statut,
                'motif' => $motif,
            ]);

            if ($estEnRetard) {
                return back()->with('success', 'Arrivée pointée à ' . now()->format('H:i') . ' (enregistrée comme retard après 08h30).');
            }

            return back()->with('success', 'Votre arrivée a bien été pointée à ' . now()->format('H:i') . ' !');
        }

        // 2. Cas où l'employé est déjà marqué en congé ou absent aujourd'hui
        if (in_array($presence->statut, ['absent', 'conge'])) {
            return back()->with('success', 'Votre statut du jour est déjà enregistré (' . $presence->statut . ').');
        }

        // 3. Cas où l'arrivée est faite mais pas encore le départ
        if (!$presence->heure_depart) {
            $presence->update([
                'heure_depart' => $heureActuelle,
            ]);

            return back()->with('success', 'Votre départ a bien été pointé à ' . now()->format('H:i') . ' !');
        }

        return back()->with('success', 'Votre journée est déjà pointée.');
    }


        

    // public function storeConge(Request $request)
    // {
    //     $request->validate([
    //         'type_conge' => 'required|string|max:50',
    //         'date_debut' => 'required|date',
    //         'date_fin' => 'required|date|after_or_equal:date_debut',
    //         'motif' => 'required|string|max:500',
    //     ]);

        // $employe = $this->getEmployeConnecte();
        // $debut = Carbon::parse($request->date_debut);
        // $fin = Carbon::parse($request->date_fin);
        // $nbJours = $debut->diffInDays($fin) + 1;

        // Conge::create([
        //     'employe_id' => $employe->id,
        //     'type_conge' => $request->type_conge,
        //     'date_debut' => $request->date_debut,
        //     'date_fin' => $request->date_fin,
        //     'nb_jours' => $nbJours,
        //     'motif' => $request->motif,
        //     'statut' => 'en_attente',
        // ]);

        // Notifier tous les administrateurs
        // $admins = User::where('role', 'admin')->get();
        // foreach ($admins as $admin) {
        //     Notification::create([
        //         'user_id' => $admin->id,
        //         'titre' => 'Nouvelle demande de congé',
        //         'message' => "{$employe->nom} {$employe->prenom} a soumis une demande de {$nbJours} jour(s) ({$request->type_conge}).",
        //         'type' => 'conge',
        //     ]);
        // }

    //     return back()->with('success', 'Votre demande de congé a été soumise avec succès !');
    // }
        public function profil()
    {
        $employe = $this->getEmployeConnecte();
        $contratActuel = $employe->contrats()->latest()->first();

        return view('Employés.monprofil', compact('employe', 'contratActuel'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'telephone' => 'nullable|string|max:30',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $employe = $this->getEmployeConnecte();

        if ($request->hasFile('photo')) {
            $cheminPhoto = $request->file('photo')->store('photos_employes', 'public');
            $employe->photo = $cheminPhoto;
        }

        $employe->telephone = $request->telephone;
        $employe->adresse = $request->adresse;
        $employe->save();

        return back()->with('success', 'Vos informations personnelles ont été mises à jour !');
    }

    public function contacterRh(Request $request)
    {
        $request->validate([
            'sujet' => 'required|string|max:120',
            'message' => 'required|string|max:1000',
        ]);

        $employe = $this->getEmployeConnecte();

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'titre' => "Message RH de {$employe->nom} {$employe->prenom} : {$request->sujet}",
                'message' => $request->message,
                'type' => 'info',
            ]);
        }

        return back()->with('success', 'Votre message a bien été envoyé au service RH !');
    }

        public function conges()
    {
        $employe = $this->getEmployeConnecte();
        $mesConges = $employe->conges()->latest()->get();

        $soldeRestant = $employe->solde_conges ?? 25;

        // Calcul du total de jours pris à partir de date_debut et date_fin
        $joursPris = $employe->conges()
            ->where('statut', 'approuve')
            ->get()
            ->sum(function ($c) {
                return Carbon::parse($c->date_debut)->diffInDays(Carbon::parse($c->date_fin)) + 1;
            });

        $demandesEnAttente = $employe->conges()->where('statut', 'en_attente')->count();

        return view('Employés.mescongés', compact(
            'employe',
            'mesConges',
            'soldeRestant',
            'joursPris',
            'demandesEnAttente'
        ));
    }

        public function storeConge(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'motif' => 'required|string|max:500',
        ]);

        $typeConge = $request->input('type_conge') ?? $request->input('type') ?? 'Congés payés';

        $employe = $this->getEmployeConnecte();
        $debut = Carbon::parse($request->date_debut);
        $fin = Carbon::parse($request->date_fin);
        $nbJours = $debut->diffInDays($fin) + 1;

               Conge::create([
            'employe_id' => $employe->id,
            'type' => $typeConge,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'nombre_jours' => $nbJours,
            'motif' => $request->motif,
            'statut' => 'en_attente',
        ]);


        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'titre' => 'Nouvelle demande de congé',
                'message' => "{$employe->nom} {$employe->prenom} a soumis une demande de {$nbJours} jour(s) ({$typeConge}).",
                'type' => 'conge',
            ]);
                    $debut = Carbon::parse($request->date_debut);
        $fin = Carbon::parse($request->date_fin);
        $nbJours = $request->input('nombre_jours')
            ?? $request->input('nb_jours')
            ?? ($debut->diffInDays($fin) + 1);

        }

        return back()->with('success', 'Votre demande de congé a été soumise avec succès !');
    }

        public function documents()
    {
        $employe = $this->getEmployeConnecte();
        $bulletins = $employe->paies()->latest()->get();
        $contrats = $employe->contrats()->latest()->get();
        $totalDocs = $bulletins->count() + $contrats->count();

        return view('Employés.mesdocuments', compact('employe', 'bulletins', 'contrats', 'totalDocs'));
    }

        public function notifications(Request $request)
    {
        $user = Auth::user();
        $query = Notification::where('user_id', $user->id);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('titre', 'like', "%$s%")
                  ->orWhere('message', 'like', "%$s%");
            });
        }

        $toutesNotifs = $query->latest()->get();

        $nbNonLues = Notification::where('user_id', $user->id)->where('lu', false)->count();
        $nbConges = Notification::where('user_id', $user->id)->where('type', 'conge')->count();
        $nbTotal = Notification::where('user_id', $user->id)->count();

        $aujourdhui = $toutesNotifs->filter(fn($n) => $n->created_at->isToday());
        $plusAncien = $toutesNotifs->filter(fn($n) => !$n->created_at->isToday());

        return view('Employés.notification', compact(
            'nbNonLues',
            'nbConges',
            'nbTotal',
            'aujourdhui',
            'plusAncien'
        ));
    }

    public function markNotificationRead(Notification $notification)
    {
        if ($notification->user_id === Auth::id()) {
            $notification->update(['lu' => true]);
        }

        return back()->with('success', 'Notification marquée comme lue.');
    }

};

