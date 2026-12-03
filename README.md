# Vividgate

Vividgate in Kathmandu: For professional services in Kathmandu, Vividgate uses Engineer Job Manager instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Vividgate](docs/screenshots/dashboard.svg)

Engineer Job Manager is the professional services desk Vividgate runs in Kathmandu, Nepal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NPR. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividgate
- Admin at `/admin` with a dashboard that counts every book in NPR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0648`
- Three roles: owner, lead, and floor
- Sample rows that name Vividgate and are not the rows of another app
- Chat on the public site
- Nepal profile: NPR, VAT 13%, timezone Asia/Kathmandu, locale ne_NP, address 748 Durbar Marg
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividgate uses Engineer Job Manager to keep the day's work in Kathmandu: the main record, the people who pay, the money in NPR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0648`

This copy is seeded for Nepal (NPR, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividgate only.

## Books

### Engineer Job Manager

Table `b0648_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Engineer Job Manager record 1 · Amina Ahmed Vividgate · Vividgate · 2752.00
- Engineer Job Manager record 2 · Yusuf Chowdhury Vividgate · Vividgate · 2776.00
- Engineer Job Manager record 3 · Noor Ahmed Vividgate · Vividgate · 2800.00
- Engineer Job Manager record 4 · Farid Chowdhury Vividgate · Vividgate · 2824.00

### Accounts · Engineer Job Manager

Table `b0648_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Engineer Job Manager party 1 · Hana Ahmed Vividgate · Vividgate · 2763.00
- Engineer Job Manager party 2 · Imran Chowdhury Vividgate · Vividgate · 2787.00
- Engineer Job Manager party 3 · Sadia Ahmed Vividgate · Vividgate · 2811.00
- Engineer Job Manager party 4 · Rahim Chowdhury Vividgate · Vividgate · 2835.00

### Money · Vividgate

Table `b0648_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Engineer Job Manager cash 1 · Lamia Ahmed Vividgate · Vividgate · 2774.00
- Engineer Job Manager cash 2 · Kabir Chowdhury Vividgate · Vividgate · 2798.00
- Engineer Job Manager cash 3 · Nusrat Ahmed Vividgate · Vividgate · 2822.00
- Engineer Job Manager cash 4 · Tariq Chowdhury Vividgate · Vividgate · 2846.00

### Crew · Kathmandu

Table `b0648_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Engineer Job Manager crew 1 · Amina Ahmed Vividgate · Vividgate · 2785.00
- Engineer Job Manager crew 2 · Yusuf Chowdhury Vividgate · Vividgate · 2809.00
- Engineer Job Manager crew 3 · Noor Ahmed Vividgate · Vividgate · 2833.00
- Engineer Job Manager crew 4 · Farid Chowdhury Vividgate · Vividgate · 2857.00

### Suppliers · Engineer Job Manager

Table `b0648_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Engineer Job Manager supply 1 · Hana Ahmed Vividgate · Vividgate · 2796.00
- Engineer Job Manager supply 2 · Imran Chowdhury Vividgate · Vividgate · 2820.00
- Engineer Job Manager supply 3 · Sadia Ahmed Vividgate · Vividgate · 2844.00
- Engineer Job Manager supply 4 · Rahim Chowdhury Vividgate · Vividgate · 2868.00

### Diary · Vividgate

Table `b0648_diary`.

- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Engineer Job Manager diary 1 · Lamia Ahmed Vividgate · Vividgate · 2807.00
- Engineer Job Manager diary 2 · Kabir Chowdhury Vividgate · Vividgate · 2831.00
- Engineer Job Manager diary 3 · Nusrat Ahmed Vividgate · Vividgate · 2855.00
- Engineer Job Manager diary 4 · Tariq Chowdhury Vividgate · Vividgate · 2879.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividgate Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ahmed Vividgate | manager@engineer-job-manager.test | password | Money, crew, and suppliers |
| Yusuf Chowdhury Vividgate | staff@engineer-job-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Engineer Job Manager**. The first sample already there is “Engineer Job Manager record 1 · Amina Ahmed Vividgate · Vividgate”.
3. The lead checks **Money · Vividgate** and marks what was paid.
4. Crew changes go on **Crew · Kathmandu**. Supplier changes go on **Suppliers · Engineer Job Manager**.
5. The day closes with a line on **Diary · Vividgate**.
6. Settings is where the owner changes the logo, the Nepal tax, or the NPR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividgate uses it for the desk assistant: draft a reply, summarize **Diary · Vividgate**, or turn a professional services note into a customer message in the language of Nepal.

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

Vividgate uses it when a NPR document has to print in the script Kathmandu actually uses. An invoice prefix `VIVI-0648`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Engineer Job Manager stay readable in the local script. A post, a knowledge article, or a record title from **Engineer Job Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividgate in Kathmandu
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in NPR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nepal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

