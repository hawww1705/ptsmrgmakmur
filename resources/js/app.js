import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';

Alpine.plugin(intersect);

/**
 * Sticky navbar: transparan di atas hero, berubah solid saat scroll.
 * Termasuk kontrol menu mobile fullscreen yang aksesibel.
 */
Alpine.data('siteNavbar', (solidByDefault = false) => ({
    scrolled: solidByDefault,
    mobileOpen: false,

    init() {
        const updateScroll = () => {
            this.scrolled = solidByDefault || window.scrollY > 36;
        };
        updateScroll();
        window.addEventListener('scroll', updateScroll, { passive: true });
    },

    toggleMobile() {
        this.mobileOpen = !this.mobileOpen;
        document.body.style.overflow = this.mobileOpen ? 'hidden' : '';
    },

    closeMobile() {
        this.mobileOpen = false;
        document.body.style.overflow = '';
    },
}));

/**
 * Animasi count-up angka statistik saat terlihat di viewport.
 * Jika nilainya berupa placeholder non-numerik seperti "[ISI]", tetap tampil bersih tanpa NaN.
 */
Alpine.data('statCounter', (rawValue, suffix = '') => ({
    display: typeof rawValue === 'number' ? '0' + suffix : String(rawValue),
    started: false,

    start() {
        if (this.started) return;
        this.started = true;

        if (typeof rawValue !== 'number' || Number.isNaN(rawValue)) {
            this.display = String(rawValue);
            return;
        }

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reducedMotion) {
            this.display = rawValue.toLocaleString('id-ID') + suffix;
            return;
        }

        const duration = 1200;
        const startTime = performance.now();

        const step = (now) => {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(rawValue * eased);
            this.display = current.toLocaleString('id-ID') + suffix;

            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        requestAnimationFrame(step);
    },
}));

/**
 * Filter katalog produk tanpa reload halaman (support query ?kategori=...).
 */
Alpine.data('productCatalog', (initialCategory = 'semua') => ({
    activeCategory: initialCategory || 'semua',

    init() {
        const params = new URLSearchParams(window.location.search);
        const q = params.get('kategori');
        if (q) {
            this.activeCategory = q;
        }
    },

    setCategory(slug) {
        this.activeCategory = slug;
        const url = new URL(window.location.href);
        if (slug === 'semua') {
            url.searchParams.delete('kategori');
        } else {
            url.searchParams.set('kategori', slug);
        }
        window.history.replaceState({}, '', url.toString());
    },

    matches(productCategory) {
        return this.activeCategory === 'semua' || this.activeCategory === productCategory;
    },
}));

/**
 * Form penawaran B2B murni sisi klien (TANPA kirim ke server).
 * Menyusun pesan otomatis untuk WhatsApp (wa.me) atau alternatif Email (mailto:).
 */
Alpine.data('inquiryForm', (config) => ({
    form: {
        nama: '',
        perusahaan: '',
        telepon: '',
        produk: config.defaultProduct || '',
        jumlah: '',
        kota: '',
        pesan: '',
    },
    errors: {},
    submittedChannel: null,
    generatedUrl: '',
    generatedMessage: '',
    whatsappNumber: config.whatsappNumber || '[ISI]',
    emailAddress: config.emailAddress || '[ISI]',
    companyName: config.companyName || 'PT SEMARANG MAKMUR',

    isPlaceholder(val) {
        return !val || String(val).includes('[ISI]');
    },

    validate() {
        const e = {};

        if (!this.form.nama.trim() || this.form.nama.trim().length < 2) {
            e.nama = 'Nama lengkap wajib diisi minimal 2 karakter.';
        }

        const phoneClean = this.form.telepon.replace(/[\s\-()]/g, '');
        if (!phoneClean) {
            e.telepon = 'Nomor telepon atau WhatsApp wajib diisi.';
        } else if (!/^\+?[0-9]{8,15}$/.test(phoneClean)) {
            e.telepon = 'Masukkan nomor telepon yang valid (8–15 digit angka).';
        }

        if (!this.form.produk.trim()) {
            e.produk = 'Pilih jenis produk yang Anda minati.';
        }

        if (!this.form.jumlah.trim()) {
            e.jumlah = 'Tuliskan perkiraan jumlah kebutuhan (contoh: 200 lembar / 5 roll).';
        }

        if (!this.form.kota.trim()) {
            e.kota = 'Kota tujuan pengiriman wajib diisi.';
        }

        this.errors = e;
        return Object.keys(e).length === 0;
    },

    buildMessageText() {
        const lines = [
            `Halo ${this.companyName}, saya ingin meminta penawaran harga produk seng.`,
            '',
            `Nama: ${this.form.nama.trim()}`,
            `Perusahaan / Toko: ${this.form.perusahaan.trim() || '-'}`,
            `Telepon / WA: ${this.form.telepon.trim()}`,
            `Produk Diminati: ${this.form.produk.trim()}`,
            `Jumlah Kebutuhan: ${this.form.jumlah.trim()}`,
            `Kota Tujuan: ${this.form.kota.trim()}`,
            `Catatan Tambahan: ${this.form.pesan.trim() || '-'}`,
            '',
            'Mohon informasi ketersediaan stok, spesifikasi, dan penawaran harganya. Terima kasih.',
        ];
        return lines.join('\n');
    },

    submitWhatsApp() {
        if (!this.validate()) {
            this.focusFirstError();
            return;
        }

        const message = this.buildMessageText();
        const waDigits = this.isPlaceholder(this.whatsappNumber)
            ? '[NOMOR_WA]'
            : String(this.whatsappNumber).replace(/[^0-9]/g, '');
        const url = `https://wa.me/${waDigits}?text=${encodeURIComponent(message)}`;

        this.generatedMessage = message;
        this.generatedUrl = url;
        this.submittedChannel = 'whatsapp';

        window.open(url, '_blank', 'noopener,noreferrer');
    },

    submitEmail() {
        if (!this.validate()) {
            this.focusFirstError();
            return;
        }

        const message = this.buildMessageText();
        const subject = `Permintaan Penawaran ${this.form.produk.trim()} - ${this.form.perusahaan.trim() || this.form.nama.trim()}`;
        const recipient = this.isPlaceholder(this.emailAddress) ? '' : this.emailAddress.trim();
        const url = `mailto:${recipient}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(message)}`;

        this.generatedMessage = message;
        this.generatedUrl = url;
        this.submittedChannel = 'email';

        window.location.href = url;
    },

    focusFirstError() {
        this.$nextTick(() => {
            const firstKey = Object.keys(this.errors)[0];
            if (firstKey) {
                const el = this.$root.querySelector(`[name="${firstKey}"]`);
                if (el) el.focus();
            }
        });
    },
}));

window.Alpine = Alpine;
Alpine.start();

// Inisialisasi animasi reveal-on-scroll ringan menggunakan IntersectionObserver
document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
});
