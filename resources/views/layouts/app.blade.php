<!DOCTYPE html>
<html lang="ar" dir="rtl">

<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />

    <title>
    @yield('title', $setting->site_name ?? 'RAQ Dashboard')
</title>


    {{-- Favicon --}}
    @if (!empty($setting->logo))
        <link rel="icon" type="image/png" href="{{ asset($setting->logo) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('images/image.png') }}">
    @endif

    <!-- ألوان و تنسيقات -->
    <style>
        :root {
            --raq-bg: #E7F1EA;
            --raq-surface: #F3F6F2;
            --raq-primary: #2F5D45;
            --raq-primary-600: #274E3A;
            --raq-primary-700: #1F3A2E;
            --raq-accent: #6FAF8C;
            --raq-muted: #6B7D73;
            --raq-white: #fff;
            --radius: 16px;
            --shadow: 0 6px 18px rgba(0, 0, 0, .08);
            --header-h: 64px;
            --sidebar-w: 260px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Tajawal", system-ui, Segoe UI, Roboto, Arial, sans-serif;
            background: var(--raq-bg);
            color: #122018;
        }

        /* Header */
        .header {
            position: fixed;
            inset: 0 0 auto 0;
            height: var(--header-h);
            z-index: 1000;
            background: linear-gradient(180deg, var(--raq-primary) 0%, var(--raq-primary-600) 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            box-shadow: var(--shadow);
        }

        .header .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            text-decoration: none;
            font-weight: 700
        }

        .user-menu {
            display: flex;
            align-items: center;
            list-style: none;
            margin-right: 8px;
            gap: 14px
        }

        .user-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            text-decoration: none
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: var(--header-h);
            right: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: linear-gradient(180deg, var(--raq-white) 0%, #f5fbf8 100%);
            border-left: 1px solid #e1ede6;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .04);
            z-index: 900;
        }

        .sidebar-inner {
            height: 100%;
            overflow: auto;
            padding: 20px
        }

        .sidebar-menu ul {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            text-decoration: none;
            color: #1e2b23;
            font-weight: 600;
            border-radius: 12px;
            transition: all .2s ease;
        }

        .sidebar-menu a:hover {
            background: rgba(111, 175, 140, .15);
            transform: translateX(-2px);
        }

        .sidebar-menu li.active>a {
            background: var(--raq-primary);
            color: #fff;
        }

        /* Content */
        .content {
            margin-top: var(--header-h);
            margin-right: var(--sidebar-w);
            padding: 24px;
            min-height: calc(100vh - var(--header-h));
        }

        .card {
            background: var(--raq-white);
            border: 1px solid #e6efe9;
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        table th,
        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            text-align: right;
        }

        table th {
            background: #f9f9f9;
            font-weight: 700;
        }

        /* Form */
        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 10px;
            outline: none;
            transition: .2s;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--raq-primary);
            box-shadow: 0 0 0 2px rgba(47, 93, 69, .15);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--raq-primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--raq-primary-600);
        }

        .btn-secondary {
            background: #ccc;
            color: #333;
        }

        .btn-secondary:hover {
            background: #bbb;
        }

        .btns {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .user-menu .user-link {
            padding-right: 10px;
            /* أو جرّبي 10px لو لسه مش باين */
        }
    </style>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>

    <!-- Header -->
    <div class="header">
        <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center">
            @if (!empty($setting->logo))
                <img src="{{ asset($setting->logo) }}" width="30" alt="Logo">
            @else
                <img src="/images/image.png" width="30" alt="Default Logo">
            @endif
            <span class="ms-2">RAQ</span>
        </a>


        <ul class="user-menu" style="margin-right:8px;">
            <li class="dropdown">
                <a href="#" class="user-link" onclick="toggleDropdown(event)" style="padding-right:8px;">
                    <i class="fa fa-user-circle"></i> {{ Auth::guard('admin')->user()->name ?? 'Admin' }}
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.profile') }}">
                            <i class="fa fa-user"></i> الملف الشخصى
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                            <i class="fa fa-edit"></i> تعديل الملف الشخصى
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item logout-button">
                                <i class="fa fa-sign-out"> تسجيل خروج</i> 
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>


    </div>

    <style>
        .user-menu {
            list-style: none;
            margin: 0;
            padding: 0;
            position: relative;
            margin-right: 8px;
        }

        .user-menu .dropdown {
            position: relative;
            display: inline-block;
        }

        .user-menu .user-link {
            color: #2e7d32;
            /* أخضر غامق */
            text-decoration: none;
            cursor: pointer;
            padding: 8px 12px;
            display: inline-block;
            background: #ffffffd9;
            /* أبيض شفاف */
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.3s;
            padding-right: 8px;
        }

        .user-menu .user-link:hover {
            background: #f1f1f1;
            color: #1b5e20;
            text-decoration: none;
        }

        .user-menu .dropdown-menu {
            display: none;
            position: absolute;
            right: -60px;
            background: #ffffff;
            min-width: 200px;
            border: 1px solid #ddd;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            border-radius: 6px;
            margin-top: 8px;
            z-index: 1000;
            padding: 0;
        }

        .user-menu .dropdown-menu li {
            list-style: none;
            border-bottom: 1px solid #eee;
        }

        .user-menu .dropdown-menu li:last-child {
            border-bottom: none;
        }

        .user-menu .dropdown-item {
            display: block;
            padding: 12px 18px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.2s, color 0.2s;
        }

        .user-menu .dropdown-item:hover {
            background-color: #e8f5e9;
            color: #1b5e20;
        }
        .logout-button i{
            color: #ffff
        }

    </style>

    <script>
        function toggleDropdown(event) {
            event.preventDefault();
            let menu = event.target.closest(".dropdown").querySelector(".dropdown-menu");
            menu.style.display = menu.style.display === "block" ? "none" : "block";

            // اغلاق القائمة لو ضغطت بره
            document.addEventListener("click", function(e) {
                if (!event.target.closest(".dropdown").contains(e.target)) {
                    menu.style.display = "none";
                }
            }, {
                once: true
            });
        }
    </script>

    <script>
        function toggleDropdown(event) {
            event.preventDefault();
            const dropdownMenu = event.target.closest('.dropdown').querySelector('.dropdown-menu');
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        }

        // اختياري: إغلاق القائمة لما تضغطي في أي مكان خارجها
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.user-menu .dropdown');
            if (!dropdown.contains(event.target)) {
                const menu = dropdown.querySelector('.dropdown-menu');
                if (menu) menu.style.display = 'none';
            }
        });
    </script>




    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-inner">
            <nav class="sidebar-menu">
                <ul>
                    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i><span>لوحة
                                التحكم</span></a>
                    </li>
                    <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.users.index') }}"><i
                                class="fa fa-users"></i><span>المستخدمون</span></a>
                    </li>
                    <li class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.categories.index') }}"><i
                                class="fa fa-layer-group"></i><span>الفئات</span></a>
                    </li>
                    <li class="{{ request()->routeIs('admin.audios.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.audios.index') }}"><i class="fa fa-microphone"></i><span>الملفات
                                الصوتية</span></a>
                    </li>

                    <li class="{{ request()->routeIs('admin.usersAudioes') ? 'active' : '' }}">
                        <a href="{{ route('admin.usersAudioes') }}">
                            <i class="fa fa-music"></i>
                            <span>الملفات الصوتية للمستخدمين</span>
                        </a>
                    </li>






                    <li class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.payments.index') }}">
                            <i class="fas fa-credit-card"></i>
                            <span>المدفوعات </span>
                        </a>
                    </li>


                    <li class="{{ request()->routeIs('admin.questions.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.questions.index') }}">
                            <i class="fas fa-question-circle"></i>

                            <span>الاسئلة </span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.faqs.index') }}">
                           <i class="fas fa-comments"></i>

                            <span>الاسئلة الشائعة </span>
                        </a>
                    </li>


                     <li class="{{ request()->routeIs('admin.general-playlists.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.general-playlists.index') }}">
                           <i class="fas fa-headphones"></i>

                            <span> قوائم التشغيل </span>
                        </a>
                    </li>

                    @if (Auth::check() && Auth::user()->role === 'super_admin')
                        <li class="{{ request()->routeIs('admin.admins.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.admins.index') }}">
                                <i class="fa fa-users"></i>
                                <span>المشرفون</span>
                            </a>
                        </li>
                    @endif


                    <li class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.settings.edit') }}"><i
                                class="fa fa-cog"></i><span>الإعدادات</span></a>
                    </li>






                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main -->
    <main class="content">
        @yield('content')
    </main>

</body>

</html>
