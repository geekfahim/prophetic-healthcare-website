# Website CMS and SEO progress

## Phase 01 — Admin Foundation

**Implemented and verified in isolation.** The owner approved proceeding directly with Phase 01. Activation on the configured MySQL database remains pending.

### Scope and baseline

- Laravel 13.48, PHP 8.4, MySQL, file sessions and file cache. The only existing application migration creates inquiries. Live schema inspection failed with MySQL error 1045.
- Public routing uses SetLocale and config/prophetic.php. Preserve the 20 existing routes, bilingual pages, shared frontend layout, public assets, service cards, survey, branch and practitioner partials. No public templates or booking flows changed.
- The existing Vite config referenced missing starter files. The admin bundle now builds separately to public/build/admin. Bootstrap 5, Bootstrap Icons and Popper provide the responsive navigation. SortableJS is deferred until drag-and-drop is needed.
- No admin UI reference file was found. The layout follows the written horizontal navigation specification. Future modules are disabled pending their own phases.

### Completed and changed files

- Admin-only session guard, separate accounts, validation, CSRF, five login attempts per minute, session renewal and POST logout. No public registration.
  - app/Providers/AppServiceProvider.php, app/Models/Admin.php, bootstrap/app.php
  - app/Http/Controllers/Admin/SessionController.php, app/Http/Requests/Admin/LoginRequest.php, app/Http/Middleware/AdminLocale.php
  - routes/admin.php, routes/web.php
- Initial account creation uses environment values and stores a password hash. Repeating the seeder for the same email leaves its credentials unchanged.
  - config/admin.php, .env.example, .gitignore
  - database/migrations/2026_12_22_000000_create_admins_table.php, database/seeders/AdminSeeder.php, database/seeders/DatabaseSeeder.php
- Bangla and English login, dashboard, public preview links, horizontal dropdowns and mobile navigation.
  - resources/views/admin/{layout,login,language,navigation,dashboard}.blade.php
  - lang/{bn,en}/admin.php, resources/admin/admin.css, resources/admin/admin.js
  - package.json, package-lock.json, vite.config.js
- Tracking in docs/PROGRESS.md.

### Verification

- npm run build passed. Pint passed on the new PHP sources. Impeccable reported no findings on the admin templates and assets.
- php artisan route:list passed with 24 routes including four admin routes.
- Plain php artisan test stops because the existing phpunit.xml references missing tests/Unit and tests/Feature directories. A temporary targeted Artisan suite passed 4 tests and 84 assertions using SQLite in memory, including all 26 localized public pages. No test files were added to the repository.
- A disposable MySQL 8.0.33 instance on a private socket verified migrations, missing credential rejection and repeat seeding without password changes. Chrome verified guest redirects, rejected invalid login, successful authentication, missing CSRF rejection, throttling, no registration, no-store dashboard, dropdowns, mobile collapse and logout. The temporary server was stopped.

### Activation and next steps

1. Correct the local MySQL connection privately. The configured server rejected authentication. No application database migrations or seeds were applied there. The original .env remains unchanged.
2. Supply ADMIN_NAME, ADMIN_EMAIL and a unique ADMIN_PASSWORD of at least 16 characters and at most 72 bytes in the private environment. Keep production debug off and use secure cookies over HTTPS.
3. Run php artisan config:clear and php artisan migrate:status. Review pending migrations, then run php artisan migrate and php artisan db:seed --class=AdminSeeder. Remove the temporary seed password from the environment after initial creation and refresh any config cache.
4. On a fresh checkout run npm ci and npm run build. Open /admin/login and verify access to /admin.
5. The revised requirements move global settings to Phase 04. The owner explicitly approved Phase 02A only.

## Phase 02A — SEO for existing Blade pages

**Implemented and verified in isolation.** No Phase 02B work has started.

