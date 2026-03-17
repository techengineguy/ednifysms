## Ednify SMS

Ednify SMS is a cloud-based school management system. This repository currently contains the **marketing website** built with **Laravel 12** and Blade templates.

### Marketing pages & routes

The site is split into separate pages with their own routes (see `routes/web.php`):

- **Home**: `/` (`marketing.home`) → `resources/views/marketing/home.blade.php`
- **Features**: `/features` (`marketing.features`) → `resources/views/marketing/features.blade.php`
- **Pricing**: `/pricing` (`marketing.pricing`) → `resources/views/marketing/pricing.blade.php`
- **Contact**: `/contact` (`marketing.contact`) → `resources/views/marketing/contact.blade.php`

Shared layout (navbar/footer/styles): `resources/views/layouts/marketing.blade.php`

### Branding

- **Primary colors**
  - Gold: `#E7A900`
  - Black: `#000000`
- **Logo / favicon**
  - Logo: `public/images/ednify_logo.png`
  - Favicon: `public/images/ednify_fav.png`


### Local development

Prerequisites:
- PHP (per `composer.json`)
- Composer
- Node.js + npm (optional unless you’re building assets)

Setup:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Run:
- If you use **Laravel Herd**, open the Herd URL for this folder (e.g. `ednifysms.test`).
- Or run a local server:

```bash
php artisan serve
```

Frontend assets:
- The marketing pages use the Tailwind CDN in the layout, so they render without a build step.
- If you are working on Vite-managed assets in `public/build`, use:

```bash
npm install
npm run dev
```
