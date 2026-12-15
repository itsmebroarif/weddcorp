<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — {{ config('app.name', 'WedFlow CRM') }}</title>
    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/dist/css/adminlte.min.css') }}">
    <style>
        body { background: #1b2536; min-height: 100vh; font-family: "Roboto", "Segoe UI", Arial, sans-serif; }
        .login-card { max-width: 420px; margin: 8vh auto; border: 0; border-radius: 24px; box-shadow: 0 18px 40px rgba(0,0,0,.35); }
        .login-card .form-control { border-radius: 12px; min-height: 44px; }
        .login-card .btn { border-radius: 999px; min-height: 44px; }
        .brand-title { font-weight: 800; letter-spacing: .5px; }
        .demo-box { background: #f8f9fa; border: 1px dashed #adb5bd; border-radius: 8px; font-size: .85rem; }
        .demo-box code { background: #e9ecef; padding: 1px 5px; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card login-card">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h3 class="brand-title text-primary">WedFlow CRM</h3>
                <p class="text-muted mb-0">All-in-One Wedding Organizer OS</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control"
                               placeholder="nama@wedflow.test" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="form-group d-flex justify-content-between align-items-center">
                    <label class="mb-0">
                        <input type="checkbox" name="remember" value="1" class="mr-1"> Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                    <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                </button>
            </form>

            <div class="demo-box p-3 mt-4">
                <strong><i class="fas fa-key mr-1"></i> Kredensial Demo</strong>
                <table class="table table-sm table-borderless mb-1 mt-2">
                    <tr><td>Super Admin</td><td><code>superadmin@wedflow.test</code></td></tr>
                    <tr><td>Admin</td><td><code>admin@wedflow.test</code></td></tr>
                    <tr><td>PIC</td><td><code>pic@wedflow.test</code></td></tr>
                    <tr><td>Koordinator</td><td><code>coordinator@wedflow.test</code></td></tr>
                    <tr><td>Keuangan</td><td><code>finance@wedflow.test</code></td></tr>
                </table>
                Password semua akun: <code>password</code>
                <div class="mt-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="fillDemo('admin@wedflow.test')">
                        Isi Kredensial Demo
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function fillDemo(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
    document.getElementById('password').focus();
}
</script>
</body>
</html>
