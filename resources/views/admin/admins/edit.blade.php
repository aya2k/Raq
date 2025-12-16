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
    </style>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">تعديل بيانات المشرف</h1>
        
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">الاسم</label>
                    <input type="text" name="name" class="form-control" id="name" value="{{ old('name', $admin->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" id="email" value="{{ old('email', $admin->email) }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">كلمة المرور (اختياري)</label>
                    <input type="password" name="password" class="form-control" id="password">
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="form-control" id="password_confirmation">
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">الدور</label>
                    <select name="role" id="role" class="form-control" required>
                        <option value="admin" {{ $admin->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        @if(Auth::user()->role === 'super_admin')
                            <option value="super_admin" {{ $admin->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        @endif
                    </select>
                </div>

                <div style="display: flex; justify-content: center; gap: 20px; margin-top: 30px;">
                                    <a href="{{ route('admin.admins.index') }}"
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
                                        <i class="fas fa-save" style="margin-left: 8px;"></i> حفظ التحديث
                                    </button>
                                </div>
            </form>
        </div>
    </div>
</div>
@endsection
