@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<div class="page-title">Analyses RH</div>

<div class="analytics-top-grid">
    <div class="stats-grid-2x2">
        <div class="stat-card">
            <div class="stat-title">Effectif total</div>
            <div class="stat-value">{{ $totalEmployes ?? 0 }}</div>
            <div class="stat-label">employé(s)</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Absences du jour</div>
            <div class="stat-value">{{ $absencesDuJour ?? 0 }}</div>
            <div class="stat-label">absence(s)</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Demandes de congés</div>
            <div class="stat-value">{{ $congesEnAttente ?? 0 }}</div>
            <div class="stat-label">en attente</div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Stages / Freelance</div>
            <div class="stat-value">{{ $nbStages ?? 0 }}</div>
            <div class="stat-label">contrat(s)</div>
        </div>
    </div>

    <div class="card-box">
        <div class="card-title">Répartition par type de contrats</div>
        <div class="donut-container">
            <span class="donut-side-text" style="color:#718096;">{{ $nbCdd ?? 0 }}<br><small style="font-size:0.7rem">CDD</small></span>
            <div class="donut-circle">
                <div class="donut-inner">
                    <span>Total</span>
                    <span>{{ $totalContrats ?? 0 }}</span>
                </div>
            </div>
            <span class="donut-side-text" style="color:#d69e2e;">{{ $nbCdi ?? 0 }}<br><small style="font-size:0.7rem">CDI</small></span>
        </div>
    </div>

    <div class="card-box">
        <div class="card-title">Répartition par département</div>
        @php
            $maxDept = max(1, $deptIT ?? 0, $deptMarketing ?? 0, $deptLogistique ?? 0);
            $hIT = max(15, round((($deptIT ?? 0) / $maxDept) * 85));
            $hMkt = max(15, round((($deptMarketing ?? 0) / $maxDept) * 85));
            $hLog = max(15, round((($deptLogistique ?? 0) / $maxDept) * 85));
        @endphp
        <div class="bar-chart-mock" style="height: 105px;">
            <div class="bar-group"><div class="bar bar-dark" style="height: {{ $hIT }}px;"></div><div class="bar bar-yellow" style="height: {{ max(10, $hIT - 15) }}px;"></div></div>
            <div class="bar-group"><div class="bar bar-dark" style="height: {{ $hMkt }}px;"></div><div class="bar bar-yellow" style="height: {{ max(10, $hMkt - 15) }}px;"></div></div>
            <div class="bar-group"><div class="bar bar-dark" style="height: {{ $hLog }}px;"></div><div class="bar bar-yellow" style="height: {{ max(10, $hLog - 15) }}px;"></div></div>
        </div>
        <div class="chart-labels">
            <span>IT ({{ $deptIT ?? 0 }})</span><span>Marketing ({{ $deptMarketing ?? 0 }})</span><span>Logistique ({{ $deptLogistique ?? 0 }})</span>
        </div>
    </div>
</div>

