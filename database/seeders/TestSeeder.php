<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestSeeder extends Seeder
{
    public function run()
    {
        // Create the test
        $testId = DB::table('tests')->insertGetId([
            'title' => 'Darija Beginner Test',
            'description' => 'Basic Moroccan Darija vocabulary test.',
            'author_id' => null,
            'time_limit_minutes' => 5,
            'is_published' => 1,
            'total_points' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // QUESTIONS
        $questions = [
            [
                'prompt' => 'شنو معنى "بزاف" ؟',
                'choices' => [
                    ['text' => 'A lot', 'is_correct' => 1],
                    ['text' => 'A little', 'is_correct' => 0],
                    ['text' => 'Quickly', 'is_correct' => 0],
                ]
            ],
            [
                'prompt' => 'شنو معنى "سير" ؟',
                'choices' => [
                    ['text' => 'Go', 'is_correct' => 1],
                    ['text' => 'Come', 'is_correct' => 0],
                    ['text' => 'Sit', 'is_correct' => 0],
                ]
            ],
            [
                'prompt' => 'شنو معنى "برد" ؟',
                'choices' => [
                    ['text' => 'Cold', 'is_correct' => 1],
                    ['text' => 'Hot', 'is_correct' => 0],
                    ['text' => 'Sweet', 'is_correct' => 0],
                ]
            ],
            [
                'prompt' => 'شنو معنى "كليتي؟"',
                'choices' => [
                    ['text' => 'Did you eat?', 'is_correct' => 1],
                    ['text' => 'Are you tired?', 'is_correct' => 0],
                    ['text' => 'Did you sleep?', 'is_correct' => 0],
                ]
            ],
            [
                'prompt' => 'شنو معنى "زوين" ؟',
                'choices' => [
                    ['text' => 'Beautiful', 'is_correct' => 1],
                    ['text' => 'Ugly', 'is_correct' => 0],
                    ['text' => 'Expensive', 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $index => $q) {
            $questionId = DB::table('questions')->insertGetId([
                'test_id' => $testId,
                'type' => 'mcq',
                'prompt' => $q['prompt'],
                'points' => 1,
                'order_index' => $index,
                'prompt_script' => 'arabic',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['choices'] as $choice) {
                DB::table('question_choices')->insert([
                    'question_id' => $questionId,
                    'text' => $choice['text'],
                    'is_correct' => $choice['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}