const SITE = "https://piccione.divertydev.com";

// Title, description and the link preview (WhatsApp, Messenger, SMS…).
export function useSeo({ title, description, path, index = true }) {
  if (index) useHead({ link: [{ rel: "canonical", href: SITE + path }] });
  useSeoMeta({
    title,
    description,
    ogTitle: title,
    ogDescription: description,
    ogType: "website",
    ogLocale: "fr_FR",
    ogSiteName: "PigeonExpress",
    ogUrl: SITE + path,
    ogImage: `${SITE}/og.jpg`,
    ogImageWidth: 1200,
    ogImageHeight: 630,
    twitterCard: "summary_large_image",
    robots: index ? "index, follow" : "noindex",
  });
}
