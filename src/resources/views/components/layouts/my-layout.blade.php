<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="{{ $description ?? 'サイトの説明'}}">
    <title> {{ $title ?? 'My Laravel App'}} </title>
    @vite('resources/css/app.css') {{-- Tailwind 用 --}}
</head>
<body class="bg-gray-100 text-gray-800">
    
    @include('components.task-header')

    <main class="max-w-4xl mx-auto p-4">
        {{ $slot }}
    </main>

    @include('components.my-footer')
</body>
</html>