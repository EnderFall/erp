@props(['variant' => 'muted'])
@php
$variants = [
    'muted' => 'bg-gray-100 text-gray-700 border border-gray-200',
    'success' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
    'warning' => 'bg-amber-100 text-amber-800 border border-amber-200',
    'danger' => 'bg-rose-100 text-rose-800 border border-rose-200',
    'primary' => 'bg-indigo-100 text-indigo-800 border border-indigo-200',
];
$class = $variants[$variant] ?? $variants['muted'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold $class"]) }}>
    {{ $slot }}
</span>
