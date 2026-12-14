@php
    $waUrl = \App\Support\Site::whatsappUrl();
    $phoneHref = \App\Support\Site::phoneHref();
    $phoneDisplay = config('site.contact.phone_display');
@endphp

<div class="fixed bottom-4 right-4 z-40 flex flex-col items-end gap-2.5 sm:bottom-6 sm:right-6" aria-label="Kontak Cepat">
    {{-- Tombol Telepon Floating --}}
    <a
        href="{{ $phoneHref }}"
        class="group inline-flex h-12 items-center gap-2 rounded-full border border-white/20 bg-steel-600 px-3.5 text-white shadow-lg transition-all duration-200 hover:bg-steel-700 hover:shadow-xl focus-visible:ring-2 focus-visible:ring-ambercta-500 sm:px-4"
        aria-label="Telepon PT SEMARANG MAKMUR di {{ $phoneDisplay }}"
        title="Telepon {{ $phoneDisplay }}"
    >
        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
        </svg>
        <span class="hidden text-xs font-semibold uppercase tracking-wider sm:inline">Telepon</span>
    </a>

    {{-- Tombol WhatsApp Floating --}}
    <a
        href="{{ $waUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        class="group inline-flex h-12 items-center gap-2 rounded-full border border-industrial-charcoal/15 bg-ambercta-500 px-4 text-industrial-charcoal shadow-lg transition-all duration-200 hover:bg-ambercta-400 hover:shadow-xl focus-visible:ring-2 focus-visible:ring-industrial-charcoal sm:px-5"
        aria-label="Chat WhatsApp PT SEMARANG MAKMUR"
        title="Minta Penawaran via WhatsApp"
    >
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.461 3.477 1.336 4.992L2 22l5.18-1.359a9.923 9.923 0 0 0 4.852 1.266h.004c5.512 0 9.965-4.453 9.965-9.969A9.914 9.914 0 0 0 19.08 4.89 9.903 9.903 0 0 0 12.031 2Zm5.82 14.133c-.246.691-1.434 1.324-1.977 1.406-.504.078-1.145.109-1.848-.113-.426-.137-.973-.316-1.676-.621-2.949-1.273-4.875-4.254-5.023-4.453-.145-.199-1.199-1.594-1.199-3.043 0-1.445.758-2.156 1.027-2.449.27-.297.59-.371.785-.371.195 0 .391.004.563.012.18.008.422-.07.66.504.246.594.836 2.043.91 2.191.074.148.121.32.023.516-.098.199-.148.32-.293.492-.148.172-.309.383-.441.516-.148.148-.301.309-.129.605.172.297.762 1.258 1.637 2.039 1.125 1.004 2.074 1.316 2.367 1.465.297.148.469.125.641-.074.172-.199.738-.859.934-1.156.199-.297.395-.246.664-.148.27.098 1.719.812 2.012.957.297.148.492.223.566.344.074.125.074.715-.172 1.406Z" />
        </svg>
        <span class="text-xs font-bold uppercase tracking-wider">WhatsApp</span>
    </a>
</div>
