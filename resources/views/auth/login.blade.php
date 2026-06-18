<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة توريد الهواتف</title>
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 20px; margin: 0;
        }
        .login-card {
            background: #fff; border-radius: 20px; padding: 40px;
            width: 100%; max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            animation: fadeInUp 0.5s ease forwards;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .logo-circle {
            width: 70px; height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px; font-size: 2rem;
        }
        .login-title { font-size: 1.2rem; font-weight: 800; color: #1a1a2e; }
        .form-control {
            border-radius: 10px; padding: 10px 14px;
            border: 1.5px solid #e0e0e0; transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #495057; }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none; border-radius: 10px; padding: 12px;
            font-weight: 600; color: #fff; width: 100%;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: #fff;
        }
        .test-accounts {
            background: #f8f9fa; border-radius: 10px;
            padding: 12px 16px; font-size: 0.8rem;
            border: 1px solid #e9ecef; margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <div class="logo-circle">📱</div>
        <div class="login-title">نظام إدارة توريد الهواتف</div>
        <p class="text-muted mb-4">تسجيل الدخول إلى النظام</p>

        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mb-3 text-start">
                <i class="fas fa-exclamation-circle flex-shrink-0"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="text-start">
            @csrf
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-envelope text-muted"></i> البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@example.com">
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-lock text-muted"></i> كلمة المرور</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">تذكرني</label>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt me-1"></i> دخول</button>
        </form>

        <div class="test-accounts text-start">
            <i class="fas fa-info-circle text-primary"></i> <strong>حسابات تجريبية:</strong><br>
            admin@example.com / employee@example.com<br>
            كلمة المرور: <strong>password</strong>
        </div>
    </div>
</body>
</html>
