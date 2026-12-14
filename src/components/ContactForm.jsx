import { useEffect, useRef, useState } from 'react';
import { Mail } from 'lucide-react';
import { siteData } from '../data/site';
import { buildMailtoUrl, buildWhatsappUrl, isPlaceholder } from '../utils/site';
import WhatsappIcon from './WhatsappIcon';

export default function ContactForm({ defaultProduct = '' }) {
  const formRef = useRef(null);
  const [form, setForm] = useState({
    nama: '',
    perusahaan: '',
    telepon: '',
    produk: defaultProduct,
    jumlah: '',
    kota: '',
    pesan: '',
  });
  const [errors, setErrors] = useState({});
  const [submission, setSubmission] = useState(null);

  useEffect(() => {
    if (defaultProduct) {
      setForm((prev) => ({ ...prev, produk: defaultProduct }));
    }
  }, [defaultProduct]);

  const productOptions = [...new Set(siteData.products.map((p) => p.name))];
  const waIsPlaceholder = isPlaceholder(siteData.contact.whatsappNumber);
  const emailIsPlaceholder = isPlaceholder(siteData.contact.email);

  const handleChange = (field) => (e) => {
    const value = e.target.value;
    setForm((prev) => ({ ...prev, [field]: value }));
    setErrors((prev) => {
      if (!prev[field]) return prev;
      const next = { ...prev };
      delete next[field];
      return next;
    });
  };

  const validate = () => {
    const nextErrors = {};

    if (!form.nama.trim() || form.nama.trim().length < 2) {
      nextErrors.nama = 'Nama lengkap wajib diisi minimal 2 karakter.';
    }

    const phoneClean = form.telepon.replace(/[\s\-()]/g, '');
    if (!phoneClean) {
      nextErrors.telepon = 'Nomor telepon atau WhatsApp wajib diisi.';
    } else if (!/^\+?[0-9]{8,15}$/.test(phoneClean)) {
      nextErrors.telepon = 'Masukkan nomor telepon yang valid (8–15 digit angka).';
    }

    if (!form.produk.trim()) {
      nextErrors.produk = 'Pilih jenis produk yang Anda minati.';
    }

    if (!form.jumlah.trim()) {
      nextErrors.jumlah = 'Tuliskan perkiraan jumlah kebutuhan (contoh: 200 lembar / 5 roll).';
    }

    if (!form.kota.trim()) {
      nextErrors.kota = 'Kota tujuan pengiriman wajib diisi.';
    }

    setErrors(nextErrors);

    const firstKey = Object.keys(nextErrors)[0];
    if (firstKey && formRef.current) {
      const el = formRef.current.querySelector(`[name="${firstKey}"]`);
      if (el) el.focus();
    }

    return Object.keys(nextErrors).length === 0;
  };

  const buildMessageText = () =>
    [
      `Halo ${siteData.company.name}, saya ingin meminta penawaran harga produk seng.`,
      '',
      `Nama: ${form.nama.trim()}`,
      `Perusahaan / Toko: ${form.perusahaan.trim() || '-'}`,
      `Telepon / WA: ${form.telepon.trim()}`,
      `Produk Diminati: ${form.produk.trim()}`,
      `Jumlah Kebutuhan: ${form.jumlah.trim()}`,
      `Kota Tujuan: ${form.kota.trim()}`,
      `Catatan Tambahan: ${form.pesan.trim() || '-'}`,
      '',
      'Mohon informasi ketersediaan stok, spesifikasi, dan penawaran harganya. Terima kasih.',
    ].join('\n');

  const handleSubmitWhatsApp = (e) => {
    e.preventDefault();
    if (!validate()) return;

    const message = buildMessageText();
    const url = buildWhatsappUrl(message);
    setSubmission({ channel: 'whatsapp', url, message });
    window.open(url, '_blank', 'noopener,noreferrer');
  };

  const handleSubmitEmail = () => {
    if (!validate()) return;

    const message = buildMessageText();
    const subject = `Permintaan Penawaran ${form.produk.trim()} - ${
      form.perusahaan.trim() || form.nama.trim()
    }`;
    const url = buildMailtoUrl(subject, message);
    setSubmission({ channel: 'email', url, message });
    window.location.href = url;
  };

  return (
    <div className="industrial-card p-6 sm:p-8">
      <div className="border-b border-industrial-zinc/80 pb-5">
        <p className="eyebrow-label text-steel-600">
          <span className="inline-block h-0.5 w-6 bg-ambercta-500" aria-hidden="true" />
          <span>Formulir Permintaan Penawaran</span>
        </p>
        <h2 className="mt-2 font-display text-3xl font-extrabold uppercase text-industrial-charcoal">
          Minta Penawaran Harga Pabrik
        </h2>
        <p className="mt-2 text-sm text-industrial-muted">
          Isi rincian kebutuhan Anda di bawah ini. Formulir akan langsung menyusun pesan
          terstruktur ke WhatsApp atau Email tanpa menyimpan data di server.
        </p>
      </div>

      <form ref={formRef} onSubmit={handleSubmitWhatsApp} noValidate className="mt-6 space-y-5">
        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
          {/* Nama */}
          <div>
            <label
              htmlFor="field-nama"
              className="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal"
            >
              Nama Lengkap{' '}
              <span className="text-red-600" aria-hidden="true">
                *
              </span>
            </label>
            <input
              id="field-nama"
              name="nama"
              type="text"
              required
              autoComplete="name"
              value={form.nama}
              onChange={handleChange('nama')}
              aria-invalid={errors.nama ? 'true' : 'false'}
              placeholder="Contoh: Budi Santoso"
              className={`mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none ${
                errors.nama ? 'border-red-600' : 'border-industrial-zinc'
              }`}
            />
            {errors.nama && (
              <p role="alert" className="mt-1.5 text-xs font-medium text-red-700">
                {errors.nama}
              </p>
            )}
          </div>

          {/* Perusahaan */}
          <div>
            <label
              htmlFor="field-perusahaan"
              className="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal"
            >
              Perusahaan / Toko Bangunan
            </label>
            <input
              id="field-perusahaan"
              name="perusahaan"
              type="text"
              autoComplete="organization"
              value={form.perusahaan}
              onChange={handleChange('perusahaan')}
              placeholder="Contoh: TB Sumber Jaya / PT Konstruksi..."
              className="mt-1.5 w-full rounded-sm border border-industrial-zinc bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none"
            />
          </div>
        </div>

        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
          {/* Telepon */}
          <div>
            <label
              htmlFor="field-telepon"
              className="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal"
            >
              No. Telepon / WhatsApp{' '}
              <span className="text-red-600" aria-hidden="true">
                *
              </span>
            </label>
            <input
              id="field-telepon"
              name="telepon"
              type="tel"
              required
              autoComplete="tel"
              value={form.telepon}
              onChange={handleChange('telepon')}
              aria-invalid={errors.telepon ? 'true' : 'false'}
              placeholder="Contoh: 0812-3456-7890"
              className={`mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none ${
                errors.telepon ? 'border-red-600' : 'border-industrial-zinc'
              }`}
            />
            {errors.telepon && (
              <p role="alert" className="mt-1.5 text-xs font-medium text-red-700">
                {errors.telepon}
              </p>
            )}
          </div>

          {/* Produk Diminati */}
          <div>
            <label
              htmlFor="field-produk"
              className="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal"
            >
              Produk Diminati{' '}
              <span className="text-red-600" aria-hidden="true">
                *
              </span>
            </label>
            <select
              id="field-produk"
              name="produk"
              required
              value={form.produk}
              onChange={handleChange('produk')}
              aria-invalid={errors.produk ? 'true' : 'false'}
              className={`mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal focus:border-steel-600 focus:bg-white focus:outline-none ${
                errors.produk ? 'border-red-600' : 'border-industrial-zinc'
              }`}
            >
              <option value="">-- Pilih Produk --</option>
              {productOptions.map((opt) => (
                <option key={opt} value={opt}>
                  {opt}
                </option>
              ))}
              <option value="Campuran (Plat, Gelombang & Gulungan)">
                Campuran (Plat, Gelombang &amp; Gulungan)
              </option>
              <option value="Konsultasi Kebutuhan Proyek">Konsultasi Kebutuhan Proyek</option>
            </select>
            {errors.produk && (
              <p role="alert" className="mt-1.5 text-xs font-medium text-red-700">
                {errors.produk}
              </p>
            )}
          </div>
        </div>

        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
          {/* Jumlah Kebutuhan */}
          <div>
            <label
              htmlFor="field-jumlah"
              className="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal"
            >
              Jumlah Kebutuhan{' '}
              <span className="text-red-600" aria-hidden="true">
                *
              </span>
            </label>
            <input
              id="field-jumlah"
              name="jumlah"
              type="text"
              required
              value={form.jumlah}
              onChange={handleChange('jumlah')}
              aria-invalid={errors.jumlah ? 'true' : 'false'}
              placeholder="Contoh: 250 lembar / 4 roll"
              className={`mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none ${
                errors.jumlah ? 'border-red-600' : 'border-industrial-zinc'
              }`}
            />
            {errors.jumlah && (
              <p role="alert" className="mt-1.5 text-xs font-medium text-red-700">
                {errors.jumlah}
              </p>
            )}
          </div>

          {/* Kota Tujuan */}
          <div>
            <label
              htmlFor="field-kota"
              className="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal"
            >
              Kota Tujuan Pengiriman{' '}
              <span className="text-red-600" aria-hidden="true">
                *
              </span>
            </label>
            <input
              id="field-kota"
              name="kota"
              type="text"
              required
              autoComplete="address-level2"
              value={form.kota}
              onChange={handleChange('kota')}
              aria-invalid={errors.kota ? 'true' : 'false'}
              placeholder="Contoh: Semarang / Kudus / Solo / Ambil di Pabrik"
              className={`mt-1.5 w-full rounded-sm border bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none ${
                errors.kota ? 'border-red-600' : 'border-industrial-zinc'
              }`}
            />
            {errors.kota && (
              <p role="alert" className="mt-1.5 text-xs font-medium text-red-700">
                {errors.kota}
              </p>
            )}
          </div>
        </div>

        {/* Pesan Tambahan */}
        <div>
          <label
            htmlFor="field-pesan"
            className="block text-xs font-semibold uppercase tracking-wider text-industrial-charcoal"
          >
            Pesan / Spesifikasi Tambahan
          </label>
          <textarea
            id="field-pesan"
            name="pesan"
            rows={4}
            value={form.pesan}
            onChange={handleChange('pesan')}
            placeholder="Tuliskan perkiraan ketebalan, panjang, jadwal pengiriman, atau pertanyaan lain (opsional)..."
            className="mt-1.5 w-full rounded-sm border border-industrial-zinc bg-industrial-bg/40 px-3.5 py-2.5 text-sm text-industrial-charcoal placeholder:text-industrial-muted/60 focus:border-steel-600 focus:bg-white focus:outline-none"
          />
        </div>

        <div className="flex flex-col gap-3 pt-2 sm:flex-row">
          <button type="submit" className="btn-amber flex-1">
            <WhatsappIcon className="h-5 w-5" />
            <span>Kirim via WhatsApp</span>
          </button>

          <button type="button" onClick={handleSubmitEmail} className="btn-outline-steel flex-1">
            <Mail className="h-5 w-5" aria-hidden="true" />
            <span>Kirim via Email</span>
          </button>
        </div>

        {submission && (
          <div
            role="status"
            className="mt-4 rounded-sm border border-steel-600/30 bg-steel-50 p-4 text-sm text-industrial-charcoal"
          >
            <p className="font-semibold text-steel-700">
              {submission.channel === 'whatsapp'
                ? 'Pesan WhatsApp telah disusun dan dibuka di tab baru.'
                : 'Aplikasi email Anda dibuka dengan isi pesan yang telah disusun.'}
            </p>
            <p className="mt-1 text-xs text-industrial-muted">
              Jika jendela belum terbuka otomatis, gunakan tautan langsung berikut:{' '}
              <a
                href={submission.url}
                target="_blank"
                rel="noopener noreferrer"
                className="font-semibold text-steel-600 underline hover:text-steel-800"
              >
                Buka Tautan Pesan
              </a>
            </p>
            <pre className="mt-3 max-h-44 overflow-auto whitespace-pre-wrap rounded-sm border border-industrial-zinc bg-white p-3 font-sans text-xs text-industrial-slate">
              {submission.message}
            </pre>
          </div>
        )}

        {(waIsPlaceholder || emailIsPlaceholder) && (
          <p className="rounded-sm border border-ambercta-500/40 bg-ambercta-500/10 px-3.5 py-2.5 text-xs text-industrial-slate">
            <strong className="font-semibold">Catatan Konfigurasi:</strong> Nomor WhatsApp / Email
            tujuan di <code className="font-mono">src/data/site.js</code> masih berisi placeholder{' '}
            <code className="font-mono">[ISI]</code>. Ganti di satu tempat sebelum dipublikasikan
            ke produksi.
          </p>
        )}
      </form>
    </div>
  );
}
