<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: "Tajawal", sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-login {
            background: white;
            width: 420px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .title {
            font-size: 26px;
            font-weight: bold;
            color: #1e293b;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .btn-login {
            width: 100%;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            padding: 10px;
            border: none;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<div class="card-login">

    <div class="title">تسجيل الدخول</div>
    <div class="subtitle">نظام إدارة العيادات</div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email"
                   class="form-control"
                   value="{{ old('email') }}" required>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password"
                   class="form-control" required>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" class="form-check-input">
            <label class="form-check-label">تذكرني</label>
        </div>

        <button type="submit" class="btn-login">
            دخول
        </button>

    </form>
<div class="text-center mt-3">
    <a href="{{ url('/') }}" class="text-decoration-none text-secondary">
        ← رجوع للصفحة الرئيسية
    </a>
</div>
</div>

</body>
</html>