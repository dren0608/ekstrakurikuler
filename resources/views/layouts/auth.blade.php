<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ekskul App - Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center">
    <div class="absolute top-6 left-6 text-white font-bold">EkskulApp</div>

    <main class="w-full max-w-md mx-auto p-6">
        @yield('content')
    </main>

    <footer class="absolute bottom-6 left-0 right-0 text-center text-white text-xs opacity-80">&copy; {{ date('Y') }} EkskulApp</footer>
</body>
</html>