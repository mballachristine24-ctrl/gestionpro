@extends('layouts.admin')

@section('title', 'Présences & Absences')

@section('content')
<main class="main-content">
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 class="page-title">Présences & Absences</h1>
            <p style="color:#666; font-size:13px;">Suivi quotidien des pointages, retards et absences du personnel</p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <!-- Bouton Générer les absents du jour -->
            <form action="{{ route('admin.presences.genererAbsents') }}" method="POST" style="display:inline;">
                @csrf
                <input type="hidden" name="date" value="{{ $date }}">
                <button type="submit" class="btn btn-light" style="border:1px solid #d1d5db; font-weight:600;">
                    <i class="bi bi-person-check"></i> Vérifier les absents du jour
                </button>
            </form>

            <!-- Bouton Saisie manuelle -->
            <button type="button" class="btn btn-primary" onclick="ouvrirModalPresence()">
                <i class="bi bi-plus-circle"></i> Saisir un pointage / absence
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Cartes KPI du jour -->
    <div class="stats-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin-bottom:20px;">
        <div class="stat-card" style="background:#fff; padding:16px; border-radius:10px; border-left:4px solid #16a34a;">
            <span style="font-size:12px; color:#666;">Présents à l'heure</span>
            <h3 style="font-size:24px; margin:6px 0 0 0; color:#16a34a;">{{ $nbPresents }}</h3>
        </div>
        <div class="stat-card" style="background:#fff; padding:16px; border-radius:10px; border-left:4px solid #f59e0b;">
            <span style="font-size:12px; color:#666;">En retard (> 08h30)</span>
            <h3 style="font-size:24px; margin:6px 0 0 0; color:#d97706;">{{ $nbRetards }}</h3>
        </div>
        <div class="stat-card" style="background:#fff; padding:16px; border-radius:10px; border-left:4px solid #dc2626;">
            <span style="font-size:12px; color:#666;">Absents</span>
            <h3 style="font-size:24px; margin:6px 0 0 0; color:#dc2626;">{{ $nbAbsents }}</h3>
        </div>
        <div class="stat-card" style="background:#fff; padding:16px; border-radius:10px; border-left:4px solid #2563eb;">
            <span style="font-size:12px; color:#666;">En congé</span>
            <h3 style="font-size:24px; margin:6px 0 0 0; color:#2563eb;">{{ $nbConges }}</h3>
        </div>
    </div>

    <!-- Barre de filtres Date & Département -->
    <form method="GET" action="{{ route('admin.presences.index') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:end; background:#fff; padding:14px 18px; border-radius:10px; margin-bottom:20px;">
        <div>
            <label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;">Date</label>
            <input type="date" name="date" value="{{ $date }}" style="padding:8px 12px; border:1px solid #d1d5db; border-radius:6px;">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;">Département</label>
            <select name="departement" style="padding:8px 12px; border:1px solid #d1d5db; border-radius:6px;">
                <option value="all">Tous les départements</option>
                @foreach($departements as $dept)
                    <option value="{{ $dept }}" {{ $departement === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filtrer</button>
    </form>

    <!-- Tableau des présences -->
    <div class="table-container" style="background:#fff; border-radius:10px; padding:18px;">
        <table class="data-table" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>Employé</th>
                    <th>Département</th>
                    <th>Arrivée</th>
                    <th>Départ</th>
                    <th>Statut</th>
                    <th>Observation / Motif</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presences as $p)
                    <tr>
                        <td><strong>{{ $p->employe->nom ?? '' }} {{ $p->employe->prenom ?? '' }}</strong></td>
                        <td>{{ $p->employe->departement ?? '-' }}</td>
                        <td>{{ $p->heure_arrivee ? \Carbon\Carbon::parse($p->heure_arrivee)->format('H\hi') : '-' }}</td>
                        <td>{{ $p->heure_depart ? \Carbon\Carbon::parse($p->heure_depart)->format('H\hi') : '-' }}</td>
                        <td>
                            @if($p->statut === 'present')
                                <span style="background:#dcfce7; color:#166534; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">Présent</span>
                            @elseif($p->statut === 'retard')
                                <span style="background:#fef3c7; color:#92400e; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">En retard</span>
                            @elseif($p->statut === 'conge')
                                <span style="background:#dbeafe; color:#1e40af; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">En congé</span>
                            @else
                                <span style="background:#fee2e2; color:#991b1b; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600;">Absent</span>
                            @endif
                        </td>
                        <td>{{ $p->motif ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:24px; color:#777;">
                            Aucun enregistrement de présence pour cette date. Cliquez sur <strong>« Vérifier les absents du jour »</strong> ou attendez les pointages.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>

<!-- Modale Saisie Manuelle Améliorée -->
<div id="modalPresence" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Enregistrer une présence / absence</h2>
            <span class="close-btn" onclick="fermerModalPresence()">&times;</span>
        </div>
        <form action="{{ route('admin.presences.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Employé *</label>
                <select name="employe_id" required>
                    @foreach($employes as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->nom }} {{ $emp->prenom }} ({{ $emp->departement }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Date *</label>
                    <input type="date" name="date_presence" value="{{ $date }}" required>
                </div>
                <div class="form-group">
                    <label>Statut *</label>
                    <select name="statut" id="selectStatutPresence" onchange="basculerChampsHeures()" required>
                        <option value="present">Présent</option>
                        <option value="retard">En retard</option>
                        <option value="absent">Absent</option>
                        <option value="conge">En congé</option>
                    </select>
                </div>
            </div>
            <div class="form-row" id="blocHeuresPresence">
                <div class="form-group">
                    <label>Heure d'arrivée</label>
                    <input type="time" name="heure_arrivee" id="inputHeureArrivee" value="08:00">
                </div>
                <div class="form-group">
                    <label>Heure de départ</label>
                    <input type="time" name="heure_depart" id="inputHeureDepart" value="">
                </div>
            </div>
            <div class="form-group">
                <label>Motif / Observation</label>
                <input type="text" name="motif" placeholder="Ex: Permission exceptionnelle, Maladie, Oubli de badgeage...">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="fermerModalPresence()">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function ouvrirModalPresence() {
        document.getElementById('modalPresence').style.display = 'flex';
        basculerChampsHeures();
    }
    function fermerModalPresence() {
        document.getElementById('modalPresence').style.display = 'none';
    }
    function basculerChampsHeures() {
        const statut = document.getElementById('selectStatutPresence').value;
        const blocHeures = document.getElementById('blocHeuresPresence');
        if (statut === 'absent' || statut === 'conge') {
            blocHeures.style.display = 'none';
            document.getElementById('inputHeureArrivee').value = '';
            document.getElementById('inputHeureDepart').value = '';
        } else {
            blocHeures.style.display = 'flex';
            if (!document.getElementById('inputHeureArrivee').value) {
                document.getElementById('inputHeureArrivee').value = '08:00';
            }
        }
    }
</script>

@endsection
