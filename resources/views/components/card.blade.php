@props(['title' => null, 'actions' => null])
<div class="rounded-2xl border border-theme bg-white shadow-sm">
    @if($title || $actions)
        <div class="flex items-center justify-between border-b border-theme px-5 py-4">
            <h2 class="text-sm font-semibold text-gray-900">{{ $title }}</h2>
            {{ $actions }}
        </div>
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</div>
