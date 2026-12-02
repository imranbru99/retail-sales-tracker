# Copperlane

Copperlane's Retail Sales Tracker is the retail record: a customer, a job, a price, and the person who did the work.

![Dashboard of Copperlane](docs/screenshots/dashboard.svg)

Retail Sales Tracker is the retail desk Copperlane runs in Toronto, Canada. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CAD. Tax is seeded as HST at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperlane
- Admin at `/admin` with a dashboard that counts every book in CAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0007`
- Three roles: owner, lead, and floor
- Sample rows that name Copperlane and are not the rows of another app
- Chat on the public site
- Canada profile: CAD, HST 13%, timezone America/Toronto, locale en_CA, address 107 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperlane uses Retail Sales Tracker to keep the day's work in Toronto: the main record, the people who pay, the money in CAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, HST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0007`

This copy is seeded for Canada (CAD, HST 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperlane only.

## Books

### Retail Sales Tracker

Table `b0007_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **On hand** (`on_hand`, int)
- **Reference** (`reference_code`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Retail Sales Tracker record 1 · Mateo Almeida · Copperlane · 173.00
- Retail Sales Tracker record 2 · Sofia Costa · Copperlane · 197.00
- Retail Sales Tracker record 3 · Camila Almeida · Copperlane · 221.00
- Retail Sales Tracker record 4 · Andre Costa · Copperlane · 245.00

### Accounts · Retail Sales Tracker

Table `b0007_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Open balance** (`open_balance`, decimal)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Retail Sales Tracker party 1 · Lucia Almeida · Copperlane · 184.00
- Retail Sales Tracker party 2 · Diego Costa · Copperlane · 208.00
- Retail Sales Tracker party 3 · Valentina Almeida · Copperlane · 232.00
- Retail Sales Tracker party 4 · Noah Costa · Copperlane · 256.00

### Money · Copperlane

Table `b0007_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Retail Sales Tracker cash 1 · Isabella Almeida · Copperlane · 195.00
- Retail Sales Tracker cash 2 · Leo Costa · Copperlane · 219.00
- Retail Sales Tracker cash 3 · Maya Almeida · Copperlane · 243.00
- Retail Sales Tracker cash 4 · Owen Costa · Copperlane · 267.00

### Crew · Toronto

Table `b0007_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Retail Sales Tracker crew 1 · Mateo Almeida Copperlane · Copperlane · 206.00
- Retail Sales Tracker crew 2 · Sofia Costa Copperlane · Copperlane · 230.00
- Retail Sales Tracker crew 3 · Camila Almeida Copperlane · Copperlane · 254.00
- Retail Sales Tracker crew 4 · Andre Costa Copperlane · Copperlane · 278.00

### Suppliers · Retail Sales Tracker

Table `b0007_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Retail Sales Tracker supply 1 · Lucia Almeida Copperlane · Copperlane · 217.00
- Retail Sales Tracker supply 2 · Diego Costa Copperlane · Copperlane · 241.00
- Retail Sales Tracker supply 3 · Valentina Almeida Copperlane · Copperlane · 265.00
- Retail Sales Tracker supply 4 · Noah Costa Copperlane · Copperlane · 289.00

### Diary · Copperlane

Table `b0007_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Retail Sales Tracker diary 1 · Isabella Almeida Copperlane · Copperlane · 228.00
- Retail Sales Tracker diary 2 · Leo Costa Copperlane · Copperlane · 252.00
- Retail Sales Tracker diary 3 · Maya Almeida Copperlane · Copperlane · 276.00
- Retail Sales Tracker diary 4 · Owen Costa Copperlane · Copperlane · 300.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperlane Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Almeida Copperlane | manager@retail-sales-tracker.test | password | Money, crew, and suppliers |
| Sofia Costa Copperlane | staff@retail-sales-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Sales Tracker**. The first sample already there is “Retail Sales Tracker record 1 · Mateo Almeida · Copperlane”.
3. The lead checks **Money · Copperlane** and marks what was paid.
4. Crew changes go on **Crew · Toronto**. Supplier changes go on **Suppliers · Retail Sales Tracker**.
5. The day closes with a line on **Diary · Copperlane**.
6. Settings is where the owner changes the logo, the Canada tax, or the CAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperlane uses it for the desk assistant: draft a reply, summarize **Diary · Copperlane**, or turn a retail note into a customer message in the language of Canada.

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

Copperlane uses it when a CAD document has to print in the script Toronto actually uses. An invoice prefix `COPP-0007`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Sales Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Retail Sales Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperlane in Toronto
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in CAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Canada and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

