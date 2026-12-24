# Build Tasks for AI (run in order, one per chat)

---

## Task 1 — Project setup
```
Create a new Laravel 12 project in this folder (if not already created) with SQLite, and set up:
- config/prophetic.php (brand name "Prophetic Healthcare", locales bn/en default bn, social links, disclaimer keys)
- .env.example with SITE_EMAIL and APP_LOCALE=bn
- league/commonmark installed
Follow .cursor/rules. Show the exact commands I must run.
```

## Task 2 — Multi-language foundation
```
Implement bilingual routing per .cursor/rules/10-i18n.mdc:
SetLocale middleware, {locale} route prefix (bn|en), "/" redirect by cookie/Accept-Language,
language switcher that keeps the same page, hreflang + canonical tags in the layout,
lang/bn.json and lang/en.json with nav/cta/footer keys, a bn_digits() and money() helper,
and a test that fails if bn.json and en.json keys differ.
```

## Task 3 — Branches
```
Implement branches per .cursor/rules/20-branches.mdc: migration, model, seeder (Gazipur data from the rule file,
Dhaka with empty TODO fields hidden in UI), branches index/show pages, branch selector in header remembered by cookie,
footer listing both branches, Google Map embed only when a URL exists.
```

## Task 4 — Services and packages
```
Create Service and Package models/migrations and a PackageSeeder that reads docs/content/packages.json.
Services (slugs): hijama, dry-cupping, fire-cupping, massage-cupping, acupressure, full-body-relaxation, ruqyah.
Build /{locale}/services (grid) and /{locale}/services/{slug} with a responsive package table
(desktop table, mobile cards), "from ৳X" for ranges, per-session price and session count.
Show the therapy notice from docs/content/disclaimer.md under packages that carry a note.
```

## Task 5 — Layout, design system, home page
```
Build resources/views/layouts/app.blade.php, public/css/site.css and public/js/site.js following
.cursor/rules/30-design.mdc. Then build the home page in the section order given there.
Use translation keys for every string. Add the sticky mobile bar (Call, WhatsApp, Book) that uses the selected branch.
```

## Task 6 — Markdown content pages
```
Build a ContentRepository that loads resources/content/{locale}/{section}/{slug}.md (front matter: title, description, reviewed)
and renders it with CommonMark. Route: /{locale}/ruqyah/{slug} and /{locale}/learn/{slug}.
Wrap Arabic text in <span lang="ar" dir="rtl" class="ar">. Fall back to the other locale if a file is missing and show a small language note.
Then read docs/content/source-bn.md and docs/content/CONTENT_MAP.md and create the Bangla markdown files listed there
WITHOUT changing the Bangla wording (formatting only). Put the disclaimer from disclaimer.md on top of the signs page.
```

## Task 7 — English translations
```
Create English versions of every Bangla markdown file in resources/content/bn/ under resources/content/en/.
Translate faithfully, keep Arabic text and hadith references verbatim, add reviewed: false in front matter,
add no new claims. List any unclear passages in docs/OPEN_QUESTIONS.md.
```

## Task 8 — Appointment booking
```
Build the booking page and form per .cursor/rules/00-project.mdc and 40-content-safety.mdc:
fields: name, phone (BD format validation), branch (required), service (select), preferred date (optional), preferred time slot (optional),
patient gender (for therapist matching), message, consent checkbox, honeypot.
Form Request validation with bn/en error messages, throttle 5/min, saves to appointments, success flash,
and a confirmation page that offers a WhatsApp link to the chosen branch. Include the pre-booking screening note.
Add feature tests (valid submit, missing branch, honeypot, throttle).
```

## Task 9 — Admin to view appointments
```
Add a minimal protected admin area (Laravel auth, one admin user created by an artisan command) to list/filter appointments
by branch, status (new, contacted, booked, done, cancelled), date; allow status updates and CSV export.
No public registration. Keep it plain Blade, no admin package.
```

## Task 10 — Self-diagnosis, audio, supplements, blog
```
Build four simple sections, each with bn/en text:
1) /ruqyah/self-diagnosis: a 10-question checklist (JavaScript, nothing stored by default). Result text must follow
   40-content-safety.mdc: no verdicts, advise doctor + ruqyah practitioner, booking link. Questions come from lang files.
2) /audio: list from an `audios` table (title_bn/en, url or mp3 path), HTML5 audio player.
3) /supplements: list from a `supplements` table (name, description, price TODO) with WhatsApp order button per branch.
4) /blog: posts table with bn/en title/body, pagination, SEO tags.
```

## Task 11 — SEO, performance, accessibility
```
Add sitemap.xml (both locales), robots.txt, Open Graph tags, LocalBusiness JSON-LD per branch (only verified fields),
image lazy-loading, caching of config/routes in production notes, and run an accessibility pass
(landmarks, focus, contrast, form labels). Report what you changed.
```

## Task 12 — Final QA
```
Run a full QA: every route in bn and en returns 200, no missing translation keys, no hard-coded phone numbers in views,
no "TODO" visible on public pages, prices match docs/content/packages.json, disclaimer visible on all pages,
Arabic spans have lang/dir. Output a checklist of remaining items for the owner.
```
