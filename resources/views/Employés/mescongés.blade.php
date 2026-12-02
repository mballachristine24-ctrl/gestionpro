@extends('layouts.employe')

@section('title', 'Congés')

@section('main_wrapper')
<main class="main-content">
        @if(session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    <!-- @if($errors->any()) -->
        <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<!-- Titre de la page -->
    <div class="content-top-bar">
        <h1>Congés</h1>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- RANGÉE DU HAUT : 3 cartes de statistiques -->
    <div class="leave-stats-grid">
        <div class="leave-stat-card">
            <span class="stat-card-label">Solde restant</span>
            <strong class="stat-card-value">{{ $soldeRestant }} jours</strong>
        </div>

        <div class="leave-stat-card">
            <span class="stat-card-label">Pris</span>
            <strong class="stat-card-value">{{ $joursPris }} jours</strong>
        </div>

        <div class="leave-stat-card">
            <span class="stat-card-label">En attente</span>
            <strong class="stat-card-value">{{ $demandesEnAttente }}</strong>
        </div>
    </div>

    <!-- RANGÉE DU BAS : Formulaire à gauche + Historique à droite -->
    <div class="leave-bottom-grid">
        
        <!-- CARTE GAUCHE : Nouvelle demande de congé -->
        <div class="leave-form-card">
            <h2>Nouvelle demande de congé</h2>

            <form action="{{ route('employe.conges.store') }}" method="POST">
                @csrf
                <div class="emp-form-group">
                    <label for="leaveTypeSelect">Type de congé *</label>
                    <select id="leaveTypeSelect" name="type_conge" required>
                        <option value="CP" selected>Congés payés (CP)</option>
                        <option value="RTT">RTT</option>
                        <option value="CM">Congé maladie (CM)</option>
                        <option value="Sans solde">Sans solde</option>
                    </select>
                </div>

                <div class="emp-form-row">
                    <div class="emp-form-group">
                        <label for="leaveStart">Du *</label>
                        <input type="date" id="leaveStart" name="date_debut" required>
                    </div>

                    <div class="emp-form-group">
                        <label for="leaveEnd">Au *</label>
                        <input type="date" id="leaveEnd" name="date_fin" required>
                    </div>
                </div>

                <div class="emp-form-group">
                    <label for="leaveReason">Description / Motif *</label>
                    <textarea id="leaveReason" name="motif" rows="4" placeholder="Précisez le motif de votre demande..." required></textarea>
                </div>

                <button type="submit" class="btn-submit-leave">
                    Soumettre la demande
                </button>
            </form>
        </div>

        <!-- CARTE DROITE : Historique récent des demandes -->
        <div class="leave-history-card">
            <h2>Historique récent des demandes</h2>

            <table class="emp-leave-history-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Dates</th>
                        <th>Description</th>
                        <th class="text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mesConges as $conge)
                        @php
                            $badgeClass = $conge->statut === 'approuve' ? 'badge-valide' : ($conge->statut === 'refuse' ? 'badge-refuse' : 'badge-attente-gris');
                            $statutLabel = $conge->statut === 'approuve' ? 'Validé' : ($conge->statut === 'refuse' ? 'Refusé' : 'En attente');
                        @endphp
                        <tr>
                            <td class="font-bold">{{ $conge->type }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($conge->date_debut)->format('d M') }} - {{ \Carbon\Carbon::parse($conge->date_fin)->format('d M') }}
                                <br><small style="color:#6b7280;">({{ \Carbon\Carbon::parse($conge->date_debut)->diffInDays(\Carbon\Carbon::parse($conge->date_fin)) + 1 }} j)
</small>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($conge->motif, 40) }}</td>
                            <td class="text-center"><span class="pill-badge {{ $badgeClass }}">{{ $statutLabel }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px; color: #6b7280;">
                                Vous n'avez pas encore soumis de demande de congé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</main>
@endsection
