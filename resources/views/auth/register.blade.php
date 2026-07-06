<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب</title>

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

        .card-register {
            background: white;
            width: 420px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            color: #1e293b;
        }

        .btn-register {
            width: 100%;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            padding: 10px;
            border: none;
        }
    </style>
</head>

<body>

<div class="card-register">

    <div class="title mb-4">إنشاء حساب جديد</div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label>الاسم</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>كلمة المرور</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn-register">
            إنشاء الحساب
        </button>

    </form>
<div class="mt-4 text-center">
    <a href="{{ url('/') }}"
       class="text-sm text-gray-600 underline hover:text-gray-900">
        ← الرجوع للصفحة الرئيسية
    </a>
</div>
</div>

</body>
</html>