@props(['href', 'active' => false, 'icon' => null])
<a href="{{ $href }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium transition {{ $active ? 'bg-indigo-100 text-indigo-800 ring-1 ring-indigo-300' : 'text-gray-700 hover:bg-gray-100 hover:text-indigo-700' }}">
    @if($icon)
        <x-icon :name="$icon" class="h-4 w-4" />
    @endif
    <span>{{ $slot }}</span>
</a>
