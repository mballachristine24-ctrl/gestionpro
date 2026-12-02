@extends('layouts.manager')

@section('title', 'Mon équipe')

@section('main_wrapper')
<main class="main-content">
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

    <!-- RANGÉE 1 : 4 cartes blanches de statistiques -->
    <section class="equipe-stats-grid">
        <div class="equipe-stat-card" style="display:flex; flex-direction:column; justify-content:space-between;">
            <span>Présences</span>
            <strong style="font-size:22px; color:#111827; margin-top:6px;">{{ $nbPresences }}</strong>
        </div>

        <div class="equipe-stat-card" style="display:flex; flex-direction:column; justify-content:space-between;">
            <span>En congés</span>
            <strong style="font-size:22px; color:#111827; margin-top:6px;">{{ $nbEnConges }}</strong>
        </div>

        <div class="equipe-stat-card" style="display:flex; flex-direction:column; justify-content:space-between;">
            <span>Non pointés / Distanciel</span>
            <strong style="font-size:22px; color:#111827; margin-top:6px;">{{ $nbAbsences }}</strong>
        </div>

        <div class="equipe-stat-card" style="display:flex; flex-direction:column; justify-content:space-between;">
            <span>Demandes en attente</span>
            <strong style="font-size:22px; color:#eab308; margin-top:6px;">{{ $nbDemandesAttente }}</strong>
        </div>
    </section>

    <!-- RANGÉE 2 : Barre de recherche à gauche + Bouton "+ Ajouter un membre" à droite -->
    <section class="equipe-toolbar">
        <form method="GET" action="{{ route('manager.equipe') }}" class="equipe-search-box">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un collaborateur...">
        </form>

        <button type="button" class="btn-equipe-light" onclick="ouvrirModalMembre()">
            + Ajouter un membre
        </button>
    </section>

    <!-- RANGÉE 3 : Tableau des collaborateurs -->
    <section class="equipe-table-wrapper">
        <table class="equipe-table">
            <thead>
                <tr>
                    <th>Collaborateur</th>
                    <th class="text-center">Poste</th>
                    <th class="text-center">Type contrat</th>
                    <th class="text-center">Statut du jour</th>
                    <th class="text-right">Demandes en attente</th>
                </tr>
            </thead>
            <tbody>
                @forelse($membres as $membre)
                    @php
                        $dernierContrat = $membre->contrats->sortByDesc('id')->first();
                        $nbAttenteMembre = $membre->conges->where('statut', 'en_attente')->count();

                        if (in_array($membre->id, $idsEnConge)) {
                            $statutJour = 'En congé';
                            $statutStyle = 'background:#fef3c7; color:#92400e;';
                        } elseif (in_array($membre->id, $idsPresents)) {
                            $statutJour = 'Présent (Bureau)';
                            $statutStyle = 'background:#dcfce7; color:#166534;';
                        } else {
                            $statutJour = 'Actif / Distanciel';
                            $statutStyle = 'background:#e5e7eb; color:#374151;';
                        }
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $membre->nom }} {{ $membre->prenom }}</strong>
                            <br><small style="color:#6b7280;">{{ $membre->departement }} • {{ $membre->matricule }}</small>
                        </td>
                        <td class="text-center">{{ $membre->poste }}</td>
                        <td class="text-center">{{ $dernierContrat->type_contrat ?? 'Non défini' }}</td>
                        <td class="text-center">
                            <span style="padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600; {{ $statutStyle }}">
                                {{ $statutJour }}
                            </span>
                        </td>
                        <td class="text-right">
                            @if($nbAttenteMembre > 0)
                                <a href="{{ route('manager.validation') }}" style="background:#facc15; color:#111827; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; text-decoration:none;">
                                    {{ $nbAttenteMembre }} en attente
                                </a>
                            @else
                                <span style="color:#6b7280; font-size:13px;">Aucune</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 25px; color: #6b7280;">
                            Aucun membre trouvé dans votre équipe.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <!-- MODALE : AJOUTER UN MEMBRE À L'ÉQUIPE -->
    <div id="addMembreModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Ajouter un membre à l'équipe</h2>
                <span class="close-btn" onclick="fermerModalMembre()">&times;</span>
            </div>
            <form action="{{ route('manager.equipe.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom *</label>
                        <input type="text" name="nom" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom *</label>
                        <input type="text" name="prenom" required>
                    </div>
                </div>
                                <div class="form-group">
                    <label>Email professionnel *</label>
                    <input type="email" name="email" placeholder="collaborateur@entreprise.cm" required
                           style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; box-sizing: border-box; outline: none;">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Poste *</label>
                        <input type="text" name="poste" placeholder="Ex: Développeur, Designer..." required>
                    </div>
                    <div class="form-group">
                        <label>Département *</label>
                        <select name="departement" required>
                            <option value="IT">IT</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Logistique">Logistique</option>
                            <option value="Design Digital">Design Digital</option>
                            <option value="Finance">Finance</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" onclick="fermerModalMembre()">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter le membre</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    function ouvrirModalMembre() { document.getElementById('addMembreModal').style.display = 'flex'; }
    function fermerModalMembre() { document.getElementById('addMembreModal').style.display = 'none'; }
</script>
@endsection
