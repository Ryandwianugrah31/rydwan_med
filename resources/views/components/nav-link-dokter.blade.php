@props(['active', 'icon'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-2 px-4 py-2 rounded-full text-sm font-bold bg-slate-800 text-white shadow-lg shadow-slate-300 transform scale-100 transition-all duration-300'
            : 'flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium text-slate-500 hover:text-teal-600 hover:bg-teal-50 transition-all duration-300';

$iconClass = ($active ?? false) ? 'text-teal-300' : 'text-slate-400 group-hover:text-teal-500';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if(isset($icon))
        <i class="{{ $icon }} {{ $iconClass }} text-xs"></i>
    @endif
    {{ $slot }}
</a>