@extends('layouts.employe')

@section('title', 'Notifications')

@section('main_wrapper')
<main class="main-content">
    <!-- Ligne 1 : Titre à gauche + Barre de recherche à droite -->
    <div class="emp-notif-top">
        <h1>Notifications</h1>
        <form method="GET" action="{{ route('employe.notifications.index') }}" class="emp-notif-search">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher...">
        </form>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:8px; margin:14px 0; font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Ligne 2 : 3 cartes statistiques encadrées en jaune doré -->
    <div class="emp-notif-stats-grid" style="margin-top: 16px;">
        <div class="emp-notif-stat-card">
            <span class="stat-title">Alertes non lues</span>
            <strong class="stat-number" id="unreadCount">{{ $nbNonLues }}</strong>
        </div>

        <div class="emp-notif-stat-card">
            <span class="stat-title">Alertes congés</span>
            <strong class="stat-number">{{ $nbConges }}</strong>
        </div>

        <div class="emp-notif-stat-card">
            <span class="stat-title">Total reçues</span>
            <strong class="stat-number">{{ $nbTotal }}</strong>
        </div>
    </div>

    <!-- Section 1 : Aujourd'hui -->
    <h2 class="emp-notif-section-title">Aujourd'hui</h2>

    <div class="emp-notif-list">
        @forelse($aujourdhui as $notif)
            <div class="emp-notif-banner" style="{{ !$notif->lu ? 'border-left: 4px solid #eab308;' : 'opacity: 0.75;' }}">
                <div class="emp-notif-left">
                    <span class="check-circle-green">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </span>
                    <div>
                        <strong>{{ $notif->titre }}</strong>
                        <p style="margin: 2px 0 0 0;">{{ $notif->message }} <small style="color:#6b7280;">({{ $notif->created_at->format('H:i') }})</small></p>
                    </div>
                </div>
                @if(!$notif->lu)
                    <form action="{{ route('employe.notifications.read', $notif) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-mark-read-gold">Marquer comme lu</button>
                    </form>
                @else
                    <span style="font-size: 12px; color: #16a34a; font-weight: 600;">Lu</span>
                @endif
            </div>
        @empty
            <div class="emp-notif-banner">
                <p style="color:#6b7280;">Aucune notification reçue aujourd'hui.</p>
            </div>
        @endforelse
    </div>

    <!-- Section 2 : Cette semaine / Plus ancien -->
    @if($plusAncien->isNotEmpty())
        <h2 class="emp-notif-section-title">Cette semaine / Plus ancien</h2>

        <div class="emp-notif-list">
            @foreach($plusAncien as $notif)
                <div class="emp-notif-banner" style="{{ !$notif->lu ? 'border-left: 4px solid #eab308;' : 'opacity: 0.75;' }}">
                    <div class="emp-notif-left">
                        <span class="check-circle-green">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </span>
                        <div>
                            <strong>{{ $notif->titre }}</strong>
                            <p style="margin: 2px 0 0 0;">{{ $notif->message }} <small style="color:#6b7280;">({{ $notif->created_at->format('d/m/Y') }})</small></p>
                        </div>
                    </div>
                    @if(!$notif->lu)
                        <form action="{{ route('employe.notifications.read', $notif) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-mark-read-gold">Marquer comme lu</button>
                        </form>
                    @else
                        <span style="font-size: 12px; color: #16a34a; font-weight: 600;">Lu</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</main>
@endsection