- Admin → SEO → Page SEO at /admin/seo/pages lists 13 existing pages with separate Bangla and English records. The overview shows the counts of localized pages, saved records and noindex settings.
- Admin authentication, route allowlists, CSRF and server-side validation protect editing. The page and locale come from the route. Metadata is escaped. Empty fields use the existing translation defaults, then Open Graph and Twitter inherit in that order.
- The original public routes, canonical links, hreflang and visible frontend remain in place. An optional unique localized slug opens a secondary path for non-home pages. Replacing or clearing a slug retires that alias. No redirects are created. Existing path changes and canonical management are outside this sub-phase.
- Public pages retain default metadata without the table or during a database connection failure. Overrides including noindex are unavailable during outages. The configured MySQL account still fails with error 1045. No changes were made to .env or the configured database. After access is restored, review pending migrations and run php artisan migrate before using the editor.

### Changed files

- database/migrations/2026_12_22_010000_create_page_seos_table.php, app/Models/PageSeo.php
- app/Http/Controllers/Admin/PageSeoController.php, app/Http/Requests/Admin/PageSeoRequest.php, app/Http/Controllers/PageController.php
- routes/admin.php, routes/web.php
- resources/views/admin/{navigation,language,seo/index,seo/edit}.blade.php
- resources/views/layouts/frontend.blade.php, resources/views/pages/metadata.blade.php
- lang/{bn,en}/seo.php, docs/PROGRESS.md

### Targeted verification

- Temporary Artisan test passed 46 assertions covering access, edit routes, Bangla slug resolution, duplicate/reserved slugs, length limits, localized metadata, escaping, inheritance, noindex and clearing overrides. No full suite or committed test files.
- Isolated MySQL 8 and Chrome passed migration, page listing, bilingual editing, mobile width, Bangla slug and survey metadata checks. The disposable server was stopped.
- PHP formatting and SEO routes passed. Impeccable reported no findings but could not resolve the existing Blade stylesheet helper for color checks.

**Next approval required** — Phase 02B, social share image uploads and SEO previews.

## Local admin activation

- MySQL access is restored. All three migrations were already applied. Ran AdminSeeder and verified one matching account, name and password hash. This supersedes the earlier database activation blockers.
- Corrected config/admin.php to read environment keys. Updated the private .env and .env.example, database/seeders/AdminSeeder.php, routes/admin.php, app/Http/Controllers/Admin/SessionController.php and resources/views/admin/login.blade.php.
- Temporary ADMIN_LOGIN_PREFILL is restricted to local development on approved loopback hosts. Checked local prefill, blank remote and production forms, no-store responses and 28 routes.
- Before sharing the site, disable prefill and rotate the temporary account password. Rerunning the seeder does not overwrite an existing password. Phase 02B remains pending.

## Phase 02B — Social share images and SEO previews

- Added a localized social image and required alt text to the Page SEO editor. Each locale uses its homepage image when the page has no override. Without either image, the public page omits image metadata and uses a Twitter summary card.
- Live previews show the canonical search result, noindex warning, Open Graph and X/Twitter. Previews approximate actual platforms. No preview data is sent to external services.
- Admin-only JPEG, PNG and WebP uploads are limited to 5 MB and 4096 px per side. Recommended size is 1200 × 630 px. PHP GD re-encodes images as JPEG on white, dropping original metadata and filenames. Keep storage/app/private/seo-images persistent. Only those generated image URLs are publicly served. Replacements use new URLs and old files are removed after database updates.
- Changed database/migrations/2026_12_22_020000_add_share_image_to_page_seos_table.php, app/Models/PageSeo.php, app/Services/SeoImage.php, app/Http/Controllers/Admin/PageSeoController.php, app/Http/Requests/Admin/PageSeoRequest.php, routes/web.php, resources/views/admin/seo/{edit,previews}.blade.php, resources/views/pages/metadata.blade.php, resources/admin/{admin.css,admin.js,seo.js}, lang/{bn,en}/seo.php and docs/PROGRESS.md.
- Targeted temporary Artisan check passed 44 assertions using in-memory SQLite and fake storage. Covered authentication, file validation, required alt text, public delivery, per-language fallback, replacement and removal. Admin Vite build, Pint, Impeccable and route listing passed (29 routes). Chrome verified live updates, noindex warning, image decoding and mobile width using an isolated database. No sample content was saved to the project database.
- Activation pending. Automatic permission review timed out twice before the configured MySQL migration could run. Explicit approval requested for php artisan migrate --path=database/migrations/2026_12_22_020000_add_share_image_to_page_seos_table.php. Verify activation before using the save action.
- Phase 02C (sitemap, robots.txt, canonical and hreflang) has not started and needs separate approval.

