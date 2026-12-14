import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { siteData } from '../data/site';
import CtaBanner from '../components/CtaBanner';
import PageHero from '../components/PageHero';
import Reveal from '../components/Reveal';
import SeoHead from '../components/SeoHead';

export default function ArticlesPage() {
  const { articles } = siteData;

  return (
    <>
      <SeoHead
        title="Artikel & Panduan Material Seng"
        description="Artikel edukatif seputar pemilihan ketebalan seng atap, perbedaan seng plat dan seng gelombang, serta tips perawatan atap seng dari PT SEMARANG MAKMUR."
      />

      <PageHero
        eyebrow="Pusat Pengetahuan Material"
        title="Artikel & Panduan Teknis"
        subtitle="Referensi praktis untuk toko bangunan, kontraktor, dan pemilik proyek dalam memilih serta merawat produk seng plat, gelombang, dan gulungan."
        breadcrumbs={[{ label: 'Artikel' }]}
      />

      <section className="bg-industrial-bg py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
            {articles.map((article) => (
              <Reveal key={article.slug}>
                <article className="group industrial-card flex h-full flex-col overflow-hidden hover:-translate-y-1 hover:border-steel-600/60 hover:shadow-industrial-hover">
                  <Link
                    to={`/artikel/${article.slug}`}
                    className="relative block aspect-[16/10] overflow-hidden bg-industrial-charcoal"
                  >
                    <img
                      src={article.image}
                      alt={article.imageAlt}
                      loading="lazy"
                      className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <span className="absolute left-3.5 top-3.5 rounded-sm bg-steel-600/95 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-widest text-white">
                      {article.category}
                    </span>
                  </Link>

                  <div className="flex flex-1 flex-col p-6">
                    <div className="flex items-center gap-3 text-xs text-industrial-muted">
                      <span>{article.publishedAt}</span>
                      <span aria-hidden="true">&bull;</span>
                      <span>{article.readTime}</span>
                    </div>

                    <h2 className="mt-3 font-display text-2xl font-bold uppercase leading-snug text-industrial-charcoal transition-colors group-hover:text-steel-600">
                      <Link to={`/artikel/${article.slug}`}>{article.title}</Link>
                    </h2>

                    <p className="mt-3 flex-1 text-sm leading-relaxed text-industrial-muted">
                      {article.excerpt}
                    </p>

                    <div className="mt-6 border-t border-industrial-zinc/70 pt-4">
                      <Link
                        to={`/artikel/${article.slug}`}
                        className="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-steel-600 transition hover:text-steel-800"
                      >
                        <span>Baca Artikel Lengkap</span>
                        <ArrowRight className="h-4 w-4" aria-hidden="true" />
                      </Link>
                    </div>
                  </div>
                </article>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      <CtaBanner
        eyebrow="Konsultasi Material"
        title="Punya Pertanyaan Spesifik untuk Proyek Anda?"
      />
    </>
  );
}
