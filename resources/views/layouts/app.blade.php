<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Darija Test' }}</title>

    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="h-full bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100">

    <!-- NAVBAR -->
    <nav class="bg-white dark:bg-gray-800 shadow px-6 py-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            
            <a href="/" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                DarijaTest
            </a>

            <button 
                id="darkModeToggle" 
                class="p-2 bg-gray-200 dark:bg-gray-700 rounded-lg">
                🌙
            </button>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="max-w-5xl mx-auto py-10 px-6">
        @yield('content')
    </main>

    <script>
        const toggle = document.getElementById('darkModeToggle');
        toggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
        });
    </script>

</body>
</html>