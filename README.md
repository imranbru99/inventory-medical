# Lumenandco

For healthcare in Cairo, Lumenandco uses Inventory Medical instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Lumenandco](docs/screenshots/dashboard.svg)

Inventory Medical is the healthcare desk Lumenandco runs in Cairo, Egypt. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EGP. Tax is seeded as VAT at 14%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lumenandco
- Admin at `/admin` with a dashboard that counts every book in EGP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LUME-0304`
- Three roles: owner, lead, and floor
- Sample rows that name Lumenandco and are not the rows of another app
- Chat on the public site
- Egypt profile: EGP, VAT 14%, timezone Africa/Cairo, locale ar_EG, address 404 Talaat Harb
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lumenandco uses Inventory Medical to keep the day's work in Cairo: the main record, the people who pay, the money in EGP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LUME-0304`

This copy is seeded for Egypt (EGP, VAT 14%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lumenandco only.

## Books

### Inventory Medical

Table `b0304_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **On hand** (`on_hand`, int)
- **Location** (`location_name`, string)
- **Balance** (`balance_due`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Inventory Medical record 1 · Omar Hassan Lumenandco · Lumenandco · 1016.00
- Inventory Medical record 2 · Layla Aziz Lumenandco · Lumenandco · 1040.00
- Inventory Medical record 3 · Hassan Hassan Lumenandco · Lumenandco · 1064.00
- Inventory Medical record 4 · Yara Aziz Lumenandco · Lumenandco · 1088.00

### Accounts · Inventory Medical

Table `b0304_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Inventory Medical party 1 · Karim Hassan Lumenandco · Lumenandco · 1027.00
- Inventory Medical party 2 · Hiba Aziz Lumenandco · Lumenandco · 1051.00
- Inventory Medical party 3 · Samir Hassan Lumenandco · Lumenandco · 1075.00
- Inventory Medical party 4 · Dina Aziz Lumenandco · Lumenandco · 1099.00

### Money · Lumenandco

Table `b0304_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Inventory Medical cash 1 · Rashid Hassan Lumenandco · Lumenandco · 1038.00
- Inventory Medical cash 2 · Salma Aziz Lumenandco · Lumenandco · 1062.00
- Inventory Medical cash 3 · Farid Hassan Lumenandco · Lumenandco · 1086.00
- Inventory Medical cash 4 · Amira Aziz Lumenandco · Lumenandco · 1110.00

### Crew · Cairo

Table `b0304_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Inventory Medical crew 1 · Omar Hassan Lumenandco · Lumenandco · 1049.00
- Inventory Medical crew 2 · Layla Aziz Lumenandco · Lumenandco · 1073.00
- Inventory Medical crew 3 · Hassan Hassan Lumenandco · Lumenandco · 1097.00
- Inventory Medical crew 4 · Yara Aziz Lumenandco · Lumenandco · 1121.00

### Suppliers · Inventory Medical

Table `b0304_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Inventory Medical supply 1 · Karim Hassan Lumenandco · Lumenandco · 1060.00
- Inventory Medical supply 2 · Hiba Aziz Lumenandco · Lumenandco · 1084.00
- Inventory Medical supply 3 · Samir Hassan Lumenandco · Lumenandco · 1108.00
- Inventory Medical supply 4 · Dina Aziz Lumenandco · Lumenandco · 1132.00

### Diary · Lumenandco

Table `b0304_diary`.

- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Inventory Medical diary 1 · Rashid Hassan Lumenandco · Lumenandco · 1071.00
- Inventory Medical diary 2 · Salma Aziz Lumenandco · Lumenandco · 1095.00
- Inventory Medical diary 3 · Farid Hassan Lumenandco · Lumenandco · 1119.00
- Inventory Medical diary 4 · Amira Aziz Lumenandco · Lumenandco · 1143.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lumenandco Owner | admin@example.com | password | Every book, settings, and users |
| Omar Hassan Lumenandco | manager@inventory-medical.test | password | Money, crew, and suppliers |
| Layla Aziz Lumenandco | staff@inventory-medical.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Inventory Medical**. The first sample already there is “Inventory Medical record 1 · Omar Hassan Lumenandco · Lumenandco”.
3. The lead checks **Money · Lumenandco** and marks what was paid.
4. Crew changes go on **Crew · Cairo**. Supplier changes go on **Suppliers · Inventory Medical**.
5. The day closes with a line on **Diary · Lumenandco**.
6. Settings is where the owner changes the logo, the Egypt tax, or the EGP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lumenandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lumenandco uses it for the desk assistant: draft a reply, summarize **Diary · Lumenandco**, or turn a healthcare note into a customer message in the language of Egypt.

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

Lumenandco uses it when a EGP document has to print in the script Cairo actually uses. An invoice prefix `LUME-0304`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Inventory Medical stay readable in the local script. A post, a knowledge article, or a record title from **Inventory Medical** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lumenandco in Cairo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in EGP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Egypt and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

