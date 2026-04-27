<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon POS — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --accent: #be185d;
            --accent-hover: #9d174d;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 50%, #fbcfe8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(190, 24, 93, 0.12);
            padding: 40px 36px;
            width: 100%;
            max-width: 420px;
        }

        .brand-icon {
            width: 56px; height: 56px;
            background: var(--accent);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #fff;
            margin: 0 auto 16px;
        }

        h2 { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; }
        p.subtitle { font-size: 0.875rem; color: #64748b; }

        .form-label { font-size: 0.8rem; font-weight: 600; color: #374151; margin-bottom: 5px; }

        .form-control {
            border: 1.5px solid #f3e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            padding: 10px 14px;
            color: #1f2937;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(190,24,93,0.08);
            outline: none;
        }

        .btn-login {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 11px;
            width: 100%;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s;
        }

        .btn-login:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 10px;
            border: none;
            font-size: 0.875rem;
        }

        .divider {
            border-top: 1px solid #f3e8f0;
            margin: 24px 0 16px;
        }

        .register-link {
            text-align: center;
            font-size: 0.875rem;
            color: #64748b;
        }

        .register-link a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <div class="brand-icon"><i class="fas fa-spa"></i></div>
        <h2>Salon POS</h2>
        <p class="subtitle mb-0">Sign in to your account</p>
    </div>

    {{-- Session Status --}}
    @if(session('status'))
        <div class="alert alert-success mb-3">{{ session('status') }}</div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="admin@salon.com"
                   required autofocus>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="••••••••"
                   required>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="font-size:0.85rem; color:#64748b;">
                    Remember me
                </label>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   style="font-size:0.85rem; color:var(--accent); text-decoration:none; font-weight:600;">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt me-2"></i> Sign In
        </button>
    </form>

    @if(Route::has('register'))
    <div class="divider"></div>
    <div class="register-link">
        Don't have an account? <a href="{{ route('register') }}">Register</a>
    </div>
    @endif
</div>

</body>
</html>