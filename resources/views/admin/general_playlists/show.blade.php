@extends('layouts.app')

@section('content')
<div class="card shadow-lg p-4" style="border-radius: 12px; background-color: #fff;">
    <h3 class="mb-4" style="color:#2f6e4f;">
        <i class="fas fa-eye"></i> عرض قائمة التشغيل
    </h3>

    <div class="form-section">

        {{-- اسم القائمة --}}
        <div class="form-group mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center"
                 style="border-radius: 8px 8px 0 0;">
                <h4 class="mb-0">اسم القائمة</h4>
            </div>
            <div style="margin-top: 10px;">
                <input type="text" class="form-control form-control-modern"
                       value="{{ $playlist->name }}" readonly
                       style="background-color: #f7faf9; border-color: #cde0d6;">
            </div>
        </div>

        {{-- الوصف --}}
        <div class="form-group mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center"
                 style="border-radius: 8px 8px 0 0;">
                <h4 class="mb-0">الوصف</h4>
            </div>
            <div style="margin-top: 10px;">
                <textarea class="form-control form-control-modern" rows="3" readonly
                          style="background-color: #f7faf9; border-color: #cde0d6;">{{ $playlist->description }}</textarea>
            </div>
        </div>

        {{-- الملفات الصوتية --}}
        <div class="form-group mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center"
                 style="border-radius: 8px 8px 0 0;">
                <h4 class="mb-0">الملفات الصوتية</h4>
            </div>

            <div style="margin-top: 15px;">
                @if($playlist->sounds->count() > 0)
                    <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                        @foreach($playlist->sounds as $sound)
                            <div style="
                                background-color: #f8fdfb;
                                border: 1px solid #cde0d6;
                                border-radius: 10px;
                                padding: 12px 18px;
                                min-width: 180px;
                                text-align: center;
                                box-shadow: 0 2px 6px rgba(47, 110, 79, 0.1);
                                transition: 0.3s;
                            "
                            onmouseover="this.style.backgroundColor='#e9f2ec'"
                            onmouseout="this.style.backgroundColor='#f8fdfb'">
                                <i class="fas fa-headphones" style="color:#2f6e4f; margin-left: 6px;"></i>
                                <span style="font-weight: 500; color: #2f6e4f;">{{ $sound->title }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info mt-2">
                        لا توجد ملفات صوتية في هذه القائمة.
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- زر الرجوع --}}
    <div style="display: flex; justify-content: center; margin-top: 30px;">
        <a href="{{ route('admin.general-playlists.index') }}"
           style="display: inline-flex; align-items: center; justify-content: center;
                  background-color: #e9f2ec; color: #2f6e4f; border: 1px solid #2f6e4f;
                  width: 180px; height: 50px; border-radius: 10px;
                  font-family: inherit; font-size: 16px; font-weight: 500; text-decoration: none;">
            <i class="fas fa-arrow-left" style="margin-left: 8px;"></i> رجوع
        </a>
    </div>
</div>
@endsection
