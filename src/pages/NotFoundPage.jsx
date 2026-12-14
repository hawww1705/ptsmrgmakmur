import { Link } from 'react-router-dom';
import SeoHead from '../components/SeoHead';

export default function NotFoundPage() {
  return (
    <>
      <SeoHead
        title="Halaman Tidak Ditemukan (404)"
        description="Halaman yang Anda cari tidak ditemukan di situs PT SEMARANG MAKMUR."
      />
      <section className="flex min-h-[75vh] items-center bg-industrial-bg pb-20 pt-36">
        <div className="mx-auto max-w-2xl px-4 text-center sm:px-6">
          <p className="eyebrow-label justify-center text-steel-600">
            <span className="inline-block h-0.5 w-6 bg-ambercta-500" aria-hidden="true" />
            <span>Kesalahan 404</span>
          </p>
          <h1 className="mt-3 font-display text-5xl font-extrabold uppercase text-industrial-charcoal sm:text-6xl">
            Halaman Tidak Ditemukan
          </h1>
          <p className="mt-4 text-base text-industrial-muted">
            Maaf, halaman atau produk yang Anda tuju tidak tersedia. Silakan kembali ke beranda
            atau telusuri katalog produk seng kami.
          </p>
          <div className="mt-8 flex flex-wrap justify-center gap-3">
            <Link to="/" className="btn-steel">
              Kembali ke Beranda
            </Link>
            <Link to="/produk" className="btn-amber">
              Lihat Katalog Produk
            </Link>
          </div>
        </div>
      </section>
    </>
  );
}
