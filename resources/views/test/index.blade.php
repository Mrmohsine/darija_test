@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Available Tests</h1>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
@foreach($tests as $test)
    <a href="{{ route('test.show', $test->id) }}"
       class="block p-6 rounded-xl bg-white dark:bg-gray-800 shadow hover:shadow-lg transition">

        <h2 class="text-xl font-semibold mb-2">{{ $test->title }}</h2>

        <p class="text-gray-600 dark:text-gray-300">
            {{ Str::limit($test->description, 100) }}
        </p>

        <div class="mt-4 text-indigo-600 dark:text-indigo-400 font-semibold">
            Start →
        </div>
    </a>
@endforeach
</div>
@endsection