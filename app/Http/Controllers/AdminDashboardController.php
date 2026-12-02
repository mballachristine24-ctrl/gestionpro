<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Models\Contrat;
use App\Models\Employe;
use App\Models\Notification;
use App\Models\Presence;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalEmployes = Employe::count();
        $aujourdhui = now()->toDateString();

        // Compte d'abord les lignes explicitement marquées "absent" aujourd'hui dans la table presences
        $absencesEnregistrees = Presence::whereDate('date_presence', $aujourdhui)
            ->where('statut', 'absent')
            ->count();

        // Compte les présents du jour (statut present ou retard)
        $presentsDuJour = Presence::whereDate('date_presence', $aujourdhui)
            ->whereIn('statut', ['present', 'retard'])
            ->count();

        // Si des absences sont enregistrées, on les affiche ; sinon on calcule (Total employés - Présents du jour)
        $absencesDuJour = $absencesEnregistrees > 0
            ? $absencesEnregistrees
            : max(0, $totalEmployes - $presentsDuJour);

        // Congés en attente
        $congesEnAttente = Conge::where('statut', 'en_attente')->count();

        // Statistiques contrats
        $totalContrats = Contrat::count();
        $nbCdi = Contrat::where('type_contrat', 'CDI')->count();
        $nbCdd = Contrat::where('type_contrat', 'CDD')->count();
        $nbStages = Contrat::whereIn('type_contrat', ['Stage', 'Freelance', 'Intérim'])->count();

        // Répartition par département
        $deptIT = Employe::where('departement', 'IT')->count();
        $deptMarketing = Employe::where('departement', 'Marketing')->count();
        $deptLogistique = Employe::where('departement', 'Logistique')->count();

        // Calcul du taux de présence et d'absence (%) sur les 5 derniers mois (colonne date_presence)
               // Calcul du taux de présence et d'absence (%) sur les 12 mois de l'année en cours
        $moisLabels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc'];
        $tauxPresences = [];
        $tauxAbsences = [];
        $anneeEnCours = now()->year;

        for ($moisNum = 1; $moisNum <= 12; $moisNum++) {
            $totalMois = Presence::whereYear('date_presence', $anneeEnCours)
                ->whereMonth('date_presence', $moisNum)
                ->count();

            if ($totalMois > 0) {
                $nbPresentsMois = Presence::whereYear('date_presence', $anneeEnCours)
                    ->whereMonth('date_presence', $moisNum)
                    ->whereIn('statut', ['present', 'retard'])
                    ->count();

                $nbAbsentsMois = Presence::whereYear('date_presence', $anneeEnCours)
                    ->whereMonth('date_presence', $moisNum)
                    ->where('statut', 'absent')
                    ->count();

                $tauxPresences[] = round(($nbPresentsMois / $totalMois) * 100, 1);
                $tauxAbsences[] = round(($nbAbsentsMois / $totalMois) * 100, 1);
            } else {
                $tauxPresences[] = 0;
                $tauxAbsences[] = 0;
            }
        }


        // Notification automatique 30 jours avant l'expiration d'un contrat
        $contratsBientotExpires = Contrat::with('employe')
            ->whereNotNull('date_fin')
            ->whereDate('date_fin', '>=', now()->toDateString())
            ->whereDate('date_fin', '<=', now()->addDays(30)->toDateString())
            ->get();

        foreach ($contratsBientotExpires as $contratExp) {
            $nomComplet = $contratExp->employe
                ? ($contratExp->employe->nom . ' ' . $contratExp->employe->prenom)
                : 'Employé #' . $contratExp->employe_id;

            $dateFinFormatee = \Carbon\Carbon::parse($contratExp->date_fin)->format('d/m/Y');
            $titreNotif = "Expiration de contrat ({$nomComplet})";

            // Évite de créer la même notification en double
            $dejaNotifie = Notification::where('user_id', auth()->id())
                ->where('titre', $titreNotif)
                ->exists();

            if (!$dejaNotifie) {
                Notification::create([
                    'user_id' => auth()->id(),
                    'titre' => $titreNotif,
                    'message' => "Le contrat ({$contratExp->type_contrat}) de {$nomComplet} expire le {$dateFinFormatee} (dans moins de 30 jours).",
                    'lu' => false,
                ]);
            }
        }

        // Dernières notifications
        $dernieresNotifs = Notification::where('user_id', auth()->id())
            ->latest()
            ->take(3)
            ->get();

        // Demandes de congés récentes ou approuvées à venir
        $evenementsConges = Conge::with('employe')
            ->whereIn('statut', ['en_attente', 'approuve'])
            ->latest()
            ->take(4)
            ->get();

        return view('Administrateur.dashboard', compact(
            'totalEmployes',
            'absencesDuJour',
            'congesEnAttente',
            'totalContrats',
            'nbCdi',
            'nbCdd',
            'nbStages',
            'deptIT',
            'deptMarketing',
            'deptLogistique',
            'moisLabels',
            'tauxPresences',
            'tauxAbsences',
            'dernieresNotifs',
            'evenementsConges'
        ));
    }
}
