@props([
    'eyebrow' => '',
    'title' => '',
    'subtitle' => null,
    'breadcrumbs' => [],
])

<section class="relative overflow-hidden border-b border-white/10 bg-industrial-charcoal pb-14 pt-32 text-white sm:pb-16 sm:pt-36">
    <div class="pointer-events-none absolute inset-y-0 right-0 w-1/2 bg-gradient-to-l from-steel-600/20 to-transparent" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if(count($breadcrumbs))
            <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-industrial-zinc/75" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-ambercta-400">Beranda</a>
                @foreach($breadcrumbs as $crumb)
                    <span class="text-white/30" aria-hidden="true">/</span>
                    @if(! empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="transition hover:text-ambercta-400">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-white" aria-current="page">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        @if($eyebrow)
            <p class="eyebrow-label text-ambercta-500">
                <span class="inline-block h-0.5 w-7 bg-ambercta-500" aria-hidden="true"></span>
                <span>{{ $eyebrow }}</span>
            </p>
        @endif

        <h1 class="mt-3 max-w-4xl font-display text-4xl font-extrabold uppercase leading-[1.04] tracking-tight text-white sm:text-5xl lg:text-6xl">
            {{ $title }}
        </h1>

        @if($subtitle)
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-industrial-zinc/85 sm:text-lg">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
