<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Employé') - GestionPro</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="dashboard">
        <!-- BARRE SUPERIEURE -->
        <header class="header">
            <div class="logo">
                <img src="{{ asset('images/logo_gestionpro_transparent.png') }}" alt="Logo GestionPro">
            </div>

            <div class="admin" style="display:flex; align-items:center; gap:14px;">
                <i class="bi bi-person"></i>
                <div>
                    <h4>{{ Auth::user()->name ?? 'Employé' }}</h4>
                    <p>{{ Auth::user()->employe->poste ?? 'Collaborateur' }}</p>
                </div>
                <!-- Bouton rouge existant relié à la pop-up -->
                <button type="button" onclick="ouvrirModalDeconnexion()" title="Déconnexion" style="margin-left:10px; background:#ef4444; color:#fff; border:none; padding:6px 10px; border-radius:6px; cursor:pointer;">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </div>
        </header>

        <!-- MENU LATERAL EMPLOYÉ -->
        <aside class="sidebar">
            <nav>
                <a href="{{ route('employe.dashboard') }}" class="{{ request()->routeIs('employe.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('employe.profil') }}" class="{{ request()->routeIs('employe.profil*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Mon profil</span>
                </a>
                <a href="{{ route('employe.conges.index') }}" class="{{ request()->routeIs('employe.conges.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-week"></i>
                    <span>Mes congés</span>
                </a>
                <a href="{{ route('employe.documents') }}" class="{{ request()->routeIs('employe.documents*') ? 'active' : '' }}">
                    <i class="bi bi-folder"></i>
                    <span>Mes documents</span>
                </a>
                <a href="{{ route('employe.notifications.index') }}" class="{{ request()->routeIs('employe.notifications.*') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span>Notifications</span>
                </a>
            </nav>
        </aside>

        @yield('main_wrapper')
    </div>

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
</body>
</html>
