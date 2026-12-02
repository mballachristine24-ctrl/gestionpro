@extends('layouts.admin')

@section('title', 'Rapports')

@section('content')
<style>
    @media print {
        @page {
            size: A4 landscape;
            margin: 15mm;
        }
        body, html {
            background: #ffffff !important;
            height: auto !important;
            overflow: visible !important;
        }
        .sidebar, .header, .reports-toolbar, .content-top-bar {
            display: none !important;
        }
        .dashboard {
            display: block !important;
            width: 100% !important;
            height: auto !important;
        }
        .main-content {
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            overflow: visible !important;
        }
        .table-card, .reports-card {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            overflow: visible !important;
            box-shadow: none !important;
            border: 1px solid #d1d5db !important;
            padding: 10px !important;
        }
        .reports-table {
            width: 100% !important;
            border-collapse: collapse !important;
            table-layout: auto !important;
        }
        .reports-table th, .reports-table td {
            border: 1px solid #d1d5db !important;
            padding: 8px 10px !important;
            font-size: 12px !important;
            white-space: nowrap !important;
        }
    }
</style>


<div class="content-top-bar">
    <h1>Gestion des rapports</h1>
</div>

<!-- Barre d'onglets, période et boutons d'export -->
<div class="reports-toolbar" style="flex-wrap: wrap; gap: 10px;">
    <a href="{{ route('admin.rapports.index', ['onglet' => 'effectif']) }}"
       class="btn-report {{ $onglet === 'effectif' ? 'active' : '' }}" style="text-decoration:none;">Effectif</a>
    <a href="{{ route('admin.rapports.index', ['onglet' => 'contrats']) }}"
       class="btn-report {{ $onglet === 'contrats' ? 'active' : '' }}" style="text-decoration:none;">Contrats</a>
    <a href="{{ route('admin.rapports.index', ['onglet' => 'conges']) }}"
       class="btn-report {{ $onglet === 'conges' ? 'active' : '' }}" style="text-decoration:none;">Congés</a>
    <a href="{{ route('admin.rapports.index', ['onglet' => 'paie']) }}"
       class="btn-report {{ $onglet === 'paie' ? 'active' : '' }}" style="text-decoration:none;">Paie</a>

    <form method="GET" action="{{ route('admin.rapports.index') }}" class="period-selector" style="display:inline-flex; align-items:center; gap:6px; padding:4px 10px;">
        <input type="hidden" name="onglet" value="{{ $onglet }}">
        <span style="font-size:12px;">Du :</span>
        <input type="date" name="debut" value="{{ $debut }}" onchange="this.form.submit()" style="border:none; background:transparent; font-size:12px;">
        <span style="font-size:12px;">Au :</span>
        <input type="date" name="fin" value="{{ $fin }}" onchange="this.form.submit()" style="border:none; background:transparent; font-size:12px;">
    </form>

    <a href="{{ route('admin.rapports.excel', ['onglet' => $onglet]) }}" class="btn-report" style="text-decoration:none; background:#16a34a; color:#fff; border-color:#16a34a;">
        Exporter Excel
    </a>
    <button type="button" onclick="window.print()" class="btn-report" style="background:#dc2626; color:#fff; border-color:#dc2626;">
        Exporter PDF
    </button>
</div>

