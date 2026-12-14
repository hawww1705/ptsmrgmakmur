<x-layouts.app
    title="Halaman Tidak Ditemukan (404)"
    description="Halaman yang Anda cari tidak ditemukan di situs PT SEMARANG MAKMUR."
    :solid-header="true"
>
    <section class="flex min-h-[70vh] items-center bg-industrial-bg pb-20 pt-36">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
            <p class="eyebrow-label justify-center text-steel-600">
                <span class="inline-block h-0.5 w-6 bg-ambercta-500" aria-hidden="true"></span>
                <span>Kesalahan 404</span>
            </p>
            <h1 class="mt-3 font-display text-5xl font-extrabold uppercase text-industrial-charcoal sm:text-6xl">
                Halaman Tidak Ditemukan
            </h1>
            <p class="mt-4 text-base text-industrial-muted">
                Maaf, halaman atau produk yang Anda tuju tidak tersedia. Silakan kembali ke beranda atau telusuri katalog produk seng kami.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="btn-steel">Kembali ke Beranda</a>
                <a href="{{ route('products.index') }}" class="btn-amber">Lihat Katalog Produk</a>
            </div>
        </div>
    </section>
</x-layouts.app>
