<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Category;

class QuestionController extends Controller
{
   public function index()
{
    $questions = Question::with(['answers.category'])->get();
    return view('admin.questions.index', compact('questions'));
}


    public function create()
    {
        $categories = Category::all();

        return view('admin.questions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_text' => 'required|string|max:255',
            'answers' => 'required|array|min:1',
            'answers.*.answer_text' => 'required|string',
            'answers.*.category_id' => 'nullable|exists:categories,id',
        ]);

      
        $question = Question::create([
            'question_text' => $request->question_text,
        ]);

        
        foreach ($request->answers as $answer) {
            $question->answers()->create($answer);
        }

        return redirect()->route('admin.questions.index')->with('success', 'Question created successfully');
    }


    public function edit(Question $question)
    {
        $categories = Category::all();
        return view('admin.questions.edit', compact('question', 'categories'));
    }

    public function update(Request $request, Question $question)
{
    $request->validate([
        'question_text' => 'required|string|max:255',
        'answers' => 'required|array|min:1',
        'answers.*.answer_text' => 'required|string',
        'answers.*.category_id' => 'nullable|exists:categories,id',
    ]);

    $question->update([
        'question_text' => $request->question_text,
    ]);

    
    $submittedAnswerIds = collect($request->answers)->pluck('id')->filter()->toArray();
    $question->answers()->whereNotIn('id', $submittedAnswerIds)->delete();

   
    foreach ($request->answers as $index => $answerData) {
        if (isset($answerData['id'])) {
            $answer = $question->answers()->where('id', $answerData['id'])->first();
            if ($answer) {
                $answer->update([
                    'answer_text' => $answerData['answer_text'],
                    'category_id' => $answerData['category_id'],
                ]);
            }
        } else {
            $question->answers()->create([
                'answer_text' => $answerData['answer_text'],
                'category_id' => $answerData['category_id'],
            ]);
        }
    }

    return redirect()->route('admin.questions.index')
        ->with('success', 'تم تحديث السؤال والإجابات بنجاح');
}




    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->route('admin.questions.index')->with('success', 'Question deleted successfully');
    }
}
