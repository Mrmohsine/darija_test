@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-xl shadow text-center">

    <h1 class="text-4xl font-bold mb-4">Your Results</h1>

    <p class="text-lg mb-2">
        Score: <strong>{{ (int) $attempt->total_score }} / {{ $attempt->max_score }}</strong>
    </p>

    <p class="text-lg mb-4">
        Percentage: <strong>{{ round($attempt->percent, 2) }}%</strong>
    </p>

    @if($attempt->level)
        <div class="text-3xl font-extrabold px-6 py-3 rounded-xl inline-block
            @if($attempt->level->slug === 'a1' || $attempt->level->slug === 'a2') bg-red-100 text-red-700
            @elseif($attempt->level->slug === 'b1' || $attempt->level->slug === 'b2') bg-yellow-100 text-yellow-700
            @else bg-green-100 text-green-700
            @endif">
            Level: {{ strtoupper($attempt->level->slug) }}
        </div>
    @endif

    <div class="mt-8">
        <a href="/tests" class="px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-xl shadow">
            Try Another Test
        </a>
    </div>
</div>
@endsection