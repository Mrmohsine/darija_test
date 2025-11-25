<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\UserAttempt;

class TestController extends Controller
{
    /**
     * Show list of tests
     */
    public function index()
    {
        $tests = Test::orderBy('created_at', 'desc')->get();
        return view('test.index', compact('tests'));
    }

    /**
     * Show a single test and auto-create an attempt if none provided.
     */
    public function show($id)
    {
        $test = Test::with('questions.choices')->findOrFail($id);

        // auto-create attempt if missing
        if (! request()->has('attempt')) {
            $attempt = UserAttempt::create([
                'user_id' => auth()->id() ?? null,
                'test_id' => $test->id,
                'max_score' => $test->questions->sum('points'),
                'started_at' => now(),
            ]);

            return redirect()->route('test.show', ['id' => $test->id, 'attempt' => $attempt->id]);
        }

        return view('test.show', [
            'test' => $test,
            'attemptId' => request('attempt'),
        ]);
    }
}