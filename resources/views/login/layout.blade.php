<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Digital - HRIS Enterprise</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }
    </style>
</head>
<body class="h-screen overflow-hidden flex flex-col items-center justify-between">
    <!-- Header Component -->
    @include('login.header')

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center w-full max-w-[1200px] mx-auto px-4 py-2 gap-6">
        @yield('content')
    </main>

    <!-- Footer Component -->
    @include('login.footer')
</body>
</html>
