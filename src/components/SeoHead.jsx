import { useEffect } from 'react';
import { useLocation } from 'react-router-dom';
import { siteData } from '../data/site';
import { isPlaceholder } from '../utils/site';

function setMetaTag(attr, key, content) {
  let el = document.head.querySelector(`meta[${attr}="${key}"]`);
  if (!el) {
    el = document.createElement('meta');
    el.setAttribute(attr, key);
    document.head.appendChild(el);
  }
  el.setAttribute('content', content);
}

export default function SeoHead({
  title,
  description,
  keywords,
  ogImage,
  ogType = 'website',
  extraSchema = null,
}) {
  const location = useLocation();
  const { company, contact } = siteData;
  const seo = company.seo;

  const fullTitle = title ? `${title} | ${company.name}` : seo.defaultTitle;
  const pageDescription = description || seo.defaultDescription;
  const pageKeywords = keywords || seo.keywords;
  const pageOgImage = ogImage || seo.ogImage;
  const canonicalUrl = `${seo.siteUrl}${location.pathname}`;

  useEffect(() => {
    document.title = fullTitle;
    setMetaTag('name', 'description', pageDescription);
    setMetaTag('name', 'keywords', pageKeywords);
    setMetaTag('property', 'og:type', ogType);
    setMetaTag('property', 'og:title', fullTitle);
    setMetaTag('property', 'og:description', pageDescription);
    setMetaTag('property', 'og:url', canonicalUrl);
    setMetaTag('property', 'og:image', pageOgImage);
    setMetaTag('name', 'twitter:card', 'summary_large_image');
    setMetaTag('name', 'twitter:title', fullTitle);
    setMetaTag('name', 'twitter:description', pageDescription);
    setMetaTag('name', 'twitter:image', pageOgImage);

    let canonical = document.head.querySelector('link[rel="canonical"]');
    if (!canonical) {
      canonical = document.createElement('link');
      canonical.setAttribute('rel', 'canonical');
      document.head.appendChild(canonical);
    }
    canonical.setAttribute('href', canonicalUrl);

    const localBusinessSchema = {
      '@context': 'https://schema.org',
      '@type': 'LocalBusiness',
      name: company.name,
      description: seo.defaultDescription,
      url: seo.siteUrl,
      telephone: contact.phoneDisplay,
      foundingDate: String(company.foundedYear),
      image: pageOgImage,
      address: {
        '@type': 'PostalAddress',
        streetAddress: `${company.address.street}, ${company.address.district}`,
        addressLocality: company.address.city,
        addressRegion: company.address.province,
        postalCode: company.address.postalCode,
        addressCountry: company.address.country,
      },
      openingHoursSpecification: [
        {
          '@type': 'OpeningHoursSpecification',
          dayOfWeek: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
          opens: '08:00',
          closes: '17:00',
        },
      ],
      areaServed: {
        '@type': 'AdministrativeArea',
        name: 'Semarang & Jawa Tengah',
      },
    };

    if (!isPlaceholder(contact.email)) {
      localBusinessSchema.email = contact.email;
    }

    const injectJsonLd = (id, data) => {
      let script = document.getElementById(id);
      if (!data) {
        if (script) script.remove();
        return;
      }
      if (!script) {
        script = document.createElement('script');
        script.id = id;
        script.type = 'application/ld+json';
        document.head.appendChild(script);
      }
      script.textContent = JSON.stringify(data);
    };

    injectJsonLd('schema-local-business', localBusinessSchema);
    injectJsonLd('schema-page-extra', extraSchema);

    return () => {
      const extra = document.getElementById('schema-page-extra');
      if (extra) extra.remove();
    };
  }, [
    fullTitle,
    pageDescription,
    pageKeywords,
    ogType,
    canonicalUrl,
    pageOgImage,
    extraSchema,
    company,
    contact,
    seo,
  ]);

  return null;
}
