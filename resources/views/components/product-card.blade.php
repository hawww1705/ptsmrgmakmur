@props([
    'product',
])

@php
    $detailUrl = route('products.show', $product['slug']);
    $waUrl = \App\Support\Site::productWhatsappUrl($product['name']);
    $previewSpecs = array_slice($product['specs'] ?? [], 0, 2, true);
@endphp

<article {{ $attributes->merge(['class' => 'group industrial-card flex h-full flex-col overflow-hidden hover:-translate-y-1 hover:border-steel-600/60 hover:shadow-industrial-hover']) }}>
    {{-- Foto Produk dengan Hover Zoom Halus --}}
    <a href="{{ $detailUrl }}" class="relative block aspect-[4/3] overflow-hidden bg-industrial-charcoal">
        <img
            src="{{ $product['image'] }}"
            alt="{{ $product['image_alt'] ?? $product['name'] }}"
            loading="lazy"
            class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-industrial-charcoal/65 via-transparent to-transparent" aria-hidden="true"></div>

        <div class="absolute left-3.5 top-3.5 flex flex-wrap items-center gap-2">
            <span class="rounded-sm bg-steel-600/95 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-widest text-white backdrop-blur-sm">
                {{ $product['category_name'] }}
            </span>
        </div>

        @if(! empty($product['badge']))
            <span class="absolute bottom-3 left-3.5 rounded-sm bg-industrial-charcoal/85 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-widest text-ambercta-500 backdrop-blur-sm">
                {{ $product['badge'] }}
            </span>
        @endif
    </a>

    {{-- Konten Kartu --}}
    <div class="flex flex-1 flex-col p-6">
        <h3 class="font-display text-2xl font-bold uppercase tracking-tight text-industrial-charcoal transition-colors group-hover:text-steel-600">
            <a href="{{ $detailUrl }}" class="focus-visible:outline-ambercta-500">
                {{ $product['name'] }}
            </a>
        </h3>

        <p class="mt-2.5 flex-1 text-sm leading-relaxed text-industrial-muted">
            {{ $product['summary'] }}
        </p>

        {{-- Ringkasan Spesifikasi Cepat --}}
        @if(count($previewSpecs))
            <dl class="mt-5 grid grid-cols-2 gap-3 border-y border-industrial-zinc/70 py-3 text-xs">
                @foreach($previewSpecs as $specLabel => $specVal)
                    <div>
                        <dt class="uppercase tracking-wider text-industrial-muted">{{ $specLabel }}</dt>
                        <dd class="mt-0.5 font-semibold text-industrial-charcoal">{{ $specVal }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif

        {{-- Aksi --}}
        <div class="mt-5 flex items-center gap-2.5">
            <a href="{{ $detailUrl }}" class="btn-steel flex-1 !px-4 !py-2.5 !text-xs">
                <span>Detail & Spesifikasi</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
            <a
                href="{{ $waUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-sm border border-industrial-zinc bg-industrial-bg text-steel-600 transition hover:border-ambercta-500 hover:bg-ambercta-500 hover:text-industrial-charcoal"
                title="Tanya {{ $product['name'] }} via WhatsApp"
                aria-label="Tanya {{ $product['name'] }} via WhatsApp"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.461 3.477 1.336 4.992L2 22l5.18-1.359a9.923 9.923 0 0 0 4.852 1.266h.004c5.512 0 9.965-4.453 9.965-9.969A9.914 9.914 0 0 0 19.08 4.89 9.903 9.903 0 0 0 12.031 2Zm5.82 14.133c-.246.691-1.434 1.324-1.977 1.406-.504.078-1.145.109-1.848-.113-.426-.137-.973-.316-1.676-.621-2.949-1.273-4.875-4.254-5.023-4.453-.145-.199-1.199-1.594-1.199-3.043 0-1.445.758-2.156 1.027-2.449.27-.297.59-.371.785-.371.195 0 .391.004.563.012.18.008.422-.07.66.504.246.594.836 2.043.91 2.191.074.148.121.32.023.516-.098.199-.148.32-.293.492-.148.172-.309.383-.441.516-.148.148-.301.309-.129.605.172.297.762 1.258 1.637 2.039 1.125 1.004 2.074 1.316 2.367 1.465.297.148.469.125.641-.074.172-.199.738-.859.934-1.156.199-.297.395-.246.664-.148.27.098 1.719.812 2.012.957.297.148.492.223.566.344.074.125.074.715-.172 1.406Z" />
                </svg>
            </a>
        </div>
    </div>
</article>
