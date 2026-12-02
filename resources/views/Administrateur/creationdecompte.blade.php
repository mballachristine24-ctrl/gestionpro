@extends('layouts.admin')

@section('title', 'Création de compte')

@section('content')
<style>
    .form-container-card {
        background: #ffffff;
        max-width: 560px;
        margin: 20px auto;
        padding: 35px 40px;
        border-radius: 12px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
        border-top: 4px solid #facc15;
    }
    .form-container-card h1 {
        margin: 0 0 8px 0;
        font-size: 24px;
        color: #1a202c;
        text-align: center;
    }
    .form-container-card .subtitle {
        text-align: center;
        color: #718096;
        font-size: 14px;
        margin-bottom: 25px;
    }
    .form-container-card .field-group {
        margin-bottom: 18px;
    }
    .form-container-card label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        font-size: 14px;
        color: #2d3748;
    }
    .form-container-card input[type="text"],
    .form-container-card input[type="email"],
    .form-container-card input[type="password"],
    .form-container-card select {
        width: 100%;
        padding: 12px 14px;
        font-size: 14px;
        color: #1a202c;
        background-color: #f8fafc;
        border: 1px solid #cbd5e0;
        border-radius: 8px;
        box-sizing: border-box;
    }
    .form-container-card input:focus,
    .form-container-card select:focus {
        outline: none;
        background-color: #ffffff;
        border-color: #facc15 ;
        box-shadow: 0 0 0 3px rgba(214, 158, 46, 0.2);
    }
    .password-box {
        position: relative;
        width: 100%;
    }
    .password-box input {
        padding-right: 42px !important;
    }
    .toggle-eye {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #718096;
        display: flex;
        align-items: center;
    }
    .btn-submit-account {
        width: 100%;
        padding: 13px;
        margin-top: 10px;
        background-color: #facc15;
        color: #1a202c;
        font-size: 15px;
        font-weight: 700;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }
    .btn-submit-account:hover {
        background-color: #facc15;
        color: #ffffff;
    }
</style>

<div class="form-container-card">
    <h1>Création de compte</h1>
    <p class="subtitle">Créez un accès Employé, Manager ou Administrateur</p>

    <form action="{{ route('admin.register.store') }}" method="POST">
        @csrf

        <div class="field-group">
            <label for="name">Nom complet *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ex : Jean Dupont" required>
        </div>

        <div class="field-group">
            <label for="email">Email professionnel *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Ex : jean.dupont@entreprise.cm" required>
        </div>

        <div class="field-group">
            <label for="role">Rôle *</label>
            <select id="role" name="role" required>
                <option value="employe" {{ old('role') == 'employe' ? 'selected' : '' }}>Employé</option>
                <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
            </select>
        </div>

        <div class="field-group">
            <label for="password">Mot de passe *</label>
            <div class="password-box">
                <input type="password" id="password" name="password" placeholder="Minimum 6 caractères" required>
                <span id="togglePassword" class="toggle-eye" title="Afficher / Masquer">
                    <i class="bi bi-eye"></i>
                </span>
            </div>
        </div>

        <div class="field-group">
            <label for="password_confirmation">Confirmer le mot de passe *</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
        </div>

        <button type="submit" class="btn-submit-account">Créer le compte</button>
    </form>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
            this.style.color = '#bdd62e';
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
            this.style.color = '#718096';
        }
    });
</script>
@endsection
