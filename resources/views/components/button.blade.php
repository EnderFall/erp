@props(['variant' => 'primary', 'type' => 'button'])
@php
$variants = [
    'primary' => 'bg-indigo-600 text-white hover:bg-indigo-800 focus-visible:ring-2 focus-visible:ring-indigo-300',
    'success' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus-visible:ring-emerald-500',
    'ghost' => 'border border-indigo-300 bg-white text-indigo-700 hover:bg-indigo-50 focus-visible:ring-2 focus-visible:ring-indigo-300',
    'danger' => 'bg-rose-600 text-white hover:bg-rose-700 focus-visible:ring-2 focus-visible:ring-rose-200',
    'warning' => 'bg-amber-500 text-white hover:bg-amber-600 focus-visible:ring-amber-500',
];
$class = $variants[$variant] ?? $variants['primary'];
@endphp
<button type="{{ $type }}" {{ $attributes->merge(['class' => "inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold shadow-sm transition focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-60 $class"]) }}>
    {{ $slot }}
</button>
