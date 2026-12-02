# Silverdesk

In Nairobi, Silverdesk runs Review Manager Restaurant as the daily book of the kitchen, from the first quote to the paid invoice.

![Dashboard of Silverdesk](docs/screenshots/dashboard.svg)

Review Manager Restaurant is the restaurant desk Silverdesk runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverdesk
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0122`
- Three roles: owner, lead, and floor
- Sample rows that name Silverdesk and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 222 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverdesk uses Review Manager Restaurant to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0122`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverdesk only.

## Books

### Review Manager Restaurant

Table `b0122_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Review Manager Restaurant record 1 · Amara Mensah Silverdesk · Silverdesk · 2358.00
- Review Manager Restaurant record 2 · Chika Nkrumah Silverdesk · Silverdesk · 2382.00
- Review Manager Restaurant record 3 · Kwame Mensah Silverdesk · Silverdesk · 2406.00
- Review Manager Restaurant record 4 · Amina Nkrumah Silverdesk · Silverdesk · 2430.00

### Accounts · Review Manager Restaurant

Table `b0122_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)

Sample rows already loaded:

- Review Manager Restaurant party 1 · Jelani Mensah Silverdesk · Silverdesk · 2369.00
- Review Manager Restaurant party 2 · Zuri Nkrumah Silverdesk · Silverdesk · 2393.00
- Review Manager Restaurant party 3 · Kofi Mensah Silverdesk · Silverdesk · 2417.00
- Review Manager Restaurant party 4 · Ayo Nkrumah Silverdesk · Silverdesk · 2441.00

### Money · Silverdesk

Table `b0122_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Review Manager Restaurant cash 1 · Imani Mensah Silverdesk · Silverdesk · 2380.00
- Review Manager Restaurant cash 2 · Thabo Nkrumah Silverdesk · Silverdesk · 2404.00
- Review Manager Restaurant cash 3 · Nia Mensah Silverdesk · Silverdesk · 2428.00
- Review Manager Restaurant cash 4 · Sefu Nkrumah Silverdesk · Silverdesk · 2452.00

### Crew · Nairobi

Table `b0122_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Review Manager Restaurant crew 1 · Amara Mensah Silverdesk · Silverdesk · 2391.00
- Review Manager Restaurant crew 2 · Chika Nkrumah Silverdesk · Silverdesk · 2415.00
- Review Manager Restaurant crew 3 · Kwame Mensah Silverdesk · Silverdesk · 2439.00
- Review Manager Restaurant crew 4 · Amina Nkrumah Silverdesk · Silverdesk · 2463.00

### Suppliers · Review Manager Restaurant

Table `b0122_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Review Manager Restaurant supply 1 · Jelani Mensah Silverdesk · Silverdesk · 2402.00
- Review Manager Restaurant supply 2 · Zuri Nkrumah Silverdesk · Silverdesk · 2426.00
- Review Manager Restaurant supply 3 · Kofi Mensah Silverdesk · Silverdesk · 2450.00
- Review Manager Restaurant supply 4 · Ayo Nkrumah Silverdesk · Silverdesk · 2474.00

### Diary · Silverdesk

Table `b0122_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Review Manager Restaurant diary 1 · Imani Mensah Silverdesk · Silverdesk · 2413.00
- Review Manager Restaurant diary 2 · Thabo Nkrumah Silverdesk · Silverdesk · 2437.00
- Review Manager Restaurant diary 3 · Nia Mensah Silverdesk · Silverdesk · 2461.00
- Review Manager Restaurant diary 4 · Sefu Nkrumah Silverdesk · Silverdesk · 2485.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverdesk Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mensah Silverdesk | manager@review-manager-restaurant.test | password | Money, crew, and suppliers |
| Chika Nkrumah Silverdesk | staff@review-manager-restaurant.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Review Manager Restaurant**. The first sample already there is “Review Manager Restaurant record 1 · Amara Mensah Silverdesk · Silverdesk”.
3. The lead checks **Money · Silverdesk** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Review Manager Restaurant**.
5. The day closes with a line on **Diary · Silverdesk**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverdesk uses it for the desk assistant: draft a reply, summarize **Diary · Silverdesk**, or turn a restaurant note into a customer message in the language of Kenya.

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

Silverdesk uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `SILV-0122`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Review Manager Restaurant stay readable in the local script. A post, a knowledge article, or a record title from **Review Manager Restaurant** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverdesk in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

