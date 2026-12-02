<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Models\Contrat;
use App\Models\Employe;
use App\Models\Paie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        $onglet = $request->get('onglet', 'effectifs');
        $departement = $request->get('departement', 'all');
        $debut = $request->get('debut', now()->startOfMonth()->toDateString());
        $fin = $request->get('fin', now()->endOfMonth()->toDateString());

        $donnees = match ($onglet) {
            'conges' => Conge::with('employe')->whereBetween('date_debut', [$debut, $fin])->latest()->get(),
            'paie' => Paie::with('employe')->latest()->get(),
            'contrats' => Contrat::with('employe')->latest()->get(),
            'presences' => DB::table('presences')
                ->join('employes', 'presences.employe_id', '=', 'employes.id')
                ->select('presences.*', 'employes.nom', 'employes.prenom', 'employes.departement')
                ->whereBetween('date_presence', [$debut, $fin])
                ->orderByDesc('date_presence')
                ->get(),
            default => Employe::with(['contrats', 'conges', 'paies'])
                ->when($departement !== 'all', fn($q) => $q->where('departement', $departement))
                ->get(),
        };

        $totalEmployes = Employe::count();
        $masseSalariale = Paie::sum('salaire_net');
        $congesApprouves = Conge::where('statut', 'approuve')->count();
        $contratsActifs = Contrat::where('statut', 'actif')->count();
        $departements = Employe::select('departement')->distinct()->pluck('departement')->filter();

        return view('Administrateur.rapports', compact(
            'onglet',
            'debut',
            'fin',
            'donnees',
            'totalEmployes',
            'masseSalariale',
            'congesApprouves',
            'contratsActifs',
            'departements',
            'departement'
        ));
    }

    public function exportCsv()
    {
        $employes = Employe::with(['contrats', 'conges', 'paies'])->get();
        $fileName = 'rapport_rh_gestionpro_' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ];

        $callback = function () use ($employes) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Matricule',
                'Nom',
                'Prénom',
                'Poste',
                'Département',
                'Date Embauche',
                'Contrat Actuel',
                'Solde Congés (j)',
                'Dernier Salaire Net (FCFA)',
            ], ';');

            foreach ($employes as $emp) {
                $contrat = $emp->contrats->sortByDesc('id')->first();
                $paie = $emp->paies->sortByDesc('id')->first();

                fputcsv($file, [
                    $emp->matricule ?? '',
                    $emp->nom,
                    $emp->prenom,
                    $emp->poste,
                    $emp->departement,
                    $emp->date_embauche ?? '',
                    $contrat ? $contrat->type_contrat : 'Aucun',
                    $emp->solde_conges ?? 25,
                    $paie ? $paie->salaire_net : 0,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
