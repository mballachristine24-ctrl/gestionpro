@extends('layouts.employe')

@section('title', 'Mon profil')

@section('main_wrapper')
<main class="main-content">
    <!-- Titre de la page -->
    <div class="profil-emp-title">
        <h1>Mon profil - informations personnelles</h1>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    @php
        $photoUrl = $employe->photo
            ? asset('storage/' . $employe->photo)
            : asset('images/logo_gestionpro_transparent.png');
    @endphp

    <!-- BANNIÈRE SUPÉRIEURE BLANCHE -->
    <section class="profil-emp-banner">
        <div class="profil-emp-user-box">
            <div class="profil-emp-avatar">
                <img src="{{ $photoUrl }}" alt="{{ $employe->nom }}">
            </div>
            <div class="profil-emp-meta">
                <h2>{{ $employe->nom }} {{ $employe->prenom }}</h2>
                <span class="profil-emp-role">{{ $employe->poste }}</span>
                <span class="profil-emp-badge-actif">Actif • {{ $employe->matricule }}</span>
            </div>
        </div>

        <div class="profil-emp-banner-actions">
            <button type="button" class="profil-emp-btn-sm" onclick="ouvrirModalProfil('editProfilModal')">Modifier les infos</button>
            <!-- <button type="button" class="profil-emp-btn-sm" onclick="ouvrirModalProfil('contactRhModal')">Contacter RH</button> -->
        </div>
    </section>

    <!-- GRILLE INFÉRIEURE : 3 CARTES BLANCHES -->
    <section class="profil-emp-grid">
        
        <!-- Carte 1 : Coordonnées -->
        <div class="profil-emp-card">
            <h3>Coordonnées</h3>
            <div class="profil-emp-rows">
                <div class="profil-emp-row">
                    <span class="label">Email :</span>
                    <span class="value">{{ Auth::user()->email }}</span>
                </div>
                <div class="profil-emp-row">
                    <span class="label">Téléphone :</span>
                    <span class="value">{{ $employe->telephone ?? 'Non renseigné' }}</span>
                </div>
                <div class="profil-emp-row">
                    <span class="label">Adresse :</span>
                    <span class="value">{{ $employe->adresse ?? 'Non renseignée' }} {{ $employe->ville ? '(' . $employe->ville . ')' : '' }}</span>
                </div>
            </div>
            <button type="button" class="profil-emp-btn-full" onclick="ouvrirModalProfil('editProfilModal')">Modifier les infos</button>
        </div>

        <!-- Carte 2 : Informations opérationnelles -->
        <div class="profil-emp-card">
            <h3>Informations opérationnelles</h3>
            <div class="profil-emp-rows">
                <div class="profil-emp-row">
                    <span class="label">Date d'embauche :</span>
                    <span class="value">{{ $employe->date_embauche ? \Carbon\Carbon::parse($employe->date_embauche)->format('d M Y') : 'Non renseignée' }}</span>
                </div>
                <div class="profil-emp-row">
                    <span class="label">Type de contrat :</span>
                    <span class="value">{{ $contratActuel->type_contrat ?? 'En cours' }}</span>
                </div>
                <div class="profil-emp-row">
                    <span class="label">Département :</span>
                    <span class="value">{{ $employe->departement }}</span>
                </div>
            </div>
            <!-- <button type="button" class="profil-emp-btn-full" onclick="ouvrirModalProfil('contactRhModal')">Contacter RH</button> -->
        </div>

        <!-- Carte 3 : Soldes & Statut -->
        <div class="profil-emp-card">
            <h3>Résumé RH</h3>
            <ul class="profil-emp-skills">
                <li>- &nbsp; Matricule : <strong>{{ $employe->matricule }}</strong></li>
                <li>- &nbsp; Solde congés : <strong>{{ $employe->solde_conges ?? 25 }} jours</strong></li>
                <li>- &nbsp; Poste : <strong>{{ $employe->poste }}</strong></li>
                <li>- &nbsp; Département : <strong>{{ $employe->departement }}</strong></li>
            </ul>
        </div>

    </section>

    <!-- MODALE 1 : MODIFIER MES INFORMATIONS -->
    <div id="editProfilModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Modifier mes coordonnées</h2>
                <span class="close-btn" onclick="fermerModalProfil('editProfilModal')">&times;</span>
            </div>
            <form action="{{ route('employe.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Photo de profil (JPG, PNG)</label>
                    <input type="file" name="photo" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" value="{{ $employe->telephone }}" placeholder="Ex: +237 6XX XX XX XX">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="adresse" value="{{ $employe->adresse }}" placeholder="Quartier / Rue">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" value="{{ $employe->ville ?? 'Douala' }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" onclick="fermerModalProfil('editProfilModal')">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODALE 2 : CONTACTER RH -->
    <div id="contactRhModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Contacter le service RH</h2>
                <span class="close-btn" onclick="fermerModalProfil('contactRhModal')">&times;</span>
            </div>
            <form action="{{ route('employe.contacterRh') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Objet de votre message *</label>
                    <input type="text" name="sujet" placeholder="Ex: Mise à jour de contrat, attestation..." required>
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" rows="4" placeholder="Écrivez votre message aux responsables RH..." required style="width:100%; padding:9px 12px; border:1px solid #ccc; border-radius:6px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" onclick="fermerModalProfil('contactRhModal')">Annuler</button>
                    <button type="submit" class="btn btn-primary">Envoyer aux RH</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    function ouvrirModalProfil(id) { document.getElementById(id).style.display = 'flex'; }
    function fermerModalProfil(id) { document.getElementById(id).style.display = 'none'; }
</script>
@endsection
