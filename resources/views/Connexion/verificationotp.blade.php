<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Vérification OTP</title>
</head>
<body>
   @include('Components.toast')
  <!-- Conteneur principal sous forme de Fieldset -->
  <fieldset class="mon-fieldset">
      
      <!-- CÔTÉ GAUCHE : Logo + Textes de sécurité -->
      <div class="contenu-gauche">
          <img class="logo" src="{{ asset('images/logo_gestionpro_transparent.png') }}" alt="Logo">
          
          <div class="textes-bas">
              <h2 class="title-left">Vérifier Votre Compte</h2> 
              <p class="tagline">Protéger vos données confirmez
                 votre adresse email avant d'accéder à votre espace</p>
          </div>
      </div>

      <!-- CÔTÉ DROIT : Image de fond + Formulaire OTP -->
      <div class="image-droite">
          <form action="{{ route('otp.verify.post') }}" method="POST" id="otp-form">
              @csrf
              <h1>Vérifier votre email</h1> 
              <p class="subtitle">Nous avons envoyé un code à 6 chiffres à <strong>{{ session('otp_email') }}</strong></p>
              
              <!-- Champ caché qui envoie les 6 chiffres réunis à Laravel -->
              <input type="hidden" name="otp_code" id="otp_code">

              <!-- Zone des 6 entrées numériques -->
              <div class="otp-container">
                  <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                  <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                  <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                  <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                  <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                  <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
              </div>
              
              <button type="submit" class="btn-submit">Vérifier</button>
              <p class="login-link">
                  Vous n'avez rien reçu ? 
                  <a href="#" onclick="event.preventDefault(); document.getElementById('resend-otp-form').submit();">Renvoyer le code</a>
              </p>
          </form>

          <!-- Formulaire caché déclenché par le lien "Renvoyer le code" -->
          <form id="resend-otp-form" action="{{ route('otp.resend') }}" method="POST" style="display: none;">
              @csrf
          </form>

          <script>
              const inputs = document.querySelectorAll('.otp-digit');
              const hiddenInput = document.getElementById('otp_code');
              const form = document.getElementById('otp-form');

              inputs.forEach((input, index) => {
                  input.addEventListener('input', (e) => {
                      if (e.target.value.length === 1 && index < inputs.length - 1) {
                          inputs[index + 1].focus();
                      }
                  });

                  input.addEventListener('keydown', (e) => {
                      if (e.key === 'Backspace' && !e.target.value && index > 0) {
                          inputs[index - 1].focus();
                      }
                  });
              });

              form.addEventListener('submit', () => {
                  hiddenInput.value = Array.from(inputs).map(i => i.value).join('');
              });
          </script>
      </div>
  </fieldset>
</body>
</html>