## Phase 04 — Global website settings

- Added the website_settings migration and model, admin-only GET/PUT routes, WebsiteSettingController, bilingual Bootstrap settings forms, and active links under Settings. Each section saves independently. Unconfigured values use the existing config/prophetic.php defaults.
- General controls bilingual public names, logo alt text, copyright and fallback SEO titles. Contact controls both branches' shared phone number, optional WhatsApp override and optional public email. Social Media manages Facebook, YouTube and the existing video reviews destination. Empty optional profiles are hidden. Phone fields accept Bangla and Latin digits.
- Updated PageController, PageSeo, the public layout and homepage, admin navigation, and lang/{bn,en}/settings.php. No appointment system, branch editor, media library or unrelated SEO migration included.
- Verification limited to source review and admin settings route listing (GET and PUT registered). No tests run at the user's request.
- Activation blocked. The sandbox denied MySQL access and both automatic approval reviews timed out. The editor displays a pending notice until the table exists. Request explicit approval for php artisan migrate --path=database/migrations/2026_12_22_040000_create_website_settings_table.php. Phase 05 (media library) requires separate approval.

## Phase 05 — Media library

- Added an authenticated media library with uploads, a paginated gallery, per-image Bangla and English alt text, and reversible archiving. Archived images keep their public URLs so published content can still display them.
- Accepts JPEG, PNG and WebP up to 5 MB and 4,096 pixels per side. The library uses the SEO raster encoder to store re-encoded JPEGs under generated identifiers on the local storage disk.
- Verified Laravel media routes and admin authentication middleware, PHP syntax and Blade compilation. No tests run at the user's request.
- Next phase is Phase 06, page management. Editing sections of existing public pages comes in Phases 07–09.
- Phase 04 follow-up: the targeted MySQL migration command reported “Nothing to migrate.” The separate schema/status inspection was blocked by automatic permission review.
- Activated Phase 05 on local MySQL. The targeted media_assets migration completed successfully.

## Phases 06–09 — Page management, builder, homepage, and inner page editing

- Phase 06 adds Website → Pages. Existing routes are listed alongside custom pages at /{locale}/p/{slug}. Drafts and published snapshots are stored separately, and revisions guard against overwriting a newer edit. Draft previews require admin authentication and send no-store and noindex.
- Phase 07 adds a registered section builder for text lists, image-and-text blocks, and calls to action. Sections support repeatable instances, duplication, removal, visibility, ordering, language, layout and background options. Reordering uses keyboard-accessible up/down controls.
- Phase 08 adds editable homepage copy and a media-backed hero image. Existing homepage sections below the hero can be reordered or hidden while preserving the Blade design. Uploads come from the Media Library.
- Phase 09 adds copy and hero overrides to existing inner and service pages, plus supplemental sections. The survey question flow and existing service navigation are preserved. Dedicated service records and independent editors for content types are outside this implementation.
- Public templates use their existing text and images until changes are published. Unpublishing a built-in page restores its Blade defaults. Custom pages use noindex until custom-page SEO is available.
- Verification covered route listing, PHP and JavaScript syntax and Blade compilation. No tests run at the user's request.
- Local activation is blocked. The sandbox denied the MySQL connection and both automatic approval reviews for the targeted migration timed out. The admin index shows the pending status and built-in pages continue to render their existing content. Activation command: php artisan migrate --path=database/migrations/2026_12_22_060000_create_cms_pages_table.php.
- Remaining Priority 4 work includes separate service/content entities, navigation/header/footer management, blog publishing, dedicated FAQ/testimonial/practitioner/branch management, external booking links, and permissions, audit and caching.

## CMS editor — Live preview and section visibility

- Added an authenticated, CSRF-protected live preview endpoint that renders current form values through the public Blade templates without saving. Admins can switch languages and desktop or mobile widths inside the editor. Embedded previews show the layout with scripts disabled. Saved draft preview links retain the interactive frontend.
- Added eye and eye-slash toggles to homepage sections and additional sections. The preview updates after a visibility toggle or section reordering, duplication and removal.
- Verified admin route middleware, Blade compilation and JavaScript syntax. No tests run. This feature uses the Phase 06 CMS table and adds no migration.

