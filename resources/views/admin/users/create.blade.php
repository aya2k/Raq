@extends('layouts.app')
@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #f0f7f2 0%, #e6f2e8 100%);
            min-height: 100vh;
        }

        .modern-card {
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(43, 85, 63, 0.15);
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .gradient-header span {
            color: #2B553F;
            margin-right: 8px;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .form-group {
            margin-bottom: 1.25rem;
            position: relative;
        }

        .form-label {
            color: #2B553F;
            font-weight: 700;
            margin-bottom: 0.6rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            letter-spacing: 0.3px;
        }

        .form-label i {
            background: linear-gradient(135deg, #2B553F, #1e3e2d);
            color: white;
            margin-left: 12px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(43, 85, 63, 0.3);
        }

        .form-control-modern {
            border: 2px solid #d7e5da;
            border-radius: 16px;
            padding: 18px 24px;
            font-size: 1.05rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, #fefffe 0%, #f5faf6 100%);
            box-shadow: 0 4px 20px rgba(43, 85, 63, 0.08);
            font-weight: 500;
        }

        .form-control-modern:focus {
            border-color: #2B553F;
            box-shadow: 0 0 0 4px rgba(43, 85, 63, 0.15), 0 8px 32px rgba(43, 85, 63, 0.12);
            background: #ffffff;
            transform: translateY(-2px);
            outline: none;
        }

        .form-control-modern::placeholder {
            color: #7a9580;
            font-weight: 400;
        }

        .password-wrapper {
            position: relative;
        }

        .input-group-modern {
            background: linear-gradient(135deg, #d7e5da, #e6f2e8);
            border: 2px solid #d7e5da;
            border-left: none;
            border-radius: 0 16px 16px 0;
            color: #2B553F;
            padding: 0 20px;
        }

        .password-wrapper .form-control-modern {
            border-radius: 16px 0 0 16px;
            border-right: none;
        }

        .btn-toggle-password {
            border: 2px solid #d7e5da;
            border-left: none;
            border-radius: 0 16px 16px 0;
            background: linear-gradient(135deg, #f5faf6, #d7e5da);
            color: #2B553F;
            transition: all 0.3s ease;
            padding: 0 20px;
            font-size: 18px;
        }

        .btn-toggle-password:hover {
            background: linear-gradient(135deg, #d7e5da, #b8ccbd);
            color: #1e3e2د;
            transform: scale(1.05);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #2B553F 0%, #1e3e2d 50%, #152b1c 100%);
            border: none;
            border-radius: 16px;
            padding: 14px 40px;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 8px 32px rgba(43, 85, 63, 0.35);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            letter-spacing: 0.3px;
        }

        .btn-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-gradient:hover::before {
            left: 100%;
        }

        .btn-gradient:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 12px 40px rgba(43, 85, 63, 0.45);
        }

        .btn-secondary-modern {
            background: linear-gradient(135deg, #ffffff, #f5faf6);
            border: 2px solid #d7e5da;
            color: #2B553F;
            border-radius: 16px;
            padding: 14px 40px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 16px rgba(43, 85, 63, 0.1);
        }

        .btn-secondary-modern:hover {
            background: linear-gradient(135deg, #d7e5da, #b8ccbd);
            border-color: #b8ccbd;
            color: #152b1c;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 24px rgba(43, 85, 63, 0.2);
        }

        .alert-modern {
            border-radius: 15px;
            border: none;
            padding: 20px;
            margin-bottom: 30px;
        }

        .alert-success {
            background: linear-gradient(135deg, #d7e5da 0%, #e6f2e8 100%);
            color: #2B553F;
        }

        .alert-danger {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            color: #c62828;
        }

        .icon-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .card-title {
            color: #fff;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 0;
        }

        .text-danger {
            color: #e57373 !important;
        }

        .is-invalid {
            border-color: #f44336 !important;
        }

        .invalid-feedback {
            color: #f44336;
            font-size: 0.875rem;
            margin-top: 5px;
        }

        .form-section {
            margin: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #fafffe 100%);
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid rgba(215, 229, 218, 0.5);
            box-shadow: 0 8px 32px rgba(43, 85, 63, 0.06);
            backdrop-filter: blur(10px);
        }

        .section-title {
            color: #2B553F;
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .section-title i {
            background: linear-gradient(135deg, #2B553F, #1e3e2d);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
            box-shadow: 0 4px 16px rgba(43, 85, 63, 0.3);
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        .form-control-modern:not(:placeholder-shown) {
            padding-top: 24px !important;
            padding-bottom: 12px !important;
        }

        .grid-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        @media (max-width: 768px) {
            .grid-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>


    <div class="container-fluid px-4">
        @if (session('success'))
            <div class="alert alert-success alert-modern shadow-lg border-0 fade show" role="alert">
                <div class="d-flex align-items-center">
                    <div class="alert-icon me-3">
                        <div class="icon-circle bg-success">
                            <i class="fas fa-check text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">تم بنجاح!</h6>
                        <p class="mb-0 small">{{ session('success') }}</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-12 col-xl-8">
                <div class="card modern-card shadow-lg border-0">
                    <div class="card-header gradient-header text-white py-4">
                        <div
                            class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                            <h4 class="card-title mb-2 mb-md-0 d-flex align-items-center gap-2 ">
                                <span>إضافة مستخدم جديد</span>
                            </h4>
                        </div>
                    </div>


                    <div class="card-body p-4 p-md-5">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-modern shadow border-0 mb-4" role="alert">
                                <div class="d-flex align-items-start">
                                    <div class="alert-icon me-3">
                                        <div class="icon-circle bg-danger">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="alert-heading mb-2">يرجى تصحيح الأخطاء التالية:</h6>
                                        <ul class="mb-0 list-unstyled">
                                            @foreach ($errors->all() as $error)
                                                <li class="mb-1">
                                                    <i class="fas fa-times-circle me-2"></i>
                                                    {{ $error }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('admin.users.store') }}" method="POST"
                            class="modern-form p-4 bg-white rounded-4 shadow-sm" novalidate>
                            @csrf

                            <div class="form-section mb-4">
                                <h5 class="section-title mb-4 fw-bold text-dark">
                                    <i class="fas fa-id-card me-2"></i> بيانات المستخدم
                                </h5>

                                <!-- Grid container for inputs -->
                                <div class="grid-layout">
                                    <!-- Name -->
                                    <div>
                                        <label for="first_name" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-user"></i> الاسم الاول <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="first_name" id="first_name"
                                            class="form-control form-control-modern rounded-3 shadow-sm @error('first_name') is-invalid @enderror"
                                            value="{{ old('first_name') }}" placeholder="أدخل الاسم الاول" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <div>
                                        <label for="last_name" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-user"></i> الاسم الثانى <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="last_name" id="last_name"
                                            class="form-control form-control-modern rounded-3 shadow-sm @error('last_name') is-invalid @enderror"
                                            value="{{ old('last_name') }}" placeholder="أدخل الاسم الثانى" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Email -->
                                    <div>
                                        <label for="email" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-envelope"></i> البريد الإلكتروني <span
                                                class="text-danger">*</span>
                                        </label>
                                        <input type="email" name="email" id="email"
                                            class="form-control form-control-modern rounded-3 shadow-sm @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" placeholder="example@mail.com" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Phone -->
                                    <div>
                                        <label for="phone" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-phone"></i> رقم الهاتف
                                        </label>
                                        <input type="tel" name="phone" id="phone"
                                            class="form-control form-control-modern rounded-3 shadow-sm @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}" placeholder="أدخل رقم الهاتف">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- City -->
                                    <div>
                                        <label for="city" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-map-marker-alt"></i> المدينة
                                        </label>
                                        <input type="text" name="city" id="city"
                                            class="form-control form-control-modern rounded-3 shadow-sm @error('city') is-invalid @enderror"
                                            value="{{ old('city') }}" placeholder="أدخل اسم المدينة">
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div>
                                        <label for="password" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-lock"></i> كلمة المرور <span class="text-danger">*</span>
                                        </label>
                                        <div class="position-relative">
                                            <input type="password" name="password" id="password"
                                                class="form-control form-control-modern rounded-3 shadow-sm pe-5 @error('password') is-invalid @enderror"
                                                placeholder="أدخل كلمة مرور قوية" required>
                                            <span
                                                class="toggle-password position-absolute top-50 end-0 translate-middle-y me-3"
                                                style="cursor: pointer; color:#2B553F;">
                                                <i class="far fa-eye"></i>
                                            </span>
                                            @error('password')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="d-flex align-items-center mt-1 text-success fw-medium">
                                            <i class="fas fa-shield-alt me-2"></i> كلمة المرور يجب أن تحتوي على 8 أحرف على
                                            الأقل مع أرقام وحروف.
                                        </small>
                                    </div>

                                    <!-- Description (Take full width) -->
                                    <div style="grid-column: span 2;">
                                        <label for="description" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-info-circle"></i> نبذة شخصية
                                        </label>
                                        <textarea name="description" id="description"
                                            class="form-control form-control-modern rounded-3 shadow-sm @error('description') is-invalid @enderror"
                                            placeholder="اكتب نبذة قصيرة عن المستخدم" rows="3">{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div style="display: flex; justify-content: center; gap: 20px; margin-top: 30px;">
                                    <a href="{{ route('admin.users.index') }}"
                                        style="display: inline-flex; align-items: center; justify-content: center;
                                        background-color: #e9f2ec; color: #2f6e4f; border: 1px solid #2f6e4f;
                                        width: 180px; height: 50px; border-radius: 10px; 
                                        font-family: inherit; font-size: 16px; font-weight: 500; text-decoration: none;">
                                                                    <i class="fas fa-times" style="margin-left: 8px;"></i> إلغاء
                                    </a>

                                    <button type="submit"
                                        style="display: inline-flex; align-items: center; justify-content: center;
                                        background-color: #2f6e4f; color: #fff; border: 1px solid #2f6e4f;
                                        width: 180px; height: 50px; border-radius: 10px; 
                                        font-family: inherit; font-size: 16px; font-weight: 500;">
                                        <i class="fas fa-save" style="margin-left: 8px;"></i> حفظ المستخدم
                                    </button>
                                </div>



                        </form>


                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toggleButtons = document.querySelectorAll('.btn-toggle-password');
                toggleButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const targetId = this.getAttribute('data-target');
                        const passwordInput = document.querySelector(targetId);
                        const icon = this.querySelector('i');
                        if (passwordInput.type === 'password') {
                            passwordInput.type = 'text';
                            icon.classList.remove('fa-eye');
                            icon.classList.add('fa-eye-slash');
                        } else {
                            passwordInput.type = 'password';
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        }
                    });
                });

                const inputs = document.querySelectorAll('.form-control-modern');
                inputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        this.parentElement.classList.add('focused');
                        const ripple = document.createElement('div');
                        ripple.style.cssText = `
                position: absolute; border-radius: 50%;
                background: rgba(102, 187, 106, 0.3);
                transform: scale(0); animation: ripple 0.6s linear;
                pointer-events: none; left: 50%; top: 50%;
                width: 20px; height: 20px; margin-left: -10px; margin-top: -10px;
            `;
                        this.parentElement.style.position = 'relative';
                        this.parentElement.appendChild(ripple);
                        setTimeout(() => ripple.remove(), 600);
                    });
                    input.addEventListener('blur', function() {
                        this.parentElement.classList.remove('focused');
                    });
                    input.addEventListener('input', function() {
                        if (this.value.length > 0) {
                            this.style.paddingTop = '24px';
                            this.style.paddingBottom = '12px';
                        } else {
                            this.style.paddingTop = '18px';
                            this.style.paddingBottom = '18px';
                        }
                    });
                });
            });
        </script>
    @endsection
