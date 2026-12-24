# Prophetic Healthcare — Agent Instructions

Project: bilingual (Bangla + English) Laravel website for **Prophetic Healthcare**, a Hijama, Cupping, Acupressure and Ruqyah center with **two branches: Dhaka and Gazipur**.

Read these before coding (Cursor loads `.cursor/rules/*.mdc` automatically):
- `.cursor/rules/00-project.mdc` — stack, architecture, conventions
- `.cursor/rules/10-i18n.mdc` — Bangla/English rules
- `.cursor/rules/20-branches.mdc` — Dhaka/Gazipur handling
- `.cursor/rules/30-design.mdc` — visual design
- `.cursor/rules/40-content-safety.mdc` — health / religious content rules (important)
- `docs/TASKS.md` — build order with ready-to-use prompts
- `docs/content/` — structured data and the content map

Work on ONE task from `docs/TASKS.md` at a time. After each task: run `php artisan test` and `php artisan route:list`, fix errors, then stop and summarize.
