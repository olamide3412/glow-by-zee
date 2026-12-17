# GlowByZee Aesthetics Clinic Website: Agent Brief

> **Read this whole file before touching any code.**
> This repository is an existing, working company website (Laravel 12 + Inertia v2 + Vue 3 + Tailwind CSS 4) that was previously adapted for **KUIT LIMITED** (a Nigerian marine, construction and engineering company). Your job is to **re-skin and re-content it** into the official website of **GlowByZee Aesthetics Clinic** (a UK beauty, aesthetics and wellness business).
>
> Keep the existing stack, structure and conventions. **Do not rewrite from scratch. Do not swap frameworks.**
> This file **replaces** the old `ai_readme/README.md` (the KUIT brief). See Phase 0.

---

## 0. How to work

### Phase 0. Housekeeping (do this first)

1. Move this file to `ai_readme/README.md`, overwriting the KUIT brief. Delete `ai_readme/README_INVOICE_GENERATOR.md` only if you decide to remove the invoice module (see section 8); otherwise keep it.
2. Create `ai_readme/assets/` and make sure the client files listed in section 10 are in it. If they are missing, stop and tell the user.
3. Rewrite `MIGRATION_NOTES.md` from scratch for GlowByZee (the current one describes KUIT). It must list: what exists, what you changed, what you added, what you removed, and every open `TODO` / client question.
4. Delete `scratch/test_css_page.php`.

### Phase 1. Discover (no edits)

Run `git status`, read `composer.json`, `package.json`, `routes/web.php`, `resources/js/lib/kuitContent.js`, `database/seeders/*`, `resources/css/app.css`, `resources/views/app.blade.php`, `app/Services/Seo/*`, `app/Http/Middleware/HandleInertiaRequests.php`. Then run:

```bash
grep -rIil -E "kuit|nigeria|naira|₦|effurun|warri|marine|excavator|solar|texas_loan|kuilt" \
  --exclude-dir=node_modules --exclude-dir=vendor --exclude-dir=.git \
  --exclude=composer.lock --exclude=package-lock.json .
```

Every file this returns must be dealt with (rewritten, or deleted if no longer relevant). Re-run it at the end; it should return only files you deliberately kept (and the output should be explained in `MIGRATION_NOTES.md`).

### Phase 2. Implement in small commits

Suggested order: (1) branding and tokens, (2) content layer and settings, (3) seeders, (4) pages and components, (5) SEO and metadata, (6) remove or hide irrelevant modules, (7) legal pages, (8) cleanup and verification.

### Hard rules

- **Never invent facts.** No fake statistics, years in business, client counts, prices, opening hours, addresses, qualifications, awards, certifications, team members, testimonials, before/after photos, or reviews. Use only what is in this file and `ai_readme/assets/`. If something is missing, add a `TODO` to `MIGRATION_NOTES.md` and **hide the section** instead of showing placeholder data.
- **No lorem ipsum, no leftover KUIT text, no Unsplash marine or construction photos.**
- **No invented medical claims or guarantees.** Use only the benefit wording the client supplied (section 5).
- Adults only. The profile states services are for adults. Do not show children, and state "for adults" where an audience is mentioned.
- Do not commit secrets. Never leave the default seeded passwords (`admin123`) in a deployable state (section 7).
- Prefer editing existing components and content files over creating parallel ones.
- Mobile-first, accessible (WCAG AA contrast), fast. Most beauty-clinic traffic comes from Instagram on phones.

---

## 1. Company facts (source of truth)

| Field | Value |
|---|---|
| Brand / trading name | **GlowByZee Aesthetics Clinic** (short: **GlowByZee**) |
| Written in logo as | "GlowByZee" script, with "AESTHETIC CLINIC" in spaced capitals |
| Sector | Beauty • Aesthetics • Wellness |
| Country | United Kingdom |
| Street address / city / postcode | **Not supplied. TODO** (client said only "United Kingdom"). Show "United Kingdom" only. Do not add a map or fake address. |
| Phone / WhatsApp | **07450031259** (UK mobile). International form: `+447450031259`. Use `tel:+447450031259` and `https://wa.me/447450031259`. |
| Email | **glowbyzeeglitz@gmail.com** |
| Instagram | **@glowbyzeeaestheticsclinic** → `https://www.instagram.com/glowbyzeeaestheticsclinic` |
| Facebook | Page name: **"glowbyzee aesthetics"**. Exact URL not supplied. TODO (link by name only if no URL, or hide the icon). |
| Website domain | "Coming soon" per profile. TODO (ask client). Leave `APP_URL` as a placeholder. |
| Opening hours | **Not supplied. TODO.** Remove the KUIT hours entirely. |
| Prices | **Not supplied. TODO.** Do not show prices anywhere. |
| Legal entity / company number / VAT number | **Not supplied. TODO.** Remove "RC 806865" everywhere. |
| Copyright line | `© {current year} GlowByZee Aesthetics Clinic. All rights reserved.` (use the dynamic year if the repo already does) |
| Language / locale | British English (`en_GB`), spelling such as *personalised*, *centre*, *programme* |

