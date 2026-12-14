@props([
    'products' => [],
    'selectedProduct' => '',
])

@php
    $contact = config('site.contact');
    $companyName = config('site.company.name');
    $waIsPlaceholder = \App\Support\Site::isPlaceholder($contact['whatsapp_number'] ?? '[ISI]');
    $emailIsPlaceholder = \App\Support\Site::isPlaceholder($contact['email'] ?? '[ISI]');
    $productOptions = collect($products)->pluck('name')->unique()->values()->all();
@endphp

<div
    x-data="inquiryForm({
        defaultProduct: @js($selectedProduct),
        whatsappNumber: @js($contact['whatsapp_number'] ?? '[ISI]'),
        emailAddress: @js($contact['email'] ?? '[ISI]'),
        companyName: @js($companyName),
    })"
    class="industrial-card p-6 sm:p-8"
>
    <div class="border-b border-industrial-zinc/80 pb-5">
        <p class="eyebrow-label text-steel-600">
            <span class="inline-block h-0.5 w-6 bg-ambercta-500" aria-hidden="true"></span>
            <span>Formulir Permintaan Penawaran</span>
        </p>
        <h2 class="mt-2 font-display text-3xl font-extrabold uppercase text-industrial-charcoal">
            Minta Penawaran Harga Pabrik
        </h2>
        <p class="mt-2 text-sm text-industrial-muted">
            Isi rincian kebutuhan Anda di bawah ini. Formulir akan langsung menyusun pesan terstruktur ke WhatsApp atau Email tanpa menyimpan data di server.
        </p>
    </div>

    <form @submit.prevent="submitWhatsApp()" novalidate class="mt-6 space-y-5">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            {{-- Nama --}}
            <div>
                <label for="field-nama" class="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal">
                    Nama Lengkap <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <input
                    id="field-nama"
                    name="nama"
                    type="text"
                    required
                    autocomplete="name"
                    x-model="form.nama"
                    @input="delete errors.nama"
                    :aria-invalid="errors.nama ? 'true' : 'false'"
                    placeholder="Contoh: Budi Santoso"
                    class="mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none"
                    :class="errors.nama ? 'border-red-600' : 'border-industrial-zinc'"
                >
                <p x-show="errors.nama" x-text="errors.nama" role="alert" class="mt-1.5 text-xs font-medium text-red-700"></p>
            </div>

            {{-- Perusahaan / Toko --}}
            <div>
                <label for="field-perusahaan" class="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal">
                    Perusahaan / Toko Bangunan
                </label>
                <input
                    id="field-perusahaan"
                    name="perusahaan"
                    type="text"
                    autocomplete="organization"
                    x-model="form.perusahaan"
                    placeholder="Contoh: TB Sumber Jaya / PT Konstruksi..."
                    class="mt-1.5 w-full rounded-sm border border-industrial-zinc bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            {{-- Telepon / WA --}}
            <div>
                <label for="field-telepon" class="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal">
                    No. Telepon / WhatsApp <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <input
                    id="field-telepon"
                    name="telepon"
                    type="tel"
                    required
                    autocomplete="tel"
                    x-model="form.telepon"
                    @input="delete errors.telepon"
                    :aria-invalid="errors.telepon ? 'true' : 'false'"
                    placeholder="Contoh: 0812-3456-7890"
                    class="mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none"
                    :class="errors.telepon ? 'border-red-600' : 'border-industrial-zinc'"
                >
                <p x-show="errors.telepon" x-text="errors.telepon" role="alert" class="mt-1.5 text-xs font-medium text-red-700"></p>
            </div>

            {{-- Produk Diminati --}}
            <div>
                <label for="field-produk" class="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal">
                    Produk Diminati <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <select
                    id="field-produk"
                    name="produk"
                    required
                    x-model="form.produk"
                    @change="delete errors.produk"
                    :aria-invalid="errors.produk ? 'true' : 'false'"
                    class="mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal focus:border-steel-600 focus:bg-white focus:outline-none"
                    :class="errors.produk ? 'border-red-600' : 'border-industrial-zinc'"
                >
                    <option value="">-- Pilih Produk --</option>
                    @foreach($productOptions as $opt)
                        <option value="{{ $opt }}">{{ $opt }}</option>
                    @endforeach
                    <option value="Campuran (Plat, Gelombang & Gulungan)">Campuran (Plat, Gelombang &amp; Gulungan)</option>
                    <option value="Konsultasi Kebutuhan Proyek">Konsultasi Kebutuhan Proyek</option>
                </select>
                <p x-show="errors.produk" x-text="errors.produk" role="alert" class="mt-1.5 text-xs font-medium text-red-700"></p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            {{-- Jumlah Kebutuhan --}}
            <div>
                <label for="field-jumlah" class="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal">
                    Jumlah Kebutuhan <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <input
                    id="field-jumlah"
                    name="jumlah"
                    type="text"
                    required
                    x-model="form.jumlah"
                    @input="delete errors.jumlah"
                    :aria-invalid="errors.jumlah ? 'true' : 'false'"
                    placeholder="Contoh: 250 lembar / 4 roll"
                    class="mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none"
                    :class="errors.jumlah ? 'border-red-600' : 'border-industrial-zinc'"
                >
                <p x-show="errors.jumlah" x-text="errors.jumlah" role="alert" class="mt-1.5 text-xs font-medium text-red-700"></p>
            </div>

            {{-- Kota Tujuan --}}
            <div>
                <label for="field-kota" class="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal">
                    Kota Tujuan Pengiriman <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <input
                    id="field-kota"
                    name="kota"
                    type="text"
                    required
                    autocomplete="address-level2"
                    x-model="form.kota"
                    @input="delete errors.kota"
                    :aria-invalid="errors.kota ? 'true' : 'false'"
                    placeholder="Contoh: Semarang / Kudus / Solo / Ambil di Pabrik"
                    class="mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none"
                    :class="errors.kota ? 'border-red-600' : 'border-industrial-zinc'"
                >
                <p x-show="errors.kota" x-text="errors.kota" role="alert" class="mt-1.5 text-xs font-medium text-red-700"></p>
            </div>
        </div>

        {{-- Pesan Tambahan --}}
        <div>
            <label for="field-pesan" class="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal">
                Pesan / Spesifikasi Tambahan
            </label>
            <textarea
                id="field-pesan"
                name="pesan"
                rows="4"
                x-model="form.pesan"
                placeholder="Tuliskan perkiraan ketebalan, panjang, jadwal pengiriman, atau pertanyaan lain (opsional)..."
                class="mt-1.5 w-full rounded-sm border border-industrial-zinc bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none"
            ></textarea>
        </div>

        {{-- Tombol Aksi (WhatsApp & Alternatif Email) --}}
        <div class="flex flex-col gap-3 pt-2 sm:flex-row">
            <button type="submit" class="btn-amber flex-1">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.461 3.477 1.336 4.992L2 22l5.18-1.359a9.923 9.923 0 0 0 4.852 1.266h.004c5.512 0 9.965-4.453 9.965-9.969A9.914 9.914 0 0 0 19.08 4.89 9.903 9.903 0 0 0 12.031 2Zm5.82 14.133c-.246.691-1.434 1.324-1.977 1.406-.504.078-1.145.109-1.848-.113-.426-.137-.973-.316-1.676-.621-2.949-1.273-4.875-4.254-5.023-4.453-.145-.199-1.199-1.594-1.199-3.043 0-1.445.758-2.156 1.027-2.449.27-.297.59-.371.785-.371.195 0 .391.004.563.012.18.008.422-.07.66.504.246.594.836 2.043.91 2.191.074.148.121.32.023.516-.098.199-.148.32-.293.492-.148.172-.309.383-.441.516-.148.148-.301.309-.129.605.172.297.762 1.258 1.637 2.039 1.125 1.004 2.074 1.316 2.367 1.465.297.148.469.125.641-.074.172-.199.738-.859.934-1.156.199-.297.395-.246.664-.148.27.098 1.719.812 2.012.957.297.148.492.223.566.344.074.125.074.715-.172 1.406Z" />
                </svg>
                <span>Kirim via WhatsApp</span>
            </button>

            <button type="button" @click="submitEmail()" class="btn-outline-steel flex-1">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
                <span>Kirim via Email</span>
            </button>
        </div>

        {{-- Panel Status / Pratinjau Pesan Setelah Submit --}}
        <div
            x-show="submittedChannel"
            x-cloak
            role="status"
            class="mt-4 rounded-sm border border-steel-600/30 bg-steel-50 p-4 text-sm text-industrial-charcoal"
        >
            <p class="font-semibold text-steel-700">
                <span x-show="submittedChannel === 'whatsapp'">Pesan WhatsApp telah disusun dan dibuka di tab baru.</span>
                <span x-show="submittedChannel === 'email'">Aplikasi email Anda dibuka dengan isi pesan yang telah disusun.</span>
            </p>
            <p class="mt-1 text-xs text-industrial-muted">
                Jika jendela belum terbuka otomatis, gunakan tautan langsung berikut:
                <a :href="generatedUrl" target="_blank" rel="noopener noreferrer" class="font-semibold text-steel-600 underline hover:text-steel-800">
                    Buka Tautan Pesan
                </a>
            </p>
            <pre x-text="generatedMessage" class="mt-3 max-h-44 overflow-auto whitespace-pre-wrap rounded-sm border border-industrial-zinc bg-white p-3 font-sans text-xs text-industrial-slate"></pre>
        </div>

        @if($waIsPlaceholder || $emailIsPlaceholder)
            <p class="rounded-sm border border-ambercta-500/40 bg-ambercta-500/10 px-3.5 py-2.5 text-xs text-industrial-slate">
                <strong class="font-semibold">Catatan Konfigurasi:</strong>
                Nomor WhatsApp / Email tujuan di <code class="font-mono">config/site.php</code> masih berisi placeholder <code class="font-mono">[ISI]</code>. Ganti di satu tempat pada file konfigurasi tersebut sebelum dipublikasikan ke produksi.
            </p>
        @endif
    </form>
</div>
