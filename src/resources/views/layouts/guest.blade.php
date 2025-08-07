<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-gray-100 text-gray-900 font-sans antialiased">
        <h1 class="p-9 text-center text-3xl font-bold bg-blue-500 text-white">
            <a href="{{ route('tasks.index') }}">Laravelで作ったタスク管理アプリ</a>
        </h1>
        <div class="max-w-xl mx-auto px-4 my-6">
            {{ $slot }}
        </div>
    </body>
</html>
