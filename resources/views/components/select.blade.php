@props(['label' => null, 'error' => null])
<div class="space-y-1">
    @if($label)
        <label class="text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif
    <select {{ $attributes->merge(['class' => 'block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-300']) }}>
        {{ $slot }}
    </select>
    @if($error)
        <p class="text-xs text-rose-500">{{ $error }}</p>
    @endif
</div>
