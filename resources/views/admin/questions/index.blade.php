@extends('layouts.app')
@section('title', 'الاسئلة')

@section('content')

<style>
  .action-buttons {
    display: flex;
    gap: 16px;
    padding: 1rem;
    margin: 1rem;
  }

  .table-row:hover {
background-color: #2f6e4e13;
  }

  .table {
    border-collapse: separate;
    border-spacing: 0 1rem; /* مسافة رأسية بين الصفوف */
    width: 100%;
}

.table-row {
    background: #fff; 
    box-shadow: 0 2px 6px rgba(0,0,0,0.1); 
    border-radius: 0.5rem;
}

.table-row td {
    padding: 1rem;
    vertical-align: middle;
}

</style>


    <div class="container mt-4">

        {{-- زر إضافة سؤال جديد --}}
        <div class="d-flex justify-content-start" style="margin-top: 40px; margin-bottom: 20px;">
            <a href="{{ route('admin.questions.create') }}" class="btn px-5 py-3 fs-5 fw-bold shadow-sm"
                style="border-radius: 12px; background-color: #2f6e4f; border: 1px solid #2f6e4f; color: #fff;">
                <i class="bi bi-plus-circle"></i> إضافة سؤال جديد
            </a>
        </div>



        {{-- الكارد --}}
        <div class="card shadow-sm rounded-3">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0 fw-bold text-center">قائمة الأسئلة</h4>
            </div>

            <div class="card-body bg-light">
                @if ($questions->isEmpty())
                    <div class="alert alert-info text-center">لا توجد أسئلة حتى الآن</div>
                @else
                    <table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>السؤال</th>
            <th>الإجابات</th>
            <th>إجراءات</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($questions as $qIndex => $question)
            <tr class="table-row">
                <td class="fw-bold">{{ $qIndex + 1 }}</td>
                <td>{{ $question->question_text }}</td>
                <td class="text-start">
                    @if ($question->answers->isEmpty())
                        <span class="text-muted">لا توجد إجابات</span>
                    @else
                        <ul class="list-unstyled mb-0 ps-2">
                            @foreach ($question->answers as $aIndex => $answer)
                                <li class="mb-1">
                                    <span class="fw-bold text-success">{{ $aIndex + 1 }}.</span>
                                    <strong>{{ $answer->answer_text }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        الفئة: {{ $answer->category->name ?? '-' }}
                                    </small>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </td>
                <td class="text-center">
                    <div class="action-buttons">
                        <a href="{{ route('admin.questions.edit', $question->id) }}"
                           class="btn btn-sm btn-primary px-3" title="تعديل">
                           <i class="fas fa-pen" style="width: 1.25rem; height: 1.25rem; display: inline-block; text-align: center;"></i>
                        </a>
                        <form action="{{ route('admin.questions.destroy', $question->id) }}"
                              method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger px-3" title="حذف">
                              <i class="fas fa-trash-alt" style="width: 1.25rem; height: 1.25rem; display: inline-block; text-align: center;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

                @endif
            </div>
        </div>
    </div>

@endsection
