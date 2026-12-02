# Maplelane

Product Catalog Manager is the operating desk Maplelane uses in Sao Paulo for retail work: customers, stock, money, and the people on the shop.

![Dashboard of Maplelane](docs/screenshots/dashboard.svg)

Product Catalog Manager is the retail desk Maplelane runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Maplelane
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MAPL-0009`
- Three roles: owner, lead, and floor
- Sample rows that name Maplelane and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 109 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Maplelane uses Product Catalog Manager to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MAPL-0009`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Maplelane only.

## Books

### Product Catalog Manager

Table `b0009_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **On hand** (`on_hand`, int)
- **Opened** (`opened_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Product Catalog Manager record 1 · Mateo Oliveira · Maplelane · 211.00
- Product Catalog Manager record 2 · Sofia Santos · Maplelane · 235.00
- Product Catalog Manager record 3 · Camila Oliveira · Maplelane · 259.00
- Product Catalog Manager record 4 · Andre Santos · Maplelane · 283.00

### Accounts · Product Catalog Manager

Table `b0009_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Credit ok** (`credit_ok`, bool)
- **Owner** (`owner_name`, string)

Sample rows already loaded:

- Product Catalog Manager party 1 · Lucia Oliveira · Maplelane · 222.00
- Product Catalog Manager party 2 · Diego Santos · Maplelane · 246.00
- Product Catalog Manager party 3 · Valentina Oliveira · Maplelane · 270.00
- Product Catalog Manager party 4 · Noah Santos · Maplelane · 294.00

### Money · Maplelane

Table `b0009_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Product Catalog Manager cash 1 · Isabella Oliveira · Maplelane · 233.00
- Product Catalog Manager cash 2 · Leo Santos · Maplelane · 257.00
- Product Catalog Manager cash 3 · Maya Oliveira · Maplelane · 281.00
- Product Catalog Manager cash 4 · Owen Santos · Maplelane · 305.00

### Crew · Sao Paulo

Table `b0009_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Product Catalog Manager crew 1 · Mateo Oliveira Maplelane · Maplelane · 244.00
- Product Catalog Manager crew 2 · Sofia Santos Maplelane · Maplelane · 268.00
- Product Catalog Manager crew 3 · Camila Oliveira Maplelane · Maplelane · 292.00
- Product Catalog Manager crew 4 · Andre Santos Maplelane · Maplelane · 316.00

### Suppliers · Product Catalog Manager

Table `b0009_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Product Catalog Manager supply 1 · Lucia Oliveira Maplelane · Maplelane · 255.00
- Product Catalog Manager supply 2 · Diego Santos Maplelane · Maplelane · 279.00
- Product Catalog Manager supply 3 · Valentina Oliveira Maplelane · Maplelane · 303.00
- Product Catalog Manager supply 4 · Noah Santos Maplelane · Maplelane · 327.00

### Diary · Maplelane

Table `b0009_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)

Sample rows already loaded:

- Product Catalog Manager diary 1 · Isabella Oliveira Maplelane · Maplelane · 266.00
- Product Catalog Manager diary 2 · Leo Santos Maplelane · Maplelane · 290.00
- Product Catalog Manager diary 3 · Maya Oliveira Maplelane · Maplelane · 314.00
- Product Catalog Manager diary 4 · Owen Santos Maplelane · Maplelane · 338.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Maplelane Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Oliveira Maplelane | manager@product-catalog-manager.test | password | Money, crew, and suppliers |
| Sofia Santos Maplelane | staff@product-catalog-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Product Catalog Manager**. The first sample already there is “Product Catalog Manager record 1 · Mateo Oliveira · Maplelane”.
3. The lead checks **Money · Maplelane** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Product Catalog Manager**.
5. The day closes with a line on **Diary · Maplelane**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Maplelane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Maplelane uses it for the desk assistant: draft a reply, summarize **Diary · Maplelane**, or turn a retail note into a customer message in the language of Brazil.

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

Maplelane uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `MAPL-0009`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Product Catalog Manager stay readable in the local script. A post, a knowledge article, or a record title from **Product Catalog Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Maplelane in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

