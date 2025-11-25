<?php

namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\UserAttempt;
use App\Models\AttemptAnswer;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function start(Test $test)
    {
        $attempt = UserAttempt::create([
            'user_id' => auth()->id(),
            'test_id' => $test->id,
            'max_score' => $test->questions->sum('points'),
            'started_at' => now(),
        ]);

        return redirect()->route('test.show', ['id' => $test->id, 'attempt' => $attempt->id]);
    }

    public function submit(Request $request, UserAttempt $attempt)
    {
        $test = $attempt->test;

        $totalScore = 0;

        foreach ($test->questions as $question) {
            $choiceId = $request->input("question_{$question->id}");

            $isCorrect = $question->choices()->where('id', $choiceId)->where('is_correct', 1)->exists();

            AttemptAnswer::create([
                'attempt_id'     => $attempt->id,
                'question_id'    => $question->id,
                'selected_choice_id' => $choiceId,
                'points_awarded' => $isCorrect ? $question->points : 0,
                'is_correct'     => $isCorrect,
            ]);

            if ($isCorrect) {
                $totalScore += $question->points;
            }
        }

        $percent = ($totalScore / $attempt->max_score) * 100;

        $level = \DB::table('levels')
                ->where('min_score', '<=', $percent)
                ->where('max_score', '>=', $percent)
                ->first();

        $attempt->update([
            'total_score' => $totalScore,
            'percent' => $percent,
            'assigned_level_id' => $level->id ?? null,
            'status' => 'completed',
            'finished_at' => now(),
        ]);

        return redirect()->route('attempt.result', $attempt->id);
    }

    public function result(UserAttempt $attempt)
    {
        return view('test.result', compact('attempt'));
    }
}