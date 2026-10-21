@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-gold-bright text-start text-base font-medium text-ink-navy bg-blue-soft focus:outline-none focus:text-ink-navy focus:bg-blue-soft focus:border-gold-bright transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate hover:text-ink-navy hover:bg-parchment hover:border-line focus:outline-none focus:text-ink-navy focus:bg-parchment focus:border-line transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>