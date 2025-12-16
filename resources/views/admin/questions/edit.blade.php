@extends('layouts.app')
@section('content')


    <style>
        #answers-wrapper {
            display: grid;
            justify-content: space-between;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 1rem;
            margin-top: 1rem
        }

        .answer-item {
            display: flex;
            background: #f3f3f3;
            padding: 1rem;
            border-radius: 1rem;
            flex-direction: column;
            gap: 8px;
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
                                <h2>تعديل السؤال</h2>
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

                        <form action="{{ route('admin.questions.update', $question->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- السؤال --}}
                            <div class="mb-3">
                                <label for="question_text" class="form-label">نص السؤال <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="question_text" id="question_text"
                                    class="form-control @error('question_text') is-invalid @enderror"
                                    value="{{ old('question_text', $question->question_text) }}" required>

                                @error('question_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- الإجابات --}}
                            <div id="answers-wrapper">

                                @foreach ($question->answers as $index => $answer)
                                    <div class="answer-item mb-3 border rounded p-3" data-index="{{ $index }}">
                                        {{-- Hidden input for answer id --}}
                                        <input type="hidden" name="answers[{{ $index }}][id]"
                                            value="{{ $answer->id }}">

                                        <div>
                                            <label class="form-label">الإجابة</label>
                                            <input type="text" name="answers[{{ $index }}][answer_text]"
                                                class="form-control mb-2"
                                                value="{{ old("answers.$index.answer_text", $answer->answer_text) }}"
                                                required>
                                        </div>

                                        <div>
                                            <label class="form-label">الفئة</label>
                                            <select name="answers[{{ $index }}][category_id]" class="form-control">
                                                <option value="">-- لا يوجد فئة --</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ old("answers.$index.category_id", $answer->category_id) == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>




                                        {{-- زر الحذف --}}
                                        <button type="button" class="btn btn-danger btn-sm mt-2 delete-answer">حذف
                                            الإجابة</button>
                                    </div>
                                @endforeach
                            </div>







                            <div class="d-flex justify-content-start" style="margin-top: 40px; margin-bottom: 20px;">
                                <button type="button" class="btn px-5 py-3 fs-5 fw-bold shadow-sm" id="add-answer"
                                    style="border-radius: 12px; background-color: #2f6e4f; border: 1px solid #2f6e4f; color: #fff;">
                                    + إضافة إجابة جديدة
                                </button>
                            </div>
                    </div>
                </div>

                {{-- أزرار الحفظ والإلغاء --}}
                <div style="display: flex; justify-content: center; gap: 20px; margin-top: 20px;">
                    <a href="{{ route('admin.questions.index') }}"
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

    {{-- JS لإضافة إجابة جديدة --}}
    <script>
        let answerIndex = {{ $question->answers->count() }};
        document.getElementById('add-answer').addEventListener('click', function() {
            let wrapper = document.getElementById('answers-wrapper');
            let newAnswer = `
                <div class="answer-item mb-3 border rounded p-3">
                    <label class="form-label">الإجابة</label>
                    <input type="text" name="answers[${answerIndex}][answer_text]" class="form-control mb-2" required>

                    <label class="form-label">الفئة</label>
                    <select name="answers[${answerIndex}][category_id]" class="form-control" required>
                        <option value="">-- اختر فئة --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            `;
            wrapper.insertAdjacentHTML('beforeend', newAnswer);
            answerIndex++;
        });
    </script>
    </div>


    <script>
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('delete-answer')) {
                const answerDiv = e.target.closest('.answer-item');
                if (answerDiv) {
                    answerDiv.remove();
                }
            }
        });
    </script>
    <script>
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('delete-answer')) {
                const answerDiv = e.target.closest('.answer-item');
                const answerId = answerDiv.querySelector('input[name*="[id]"]').value;

                if (answerId) {
                    fetch(`/answers/${answerId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                        }).then(res => res.json())
                        .then(data => {
                            if (data.success) answerDiv.remove();
                        });
                } else {

                    answerDiv.remove();
                }
            }
        });
    </script>


@endsection
