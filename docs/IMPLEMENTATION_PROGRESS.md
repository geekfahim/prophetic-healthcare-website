# Implementation progress

## Welcome Audio

- Settings → Welcome Audio controls enablement, page scope, repeat frequency, volume and interaction delay. Initial settings retain the existing greeting, homepage scope, 24-hour frequency and 60% volume.
- The editor previews the default greeting, Media Library audio and selected MP3/WAV uploads before saving. Uploads are capped at 2 MB. Removing or replacing the active greeting keeps previous uploads available in Media Library.
- Public playback uses native audio and loads the clip only when playback is attempted. Autoplay starts from an eligible interaction, and delayed playback can retry on the next interaction if the browser blocks it. Compact controls remember pause and mute preferences locally.
- Applied the Media Library audio migration locally. Verified upload, detachment, Media Library reuse and page scope in isolated SQLite. Checked player delay, lazy loading, repeat suppression and mute persistence with a focused JavaScript harness. Verified routes and Blade compilation. The full test suite was not run.

## Weighted Ruqyah surveys

- Migrated the existing topics into independent surveys and kept the original settings for recovery. Existing questions start with weight 1 and a single neutral 0–100 result range. The public survey address and question layout remain in use.
- The survey editor supports draft, bilingual preview, publishing, reordering, duplication and visibility. Configure Yes/No question weights from 1 to 100 and result ranges with bilingual copy, accent color and an optional CTA. Range endpoints are inclusive to two decimal places, with gaps and overlaps rejected.
- The server validates every answer and calculates the weighted symptom assessment score against the version the visitor started. Draft previews do not record analytics. The dashboard reports starts, completions, completion rate, response counts by question and result distribution by publication.
- Analytics retain aggregate counts and a temporary hashed attempt token for retry deduplication. Individual answers are not retained. Tokens expire after 24 hours and are pruned daily by Laravel's scheduler. Consented contact details and the final score are kept separately for follow-up.
- Applied the migration locally. Verified legacy import, draft preview, publishing, scoring, validation, access control and retry-safe analytics in isolated SQLite. Checked the bilingual entry screen at mobile and desktop widths, Blade compilation and routes. The full test suite was not run.

## Ruqyah survey follow-ups

- Public survey starts require a name, Bangladeshi mobile number and consent to phone follow-up. The selected survey category is saved at the start, and the first successfully submitted assessment adds the server-calculated score and result. Draft preview does not collect contact details or save results.
- The admin follow-up table uses DataTables with Bootstrap and server-side search and pagination. It displays call links and started/completed status. Individual answers remain out of storage, and older anonymous attempts are not converted into follow-up records.
- Bangla and Latin digits use a locally served Noto Sans Bengali subset. The editor and analytics display the per-question value as Question Score.
- Applied the follow-up migration locally. Verified consent, phone normalization, score persistence, admin access, search, pagination and preview isolation with focused checks. Built the Vite admin assets and checked the public form in the browser.

## Existing page section editing

- Pages now groups editable copy, Media Library image slots, backgrounds, text colors and accents by section. Default Blade layouts and existing translations apply when fields are empty. The live preview renders the same validated draft as the save and publish flow.
- Shared header and footer appearance is managed through Site Layout. Branch names, addresses and hours are managed under Pages → Branches. Collection entries continue to use their existing blog, supplement, survey and Ruqyah audio editors.
- The changes use existing CMS snapshots and settings, with no schema migration or new package. Verified both locale routes, built-in admin editors, draft isolation, publishing, and media and color validation with an isolated Laravel request harness.

## Admin users and passwords

- Settings → Users supports adding admin accounts, editing details, resetting another account's password and removing another account. Settings → Change password handles the signed-in account. All accounts use the existing admin guard, with no role or permission changes.
- Passwords are hashed. Password changes, resets and removals require the acting admin's current password. Admin session authentication checks for password changes, and the self-service password change signs the admin out.
- Verified the account lifecycle, password confirmation, protected routes, invalidation of previous credentials and sessions, and prevention of self-removal with an isolated Laravel request check. No migration was required.

## SEO discovery and answer-ready content

- The bilingual sitemap lists canonical built-in pages, published indexable articles, and published custom pages with indexing enabled. Robots.txt advertises the sitemap. Paginated blog URLs have their own canonical, and localized alternatives exclude noindex variants.
- FAQ answers are shared between the visible FAQ and JSON-LD. Structured data also describes the organization, branch locations, services, breadcrumbs and articles using existing site content.
- SEO → Global SEO manages the Search Console verification token, optional Analytics measurement ID, fallback social image and legacy 301 redirects. Analytics stays disabled until configured and is omitted from the survey page and admin previews.
- Verified sitemap parsing, bilingual metadata, noindex exclusion, JSON-LD, global settings and safe 301 routing in isolated SQLite. Existing public routes remain in place. No database migration or new package was needed.

## Automatic SEO defaults

- All 16 built-in pages have distinct Bangla and English search titles and descriptions. Open Graph and Twitter fields inherit these defaults, with page, home and global share-image overrides and a built-in image fallback.
- Page SEO can fill empty fields for editing, while saved titles, descriptions and index controls take priority. Blog posts inherit metadata from their title and excerpt and can override social fields by language. Newly created CMS pages become indexable when published by default and generate a description from the first visible text section.
- Site and service structured data use the existing Dhaka and Gazipur branch information. Verified all 32 localized built-in pages, custom page descriptions, published blog overrides, noindex behavior and sitemap output. Google verification, sitemap submission and Business Profile ownership are live-site steps.
