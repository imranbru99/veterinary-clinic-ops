# Lanterndock

Medellin is where Lanterndock put Veterinary Clinic. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Lanterndock](docs/screenshots/dashboard.svg)

Veterinary Clinic is the local business desk Lanterndock runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanterndock
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0838`
- Three roles: owner, lead, and floor
- Sample rows that name Lanterndock and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 938 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanterndock uses Veterinary Clinic to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0838`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanterndock only.

## Books

### Veterinary Clinic

Table `b0838_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Quantity** (`qty_done`, int)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Veterinary Clinic record 1 · Mateo Fernandes Lanterndock · Lanterndock · 1562.00
- Veterinary Clinic record 2 · Sofia Ibarra Lanterndock · Lanterndock · 1586.00
- Veterinary Clinic record 3 · Camila Fernandes Lanterndock · Lanterndock · 1610.00
- Veterinary Clinic record 4 · Andre Ibarra Lanterndock · Lanterndock · 1634.00

### Accounts · Veterinary Clinic

Table `b0838_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Quantity** (`quantity_count`, int)
- **Window start** (`window_start`, datetime)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Veterinary Clinic party 1 · Lucia Fernandes Lanterndock · Lanterndock · 1573.00
- Veterinary Clinic party 2 · Diego Ibarra Lanterndock · Lanterndock · 1597.00
- Veterinary Clinic party 3 · Valentina Fernandes Lanterndock · Lanterndock · 1621.00
- Veterinary Clinic party 4 · Noah Ibarra Lanterndock · Lanterndock · 1645.00

### Money · Lanterndock

Table `b0838_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Veterinary Clinic cash 1 · Isabella Fernandes Lanterndock · Lanterndock · 1584.00
- Veterinary Clinic cash 2 · Leo Ibarra Lanterndock · Lanterndock · 1608.00
- Veterinary Clinic cash 3 · Maya Fernandes Lanterndock · Lanterndock · 1632.00
- Veterinary Clinic cash 4 · Owen Ibarra Lanterndock · Lanterndock · 1656.00

### Crew · Medellin

Table `b0838_crew`.

- **Phone** (`phone_no`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Veterinary Clinic crew 1 · Mateo Fernandes Lanterndock · Lanterndock · 1595.00
- Veterinary Clinic crew 2 · Sofia Ibarra Lanterndock · Lanterndock · 1619.00
- Veterinary Clinic crew 3 · Camila Fernandes Lanterndock · Lanterndock · 1643.00
- Veterinary Clinic crew 4 · Andre Ibarra Lanterndock · Lanterndock · 1667.00

### Suppliers · Veterinary Clinic

Table `b0838_supply`.

- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Veterinary Clinic supply 1 · Lucia Fernandes Lanterndock · Lanterndock · 1606.00
- Veterinary Clinic supply 2 · Diego Ibarra Lanterndock · Lanterndock · 1630.00
- Veterinary Clinic supply 3 · Valentina Fernandes Lanterndock · Lanterndock · 1654.00
- Veterinary Clinic supply 4 · Noah Ibarra Lanterndock · Lanterndock · 1678.00

### Diary · Lanterndock

Table `b0838_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Veterinary Clinic diary 1 · Isabella Fernandes Lanterndock · Lanterndock · 1617.00
- Veterinary Clinic diary 2 · Leo Ibarra Lanterndock · Lanterndock · 1641.00
- Veterinary Clinic diary 3 · Maya Fernandes Lanterndock · Lanterndock · 1665.00
- Veterinary Clinic diary 4 · Owen Ibarra Lanterndock · Lanterndock · 1689.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanterndock Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Lanterndock | manager@veterinary-clinic-ops.test | password | Money, crew, and suppliers |
| Sofia Ibarra Lanterndock | staff@veterinary-clinic-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Veterinary Clinic**. The first sample already there is “Veterinary Clinic record 1 · Mateo Fernandes Lanterndock · Lanterndock”.
3. The lead checks **Money · Lanterndock** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Veterinary Clinic**.
5. The day closes with a line on **Diary · Lanterndock**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanterndock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanterndock uses it for the desk assistant: draft a reply, summarize **Diary · Lanterndock**, or turn a local business note into a customer message in the language of Colombia.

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

Lanterndock uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `LANT-0838`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Veterinary Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Veterinary Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanterndock in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

