 @extends('layouts.app')
 @section('title', 'الاسئلة الشائعة')

 @section('content')
     <style>
            .actions {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                flex-wrap: nowrap;
                white-space: nowrap;
            }

            .btn-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                line-height: 1;
                padding: 0;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            }

            .btn-icon i {
                font-size: 14px;
                pointer-events: none;
            }

            .actions form {
                display: inline-flex;
                margin: 0;
            }

            .btn {
                text-decoratipon: none;
            }



            h3 {
                font-size: 2rem;
            }

            .action-buttons {
    display: flex;
    gap: 16px;
    padding: 1rem;
    margin: 1rem;
  }

  .table-row:hover {
background-color: #2f6e4e13;
  }
     </style>

     <div class="d-flex justify-content-between align-items-center  add-btn">
         <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">
             <i class="bi bi-plus"></i> سؤال جديد +
         </a>
     </div>
     <br>
     <div class="container mt-4">
         <div class="card shadow-lg rounded-3">
             <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                 <h2 class="mb-0">قائمة الأسئلة</h2>
             </div>

             <div class="card-body">
                 @if ($Faqs->isEmpty())
                     <div class="alert alert-info text-center">لا توجد أسئلة حتى الآن</div>
                 @else
                     <table class="table table-bordered align-middle text-center">
                         <thead class="table-success">
                             <tr>
                                 <th>#</th>
                                 <th> السؤال</th>
                                 <th>الاجابة </th>
                                 <th>الإجراءات</th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach ($Faqs as $qIndex => $question)
                                 <tr>
                                     <td>{{ $qIndex + 1 }}</td>
                                     <td>{{ $question->question }}</td>
                                     <td>{{ $question->answer }}</td>

                                     <td class="text-center">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.faqs.edit', $question->id) }}"
                                                class="btn btn-sm btn-primary px-3" title="تعديل">
                                          <i class="fas fa-pen" style="width: 1.25rem; height: 1.25rem; display: inline-block; text-align: center;"></i>

                                            </a>

                                            <form action="{{ route('admin.faqs.destroy', $question->id) }}"
                                                method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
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
