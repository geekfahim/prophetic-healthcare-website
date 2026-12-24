# Content Map

## Where the source text is
Save the owner's full Bangla document (the long text with বদনজর, দৈনন্দিন জীবনে জ্বীন জাদু, হিজামা, ড্রাই কাপিং, ফায়ার কাপিং, আকুপ্রেসার, ফুল বডি রিলাক্সেশন) as:

    docs/content/source-bn.md

Cursor must read this file and split it into the Markdown pages below. **Do not rewrite or shorten the Bangla; only convert formatting** (emoji bullets → proper lists, ✅ lists → `<ul>`, price lists → data from `packages.json`). Package/price text in the source is replaced by the structured data in `packages.json`; make sure the numbers match.

## Pages → source sections → target files

| Page (route) | Source section | Target markdown |
|---|---|---|
| Evil eye (`/ruqyah/evil-eye`) | "বদনজর" (definition, 2 hadith, 14 signs, masnun amol 1–6, hadith references 1–4) | `resources/content/bn/ruqyah/evil-eye.md` |
| Jinn & magic in daily life (`/ruqyah/daily-life`) | "দৈনন্দিন জীবনে জ্বীন জাদু" sections 1–5 (marriage, wedding obstacles, rizq, studies, treatment not working) + the observation about linked problems | `resources/content/bn/ruqyah/daily-life.md` |
| 20 possible signs (`/ruqyah/signs`) | "দৈনন্দিন জীবনে জ্বীন ও জাদুর সম্ভাব্য প্রভাব — ২০টি লক্ষণ" | `resources/content/bn/ruqyah/signs.md` (render the disclaimer from `disclaimer.md` on top) |
| Hijama (`/services/hijama`) | "হিজামা কী?", benefits, "কেন …" | `resources/content/bn/services/hijama.md` + packages from JSON |
| Dry cupping | "ড্রাই কাপিং (Dry Cupping) থেরাপি কী?", benefits | `.../dry-cupping.md` + packages |
| Fire cupping | "ফায়ার কাপিং (Traditional Chinese Fire Cupping) কী?", benefits | `.../fire-cupping.md` + packages |
| Acupressure | "আকুপ্রেসার থেরাপি কী?", benefits | `.../acupressure.md` + packages |
| Full body relaxation | "ফুল বডি রিলাক্সেশন থেরাপি কী?", benefits, included therapies | `.../full-body-relaxation.md` + package |
| Self-care link | Facebook post link (family & children self-ruqyah guide): https://www.facebook.com/share/p/1PNUbvzsmq/ | shown as a button on the Ruqyah pages |

Massage cupping, Supplements, Audio, Blog, Self-diagnosis: no source text yet → create the page shell, list in `OPEN_QUESTIONS.md`.

## English versions
Create the same files under `resources/content/en/...`. Translate faithfully from the Bangla; keep Arabic verbatim; set `reviewed: false` in front matter. Existing English words in the source (e.g. "Dry Cupping", "Sciatica") stay as they are.

## "কেন আমরা?" (Why us) — use only these claims, per branch (verify per branch)
Supplied for Gazipur: organized hijama & ruqyah center; trained therapists; separate male and female therapists; hygienic environment; individual treatment plan after assessment; combined therapies (hijama, dry/fire/massage cupping, acupressure, ruqyah) in one place. The source also says "first organized center in Gazipur district" — keep it only on the **Gazipur** branch page, and ask the owner to confirm it still applies to the brand (`OPEN_QUESTIONS.md`).

## Source-text cautions (flag for owner review, do not silently change)
- Hadith about "most deaths of my ummah are due to evil eye" and the Jibril ruqyah narration: keep exactly, add `TODO(owner): verify authenticity/reference`.
- Typos in the Bangla source (e.g. "মানষিক", "আধ্যাত্বিক", "ইবাদাতে") — fix obvious spelling only; list each change in a `CHANGELOG-content.md`.
- Some claims (e.g. benefits for diabetes, blood pressure, skin disease) must keep the supportive-therapy notice.
