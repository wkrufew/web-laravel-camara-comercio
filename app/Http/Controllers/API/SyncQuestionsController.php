<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class SyncQuestionsController extends Controller
{
    public function getQuestions()
    {
        $questions = Question::all();
        return response()->json($questions);
    }
    
    public function getQuestionsHash()
    {
        $questions = Question::all()->map(function ($question) {
            return collect($question)->except(['id', 'created_at', 'updated_at']);
        });
        $questionsJson = json_encode($questions);
        $hash = hash('sha256', $questionsJson);
        return response()->json(['hash' => $hash]);
    }

    /* public function getQuestionsHash()
    {
        $questions = Question::all();
        $questionsJson = json_encode($questions);
        $hash = hash('sha256', $questionsJson);
        return response()->json(['hash' => $hash]);
    } */
}
