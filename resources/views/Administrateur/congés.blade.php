@extends('layouts.admin')

@section('title', 'Congés')

@section('content')
    <!-- En-tête -->
    <div class="content-top-bar">
        <h1>Gestion des congés</h1>
        <form method="GET" action="{{ route('admin.conges.index') }}" style="display: flex; gap: 12px; align-items: center;">
            <select name="statut" class="btn btn-light" onchange="this.form.submit()" style="border: 1px solid #ccc; cursor: pointer;">
                <option value="">Toutes les demandes</option>
                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente uniquement</option>
                <option value="approuve" {{ request('statut') == 'approuve' ? 'selected' : '' }}>Approuvées</option>
                <option value="refuse" {{ request('statut') == 'refuse' ? 'selected' : '' }}>Refusées</option>
            </select>
        </form>
    </div>

    <!-- Tableau -->
    <div class="table-card conges-card">
        <table class="conges-table">
            <thead>
                <tr>
                    <th>Employé</th>
                    <th class="text-center">Type</th>
                    <th class="text-center">Début</th>
                    <th class="text-center">Fin</th>
                    <th class="text-center">Durée(jours)</th>
                    <th class="text-center">Statut</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="congesTableBody">
                @forelse($conges as $conge)
                    @php
                        $nomEmp = $conge->employe ? ($conge->employe->nom . ' ' . $conge->employe->prenom) : 'Employé';
                        $debut = \Carbon\Carbon::parse($conge->date_debut)->format('d/m/Y');
                        $fin = \Carbon\Carbon::parse($conge->date_fin)->format('d/m/Y');

                        if ($conge->statut === 'approuve') {
                            $statutTxt = 'Approuvé';
                            $badgeStyle = 'background-color: #38c149; color: #111111;';
                        } elseif ($conge->statut === 'refuse') {
                            $statutTxt = 'Refusé';
                            $badgeStyle = 'background-color: #e53935; color: #ffffff;';
                        } else {
                            $statutTxt = 'En attente';
                            $badgeStyle = '';
                        }
                    @endphp
                    <tr data-url="{{ route('admin.conges.statut', $conge) }}"
                        data-motif-employe="{{ $conge->motif ?? 'Aucun motif précisé' }}"
                        data-motif-rh="{{ $conge->commentaire_validation ?? 'Aucun commentaire' }}">
                        <td>
                            <div class="employee-cell">
                                <span class="avatar-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <span>{{ $nomEmp }}</span>
                            </div>
                        </td>
                        <td class="text-center">{{ $conge->type }}
</td>
                        <td class="text-center">{{ $debut }}</td>
                        <td class="text-center">{{ $fin }}</td>
                        @php
    $dureeJours = $conge->nombre_jours ?? (\Carbon\Carbon::parse($conge->date_debut)->diffInDays(\Carbon\Carbon::parse($conge->date_fin)) + 1);
