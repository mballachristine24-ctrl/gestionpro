@extends('layouts.admin')

@section('title', 'Employés')

@section('content')
<style>
    .badge-statut { display: inline-block; min-width: 95px; padding: 6px 14px; border-radius: 5px; font-size: 13px; font-weight: 600; text-align: center; color: #ffffff; }
    .statut-actif { background-color: #2ecc71; }
    .statut-conge { background-color: #111111; }
    .statut-inactif { background-color: #e74c3c; }
    .actions-group { display: inline-flex; align-items: center; gap: 6px; }
    .action-square-btn { width: 32px !important; height: 32px !important; padding: 0 !important; margin: 0 !important; background-color: #f3f4f6 !important; border: 1px solid #9ca3af !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; cursor: pointer; line-height: 1 !important; overflow: visible !important; }
    .action-square-btn:hover { background-color: #e5e7eb !important; }
    .action-square-btn svg { display: block !important; pointer-events: none; }
</style>

<div class="content-top-bar">
    <h1>Employés</h1>
    <form method="GET" action="{{ route('admin.employes.index') }}" class="search-box">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher...">
    </form>
</div>

<div class="actions-bar">
    <button type="button" class="btn btn-primary" onclick="ouvrirModal('employeModal')">+ Ajouter un employé</button>
    <form method="GET" action="{{ route('admin.employes.index') }}" class="filter-dropdown">
        <i class="bi bi-funnel"></i>
        <select name="departement" onchange="this.form.submit()">
            <option value="">Filtrer par département</option>
            @foreach(['IT', 'RH', 'Design', 'Marketing', 'Logistique', 'Transport'] as $dept)
                <option value="{{ $dept }}" {{ request('departement') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="table-card">
    <table id="employeesTable">
        <thead>
            <tr>
                <th>NOM ET PRENOM</th>
                <th>POSTE</th>
                <th>DEPARTEMENT</th>
                <th>CONTRAT</th>
                <th>STATUT</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employes as $employe)
                @php
                    $dernierContrat = $employe->contrats->last();
                    $statut = $dernierContrat->statut ?? 'actif';
                    $classeBadge = $statut === 'actif' ? 'statut-actif' : ($statut === 'en_conge' ? 'statut-conge' : 'statut-inactif');
                    $libelleStatut = $statut === 'actif' ? 'Actif' : ($statut === 'en_conge' ? 'En congé' : 'Inactif');
                @endphp
                <tr>
                    <td>{{ $employe->nom }} {{ $employe->prenom }}</td>
                    <td>{{ $employe->poste }}</td>
                    <td>{{ $employe->departement }}</td>
                    <td>{{ $dernierContrat->type_contrat ?? 'N/A' }}</td>
                    <td><span class="badge-statut {{ $classeBadge }}">{{ $libelleStatut }}</span></td>
                    <td>
                        <div class="actions-group">
                            <button type="button" class="action-square-btn" title="Voir" onclick="ouvrirModalVoir('{{ $employe->matricule }}', '{{ addslashes($employe->nom . ' ' . $employe->prenom) }}', '{{ $employe->user->email ?? '' }}', '{{ addslashes($employe->poste) }}', '{{ $employe->departement }}', '{{ $dernierContrat->type_contrat ?? 'N/A' }}', '{{ $libelleStatut }}')">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="#111827"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                            </button>
                            <button type="button" class="action-square-btn" title="Modifier" onclick="ouvrirModalModifier('{{ route('admin.employes.update', $employe) }}', '{{ addslashes($employe->nom . ' ' . $employe->prenom) }}', '{{ $employe->user->email ?? '' }}', '{{ addslashes($employe->poste) }}', '{{ $employe->departement }}', '{{ $dernierContrat->type_contrat ?? 'CDI' }}', '{{ $statut }}')">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="#16a34a"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/></svg>
                            </button>
                            <button type="button" class="action-square-btn" title="Supprimer" onclick="ouvrirModalSupprimer('{{ route('admin.employes.destroy', $employe) }}', '{{ addslashes($employe->nom . ' ' . $employe->prenom) }}')">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="#dc2626"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; padding: 20px;">Aucun employé enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- MODALE 1 : AJOUTER -->
<div id="employeModal" class="modal-overlay" style="display: none;">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Ajouter un nouvel employé</h2>
            <span class="close-btn" onclick="fermerModal('employeModal')">&times;</span>
        </div>
        <form action="{{ route('admin.employes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group"><label>Photo (optionnel)</label><input type="file" name="photo" accept="image/*"></div>
            <div class="form-group"><label>Nom et Prénom *</label><input type="text" name="nom_complet" required></div>
                            <div class="form-group">
                    <label>Email professionnel *</label>
                    <input type="email" name="email" placeholder="collaborateur@entreprise.cm" required
                           style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; box-sizing: border-box; outline: none;">
                </div>

            <div class="form-row">
                <div class="form-group"><label>Poste *</label><select name="poste" required><option value="Comptable">Comptable</option><option value="Développeur">Développeur</option><option value="Technicien">Technicien</option><option value="Juriste">Juriste</option><option value="Secrétaire">Secrétaire</option><option value="Commerciale">Commerciale</option></select></div>
                <div class="form-group"><label>Département *</label><select name="departement" required><option value="IT">IT</option><option value="RH">RH</option><option value="Design">Design</option><option value="Marketing">Marketing</option><option value="Logistique">Logistique</option><option value="Transport">Transport</option></select></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Contrat *</label><select name="type_contrat" required><option value="CDI">CDI</option><option value="CDD">CDD</option><option value="Stage">Stage</option></select></div>
                <div class="form-group"><label>Statut *</label><select name="statut" required><option value="actif">Actif</option><option value="en_conge">En congé</option><option value="inactif">Inactif</option></select></div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Enregistrer l'employé</button>
        </form>
    </div>
</div>

<!-- MODALE 2 : VOIR -->
<div id="voirEmployeModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 520px; padding: 24px 28px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 14px; margin-bottom: 18px;">
            <h2 style="margin: 0; font-size: 20px;">Détails de l'employé</h2>
            <span class="close-btn" onclick="fermerModal('voirEmployeModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; display: flex; flex-direction: column; gap: 10px; font-size: 15px;">
            <div><strong>Matricule :</strong> <span id="voirMatricule"></span></div>
            <div><strong>Nom et Prénom :</strong> <span id="voirNom"></span></div>
            <div><strong>Email :</strong> <span id="voirEmail"></span></div>
            <div><strong>Poste :</strong> <span id="voirPoste"></span></div>
            <div><strong>Département :</strong> <span id="voirDepartement"></span></div>
            <div><strong>Contrat :</strong> <span id="voirContrat"></span></div>
            <div><strong>Statut :</strong> <span id="voirStatut"></span></div>
        </div>
        <div style="display: flex; justify-content: flex-end; border-top: 1px solid #e5e7eb; padding-top: 14px; margin-top: 18px;">
            <button type="button" onclick="fermerModal('voirEmployeModal')" style="background: #f3f4f6; border: 1px solid #e5e7eb; padding: 8px 20px; border-radius: 6px; font-weight: 700; cursor: pointer;">Fermer</button>
        </div>
    </div>
</div>
<!-- MODALE 3 : MODIFIER -->
<div id="modifierEmployeModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 560px; padding: 24px 28px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 14px; margin-bottom: 18px;">
            <h2 style="margin: 0; font-size: 20px;">Modifier l'employé</h2>
            <span class="close-btn" onclick="fermerModal('modifierEmployeModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <form id="formModifierEmploye" method="POST">
            @csrf
            @method('PUT')
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                <div><label style="display:block;font-weight:600;margin-bottom:4px;">Nom et Prénom *</label><input type="text" id="editNom" name="nom_complet" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
                <div><label style="display:block;font-weight:600;margin-bottom:4px;">Email *</label><input type="email" id="editEmail" name="email" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box;"></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Poste *</label><select id="editPoste" name="poste" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="Comptable">Comptable</option><option value="Développeur">Développeur</option><option value="Technicien">Technicien</option><option value="Juriste">Juriste</option><option value="Secrétaire">Secrétaire</option><option value="Commerciale">Commerciale</option></select></div>
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Département *</label><select id="editDepartement" name="departement" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="IT">IT</option><option value="RH">RH</option><option value="Design">Design</option><option value="Marketing">Marketing</option><option value="Logistique">Logistique</option><option value="Transport">Transport</option></select></div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Contrat *</label><select id="editContrat" name="type_contrat" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="CDI">CDI</option><option value="CDD">CDD</option><option value="Stage">Stage</option></select></div>
                    <div><label style="display:block;font-weight:600;margin-bottom:4px;">Statut *</label><select id="editStatut" name="statut" required style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="actif">Actif</option><option value="en_conge">En congé</option><option value="inactif">Inactif</option></select></div>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;border-top:1px solid #e5e7eb;padding-top:14px;margin-top:18px;">
                <button type="button" onclick="fermerModal('modifierEmployeModal')" style="background:#f3f4f6;border:1px solid #e5e7eb;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Annuler</button>
                <button type="submit" style="background:#d69e2e;border:none;padding:8px 20px;border-radius:6px;font-weight:700;cursor:pointer;">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALE 4 : SUPPRIMER -->
<div id="supprimerEmployeModal" class="modal-overlay" style="display: none;">
    <div class="modal-box" style="max-width: 440px; padding: 24px 28px; border-radius: 12px; background: #fff;">
        <div class="modal-header" style="display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 14px; margin-bottom: 18px;">
            <h2 style="margin: 0; font-size: 20px; color: #dc2626;">Confirmer la suppression</h2>
            <span class="close-btn" onclick="fermerModal('supprimerEmployeModal')" style="font-size: 24px; cursor: pointer;">&times;</span>
        </div>
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:16px;text-align:center;font-size:15px;">
            Voulez-vous vraiment supprimer <strong id="supprimerNomEmploye"></strong> ?<br>
            <small style="color:#6b7280;display:block;margin-top:5px;">Cette action supprimera aussi son compte et son contrat.</small>
        </div>
        <form id="formSupprimerEmploye" method="POST">
            @csrf
            @method('DELETE')
            <div style="display:flex;justify-content:flex-end;gap:10px;border-top:1px solid #e5e7eb;padding-top:14px;margin-top:18px;">
                <button type="button" onclick="fermerModal('supprimerEmployeModal')" style="background:#f3f4f6;border:1px solid #e5e7eb;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Annuler</button>
                <button type="submit" style="background:#dc2626;color:#fff;border:none;padding:8px 18px;border-radius:6px;font-weight:700;cursor:pointer;">Oui, supprimer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

    function ouvrirModalVoir(matricule, nom, email, poste, departement, contrat, statut) {
        document.getElementById('voirMatricule').textContent = matricule;
        document.getElementById('voirNom').textContent = nom;
        document.getElementById('voirEmail').textContent = email;
        document.getElementById('voirPoste').textContent = poste;
        document.getElementById('voirDepartement').textContent = departement;
        document.getElementById('voirContrat').textContent = contrat;
        document.getElementById('voirStatut').textContent = statut;
        ouvrirModal('voirEmployeModal');
    }

    function ouvrirModalModifier(url, nom, email, poste, departement, contrat, statut) {
        document.getElementById('formModifierEmploye').action = url;
        document.getElementById('editNom').value = nom;
        document.getElementById('editEmail').value = email;
        document.getElementById('editPoste').value = poste;
        document.getElementById('editDepartement').value = departement;
        document.getElementById('editContrat').value = contrat;
        document.getElementById('editStatut').value = statut;
        ouvrirModal('modifierEmployeModal');
    }

    function ouvrirModalSupprimer(url, nom) {
        document.getElementById('formSupprimerEmploye').action = url;
        document.getElementById('supprimerNomEmploye').textContent = nom;
        ouvrirModal('supprimerEmployeModal');
    }
</script>
@endsection
