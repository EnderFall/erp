@props(['label', 'value', 'icon' => null])
<div class="rounded-2xl border border-theme bg-white px-4 py-5 shadow-sm">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs uppercase tracking-[0.18em] text-gray-500">{{ $label }}</div>
            <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $value }}</div>
        </div>
        @if($icon)
            <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-3 text-indigo-700">
                <x-icon :name="$icon" class="h-6 w-6" />
            </div>
        @endif
    </div>
</div>
