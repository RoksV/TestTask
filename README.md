# Mini CRM integration (pure PHP)

Two-page mini-site:

1. `index.php` - lead form and request to `addlead`
2. `statuses.php` - lead statuses table and date filter via `getstatuses`

## What is implemented

- Required fields in form: `firstName`, `lastName`, `phone`, `email`
- Static fields for addlead:
  - `box_id = 28`
  - `offer_id = 5`
  - `countryCode = GB`
  - `language = en`
  - `password = qwerty12`
- Real client IP is resolved from headers (`CF`, `X-Real-IP`, `X-Forwarded-For`, `REMOTE_ADDR`); lead is not sent if IP is not detected
- `landingUrl` is built from current domain (`http(s)://host`)
- All CRM requests go to `https://crm.belmar.pro/api/v1/...`
- Token is passed in header: `token: ba67df6a-a17c-476f-8e95-bcdb75ed3958`

## Run locally

Requirements: PHP 8+ with cURL extension enabled.

```bash
php -S localhost:8000
```

Open in browser:

- `http://localhost:8000/index.php`
- `http://localhost:8000/statuses.php`

## Project structure

- `config.php` - constants and credentials
- `helpers.php` - API helpers and utility functions
- `index.php` - add lead page
- `statuses.php` - statuses page
- `styles.css` - basic styles

## Deploy to free hosting

You can use any free PHP hosting (for example InfinityFree / 000webhost / AwardSpace):

1. Create a hosting account and a domain/subdomain.
2. Upload project files to `htdocs` or `public_html`.
3. Make sure PHP cURL is enabled.
4. Open your domain and test both pages.

## Push to GitHub/GitLab

```bash
git init
git add .
git commit -m "Add 2-page CRM integration on pure PHP"
git branch -M main
git remote add origin <YOUR_REPO_URL>
git push -u origin main
```
