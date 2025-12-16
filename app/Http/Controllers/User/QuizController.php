<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\UserAnswer;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
     public function getQuestions()
    {
        $questions = Question::with('answers.category')->get();
        return response()->json($questions);
    }

   
    public function submitAnswers(Request $request)
    {
        $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.answer_id' => 'required|exists:answers,id',
        ]);

        $user = Auth::user();

       
        foreach ($request->answers as $answer) {
            UserAnswer::create([
                'user_id' => $user->id,
                'question_id' => $answer['question_id'],
                'answer_id' => $answer['answer_id'],
            ]);
        }

        
        $categoryCount = UserAnswer::where('user_id', $user->id)
            ->with('answer.category')
            ->get()
            ->groupBy(fn($ua) => $ua->answer->category->id)
            ->map->count();

        
        $suggestedCategoryId = $categoryCount->sortDesc()->keys()->first();
        $suggestedCategory = Category::find($suggestedCategoryId);

        return response()->json([
            'message' => 'Quiz submitted successfully',
            'suggested_category' => $suggestedCategory,
        ]);
    }
}
