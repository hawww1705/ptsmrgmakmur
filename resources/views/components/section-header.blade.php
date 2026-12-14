@props([
    'eyebrow' => '',
    'title' => '',
    'subtitle' => null,
    'align' => 'left', // 'left' | 'center'
    'theme' => 'light', // 'light' | 'dark'
    'headingTag' => 'h2',
])

@php
    $isCenter = $align === 'center';
    $isDark = $theme === 'dark';
@endphp

<div {{ $attributes->merge(['class' => $isCenter ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl']) }}>
    @if($eyebrow)
        <p @class([
            'eyebrow-label',
            'justify-center' => $isCenter,
            'text-ambercta-500' => $isDark,
            'text-steel-600' => ! $isDark,
        ])>
            <span @class([
                'inline-block h-0.5 w-7',
                'bg-ambercta-500' => $isDark,
                'bg-ambercta-500' => ! $isDark,
            ]) aria-hidden="true"></span>
            <span>{{ $eyebrow }}</span>
        </p>
    @endif

    <{{ $headingTag }} @class([
        'mt-3 font-display text-3xl font-extrabold uppercase leading-[1.08] tracking-tight sm:text-4xl lg:text-[2.75rem]',
        'text-white' => $isDark,
        'text-industrial-charcoal' => ! $isDark,
    ])>
        {{ $title }}
    </{{ $headingTag }}>

    @if($subtitle)
        <p @class([
            'mt-4 text-base leading-relaxed',
            'text-industrial-zinc/85' => $isDark,
            'text-industrial-muted' => ! $isDark,
        ])>
            {{ $subtitle }}
        </p>
    @endif
</div>
