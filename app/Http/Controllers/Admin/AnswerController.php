<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;

class AnswerController extends Controller
{
   public function create()
    {
        $questions = Question::all();
        $categories = Category::all();
        return view('admin.answers.create', compact('questions', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer_text' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        Answer::create($request->only('question_id', 'answer_text', 'category_id'));

        return redirect()->route('admin.questions.index')->with('success', 'Answer added successfully');
    }

    public function edit(Answer $answer)
    {
        $questions = Question::all();
        $categories = Category::all();
        return view('admin.answers.edit', compact('answer', 'questions', 'categories'));
    }

    public function update(Request $request, Answer $answer)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer_text' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $answer->update($request->only('question_id', 'answer_text', 'category_id'));

        return redirect()->route('admin.questions.index')->with('success', 'Answer updated successfully');
    }

    public function destroy(Answer $answer)
    {
        $answer->delete();
        return redirect()->route('admin.questions.index')->with('success', 'Answer deleted successfully');
    }
}
