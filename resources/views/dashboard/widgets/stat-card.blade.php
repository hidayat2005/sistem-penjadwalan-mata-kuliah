@props(['title' => '', 'value' => '', 'subtitle' => '', 'color' => 'blue', 'icon' => ''])

@php
    $colorClasses = match($color) {
        'blue' => 'border-l-4 border-institute-blue',
        'green' => 'border-l-4 border-emerald',
        'red' => 'border-l-4 border-terracotta',
        'orange' => 'border-l-4 border-cendekia-gold',
        'purple' => 'border-l-4 border-ink-navy',
        'gray' => 'border-l-4 border-slate',
        default => 'border-l-4 border-institute-blue',
    };
@endphp

<div class="bg-paper rounded-lg border border-line p-5 {{ $colorClasses }} hover:shadow-md transition-shadow">
    <div class="flex justify-between items-start">
        <div>
            <div class="text-xs text-slate-light font-bold uppercase tracking-wider">{{ $title }}</div>
            <div class="text-2xl font-serif font-bold text-ink-navy mt-1">{{ $value }}</div>
            <div class="text-[11px] text-slate-light mt-1">{{ $subtitle }}</div>
        </div>
        <div class="text-2xl">{{ $icon }}</div>
    </div>
</div>