@if (session('success') || $errors->any())
    <div id="toast-notification" style="
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 320px;
        max-width: 450px;
        padding: 16px 20px;
        border-radius: 8px;
        color: #fff;
        font-family: sans-serif;
        font-size: 14px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        background-color: {{ session('success') ? '#16a34a' : '#dc2626' }};
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        animation: slideDown 0.4s ease;
    ">
        <div>
            @if (session('success'))
                <strong>Succès :</strong> {{ session('success') }}
            @else
                <strong>Erreur :</strong>
                <ul style="margin: 4px 0 0 16px; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
        <button onclick="document.getElementById('toast-notification').remove()" style="
            background: transparent;
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
        ">&times;</button>
    </div>

    <style>
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-notification');
            if (toast) toast.remove();
        }, 5000);
    </script>
@endif
