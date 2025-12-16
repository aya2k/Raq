<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة البداية</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #f0f7f2 0%, #e6f2e8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Tajawal', sans-serif;
        }

        .start-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(43, 85, 63, 0.15);
            padding: 40px 30px;
            text-align: center;
            max-width: 420px;
            width: 100%;
            transition: transform 0.3s ease;
        }

        .start-card:hover {
            transform: translateY(-5px);
        }

        .start-card img.logo {
            width: 90px;
            margin-bottom: 20px;
        }

        .start-card h2 {
            color: #2B553F;
            font-weight: 800;
            margin-bottom: 10px;
            font-size: 1.6rem;
        }

        .start-card p.project-name {
            color: #555;
            font-size: 1rem;
            margin-bottom: 25px;
        }

        .btn-modern {
            display: inline-block; /* بدل block */
            padding: 8px 25px; /* صغّر الحجم */
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            margin-top: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg, #2B553F, #1e3e2d);
            color: #fff;
            border: none;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(43, 85, 63, 0.4);
        }
    </style>
</head>
<body>

    <div class="start-card">
        <!-- لوجو -->
         @if (!empty($setting->logo))
                <img src="{{ asset($setting->logo) }}" width="100" alt="Logo">
            @else
                <img src="/images/image.png" width="30" alt="Default Logo">
            @endif

        <h2>مرحبا بك فى لوحة تحكم راق</h2>
      

        <a href="{{ route('admin.showLoginForm') }}" class="btn-modern btn-login">
            <i class="fas fa-sign-in-alt me-2"></i> تسجيل دخول
        </a>
    </div>

</body>
</html>
