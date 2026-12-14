import { Link, useParams } from 'react-router-dom';
import { siteData } from '../data/site';
import {
  buildProductWhatsappUrl,
  findArticleBySlug,
  findProductBySlug,
  getOtherArticles,
} from '../utils/site';
import CtaBanner from '../components/CtaBanner';
import PageHero from '../components/PageHero';
import SeoHead from '../components/SeoHead';
import NotFoundPage from './NotFoundPage';

export default function ArticleDetailPage() {
  const { slug } = useParams();
  const article = findArticleBySlug(slug);

  if (!article) {
    return <NotFoundPage />;
  }

  const relatedProduct = article.relatedProductSlug
    ? findProductBySlug(article.relatedProductSlug)
    : null;
  const otherArticles = getOtherArticles(article.slug);
  const { company } = siteData;

  const articleSchema = {
    '@context': 'https://schema.org',
    '@type': 'Article',
    headline: article.title,
    description: article.metaDescription || article.excerpt,
    image: article.image,
    author: { '@type': 'Organization', name: company.name },
    publisher: { '@type': 'Organization', name: company.name },
  };

  return (
    <>
      <SeoHead
        title={article.title}
        description={article.metaDescription || article.excerpt}
        ogImage={article.image}
        ogType="article"
        extraSchema={articleSchema}
      />

      <PageHero
        eyebrow={`${article.category} • ${article.readTime}`}
        title={article.title}
        subtitle={article.excerpt}
        breadcrumbs={[
          { label: 'Artikel', to: '/artikel' },
          { label: article.category },
        ]}
      />

      <section className="bg-white py-14 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-12 lg:grid-cols-12">
            {/* Isi Artikel */}
            <article className="lg:col-span-8">
              <figure className="overflow-hidden rounded-sm border border-industrial-zinc bg-industrial-charcoal">
                <img
                  src={article.image}
                  alt={article.imageAlt}
                  className="aspect-[16/9] w-full object-cover"
                />
              </figure>

              <div className="mt-10 space-y-10">
                {article.sections.map((section) => (
                  <div key={section.heading}>
                    <h2 className="font-display text-2xl font-extrabold uppercase text-industrial-charcoal sm:text-3xl">
                      {section.heading}
                    </h2>

                    {(section.paragraphs || []).map((para, idx) => (
                      <p key={idx} className="mt-3.5 text-base leading-relaxed text-industrial-slate">
                        {para}
                      </p>
                    ))}

                    {section.bullets && section.bullets.length > 0 && (
                      <ul className="mt-4 space-y-3 rounded-sm border border-industrial-zinc bg-industrial-bg/70 p-5 text-sm leading-relaxed text-industrial-slate">
                        {section.bullets.map((bullet, idx) => (
                          <li key={idx} className="flex items-start gap-3">
                            <span
                              className="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-ambercta-500"
                              aria-hidden="true"
                            />
                            <span>{bullet}</span>
                          </li>
                        ))}
                      </ul>
                    )}
                  </div>
                ))}
              </div>

              <div className="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-industrial-zinc pt-6">
                <Link to="/artikel" className="text-sm font-semibold text-steel-600 hover:underline">
                  &larr; Kembali ke Daftar Artikel
                </Link>
                <Link to="/kontak" className="btn-amber !py-2.5 !text-xs">
                  Konsultasi Kebutuhan Seng
                </Link>
              </div>
            </article>

            {/* Sidebar */}
            <aside className="space-y-6 lg:col-span-4">
              {relatedProduct && (
                <div className="industrial-card overflow-hidden">
                  <div className="bg-steel-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-ambercta-500">
                    Produk Terkait
                  </div>
                  <img
                    src={relatedProduct.image}
                    alt={relatedProduct.imageAlt}
                    loading="lazy"
                    className="aspect-[16/10] w-full object-cover"
                  />
                  <div className="p-5">
                    <h3 className="font-display text-2xl font-bold uppercase text-industrial-charcoal">
                      {relatedProduct.name}
                    </h3>
                    <p className="mt-2 text-sm text-industrial-muted">{relatedProduct.summary}</p>
                    <div className="mt-4 flex flex-col gap-2">
                      <Link
                        to={`/produk/${relatedProduct.slug}`}
                        className="btn-steel w-full !py-2.5 !text-xs"
                      >
                        Lihat Spesifikasi Produk
                      </Link>
                      <a
                        href={buildProductWhatsappUrl(relatedProduct.name)}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="btn-amber w-full !py-2.5 !text-xs"
                      >
                        Tanya via WhatsApp
                      </a>
                    </div>
                  </div>
                </div>
              )}

              <div className="industrial-card p-6">
                <h3 className="font-display text-xl font-bold uppercase text-industrial-charcoal">
                  Artikel Lainnya
                </h3>
                <ul className="mt-4 divide-y divide-industrial-zinc/70">
                  {otherArticles.map((other) => (
                    <li key={other.slug} className="py-3.5 first:pt-0 last:pb-0">
                      <p className="text-[11px] font-semibold uppercase tracking-widest text-steel-600">
                        {other.category}
                      </p>
                      <Link
                        to={`/artikel/${other.slug}`}
                        className="mt-1 block font-display text-lg font-bold uppercase leading-snug text-industrial-charcoal transition hover:text-steel-600"
                      >
                        {other.title}
                      </Link>
                    </li>
                  ))}
                </ul>
              </div>
            </aside>
          </div>
        </div>
      </section>

      <CtaBanner />
    </>
  );
}
