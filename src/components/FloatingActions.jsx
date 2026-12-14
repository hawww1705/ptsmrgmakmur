import { Phone } from 'lucide-react';
import { siteData } from '../data/site';
import { buildWhatsappUrl, getPhoneHref } from '../utils/site';
import WhatsappIcon from './WhatsappIcon';

export default function FloatingActions() {
  const waUrl = buildWhatsappUrl();
  const phoneHref = getPhoneHref();
  const phoneDisplay = siteData.contact.phoneDisplay;

  return (
    <div
      className="fixed bottom-4 right-4 z-40 flex flex-col items-end gap-2.5 sm:bottom-6 sm:right-6"
      aria-label="Kontak Cepat"
    >
      <a
        href={phoneHref}
        className="inline-flex h-12 items-center gap-2 rounded-full border border-white/20 bg-steel-600 px-3.5 text-white shadow-lg transition-all duration-200 hover:bg-steel-700 hover:shadow-xl sm:px-4"
        aria-label={`Telepon ${siteData.company.name} di ${phoneDisplay}`}
        title={`Telepon ${phoneDisplay}`}
      >
        <Phone className="h-5 w-5 shrink-0" aria-hidden="true" />
        <span className="hidden text-xs font-semibold uppercase tracking-wider sm:inline">
          Telepon
        </span>
      </a>

      <a
        href={waUrl}
        target="_blank"
        rel="noopener noreferrer"
        className="inline-flex h-12 items-center gap-2 rounded-full border border-industrial-charcoal/15 bg-ambercta-500 px-4 text-industrial-charcoal shadow-lg transition-all duration-200 hover:bg-ambercta-400 hover:shadow-xl sm:px-5"
        aria-label={`Chat WhatsApp ${siteData.company.name}`}
        title="Minta Penawaran via WhatsApp"
      >
        <WhatsappIcon className="h-5 w-5 shrink-0" />
        <span className="text-xs font-bold uppercase tracking-wider">WhatsApp</span>
      </a>
    </div>
  );
}
