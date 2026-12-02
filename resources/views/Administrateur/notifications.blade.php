@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')
    <!-- Ligne 1 : Titre à gauche + "Tout marquer comme lu" à droite -->
    <div class="notif-top-header">
        <h1>Notifications</h1>
        <form action="{{ route('admin.notifications.readAll') }}" method="POST">
            @csrf
            <button type="submit" class="mark-read-btn" id="markAllReadBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 7 17l-5-5"/>
                    <path d="m22 10-7.5 7.5L13 16"/>
                </svg>
                <span>Tout marquer comme lu</span>
            </button>
        </form>
    </div>

    <!-- Ligne 2 : Filtres (Tout / Non lues / Archivés) -->
    <div class="notif-filter-tabs">
        <a href="{{ route('admin.notifications.index', ['filtre' => 'all']) }}"
           class="notif-tab {{ $filtre === 'all' ? 'active' : '' }}">Tout</a>
        <a href="{{ route('admin.notifications.index', ['filtre' => 'unread']) }}"
           class="notif-tab {{ $filtre === 'unread' ? 'active' : '' }}">Non lues</a>
        <a href="{{ route('admin.notifications.index', ['filtre' => 'archived']) }}"
           class="notif-tab {{ $filtre === 'archived' ? 'active' : '' }}">Archivés (Lues)</a>
    </div>

    <!-- Grande carte blanche contenant les groupes de notifications -->
    <div class="notif-main-card">

        @if($aujourdhui->isEmpty() && $hier->isEmpty() && $plusAncien->isEmpty())
            <div style="text-align: center; padding: 30px; color: #6b7280;">
                Aucune notification dans cette catégorie pour le moment.
            </div>
        @endif

        <!-- SECTION : AUJOURD'HUI -->
        @if($aujourdhui->isNotEmpty())
            <div class="notif-section-box">
                <h2 class="notif-section-title">Aujourd'hui</h2>

                @foreach($aujourdhui as $notif)
                    <div class="notif-item {{ !$notif->lu ? 'unread' : '' }}">
                        <div class="notif-item-header">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            <strong>{{ $notif->titre }}</strong>
                            <small style="margin-left: auto; color: #6b7280;">{{ $notif->created_at->format('H:i') }}</small>
                        </div>
                        <div class="notif-item-body">
                            <p>{{ $notif->message }}</p>
                            <div class="notif-actions" style="display:flex; gap:8px;">
                                @if($notif->type === 'conge')
                                    <a href="{{ route('admin.conges.index') }}" class="btn-notif-dark" style="text-decoration:none;">Gérer les congés</a>
                                @elseif($notif->type === 'contrat')
                                    <a href="{{ route('admin.contrats.index') }}" class="btn-notif-dark" style="text-decoration:none;">Voir les contrats</a>
                                @elseif($notif->type === 'paie')
                                    <a href="{{ route('admin.paie.index') }}" class="btn-notif-dark" style="text-decoration:none;">Accéder à la paie</a>
                                @endif

                                @if(!$notif->lu)
                                    <form action="{{ route('admin.notifications.read', $notif) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-notif-dark" style="background:#4b5563;">Marquer comme lu</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- SECTION : HIER -->
        @if($hier->isNotEmpty())
            <div class="notif-section-box">
                <h2 class="notif-section-title">Hier</h2>

                @foreach($hier as $notif)
                    <div class="notif-item {{ !$notif->lu ? 'unread' : '' }}">
                        <div class="notif-item-header">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            <strong>{{ $notif->titre }}</strong>
                            <small style="margin-left: auto; color: #6b7280;">{{ $notif->created_at->format('H:i') }}</small>
                        </div>
                        <div class="notif-item-body">
                            <p>{{ $notif->message }}</p>
                            <div class="notif-actions">
                                @if(!$notif->lu)
                                    <form action="{{ route('admin.notifications.read', $notif) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-notif-dark" style="background:#4b5563;">Marquer comme lu</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- SECTION : PLUS ANCIEN -->
        @if($plusAncien->isNotEmpty())
            <div class="notif-section-box">
                <h2 class="notif-section-title">Plus ancien</h2>

                @foreach($plusAncien as $notif)
                    <div class="notif-item {{ !$notif->lu ? 'unread' : '' }}">
                        <div class="notif-item-header">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            <strong>{{ $notif->titre }}</strong>
                            <small style="margin-left: auto; color: #6b7280;">{{ $notif->created_at->format('d/m/Y') }}</small>
                        </div>
                        <div class="notif-item-body">
                            <p>{{ $notif->message }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection
