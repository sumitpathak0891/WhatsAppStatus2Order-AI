<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            width: 100%;
            max-width: 440px;
            padding: 2.5rem;
        }
        .brand-logo {
            width: 56px; height: 56px;
            background: #6366f1;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: #fff;
        }
        .divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: #9ca3af;
            font-size: .8rem;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }
        .btn-google {
            border: 1.5px solid #e5e7eb;
            color: #374151;
            background: #fff;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            transition: background .15s;
        }
        .btn-google:hover { background: #f9fafb; }
        .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.15); }
        .btn-primary { background: #6366f1; border-color: #6366f1; font-weight: 500; }
        .btn-primary:hover { background: #4f46e5; border-color: #4f46e5; }
    </style>
</head>
<body>
<div class="auth-card">

    {{-- Brand --}}
    <div class="text-center mb-4">
        <div class="brand-logo mx-auto mb-3">
            <i class="bi bi-whatsapp"></i>
        </div>
        <h4 class="fw-700 text-dark mb-1">WhatsAppStatus2Order</h4>
        <p class="text-muted small mb-0">Convert Status Views into Orders Automatically</p>
    </div>

    {{-- Session status --}}
    @if(session('status'))
    <div class="alert alert-info small">{{ session('status') }}</div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
    <div class="alert alert-danger small">
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    {{-- Google Login --}}
    <a href="{{ route('auth.google') }}" class="btn btn-google w-100 mb-3 py-2">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
            <path d="M17.64 9.205c0-.639-.057-1.252-.164-1.841H9v3.481h4.844a4.14 4.14 0 01-1.796 2.716v2.259h2.908c1.702-1.567 2.684-3.875 2.684-6.615z" fill="#4285F4"/>
            <path d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 009 18z" fill="#34A853"/>
            <path d="M3.964 10.71A5.41 5.41 0 013.682 9c0-.593.102-1.17.282-1.71V4.958H.957A9.005 9.005 0 000 9c0 1.452.348 2.827.957 4.042l3.007-2.332z" fill="#FBBC05"/>
            <path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 00.957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z" fill="#EA4335"/>
        </svg>
        Continue with Google
    </a>

    <div class="divider mb-3">or sign in with email</div>

    {{-- Email/Password Form --}}
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-500">Email Address</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <label class="form-label small fw-500">Password</label>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none">Forgot?</a>
                @endif
            </div>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="••••••••" required autocomplete="current-password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">Sign In</button>
    </form>

    <p class="text-center text-muted small mt-3 mb-0">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-500">Create one</a>
    </p>

</div>
</body>
</html>
