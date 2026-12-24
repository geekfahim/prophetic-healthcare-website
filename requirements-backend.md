# Prophetic Healthcare — Website CMS & SEO

## 1. Project Scope

The frontend is already completed. Build a custom Laravel admin panel for website content, SEO, and Ruqyah Self-Assessment Survey management.

Preserve existing frontend design, spacing, responsiveness, routes, and functionality.

Appointment, patient, billing, and treatment management belong to a separate Laravel application. Only provide configurable external appointment links.

## 2. Technology Stack

- Existing Laravel version
- Laravel Blade
- Bootstrap 5
- Bootstrap Icons
- Vanilla JavaScript
- SortableJS
- MySQL
- Vite

Do not use Filament, Tailwind CSS for admin, or unnecessary dependencies. Keep admin assets separate from frontend assets.

## 3. Admin Panel

Follow the provided admin UI reference. Use horizontal top navigation, grouped dropdown menus, reusable Blade components, and responsive Bootstrap layouts. No sidebar.

**Navigation:**

- Dashboard
- SEO: Overview, Page SEO, Redirects, Sitemap, Global SEO
- Ruqyah Survey: Surveys, Categories, Questions, Scoring Rules, Results, Settings
- Website: Pages, Services, Navigation, Header, Footer
- Content: Blog, Categories, FAQs, Testimonials, Practitioners, Branches
- Media Library
- Settings: General, Contact, Social Media, Integrations, Users, Permissions

Create a secure, idempotent admin seeder using environment variables. Never hardcode production passwords.

## 4. SEO Management

SEO must work with existing Blade pages independently of the future CMS and page builder.

Provide SEO settings for every page, service, and blog post:

- Meta title and description
- Editable slug
- Canonical URL
- Index/noindex controls
- Open Graph title and description
- Social share image upload with preview
- Twitter Card metadata
- Structured data
- Image alt text
- Search result preview

Support global fallback metadata and social share images (1200 × 630px recommended).

Implement automatic sitemap, robots.txt, hreflang, breadcrumbs, 301 redirects, Search Console verification, and analytics settings.

Preserve existing indexed URLs. Include only published, indexable, canonical URLs in the sitemap.

## 5. Ruqyah Self-Assessment Survey

Provide dynamic survey management:

- Create, edit, duplicate, publish, and disable surveys.
- Manage question categories.
- Add, edit, delete, and reorder questions.
- Configure answer options and scores.
- Configure scoring rules and result ranges.
- Manage result headings, descriptions, recommendations, disclaimers, and CTAs.
- Preview surveys before publishing.
- Manage survey-specific SEO and social share images.

Support Bangla-first content and English translations.

Preserve the existing public survey design if available. Do not redesign it unnecessarily.

Results must not claim to diagnose jinn, magic, evil eye, or medical conditions. Scores are for self-assessment and guidance only.

Do not store personal or sensitive survey responses by default.

## 6. Dynamic Section Builder

Allow administrators to:

- Create and manage pages.
- Add, edit, duplicate, delete, reorder, and hide sections.
- Add multiple instances of the same section type.
- Manage text, images, buttons, links, icons, and repeatable items.
- Select predefined layout and background variants.
- Preview drafts and publish content.

Use reusable Blade components, structured JSON content, and an extensible section registry with validation.

Derive initial section types from the existing frontend. New section types must be easy to register without modifying the core builder.

Support Bangla-first content and English translations.

## 7. Content Source

Use `docs/WEBSITE_CONTENT.md` as the website content source.

Read only the relevant section when needed. Do not invent business information, prices, reviews, credentials, or medical claims. Do not publish content marked for review.

## 8. Implementation Phases

### Priority 1 — Admin Foundation

- Phase 00: Existing codebase audit and planning
- Phase 01A: Admin authentication and secure admin seeder
- Phase 01B: Bootstrap admin UI, dashboard, and top navigation

### Priority 2 — SEO

- Phase 02A: SEO management for existing pages
- Phase 02B: Social share image upload and SEO previews
- Phase 02C: Sitemap, robots.txt, canonical, hreflang
- Phase 02D: Structured data, redirects, and SEO settings

### Priority 3 — Ruqyah Survey

- Phase 03A: Survey database and models
- Phase 03B: Categories, questions, and answer management
- Phase 03C: Scoring rules and result templates
- Phase 03D: Public survey integration and SEO

### Priority 4 — Remaining CMS

- Phase 04: Global website settings
- Phase 05: Media library
- Phase 06: Page management
- Phase 07: Dynamic section builder
- Phase 08: Homepage CMS integration
- Phase 09: Inner pages and services
- Phase 10: Navigation, header, and footer
- Phase 11: Blog management
- Phase 12: FAQs, testimonials, practitioners, and branches
- Phase 13: External appointment links
- Phase 14: Permissions, security audit, and caching

Split large phases into smaller sub-phases when necessary.

## 9. Mandatory Workflow

- Implement only ONE approved phase or sub-phase at a time.
- Read `docs/PROGRESS.md` before starting.
- Explain the phase scope briefly and request approval.
- Never automatically start the next phase.
- Preserve existing working code and frontend design.
- Avoid unnecessary refactoring, dependencies, and repeated scans.
- Read only files relevant to the current phase.
- Apply secure validation, authorization, and media uploads from the beginning.
- Perform minimal targeted verification. Do not run full test suites without approval.
- Update `docs/PROGRESS.md` with changes, verification results, issues, and next steps.
- Report results concisely, request permission for the next phase, and STOP.

## 10. Start Here

Perform Phase 00 only.

Inspect the existing project, frontend components, survey functionality, routes, database structure, and dependencies.

Prepare a concise implementation plan and progress tracker.

Do not install packages, create migrations, or modify application code during Phase 00.

Ask for permission before starting Phase 01A and wait.