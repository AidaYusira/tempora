<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $quiz = Quiz::first();
        // Ambil 10 soal secara acak
        $randomQuestions = $quiz->questions()->inRandomOrder()->take(10)->get();
        $quiz->setRelation('questions', $randomQuestions);
        return view('quiz.index', compact('quiz'));
    }
}