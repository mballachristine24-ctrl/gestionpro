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
use Illuminate\Support\Facades\Hash;

class ManagerSpaceController extends Controller
{
    /**
     * Récupère le département du manager connecté (par relation user_id, puis par email en secours)
     */
    private function getDepartementManager()
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        // 1. Recherche via la relation user_id
        $employe = Employe::where('user_id', $user->id)->first();

        // 2. Secours : recherche via l'email si user_id n'avait pas encore été relié
        if (!$employe && $user->email) {
            $employe = Employe::where('email', $user->email)->first();
            if ($employe) {
                $employe->update(['user_id' => $user->id]);
            }
        }

        return ($employe && !empty($employe->departement))
            ? trim($employe->departement)
            : null;
    }

    public function dashboard()
    {
        $departement = $this->getDepartementManager();

        // IDs et effectif des employés appartenant uniquement au département du manager
        $membresQuery = Employe::query();
        if ($departement) {
            $membresQuery->where('departement', $departement);
        } else {
            $membresQuery->whereRaw('1 = 0');
        }

        $membresIds = (clone $membresQuery)->pluck('id');
        $effectifActif = $membresIds->count();

        // Congés approuvés actuellement en cours aujourd'hui dans ce département
        $congesEnCours = Conge::whereIn('employe_id', $membresIds)
            ->where('statut', 'approuve')
            ->whereDate('date_debut', '<=', today())
            ->whereDate('date_fin', '>=', today())
            ->count();

        // Demandes de congés en attente de validation dans ce département
        $validationsEnAttente = Conge::whereIn('employe_id', $membresIds)
            ->where('statut', 'en_attente')
            ->count();

        // Employés du département ayant pointé leur arrivée aujourd'hui
        $presentsSurSite = DB::table('presences')
            ->whereIn('employe_id', $membresIds)
            ->whereDate('date_presence', today())
            ->count();

        // Employés du département disponibles mais non encore pointés / en télétravail
        $enTeletravailOuAutre = max(0, $effectifActif - $presentsSurSite - $congesEnCours);

        // Flux d'activité récente filtré par département
        $dernieresDemandes = Conge::with('employe')
            ->whereIn('employe_id', $membresIds)
            ->latest()
            ->take(2)
            ->get();

        $derniersPointages = DB::table('presences')
            ->join('employes', 'presences.employe_id', '=', 'employes.id')
            ->whereIn('presences.employe_id', $membresIds)
            ->select('presences.*', 'employes.nom', 'employes.prenom')
            ->orderByDesc('presences.created_at')
            ->take(2)
            ->get();

        return view('Manager.dashboardm', compact(
            'departement',
            'effectifActif',
            'congesEnCours',
            'validationsEnAttente',
            'presentsSurSite',
            'enTeletravailOuAutre',
            'dernieresDemandes',
            'derniersPointages'
        ));
    }

        public function equipe(Request $request)
    {
        $departement = $this->getDepartementManager();

        $query = Employe::with(['contrats', 'conges']);

        if ($departement) {
            $query->where('departement', $departement);
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nom', 'like', "%$s%")
                  ->orWhere('prenom', 'like', "%$s%")
                  ->orWhere('poste', 'like', "%$s%");
            });
        }

        $membres = $query->latest()->get();
        $membresIds = $membres->pluck('id');

        $idsPresents = DB::table('presences')
            ->whereIn('employe_id', $membresIds)
            ->whereDate('date_presence', today())
            ->pluck('employe_id')
            ->toArray();

        $idsEnConge = Conge::whereIn('employe_id', $membresIds)
            ->where('statut', 'approuve')
            ->whereDate('date_debut', '<=', today())
            ->whereDate('date_fin', '>=', today())
            ->pluck('employe_id')
            ->toArray();

        $nbPresences = count($idsPresents);
        $nbEnConges = count($idsEnConge);
        $nbAbsences = max(0, $membres->count() - $nbPresences - $nbEnConges);
        $nbDemandesAttente = Conge::whereIn('employe_id', $membresIds)
            ->where('statut', 'en_attente')
            ->count();

        return view('Manager.monequipe', compact(
            'departement',
            'membres',
            'idsPresents',
            'idsEnConge',
            'nbPresences',
            'nbEnConges',
            'nbAbsences',
            'nbDemandesAttente'
        ));
    }

    public function storeMembre(Request $request)
    {
        $departementManager = $this->getDepartementManager();

        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'poste' => 'required|string|max:100',
            'departement' => $departementManager ? 'nullable|string|max:100' : 'required|string|max:100',
        ]);

        $departementFinal = $departementManager ?: $request->departement;

        $user = User::create([
            'name' => trim($request->nom . ' ' . $request->prenom),
            'email' => $request->email,
            'password' => Hash::make('password123'),
            'role' => 'employe',
        ]);

        Employe::create([
            'user_id' => $user->id,
            'matricule' => 'EMP-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'poste' => $request->poste,
            'departement' => $departementFinal,
            'date_embauche' => now(),
        ]);

        return back()->with('success', "Le collaborateur {$request->nom} {$request->prenom} a été ajouté au département {$departementFinal} (Mot de passe : password123) !");
    }

    public function validation(Request $request)
    {
        $departement = $this->getDepartementManager();
        $filtre = $request->get('filtre', 'all');

        $query = Conge::with('employe')->where('statut', 'en_attente');

        if ($departement) {
            $query->whereHas('employe', function ($sub) use ($departement) {
                $sub->where('departement', $departement);
            });
        } else {
            $query->whereRaw('1 = 0');
        }

        $colType = \Illuminate\Support\Facades\Schema::hasColumn('conges', 'type_conge') ? 'type_conge' : 'type';

        if ($filtre === 'hs') {
            $query->where($colType, 'HS');
        } elseif ($filtre === 'conges') {
            $query->where(function ($q) use ($colType) {
                $q->where($colType, '!=', 'HS')->orWhereNull($colType);
            });
        }

        $demandes = $query->latest()->get();

        return view('Manager.centredevalidation', compact('demandes', 'filtre', 'departement'));
    }

        public function approuverConge(Request $request, Conge $conge)
    {
        $departement = $this->getDepartementManager();
        if ($departement && $conge->employe && trim($conge->employe->departement) !== $departement) {
            return back()->withErrors(['error' => 'Action non autorisée : ce collaborateur n’appartient pas à votre département.']);
        }

        $commentaire = trim((string) $request->input('commentaire_validation', ''));

        $updateData = ['statut' => 'approuve'];
        if (\Illuminate\Support\Facades\Schema::hasColumn('conges', 'commentaire_validation')) {
            $updateData['commentaire_validation'] = $commentaire ?: null;
        }
        $conge->update($updateData);

        $employe = $conge->employe;
        $typeLibelle = $conge->type_conge ?? $conge->type ?? 'Congé';

        if ($employe) {
            $nbJours = Carbon::parse($conge->date_debut)->diffInDays(Carbon::parse($conge->date_fin)) + 1;

            if ($typeLibelle !== 'HS' && \Illuminate\Support\Facades\Schema::hasColumn('employes', 'solde_conges')) {
                $employe->solde_conges = max(0, ($employe->solde_conges ?? 25) - $nbJours);
                $employe->save();
            }

            if ($employe->user_id) {
                $msgNotif = "Votre demande ({$typeLibelle}) du "
                    . Carbon::parse($conge->date_debut)->format('d/m/Y')
                    . " au " . Carbon::parse($conge->date_fin)->format('d/m/Y')
                    . " a été validée.";

                if ($commentaire !== '') {
                    $msgNotif .= " Commentaire du manager : « {$commentaire} »";
                }

                $notifData = [
                    'user_id' => $employe->user_id,
                    'titre' => 'Demande approuvée par le Manager',
                    'message' => $msgNotif,
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('notifications', 'type')) {
                    $notifData['type'] = 'conge';
                }

                Notification::create($notifData);
            }
        }

        return back()->with('success', 'Demande validée avec succès et collaborateur notifié !');
    }

    public function refuserConge(Request $request, Conge $conge)
    {
        $departement = $this->getDepartementManager();
        if ($departement && $conge->employe && trim($conge->employe->departement) !== $departement) {
            return back()->withErrors(['error' => 'Action non autorisée : ce collaborateur n’appartient pas à votre département.']);
        }

        $commentaire = trim((string) $request->input('commentaire_validation', ''));

        $updateData = ['statut' => 'refuse'];
        if (\Illuminate\Support\Facades\Schema::hasColumn('conges', 'commentaire_validation')) {
            $updateData['commentaire_validation'] = $commentaire ?: null;
        }
        $conge->update($updateData);

        $employe = $conge->employe;
        $typeLibelle = $conge->type_conge ?? $conge->type ?? 'Congé';

        if ($employe && $employe->user_id) {
            $msgNotif = "Votre demande ({$typeLibelle}) du "
                . Carbon::parse($conge->date_debut)->format('d/m/Y')
                . " au " . Carbon::parse($conge->date_fin)->format('d/m/Y')
                . " a été refusée.";

            if ($commentaire !== '') {
                $msgNotif .= " Motif du manager : « {$commentaire} »";
            }

            $notifData = [
                'user_id' => $employe->user_id,
                'titre' => 'Demande refusée par le Manager',
                'message' => $msgNotif,
            ];
            if (\Illuminate\Support\Facades\Schema::hasColumn('notifications', 'type')) {
                $notifData['type'] = 'conge';
            }

            Notification::create($notifData);
        }

        return back()->with('success', 'Demande refusée et collaborateur notifié.');
    }
}
