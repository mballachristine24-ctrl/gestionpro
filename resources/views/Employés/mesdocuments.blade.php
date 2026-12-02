@extends('layouts.employe')

@section('title', 'Mes documents')

@section('main_wrapper')
<style>
    @media print {
        body * { visibility: hidden; }
        #docPreviewModal, #docPreviewModal * { visibility: visible; }
        #docPreviewModal { position: fixed; inset: 0; background: #fff !important; }
        .no-print { display: none !important; }
    }
</style>

<main class="main-content">
    <div class="mes-docs-title">
        <h1>Mes documents</h1>
    </div>

    <!-- RANGÉE DU HAUT : 3 cartes encadrées de jaune doré -->
    <section class="mes-docs-stats">
        <div class="mes-docs-stat-box">
            <span class="stat-top-text">Documents disponibles</span>
            <strong class="stat-bottom-text">{{ $totalDocs }} Fichier(s)</strong>
        </div>

        <div class="mes-docs-stat-box">
            <span class="stat-top-text">Statut du coffre</span>
            <strong class="stat-bottom-text">Sécurisé</strong>
        </div>

        <div class="mes-docs-stat-box">
            <span class="stat-top-text">Bulletins / Contrats</span>
            <strong class="stat-bottom-text">{{ $bulletins->count() }} Paie(s) • {{ $contrats->count() }} Contrat(s)</strong>
        </div>
    </section>

    <!-- RANGÉE DU BAS : Deux colonnes côte à côte -->
    <section class="mes-docs-columns">
        
        <!-- COLONNE GAUCHE : Bulletins de paie -->
        <div class="mes-docs-col">
            <div class="mes-docs-col-header">
                <i class="bi bi-folder"></i>
                <h2>Bulletins de paie</h2>
            </div>

            <div class="mes-docs-list">
                @forelse($bulletins as $paie)
                    @php
                        $detailsPaie = "Période : {$paie->mois}\n"
                            . "Employé : {$employe->nom} {$employe->prenom} ({$employe->matricule})\n"
                            . "Poste : {$employe->poste}\n"
                            . "----------------------------------------\n"
                            . "Salaire de base : " . number_format($paie->salaire_base, 0, ',', ' ') . " FCFA\n"
                            . "Primes : + " . number_format($paie->primes, 0, ',', ' ') . " FCFA\n"
                            . "Retenues : - " . number_format($paie->retenues, 0, ',', ' ') . " FCFA\n"
                            . "----------------------------------------\n"
                            . "NET À PAYER : " . number_format($paie->salaire_net, 0, ',', ' ') . " FCFA\n"
                            . "Statut : " . ($paie->statut === 'paye' ? 'Payé' : 'En attente');
                    @endphp
                    <div class="mes-docs-row">
                        <div class="mes-docs-file">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Bulletin_{{ str_replace(' ', '_', $paie->mois) }}.pdf ({{ $paie->created_at->format('d/m/Y') }})</span>
                        </div>
                        <div class="mes-docs-btns">
                            <button type="button" class="mes-docs-btn-gold"
                                onclick="ouvrirApercuDoc('Bulletin de paie - {{ addslashes($paie->mois) }}', {{ json_encode($detailsPaie) }}, false)">
                                Voir
                            </button>
                            <button type="button" class="mes-docs-btn-gold"
                                onclick="ouvrirApercuDoc('Bulletin de paie - {{ addslashes($paie->mois) }}', {{ json_encode($detailsPaie) }}, true)">
                                Télécharger
                            </button>
                        </div>
                    </div>
                @empty
                    <div style="padding: 20px; text-align: center; color: #6b7280;">
                        Aucun bulletin de paie généré pour le moment.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- COLONNE DROITE : Contrats -->
        <div class="mes-docs-col">
            <div class="mes-docs-col-header">
                <i class="bi bi-folder"></i>
                <h2>Contrats</h2>
            </div>

            <div class="mes-docs-list">
                @forelse($contrats as $contrat)
                    @php
                        $dateFinTxt = $contrat->date_fin ? \Carbon\Carbon::parse($contrat->date_fin)->format('d/m/Y') : 'Indéterminée';
                        $detailsContrat = "Type de contrat : {$contrat->type_contrat}\n"
                            . "Collaborateur : {$employe->nom} {$employe->prenom} ({$employe->matricule})\n"
                            . "Poste : {$employe->poste} • Département : {$employe->departement}\n"
                            . "----------------------------------------\n"
                            . "Date de début : " . \Carbon\Carbon::parse($contrat->date_debut)->format('d/m/Y') . "\n"
                            . "Date de fin : {$dateFinTxt}\n"
                            . "Salaire mensuel brut : " . number_format($contrat->salaire_base, 0, ',', ' ') . " FCFA\n"
                            . "Statut du contrat : " . ucfirst($contrat->statut);
                    @endphp
                    <div class="mes-docs-row">
                        <div class="mes-docs-file">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Contrat_{{ $contrat->type_contrat }}_{{ \Carbon\Carbon::parse($contrat->date_debut)->format('Y') }}.pdf</span>
                        </div>
                        <div class="mes-docs-btns">
                            <button type="button" class="mes-docs-btn-gold"
                                onclick="ouvrirApercuDoc('Contrat de travail ({{ $contrat->type_contrat }})', {{ json_encode($detailsContrat) }}, false)">
                                Voir
                            </button>
                            <button type="button" class="mes-docs-btn-gold"
                                onclick="ouvrirApercuDoc('Contrat de travail ({{ $contrat->type_contrat }})', {{ json_encode($detailsContrat) }}, true)">
                                Télécharger
                            </button>
                        </div>
                    </div>
                @empty
                    <div style="padding: 20px; text-align: center; color: #6b7280;">
                        Aucun contrat enregistré dans votre dossier.
                    </div>
                @endforelse
            </div>
        </div>

    </section>

    <!-- MODALE APERÇU / IMPRESSION PDF -->
    <div id="docPreviewModal" class="modal-overlay" style="display: none;">
        <div class="modal-box" style="max-width: 520px;">
            <div class="modal-header">
                <h2 id="docPreviewTitle">Document RH</h2>
                <span class="close-btn no-print" onclick="fermerApercuDoc()">&times;</span>
            </div>
            <div style="padding: 16px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; margin: 15px 0;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; border-bottom:1px solid #d1d5db; padding-bottom:8px;">
                    <strong>GestionPro • Document Officiel</strong>
                    <span style="font-size:12px; color:#6b7280;">Douala, Cameroun</span>
                </div>
                <pre id="docPreviewContent" style="font-family: inherit; white-space: pre-wrap; line-height: 1.7; font-size: 14px; color: #111827; margin: 0;"></pre>
            </div>
            <div class="modal-footer no-print">
                <button type="button" class="btn btn-light" onclick="fermerApercuDoc()">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="window.print()">Imprimer / Enregistrer PDF</button>
            </div>
        </div>
    </div>
</main>

<script>
    function ouvrirApercuDoc(titre, contenu, imprimerDirect) {
        document.getElementById('docPreviewTitle').textContent = titre;
        document.getElementById('docPreviewContent').textContent = contenu;
        document.getElementById('docPreviewModal').style.display = 'flex';
        if (imprimerDirect) {
            setTimeout(() => window.print(), 250);
        }
    }
    function fermerApercuDoc() {
        document.getElementById('docPreviewModal').style.display = 'none';
    }
</script>
@endsection
