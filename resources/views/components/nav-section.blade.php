@props(['label'])
<div class="space-y-1">
    <div class="px-3 pt-3 text-xs uppercase tracking-[0.18em] text-gray-500">{{ $label }}</div>
    <div class="space-y-1">
        {{ $slot }}
    </div>
</div>