## Phase 10 — Navigation, header and footer

- Added Website → Navigation, header and footer with Bangla and English labels, ordering and eye toggles for the main menu, Services dropdown and footer quick links. Header and footer logo overrides use the Media Library. Booking button labels and footer headings can be edited without changing their URLs.
- Reused the read-only desktop/mobile live preview for unsaved edits. Publish saves one validated layout settings record. Default labels, destinations and ordering reproduce the shipped site when there is no override.
- Uses the existing Phase 04 settings table. No new migration. Verified admin route middleware, PHP formatting, Blade compilation, and JavaScript syntax. No tests run.
- Next CMS phase is Phase 11, blog management.

## Public content refresh

- Used the reference site’s service descriptions and sections 01–08 of docs/website_content.md for Bangla and English default copy on the homepage, Hijama, massage, Ruqyah, FAQ and guide cards. Content draws on the approved descriptions and avoids archive material and source prices.
- Replaced fixed session schedules and unsupported treatment claims in the edited sections. Kept the owner-supplied branch addresses, shared contact number, existing URLs and original frontend layout. Existing published CMS overrides keep precedence.
- Validated both translation JSON files, route listing and Blade compilation. No tests run.

## Service detail design refresh

- Rebuilt the Ruqyah, Hijama and massage routes around one service detail template with a branded hero, section links, an overview and highlights, service cards, a four-step process, branch booking and relevant FAQs. Kept the existing service fragment URLs, CMS hero overrides and editable bilingual copy.
- Used the supplied visual reference as a structure guide and the project’s existing imagery, colors and components. Branch booking cards use existing addresses and booking routes. The reference package prices and durations were excluded.
- Inspected all three detail pages on the local site and visually reviewed the Ruqyah hero. Route listing, Blade compilation and translation key checks passed. No test suite run.

## Service detail reference layout refinement

- Followed the visual hierarchy of the supplied reference more closely. Added a dark illustrated Ruqyah hero, four-item service strip, verse and service facts panel, highlights band, image-and-options split, connected process, three booking cards and a left-aligned booking banner. The existing booking data and CMS image overrides still apply.
- Reviewed the rendered Ruqyah hero and booking banner in the local browser. Route listing and Blade compilation passed.

## Matching service heroes and acupuncture

- Extended the Ruqyah arch hero treatment to Hijama and massage with new optimized WebP illustrations and kept the existing CMS image override. All three use the same details structure.
- Added a separate bilingual Acupuncture page and Services dropdown item. It uses the shared details template and distinguishes acupuncture from acupressure, with an NCCIH source link. Clinic availability and fee are handled through booking enquiries.
- Added acupuncture to the appointment form and passed the selected service from all service pages. Verified the three affected pages and the preselected acupuncture form in the local browser. Route listing and Blade compilation passed.

## Ruqyah supplements catalog

- Added a Bangla and English storefront at /{locale}/ruqyah-supplements. The Services dropdown and homepage supplement links lead to the new page. The reference catalog supplied nine product names, listed sizes and prices. The page asks customers to confirm prices, stock and delivery when ordering.
- Added nine illustrative, optimized WebP product images. The page uses the existing Media Library hero override and bilingual CMS copy fields. Each product opens a WhatsApp message draft that includes the product and pack size when supplied.
- Verified both language pages, responsive catalog layout and product-specific WhatsApp links in the local browser. No order messages sent and no test suite run.

## Ruqyah survey question editor

- Added the admin survey editor with the original seven bilingual categories, 70 question placements and three default answers. Admins can add, duplicate, reorder, hide or remove categories and manage questions. Answers may inherit the shared list or use a custom list per question.
- The editor uses independent draft and published definitions in the existing website_settings table. Verified the initial draft save on local MySQL. Preview links require an admin session. Published definitions render through the existing bilingual survey and preserve its local-only answers and guidance. Answer categories feed the existing counts. No diagnostic scoring was added.
- Verified route middleware, Blade compilation, JavaScript syntax and the full 10-question flow with answer totals and review. No automated test suite run.
