<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atelier Terminal Login | AURA Haute Parfumerie Paris</title>

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Admin Custom Stylesheet (Public Assets) -->
    <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
</head>
<body style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background-image: radial-gradient(circle at 50% 20%, rgba(197, 168, 128, 0.12) 0%, rgba(9, 10, 13, 0.98) 75%); padding: 20px;">

    <div class="login-card">
        <div class="text-center mb-4">
            <span class="brand-title">AURA</span>
            <div class="text-white-50 text-uppercase small mt-1" style="font-size: 0.65rem; letter-spacing: 0.3em;">
                Atelier Paris &bull; Control Console
            </div>
            <p class="text-white-50 small mt-2 mb-0">Authorized personnel &amp; administration studio</p>
        </div>

        @if (isset($errors) && $errors->any())
            <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white small mb-3">
                <div class="fw-bold mb-1"><i class="bi bi-shield-x me-1"></i> Authentication Denied:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white small mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info small py-2 mb-3 bg-dark border border-info text-info d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success bg-success bg-opacity-25 border-success text-white small mb-3">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label class="form-label text-white-50 small">Administrator Email / Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-gold"><i class="bi bi-person-badge"></i></span>
                    <input type="text" id="adminEmail" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@aura-parfume.com" autocomplete="off" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label text-white-50 small">Vault Passcode</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-gold"><i class="bi bi-key"></i></span>
                    <input type="password" id="adminPassword" name="password" class="form-control" value="" placeholder="••••••••••••" autocomplete="new-password" required>
                    <button class="btn btn-outline-secondary border-secondary text-white-50" type="button" onclick="togglePasswordVisibility()">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 small text-white-50">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                    <label class="form-check-label" for="remember">Keep session active</label>
                </div>
            </div>

            <button type="submit" class="btn btn-gold w-100 mb-3 shadow">
                <i class="bi bi-box-arrow-in-right me-2"></i> Access Control Console
            </button>

            <div class="text-center">
                <a href="{{ route('home') }}" class="text-white-50 small text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Return to Live Fragrance Boutique
                </a>
            </div>
        </form>
    </div>

    <!-- Admin Custom Scripts (Public Assets) -->
    <script src="{{ asset('js/admin/admin.js') }}" defer></script>
</body>
</html>
