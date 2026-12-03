# Orchardyard

Orchardyard keeps Clinic Accounting on one screen so a healthcare team in Berlin can see jobs, stock, and cash together.

![Dashboard of Orchardyard](docs/screenshots/dashboard.svg)

Clinic Accounting is the healthcare desk Orchardyard runs in Berlin, Germany. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as MwSt at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardyard
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0291`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardyard and are not the rows of another app
- Chat on the public site
- Germany profile: EUR, MwSt 19%, timezone Europe/Berlin, locale de_DE, address 391 Friedrichstrasse
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardyard uses Clinic Accounting to keep the day's work in Berlin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MwSt, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0291`

This copy is seeded for Germany (EUR, MwSt 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardyard only.

## Books

### Clinic Accounting

Table `b0291_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Note** (`clinical_note`, text)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Clinic Accounting record 1 · Elena Berg Orchardyard · Orchardyard · 769.00
- Clinic Accounting record 2 · Jonas Rossi Orchardyard · Orchardyard · 793.00
- Clinic Accounting record 3 · Ines Berg Orchardyard · Orchardyard · 817.00
- Clinic Accounting record 4 · Hugo Rossi Orchardyard · Orchardyard · 841.00

### Accounts · Clinic Accounting

Table `b0291_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Account** (`account_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Clinic Accounting party 1 · Greta Berg Orchardyard · Orchardyard · 780.00
- Clinic Accounting party 2 · Luca Rossi Orchardyard · Orchardyard · 804.00
- Clinic Accounting party 3 · Freya Berg Orchardyard · Orchardyard · 828.00
- Clinic Accounting party 4 · Mateo Rossi Orchardyard · Orchardyard · 852.00

### Money · Orchardyard

Table `b0291_cash`.

- **Currency** (`currency_code`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Clinic Accounting cash 1 · Clara Berg Orchardyard · Orchardyard · 791.00
- Clinic Accounting cash 2 · Soren Rossi Orchardyard · Orchardyard · 815.00
- Clinic Accounting cash 3 · Petra Berg Orchardyard · Orchardyard · 839.00
- Clinic Accounting cash 4 · Nolan Rossi Orchardyard · Orchardyard · 863.00

### Crew · Berlin

Table `b0291_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Clinic Accounting crew 1 · Elena Berg Orchardyard · Orchardyard · 802.00
- Clinic Accounting crew 2 · Jonas Rossi Orchardyard · Orchardyard · 826.00
- Clinic Accounting crew 3 · Ines Berg Orchardyard · Orchardyard · 850.00
- Clinic Accounting crew 4 · Hugo Rossi Orchardyard · Orchardyard · 874.00

### Suppliers · Clinic Accounting

Table `b0291_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Clinic Accounting supply 1 · Greta Berg Orchardyard · Orchardyard · 813.00
- Clinic Accounting supply 2 · Luca Rossi Orchardyard · Orchardyard · 837.00
- Clinic Accounting supply 3 · Freya Berg Orchardyard · Orchardyard · 861.00
- Clinic Accounting supply 4 · Mateo Rossi Orchardyard · Orchardyard · 885.00

### Diary · Orchardyard

Table `b0291_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Clinic Accounting diary 1 · Clara Berg Orchardyard · Orchardyard · 824.00
- Clinic Accounting diary 2 · Soren Rossi Orchardyard · Orchardyard · 848.00
- Clinic Accounting diary 3 · Petra Berg Orchardyard · Orchardyard · 872.00
- Clinic Accounting diary 4 · Nolan Rossi Orchardyard · Orchardyard · 896.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardyard Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Orchardyard | manager@clinic-accounting.test | password | Money, crew, and suppliers |
| Jonas Rossi Orchardyard | staff@clinic-accounting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Accounting**. The first sample already there is “Clinic Accounting record 1 · Elena Berg Orchardyard · Orchardyard”.
3. The lead checks **Money · Orchardyard** and marks what was paid.
4. Crew changes go on **Crew · Berlin**. Supplier changes go on **Suppliers · Clinic Accounting**.
5. The day closes with a line on **Diary · Orchardyard**.
6. Settings is where the owner changes the logo, the Germany tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardyard uses it for the desk assistant: draft a reply, summarize **Diary · Orchardyard**, or turn a healthcare note into a customer message in the language of Germany.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Orchardyard uses it when a EUR document has to print in the script Berlin actually uses. An invoice prefix `ORCH-0291`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Accounting stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Accounting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardyard in Berlin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Germany and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