<!-- Carte blanche contenant le tableau dynamique selon l'onglet -->
<div class="table-card reports-card">
    <table class="reports-table">
        @if($onglet === 'effectif')
            <thead>
                <tr>
                    <th>Employé</th>
                    <th class="text-center">Poste</th>
                    <th class="text-center">Département</th>
                    <th class="text-center">Contrat</th>
                    <th class="text-center">Solde Congés</th>
                    <th class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donnees as $emp)
                    @php $contrat = $emp->contrats->last(); @endphp
                    <tr>
                        <td>
                            <div class="employee-cell">
                                <div class="avatar"><i class="bi bi-person"></i></div>
                                <span>{{ $emp->nom }} {{ $emp->prenom }}</span>
                            </div>
                        </td>
                        <td class="text-center">{{ $emp->poste }}</td>
                        <td class="text-center">{{ $emp->departement }}</td>
                        <td class="text-center">{{ $contrat->type_contrat ?? 'N/A' }}</td>
                        <td class="text-center">{{ $emp->solde_conges ?? 25 }} jours</td>
                        <td class="text-center"><span class="badge-mini">{{ ucfirst($contrat->statut ?? 'Actif') }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:20px;">Aucune donnée trouvée.</td></tr>
                @endforelse
            </tbody>

        @elseif($onglet === 'contrats')
            <thead>
                <tr>
                    <th>Employé</th>
                    <th class="text-center">Type</th>
                    <th class="text-center">Début</th>
                    <th class="text-center">Fin</th>
                    <th class="text-center">Salaire de base</th>
                    <th class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donnees as $c)
                    <tr>
                        <td>{{ $c->employe ? $c->employe->nom . ' ' . $c->employe->prenom : 'N/A' }}</td>
                        <td class="text-center">{{ $c->type_contrat }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($c->date_debut)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $c->date_fin ? \Carbon\Carbon::parse($c->date_fin)->format('d/m/Y') : 'Indéterminée' }}</td>
                        <td class="text-center">{{ number_format($c->salaire_base, 0, ',', ' ') }} FCFA</td>
                        <td class="text-center"><span class="badge-mini">{{ $c->statut }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:20px;">Aucun contrat trouvé.</td></tr>
                @endforelse
            </tbody>

                 @elseif($onglet === 'conges')
            <thead>
                <tr>
                    <th>Employé</th>
                    <th class="text-center">Type</th>
                    <th class="text-center">Début</th>
                    <th class="text-center">Fin</th>
                    <th class="text-center">Durée</th>
                    <th class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donnees as $cg)
                    @php
                        $duree = $cg->nombre_jours
                            ?? (\Carbon\Carbon::parse($cg->date_debut)->diffInDays(\Carbon\Carbon::parse($cg->date_fin)) + 1);
                    @endphp
                    <tr>
                        <td>{{ $cg->employe ? $cg->employe->nom . ' ' . $cg->employe->prenom : 'N/A' }}</td>
                        <td class="text-center">{{ $cg->type ?? $cg->type_conge ?? 'Congés payés' }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($cg->date_debut)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($cg->date_fin)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $duree }} jours</td>
                        <td class="text-center"><span class="badge-mini">{{ ucfirst($cg->statut) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:20px;">Aucun congé trouvé.</td></tr>
                @endforelse
            </tbody>

               

        @elseif($onglet === 'paie')
            <thead>
                <tr>
                    <th>Employé</th>
                    <th class="text-center">Période</th>
                    <th class="text-center">Salaire Base</th>
                    <th class="text-center">Primes</th>
                    <th class="text-center">Net à payer</th>
                    <th class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donnees as $p)
                    <tr>
                        <td>{{ $p->employe ? $p->employe->nom . ' ' . $p->employe->prenom : 'N/A' }}</td>
                        <td class="text-center">{{ $p->mois }}</td>
                        <td class="text-center">{{ number_format($p->salaire_base, 0, ',', ' ') }} FCFA</td>
                        <td class="text-center">{{ number_format($p->primes, 0, ',', ' ') }} FCFA</td>
                        <td class="text-center"><strong>{{ number_format($p->salaire_net, 0, ',', ' ') }} FCFA</strong></td>
                        <td class="text-center"><span class="badge-mini">{{ $p->statut === 'paye' ? 'Payé' : 'En attente' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:20px;">Aucune paie trouvée.</td></tr>
                @endforelse
            </tbody>
        @endif
    </table>

    <div class="reports-footer">
        <strong>Total : {{ $donnees->count() }} enregistrement(s)</strong>
    </div>
</div>
@endsection
