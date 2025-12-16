@extends('layouts.app')
@section('title', '   الاعدادات')
@section('content')
    <style>
        .settings-container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #2f5233;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 18px;
            flex: 1;
        }

        .form-group label {
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        input,
        textarea {
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease-in-out;
        }

        input:focus,
        textarea:focus {
            border-color: #2f5233;
            outline: none;
            box-shadow: 0 0 5px rgba(47, 82, 51, 0.3);
        }

        .logo-upload {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .logo-upload img {
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        button {
            background: #2f5233;
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            transition: background 0.3s;
        }

        button:hover {
            background: #244228;
        }

        .text-center {
            text-align: center;
        }
    </style>

    <div class="settings-container">
        <h2 class="text-center">تحديث الاعدادات</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Logo --}}
            <div class="logo-upload">
                <label>اللوجو:</label>
                @if (isset($setting->logo))
                    <img src="{{ asset($setting->logo) }}" alt="Logo" width="80">
                @endif
                <input type="file" name="logo">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>رقم الهاتف الاول</label>
                    <input type="text" name="phone1" value="{{ old('phone1', $setting->phone1 ?? '') }}">
                </div>
                <div class="form-group">
                    <label>رقم الهاتف التانى</label>
                    <input type="text" name="phone2" value="{{ old('phone2', $setting->phone2 ?? '') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>البريد الالكترونى</label>
                    <input type="email" name="email" value="{{ old('email', $setting->email ?? '') }}">
                </div>
                <div class="form-group">
                    <label>رابط الفيسبوك</label>
                    <input type="text" name="facebook" value="{{ old('facebook', $setting->facebook ?? '') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>رابط انستجرام</label>
                    <input type="text" name="instagram" value="{{ old('instagram', $setting->instagram ?? '') }}">
                </div>
                <div class="form-group">
                    <label>رابط تويتر</label>
                    <input type="text" name="twitter" value="{{ old('twitter', $setting->twitter ?? '') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label> رابط اليوتيوب</label>
                    <input type="text" name="youtube" value="{{ old('youtube', $setting->youtube ?? '') }}">
                </div>

                <div class="form-group">
                    <label> رابط التلجرام</label>
                    <input type="text" name="telegram" value="{{ old('telegram', $setting->telegram ?? '') }}">
                </div>
                
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>الموقع </label>
                    <input type="text" name="location" value="{{ old('location', $setting->location ?? '') }}">
                </div>
                   
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>قيمنا </label>
                    <input type="text" name="values" value="{{ old('values', $setting->values ?? '') }}">
                </div>
                
                <div class="form-group">
                    <label> عن التطبيق</label>
                    <input type="text" name="about_app" value="{{ old('about_app', $setting->about_app ?? '') }}">
                </div>

                
            </div>
            

            <div class="text-center mt-4">
                <button type="submit">💾 حفظ</button>
            </div>
        </form>
    </div>
@endsection
