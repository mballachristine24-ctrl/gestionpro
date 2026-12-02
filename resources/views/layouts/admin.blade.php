<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace admin') - GestionPro</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    @include('components.toast')

    <div class="dashboard">

        <!-- BARRE SUPÉRIEURE -->
        <header class="header">
            <div class="logo">
                <img src="{{ asset('images/logo_gestionpro_transparent.png') }}" alt="Logo GestionPro">
            </div>

            <div class="admin">
                <i class="bi bi-person"></i>
                <div>
                    <h4>{{ Auth::user()->name ?? 'Administrateur' }}</h4>
                    <p>Responsable RH</p>
                </div>
            </div>
        </header>

        <!-- MENU LATÉRAL -->
        <aside class="sidebar">
            <nav>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Tableau de bord</span>
                </a>

                <a href="{{ route('admin.employes.index') }}" class="{{ request()->routeIs('admin.employes.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Employés</span>
                </a>

                <a href="{{ route('admin.contrats.index') }}" class="{{ request()->routeIs('admin.contrats.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Contrats</span>
                </a>

                <a href="{{ route('admin.conges.index') }}" class="{{ request()->routeIs('admin.conges.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-week"></i>
                    <span>Congés</span>
                </a>

                <a href="{{ route('admin.paie.index') }}" class="{{ request()->routeIs('admin.paie.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i>
                    <span>Paie</span>
                </a>

                <a href="{{ route('admin.fiches.index') }}" class="{{ request()->routeIs('admin.fiches.*') ? 'active' : '' }}">
                    <i class="bi bi-person-vcard"></i>
                    <span>Fiche du personnel</span>
                </a>

                <a href="{{ route('admin.rapports.index') }}" class="{{ request()->routeIs('admin.rapports.*') ? 'active' : '' }}">
                    <i class="bi bi-folder"></i>
                    <span>Rapports</span>
                </a>

                <a href="{{ route('admin.notifications.index') }}" class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span>Notifications</span>
                </a>

                <a href="{{ route('admin.register.index') }}" class="{{ request()->routeIs('admin.register.*') || request()->routeIs('register') ? 'active' : '' }}">
                    <i class="bi bi-person-plus"></i>
                    <span>Création de compte</span>
                </a>
                <a href="{{ route('admin.presences.index') }}" class="{{ request()->routeIs('admin.presences.*') ? 'active' : '' }}">
    <i class="bi bi-clock-history"></i>
    <span>Présences</span>
</a>
<button type="button" onclick="ouvrirModalDeconnexion()"
        style="width:100%; margin-top:auto; padding:11px 14px; background:rgba(239, 68, 68, 0.12); color:#ef4444; border:1px solid rgba(239, 68, 68, 0.3); border-radius:8px; font-weight:600; font-size:13px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
        <polyline points="16 17 21 12 16 7"></polyline>
        <line x1="21" y1="12" x2="9" y2="12"></line>
    </svg>
    <span>Déconnexion</span>
</button>
<!-- POP-UP DE CONFIRMATION DE DÉCONNEXION -->
<div id="logoutConfirmModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#ffffff; width:90%; max-width:390px; border-radius:12px; padding:24px; text-align:center; box-shadow:0 15px 35px rgba(0,0,0,0.25);">
        <div style="width:48px; height:48px; background:#fef3c7; color:#d97706; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 14px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
        </div>

        <h3 style="margin:0 0 8px; font-size:18px; color:#111827;">Confirmation de déconnexion</h3>
        <p style="margin:0 0 20px; font-size:13.5px; color:#6b7280; line-height:1.5;">
            Voulez-vous vraiment vous déconnecter de votre espace <strong>GestionPro</strong> ?
        </p>

        <div style="display:flex; gap:10px; justify-content:center;">
            <button type="button" onclick="fermerModalDeconnexion()"
                    style="flex:1; padding:10px 14px; background:#f3f4f6; color:#374151; border:1px solid #d1d5db; border-radius:8px; font-weight:600; font-size:13px; cursor:pointer;">
                Annuler
            </button>

            <form action="{{ route('logout') }}" method="POST" style="flex:1; margin:0;">
                @csrf
                <button type="submit"
                        style="width:100%; padding:10px 14px; background:#facc15; color:#111827; border:none; border-radius:8px; font-weight:700; font-size:13px; cursor:pointer;">
                    Oui, me déconnecter
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function ouvrirModalDeconnexion() {
        document.getElementById('logoutConfirmModal').style.display = 'flex';
    }
    function fermerModalDeconnexion() {
        document.getElementById('logoutConfirmModal').style.display = 'none';
    }
</script>


            </nav>
        </aside>

        <!-- CONTENU DE LA PAGE -->
        <main class="main-content">
            @yield('content')
        </main>

    </div>
</body>

</html>
