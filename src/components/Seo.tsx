import { useEffect } from 'react';
import { getPublicAssetUrl, getSiteBaseUrl } from '../utils/runtime';

type SeoProps = {
  title: string;
  description: string;
  path?: string;
  image?: string;
  type?: 'website' | 'product';
  noindex?: boolean;
  keywords?: string;
  appendSiteName?: boolean;
  jsonLd?: Record<string, unknown> | Array<Record<string, unknown>>;
};

const DEFAULT_OG_IMAGE = '/images/techmart-logo.png';

const upsertMeta = (
  selector: string,
  attribute: 'name' | 'property',
  key: string,
  content: string
) => {
  let element = document.head.querySelector<HTMLMetaElement>(selector);

  if (!element) {
    element = document.createElement('meta');
    element.setAttribute(attribute, key);
    document.head.appendChild(element);
  }

  element.setAttribute('content', content);
};

const upsertLink = (rel: string, href: string) => {
  let element = document.head.querySelector<HTMLLinkElement>(`link[rel="${rel}"]`);

  if (!element) {
    element = document.createElement('link');
    element.setAttribute('rel', rel);
    document.head.appendChild(element);
  }

  element.setAttribute('href', href);
};

const normalizeImageUrl = (image?: string) => {
  if (!image) {
    return new URL(getPublicAssetUrl(DEFAULT_OG_IMAGE), window.location.origin).toString();
  }

  if (/^https?:\/\//i.test(image)) {
    return image;
  }

  return new URL(image, window.location.origin).toString();
};

export const Seo = ({
  title,
  description,
  path = '/',
  image,
  type = 'website',
  noindex = false,
  keywords,
  appendSiteName = true,
  jsonLd,
}: SeoProps) => {
  useEffect(() => {
    const canonicalUrl = new URL(path, `${getSiteBaseUrl()}/`).toString();
    const imageUrl = normalizeImageUrl(image);
    const fullTitle = appendSiteName ? `${title} | Techmart` : title;

    document.title = fullTitle;
    upsertMeta('meta[name="description"]', 'name', 'description', description);
    if (keywords) {
      upsertMeta('meta[name="keywords"]', 'name', 'keywords', keywords);
    } else {
      document.head.querySelector('meta[name="keywords"]')?.remove();
    }
    upsertMeta(
      'meta[name="robots"]',
      'name',
      'robots',
      noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large'
    );
    upsertLink('canonical', canonicalUrl);

    upsertMeta('meta[property="og:title"]', 'property', 'og:title', fullTitle);
    upsertMeta('meta[property="og:description"]', 'property', 'og:description', description);
    upsertMeta('meta[property="og:type"]', 'property', 'og:type', type);
    upsertMeta('meta[property="og:url"]', 'property', 'og:url', canonicalUrl);
    upsertMeta('meta[property="og:image"]', 'property', 'og:image', imageUrl);
    upsertMeta('meta[property="og:site_name"]', 'property', 'og:site_name', 'Techmart');

    upsertMeta('meta[name="twitter:card"]', 'name', 'twitter:card', 'summary_large_image');
    upsertMeta('meta[name="twitter:title"]', 'name', 'twitter:title', fullTitle);
    upsertMeta('meta[name="twitter:description"]', 'name', 'twitter:description', description);
    upsertMeta('meta[name="twitter:image"]', 'name', 'twitter:image', imageUrl);

    const existingStructuredData = document.head.querySelectorAll('script[data-techmart-seo]');
    existingStructuredData.forEach((script) => script.remove());

    if (jsonLd) {
      const entries = Array.isArray(jsonLd) ? jsonLd : [jsonLd];
      entries.forEach((entry) => {
        const script = document.createElement('script');
        script.type = 'application/ld+json';
        script.dataset.techmartSeo = 'true';
        script.textContent = JSON.stringify(entry);
        document.head.appendChild(script);
      });
    }

    return () => {
      const structuredDataScripts = document.head.querySelectorAll('script[data-techmart-seo]');
      structuredDataScripts.forEach((script) => script.remove());
    };
  }, [appendSiteName, description, image, jsonLd, keywords, noindex, path, title, type]);

  return null;
};
