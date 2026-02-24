<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'ERP') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-50 text-gray-900 antialiased">
    <main class="min-h-screen px-6 py-10">
        <div class="mx-auto flex max-w-5xl flex-col gap-8">
            <header class="flex items-center justify-between rounded-2xl border border-theme bg-white px-6 py-4 shadow-sm">
                <div>
                    <p class="text-xs uppercase tracking-[0.24em] text-gray-500">Welcome</p>
                    <h1 class="text-2xl font-semibold text-gray-900">{{ config('app.name', 'ERP') }}</h1>
                </div>
                <div class="flex items-center gap-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">Open Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg border border-indigo-300 bg-white px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </header>

            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-2xl border border-theme bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-indigo-800">Inventory</h2>
                    <p class="mt-2 text-sm text-gray-600">Manage categories, items, and stock transactions with a consistent table and form experience.</p>
                </article>
                <article class="rounded-2xl border border-theme bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-indigo-800">HR</h2>
                    <p class="mt-2 text-sm text-gray-600">Track employees, attendance, and leave requests with the refreshed purple + cream UI system.</p>
                </article>
                <article class="rounded-2xl border border-theme bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-indigo-800">Sales & Purchase</h2>
                    <p class="mt-2 text-sm text-gray-600">Create and review orders, follow reports, and keep navigation and controls visually consistent.</p>
                </article>
            </section>
        </div>
    </main>
</body>
</html>
