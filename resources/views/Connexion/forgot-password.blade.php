<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - GestionPro</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            background-color: #f4f5f7;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .auth-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 36px 32px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
            border-top: 5px solid #f4c414;
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 18px;
        }
        .auth-logo img {
            height: 48px;
        }
        .auth-title {
            text-align: center;
            font-size: 21px;
            font-weight: 700;
            color: #111111;
            margin-bottom: 8px;
        }
        .auth-subtitle {
            text-align: center;
            font-size: 13px;
            color: #666666;
            margin-bottom: 24px;
            line-height: 1.5;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #222222;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #f4c414;
            color: #111111;
            font-weight: 700;
            font-size: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background-color: #e0b10d;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #444444;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/logo_gestionpro_transparent.png') }}" alt="GestionPro">
        </div>

        <h1 class="auth-title">Mot de passe oublié ?</h1>
        <p class="auth-subtitle">
            Entrez l'adresse e-mail associée à votre compte pour recevoir un code de vérification à 6 chiffres.
        </p>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Adresse e-mail professionnelle</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="exemple@gmail.com" required autofocus>
            </div>

            <button type="submit" class="btn-submit">Envoyer le code de réinitialisation</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">← Retour à la connexion</a>
    </div>
</body>
</html>