**Taglines (use exactly):**
- Primary: **Enhancing Beauty. Inspiring Confidence. Creating Your Glow.**
- Closing: **Where Beauty Meets Confidence. Where Self-Care Becomes a Lifestyle.**
- Descriptor: **A welcoming destination for personalised beauty, skin and wellness experiences.**
- Short social line (from the Wood Therapy post): **Sculpt. Smooth. Glow.**

---

## 2. Brand and design direction

Derived from the logo (burgundy smoke, rose-gold glitter lettering, gold script) and the brochure.

**Logo:** `ai_readme/assets/glowbyzee-logo.png` (cropped from the profile cover, 1318×903, on a white background). The logo has a soft reflection and glitter, so it only looks right on **white or very light backgrounds**. Do **not** place it on dark navy or full-bleed colour sections. If a transparent or vector logo is needed (header, favicon, dark sections), add a `TODO` asking the client for a transparent PNG/SVG. For now:
- Replace `public/images/logo.png`, `public/images/logo.svg`, `resources/images/logo.png`, `resources/images/logo.svg`. If you only have the PNG, delete the old SVGs and update every reference to `.png` (the Navbar, Footer, `JsonLdBuilder::getLogoUrl()`, `app.blade.php`, invoice templates). **Do not leave the KUIT SVG in place.**
- Generate `public/favicon.png` and `public/favicon.ico` from the "GZA" monogram (crop the glitter "GZA" letters, square, padded).
- Generate `public/images/og-default.jpg` at 1200×630: logo centred on a cream/white background with the primary tagline. This is the social share image.

**Colour palette** (approximations sampled from the logo and profile; confirm by sampling the logo if you can):

