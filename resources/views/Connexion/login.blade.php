
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
 @include('components.toast')
    <fieldset class="mon-fieldset">
        
        <!-- CÔTÉ GAUCHE : Logo et textes explicatifs -->
        <div class="contenu-gauche">
            <img class="logo" src="../images/logo_gestionpro_transparent.png" alt="Logo">
          <p class="tagline">Les dossiers, les congés   <br/> 
             la paie de vos employés <br>
             au même endroit</p>
        </div>
        <!-- CÔTÉ DROIT : L'image de fond qui contient le formulaire par-dessus -->
        <div class="image-droite">
            
            <!-- Afficher les messages de succès (ex: après validation OTP) -->

<form action="{{ route('login.post') }}" method="POST">
    @csrf
    <h1>Connexion</h1> 
    
    <label for="email">Email professionnel</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    
      <label for="password">Mot de passe</label>
                <div id="password-wrapper" style="position: relative; display: inline-block; width: 100%;">
                    <input type="password" id="password" name="password" placeholder="Mot de passe" required style="width: 100%; box-sizing: border-box; padding-right: 40px; margin: 0;">
                    <span id="togglePassword" style="
                        position: absolute;
                        right: 12px;
                        top: 50%;
                        transform: translateY(-50%);
                        cursor: pointer;
                        color: #555;
                        display: flex;
                        align-items: center;
                        z-index: 10;
                    " title="Afficher / Masquer le mot de passe">
                        <svg xmlns="http://w3.org" width="19" height="19" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                        </svg>
                    </span>
                </div> 
    <button type="submit">Se connecter</button>
    <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>

</form>
    </fieldset>
    <script>
        // Aligne exactement la largeur du conteneur mot de passe sur celle du champ email
        window.addEventListener('DOMContentLoaded', () => {
            const emailInput = document.getElementById('email');
            const wrapper = document.getElementById('password-wrapper');
            const styles = window.getComputedStyle(emailInput);
            wrapper.style.width = styles.width;
            wrapper.style.marginBottom = styles.marginBottom;
        });

        // Affiche ou masque le mot de passe au clic sur l'œil
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            if (input.type === 'password') {
                input.type = 'text';
                this.style.color = '#d69e2e';
            } else {
                input.type = 'password';
                this.style.color = '#555';
            }
        });
    </script>
</body>
</html>