<div class="analytics-bottom-grid">
    <!-- Taux de présence et d'absence (12 mois de l'année) -->
    <div class="card-box">
        <div class="card-title" style="text-align: left; display:flex; justify-content:space-between; align-items:center;">
            <span>Taux de présence et d'absence ({{ now()->year }})</span>
            <small style="font-size:11px; color:#666;">
                <span style="display:inline-block; width:8px; height:8px; background:#111; border-radius:2px;"></span> Présence
                <span style="display:inline-block; width:8px; height:8px; background:#d69e2e; border-radius:2px; margin-left:6px;"></span> Absence
            </small>
        </div>

        @php
            $labelsChart = (isset($moisLabels) && count($moisLabels) === 12)
                ? $moisLabels
                : ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sept', 'Oct', 'Nov', 'Déc'];

            $presChart = (isset($tauxPresences) && count($tauxPresences) === 12)
                ? $tauxPresences
                : array_fill(0, 12, 0);

            $absChart = (isset($tauxAbsences) && count($tauxAbsences) === 12)
                ? $tauxAbsences
                : array_fill(0, 12, 0);
        @endphp

        <div style="display: grid; grid-template-columns: repeat(12, 1fr); gap: 4px; align-items: end; height: 105px; padding-top: 10px; border-bottom: 1px solid #e5e7eb;">
            @foreach($labelsChart as $idx => $mois)
                @php
                    $hPres = max(6, round(($presChart[$idx] ?? 0) * 0.9));
                    $hAbs = max(6, round(($absChart[$idx] ?? 0) * 0.9));
                @endphp
                <div title="{{ $mois }} : {{ $presChart[$idx] ?? 0 }}% présence, {{ $absChart[$idx] ?? 0 }}% absence"
                     style="display: flex; justify-content: center; align-items: flex-end; gap: 2px; height: 100%; cursor: pointer;">
                    <div class="bar bar-dark" style="height: {{ $hPres }}px; width: 6px; border-radius: 3px 3px 0 0;"></div>
                    <div class="bar bar-yellow" style="height: {{ $hAbs }}px; width: 6px; border-radius: 3px 3px 0 0;"></div>
                </div>
            @endforeach
        </div>
        <div style="display: grid; grid-template-columns: repeat(12, 1fr); gap: 4px; text-align: center; margin-top: 6px; font-size: 10px; color: #6b7280; font-weight: 600;">
            @foreach($labelsChart as $mois)
                <span>{{ $mois }}</span>
            @endforeach
        </div>
    </div>

    <!-- Notifications récentes -->
    <div class="card-box">
        <div class="card-title" style="text-align: left;">Notifications</div>
        <div style="display:flex; flex-direction:column; gap:10px; justify-content:center; height:100%;">
            @forelse($dernieresNotifs as $notif)
                <div class="notif-item">
                    <i class="bi bi-bell"></i>
                    <div>{{ $notif->titre }} — <small>{{ \Illuminate\Support\Str::limit($notif->message, 45) }}</small></div>
                </div>
            @empty
                <div class="notif-item">
                    <i class="bi bi-check-circle"></i>
                    <div>Aucune nouvelle alerte pour le moment.</div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Calendrier du mois en cours -->
    <div class="card-box">
        <div class="calendar-header">
            <span>{{ ucfirst(\Carbon\Carbon::now()->locale('fr')->translatedFormat('F Y')) }}</span>
        </div>
        <div class="calendar-grid">
            <div class="day-name">L</div><div class="day-name">M</div><div class="day-name">M</div><div class="day-name">J</div><div class="day-name">V</div><div class="day-name">S</div><div class="day-name">D</div>
            @php
                $debutMois = \Carbon\Carbon::now()->startOfMonth();
                $joursDansMois = $debutMois->daysInMonth;
                $decalage = $debutMois->dayOfWeekIso - 1;
                $aujourdhuiNum = \Carbon\Carbon::now()->day;
            @endphp
            @for($i = 0; $i < $decalage; $i++)
                <div></div>
            @endfor
            @for($jour = 1; $jour <= $joursDansMois; $jour++)
                <div style="{{ $jour === $aujourdhuiNum ? 'background:#d69e2e; color:#fff; border-radius:50%; font-weight:700;' : '' }}">
                    {{ $jour }}
                </div>
            @endfor
        </div>
    </div>

    <!-- Événements & congés à venir -->
    <div class="card-box">
        <div class="card-title" style="text-align: left;">Congés & événements à venir</div>
        <div style="display:flex; flex-direction:column; gap:12px;">
            @forelse($evenementsConges as $ev)
                @php
                    $nbJoursEv = \Carbon\Carbon::parse($ev->date_debut)->diffInDays(\Carbon\Carbon::parse($ev->date_fin)) + 1;
                @endphp
                <div class="event-item">
                    <span class="event-badge">{{ \Carbon\Carbon::parse($ev->date_debut)->format('d/m') }}</span>
                    <div class="event-info">
                        <div class="event-name">{{ $ev->employe ? $ev->employe->nom . ' ' . $ev->employe->prenom : 'Employé' }}</div>
                        <div class="event-time">Congé ({{ $ev->type }}) - {{ $nbJoursEv }}j</div>
                    </div>
                </div>
            @empty
                <div class="event-item">
                    <div class="event-info">
                        <div class="event-time">Aucun congé approuvé à venir.</div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