| Token | Value | Use |
|---|---|---|
| Burgundy (primary) | `#713346` | Headings, buttons, links (sampled from the profile's heading colour) |
| Deep wine | `#5F242A` | Hover states, dark footer |
| Rose | `#AB5764` | Secondary accents, icons |
| Champagne gold (accent) | `#B8975A` | Dividers, small accents, ornaments (use sparingly; fails contrast as text on white) |
| Soft gold tint | `#E9DDBB` | Borders, subtle backgrounds |
| Blush pink | `#EBBFD3` | Section bands and footer strips (matches the flyers' contact band) |
| Blush surface | `#FBF5F5` | Page background alternate sections |
| Coral red | `#E2585C` | Optional highlight for short headings (matches flyer titles); never for body text |
| Cream / white | `#FFFFFF`, `#FAF6F0` | Base backgrounds |
| Body text | `#2B2226` | Body copy |

- Define these as **design tokens** in `resources/css/app.css` inside `:root` and `@theme`. The current file defines KUIT tokens (`--color-primary: #020B4F`, `--color-navy-*`, `--color-secondary-*`, `--color-marine`, `--color-construction`, `--color-engineering`, `--color-oilgas`, `--color-it`, `--brand-*`). **Replace the values and remove the sector colours.** Prefer keeping the existing token *names* (`--color-primary`, `--color-primary-dark`, `--brand-accent`, `--brand-surface`) so components keep working, and rename `navy-*` / `secondary-*` scales to `burgundy-*` / `gold-*` via a repo-wide find and replace.
- **Hard-coded colours:** Vue files contain literals like `text-[#0A2FA8]`, `bg-[#020B4F]`, `hover:text-amber-400`, and `amber-*` classes (for example in `Navbar.vue`). Search for `#020B4F`, `#06125E`, `#0A2FA8`, `#1457D6`, `#F5A800`, `#D99400`, `amber-`, `navy-`, `blue-`, and replace them with tokens or the new palette.
- **Contrast:** burgundy `#713346` on white and white on burgundy both pass AA. Gold on white does **not** (decorative or large display text only).
- **Look and feel:** soft, premium, calm. Cream and blush backgrounds, generous white space, elegant serif display headings (for example *Cormorant Garamond* or *Playfair Display*) paired with a clean sans for body (*Poppins* is already referenced in `app.css`; keep it for body text). Rounded corners, thin gold dividers, subtle fade-in motion (the repo has AOS and `useScrollReveal.js`, so reuse them). Avoid the industrial navy look entirely.
- **Typography:** `app.css` currently says "system font stack only, no webfont". If you add Google Fonts, load with `font-display: swap` and keep to two families.
- Remove the `ThemeToggle` dark mode if the dark palette does not suit the brand; otherwise define proper dark tokens. Do not leave a half-themed dark mode.

---

## 3. Site map

Adapt the existing routes (`routes/web.php`) to this structure. Reuse existing page templates.

```
/                       Home
/about                  About GlowByZee (story, mission, vision, values)
/services               Treatments overview (grouped by category)
/services/{slug}        Individual treatment pages
/book                   Book a consultation / appointment (existing booking page, relabelled)
/contact                Contact + enquiry form
/faq                    Only if you can write it from supplied facts (else hide)
/privacy-policy         UK GDPR privacy policy
/terms                  Terms of service
/cancellation-policy    TODO from client (see section 9). Hide if no content.
```

**Routes to remove from nav and sitemap (and ideally from `routes/web.php`) because they make no sense for a clinic:**
`/equipment`, `/packages*`, `/cart`, `/checkout`, `/orders/*`, `/maintenance-plans`, `/warranty`, `/refund-policy`, `/projects*` (see Gallery below), and the quote alias routes. If removing routes, also remove the matching controllers, pages and `ziggy.js` entries, and update `resources/views/sitemap.blade.php` and `SitemapController`. If unsure, hide from navigation and sitemap and note it in `MIGRATION_NOTES.md`.

**Optional / conditional pages:**
- **Gallery** (reuse `Projects/*`): only if the client supplies clean, consented treatment photos. Otherwise remove. **Do not** present the four promotional flyers as a "results" gallery.
- **Blog** (`/blog`): keep the code, but hide from navigation unless real posts exist. Remove the seeded KUIT posts.
- **Testimonials**: keep the public submit form with admin approval if you like, but **seed zero testimonials** and hide the home-page testimonial section when there are none.

Navigation: **Home, About, Treatments, Book, Contact**, plus a persistent primary CTA **"Book a Consultation"** (replace "Request a Quote"). Remove the "Company Profile" download link unless you replace `public/docs/kuit-limited-company-profile.pdf` with `ai_readme/assets/GlowByZee_Company_Profile_Brochure.pdf` (recommended: copy it to `public/docs/glowbyzee-company-profile.pdf` and update the `company_profile_url` setting).

---

## 4. Page-by-page content

### 4.1 Home

- **Hero:**
  - Headline: **Enhancing Beauty. Inspiring Confidence. Creating Your Glow.**
  - Sub-headline: **A welcoming destination for personalised beauty, skin and wellness experiences in the United Kingdom.**
  - Buttons: **Book a Consultation** (primary), **View Treatments** (secondary).
  - Hero imagery: no marine or construction photos. If no clean photography is supplied, use a soft blush/cream gradient with the logo and typography. Do **not** hotlink Unsplash.
- **Trust strip (factual only):** "Personalised consultations" · "Beauty • Aesthetics • Wellness" · "Safety-first approach" · "Adults only". **No numbers.**
- **Treatment categories grid:** the five categories in section 6, each with an icon, one-line summary and "Explore" link.
- **About teaser:** the first two sentences of 4.2, then a link to About.
- **Why GlowByZee** (replaces `WhyChooseUs.vue`): the five values from 4.2 (Professionalism, Safety, Integrity, Personalised care, Excellence).
- **"What to expect"** (replaces `ProcessSection.vue`): only steps supported by the profile: *We listen carefully → We explain your options clearly → You make an informed choice → Suitability is confirmed through consultation and assessment.*
- **Instagram call-out:** link to `@glowbyzeeaestheticsclinic`.
- **CTA banner:** *"Where Beauty Meets Confidence. Where Self-Care Becomes a Lifestyle."* with a Book a Consultation button.
- **Remove from Home:** `CoverageAreas.vue` (Nigerian states), `BrandPartners.vue` (no partners supplied), `FeaturedPackages.vue`, `ProjectShowcase.vue`, `Testimonials.vue` (unless approved ones exist). If the component is reused elsewhere, make it render nothing when its data is empty.

### 4.2 About

> **About GlowByZee**
> GlowByZee Aesthetics Clinic is a beauty, aesthetics and wellness business in the United Kingdom, dedicated to supporting clients who wish to prioritise self-care and explore treatments for their individual beauty and wellbeing goals.
>
> We aim to provide a welcoming, respectful and professional experience, with time taken to understand each client's needs and discuss suitable options. Our approach is centred on personalised care, clear communication and attention to client comfort.

- **Our Mission:** To provide thoughtful, personalised beauty, aesthetic and wellness services that encourage self-care and help clients feel confident, valued and well informed.
- **Our Vision:** To grow as a recognised and trusted beauty and wellness brand in the United Kingdom, known for professional standards, excellent client service and a commitment to ongoing learning and improvement.
- **Our Values:**
  - **Professionalism:** We aim to maintain high standards in our service and conduct.
  - **Safety:** Client wellbeing, appropriate assessment and safe practice come first.
  - **Integrity:** We value honest information and clear, realistic recommendations.
  - **Personalised care:** We recognise that every client has individual needs and preferences.
  - **Excellence:** We continually seek to improve the client experience.
- **What makes us different:** We believe beauty is personal. Our aim is to listen carefully, explain options clearly and help each client make informed choices. We want every visit to feel welcoming, respectful and tailored rather than one-size-fits-all.
- **Our commitment to quality and safety:** We are committed to operating in line with applicable UK requirements, maintaining appropriate qualifications, insurance, hygiene practices, client confidentiality and professional responsibilities. Treatments are offered only where relevant suitability and professional requirements are met.
- **Who we serve:** Our services are intended for adults interested in beauty, skin, body-care and wellness treatments. We aim to support clients who value personal attention, clear information and a welcoming service environment.
- **Brand promise:** We believe self-care should celebrate individuality. Our aim is not to change who you are, but to provide a supportive experience that helps you feel informed, cared for and confident.
- **Partnerships (small section, optional):** GlowByZee is interested in building positive professional relationships with beauty and skincare suppliers, qualified aesthetics and wellness professionals, corporate wellbeing organisations, training and professional development providers, and relevant business and community partners. Link to Contact.
- Remove the KUIT "company snapshot table" (RC number, incorporation date). **No team section** (no staff supplied). Delete or hide `TeamCard` usage.

### 4.3 Services overview

Intro: *"GlowByZee offers a range of beauty, skin, body-care and wellness services. Treatment availability and suitability are confirmed through the appropriate consultation and assessment."* Then the categories and treatments from section 6. Every treatment page and the overview footer carries the standard notice (section 5.3).

### 4.4 Contact

- Show: phone (click to call), WhatsApp button, email, Instagram, Facebook (if URL known), "United Kingdom".
- Keep the enquiry form (it posts to `PageController::submitContact`). Fields: name, email, phone, treatment of interest (dropdown from published services), message. Add a consent line: *"By submitting, you agree to us contacting you about your enquiry. See our Privacy Policy."*
- **Do not ask for health or medical information in the web form.** Add: *"Please don't include medical details here. Suitability is discussed during your consultation."*
- Remove the KUIT address, map, and hours. Keep Cloudflare Turnstile (`app/Rules/Turnstile.php`) if keys are configured; otherwise make sure the form still works without it.

### 4.5 Book (booking page)

`Booking/Create.vue` and `BookingController` were built for "installation" bookings. Relabel everything for **Book a Consultation / Appointment**: preferred treatment (from services), preferred date and time window, name, phone, email, notes. Remove installation-specific fields (site address, system size, state, and so on). Keep the reference-number flash and the WhatsApp follow-up link (`whatsapp_link`) pointing to `+447450031259`. Set the success message to: *"Thanks. We'll contact you to confirm your appointment."* The `/book-installation` route and its aliases should be renamed or redirected (`/book` stays the canonical URL; `/book-installation` and `/appointments` should 301 to it).

### 4.6 Wood Therapy (supplied marketing copy, use as the treatment page body)

> **Sculpt. Smooth. Glow.**
> Treat your body to the ultimate self-care experience with Wood Therapy at GlowByZee Aesthetics Clinic. Our relaxing maderotherapy treatment uses specialised wooden tools and massage techniques to support circulation, encourage lymphatic drainage and leave your skin feeling refreshed and smooth.
> Feel refreshed · Feel relaxed · Feel confident
> **Book your Wood Therapy session today.**

Instagram reel for reference (do not embed; link only if wanted): `https://www.instagram.com/reel/DebrqMDuvar/`
Hashtags for social use only: #GlowByZee #WoodTherapy #Maderotherapy #BodyCare #LymphaticDrainage

---

## 5. Wording rules and client-supplied content

The client supplied three sources: the **PDF profile**, the **four flyers/services wheel (images)**, and the **Wood Therapy post**. **All of them are approved client content and may be used.** Do not remove or hide any treatment or benefit statement the client supplied.

### 5.1 Treatments from the services wheel

The services-wheel image lists treatments that the PDF does not: *Botox, Dermal Filler, Lip Filler, Fat Dissolving Injection, Intramuscular Injection, Biotin, IV Therapy, Body Therapy.* The client supplied the wheel, so **include all of them** as treatments (section 6). Keep the copy to the treatment name, a short neutral description, and the standard notice (5.3). Do not invent details (no doses, brands, prices, durations, or results).

### 5.2 Benefits wording

Use the benefit lists from the three flyers (Facial Therapy, Cavitation, Waist Line) **as supplied** (section 6 reproduces them). Do not add claims the client did not supply (no numbers, no percentages, no guarantees of your own).

### 5.3 Standard notice (show on Services pages and the Book page)

> Treatment availability and suitability are confirmed through consultation and assessment. Treatments are offered only where relevant suitability and professional requirements are met. Our services are intended for adults. Results vary between individuals.

### 5.4 Other rules

- Do not claim CQC registration, doctors/nurses, accreditations or insurance details unless supplied. (The profile only says the business is committed to maintaining appropriate qualifications and insurance. Use that wording.)
- Do not use before/after images or testimonials unless supplied with consent.
- Log in `MIGRATION_NOTES.md` (for the client's information only, not a blocker) that advertising rules for injectable and prescription-only treatments are strict in the UK and that the client may want to review the wording of those pages.

---

## 6. Services catalogue (what to seed and show)

Rebuild `database/seeders/CatalogSeeder.php` from scratch. It currently **truncates** `services` and `service_categories` and inserts KUIT's five pillars and an equipment list. Keep the `DB::table(...)->insert([...])` structure and the field names (`category_id, name, slug, summary, body, hero_image, icon, benefits (json array), process (json array of {step,title,desc}), is_featured, is_published, sort_order`). Categories use `name, slug, description, icon, sort_order`.

### Categories (5)

| # | Category | Slug | Treatments |
|---|---|---|---|
| 1 | **Skin & Facial Care** | `skin-facial-care` | Facial Therapy · Skin Booster · Skin Tag Removal |
| 2 | **Injectables & Aesthetics** | `injectables-aesthetics` | Botox · Dermal Filler · Lip Filler · Fat Dissolving Injection · Intramuscular Injection |
| 3 | **Body, Contouring & Relaxation** | `body-contouring-relaxation` | Wood Therapy (Maderotherapy) · Body Therapy · Cavitation · Waist Line · Massage Therapy · Lymphatic Drainage · Foot Spa · Slimming Treatments |
| 4 | **Beauty & Personal Care** | `beauty-personal-care` | Waxing |
| 5 | **Wellness** | `wellness` | IV Vitamin Infusion Drip · IV Therapy · Biotin |

(The profile lists "Slimming treatments" under "Other Treatments"; here it sits under Body for a cleaner menu. Note that decision in `MIGRATION_NOTES.md`. If two wheel items overlap, such as "IV Therapy" and "IV Vitamin Infusion Drip", or "Body Therapy" and "Wood Therapy", you may merge them into one page and mention both names.)

### Treatment copy: facts per treatment

Write 2 to 3 sentences of body copy per treatment from the facts below, plus the standard notice. Each treatment gets `benefits` from the flyer lists where supplied. For `process`, use only: *Consultation → Suitability assessment → Treatment → Follow-up advice as appropriate*, or set `[]` and make sure the page hides the empty block.

**Facial Therapy** (flyer benefits, as supplied):
1. Deep Cleansing: Removes impurities and unclogs pores
2. Improved Circulation: Boosts blood flow for a healthy glow
3. Relaxation: Reduces stress and promotes calm
4. Hydration: Infuses skin with moisture and nutrients
5. Anti-Aging: Helps reduce fine lines and wrinkles
6. Customized Care: Tailored treatments for specific skin concerns

**Cavitation** (flyer benefits, as supplied):
1. Body Contouring: Shapes and slims targeted areas
2. Fat Reduction: Helps reduce stubborn fat pockets
3. Non-Surgical: No downtime, no pain
4. Skin Tightening: Stimulates collagen for firmer skin
5. Customizable: Tailored treatments for specific areas
6. Quick Results: Noticeable changes in a few sessions

**Waist Line** (flyer benefits, as supplied):
1. Slimmer Waist: Defines and slims the waistline
2. Improved Body Contour: Enhances overall body shape
3. Boosts Confidence: Makes clients feel more comfortable in their skin
4. Tightens Skin: Improves skin elasticity and firmness
5. Non-Invasive: No surgery or downtime required
6. Customizable Results: Tailored to individual body goals

Use British spelling when displaying (Customised, Anti-Ageing). Keep the meaning unchanged.

**Wood Therapy (Maderotherapy)**: section 4.6 copy. Also called "Body Therapy" on the wheel.

**Other treatments:** the PDF and wheel give names only (plus the qualifiers below). Keep those pages short and factual, and do not invent descriptions beyond what the treatment name plainly means.

| Treatment | Source and qualifier |
|---|---|
| Skin Booster | PDF + wheel |
| Skin Tag Removal | PDF: "where appropriately assessed" |
| Botox, Dermal Filler, Lip Filler, Fat Dissolving Injection, Intramuscular Injection, Biotin | Wheel |
| Massage Therapy, Lymphatic Drainage, Foot Spa, Waxing | PDF |
| Slimming Treatments | PDF: "subject to clinical suitability and applicable professional requirements" |
| IV Vitamin Infusion Drip / IV Therapy | PDF: "IV vitamin therapy and related wellness services, where clinically appropriate" |

`icon` values: check `resources/js/Utils/icons.js` and `resources/js/fontawesome.js` for the icons registered in the repo and **register any new FontAwesome icons there** (for example `spa`, `leaf`, `hand-sparkles`, `heart`, `droplet`, `gem`, `feather`, `shoe-prints`, `syringe`). Remove old icons (`ship`, `helmet-safety`, `truck`, and so on) only if nothing else imports them.

### Images for treatments

The four supplied JPEGs (`ai_readme/assets/`) are **finished social-media flyers** with the logo, headline, contact band and text burned into the image. **Do not use them as hero or card images** because the text would clash and be duplicated. Options in order of preference:
1. Ask the client for clean photos (add a `TODO`).
2. Use a branded tone-on-tone gradient (blush → cream) with the category icon as the card visual. This is the default for the first release.
3. If used at all, show the flyers only in a clearly labelled "Follow us on Instagram" strip, as small linked thumbnails.

Never hotlink stock photos, and never use the photos of identifiable people from the flyers elsewhere without client confirmation that they hold the licence.

---

## 7. Repo-specific change map

Everything below is where KUIT content lives today. Work through it top to bottom.

### 7.1 Central content and settings

| File | What to do |
|---|---|
| `resources/js/lib/kuitContent.js` | Rename to `glowContent.js`, update every import (`grep -rn kuitContent resources`). Rewrite exports. Delete `quickStats` numbers, `clientsServed`, `equipmentFleet`, `projectGallery`, `servicePillars` and Nigerian items. New exports: `company`, `values`, `trustPoints`, `serviceCategories`, `disclaimer` (section 5.3), `social`. Keep `company.phones` etc. as shape-compatible if components read them. |
| `database/seeders/SettingsSeeder.php` | Replace all keys with GlowByZee values (section 1). Remove `bank_*`, `vat_percent` (set `'0'` until client confirms VAT status), `coverage_scope` (set `'United Kingdom'`), `hours` (empty, hide where empty), and `hero_slides` (empty array; hero must render without slides). Add `instagram_url`, `facebook_url`, `whatsapp` = `+447450031259`. Set `company_profile_url` to `/docs/glowbyzee-company-profile.pdf`. **Check how `site.*` settings are shared in `HandleInertiaRequests.php` and add the new keys there too.** |
| `app/Http/Middleware/HandleInertiaRequests.php` | Update defaults (`'First Bank of Nigeria'`, `'KUIT LIMITED'`, etc.). Remove bank fallbacks. Share the new social keys. |
| `config/app.php` | `name` default `'GlowByZee'`, `timezone` → `'Europe/London'`. |
| `.env.example` | `APP_NAME="GlowByZee Aesthetics Clinic"`, `APP_LOCALE=en_GB` (or `en`), `APP_FAKER_LOCALE=en_GB`, `DB_DATABASE=glowbyzee` (currently `texas_loan`), `MAIL_FROM_ADDRESS="glowbyzeeglitz@gmail.com"`, `MAIL_FROM_NAME="GlowByZee Aesthetics Clinic"`, add `TURNSTILE_SITE_KEY=` / `TURNSTILE_SECRET_KEY=` (used by `config/services.php`). |
| `composer.json`, `package.json` | `name` → `glowbyzee-aesthetics`, `description` → `GlowByZee Aesthetics Clinic: Beauty, Aesthetics and Wellness (United Kingdom)`. Do not rename the PHP namespace. |
| `README.md` (root) | Currently stock Laravel. Replace with a short project README: what it is, requirements (PHP ≥ 8.2, Composer, Node, MySQL), setup commands (section 11), admin login note. |

### 7.2 Layout, navigation, SEO

| File | What to do |
|---|---|
| `resources/views/app.blade.php` | Default `<title>`: `GlowByZee Aesthetics Clinic \| Beauty, Aesthetics & Wellness in the UK`. Fix **both** `og:` blocks (lines ~32 to 57): `og:site_name` → GlowByZee, `og:locale` → `en_GB`, default description and image. Check font links. Add `theme-color` meta in burgundy. |
| `resources/js/Components/SeoHead.vue`, `app/Services/Seo/SeoData.php` | Replace KUIT defaults. |
| `app/Services/Seo/JsonLdBuilder.php` | Replace `organization()` and `localBusiness()`. Use type **`BeautySalon`** (schema.org) for the local business (or `HealthAndBeautyBusiness`). Fields: `name`, `url`, `logo`, `image`, `telephone: +447450031259`, `email`, `sameAs: [instagram, facebook-if-known]`, `areaServed: 'GB'`, `address: { addressCountry: 'GB' }` only (no street address, no locality). **Remove `priceRange` ('₦₦₦₦'), `openingHoursSpecification`, `identifier` (RC number).** Update `service()` to use `GBP`/no price. |
| `app/Http/Controllers/Public/*.php` | Every `new SeoData(title:..., description:...)` contains KUIT/Nigeria copy (Home, Service, Page, Product, Project, Quote, Booking, Blog controllers). Rewrite each. Page titles: `{Page} \| GlowByZee Aesthetics Clinic`. Descriptions ≤ 160 characters, no medical claims. |
| `resources/js/Components/Navigations/Navbar.vue` | Remove: top bar with secondary phone and KUIT email, `/equipment`, `/projects` (unless Gallery kept), company-profile link (unless kept), "Request a Quote". Add: Treatments dropdown built from `categories`, **Book a Consultation** CTA → `/book`, Instagram icon. Fix the hard-coded `alt="KUIT LIMITED"` and the hover colour `hover:text-amber-400`. Keep the `/login` link out of the public header (staff can use `/login` directly). |
| `resources/js/Components/Footer.vue` | Logo, tagline, quick links, contact (phone, WhatsApp, email, "United Kingdom"), social icons (Instagram, Facebook), legal links (Privacy, Terms, Cancellation if present), and the copyright line. Remove RC number. |
| `resources/js/Components/WhatsAppButton.vue`, `MobileStickyBar.vue`, `Utils/whatsappLinkGen.js` | Point to `+447450031259`. Change prefilled text to e.g. *"Hello GlowByZee, I'd like to book a consultation."* Mobile sticky bar: **Call · WhatsApp · Book**. |
| `resources/views/sitemap.blade.php`, `SitemapController` | Only list pages that still exist. |
| `public/robots.txt` | Disallow `/dashboard`, `/admin`, `/invoices`, `/i/`, `/login`. |

### 7.3 Pages and components

| File | What to do |
|---|---|
| `Pages/Home.vue` + `Components/Home/*` | See 4.1. `HeroSection.vue` (226 lines) is the largest; strip the slide logic only if it breaks without slides. It must render a good static hero with `heroSlides = []`. `ServicePillars.vue` becomes the category grid. `WhyChooseUs.vue` → values. `ProcessSection.vue` → "What to expect". |
| `Pages/About.vue` | See 4.2. |
| `Pages/Contact.vue` | See 4.4. |
| `Pages/Services/Index.vue`, `Pages/Services/Show.vue` | Show the 5 categories → treatments. Show the standard notice. Replace the product, project and FAQ sidebars with: Book CTA + WhatsApp. Remove "Related packages/products" blocks. |
| `Pages/Booking/Create.vue` | See 4.5. |
| `Pages/Quote/Create.vue` | Either delete and redirect `/request-quote` and `/quote` to `/book`, or relabel as "Enquiry". Pick one and note it. |
| `Pages/Equipment/*`, `Pages/Packages/*`, `Pages/Commerce/*`, `Pages/MaintenancePlans/*`, and the matching controllers, models, migrations (`create_commerce_tables`) and `MaintenancePlanSeeder`, `ProductSeeder`, `ClientSeeder` | **Remove** (or at minimum unroute and unlink). Because migrations are already in the repo, prefer leaving the migration files in place and just not seeding or exposing them. Do **not** edit old migrations that may already have run in someone's database. |
| `Pages/Projects/*` | Gallery rules in section 3. |
| `Pages/Testimonials.vue`, `Components/Home/Testimonials.vue`, `Cards/ReviewCard.vue` | Zero seeded content. Hide when empty. |
| `Pages/FAQ.vue` | Only populate from supplied facts, for example: "Who are your services for?" (adults), "How do I know a treatment is suitable?" (consultation and assessment), "How do I book?" (phone, WhatsApp, email, form). Otherwise hide. |
| `Pages/Legal/Show.vue` + `PageController::legal()` (line ~147) | Currently Nigerian NDPA privacy text, warranty and refund. See section 9. |
| `Pages/Auth/*`, `Layouts/AuthenticatedLayout.vue` | Staff dashboard. Update branding strings only (`grep kuit`). Keep functionality. |

### 7.4 Seeders and data

| File | What to do |
|---|---|
| `CatalogSeeder.php` | Rebuild per section 6. Remove equipment/product seeding. |
| `UserSeeder.php`, `StaffSeeder.php` | Replace `@kuitltd.com` emails with `@glowbyzee.example` placeholders (or the client's Gmail for the super admin) and **read passwords from env** (for example `env('SEED_ADMIN_PASSWORD')`) or generate and print a random one. **Never ship `admin123`.** |
| `TestimonialSeeder.php`, `BlogAndNewsSeeder.php`, `UpdateNewsMediaSeeder.php`, `PartnerSeeder.php`, `ClientSeeder.php`, `MaintenancePlanSeeder.php`, `ProductSeeder.php` | Remove from `DatabaseSeeder` and delete the files (or empty them). No fake content. |
| `StatesSeeder.php`, `app/Models/State.php`, `app/Enums/StatesEnums.php`, `BankNameEnums.php`, `OccupationEnums.php` | Nigerian states and banks. Not needed by the public site. Remove from `DatabaseSeeder`. If something still depends on them (check the invoice and booking code), keep the file but stop seeding Nigerian data into UI. |
| `InvoiceSeeder.php` | See section 8. |
| `DatabaseSeeder.php` | Final list: `UserSeeder, StaffSeeder, CatalogSeeder, SettingsSeeder` (plus invoice seeders if you keep that module). |

### 7.5 Legacy leftovers to purge

- `tests/Unit/SolarSizingCalculatorTest.php`, `tests/Feature/SolarCalculatorTest.php`, `tests/Fixtures/solar_calculator_cases.json`: leftover solar-company tests. Delete them (confirm nothing imports them).
- Update `tests/Feature/*` assertions that mention KUIT, Nigeria, Naira, installation, or equipment. Run the suite (section 11) and make it green.
- `storage/` and `public/storage`: do not commit uploaded KUIT media. Check `.gitignore`.

---

## 8. Invoice module (decision required)

The repo includes a full invoice system (`app/Services/Invoice/*`, `app/Actions/Invoice/*`, `Pages/Invoices/*`, `resources/views/invoices/*`, `InvoiceSeeder`). It is internal staff tooling and is not part of the public site.

**Default decision: keep it, convert it to GBP, and ask the client later whether they want it.** Do not delete it unless the user says so.

If keeping:
- Currency symbol `₦` → `£`, code `NGN` → `GBP`. Files: `app/Helpers/Helpers.php`, `resources/js/Utils/formatCurrency.js`, `resources/js/Composables/useNaira.ts` (rename to `useCurrency.ts`), `InvoiceCalculator`, and the invoice Blade templates.
- `app/Services/Invoice/NairaInWords.php` (+ `tests/Unit/Invoice/NairaInWordsTest.php`): convert to "pounds and pence" (rename `CurrencyInWords`), or drop "amount in words" from the templates and delete both.
- VAT: set the default to **0** and keep it configurable. The client has not said whether they are VAT-registered.
- `Business` model / `BusinessProfileController`: update the profile defaults (name, tagline, phone, email, no `rc_number`, no TIN, no bank accounts).
- `InvoiceSeeder.php` (573 lines): remove KUIT customers and line items; seed a minimal catalogue only from the treatment list **without prices**, or seed nothing.
- Bank details on invoices: leave blank, to be entered by the client in the admin UI.

If removing: delete the invoice routes, controllers, actions, services, models, views, Vue pages and components, tests, the `/i/{token}` routes, the `README_INVOICE_GENERATOR.md`, and the dashboard links. Keep the migrations.

---

## 9. Legal pages (UK)

`PageController::legal()` and `Pages/Legal/Show.vue` contain Nigerian-law content (NDPA 2023, warranties, refunds). Rewrite:

- **Privacy Policy** (`/privacy-policy`): UK GDPR and Data Protection Act 2018. Controller: GlowByZee Aesthetics Clinic, contact `glowbyzeeglitz@gmail.com`. Data collected via the site: contact form and booking form (name, email, phone, message, preferred treatment), WhatsApp enquiries, basic analytics/cookies if any (list only what the site really uses). State purposes, retention (TODO if unknown), rights (access, rectification, erasure, restriction, portability, objection), and the right to complain to the ICO. Say health information is **not** collected through the website forms.
- **Terms of Service** (`/terms`): short and plain. Treatments are subject to consultation and suitability; availability not guaranteed; website content is general information, not medical advice; adults only.
- **Cancellation Policy** (`/cancellation-policy`, replacing `/refund-policy`): **no policy supplied. TODO.** Do not invent notice periods or fees. Hide the page and footer link until the client provides it.
- **Remove** `/warranty`.
- Add a visible *"Draft. To be reviewed by the client/solicitor"* note in `MIGRATION_NOTES.md` (not on the public page).

---

## 10. Client assets (put these in `ai_readme/assets/` before starting)

| File | What it is | Use |
|---|---|---|
| `GlowByZee_Company_Profile_Brochure.pdf` | 4-page company profile | Source of truth for copy. Copy to `public/docs/glowbyzee-company-profile.pdf` for the optional download. |
| `glowbyzee-logo.png` | Logo, cropped, 1318×903, white background | Section 2 |
| `1797463560771_WhatsApp_Image_2026-11-28_at_13_14_47.jpeg` | Flyer: **Facial Therapy** (benefits list) | Content source only (5.2) |
| `1797463567326_WhatsApp_Image_2026-11-28_at_13_14_47__1_.jpeg` | Flyer: **Cavitation** | Content source only |
| `1797463574016_WhatsApp_Image_2026-11-28_at_13_14_48.jpeg` | Flyer: **Waist Line** | Content source only |
| `1797463582183_WhatsApp_Image_2026-11-28_at_13_14_48__1_.jpeg` | **Services wheel**, the list of all treatments including the injectable treatments | Content source (5.1). Include every item. | |

Rename the four JPEGs to `flyer-facial.jpeg`, `flyer-cavitation.jpeg`, `flyer-waistline.jpeg` and `services-wheel.jpeg` and update this table.

---

## 11. Setup, build and verification

```bash
cp .env.example .env
composer install
php artisan key:generate
# set DB_* in .env (MySQL), then:
php artisan migrate:fresh --seed
npm install
npm run build        # must succeed with no errors
php artisan test     # must pass
php artisan serve    # then check manually
```

Note: `CatalogSeeder` truncates `services` and `service_categories` and uses `SET FOREIGN_KEY_CHECKS`, which is MySQL-specific. Tests may run on SQLite (`HomeController` has a SQLite branch), so keep both working.

### Acceptance checklist

- [ ] `grep -rIi -E "kuit|nigeria|naira|₦|effurun|warri|excavator|marine|oil ?& ?gas|solar|texas_loan|RC 806865|kuitltd" --exclude-dir={node_modules,vendor,.git} --exclude=*lock* .` returns **nothing** except deliberate, noted exceptions (old migration file names/comments).
- [ ] Browser tab title, favicon, OG image, JSON-LD and `<meta>` tags are GlowByZee everywhere (view source on `/`, `/about`, `/services`, a treatment page, `/contact`, `/book`).
- [ ] Logo shows in header, footer, login page, invoices (if kept), emails. No KUIT logo remains in `public/` or `resources/images/`.
- [ ] No navy/amber/KUIT colours remain; contrast passes AA on buttons, links and body text.
- [ ] Home renders correctly **with zero** testimonials, partners, projects, hero slides and blog posts (no empty headings, no errors).
- [ ] Every treatment in section 6 (including the wheel items) has a published page and appears in the Treatments menu.
- [ ] Flyer benefit lists appear as supplied (British spelling) and no extra claims were added.
- [ ] Phone link, WhatsApp link, email link, Instagram link all work and use the correct number and handle.
- [ ] Contact and booking forms submit successfully, show the success message, and store a record.
- [ ] No prices, hours, address or team members are displayed.
- [ ] Mobile (375 px) check on Home, Services, a treatment page, Contact and Book: no horizontal scroll, tap targets ≥ 44 px, the sticky bar works.
- [ ] Default `admin123` passwords are gone.
- [ ] `npm run build` and `php artisan test` pass.
- [ ] `MIGRATION_NOTES.md` is rewritten and lists all open questions.

---

## 12. Open questions to log in `MIGRATION_NOTES.md` for the client

1. Business address, city/postcode (or confirm the clinic is mobile/by appointment only), and opening hours.
2. Facebook page URL; website domain; any other social accounts (TikTok, WhatsApp Business link).
3. Optional: confirm who administers the injectable treatments and whether the client wants to publish qualification or insurance details on those pages.
4. Cancellation / deposit policy; treatment price list (and whether to show prices).
5. Is the business VAT-registered? Legal entity name / company number (for the footer and invoices).
6. Clean, licensed photography of the clinic and treatments; transparent PNG/SVG logo; photos of the owner/team if they want an "About the founder" section.
7. Do they want the invoice module? Do they want a blog? (If yes, who writes it.)
8. Real client reviews they are happy to publish (with consent).
9. Which email should receive form submissions (set `MAIL_*` and the notification recipient).

---

### Final reply format (what you tell the user when you are done)

Reply with: (1) a short summary of what changed; (2) what you removed or hid; (3) the open questions from section 12; (4) exact commands to run the site; (5) anything you were not able to verify.
