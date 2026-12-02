<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GestionPro</title>
  <link href="https://googleapis.com" rel="stylesheet">
  <style>
    :root {
      --bg-black: #0c0c0c;
      --card-black: #111111;
      --footer-box: #161616;
      --yellow: #f4c430;
      --yellow-hover: #e0b222;
      --white: #ffffff;
      --gray-text: #b8b8b8;
      --light-gray-white-bg: #c4c4c4;
      --dark-text: #1a1a1a;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    body {
      background-color: var(--bg-black);
      color: var(--white);
      line-height: 1.45;
      overflow-x: hidden;
    }

    /* CONTENEUR FLUIDE BASÉ SUR LA LARGEUR DU NAVIGATEUR */
    .container {
      width: min(88vw, 1180px);
      margin: 0 auto;
    }

    /* BOUTONS */
    .btn {
      display: inline-block;
      padding: clamp(8px, 0.9vw, 11px) clamp(14px, 1.6vw, 20px);
      border-radius: 4px;
      text-decoration: none;
      font-weight: 700;
      font-size: clamp(0.78rem, 0.95vw, 0.88rem);
      white-space: nowrap;
      transition: 0.2s ease;
    }

    .btn-yellow {
      background-color: var(--yellow);
      color: var(--dark-text);
    }

    .btn-yellow:hover {
      background-color: var(--yellow-hover);
    }

    .btn-outline {
      border: 1px solid rgba(244, 196, 48, 0.45);
      color: var(--white);
      font-weight: 600;
    }

    .btn-outline:hover {
      border-color: var(--yellow);
      background-color: rgba(244, 196, 48, 0.08);
    }

    /* STYLE DE VOTRE LOGO IMAGE */
    .logo {
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      flex-shrink: 0;
    }

    .logo img {
      height: clamp(38px, 4vw, 52px);
      width: auto;
      object-fit: contain;
      display: block;
    }

    /* 1. NAVBAR */
    .navbar {
      padding: clamp(18px, 2.5vw, 28px) 0;
    }

    .nav-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 20px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: clamp(18px, 3.2vw, 42px);
    }

    .nav-links a {
      color: var(--white);
      text-decoration: none;
      font-size: clamp(0.85rem, 1vw, 0.95rem);
      font-weight: 600;
      transition: color 0.2s;
    }

    .nav-links a:hover {
      color: var(--yellow);
    }

    /* 2. SECTION HERO */
    .hero {
      padding: clamp(25px, 4vw, 50px) 0 clamp(35px, 5vw, 60px);
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      align-items: center;
      gap: clamp(24px, 4vw, 48px);
    }

    .hero-text h1 {
      font-size: clamp(1.85rem, 3.3vw, 2.75rem);
      font-weight: 700;
      line-height: 1.18;
      margin-bottom: 16px;
    }

    .text-yellow {
      color: var(--yellow);
    }

    .hero-text p {
      color: var(--gray-text);
      font-size: clamp(0.8rem, 0.95vw, 0.88rem);
      margin-bottom: 24px;
      max-width: 440px;
      line-height: 1.5;
    }

    .hero-buttons {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 12px;
      margin-bottom: 28px;
    }

    .hero-badge {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: clamp(0.76rem, 0.9vw, 0.84rem);
      color: var(--gray-text);
    }

    .dot {
      width: 11px;
      height: 11px;
      background-color: var(--yellow);
      border-radius: 50%;
      flex-shrink: 0;
    }

    /* IMAGE RONDE AVEC DOUBLE ANNEAU */
    .hero-image-wrapper {
      display: flex;
      justify-content: flex-end;
    }

    .hero-image-ring {
      padding: clamp(10px, 1.3vw, 15px);
      border-radius: 50%;
      border: 1px solid rgba(244, 196, 48, 0.35);
    }

    .hero-image-ring img {
      width: clamp(230px, 27vw, 350px);
      height: clamp(230px, 27vw, 350px);
      object-fit: cover;
      border-radius: 50%;
      border: 6px solid #2b2b2b;
      display: block;
    }

    /* 3. SECTION MODULES (4 CARTES) */
    .modules {
      padding: 10px 0 clamp(50px, 7vw, 80px);
    }

    .modules-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: clamp(14px, 1.8vw, 22px);
    }

    .card-dark {
      background-color: var(--card-black);
      border: 1px solid rgba(244, 196, 48, 0.25);
      border-radius: 10px;
      padding: clamp(18px, 2vw, 24px) clamp(14px, 1.6vw, 20px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
      transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .card-dark:hover {
      transform: translateY(-4px);
      border-color: var(--yellow);
    }

    .card-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
    }

    .icon-box {
      width: 30px;
      height: 30px;
      border: 1px solid rgba(244, 196, 48, 0.6);
      border-radius: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--yellow);
      flex-shrink: 0;
    }

    .number {
      color: var(--yellow);
      font-size: 0.82rem;
      font-weight: 700;
    }

    .card-dark h3 {
      font-size: clamp(0.88rem, 1vw, 0.98rem);
      font-weight: 700;
      margin-bottom: 8px;
    }

    .card-dark p {
      font-size: clamp(0.75rem, 0.88vw, 0.82rem);
      font-weight: 600;
      color: #e2e2e2;
      line-height: 1.45;
    }

    /* 4. SECTION ESPACES (FOND BLANC) */
    .espaces {
      background-color: var(--white);
      color: var(--dark-text);
      padding: clamp(55px, 7vw, 85px) 0;
    }

    .espaces-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: clamp(24px, 3.5vw, 45px);
      text-align: center;
    }

    .letter-badge {
      width: 32px;
      height: 32px;
      background-color: var(--yellow);
      color: var(--dark-text);
      font-weight: 700;
      font-size: 0.88rem;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 3px;
      margin: 0 auto 14px;
    }

    .espace-item h3 {
      font-size: clamp(0.95rem, 1.1vw, 1.05rem);
      font-weight: 700;
      margin-bottom: 12px;
    }

    .espace-item p {
      font-size: clamp(0.76rem, 0.88vw, 0.84rem);
      color: var(--light-gray-white-bg);
      max-width: 260px;
      margin: 0 auto;
      line-height: 1.55;
    }

    /* 5. FOOTER */
    .footer {
      background-color: var(--bg-black);
      padding-top: clamp(45px, 6vw, 65px);
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.5fr 0.8fr 1fr 1.4fr;
      align-items: start;
      gap: clamp(20px, 2.8vw, 35px);
      padding-bottom: 45px;
    }

    .footer-brand {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .footer-brand .logo img {
      height: clamp(42px, 4.5vw, 56px);
    }

    .footer-brand p {
      margin-top: 16px;
      font-size: clamp(0.76rem, 0.88vw, 0.83rem);
      color: #d4d4d4;
      max-width: 260px;
      line-height: 1.55;
    }

    .footer-links h4 {
      margin-bottom: 14px;
      font-size: 0.92rem;
      font-weight: 700;
    }

    .footer-links ul {
      list-style: none;
    }

    .footer-links li {
      margin-bottom: 10px;
    }

    .footer-links a {
      color: #d4d4d4;
      text-decoration: none;
      font-size: 0.8rem;
    }

    .footer-links a:hover {
      color: var(--yellow);
    }

    .footer-box {
      background-color: var(--footer-box);
      border: 1px solid #222222;
      padding: 20px 16px;
      border-radius: 8px;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 130px;
    }

    .footer-box h4 {
      font-size: 0.88rem;
      font-weight: 600;
      color: #e5e5e5;
    }

    .full-width {
      width: 100%;
      text-align: center;
      font-size: 0.78rem;
      padding: 10px 8px;
      color: var(--white);
    }

    .footer-bottom {
      text-align: center;
      padding: 20px 0 26px;
      font-size: 0.76rem;
      color: #d4d4d4;
    }

    /* ADAPTATION AUX FENÊTRES RÉDUITES / TABLETTES */
    @media (max-width: 920px) {
      .modules-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .footer-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    /* ADAPTATION AUX ÉCRANS ÉTROITS / MOBILES */
    @media (max-width: 680px) {
      .nav-content {
        flex-wrap: wrap;
      }
      .nav-links {
        order: 3;
        width: 100%;
        justify-content: center;
        padding-top: 12px;
        border-top: 1px solid #222;
      }
      .hero-grid {
        grid-template-columns: 1fr;
        text-align: center;
      }
      .hero-text p {
        margin-left: auto;
        margin-right: auto;
      }
      .hero-buttons, .hero-badge {
        justify-content: center;
      }
      .hero-image-wrapper {
        justify-content: center;
      }
      .modules-grid, .espaces-grid, .footer-grid {
        grid-template-columns: 1fr;
        text-align: center;
      }
    }
    /* SECTION HERO */
.hero {
  padding: clamp(28px, 4.5vw, 55px) 0 clamp(35px, 5vw, 65px);
}

/* GRILLE 2 COLONNES ADAPTATIVE */
.hero-grid {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  align-items: center;
  gap: clamp(24px, 4vw, 50px);
}

/* TITRE PRINCIPAL */
.hero-text h1 {
  font-size: clamp(1.9rem, 3.4vw, 2.85rem);
  font-weight: 700;
  line-height: 1.18;
  color: #ffffff;
  margin-bottom: 18px;
}

.text-yellow {
  color: #f4c430;
}

/* PARAGRAPHE DE DESCRIPTION */
.hero-text p {
  color: #c2c2c2;
  font-size: clamp(0.82rem, 0.98vw, 0.92rem);
  line-height: 1.55;
  max-width: 450px;
  margin-bottom: 26px;
}

/* GROUPE DE BOUTONS */
.hero-buttons {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 14px;
  margin-bottom: 30px;
}

.btn {
  display: inline-block;
  padding: clamp(9px, 1vw, 12px) clamp(15px, 1.8vw, 22px);
  border-radius: 4px;
  text-decoration: none;
  font-size: clamp(0.8rem, 0.95vw, 0.88rem);
  font-weight: 700;
  transition: 0.2s ease;
}

.btn-yellow {
  background-color: #f4c430;
  color: #1a1a1a;
}

.btn-yellow:hover {
  background-color: #e0b222;
}

.btn-outline {
  border: 1px solid rgba(244, 196, 48, 0.5);
  color: #ffffff;
  font-weight: 600;
}

.btn-outline:hover {
  border-color: #f4c430;
  background-color: rgba(244, 196, 48, 0.08);
}

/* BADGE DU BAS AVEC POINT JAUNE */
.hero-badge {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: clamp(0.76rem, 0.9vw, 0.84rem);
  color: #b8b8b8;
}

.dot {
  width: 11px;
  height: 11px;
  background-color: #f4c430;
  border-radius: 50%;
  flex-shrink: 0;
}

/* IMAGE CIRCULAIRE ET DOUBLE ANNEAU */
.hero-image-wrapper {
  display: flex;
  justify-content: flex-end;
}

.hero-image-ring {
  padding: clamp(10px, 1.4vw, 16px);
  border-radius: 50%;
  border: 1px solid rgba(244, 196, 48, 0.35);
}

.hero-image-ring img {
  width: clamp(240px, 28vw, 360px);
  height: clamp(240px, 28vw, 360px);
  object-fit: cover;
  border-radius: 50%;
  border: 6px solid #2b2b2b;
  display: block;
}

/* ADAPTATION AUTOMATIQUE SUR ÉCRAN ÉTROIT / MOBILE */
@media (max-width: 768px) {
  .hero-grid {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .hero-text p {
    margin-left: auto;
    margin-right: auto;
  }

  .hero-buttons,
  .hero-badge {
    justify-content: center;
  }

  .hero-image-wrapper {
    justify-content: center;
  }
}
/* SECTION MODULES (4 CARTES) */
.modules {
  padding: 10px 0 clamp(50px, 7vw, 85px);
}

/* GRILLE DE 4 COLONNES ÉGALES ADAPTATIVES */
.modules-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: clamp(14px, 1.8vw, 22px);
}

/* STYLE DE CHAQUE CARTE */
.card-dark {
  background-color: #111111;
  border: 1px solid rgba(244, 196, 48, 0.25);
  border-radius: 10px;
  padding: clamp(18px, 2vw, 24px) clamp(14px, 1.6vw, 20px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
  transition: transform 0.25s ease, border-color 0.25s ease;
}

.card-dark:hover {
  transform: translateY(-4px);
  border-color: #f4c430;
}

/* EN-TÊTE DE CARTE (ICÔNE + NUMÉRO) */
.card-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 14px;
}

.icon-box {
  width: 30px;
  height: 30px;
  border: 1px solid rgba(244, 196, 48, 0.65);
  border-radius: 5px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #f4c430;
  flex-shrink: 0;
}

.number {
  color: #f4c430;
  font-size: 0.85rem;
  font-weight: 700;
}

/* TITRE ET TEXTE DE LA CARTE */
.card-dark h3 {
  font-size: clamp(0.9rem, 1.05vw, 1rem);
  font-weight: 700;
  color: #ffffff;
  margin-bottom: 8px;
}

.card-dark p {
  font-size: clamp(0.76rem, 0.9vw, 0.84rem);
  font-weight: 600;
  color: #e2e2e2;
  line-height: 1.45;
}

/* ADAPTATION AUTOMATIQUE SELON LA LARGEUR DU NAVIGATEUR */
@media (max-width: 920px) {
  .modules-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 560px) {
  .modules-grid {
    grid-template-columns: 1fr;
  }
}
/* SECTION ESPACES (FOND BLANC) */
.espaces {
  background-color: #ffffff;
  color: #1a1a1a;
  padding: clamp(55px, 7vw, 85px) 0;
}

.espaces-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: clamp(24px, 3.5vw, 45px);
  text-align: center;
}

.letter-badge {
  width: 34px;
  height: 34px;
  background-color: #f4c430;
  color: #1a1a1a;
  font-weight: 700;
  font-size: 0.9rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 4px;
  margin: 0 auto 15px;
}

.espace-item h3 {
  font-size: clamp(0.95rem, 1.1vw, 1.05rem);
  font-weight: 700;
  margin-bottom: 12px;
}

.espace-item p {
  font-size: clamp(0.78rem, 0.9vw, 0.85rem);
  color: #8c8c8c;
  max-width: 265px;
  margin: 0 auto;
  line-height: 1.55;
}

@media (max-width: 768px) {
  .espaces-grid {
    grid-template-columns: 1fr;
  }
}
/* PIED DE PAGE (FOOTER) */
.footer {
  background-color: #0c0c0c;
  color: #ffffff;
  padding-top: clamp(45px, 6vw, 65px);
}

.footer-grid {
  display: grid;
  grid-template-columns: 1.5fr 0.8fr 1fr 1.4fr;
  align-items: start;
  gap: clamp(20px, 2.8vw, 35px);
  padding-bottom: 45px;
}

.footer-brand {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.footer-brand .logo img {
  height: clamp(42px, 4.5vw, 56px);
  width: auto;
}

.footer-brand p {
  margin-top: 16px;
  font-size: clamp(0.76rem, 0.88vw, 0.83rem);
  color: #d4d4d4;
  max-width: 260px;
  line-height: 1.55;
}

.footer-links h4 {
  margin-bottom: 14px;
  font-size: 0.92rem;
  font-weight: 700;
}

.footer-links ul {
  list-style: none;
}

.footer-links li {
  margin-bottom: 10px;
}

.footer-links a {
  color: #d4d4d4;
  text-decoration: none;
  font-size: 0.82rem;
  transition: color 0.2s;
}

.footer-links a:hover {
  color: #f4c430;
}

.footer-box {
  background-color: #161616;
  border: 1px solid #222222;
  padding: 20px 16px;
  border-radius: 8px;
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  min-height: 130px;
}

.footer-box h4 {
  font-size: 0.88rem;
  font-weight: 600;
  color: #e5e5e5;
}

.full-width {
  width: 100%;
  text-align: center;
  font-size: 0.78rem;
  padding: 10px 8px;
}

.footer-bottom {
  text-align: center;
  padding: 20px 0 26px;
  font-size: 0.76rem;
  color: #d4d4d4;
}

/* ADAPTATION AUX ÉCRANS RÉDUITS */
@media (max-width: 920px) {
  .footer-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 600px) {
  .footer-grid {
    grid-template-columns: 1fr;
    text-align: center;
  }
}

#contact-entreprise li,
#contact-entreprise p {
    font-size: 13px; /* Essayez 12px ou 13px pour une écriture plus fine */
    line-height: 1.5;
}

  </style>
</head>
<body>

  <!-- 1. BARRE DE NAVIGATION -->
  <header class="navbar">
    <div class="container nav-content">
      <a href="#" class="logo">
        <img src="../images/logo_gestionpro_transparent.png" alt="Logo GestionPro">
      </a>
      <nav class="nav-links">
        <a href="#">Accueil</a>
        <a href="#modules">Modules</a>
        <a href="#espaces">Espaces</a>
        <a href="#contact-entreprise">Contact</a></li>
      </nav>
      <a href="/login" class="btn btn-yellow">Se connecter</a>
    </div>
  </header>

  <!-- 2. SECTION HERO -->
  <section class="hero">
  <div class="container hero-grid">
    
    <!-- COLONNE GAUCHE : TEXTES ET BOUTONS -->
    <div class="hero-text">
      <h1>
        Gestion RH <br>
        <span class="text-yellow">Moderne,</span><br>
        Pilotage Simplifié
      </h1>
      
      <p>
        Centralisez le suivi de vos employés, la validation des congés, 
        la gestion des contrats et l'édition de la paie sur une plateforme 
        unique et sécurisée.
      </p>
      
      <div class="hero-buttons">
        <a href="/login" class="btn btn-yellow">Accéder à mon espace</a>
        <a href="#modules" class="btn btn-outline">Découvrir les modules</a>
      </div>
      
      <div class="hero-badge">
        <span class="dot"></span>
        <span>Solution complète pour employés, Managers & RH</span>
      </div>
    </div>

    <!-- COLONNE DROITE : IMAGE RONDE + DOUBLE ANNEAU -->
    <div class="hero-image-wrapper">
      <div class="hero-image-ring">
  <img src="../images/image d'arriere plan.jpg" alt="Équipe au bureau">
</div>
    </div>
  </div>
</section>
<!-- SECTION MODULES (4 CARTES) -->
<section id="modules" class="modules">
  <div class="container modules-grid">

    <!-- CARTE 01 -->
    <div class="card-dark">
      <div class="card-header">
        <span class="icon-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
        </span>
        <span class="number">01</span>
      </div>
      <h3>Dossiers Employés</h3>
      <p>Comptez à votre tableau la paie,les contrats,les demandes de congés, des demandes de documents</p>
    </div>

    <!-- CARTE 02 -->
    <div class="card-dark">
      <div class="card-header">
        <span class="icon-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
            <polyline points="9 15 11 17 15 13"></polyline>
          </svg>
        </span>
        <span class="number">02</span>
      </div>
      <h3>Gestions des Congés</h3>
      <p>Planifiez vos absences en quelques clics,Suivez vos soldes </p>
    </div>

    <!-- CARTE 03 -->
    <div class="card-dark">
      <div class="card-header">
        <span class="icon-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
          </svg>
        </span>
        <span class="number">03</span>
      </div>
      <h3>Contrats et Paie</h3>
      <p>Vos contrats sécurisés, votre paie simplifiée</p>
    </div>

    <!-- CARTE 04 -->
    <div class="card-dark">
      <div class="card-header">
        <span class="icon-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="12" y1="18" x2="12" y2="12"></line>
            <line x1="9" y1="15" x2="15" y2="15"></line>
          </svg>
        </span>
        <span class="number">04</span>
      </div>
      <h3>Mes Documents</h3>
      <p> Tous vos fichiers, en un seul endroit</p>
    </div>

  </div>
</section>
<!-- SECTION ESPACES (FOND BLANC, 3 COLONNES) -->
<section id="espaces" class="espaces">
  <div class="container espaces-grid">
    

    <!-- ESPACE EMPLOYÉ -->
    <div class="espace-item">
      <div class="letter-badge">E</div>
      <a href=""></a>
      <p>Accédez à votre tableau de bord personnel, déposez vos demandes de congés et consultez vos documents.</p>
    </div>

    <!-- ESPACE MANAGER -->
    <div class="espace-item">
      <div class="letter-badge">M</div>
      <a href=""></a>
      <p>Supervisez l'activité de votre équipe au quotidien, traitez les demandes et validez les absences en temps réel.</p>
    </div>

    <!-- ESPACE ADMINISTRATEUR -->
    <div class="espace-item">
      <div class="letter-badge">A</div>
     <a href=""></a>
      <p>Pilotez l'ensemble des ressources humaines, gestion des contrats, des congés et de la paie en toute sécurité.</p>
    </div>

  </div>
</section>
<!-- PIED DE PAGE (FOOTER) -->
<footer id="contact" class="footer">
  <div class="container footer-grid">

    <!-- COLONNE 1 : LOGO & DESCRIPTION -->
    <div class="footer-brand">
      <a href="#" class="logo">
        <img src="../images/logo_gestionpro_transparent.png" alt="Logo GestionPro">
      </a>
      <p>Gestion est une application de gestion du personnel conçue pour centraliser le suivi des employés, les demandes de congés et la gestion administrative au quotidien.</p>
    </div>

    <!-- COLONNE 2 : LIENS -->
    <div class="footer-links">
      <h4>Liens</h4>
      <ul>
        <li><a href="#">Accueil</a></li>
        <li><a href="#modules">Modules</a></li>
        <li><a href="#espaces">Espaces</a></li>
        
      </ul>
    </div>
    <div id="contact-entreprise" class="footer-links">
    <h4>Contactez-nous</h4>
    <ul>
        <li>Douala, Cameroun</li>
        <p>Tél : +237 6 00 00 00 00</p>
        <li>E-mail : mballachristine24@gmail.com</li>
        <li>Lun – Ven : 08h00 – 17h30</li>
      </ul>
</div>


    <!-- COLONNE 3 : ESPACES -->
    <div class="footer-links">
      <h4>Home</h4>
      <ul>
        <li><a href="/#espaces">Espace Employé</a></li>
        <li><a href="/#espaces">Espace Manager</a></li>
        <li><a href="/#espaces">Espace Administrateur</a></li>
      </ul>
    </div>

    <!-- COLONNE 4 : ACCÈS RAPIDE -->
    <div class="footer-box">
      <h4>Accès Rapide</h4>
      <a href="/login" class="btn btn-yellow full-width">Se connecter à GestionPro</a>
    </div>

  </div>

  <!-- COPYRIGHT -->
  <div class="footer-bottom">
    <p>© 2026 GestionPro - Application de Gestion du Personnel. Tous droits réservés</p>
  </div>
</footer>
</body>
</html>



