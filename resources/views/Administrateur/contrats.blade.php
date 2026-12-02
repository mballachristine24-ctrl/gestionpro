@extends('layouts.admin')

@section('title', 'Contrats')

@section('content')
<style>
    .badge-statut { display: inline-block; min-width: 100px; padding: 6px 14px; border-radius: 5px; font-size: 13px; font-weight: 600; text-align: center; color: #ffffff; }
    .statut-actif { background-color: #2ecc71; }
    .statut-renouveler { background-color: #f39c12; }
    .statut-expire { background-color: #e74c3c; }
    .actions-group { display: inline-flex; align-items: center; gap: 6px; }
    .action-square-btn { width: 32px !important; height: 32px !important; padding: 0 !important; margin: 0 !important; background-color: #f3f4f6 !important; border: 1px solid #9ca3af !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; cursor: pointer; line-height: 1 !important; overflow: visible !important; }
    .action-square-btn:hover { background-color: #e5e7eb !important; }
    .action-square-btn svg { display: block !important; pointer-events: none; }
</style>

<div class="contracts-header">
    <div class="header-left">
        <h1>Gestion des contrats</h1>
        <form method="GET" action="{{ route('admin.contrats.index') }}" class="search-box-icon">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un contrat..." onchange="this.form.submit()">
        </form>
    </div>

    <div class="header-right">
        <button type="button" class="btn btn-primary" onclick="ouvrirModal('contratModal')">+ Ajouter un contrat</button>
        <form method="GET" action="{{ route('admin.contrats.index') }}" class="filter-dropdown">
            <i class="bi bi-funnel"></i>
            <select name="expiration" onchange="this.form.submit()">
                <option value="">Filtrer par date d'expiration</option>
                <option value="indetermine" {{ request('expiration') == 'indetermine' ? 'selected' : '' }}>Sans date de fin (CDI)</option>
                <option value="determine" {{ request('expiration') == 'determine' ? 'selected' : '' }}>Avec date de fin (CDD / Stage)</option>
            </select>
        </form>
    </div>
</div>

<div class="table-card">
    <table class="contracts-table">
        <thead>
            <tr>
                <th>EMPLOYÉ</th>
                <th class="text-center">DÉBUT</th>
                <th class="text-center">FIN</th>
                <th class="text-center">TYPE</th>
                <th class="text-center">STATUT</th>
                <th class="text-center">ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contrats as $contrat)
                @php
                    $nomEmploye = $contrat->employe ? ($contrat->employe->nom . ' ' . $contrat->employe->prenom) : 'Employé inconnu';
                    $debut = \Carbon\Carbon::parse($contrat->date_debut)->format('d/m/Y');
                    $fin = $contrat->date_fin ? \Carbon\Carbon::parse($contrat->date_fin)->format('d/m/Y') : 'Indéterminée';
                    $statut = $contrat->statut;
                    $classeBadge = ($statut === 'Actif' || $statut === 'actif') ? 'statut-actif' : ($statut === 'A renouveler' ? 'statut-renouveler' : 'statut-expire');
                    $libelleStatut = ($statut === 'Actif' || $statut === 'actif') ? 'Actif' : ($statut === 'A renouveler' ? 'À renouveler' : 'Expiré');
                @endphp
                <tr>
                    <td>{{ $nomEmploye }}</td>
                    <td class="text-center">{{ $debut }}</td>
                    <td class="text-center">{{ $fin }}</td>
                    <td class="text-center">{{ $contrat->type_contrat }}</td>
                    <td class="text-center"><span class="badge-statut {{ $classeBadge }}">{{ $libelleStatut }}</span></td>
                    <td class="text-center">
                        <div class="actions-group">
                            <button type="button" class="action-square-btn" title="Voir" onclick="ouvrirModalVoirContrat('{{ addslashes($nomEmploye) }}', '{{ $contrat->type_contrat }}', '{{ $debut }}', '{{ $fin }}', '{{ number_format($contrat->salaire_base, 0, ',', ' ') }} FCFA', '{{ $libelleStatut }}')">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="#111827"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                            </button>
                            <button type="button" class="action-square-btn" title="Modifier" onclick="ouvrirModalModifierContrat('{{ route('admin.contrats.update', $contrat) }}', '{{ $contrat->type_contrat }}', '{{ $contrat->date_debut }}', '{{ $contrat->date_fin }}', '{{ $contrat->salaire_base }}', '{{ $statut }}')">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="#16a34a"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/></svg>
                            </button>
                            <button type="button" class="action-square-btn" title="Supprimer" onclick="ouvrirModalSupprimerContrat('{{ route('admin.contrats.destroy', $contrat) }}', '{{ addslashes($nomEmploye) }}')">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="#dc2626"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; padding: 20px;">Aucun contrat enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- MODALE 1 : AJOUTER -->
<div id="contratModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <div class="modal-header"><h2>Ajouter un nouveau contrat</h2><span class="close-btn" onclick="fermerModal('contratModal')">&times;</span></div>
        <form action="{{ route('admin.contrats.store') }}" method="POST">
            @csrf
            <div class="form-group"><label>Employé *</label><select name="employe_id" required><option value="">-- Sélectionner --</option>@foreach($employes as $emp)<option value="{{ $emp->id }}">{{ $emp->nom }} {{ $emp->prenom }}</option>@endforeach</select></div>
            <div class="form-row">
                <div class="form-group"><label>Type *</label><select name="type_contrat" required><option value="CDI">CDI</option><option value="CDD">CDD</option><option value="Stage">Stage</option><option value="Freelance">Freelance</option></select></div>
                <div class="form-group"><label>Statut *</label><select name="statut" required><option value="Actif">Actif</option><option value="A renouveler">À renouveler</option><option value="Expiré">Expiré</option></select></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Début *</label><input type="date" name="date_debut" required></div>
                <div class="form-group"><label>Fin</label><input type="date" name="date_fin"></div>
            </div>
            <div class="form-group"><label>Salaire (FCFA) *</label><input type="number" name="salaire_base" min="0" value="0" required></div>
            <div class="modal-footer"><button type="button" class="btn btn-light" onclick="fermerModal('contratModal')">Annuler</button><button type="submit" class="btn btn-primary">Enregistrer</button></div>
        </form>
    </div>
</div>

<!-- MODALE 2 : VOIR -->
<div id="voirContratModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 500px; padding: 24px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; margin-bottom: 16px;">
            <h2 style="margin: 0; font-size: 20px;">Détails du contrat</h2>
            <span class="close-btn" onclick="fermerModal('voirContratModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; gap: 10px; font-size: 15px;">
            <div><strong>Employé :</strong> <span id="voirContratEmploye"></span></div>
            <div><strong>Type :</strong> <span id="voirContratType"></span></div>
            <div><strong>Début :</strong> <span id="voirContratDebut"></span></div>
            <div><strong>Fin :</strong> <span id="voirContratFin"></span></div>
            <div><strong>Salaire :</strong> <span id="voirContratSalaire"></span></div>
            <div><strong>Statut :</strong> <span id="voirContratStatut"></span></div>
        </div>
        <div style="display: flex; justify-content: flex-end; margin-top: 16px;">
            <button type="button" onclick="fermerModal('voirContratModal')" style="background: #f3f4f6; border: 1px solid #e5e7eb; padding: 8px 20px; border-radius: 6px; font-weight: 700; cursor: pointer;">Fermer</button>
        </div>
    </div>
</div>
<!-- MODALE 3 : MODIFIER -->
<div id="modifierContratModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 520px; padding: 24px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; margin-bottom: 16px;">
            <h2 style="margin: 0; font-size: 20px;">Modifier le contrat</h2>
            <span class="close-btn" onclick="fermerModal('modifierContratModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <form id="formModifierContrat" method="POST">
            @csrf
            @method('PUT')
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; gap: 12px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Type *</label><select id="editContratType" name="type_contrat" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="CDI">CDI</option><option value="CDD">CDD</option><option value="Stage">Stage</option><option value="Freelance">Freelance</option></select></div>
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Statut *</label><select id="editContratStatut" name="statut" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="Actif">Actif</option><option value="A renouveler">À renouveler</option><option value="Expiré">Expiré</option></select></div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Début *</label><input type="date" id="editContratDebut" name="date_debut" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Fin</label><input type="date" id="editContratFin" name="date_fin" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
                </div>
                <div><label style="display:block;font-weight:600;margin-bottom:4px;">Salaire de base (FCFA) *</label><input type="number" id="editContratSalaire" name="salaire_base" min="0" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
                <button type="button" onclick="fermerModal('modifierContratModal')" style="background:#f3f4f6;border:1px solid #e5e7eb;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Annuler</button>
                <button type="submit" style="background:#d69e2e;border:none;padding:8px 20px;border-radius:6px;font-weight:700;cursor:pointer;">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALE 4 : SUPPRIMER -->
<div id="supprimerContratModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 440px; padding: 24px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; margin-bottom: 16px;">
            <h2 style="margin: 0; font-size: 20px; color: #dc2626;">Confirmer la suppression</h2>
            <span class="close-btn" onclick="fermerModal('supprimerContratModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:16px;text-align:center;font-size:15px;">
            Voulez-vous vraiment supprimer le contrat de <strong id="supprimerNomContrat"></strong> ?
        </div>
        <form id="formSupprimerContrat" method="POST">
            @csrf
            @method('DELETE')
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
                <button type="button" onclick="fermerModal('supprimerContratModal')" style="background:#f3f4f6;border:1px solid #e5e7eb;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Annuler</button>
                <button type="submit" style="background:#dc2626;color:#fff;border:none;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Oui, supprimer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

    function ouvrirModalVoirContrat(employe, type, debut, fin, salaire, statut) {
        document.getElementById('voirContratEmploye').textContent = employe;
        document.getElementById('voirContratType').textContent = type;
        document.getElementById('voirContratDebut').textContent = debut;
        document.getElementById('voirContratFin').textContent = fin;
        document.getElementById('voirContratSalaire').textContent = salaire;
        document.getElementById('voirContratStatut').textContent = statut;
        ouvrirModal('voirContratModal');
    }

    function ouvrirModalModifierContrat(url, type, debut, fin, salaire, statut) {
        document.getElementById('formModifierContrat').action = url;
        document.getElementById('editContratType').value = type;
        document.getElementById('editContratDebut').value = debut;
        document.getElementById('editContratFin').value = fin;
        document.getElementById('editContratSalaire').value = salaire;
        document.getElementById('editContratStatut').value = (statut === 'actif') ? 'Actif' : statut;
        ouvrirModal('modifierContratModal');
    }

    function ouvrirModalSupprimerContrat(url, employe) {
        document.getElementById('formSupprimerContrat').action = url;
        document.getElementById('supprimerNomContrat').textContent = employe;
        ouvrirModal('supprimerContratModal');
    }
</script>
@endsection
