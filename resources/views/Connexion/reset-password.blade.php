<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau mot de passe - GestionPro</title>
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
            max-width: 430px;
            padding: 36px 32px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
            border-top: 5px solid #f4c414;
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 16px;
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
            margin-bottom: 22px;
        }
        .form-group {
            margin-bottom: 16px;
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
        .otp-input {
            text-align: center;
            letter-spacing: 6px;
            font-size: 18px !important;
            font-weight: 700;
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
            margin-top: 6px;
        }
        .btn-submit:hover {
            background-color: #e0b10d;
        }
        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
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
        .back-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #444444;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/logo_gestionpro_transparent.png') }}" alt="GestionPro">
        </div>

        <h1 class="auth-title">Réinitialiser le mot de passe</h1>
        <p class="auth-subtitle">
            Saisissez le code à 6 chiffres envoyé à <strong>{{ $email }}</strong> puis choisissez votre nouveau mot de passe.
        </p>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="form-group">
                <label for="otp_code">Code OTP (6 chiffres) *</label>
                <input type="text" id="otp_code" name="otp_code" class="otp-input" maxlength="6" placeholder="000000" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Nouveau mot de passe (min. 6 caractères) *</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le nouveau mot de passe *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-submit">Enregistrer le nouveau mot de passe</button>
        </form>

        <a href="{{ route('password.request') }}" class="back-link">Renvoyer un code</a>
    </div>
</body>
</html>
