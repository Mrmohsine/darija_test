<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('levels')->insert([
            ['slug' => 'a1', 'name' => 'A1', 'min_score' => 0, 'max_score' => 24],
            ['slug' => 'a2', 'name' => 'A2', 'min_score' => 25, 'max_score' => 39],
            ['slug' => 'b1', 'name' => 'B1', 'min_score' => 40, 'max_score' => 59],
            ['slug' => 'b2', 'name' => 'B2', 'min_score' => 60, 'max_score' => 74],
            ['slug' => 'c1', 'name' => 'C1', 'min_score' => 75, 'max_score' => 89],
            ['slug' => 'c2', 'name' => 'C2', 'min_score' => 90, 'max_score' => 100],
        ]);
    }
}
