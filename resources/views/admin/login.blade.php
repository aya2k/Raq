<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول</title>

    {{-- Bootstrap 5 RTL --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root{
            --bg1:#76a476;
            --bg2:#76a476;
            --card:#DDE9DE;
            --btn:#2F4A35;
            --text:#1F2F24;
            --text-muted:#7C8D75;
        }
        html,body{height:100%;}
        body{
            background: linear-gradient(180deg, var(--bg1), var(--bg2));
            color: var(--text);
            font-family: "Tahoma", sans-serif;
        }
        .auth-wrap{
            min-height:100%;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:32px 16px;
        }
        .auth-card{
            width:100%;
            max-width:420px;
            background: var(--card);
            border: none;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            padding: 32px 26px 26px;
        }
        .brand{
            display:flex;flex-direction:column;align-items:center;gap:10px;
        }
        /* اللوجو + حركة pulse */
        @keyframes pulse {
            0%   { transform: scale(1); }
            50%  { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .brand-logo{
            width:120px;height:120px;border-radius:100%;
            background:#fff;display:grid;place-items:center;
            box-shadow: 0 8px 20px rgba(0,0,0,.10);
            overflow:hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: pulse 2s infinite ease-in-out;
        }
        .brand-logo:hover{
            transform: scale(1.08);
            box-shadow: 0 12px 28px rgba(0,0,0,.18);
        }
        .brand-logo img{width:86%;height:auto;object-fit:contain;}
        .brand h1{font-size:26px;margin:10px 0 0;font-weight:800;color:var(--text);}
        .brand p{margin:0;color:var(--text-muted);}

        .form-label{font-weight:700;margin-bottom:6px}

        /* الانبوت بلون الباليت */
        .input-group{
            background: #CFE3CF; /* أخضر فاتح */
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #A7C4A7; /* أخضر متوسط */
            transition: all 0.3s ease;
        }
        .input-group .form-control{
            background: transparent;
            border:0;
            padding: 12px 14px;
            font-size: 16px;
            color: var(--text);
        }
        .input-group .form-control::placeholder{
            color: #6F8B6F; /* أخضر باهت */
        }
        .input-group-text{
            background: transparent;
            border:0;
            font-size: 20px;
            color:#4F6D4F; /* أيقونة أخضر غامق */
            padding-inline:14px;
        }
        /* وقت الـ Focus */
        .input-group:focus-within {
            border: 1px solid #6FA681;
            box-shadow: 0 0 0 3px rgba(111,166,129,0.25);
            background: #76a476;
        }
        .input-group .form-control:focus {
            outline: none;
            box-shadow: none;
        }

        .btn-primary{
            --bs-btn-bg: var(--btn);
            --bs-btn-border-color: var(--btn);
            --bs-btn-hover-bg: #213627;
            --bs-btn-hover-border-color:#213627;
            border-radius: 16px;
            padding: 12px 16px;
            font-weight: 800;
            letter-spacing:.3px;
            transition: all 0.3s ease;
        }
        .btn-primary:active{
            transform: scale(0.97);
        }
    </style>
</head>
<body>

<div class="auth-wrap">
    <div class="auth-card">

         @if (!empty($setting->logo))
                <img src="{{ asset($setting->logo) }}" width="30" alt="Logo">
            @else
                <img src="/images/image.png" width="30" alt="Default Logo">
            @endif

        {{-- رسائل النجاح/الخطأ --}}
        @if(session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
        @endif

        {{-- فورم تسجيل الدخول --}}
        <form action="{{ route('admin.login') }}" method="POST" class="mt-3">
            @csrf

            {{-- البريد الإلكتروني --}}
            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <div class="input-group flex-row-reverse">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        placeholder="اكتب بريدك الإلكتروني"
                        value="{{ old('email') }}"
                        required autofocus>
                </div>
            </div>

            {{-- كلمة المرور --}}
            <div class="mb-3">
                <label for="password" class="form-label">كلمة المرور</label>
                <div class="input-group flex-row-reverse">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="••••••••"
                        required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">تسجيل الدخول</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
