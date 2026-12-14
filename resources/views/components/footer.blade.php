@php
    $company = config('site.company');
    $contact = config('site.contact');
    $categories = config('site.product_categories', []);
    $socials = $contact['social'] ?? [];
@endphp

<footer class="border-t border-white/10 bg-industrial-charcoal text-industrial-zinc">
    <div>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
                {{-- Kolom 1: Identitas --}}
                <div class="lg:col-span-4">
                    <a href="{{ route('home') }}" aria-label="{{ $company['name'] }}">
                        <x-logo variant="light" />
                    </a>
                    <p class="mt-5 text-sm leading-relaxed text-industrial-zinc/85">
                        {{ $company['tagline'] }}. {{ $company['founded_label'] }} dari pabrik kami di Semarang Barat untuk mendukung kebutuhan toko bangunan, kontraktor, dan distributor.
                    </p>
                    <div class="mt-5 inline-flex items-center gap-2 rounded-sm border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold uppercase tracking-widest text-ambercta-500">
                        <span class="h-1.5 w-1.5 rounded-full bg-ambercta-500" aria-hidden="true"></span>
                        <span>{{ \App\Support\Site::experienceYears() }}+ Tahun Pengalaman</span>
                    </div>
                </div>

                {{-- Kolom 2: Navigasi --}}
                <div class="lg:col-span-2">
                    <h2 class="font-display text-lg font-bold uppercase tracking-wider text-white">Navigasi</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="transition hover:text-ambercta-400">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="transition hover:text-ambercta-400">Tentang Kami</a></li>
                        <li><a href="{{ route('products.index') }}" class="transition hover:text-ambercta-400">Katalog Produk</a></li>
                        <li><a href="{{ route('services') }}" class="transition hover:text-ambercta-400">Layanan</a></li>
                        <li><a href="{{ route('articles.index') }}" class="transition hover:text-ambercta-400">Artikel</a></li>
                        <li><a href="{{ route('contact') }}" class="transition hover:text-ambercta-400">Kontak & Penawaran</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Produk Utama --}}
                <div class="lg:col-span-2">
                    <h2 class="font-display text-lg font-bold uppercase tracking-wider text-white">Produk Utama</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('products.index', ['kategori' => $cat['slug']]) }}" class="transition hover:text-ambercta-400">
                                    {{ $cat['name'] }}
                                </a>
                            </li>
                        @endforeach
                        <li class="pt-2">
                            <a href="{{ route('sitemap') }}" class="text-xs text-industrial-zinc/70 underline-offset-4 transition hover:text-white hover:underline">
                                Sitemap XML
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Kolom 4: Kontak, Jam Kerja & Media Sosial --}}
                <div class="lg:col-span-4">
                    <h2 class="font-display text-lg font-bold uppercase tracking-wider text-white">Kantor & Pabrik</h2>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li class="flex items-start gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-ambercta-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <span class="leading-relaxed text-industrial-zinc/90">{{ $company['address']['full'] }}</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="h-5 w-5 shrink-0 text-ambercta-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            <a href="{{ \App\Support\Site::phoneHref() }}" class="font-medium text-white transition hover:text-ambercta-400">
                                {{ $contact['phone_display'] }}
                            </a>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="h-5 w-5 shrink-0 text-ambercta-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            <span>
                                Email:
                                @if(\App\Support\Site::isPlaceholder($contact['email']))
                                    <span class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-xs text-ambercta-400">{{ $contact['email'] }}</span>
                                @else
                                    <a href="mailto:{{ $contact['email'] }}" class="text-white transition hover:text-ambercta-400">{{ $contact['email'] }}</a>
                                @endif
                            </span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-ambercta-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <div class="text-industrial-zinc/90">
                                <p>{{ $company['working_hours']['weekdays'] }}</p>
                                <p class="text-industrial-zinc/70">{{ $company['working_hours']['weekend'] }}</p>
                            </div>
                        </li>
                    </ul>

                    {{-- Media Sosial [ISI] --}}
                    <div class="mt-6 border-t border-white/10 pt-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-industrial-zinc/70">Media Sosial</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2.5">
                            @foreach(['instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'] as $key => $label)
                                @php $socialUrl = $socials[$key] ?? '[ISI]'; @endphp
                                @if(\App\Support\Site::isPlaceholder($socialUrl))
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-sm border border-white/15 bg-white/5 px-2.5 py-1.5 text-xs text-industrial-zinc/70"
                                        title="TODO: Isi tautan {{ $label }} di config/site.php"
                                    >
                                        <span>{{ $label }}</span>
                                        <span class="font-mono text-[10px] text-ambercta-400">[ISI]</span>
                                    </span>
                                @else
                                    <a
                                        href="{{ $socialUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center rounded-sm border border-white/20 bg-white/5 px-3 py-1.5 text-xs font-medium text-white transition hover:border-ambercta-500 hover:text-ambercta-400"
                                    >
                                        {{ $label }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bar Bawah --}}
    <div class="border-t border-white/10 bg-[#0E1114]">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-5 text-xs text-industrial-zinc/70 sm:flex-row sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} {{ $company['name'] }}. Seluruh hak cipta dilindungi.</p>
            <p>{{ $company['tagline'] }} — {{ $company['founded_label'] }}</p>
        </div>
    </div>
</footer>
