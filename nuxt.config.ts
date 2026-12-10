// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  devtools: { enabled: true },
  colorMode: {
    preference: "light",
  },
  icon: {
    provider: "iconify",
    serverBundle: false,
    clientBundle: { scan: true },
  },
  components: true,
  content: {
    documentDriven: false, // the home page is a Vue page; ContentDoc renders the rest
    markdown: {
      remarkPlugins: [], // Plugins Markdown si nécessaire
      rehypePlugins: [], // Plugins HTML
      // Autorise les composants dans le Markdown
      components: true,
    },
  },
  modules: ["@nuxt/content", "@nuxt/ui"],
  css: ["~/assets/main.scss"],
  routeRules: {
    "/": { prerender: true },
  },
  compatibilityDate: "2024-11-30",
  runtimeConfig: {
    public: {
      // PHP API on LWS (api/pigeon.php). Empty = long links only, as before.
      apiBase: "https://piccone-api.divertydev.fr",
    },
  },
  app: {
    head: {
      htmlAttrs: { lang: "fr" },
      meta: [{ name: "theme-color", content: "#1e2a44" }],
      link: [
        { rel: "icon", href: "/favicon.ico", sizes: "48x48" },
        { rel: "icon", href: "/favicon.svg", type: "image/svg+xml" },
        { rel: "apple-touch-icon", href: "/apple-touch-icon.png" },
        { rel: "preconnect", href: "https://fonts.googleapis.com" },
        { rel: "preconnect", href: "https://fonts.gstatic.com", crossorigin: "" },
        {
          rel: "stylesheet",
          href: "https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600&display=swap",
        },
      ],
      script: [
        // AdSense auto ads (amp-auto-ads only works on AMP pages).
        {
          src: "https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6999497424970315",
          async: true,
          crossorigin: "anonymous",
        },
      ],
    },
  },
});