@endphp
<td class="text-center">{{ $dureeJours }} {{ $dureeJours > 1 ? 'jours' : 'jour' }}</td>

                        <td class="text-center">
                            <span class="badge-conge badge-statut-cell" style="{{ $badgeStyle }}">{{ $statutTxt }}</span>
                        </td>
                        <td class="text-center">
                            <div class="action-icons-clean">
                                <button type="button" title="Voir les détails" onclick="ouvrirActionConge(this, 'voir')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                                <button type="button" title="Approuver le congé" class="btn-icon-approve" onclick="ouvrirActionConge(this, 'approuve')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </button>
                                <button type="button" title="Refuser le congé" class="btn-icon-reject" onclick="ouvrirActionConge(this, 'refuse')">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px;">Aucune demande de congé enregistrée pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- FENÊTRE MODALE UNIVERSELLE : VOIR / APPROUVER / REFUSER -->
    <div id="actionCongeModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <div class="modal-header">
                <h2 id="actionModalTitle">Détails de la demande de congé</h2>
                <span class="close-btn" onclick="fermerActionCongeModal()">&times;</span>
            </div>

            <div id="congeDetailsResume" style="background-color: #f9f9f9; border: 1px solid #e5e5e5; border-radius: 6px; padding: 14px 16px; margin-bottom: 18px; font-size: 13px; line-height: 1.7; color: #222;"></div>

            <form id="actionCongeForm" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" id="inputStatutConge">

                <div class="form-group" id="motifGroup">
                    <label for="actionMotifInput" id="actionMotifLabel">Commentaire RH (optionnel)</label>
                    <textarea id="actionMotifInput" name="commentaire_validation" rows="3" placeholder="Saisissez un commentaire ou le motif du refus..." style="width:100%; padding:9px 12px; border:1px solid #ccc; border-radius:6px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" onclick="fermerActionCongeModal()">Fermer</button>
                    <button type="submit" id="actionConfirmBtn" class="btn btn-primary">Confirmer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const actionCongeModal = document.getElementById("actionCongeModal");
        const actionCongeForm = document.getElementById("actionCongeForm");
        const actionModalTitle = document.getElementById("actionModalTitle");
        const congeDetailsResume = document.getElementById("congeDetailsResume");
        const motifGroup = document.getElementById("motifGroup");
        const actionMotifLabel = document.getElementById("actionMotifLabel");
        const actionMotifInput = document.getElementById("actionMotifInput");
        const actionConfirmBtn = document.getElementById("actionConfirmBtn");
        const inputStatutConge = document.getElementById("inputStatutConge");

        function ouvrirActionConge(bouton, mode) {
            const ligne = bouton.closest("tr");
            const cellules = ligne.querySelectorAll("td");
            const employe = cellules[0].textContent.trim();
            const type = cellules[1].textContent.trim();
            const debut = cellules[2].textContent.trim();
            const fin = cellules[3].textContent.trim();
            const duree = cellules[4].textContent.trim();
            const statut = cellules[5].textContent.trim();
            const motifEmp = ligne.getAttribute("data-motif-employe");
            const motifRh = ligne.getAttribute("data-motif-rh");

            congeDetailsResume.innerHTML = `
                <div><strong>Employé :</strong> ${employe}</div>
                <div><strong>Type de congé :</strong> ${type}</div>
                <div><strong>Période :</strong> Du ${debut} au ${fin} (${duree} jours)</div>
                <div><strong>Motif employé :</strong> ${motifEmp}</div>
                <div><strong>Statut actuel :</strong> ${statut}</div>
                <div><strong>Note RH :</strong> ${motifRh}</div>
            `;

            actionMotifInput.value = "";
            actionCongeForm.action = ligne.getAttribute("data-url");
            inputStatutConge.value = mode;

            if (mode === "voir") {
                actionModalTitle.textContent = "Détails de la demande de congé";
                motifGroup.style.display = "none";
                actionConfirmBtn.style.display = "none";
            } else if (mode === "approuve") {
                actionModalTitle.textContent = "Approuver la demande de congé";
                actionMotifLabel.textContent = "Commentaire d'approbation (optionnel)";
                actionMotifInput.required = false;
                motifGroup.style.display = "flex";
                actionConfirmBtn.style.display = "inline-block";
                actionConfirmBtn.textContent = "Confirmer l'approbation";
                actionConfirmBtn.style.backgroundColor = "#38c149";
                actionConfirmBtn.style.color = "#111111";
} else if (mode === "refuse") {
actionModalTitle.textContent = "Refuser la demande de congé";
actionMotifLabel.textContent = "Motif du refus *";
actionMotifInput.required = true;
motifGroup.style.display = "flex";
actionConfirmBtn.style.display = "inline-block";
actionConfirmBtn.textContent = "Confirmer le refus";
actionConfirmBtn.style.backgroundColor = "#e53935";
actionConfirmBtn.style.color = "#ffffff";
}
actionCongeModal.style.display = "flex";
}
function fermerActionCongeModal() {
actionCongeModal.style.display = "none";
actionCongeForm.reset();
}
window.addEventListener("click", function (event) {
if (event.target === actionCongeModal) {
fermerActionCongeModal();
}
})
</script>
@endsection