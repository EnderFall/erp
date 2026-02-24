@props(['title' => 'Sign In'])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ config('app.name', 'ERP') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-50 text-gray-900">
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500">{{ config('app.name', 'ERP') }}</p>
            <h1 class="mt-2 text-2xl font-semibold text-gray-900">{{ $title }}</h1>
        </div>
        <div class="rounded-2xl border border-theme bg-white p-6 shadow-md">
            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>
