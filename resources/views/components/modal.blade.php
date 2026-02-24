@props(['title' => null])
<div x-data="{ open: false }" @keydown.escape.window="open=false" class="relative">
    <span @click="open=true">{{ $trigger ?? '' }}</span>
    <div x-cloak x-show="open" class="fixed inset-0 z-40 flex items-center justify-center bg-indigo-950/20 p-4">
        <div @click.away="open=false" class="w-full max-w-lg overflow-hidden rounded-2xl border border-theme bg-white shadow-lg">
            @if($title)
                <div class="border-b border-theme bg-indigo-50 px-6 py-4">
                    <h3 class="text-lg font-semibold text-indigo-900">{{ $title }}</h3>
                </div>
            @endif
            <div class="space-y-4 px-6 py-5">
                {{ $slot }}
                <div class="mt-4 flex justify-end gap-2">
                    <x-button variant="ghost" @click="open=false">Cancel</x-button>
                    {{ $actions ?? '' }}
                </div>
            </div>
        </div>
    </div>
</div>
