@extends('layouts.app')
@section('content')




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
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                        <h4 class="card-title mb-2 mb-md-0 d-flex align-items-center gap-2 ">
                            <span>تعديل السؤال</span>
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

                    <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- السؤال --}}
                        <div class="mb-3">
                            <label for="question" class="form-label">نص السؤال <span class="text-danger">*</span></label>
                            <input type="text" name="question" id="question"
                                class="form-control @error('question') is-invalid @enderror"
                                value="{{ old('question', $faq->question) }}" required>

                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- الإجابة --}}
                        <div class="mb-3">
                            <label for="answer" class="form-label">نص الإجابة <span class="text-danger">*</span></label>
                            <input type="text" name="answer" id="answer"
                                class="form-control @error('answer') is-invalid @enderror"
                                value="{{ old('answer', $faq->answer) }}" required>

                            @error('answer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

    


                       

                        {{-- أزرار الحفظ والإلغاء --}}
                      <div style="display: flex; justify-content: center; gap: 20px; margin-top: 20px;">
                            <a href="{{ route('admin.faqs.index') }}"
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
                                <i class="fas fa-save" style="margin-left: 8px;"></i> تحديث
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
     </div>

  
   
</div> 



@endsection