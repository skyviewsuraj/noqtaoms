<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — {{ \App\Models\Setting::get('website_name', 'OMS') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e6b 0%, #4e73df 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            width: 100%; max-width: 420px;
            background: #fff; border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #2c3e6b, #4e73df);
            padding: 2.5rem 2rem; text-align: center; color: #fff;
        }
        .login-header h3 { font-weight: 700; margin-bottom: 4px; }
        .login-header p  { opacity: .8; margin: 0; font-size: .875rem; }
        .login-body { padding: 2rem; }
        .form-control:focus { border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78,115,223,.15); }
        .btn-login {
            background: linear-gradient(135deg, #2c3e6b, #4e73df);
            border: none; color: #fff; padding: .75rem;
            font-weight: 600; border-radius: 8px;
            transition: opacity .2s;
        }
        .btn-login:hover { opacity: .9; color: #fff; }
        .input-group-text { background: #f8f9fc; border-right: none; }
        .form-control { border-left: none; }
        .form-control:first-child { border-left: 1px solid #ced4da; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        @php $logo = \App\Models\Setting::get('website_logo'); @endphp
        @if($logo)
            <img src="{{ asset('storage/'.$logo) }}" height="48" class="mb-3 d-block mx-auto"><br>
        @else
            <div class="mb-3">
                <i class="bi bi-box2-fill" style="font-size:3rem"></i>
            </div>
        @endif
        <h3>{{ \App\Models\Setting::get('website_name', 'Order Management') }}</h3>
        <p>Sign in to your account</p>
    </div>

    <div class="login-body">
        @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="admin@admin.com" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" id="passwordInput"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                    <button class="btn btn-outline-secondary" type="button"
                            onclick="const i=document.getElementById('passwordInput');i.type=i.type==='password'?'text':'password'">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <div class="mt-4 p-3 bg-light rounded small text-muted">
            <strong>Demo Credentials:</strong><br>
            admin@admin.com / password
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
