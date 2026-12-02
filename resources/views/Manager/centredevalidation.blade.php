@extends('layouts.manager')

@section('title', 'Centre de validation')

@section('main_wrapper')
<main class="main-content">
    <div class="val-page-title">
        <h1>Centre de validation</h1>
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

    <!-- Barre d'onglets de filtre -->
    <div class="val-filter-tabs">
        <a href="{{ route('manager.validation', ['filtre' => 'all']) }}" class="val-tab {{ $filtre === 'all' ? 'active' : '' }}" style="text-decoration:none;">
            Toutes
        </a>
        <a href="{{ route('manager.validation', ['filtre' => 'conges']) }}" class="val-tab {{ $filtre === 'conges' ? 'active' : '' }}" style="text-decoration:none;">
            Congés
        </a>
    </div>

    <!-- Tableau des demandes en attente -->
    <div class="val-table-wrapper">
        <table class="val-table">
            <thead>
                <tr>
                    <th>Collaborateur</th>
                    <th class="text-center">Type</th>
                    <th>Détails</th>
                    <th>Motif</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($demandes as $demande)
                    @php
                        $nbJours = \Carbon\Carbon::parse($demande->date_debut)->diffInDays(\Carbon\Carbon::parse($demande->date_fin)) + 1;
                        $typeLibelle = $demande->type_conge ?? $demande->type ?? 'Congés payés';
                        $nomCollab = $demande->employe ? ($demande->employe->nom . ' ' . $demande->employe->prenom) : 'Collaborateur';
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $nomCollab }}</strong>
                            <br><small style="color:#6b7280;">{{ $demande->employe->poste ?? '' }}</small>
                        </td>
                        <td class="text-center"><strong>{{ $typeLibelle }}</strong></td>
                        <td>
                            {{ $typeLibelle === 'HS' ? 'Heures Supplémentaires' : 'Demande de congé' }} ({{ $nbJours }} j)
                            <br>
                            <small style="color:#4b5563;">
                                {{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}
                            </small>
                        </td>
                        <td>{{ $demande->motif }}</td>
                        <td class="text-center">
                            <div class="val-actions-stack">
                                <button type="button" class="btn-valider-green"
                                        onclick="ouvrirModalDecision('{{ route('manager.validation.approuver', $demande) }}', 'approuver', '{{ addslashes($nomCollab) }}')">
                                    <span class="check-box-icon">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                    </span>
                                    <span>Valider</span>
                                </button>

                                <button type="button" class="btn-refuser-red"
                                        onclick="ouvrirModalDecision('{{ route('manager.validation.refuser', $demande) }}', 'refuser', '{{ addslashes($nomCollab) }}')">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#c62828" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    <span>Refuser</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #6b7280;">
                            Aucune demande en attente de validation dans votre département.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODALE DE COMMENTAIRE LORS DE LA VALIDATION / REFUS -->
    <div id="decisionCongeModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:#ffffff; width:92%; max-width:420px; border-radius:12px; padding:24px; box-shadow:0 15px 35px rgba(0,0,0,0.25);">
            <h3 id="decisionModalTitle" style="margin:0 0 8px; font-size:18px; color:#111827;">Confirmer la décision</h3>
            <p id="decisionModalSub" style="margin:0 0 16px; font-size:13.5px; color:#6b7280;"></p>

            <form id="decisionModalForm" method="POST" action="">
                @csrf
                @method('PATCH')

                <div style="margin-bottom:16px; text-align:left;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px;">
                        Commentaire / Motif (facultatif)
                    </label>
                    <textarea name="commentaire_validation" rows="3" placeholder="Ex: Validé, bon repos / Refusé pour contrainte de service..."
                              style="width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:13px; box-sizing:border-box; outline:none;"></textarea>
                </div>

                <div style="display:flex; gap:10px; justify-content:flex-end;">
                    <button type="button" onclick="fermerModalDecision()"
                            style="padding:9px 14px; background:#f3f4f6; color:#374151; border:1px solid #d1d5db; border-radius:8px; font-weight:600; font-size:13px; cursor:pointer;">
                        Annuler
                    </button>
                    <button id="decisionModalSubmitBtn" type="submit"
                            style="padding:9px 16px; background:#16a34a; color:#ffffff; border:none; border-radius:8px; font-weight:700; font-size:13px; cursor:pointer;">
                        Confirmer
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    function ouvrirModalDecision(actionUrl, typeDecision, nomCollab) {
        const modal = document.getElementById('decisionCongeModal');
        const form = document.getElementById('decisionModalForm');
        const title = document.getElementById('decisionModalTitle');
        const sub = document.getElementById('decisionModalSub');
        const btn = document.getElementById('decisionModalSubmitBtn');

        form.action = actionUrl;

        if (typeDecision === 'approuver') {
            title.textContent = 'Approuver la demande';
            sub.textContent = 'Vous êtes sur le point de valider la demande de ' + nomCollab + '.';
            btn.textContent = 'Confirmer la validation';
            btn.style.background = '#16a34a';
        } else {
            title.textContent = 'Refuser la demande';
            sub.textContent = 'Vous êtes sur le point de refuser la demande de ' + nomCollab + '.';
            btn.textContent = 'Confirmer le refus';
            btn.style.background = '#dc2626';
        }

        modal.style.display = 'flex';
    }

    function fermerModalDecision() {
        document.getElementById('decisionCongeModal').style.display = 'none';
    }
</script>
@endsection
