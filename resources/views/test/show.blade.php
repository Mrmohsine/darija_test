@extends('layouts.app')

@section('content')

<!-- TIMER -->
<div class="flex justify-between items-center mb-6">
    <div class="text-xl font-semibold">
        Time Left: <span id="timer" class="text-red-600">60</span> sec
    </div>

    <div class="text-right text-gray-600 dark:text-gray-300">
        Test: <strong>{{ $test->title }}</strong>
    </div>
</div>

<!-- PROGRESS BAR -->
<div class="w-full bg-gray-300 dark:bg-gray-700 rounded-full h-3 mb-8">
    <div id="progressBar" class="h-3 bg-indigo-600 rounded-full" style="width: 0%"></div>
</div>

<form action="{{ route('attempt.submit', $attemptId) }}" method="POST">
    @csrf

    @foreach($test->questions as $index => $q)
    <div class="mb-10">

        <p class="text-2xl font-semibold mb-3">{{ $index+1 }}. {{ $q->prompt }}</p>

        <div class="space-y-3">
        @foreach($q->choices as $choice)
            <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <input type="radio" 
                       name="question_{{ $q->id }}" 
                       value="{{ $choice->id }}"
                       class="h-5 w-5 text-indigo-600 focus:ring-indigo-500">
                {{ $choice->text }}
            </label>
        @endforeach
        </div>

    </div>
    @endforeach

    <button type="submit"
            class="w-full py-4 bg-indigo-600 text-white text-xl rounded-xl hover:bg-indigo-700 transition shadow-lg">
        Submit Test
    </button>
</form>

<script>
// Timer
let time = 60;
const timerEl = document.getElementById("timer");

setInterval(() => {
    if (time > 0) {
        time--;
        timerEl.textContent = time;
    }
}, 1000);

// Progress bar
let questions = {{ count($test->questions) }};
let radios = document.querySelectorAll("input[type=radio]");

radios.forEach(radio => {
    radio.onclick = () => {
        let answered = document.querySelectorAll("input[type=radio]:checked").length;
        let percent = (answered / questions) * 100;
        document.getElementById("progressBar").style.width = percent + "%";
    };
});
</script>

@endsection