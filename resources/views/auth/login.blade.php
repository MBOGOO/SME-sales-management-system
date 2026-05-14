<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SME Sales System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e2a3a 0%, #0d6efd 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            width: 420px;
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }
        .login-icon {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; color: #fff;
            margin: 0 auto 20px;
        }
        .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,.15); }
        .btn-login { background: linear-gradient(135deg, #0d6efd, #0a58ca); border: none; padding: 12px; font-weight: 600; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-icon"><i class="bi bi-shop"></i></div>
    <h4 class="text-center fw-bold mb-1">SME Sales System</h4>
    <p class="text-center text-muted mb-4">Sign in to your account</p>

    @if($errors->any())
    <div class="alert alert-danger py-2">
        <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="admin@sms.local" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••" required>
                <button class="btn btn-outline-secondary" type="button"
                    onclick="let p=document.getElementById('password');p.type=p.type==='password'?'text':'password'">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted" for="remember">Remember me</label>
            </div>
        </div>

        <button type="submit" class="btn btn-login btn-primary w-100 rounded-3">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>

    <hr class="my-4">
    <p class="text-center text-muted small mb-0">
        &copy; {{ date('Y') }} SME Sales Management System
    </p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>