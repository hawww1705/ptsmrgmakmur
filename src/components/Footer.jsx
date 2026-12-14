import { Link } from 'react-router-dom';
import { Clock, Mail, MapPin, Phone } from 'lucide-react';
import { siteData } from '../data/site';
import { getExperienceYears, getPhoneHref, isPlaceholder } from '../utils/site';
import Logo from './Logo';

const socialItems = [
  { key: 'instagram', label: 'Instagram' },
  { key: 'facebook', label: 'Facebook' },
  { key: 'linkedin', label: 'LinkedIn' },
  { key: 'youtube', label: 'YouTube' },
];

export default function Footer() {
  const { company, contact, productCategories } = siteData;
  const experienceYears = getExperienceYears();

  return (
    <footer className="border-t border-white/10 bg-industrial-charcoal text-industrial-zinc">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
          {/* Kolom 1: Identitas */}
          <div className="lg:col-span-4">
            <Link to="/" aria-label={company.name}>
              <Logo variant="light" />
            </Link>
            <p className="mt-5 text-sm leading-relaxed text-industrial-zinc/85">
              {company.tagline}. {company.foundedLabel} dari pabrik kami di Semarang Barat untuk
              mendukung kebutuhan toko bangunan, kontraktor, dan distributor.
            </p>
            <div className="mt-5 inline-flex items-center gap-2 rounded-sm border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold uppercase tracking-widest text-ambercta-500">
              <span className="h-1.5 w-1.5 shrink-0 rounded-full bg-ambercta-500" aria-hidden="true" />
              <span>{experienceYears}+ Tahun Pengalaman</span>
            </div>
          </div>

          {/* Kolom 2: Navigasi */}
          <div className="lg:col-span-2">
            <h2 className="font-display text-lg font-bold uppercase tracking-wider text-white">
              Navigasi
            </h2>
            <ul className="mt-4 space-y-2.5 text-sm">
              <li>
                <Link to="/" className="transition hover:text-ambercta-400">
                  Beranda
                </Link>
              </li>
              <li>
                <Link to="/tentang-kami" className="transition hover:text-ambercta-400">
                  Tentang Kami
                </Link>
              </li>
              <li>
                <Link to="/produk" className="transition hover:text-ambercta-400">
                  Katalog Produk
                </Link>
              </li>
              <li>
                <Link to="/layanan" className="transition hover:text-ambercta-400">
                  Layanan
                </Link>
              </li>
              <li>
                <Link to="/artikel" className="transition hover:text-ambercta-400">
                  Artikel
                </Link>
              </li>
              <li>
                <Link to="/kontak" className="transition hover:text-ambercta-400">
                  Kontak &amp; Penawaran
                </Link>
              </li>
            </ul>
          </div>

          {/* Kolom 3: Produk Utama */}
          <div className="lg:col-span-2">
            <h2 className="font-display text-lg font-bold uppercase tracking-wider text-white">
              Produk Utama
            </h2>
            <ul className="mt-4 space-y-2.5 text-sm">
              {productCategories.map((cat) => (
                <li key={cat.slug}>
                  <Link
                    to={`/produk?kategori=${cat.slug}`}
                    className="transition hover:text-ambercta-400"
                  >
                    {cat.name}
                  </Link>
                </li>
              ))}
              <li className="pt-2">
                <a
                  href="/sitemap.xml"
                  className="text-xs text-industrial-zinc/70 underline-offset-4 transition hover:text-white hover:underline"
                >
                  Sitemap XML
                </a>
              </li>
            </ul>
          </div>

          {/* Kolom 4: Kontak, Jam Kerja & Media Sosial */}
          <div className="lg:col-span-4">
            <h2 className="font-display text-lg font-bold uppercase tracking-wider text-white">
              Kantor &amp; Pabrik
            </h2>
            <ul className="mt-4 space-y-3 text-sm">
              <li className="flex items-start gap-3">
                <MapPin className="mt-0.5 h-5 w-5 shrink-0 text-ambercta-500" aria-hidden="true" />
                <span className="leading-relaxed text-industrial-zinc/90">
                  {company.address.full}
                </span>
              </li>
              <li className="flex items-center gap-3">
                <Phone className="h-5 w-5 shrink-0 text-ambercta-500" aria-hidden="true" />
                <a
                  href={getPhoneHref()}
                  className="font-medium text-white transition hover:text-ambercta-400"
                >
                  {contact.phoneDisplay}
                </a>
              </li>
              <li className="flex items-center gap-3">
                <Mail className="h-5 w-5 shrink-0 text-ambercta-500" aria-hidden="true" />
                <span>
                  Email:{' '}
                  {isPlaceholder(contact.email) ? (
                    <span className="rounded bg-white/10 px-1.5 py-0.5 font-mono text-xs text-ambercta-400">
                      {contact.email}
                    </span>
                  ) : (
                    <a
                      href={`mailto:${contact.email}`}
                      className="text-white transition hover:text-ambercta-400"
                    >
                      {contact.email}
                    </a>
                  )}
                </span>
              </li>
              <li className="flex items-start gap-3">
                <Clock className="mt-0.5 h-5 w-5 shrink-0 text-ambercta-500" aria-hidden="true" />
                <div className="text-industrial-zinc/90">
                  <p>{company.workingHours.weekdays}</p>
                  <p className="text-industrial-zinc/70">{company.workingHours.weekend}</p>
                </div>
              </li>
            </ul>

            {/* Media Sosial [ISI] */}
            <div className="mt-6 border-t border-white/10 pt-5">
              <p className="text-xs font-semibold uppercase tracking-[0.2em] text-industrial-zinc/70">
                Media Sosial
              </p>
              <div className="mt-3 flex flex-wrap items-center gap-2.5">
                {socialItems.map(({ key, label }) => {
                  const url = contact.social[key] || '[ISI]';
                  if (isPlaceholder(url)) {
                    return (
                      <span
                        key={key}
                        className="inline-flex items-center gap-1.5 rounded-sm border border-white/15 bg-white/5 px-2.5 py-1.5 text-xs text-industrial-zinc/70"
                        title={`TODO: Isi tautan ${label} di src/data/site.js`}
                      >
                        <span>{label}</span>
                        <span className="font-mono text-[10px] text-ambercta-400">[ISI]</span>
                      </span>
                    );
                  }
                  return (
                    <a
                      key={key}
                      href={url}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="inline-flex items-center rounded-sm border border-white/20 bg-white/5 px-3 py-1.5 text-xs font-medium text-white transition hover:border-ambercta-500 hover:text-ambercta-400"
                    >
                      {label}
                    </a>
                  );
                })}
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Watermark Besar Benchcode Dev */}
      <div className="overflow-hidden border-t border-white/10 bg-[#101418]">
        <div className="mx-auto max-w-7xl px-4 py-8 text-center sm:px-6 sm:py-10 lg:px-8">
          <p className="text-[11px] font-semibold uppercase tracking-[0.35em] text-ambercta-500/85">
            Website Crafted By
          </p>
          <p className="mt-2 select-none font-display text-[clamp(3rem,11.5vw,9.5rem)] font-extrabold uppercase leading-[0.88] tracking-[0.06em] text-white/20">
            BENCHCODE DEV
          </p>
        </div>
      </div>

      <div className="border-t border-white/10 bg-[#0E1114]">
        <div className="mx-auto flex max-w-7xl flex-col items-center justify-center gap-2 px-4 pb-20 pt-5 text-center text-xs text-industrial-zinc/70 sm:flex-row sm:gap-4 sm:px-6 sm:pb-16 lg:px-8 lg:pb-6">
          <p>
            &copy; {new Date().getFullYear()} {company.name}. Seluruh hak cipta dilindungi.
          </p>
          <span className="hidden text-white/25 sm:inline">&bull;</span>
          <p>
            Developed by <span className="font-semibold text-white">Benchcode Dev</span>
          </p>
        </div>
      </div>
    </footer>
  );
}
