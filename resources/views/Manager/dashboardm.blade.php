@extends('layouts.manager')

@section('title', 'Dashboard Manager')

@section('main_wrapper')
<main class="main-content">
    <div class="mgr-dash-title">
        <h1>Dashboard Manager</h1>
    </div>

    <!-- RANGÉE 1 : 3 Cartes statistiques encadrées de jaune -->
    <section class="mgr-dash-stats">
        <div class="mgr-dash-stat-box">
            <span class="stat-label">EFFECTIF ACTIF</span>
            <strong class="stat-number">{{ $effectifActif }}</strong>
        </div>

        <div class="mgr-dash-stat-box">
            <span class="stat-label">CONGÉS EN COURS</span>
            <strong class="stat-number">{{ $congesEnCours }}</strong>
        </div>

        <div class="mgr-dash-stat-box">
            <span class="stat-label">VALIDATIONS EN ATTENTE</span>
            <strong class="stat-number">{{ $validationsEnAttente }}</strong>
        </div>
    </section>

    <!-- RANGÉE 2 : Carte Répartition de l'équipe -->
    <section class="mgr-dash-card mgr-repartition-box">
        <h2>RÉPARTITION DE L'ÉQUIPE</h2>

        <div class="mgr-rep-rows">
            <div class="mgr-rep-item">
                <div class="mgr-rep-left">
                    <span class="rep-name">Pointés présents aujourd'hui :</span>
                    <span class="rep-val">{{ $presentsSurSite }}</span>
                </div>
                <span class="mgr-dark-pill">Au bureau</span>
            </div>

            <div class="mgr-rep-item">
                <div class="mgr-rep-left">
                    <span class="rep-name">Distanciel / Non pointés :</span>
                    <span class="rep-val">{{ $enTeletravailOuAutre }}</span>
                </div>
                <span class="mgr-dark-pill">Télétravail / Actif</span>
            </div>

            <div class="mgr-rep-item">
                <div class="mgr-rep-left">
                    <span class="rep-name">En congés :</span>
                    <span class="rep-val">{{ $congesEnCours }}</span>
                </div>
                <span class="mgr-dark-pill">Absent</span>
            </div>
        </div>
    </section>

    <!-- RANGÉE 3 : Carte Flux d'activité récente -->
    <section class="mgr-dash-card mgr-activity-box">
        <h2>FLUX D'ACTIVITÉ RÉCENTE</h2>

        <div class="mgr-act-rows">
            @foreach($dernieresDemandes as $demande)
                <div class="mgr-act-item">
                    <i class="bi bi-calendar2-week"></i>
                    <span>
                        {{ $demande->created_at->format('d/m H:i') }} —
                        <strong>{{ $demande->employe ? $demande->employe->nom . ' ' . $demande->employe->prenom : 'Collaborateur' }}</strong>
                        a soumis une demande de congé ({{ $demande->type_conge }} • {{ $demande->statut === 'approuve' ? 'Validé' : ($demande->statut === 'refuse' ? 'Refusé' : 'En attente') }})
                    </span>
                </div>
            @endforeach

            @foreach($derniersPointages as $pt)
                <div class="mgr-act-item">
                    <i class="bi bi-clock"></i>
                    <span>
                        {{ \Carbon\Carbon::parse($pt->date_presence)->format('d/m') }} à {{ \Carbon\Carbon::parse($pt->heure_arrivee)->format('H:i') }} —
                        <strong>{{ $pt->nom }} {{ $pt->prenom }}</strong> est marqué présent (Bureau)
                    </span>
                </div>
            @endforeach

            @if($dernieresDemandes->isEmpty() && $derniersPointages->isEmpty())
                <div class="mgr-act-item">
                    <i class="bi bi-info-circle"></i>
                    <span>Aucune activité récente enregistrée aujourd'hui.</span>
                </div>
            @endif
        </div>
    </section>
</main>
@endsection
