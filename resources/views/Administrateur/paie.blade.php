@extends('layouts.admin')

@section('title', 'Paie')

@section('content')
<style>
    .actions-group { display: inline-flex; align-items: center; gap: 6px; }
    .action-square-btn { width: 32px !important; height: 32px !important; padding: 0 !important; margin: 0 !important; background-color: #f3f4f6 !important; border: 1px solid #9ca3af !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; cursor: pointer; line-height: 1 !important; overflow: visible !important; }
    .action-square-btn:hover { background-color: #e5e7eb !important; }
    .action-square-btn svg { display: block !important; pointer-events: none; }
    .badge-paye {
    display: inline-block;
    min-width: 95px;
    padding: 6px 14px;
    border-radius: 5px;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
    background-color: #2ecc71 !important;
    color: #ffffff !important;
}

.badge-attente {
    display: inline-block;
    min-width: 95px;
    padding: 6px 14px;
    border-radius: 5px;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
    background-color: #f39c12 !important;
    color: #ffffff !important;
}

</style>

<!-- En-tête -->
<div class="content-top-bar">
    <h1>Gestion de paie</h1>
    <button type="button" class="btn btn-primary" onclick="ouvrirModal('paieModal')">
        + Générer la paie
    </button>
</div>

<!-- Carte blanche contenant le tableau -->
<div class="table-card">
    <table class="paie-table">
        <thead>
            <tr>
                <th>Employé</th>
                <th class="text-center">Période</th>
                <th>Salaire de base</th>
                <th class="text-center">Primes</th>
                <th class="text-center">Absences</th>
                <th class="text-center">Net à payer</th>
                <th class="text-center">Statut</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($paies as $paie)
                @php
                    $nomEmp = $paie->employe ? ($paie->employe->nom . ' ' . $paie->employe->prenom) : 'Employé';
                    $badgeClass = $paie->statut === 'en_attente' ? 'badge-attente' : 'badge-paye';
                    $statutLabel = $paie->statut === 'en_attente' ? 'En attente' : 'Payé';
                @endphp
                <tr>
                    <td>
                        <div class="employee-cell">
                            <div class="avatar">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <span>{{ $nomEmp }}</span>
                        </div>
                    </td>
                    <td class="text-center">{{ $paie->mois }}</td>
                    <td>{{ number_format($paie->salaire_base, 0, ',', ' ') }} FCFA</td>
                    <td class="text-center">{{ number_format($paie->primes, 0, ',', ' ') }} FCFA</td>
<td class="text-center">{{ $paie->retenues > 0 ? number_format($paie->retenues, 0, ',', ' ') . ' FCFA' : '-' }}</td>
<td class="text-center"><strong>{{ number_format($paie->salaire_net, 0, ',', ' ') }} FCFA</strong></td>

                    <td class="text-center"><span class="{{ $badgeClass }}">{{ $statutLabel }}</span></td>
        
                    <td class="text-center">

                        <div class="actions-group">
                            <!-- Voir -->
                        <!-- Voir -->
<button type="button" class="action-square-btn" title="Voir le bulletin"
    onclick="ouvrirModalVoirPaie('{{ addslashes($nomEmp) }}', '{{ $paie->mois }}', '{{ number_format($paie->salaire_base, 0, ',', ' ') }} FCFA', '{{ number_format($paie->primes, 0, ',', ' ') }} FCFA', '{{ number_format($paie->retenues, 0, ',', ' ') }} FCFA', '{{ number_format($paie->salaire_net, 0, ',', ' ') }} FCFA', '{{ $statutLabel }}')">
    <svg width="16" height="16" viewBox="0 0 16 16" fill="#111827"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
</button>

<!-- Modifier -->
<button type="button" class="action-square-btn" title="Modifier"
    onclick="ouvrirModalModifierPaie('{{ route('admin.paie.update', $paie) }}', '{{ $paie->mois }}', '{{ $paie->salaire_base }}', '{{ $paie->primes }}', '{{ $paie->retenues }}', '{{ $paie->statut }}')">
    <svg width="16" height="16" viewBox="0 0 16 16" fill="#16a34a"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/></svg>
</button>

                            <!-- Supprimer -->
                            <button type="button" class="action-square-btn" title="Supprimer"
                                onclick="ouvrirModalSupprimerPaie('{{ route('admin.paie.destroy', $paie) }}', '{{ addslashes($nomEmp) }}', '{{ $paie->mois }}')">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="#dc2626"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align: center; padding: 20px;">Aucune fiche de paie générée pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- MODALE 1 : GÉNÉRER UNE PAIE -->
<div id="paieModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Générer une fiche de paie</h2>
            <span class="close-btn" onclick="fermerModal('paieModal')">&times;</span>
        </div>
        <form action="{{ route('admin.paie.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label>Employé *</label>
                    <select name="employe_id" required>
                        <option value="">-- Sélectionner un employé --</option>
                        @foreach($employes as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->nom }} {{ $emp->prenom }} ({{ $emp->matricule }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Période (Mois/Année) *</label>
                    <input type="month" name="mois" value="{{ date('Y-m') }}" required  style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; box-sizing: border-box; outline: none;">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Salaire de base (FCFA) *</label><input type="number" name="salaire_base" min="0" placeholder="Ex: 150000" required></div>
                <div class="form-group"><label>Primes (FCFA)</label><input type="number" name="primes" min="0" value="0"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Retenue absences (FCFA)</label><input type="number" name="deductions" min="0" value="0"></div>
                <div class="form-group">
                    <label>Statut *</label>
                    <select name="statut" required>
                        <option value="paye">Payé</option>
                        <option value="en_attente">En attente</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" onclick="fermerModal('paieModal')">Annuler</button>
                <button type="submit" class="btn btn-primary">Valider la paie</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALE 2 : VOIR LE BULLETIN -->
<div id="voirPaieModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 480px; padding: 24px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; margin-bottom: 16px;">
            <h2 style="margin: 0; font-size: 20px;">Bulletin de paie</h2>
            <span class="close-btn" onclick="fermerModal('voirPaieModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; gap: 10px; font-size: 15px;">
            <div><strong>Employé :</strong> <span id="vPaieEmp"></span></div>
            <div><strong>Période :</strong> <span id="vPaieMois"></span></div>
            <div><strong>Salaire de base :</strong> <span id="vPaieSalaire"></span></div>
            <div><strong>Primes :</strong> <span id="vPaiePrimes"></span></div>
            <div><strong>Retenue absences :</strong> <span id="vPaieAbs"></span></div>
            <div><strong>Net à payer :</strong> <strong id="vPaieNet" style="color: #16a34a;"></strong></div>
            <div><strong>Statut :</strong> <span id="vPaieStatut"></span></div>
        </div>
        <div style="display: flex; justify-content: flex-end; margin-top: 16px;">
            <button type="button" onclick="fermerModal('voirPaieModal')" style="background: #f3f4f6; border: 1px solid #e5e7eb; padding: 8px 20px; border-radius: 6px; font-weight: 700; cursor: pointer;">Fermer</button>
        </div>
    </div>
</div>

<!-- MODALE 3 : MODIFIER LA PAIE -->
<!-- MODALE 3 : MODIFIER LA PAIE -->
<div id="modifierPaieModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 520px; padding: 24px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; margin-bottom: 16px;">
            <h2 style="margin: 0; font-size: 20px;">Modifier la fiche de paie</h2>
            <span class="close-btn" onclick="fermerModal('modifierPaieModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <form id="formModifierPaie" method="POST">
            @csrf
            @method('PUT')
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; gap: 12px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Période *</label><input type="month" id="editPaieMois" name="mois" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Statut *</label><select id="editPaieStatut" name="statut" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="paye">Payé</option><option value="en_attente">En attente</option></select></div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Salaire de base *</label><input type="number" id="editPaieSalaire" name="salaire_base" min="0" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Primes</label><input type="number" id="editPaiePrimes" name="primes" min="0" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
                </div>
                <div><label style="display:block;font-weight:600;margin-bottom:4px;">Retenue absences</label><input type="number" id="editPaieAbs" name="deductions" min="0" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
                <button type="button" onclick="fermerModal('modifierPaieModal')" style="background:#f3f4f6;border:1px solid #e5e7eb;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Annuler</button>
                <button type="submit" style="background:#d69e2e;border:none;padding:8px 20px;border-radius:6px;font-weight:700;cursor:pointer;">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALE 4 : SUPPRIMER LA PAIE -->
<div id="supprimerPaieModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 440px; padding: 24px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; margin-bottom: 16px;">
            <h2 style="margin: 0; font-size: 20px; color: #dc2626;">Confirmer la suppression</h2>
            <span class="close-btn" onclick="fermerModal('supprimerPaieModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:16px;text-align:center;font-size:15px;">
            Supprimer le bulletin de <strong id="supprPaieEmp"></strong> (<span id="supprPaieMois"></span>) ?
        </div>
        <form id="formSupprimerPaie" method="POST">
            @csrf
            @method('DELETE')
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
                <button type="button" onclick="fermerModal('supprimerPaieModal')" style="background:#f3f4f6;border:1px solid #e5e7eb;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Annuler</button>
                <button type="submit" style="background:#dc2626;color:#fff;border:none;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Oui, supprimer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

    function ouvrirModalVoirPaie(emp, mois, salaire, primes, abs, net, statut) {
        document.getElementById('vPaieEmp').textContent = emp;
        document.getElementById('vPaieMois').textContent = mois;
        document.getElementById('vPaieSalaire').textContent = salaire;
        document.getElementById('vPaiePrimes').textContent = primes;
        document.getElementById('vPaieAbs').textContent = abs;
        document.getElementById('vPaieNet').textContent = net;
        document.getElementById('vPaieStatut').textContent = statut;
        ouvrirModal('voirPaieModal');
    }

    function ouvrirModalModifierPaie(url, mois, salaire, primes, abs, statut) {
        document.getElementById('formModifierPaie').action = url;
        document.getElementById('editPaieMois').value = mois;
        document.getElementById('editPaieSalaire').value = salaire;
        document.getElementById('editPaiePrimes').value = primes;
        document.getElementById('editPaieAbs').value = abs;
        document.getElementById('editPaieStatut').value = statut;
        ouvrirModal('modifierPaieModal');
    }

    function ouvrirModalSupprimerPaie(url, emp, mois) {
        document.getElementById('formSupprimerPaie').action = url;
        document.getElementById('supprPaieEmp').textContent = emp;
        document.getElementById('supprPaieMois').textContent = mois;
        ouvrirModal('supprimerPaieModal');
    }
</script>
@endsection
