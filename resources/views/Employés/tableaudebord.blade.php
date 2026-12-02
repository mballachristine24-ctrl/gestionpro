@extends('layouts.employe')

@section('title', 'Tableau de bord')

@section('main_wrapper')
<main class="main-content employee-dashboard-layout">
    
    <!-- COLONNE PRINCIPALE DE GAUCHE -->
    <div class="employee-main-col">
        <h1 class="page-title">Espace employé</h1>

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

        <!-- Carte de bienvenue encadrée de jaune doré -->
        <div class="welcome-card">
            <div class="welcome-avatar">
                <img src="{{ $photoUrl }}" alt="{{ $employe->nom }}">
            </div>

            <div class="welcome-content">
                <div class="welcome-greeting">
                    <h2>Bonjour ,{{ $employe->nom }} {{ $employe->prenom }}</h2>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 11V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v0"/>
                        <path d="M14 10V4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v2"/>
                        <path d="M10 10.5V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v8"/>
                        <path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/>
                    </svg>
                </div>

                <div class="welcome-actions">
                    <form action="{{ route('employe.pointer') }}" method="POST" style="display:inline;">
                        @csrf
                        @if(!$presenceAujourdhui)
                            <button type="submit" class="btn-gold-action">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="22" y1="2" x2="11" y2="13"></line>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                </svg>
                                <span>Pointer mon arrivé</span>
                            </button>
                        @elseif(!$presenceAujourdhui->heure_depart)
                            <button type="submit" class="btn-gold-action" style="background-color:#38c149; color:#111111;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Arrivée pointée à {{ \Carbon\Carbon::parse($presenceAujourdhui->heure_arrivee)->format('H\hi') }} (Pointer départ)</span>
                            </button>
                        @else
                            <button type="button" class="btn-gold-action" disabled style="background-color:#38c149; color:#111111; cursor:default;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Journée pointée ({{ \Carbon\Carbon::parse($presenceAujourdhui->heure_arrivee)->format('H\hi') }} - {{ \Carbon\Carbon::parse($presenceAujourdhui->heure_depart)->format('H\hi') }})</span>
                            </button>
                        @endif
                    </form>

                    <button type="button" class="btn-gold-action" onclick="ouvrirModalCongeEmp()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Demandé un congé</span>
                    </button>
                </div>
            </div>

            <!-- FENÊTRE MODALE : NOUVELLE DEMANDE DE CONGÉ -->
            <div id="empCongeModal" class="modal-overlay" style="display: none;">
                <div class="modal-box">
                    <div class="modal-header">
                        <h2>Nouvelle demande de congé</h2>
                        <span class="close-btn" onclick="fermerModalCongeEmp()">&times;</span>
                    </div>

                    <form action="{{ route('employe.conges.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="empLeaveType">Type de congé *</label>
                            <select id="empLeaveType" name="type_conge" required>
                                <option value="Congés payés">Congés payés</option>
                                <option value="RTT">RTT</option>
                                <option value="Congé maladie">Congé maladie</option>
                                <option value="Sans solde">Sans solde</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="empLeaveStart">Du *</label>
                                <input type="date" id="empLeaveStart" name="date_debut" required>
                            </div>

                            <div class="form-group">
                                <label for="empLeaveEnd">Au *</label>
                                <input type="date" id="empLeaveEnd" name="date_fin" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="empLeaveReason">Description / Motif *</label>
                            <textarea id="empLeaveReason" name="motif" rows="4" placeholder="Précisez le motif de votre demande..." required style="width:100%; padding:9px 12px; border:1px solid #ccc; border-radius:6px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" onclick="fermerModalCongeEmp()">Annuler</button>
                            <button type="submit" class="btn btn-primary">Soumettre la demande</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- PANNEAU LATÉRAL DROIT : MON ACTIVITÉ -->
    <aside class="activity-sidebar-card">
        <div class="activity-top-search">
        <!-- <input type="text" id="searchActivite" placeholder="Rechercher une activité..."> -->

            <img src="{{ $photoUrl }}" alt="Profil" class="mini-thumb">
        </div>

        <h2 class="activity-main-title">Mon activité</h2>

        <!-- Section 1 : Mon contrat actuel -->
        <div class="activity-section">
            <div class="activity-section-header">
                <div class="activity-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span>Mon contrat actuel</span>
                </div>
                <a href="{{ route('employe.documents') }}" class="btn-voir-tout">Voir tout</a>
            </div>
            <div class="activity-box">
                @if($contratActuel)
                    <p><strong>{{ $contratActuel->type_contrat }}</strong> — Début : {{ \Carbon\Carbon::parse($contratActuel->date_debut)->format('d/m/Y') }}</p>
                @else
                    <p>Aucun contrat actif enregistré.</p>
                @endif
            </div>
        </div>

             <!-- Section 2 : Mes congés récents -->
        <div class="activity-section">
            <div class="activity-section-header">
                <div class="activity-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span>Mes congés récents</span>
                </div>
                <a href="{{ route('employe.conges.index') }}" class="btn-voir-tout">Voir tout</a>
            </div>
            <div class="activity-box">
                @forelse($derniersConges as $cg)
                    <p style="margin-bottom:4px;">{{ $cg->type }} ({{ $cg->nombre_jours }}j) : <strong>{{ $cg->statut === 'approuve' ? 'Approuvé' : ($cg->statut === 'refuse' ? 'Refusé' : 'En attente') }}</strong></p>
                @empty
                    <p>Aucune demande récente.</p>
                @endforelse
            </div>
        </div>

        <!-- Section 3 : Documents reçus (Bulletins de paie) -->
        <div class="activity-section">
            <div class="activity-section-header">
                <div class="activity-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span>Documents reçus</span>
                </div>
                <a href="{{ route('employe.documents') }}" class="btn-voir-tout">Voir tout</a>
            </div>
            @forelse($dernieresPaies as $paie)
                <div class="activity-doc-item">
                    <p>Bulletin de salaire - {{ $paie->mois }}.pdf</p>
                </div>
            @empty
                <div class="activity-doc-item">
                    <p>Aucun bulletin disponible.</p>
                </div>
            @endforelse
        </div>
    </aside>
</main>

<script>
    const empCongeModal = document.getElementById("empCongeModal");

    function ouvrirModalCongeEmp() {
        empCongeModal.style.display = "flex";
    }

    function fermerModalCongeEmp() {
        empCongeModal.style.display = "none";
    }

    window.addEventListener("click", function (event) {
        if (event.target === empCongeModal) {
            fermerModalCongeEmp();
        }
    });
</script>
@endsection
