# Fielddock

For wholesale in Riyadh, Fielddock uses Quote Wholesale instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Fielddock](docs/screenshots/dashboard.svg)

Quote Wholesale is the wholesale desk Fielddock runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fielddock
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0808`
- Three roles: owner, lead, and floor
- Sample rows that name Fielddock and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 908 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fielddock uses Quote Wholesale to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0808`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fielddock only.

## Books

### Quote Wholesale

Table `b0808_record`.

- **Quote number** (`quote_no`, string)
- **Prospect** (`prospect_name`, string)
- **Margin percent** (`margin_pct`, int)
- **Pick note** (`pick_note`, text)
- **Handler** (`handler_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Quote Wholesale record 1 · Omar Khan Fielddock · Fielddock · 992.00
- Quote Wholesale record 2 · Layla Nasser Fielddock · Fielddock · 1016.00
- Quote Wholesale record 3 · Hassan Khan Fielddock · Fielddock · 1040.00
- Quote Wholesale record 4 · Yara Nasser Fielddock · Fielddock · 1064.00

### Accounts · Quote Wholesale

Table `b0808_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)
- **Approved** (`approved_flag`, bool)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Quote Wholesale party 1 · Karim Khan Fielddock · Fielddock · 1003.00
- Quote Wholesale party 2 · Hiba Nasser Fielddock · Fielddock · 1027.00
- Quote Wholesale party 3 · Samir Khan Fielddock · Fielddock · 1051.00
- Quote Wholesale party 4 · Dina Nasser Fielddock · Fielddock · 1075.00

### Money · Fielddock

Table `b0808_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Quote Wholesale cash 1 · Rashid Khan Fielddock · Fielddock · 1014.00
- Quote Wholesale cash 2 · Salma Nasser Fielddock · Fielddock · 1038.00
- Quote Wholesale cash 3 · Farid Khan Fielddock · Fielddock · 1062.00
- Quote Wholesale cash 4 · Amira Nasser Fielddock · Fielddock · 1086.00

### Crew · Riyadh

Table `b0808_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Quote Wholesale crew 1 · Omar Khan Fielddock · Fielddock · 1025.00
- Quote Wholesale crew 2 · Layla Nasser Fielddock · Fielddock · 1049.00
- Quote Wholesale crew 3 · Hassan Khan Fielddock · Fielddock · 1073.00
- Quote Wholesale crew 4 · Yara Nasser Fielddock · Fielddock · 1097.00

### Suppliers · Quote Wholesale

Table `b0808_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Quote Wholesale supply 1 · Karim Khan Fielddock · Fielddock · 1036.00
- Quote Wholesale supply 2 · Hiba Nasser Fielddock · Fielddock · 1060.00
- Quote Wholesale supply 3 · Samir Khan Fielddock · Fielddock · 1084.00
- Quote Wholesale supply 4 · Dina Nasser Fielddock · Fielddock · 1108.00

### Diary · Fielddock

Table `b0808_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Quote Wholesale diary 1 · Rashid Khan Fielddock · Fielddock · 1047.00
- Quote Wholesale diary 2 · Salma Nasser Fielddock · Fielddock · 1071.00
- Quote Wholesale diary 3 · Farid Khan Fielddock · Fielddock · 1095.00
- Quote Wholesale diary 4 · Amira Nasser Fielddock · Fielddock · 1119.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fielddock Owner | admin@example.com | password | Every book, settings, and users |
| Omar Khan Fielddock | manager@quote-wholesale.test | password | Money, crew, and suppliers |
| Layla Nasser Fielddock | staff@quote-wholesale.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Quote Wholesale**. The first sample already there is “Quote Wholesale record 1 · Omar Khan Fielddock · Fielddock”.
3. The lead checks **Money · Fielddock** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Quote Wholesale**.
5. The day closes with a line on **Diary · Fielddock**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fielddock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fielddock uses it for the desk assistant: draft a reply, summarize **Diary · Fielddock**, or turn a wholesale note into a customer message in the language of Saudi Arabia.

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

Fielddock uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `FIEL-0808`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Quote Wholesale stay readable in the local script. A post, a knowledge article, or a record title from **Quote Wholesale** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fielddock in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

