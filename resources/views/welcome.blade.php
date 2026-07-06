<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام العيادة</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: "Tajawal", sans-serif;
            background: #f8fafc;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .container-box {
            background: white;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.06);
            padding: 50px;
        }

        .title {
            font-size: 32px;
            font-weight: bold;
            color: #1e293b;
        }

        .subtitle {
            color: #64748b;
            margin-top: 10px;
            font-size: 15px;
            line-height: 1.8;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 10px;
        }

        .feature {
            background: #f1f5f9;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 8px;
            color: #334155;
            font-size: 14px;
        }

        .btn-login {
            margin-top: 25px;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
            border: none;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }

        .btn-register {
            margin-top: 10px;
            background: transparent;
            border: 1px solid #cbd5e1;
            color: #334155;
            border-radius: 10px;
            padding: 10px 25px;
        }

        .btn-register:hover {
            background: #f1f5f9;
        }

        .logo {
            width: 60px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="container-box">

                @if($settings->logo ?? false)
                    <img src="{{ asset($settings->logo) }}" class="logo">
                @endif

                <div class="title">
                    {{ $settings->clinic_name ?? 'نظام إدارة العيادات' }}
                </div>

                <div class="subtitle">
                    نظام متكامل لإدارة العيادات يساعدك على تنظيم المرضى، المواعيد، الدفعات والسجلات الطبية بشكل دقيق وسهل الاستخدام.
                </div>

                <hr class="my-4">

                <div class="row">

                    <div class="col-md-6">

                        <div class="section-title">📌 مميزات النظام</div>

                        <div class="feature">إدارة بيانات المرضى</div>
                        <div class="feature">تنظيم المواعيد</div>
                        <div class="feature">متابعة الدفعات</div>
                        <div class="feature">تقارير طبية</div>

                    </div>

                    <div class="col-md-6 text-center">

                        <div class="section-title">🚀 الدخول للنظام</div>

                        <a href="{{ route('login') }}">
                            <button class="btn-login w-100">
                                تسجيل الدخول
                            </button>
                        </a>

                        <a href="{{ route('register') }}">
                            <button class="btn-register w-100">
                                إنشاء حساب
                            </button>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>