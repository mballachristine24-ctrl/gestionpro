<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Manager') - GestionPro</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Bootstrap Icons -->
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
                    <h4>{{ Auth::user()->name ?? 'Manager' }}</h4>
                    <p>
                        Responsable d'équipe
                        @if(Auth::user()->employe && Auth::user()->employe->departement)
                            • <strong style="color:#d97706;">Département {{ Auth::user()->employe->departement }}</strong>
                        @endif
                    </p>
                </div>

                <!-- Bouton rouge relié à la pop-up de confirmation -->
                <button type="button" onclick="ouvrirModalDeconnexion()" title="Déconnexion" style="margin-left:10px; background:#ef4444; color:#fff; border:none; padding:6px 10px; border-radius:6px; cursor:pointer;">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </div>
        </header>

        <!-- MENU LATERAL MANAGER -->
        <aside class="sidebar">
            <nav>
                <a href="{{ route('manager.dashboard') }}" class="{{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('manager.equipe') }}" class="{{ request()->routeIs('manager.equipe*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Mon équipe</span>
                </a>
                <a href="{{ route('manager.validation') }}" class="{{ request()->routeIs('manager.validation*') ? 'active' : '' }}">
                    <i class="bi bi-check2-square"></i>
                    <span>Centre de validation</span>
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
