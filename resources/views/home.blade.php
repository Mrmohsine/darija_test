@extends('layouts.app')

@section('content')
<div class="text-center space-y-6">

    <h1 class="text-5xl font-extrabold">Test Your Darija Level</h1>
    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-xl mx-auto">
        Take a short test and instantly know your CEFR level (A1 → C2).
    </p>

    <a href="{{ route('tests.index') }}"
       class="inline-block px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-lg shadow-lg transition">
       View All Tests
    </a>
</div>
@endsection