@props(['title' => config('app.name', 'ERP')])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('head')
</head>
<body class="h-full bg-gray-50 text-gray-900 antialiased">
<div class="min-h-screen flex">
    <aside class="w-64 shrink-0 border-r border-theme bg-white">
        <div class="flex items-center justify-between border-b border-theme px-5 py-5">
            <div>
                <p class="text-xs uppercase tracking-[0.22em] text-gray-500">Workspace</p>
                <div class="text-lg font-semibold text-gray-900">ERP</div>
            </div>
        </div>
        <nav class="space-y-1 p-3">
            <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="home">Dashboard</x-nav-link>
            <x-nav-link href="{{ route('docs') }}" :active="request()->routeIs('docs')" icon="book-open">Docs</x-nav-link>
            <x-nav-section label="Items">
                <x-nav-link href="{{ route('items.index') }}" :active="request()->is('items*')" icon="cube">Items</x-nav-link>
                <x-nav-link href="{{ route('categories.index') }}" :active="request()->is('categories*')" icon="tag">Categories</x-nav-link>
            </x-nav-section>
            <x-nav-section label="Inventory">
                <x-nav-link href="{{ route('stock-transactions.index') }}" :active="request()->is('stock-transactions*')" icon="arrows-up-down">Stock Transactions</x-nav-link>
            </x-nav-section>
            <x-nav-section label="People">
                <x-nav-link href="{{ route('contacts.index') }}" :active="request()->is('contacts*')" icon="users">Contacts</x-nav-link>
            </x-nav-section>
            <x-nav-section label="HR">
                <x-nav-link href="{{ route('employees.index') }}" :active="request()->is('employees*')" icon="id">Employees</x-nav-link>
                <x-nav-link href="{{ route('departments.index') }}" :active="request()->is('departments*')" icon="building">Departments</x-nav-link>
                <x-nav-link href="{{ route('attendance.index') }}" :active="request()->is('attendance*')" icon="calendar">Attendance</x-nav-link>
                <x-nav-link href="{{ route('leave-requests.index') }}" :active="request()->is('leave-requests*')" icon="leave">Leave</x-nav-link>
            </x-nav-section>
            <x-nav-link href="{{ route('sales-orders.index') }}" :active="request()->is('sales-orders*')" icon="receipt">Sales</x-nav-link>
            <x-nav-link href="{{ route('purchase-orders.index') }}" :active="request()->is('purchase-orders*')" icon="cart">Purchasing</x-nav-link>
            <x-nav-link href="{{ route('reports.stock-transactions') }}" :active="request()->is('reports*')" icon="chart">Reports</x-nav-link>
            @can('import-export')
                <x-nav-section label="Admin Tools">
                    <x-nav-link href="{{ route('admin.import-export') }}" :active="request()->routeIs('admin.import-export')" icon="arrow-down-tray">Import/Export</x-nav-link>
                    <x-nav-link href="{{ route('admin.audit-logs') }}" :active="request()->routeIs('admin.audit-logs')" icon="shield">Audit Logs</x-nav-link>
                    <x-nav-link href="{{ route('admin.users') }}" :active="request()->routeIs('admin.users*')" icon="key">Users</x-nav-link>
                </x-nav-section>
            @endcan
        </nav>
    </aside>
    <div class="flex-1 flex flex-col min-h-screen">
        <header class="border-b border-theme bg-white">
            <div class="flex items-center justify-between gap-4 px-6 py-4 lg:px-8">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-gray-500">{{ config('app.name', 'ERP') }}</p>
                    <h1 class="text-xl font-semibold text-gray-900">{{ $title }}</h1>
                </div>
                <div class="flex items-center gap-3">
                    <form action="{{ route('search') }}" method="GET" class="hidden md:flex items-center gap-2">
                        <x-input name="q" value="{{ request('q') }}" placeholder="Search items/contacts" class="w-64" />
                        <x-button type="submit" variant="ghost">Search</x-button>
                    </form>
                    <div class="relative">
                        <details class="group">
                            <summary class="flex cursor-pointer items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                                <span class="text-sm">{{ auth()->user()?->name }}</span>
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 9l6 6 6-6"/></svg>
                            </summary>
                            <div class="absolute right-0 z-10 mt-2 w-48 rounded-xl border border-theme bg-white p-1 shadow-md">
                                <div class="px-3 py-2 text-xs text-gray-500">Role: {{ auth()->user()?->role }}</div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-indigo-700">Logout</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </header>
        <main class="flex-1">
            <div class="app-page">
            <x-toast />
            {{ $slot }}
            </div>
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
