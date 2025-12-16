@extends('layouts.app')
@section('title', 'تعديل مستخدم')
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

        .form-section {
            margin: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #fafffe 100%);
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid rgba(215, 229, 218, 0.5);
            box-shadow: 0 8px 32px rgba(43, 85, 63, 0.06);
            backdrop-filter: blur(10px);
        }

        .grid-layout {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.2rem;
        }

        @media (max-width: 768px) {
            .grid-layout {
                grid-template-columns: 1fr;
            }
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
            padding: 14px 20px;
            font-size: 1rem;
            transition: all 0.4s;
            background: #fff;
            box-shadow: 0 4px 20px rgba(43, 85, 63, 0.08);
        }

        .form-control-modern:focus {
            border-color: #2B553F;
            box-shadow: 0 0 0 4px rgba(43, 85, 63, 0.15);
        }
    </style>

    <div class="container-fluid px-4">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-8">
                <div class="card modern-card shadow-lg border-0">
                    <div class="card-header gradient-header text-white py-4">
                        <h4 class="card-title mb-0">
                            <span>تعديل بيانات المستخدم</span>
                        </h4>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="modern-form" novalidate>
                            @csrf
                            @method('PUT')

                            <div class="form-section">
                                <div class="grid-layout">
                                    {{-- الاسم --}}
                                    <div>
                                        <label for="name" class="form-label">
                                            <i class="fas fa-user"></i> الاسم الكامل <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="name" id="name"
                                            class="form-control form-control-modern @error('name') is-invalid @enderror"
                                            value="{{ old('name', $user->name) }}" required>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    {{-- البريد الإلكتروني --}}
                                    <div>
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope"></i> البريد الإلكتروني <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" name="email" id="email"
                                            class="form-control form-control-modern @error('email') is-invalid @enderror"
                                            value="{{ old('email', $user->email) }}" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    {{-- الهاتف --}}
                                    <div>
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone"></i> رقم الهاتف
                                        </label>
                                        <input type="tel" name="phone" id="phone"
                                            class="form-control form-control-modern @error('phone') is-invalid @enderror"
                                            value="{{ old('phone', $user->phone) }}">
                                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    {{-- المدينة --}}
                                    <div>
                                        <label for="city" class="form-label">
                                            <i class="fas fa-map-marker-alt"></i> المدينة
                                        </label>
                                        <input type="text" name="city" id="city"
                                            class="form-control form-control-modern @error('city') is-invalid @enderror"
                                            value="{{ old('city', $user->city) }}">
                                        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                {{-- النبذة --}}
                                <div class="form-group mt-3">
                                    <label for="description" class="form-label">
                                        <i class="fas fa-info-circle"></i> نبذة شخصية
                                    </label>
                                    <textarea name="description" id="description"
                                        class="form-control form-control-modern @error('description') is-invalid @enderror" rows="3">{{ old('description', $user->description) }}</textarea>
                                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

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
                                        <i class="fas fa-save" style="margin-left: 8px;"></i> تحديث المستخدم
                                    </button>
                                </div>

                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
