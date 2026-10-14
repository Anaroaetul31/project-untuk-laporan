<!DOCTYPE html>
<html lang="id" class="h-full overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Akses Digital - HRIS Enterprise</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .bg-grid {
            position: absolute;
            inset: 0;
            z-index: -1;
            background-image: 
                linear-gradient(to right, #0000000a 1px, transparent 1px),
                linear-gradient(to bottom, #0000000a 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
        }
    </style>
</head>
<body class="h-full min-h-[100dvh] lg:h-screen overflow-x-hidden overflow-y-auto lg:overflow-hidden flex flex-col justify-between items-center relative">
    <div class="bg-grid"></div>
    
    <!-- Header Component -->
    @include('login.header')

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center w-full max-w-[1200px] mx-auto px-4 py-3 sm:py-6 lg:py-8 overflow-x-hidden">
        @yield('content')
    </main>
</body>
</html>
