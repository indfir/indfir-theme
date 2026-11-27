# Indfir 2026 — WordPress Editorial Theme

Modern broadsheet-inspired WordPress news & science magazine theme built for **[indfir.com](https://indfir.com/)**. Zero page builders, zero JS frameworks, light & dark mode, and engineered for **97–100 / 100 / 100 / 100** Google PageSpeed Insights.

## Highlights (v2.3.15)

- **Editorial Broadsheet Architecture**: Full-featured modular homepage (`B6`–`B14`) covering 7 core rubrics (`01 Berita`, `02 Teknologi`, `03 Ekonomi`, `04 Olahraga`, `05 Sains`, `06 Data & AI`, `07 Gaya Hidup`), plus dedicated category modules and full-bleed interactive hubs (`/calendar/`, `/belajar-astronomi/`).
- **Typography & Theme Tokens**: `Gloock` (display), `Schibsted Grotesk` (body), and `Martian Mono` (metadata/numbers), with full Light & Dark mode support (`localStorage` + `prefers-color-scheme`) and WCAG AA color contrast (**Accessibility 100**).
- **Performance First (PageSpeed 97–100 Mobile / 99 Desktop)**:
  - Split & minified CSS bundles (`home-bundle.min.css` inlined on homepage for **0 ms** render-blocking CSS; `inner-bundle.min.css` on inner pages).
  - Non-blocking Google Fonts with `preconnect`.
  - LCP hero image preload (`fetchpriority="high"`) and strict lazy loading on below-the-fold cards.
  - GPU-composited animations (`transform` & `opacity` only).
  - Interaction-delayed loading for heavy 3rd-party scripts (`GTM`, `gtag`, `adsbygoogle`, `gsi/client`) with automatic LiteSpeed Cache purge on theme version bumps.
- **Live Market & Financial Widgets**: Real-time IHSG (`^JKSE`), USD/IDR, Gold (`XAU/USD`), Bitcoin (`BTC/USD`), and Brent oil tickers & 30-day SVG charts via Yahoo Finance & Binance APIs with transient caching.
- **SEO & Subtopic Navigation**: Yoast-driven breadcrumbs & JSON-LD integration, smart subtopic `?topik=` resolver across all 7 categories, legacy 301 redirects, and crawl-budget protection for stale ephemeral news.

## Structure

```text
indfir-2026/
├── assets/
│   ├── css/
│   │   ├── home-bundle.min.css   # Minified homepage CSS bundle
│   │   ├── inner-bundle.min.css  # Minified article/category CSS bundle
│   │   └── almanac.css           # Calendar page styles
│   └── js/
│       ├── theme.js              # Vanilla JS interactions & charts
│       └── almanac.js            # Calendar interactions
├── inc/
│   ├── breadcrumbs.php           # Yoast-integrated breadcrumbs
│   └── market-binance.php        # Live BTC/USD & XAU/USD Binance chart cards
├── template-parts/
│   ├── home/                     # Modular homepage bands (B6–B14 & editorial desks)
│   └── category/                 # Category hero, lead, rubric modules, archive & pagination
├── functions.php                 # Enqueues, performance hooks, market APIs, SEO helpers
├── front-page.php                # Editorial homepage template
├── category.php                  # Shared modular category template
├── single.php                    # Long-form article template
├── page-calendar.php             # Indonesian Almanac 2026–2027 template
├── page-astro.php                # Full-bleed Belajar Astronomi template
└── style.css                     # Theme stylesheet source of truth
```

## Requirements

- WordPress 6.0+ (tested up to 6.8)
- PHP 7.4+ (tested on PHP 8.5)
- Yoast SEO (optional, for breadcrumbs & XML sitemaps)

## License

GNU General Public License v2 or later — [LICENSE](http://www.gnu.org/licenses/gpl-2.0.html).
