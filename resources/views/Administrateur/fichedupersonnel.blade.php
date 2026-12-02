@extends('layouts.admin')

@section('title', 'Fiche du personnel')

@section('content')
    <!-- Titre + Sélecteur d'employé -->
    <div class="content-top-bar">
        <h1>Fiche du personnel</h1>

        <form method="GET" action="{{ route('admin.fiches.index') }}" class="filter-dropdown">
            <i class="bi bi-person-badge"></i>
            <select name="employe_id" onchange="this.form.submit()" style="min-width: 240px;">
                @forelse($employes as $emp)
                    <option value="{{ $emp->id }}" {{ ($employeSelectionne && $employeSelectionne->id == $emp->id) ? 'selected' : '' }}>
                        {{ $emp->nom }} {{ $emp->prenom }} ({{ $emp->matricule }})
                    </option>
                @empty
                    <option value="">Aucun employé enregistré</option>
                @endforelse
            </select>
        </form>
    </div>

    @if($employeSelectionne)
        @php
            $contratActuel = $employeSelectionne->contrats->last();
            $derniersConges = $employeSelectionne->conges->sortByDesc('created_at')->take(3);
            $dernierePaie = $employeSelectionne->paies->sortByDesc('created_at')->first();
            $photoUrl = $employeSelectionne->photo
                ? asset('storage/' . $employeSelectionne->photo)
                : asset('images/logo_gestionpro_transparent.png');
        @endphp

        <!-- Grande carte blanche principale -->
        <div class="profile-container-card">
            
            <!-- Colonne de gauche : Photo et Nom/Poste -->
            <div class="profile-left-col">
                <div class="profile-avatar-large">
                    <img src="{{ $photoUrl }}" alt="{{ $employeSelectionne->nom }} {{ $employeSelectionne->prenom }}">
                </div>
                <h2 class="profile-name">{{ $employeSelectionne->nom }} {{ $employeSelectionne->prenom }}</h2>
                <p class="profile-role">{{ $employeSelectionne->poste }}</p>
                <span style="display:inline-block; margin-top:6px; padding:4px 12px; background:#f3f4f6; border-radius:20px; font-size:12px; font-weight:600; color:#374151;">
                    {{ $employeSelectionne->departement }} • {{ $employeSelectionne->matricule }}
                </span>
            </div>

            <!-- Colonne de droite : Onglets + Grille des 4 blocs -->
            <div class="profile-right-col">
                
                <!-- Barre d'onglets -->
                <div class="profile-tabs">
                    <a href="#infos" class="tab-link active">Informations personnelles</a>
                    <a href="#contrat" class="tab-link">Contrat actuel</a>
                    <a href="#conges" class="tab-link">Historique des congés</a>
                    <a href="#paie" class="tab-link">Données de paie</a>
                </div>

                <!-- Grille 2x2 des cartes d'informations -->
                <div class="profile-cards-grid">
                    
                    <!-- CARTE 1 : Informations personnelles -->
                    <div class="info-box" id="infos">
                        <h3 class="info-box-title text-center">Informations personnelles</h3>
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $employeSelectionne->user->email ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Téléphone</span>
                            <span class="info-value">{{ $employeSelectionne->telephone ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Date de naissance</span>
                            <span class="info-value">
                                {{ $employeSelectionne->date_naissance ? \Carbon\Carbon::parse($employeSelectionne->date_naissance)->format('d/m/Y') : 'Non renseignée' }}
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Adresse</span>
                            <span class="info-value">{{ $employeSelectionne->adresse ?? 'Non renseignée' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Ville</span>
                            <span class="info-value">{{ $employeSelectionne->ville ?? 'Douala' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nationalité</span>
                            <span class="info-value">{{ $employeSelectionne->nationalite ?? 'Camerounaise' }}</span>
                        </div>
                    </div>

                    <!-- CARTE 2 : Contrat actuel -->
                    <div class="info-box" id="contrat">
                        <h3 class="info-box-title text-center">Contrat actuel</h3>
                        @if($contratActuel)
                            <div class="info-row">
                                <span class="info-label">Type de contrat</span>
                                <span class="info-value">{{ $contratActuel->type_contrat }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Date de début</span>
                                <span class="info-value">{{ \Carbon\Carbon::parse($contratActuel->date_debut)->format('d/m/Y') }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Date de fin</span>
                                <span class="info-value">
                                    {{ $contratActuel->date_fin ? \Carbon\Carbon::parse($contratActuel->date_fin)->format('d/m/Y') : 'Indéterminée' }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Statut</span>
                                <span class="info-value">{{ ucfirst($contratActuel->statut) }}</span>
                            </div>
                        @else
                            <p style="text-align: center; color: #6b7280; margin-top: 20px;">Aucun contrat enregistré.</p>
                        @endif
                    </div>

                    <!-- CARTE 3 : Historique des congés -->
                    <div class="info-box" id="conges">
                        <div class="info-box-header">
                            <h3 class="info-box-title">Historique des congés</h3>
                            <a href="{{ route('admin.conges.index') }}" class="btn-outline-gold" style="text-decoration:none;">Voir tout</a>
                        </div>

                        @forelse($derniersConges as $conge)
                            @php
                                $libelleStatut = $conge->statut === 'approuve' ? 'Approuvé' : ($conge->statut === 'refuse' ? 'Refusé' : 'En attente');
                            @endphp
                            <div class="leave-history-row">
                                <span>{{ \Carbon\Carbon::parse($conge->date_debut)->format('d/m/Y') }}</span>
                                <span>-</span>
                                <span>{{ \Carbon\Carbon::parse($conge->date_fin)->format('d/m/Y') }} ({{ $conge->type_conge }})</span>
                                <span>-</span>
                                <span class="status-text">{{ $libelleStatut }}</span>
                            </div>
                        @empty
                            <p style="text-align: center; color: #6b7280; margin: 16px 0;">Aucun congé enregistré.</p>
                        @endforelse

                        <div class="info-box-footer">
                            <a href="{{ route('admin.conges.index') }}" class="btn-outline-gold" style="text-decoration:none;">Voir tout</a>
                        </div>
                    </div>

                    <!-- CARTE 4 : Données de paie -->
                    <div class="info-box" id="paie">
                        <div class="info-box-header">
                            <h3 class="info-box-title">Données de paie</h3>
                            <a href="{{ route('admin.paie.index') }}" class="btn-outline-grey" style="text-decoration:none;">Gérer la paie</a>
                        </div>

                        @if($dernierePaie)
                            <div class="info-row">
                                <span class="info-label">Salaire de base</span>
                                <span class="info-value">{{ number_format($dernierePaie->salaire_base, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Net à payer</span>
                                <span class="info-value"><strong>{{ number_format($dernierePaie->salaire_net, 0, ',', ' ') }} FCFA</strong></span>
                            </div>
                            <div class="info-row mt-auto">
                                <span class="info-label">Dernier bulletin</span>
                                <a href="{{ route('admin.paie.index') }}" class="link-gold">{{ $dernierePaie->mois }}</a>
                            </div>
                        @else
                            <div class="info-row">
                                <span class="info-label">Salaire de base</span>
{{ $contratActuel ? number_format($contratActuel->salaire_base, 0, ',', ' ') . ' FCFA' : '0 FCFA' }}
Aucun bulletin généré pour le moment.
@endif
@else

Aucun employé enregistré dans la base de données pour le moment.

@endif
</script>
@endsection