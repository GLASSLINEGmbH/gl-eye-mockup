<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wartungsarbeiten | Glassline</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f3f4f6;
            color: #1f2937;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen relative">
    @auth
        <div class="absolute top-4 right-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 underline focus:outline-none">
                    Ausloggen
                </button>
            </form>
        </div>
    @endauth

    <div class="max-w-md w-full bg-white shadow-xl rounded-2xl p-8 text-center m-4">
        <div class="mb-6 flex justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-blue-500" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-4">Wartungsarbeiten</h1>

        <p class="text-gray-600 mb-8 leading-relaxed">
            Wir führen aktuell geplante Wartungsarbeiten an unserer Plattform durch, um Ihr Erlebnis zu verbessern.
        </p>

        <div class="bg-blue-50 rounded-xl p-4 mb-8">
            <p class="text-sm text-blue-800 font-medium uppercase tracking-wide mb-1">Geplantes Ende</p>
            <p class="text-lg text-blue-900 font-bold">23. Januar 2026, 00:00 Uhr</p>
        </div>

        <p class="text-sm text-gray-500">
            Ihr Glassline Team
        </p>
    </div>
</body>

</html>