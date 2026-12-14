import { siteData } from '../data/site';

export function getExperienceYears() {
  const founded = Number(siteData.company.foundedYear || 1971);
  const current = new Date().getFullYear();
  return Math.max(1, current - founded);
}

export function isPlaceholder(value) {
  if (value === null || value === undefined) return true;
  const str = String(value).trim();
  return str === '' || str.includes('[ISI]');
}

export function getPhoneHref() {
  return `tel:${siteData.contact.phoneHref}`;
}

export function buildWhatsappUrl(message) {
  const rawNumber = siteData.contact.whatsappNumber;
  const text = message ?? siteData.contact.whatsappDefaultMessage;
  const target = isPlaceholder(rawNumber)
    ? '[NOMOR_WA]'
    : String(rawNumber).replace(/[^0-9]/g, '');

  return `https://wa.me/${target}?text=${encodeURIComponent(text)}`;
}

export function buildProductWhatsappUrl(productName) {
  const message = `Halo ${siteData.company.name}, saya tertarik dengan produk *${productName}*. Mohon informasi spesifikasi, ketersediaan stok, dan penawaran harganya. Terima kasih.`;
  return buildWhatsappUrl(message);
}

export function buildMailtoUrl(subject, body) {
  const recipient = isPlaceholder(siteData.contact.email)
    ? ''
    : siteData.contact.email.trim();
  const params = [];
  if (subject) params.push(`subject=${encodeURIComponent(subject)}`);
  if (body) params.push(`body=${encodeURIComponent(body)}`);
  return `mailto:${recipient}${params.length ? `?${params.join('&')}` : ''}`;
}

export function getFeaturedProducts() {
  return siteData.products.filter((p) => p.featured);
}

export function findProductBySlug(slug) {
  return siteData.products.find((p) => p.slug === slug) || null;
}

export function getRelatedProducts(currentSlug, limit = 3) {
  return siteData.products.filter((p) => p.slug !== currentSlug).slice(0, limit);
}

export function findArticleBySlug(slug) {
  return siteData.articles.find((a) => a.slug === slug) || null;
}

export function getOtherArticles(currentSlug) {
  return siteData.articles.filter((a) => a.slug !== currentSlug);
}
