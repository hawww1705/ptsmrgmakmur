import { Link } from 'react-router-dom';
import { siteData } from '../data/site';
import { buildWhatsappUrl, getPhoneHref } from '../utils/site';
import WhatsappIcon from './WhatsappIcon';

export default function CtaBanner({
  eyebrow = 'Siap Memenuhi Kebutuhan Material Anda',
  title = 'Butuh Penawaran Harga Langsung dari Pabrik?',
  subtitle = 'Konsultasikan kebutuhan seng plat, seng gelombang, dan seng gulungan untuk toko bangunan, kontraktor proyek, maupun distributor bersama tim PT SEMARANG MAKMUR.',
  whatsappMessage = null,
}) {
  const waUrl = buildWhatsappUrl(whatsappMessage);
  const phoneHref = getPhoneHref();
  const { contact, company } = siteData;

  return (
    <section className="relative overflow-hidden bg-steel-800 py-16 text-white sm:py-20">
      <div
        className="pointer-events-none absolute inset-y-0 right-0 hidden w-1/3 bg-gradient-to-l from-steel-700/40 to-transparent lg:block"
        aria-hidden="true"
      />

      <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 items-center gap-8 border-l-4 border-ambercta-500 pl-6 sm:pl-8 lg:grid-cols-12">
          <div className="lg:col-span-7">
            <p className="eyebrow-label text-ambercta-500">
              <span>{eyebrow}</span>
            </p>
            <h2 className="mt-3 font-display text-3xl font-extrabold uppercase leading-tight text-white sm:text-4xl lg:text-5xl">
              {title}
            </h2>
            <p className="mt-4 max-w-2xl text-base leading-relaxed text-industrial-zinc/90">
              {subtitle}
            </p>
          </div>

          <div className="flex flex-col gap-3 sm:flex-row lg:col-span-5 lg:flex-col xl:flex-row xl:justify-end">
            <a
              href={waUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="btn-amber"
            >
              <WhatsappIcon className="h-5 w-5" />
              <span>Chat WhatsApp</span>
            </a>
            <Link to="/kontak" className="btn-outline-light">
              <span>Formulir Penawaran</span>
            </Link>
          </div>
        </div>

        <div className="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-white/10 pt-5 text-xs text-industrial-zinc/80">
          <span>
            Telepon Kantor:{' '}
            <a href={phoneHref} className="font-semibold text-white hover:text-ambercta-400">
              {contact.phoneDisplay}
            </a>
          </span>
          <span className="hidden text-white/30 sm:inline">|</span>
          <span>{company.workingHours.summary}</span>
          <span className="hidden text-white/30 sm:inline">|</span>
          <span>
            {company.address.street}, {company.address.district}
          </span>
        </div>
      </div>
    </section>
  );
}
