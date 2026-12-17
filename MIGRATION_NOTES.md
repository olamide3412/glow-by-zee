# GlowByZee Aesthetics Clinic — Migration Notes

This document records the adaptation of this Laravel 12 + Inertia v2 + Vue 3 + Tailwind CSS 4 codebase from the previous KUIT LIMITED website into **GlowByZee Aesthetics Clinic** (United Kingdom).

---

## 1. What Exists Now

- **Public Pages:**
  - `/` — Home (hero, factual trust strip, 5 treatment categories, about teaser, 5 values, "What to expect", conditional testimonials, Instagram call-out, closing CTA)
  - `/about` — About GlowByZee (story, mission, vision, values, what makes us different, quality & safety commitment, who we serve, brand promise, professional partnerships)
  - `/services` — Treatments overview grouped by 5 categories with jump links and standard suitability notice
  - `/services/{slug}` — Individual treatment pages (18 treatments covering all PDF and services-wheel items, supplied British-English flyer benefit lists, consultation-led process, Book + WhatsApp sidebar)
  - `/book` — Book a Consultation / Appointment (relabelled from installation booking; generates reference and WhatsApp follow-up link to `+447450031259`; `/book-installation`, `/appointments`, `/request-quote`, `/quote` 301 redirect here)
  - `/contact` — Contact details (phone, WhatsApp, email, Instagram, United Kingdom) + enquiry form with no-medical-details reminder and privacy consent
  - `/faq` — Factual FAQs derived strictly from supplied clinic information
  - `/privacy-policy` & `/terms` — UK GDPR / Data Protection Act 2018 privacy policy and Terms of Service (**Draft — to be reviewed by the client/solicitor**)
  - `/blog` & `/testimonials` — Code retained; hidden from public navigation and Home when empty (zero fake posts/reviews seeded)
- **Staff / Admin Area (`/login`, `/dashboard`, `/admin/*`):**
  - Dashboard overview, Journal/Blog management, Testimonials moderation, Site Settings, and Profile management.

## 2. What Changed

- **Branding & Visual System:**
  - Replaced KUIT navy/amber/sector palette with GlowByZee burgundy (`#713346`), deep wine (`#5F242A`), rose (`#AB5764`), champagne gold (`#B8975A`), blush (`#EBBFD3` / `#FBF5F5`), and warm cream (`#FAF6F0`) in `resources/css/app.css`.
  - Paired *Cormorant Garamond* display headings with *Poppins* body text (`font-display: swap`).
  - Replaced logos with `ai_readme/assets/glowbyzee-logo.png`, removed old KUIT SVGs, and generated `public/favicon.png`, `public/favicon.ico`, and `public/images/og-default.jpg` (1200×630).
  - Copied `GlowByZee_Company_Profile_Brochure.pdf` to `public/docs/glowbyzee-company-profile.pdf` and deleted `public/docs/kuit-limited-company-profile.pdf`.
- **Content & Catalogue:**
  - Replaced `resources/js/lib/kuitContent.js` with `resources/js/lib/glowContent.js`.
  - Rebuilt `database/seeders/CatalogSeeder.php` with 5 categories (*Skin & Facial Care*, *Injectables & Aesthetics*, *Body, Contouring & Relaxation*, *Beauty & Personal Care*, *Wellness*) and 18 treatments. Note: *Slimming Treatments* is grouped under *Body, Contouring & Relaxation* for a cleaner menu; *Body Therapy* is combined with *Wood Therapy (Maderotherapy)* and *IV Therapy* with *IV Vitamin Infusion Drip* while naming both.
  - Updated `SettingsSeeder.php`, `UserSeeder.php`, and `StaffSeeder.php` (passwords read from `SEED_ADMIN_PASSWORD` or generated randomly; `admin123` removed).
- **Configuration & SEO:**
  - `config/app.php` and `AppServiceProvider.php` now use `APP_TIMEZONE` (defaulting to generic `UTC`).
  - Updated `app.blade.php`, `SeoHead.vue`, `SeoData.php`, `JsonLdBuilder.php` (`BeautySalon` schema, `GB`, `+447450031259`), `SitemapController`, `sitemap.blade.php`, and `public/robots.txt`.

## 3. What Was Removed

- **Invoice Module (per user instruction):** Removed all invoice routes, controllers, actions, services, models (`Invoice*`, `Customer`, `Business`, `BusinessBankAccount`), Blade views, Vue pages/components, composables (`useInvoiceTotals.ts`, `useNaira.ts`), `InvoiceSeeder`, `MarkInvoicesOverdue`, and invoice tests. Existing database migration files were kept intact.
- **Unused KUIT Modules:** Removed equipment, packages/shop, cart/checkout/orders, maintenance plans, projects/videos, partners, quote form, Nigerian states/banks seeders & enums, `ThemeToggle`, `TeamCard`, `scratch/test_css_page.php`, and leftover solar calculator tests/fixtures. Existing migration files were kept intact.

## 4. Compliance & Review Notes (For Client Information)

- **UK Advertising Rules for Injectables:** Advertising rules for injectable and prescription-only treatments (such as Botox) are strict in the UK (ASA/CAP & MHRA). The client should review the wording on injectable treatment pages before public launch.
- **Legal Pages Draft:** `/privacy-policy` and `/terms` are drafted from supplied details and should be reviewed by the client or a UK solicitor before launch.
- **Deliberate Legacy Exceptions in Grep:** Old database migration filenames/comments under `database/migrations/` and `ai_readme/README.md` are intentionally untouched.

## 5. Open Questions / TODOs for the Client

1. **Address & Hours:** Business street address, city/postcode (or confirm if mobile/by appointment only), and opening hours.
2. **Links & Domain:** Facebook page URL (`glowbyzee aesthetics`), website domain, and any additional social accounts (e.g. TikTok).
3. **Clinical Credentials (Optional):** Confirm who administers injectable treatments and whether qualification or insurance details should be published on those pages.
4. **Policies & Pricing:** Cancellation/deposit policy (to enable `/cancellation-policy`) and whether to display treatment prices.
5. **Legal Entity:** Legal entity name, company number, and VAT registration status (if applicable).
6. **Photography & Logo:** Clean, licensed clinic/treatment photography; transparent PNG/SVG logo; owner/founder photo and bio if desired.
7. **Journal / Blog:** Confirm whether the blog will be used and who will author posts.
8. **Client Reviews:** Real client testimonials with written consent to publish.
9. **Form Notifications:** Confirm which email address should receive contact and booking notifications (`MAIL_*` configuration).
10. **Flyer Assets:** Add the 4 promotional flyer JPEGs to `ai_readme/assets/` if needed for archive reference (all supplied copy and benefits are already seeded).
