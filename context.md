# Context

What this project is, how it's put together, and where things live. Read this
first when picking the work back up.

## What this is

The Voidlayer studio site: clean product pages built around one machined object
that opens into six layers. Behind it is a full content-managed site with lead
capture, a blog, admin-editable policy pages, a portfolio (switched off by
default), site-wide settings, SEO tools for every page, role-based admin
accounts, a media library, redirects, optional reCAPTCHA, and optional TOTP
two-factor auth for admin logins — all editable from `/admin` without touching
code.

## Stack

- Laravel 12, PHP 8.2, Blade views
- Vite for `resources/css/site.css` and `resources/js/*`; the result in
  `public/build` is committed, so the server needs no Node
- No frontend library. The 3D look is pictures: every layer was rendered from
  one camera in Blender, so lifting a layer is only a CSS `translate`
- MySQL/MariaDB via XAMPP: host `127.0.0.1`, port `3307`, database `dbvoid`
- Admin UI: the website's type, greys and rounded cards, own files (`admin.css`,
  `admin-forms.css`), not built by Vite. Menu: `admin/partials/nav.blade.php`
- `dompdf/dompdf` draws the quotation PDF. Everything else is hand-rolled,
  including 2FA (hand-rolled RFC 6238 TOTP — see `app/Support/Totp.php`)

## Structure

```
app/
  Http/Controllers/           SiteController, BlogController, PageController,
                               ContactController, SitemapController,
                               WorkController, ProductController
  Http/Controllers/Admin/     AuthController (login + 2FA challenge),
                               DashboardController, LeadController,
                               PostController, CategoryController,
                               PageController, TestimonialController,
                               FaqController, MediaController, UserController,
                               TwoFactorController, RedirectController,
                               SettingController, SeoController,
                               MissingUrlController
  Models/                     Lead, Post, Category, Page, Setting, SeoMeta,
                               Testimonial, Faq, FeatureCard, TechBadge, Stat,
                               Media, Redirect, User
  Support/SiteConfig.php      read-side facade over Setting, shared as `$site`
  Support/Totp.php            RFC 6238 TOTP — see "Two-factor auth" below
  Rules/Recaptcha.php         server-side reCAPTCHA v2 verification rule
  Http/Middleware/
    SecurityHeaders.php       CSP + security headers on every response
    EnsureAdmin.php           'admin.only' route middleware alias

config/site.php              setting defaults and the fields of every settings
                               screen (each group names its `screen`)
config/seo.php               fixed pages: route, title, description, picture
config/schema.php            the schema maker's block types and their fields
config/copy.php              every text of the fixed pages, with its original
config/studio.php            lists on the pages: layers, tiles, services, covers

resources/views/
  layouts/app.blade.php      page shell: head, header, closing scene, footer
  partials/                  header, footer, closing, layers (the object), blueprint,
                               rows, questions, reading, tracking-*
  pages/                     home, services, about, contact, blog, products, work, page
  pages/products/custom/     a product's own designed page, named after its slug
  admin/                     one folder per resource; layout.blade.php has the sidebar nav

resources/css/site.css       the whole public site's CSS
resources/js/core.js         shared helpers: scroll progress, reduced motion
resources/js/site.js         every page: menu, closing scene, video buttons
resources/js/home.js         home page, one file per section in resources/js/home/
resources/js/*.js            services, solaros, about, journal, read, contact: one page each

public/build/                built by Vite and committed, the server needs no Node
public/block/                the design's pictures and the Geist font; share/ = link previews
public/site/                 logo mark, and screens and videos of the Work projects
public/assets/css/admin*.css the admin UI, separate from the public site
public/assets/js/admin-*.js  SEO editor and SEO check

app/Support/Seo.php          everything in <head> for one page
app/Support/SeoPages.php     every page that exists (admin list, sitemap, llms.txt)
app/Support/Schema.php       structured data
app/Support/Article.php      heading anchors and contents list of a long text
app/Support/Menu.php         the main menu

database/migrations/           see git log for exact order; roughly: leads,
                               settings, pages, categories, posts, seo_meta,
                               testimonials, faqs, feature_cards, tech_badges,
                               stats, users.role, media, redirects,
                               users.two_factor_*
database/seeders/
  AdminUserSeeder.php           creates/updates the admin login from .env
  ContentSeeder.php              settings defaults, 2 locked policy pages, 3 categories
  HomepageContentSeeder.php      moves the original hardcoded homepage copy
                                 (testimonials, FAQs, tech badges, stats,
                                 feature cards) into the database

tests/Unit/TotpTest.php         TOTP verified against official RFC 6238 vectors
tests/Feature/                  BlogTest, ContentTest, HomepageContentTest,
                               MediaLibraryTest, UserRolesTest,
                               RedirectsAndIntegrationsTest, RecaptchaTest,
                               TwoFactorAuthTest, ProductsTest, WorkTest,
                               QuotesReportTest, SeoTest; run
                               against in-memory SQLite, never touch `dbvoid`
```

## Routing model

`routes/web.php`, in this order:

1. Named public routes (`/`, `/services`, `/about`, `/contact`, `/blog`, …)
2. `/admin/*`:
   - `guest` middleware: login, the 2FA challenge (`/admin/2fa`)
   - `auth` middleware: everything else, further split —
     - plain `auth`: leads, blog, categories, pages, homepage content
       (testimonials/faqs), media library,
       security (2FA self-service) — anything an **editor** can touch
     - `auth` + `admin.only`: settings, SEO, users, redirects — anything
       that can break the whole site or grant further access
3. **Catch-all last**: `Route::get('/{page}', [PageController::class, 'show'])`.
   Takes a raw string, *not* an implicit `Page` binding — `PageController::show`
   looks up the `Page` itself, and if none matches, falls through to the
   `redirects` table before finally 404ing. Registered last so a page slug
   (or redirect) can never shadow a real route. Covered by
   `test_page_slug_cannot_shadow_a_real_route` and the redirect tests in
   `RedirectsAndIntegrationsTest`.

Admin resource routes bind by **ID** (`{post:id}`, `{page:id}`,
`{category:id}`), not slug — editing a post's slug must not break its own
edit URL mid-request. Public routes bind by **slug** (`{post:slug}` etc.) for
clean URLs. Mixing these up was a real bug caught during testing — see
`memory.md`.

## The design

- The object is six pictures (`public/block/l_*.webp`) on top of each other. The
  numbers that place them are in `resources/js/home/geo.js`; `partials/blueprint`
  is the same object as lines.
- Scroll scenes are tall sections with a sticky stage. With "reduce motion" on,
  they jump instead of moving.
- Parts picked on Services travel to the contact form as `?parts=web,app` and are
  added to the lead's text.
- A guide without its own photo uses a rendered cover (`posts.cover`, list in
  `config/studio.php`).
- Work is off (`show_work`): `/work` sends visitors to the contact form with "See
  your work" chosen, because visitors who saw samples asked for the same thing.

## Content model

- **Work** (`works`, `work_media`): portfolio projects. Paths starting `/site/`
  ship with the code and are never deleted by the admin; anything else is an
  upload on the public disk (`MediaPath`). `is_concept` prints "is a sample
  brand" on the page. `site_url` adds "Open the site".

- **Lead**: contact form submissions. `budget` is validated against
  `Lead::BUDGETS` (allowlist), not free text. If reCAPTCHA is configured
  (see "Integrations"), `g-recaptcha-response` is also required and verified
  server-side before a lead is created. `status` is one of `Lead::STAGES`;
  changing it, the phone or the call date logs a `LeadNote` with `is_event`.
  Emails (`NewLeadReceived`, and `LeadThanks` to the sender when
  `lead_auto_reply` is on, at most one a day per address) go out after the
  response through `defer()`. `LeadThanks` never repeats what the visitor
  typed, so the form can't be used to send someone else's words.
- **Website text** (`App\Support\Copy`, `$copy` in every view): originals and
  field list in `config/copy.php`, edits in `settings` under `text_*`. Only
  text that differs from the original is stored.
- **Drafts**: a public `show` action guards with `Draft::visible($published)`,
  never a bare `abort_unless`. The layout adds the bar and `noindex`.
- **Quote**: `items` is JSON, totals are worked out in the model. The PDF is
  `pdf/quote.blade.php` (Dompdf: tables, no flexbox) with fonts in
  `resources/fonts/pdf`; they have ₹ but no Devanagari.
- **Visits** (`App\Support\Visits`, `CountVisit` middleware on the public GET
  routes): daily totals in `page_views`, one count per page per visit. The
  session remembers the source and last page, which `ContactController` copies
  to the lead.
- **Pictures**: always store uploads through `App\Support\ImageUpload` (WebP,
  shrunk, turned upright). GIFs and very large pictures are kept as they came.
- **Post**: `status` (draft/published) + `published_at`. `scopePublished()` /
  `isLive()` require *both* published status *and* a `published_at` that has
  arrived, so scheduling a future post just works.
- **Category**: posts `nullOnDelete` — deleting a category never deletes its
  posts, they just become uncategorised.
- **Page**: generic admin-authored page. `is_locked` pages (privacy policy,
  terms) can be edited but not deleted, and their slug input is disabled in
  the form — see the disabled-input gotcha in `memory.md`.
- **Testimonial / Faq**: simple sortable content blocks (`is_active`,
  `sort_order`). Testimonials show on the home page, FAQs on Contact; nothing is
  shown when there is none. `FeatureCard`, `TechBadge` and `Stat` keep their
  tables (old migrations and a seeder use them) but have no page and no admin
  screen: the design has no place for them.
- **Media**: standalone upload library (`/admin/media`) — files aren't tied
  to a specific post/page, just uploaded and referenced by copying the URL.
  No picker integration into other image fields yet (each still has its own
  direct upload) — that'd be the natural next step.
- **Redirect**: `from_path` normalized to a leading-slash, no-trailing-slash
  form (`Redirect::normalize()`) so `/old`, `old`, `/old/` all match one row.
  Only fires for URLs that don't match a real route/page — see routing model
  above. Tracks a `hits` counter.
- **Setting**: flat key-value store, `Setting::all_settings()` cached
  forever, busted on any write. Exposed everywhere as `$site` via
  `SiteConfig` (bound in `AppServiceProvider`). Field list lives in
  `config/site.php` under `groups` — add a key there and
  it appears on its screen automatically, no controller change needed.
- **SeoMeta**: one row per page that has SEO settings of its own. Keys are `home`,
  `services`, ... (config/seo.php) and `post:5`, `page:2`, `product:1`,
  `category:3`, `work:4` (trait `HasSeo`). Title and description of written pages
  stay on their own record; everything else is on the row.
- **MissingUrl**: addresses that gave a 404 (`bootstrap/app.php`), at most 300,
  without the usual scanner noise.
- **User**: `role` (`admin` | `editor`, see `User::ROLES`). Admins reach
  everything; editors are blocked (403, via `EnsureAdmin` middleware) from
  Settings, SEO, Users, and Redirects, and those links are hidden from their
  sidebar entirely (`admin/partials/nav.blade.php`). `UserController` refuses to delete or
  demote the *last* remaining admin — see `UserRolesTest`.

## SEO

A controller passes `$seo` (`Seo::page('services')` for fixed pages, or `key`,
`title`, `description`, `jsonld`, ...). The layout calls `Seo::for($seo)`, which
puts what the admin set on top and prints title, description, canonical, robots,
Open Graph, JSON-LD and the trackers.

- **New fixed page**: add it to `config/seo.php`. It is then in the admin, the
  sitemap and llms.txt.
- **Structured data**: business, website and breadcrumbs on every page, plus what
  the controller passes. Blocks from the schema maker and pasted JSON-LD come after
  that. Always print it through `json_encode`: Blade reads `@context` in a template
  as a directive.
- **Tag Manager**: `gtm_id` for the site, and per page `gtm_mode` = site, also,
  only or none. With `tracking_wait` on, nothing loads before Accept, except when
  the address has `gtm_debug` (Google's Tag Assistant).
- **Addresses**: renaming a post, page, topic, product or project makes a redirect
  by itself. `/robots.txt` is a route, so `public/robots.txt` must not exist.
- FAQ markup is still printed, but Google stopped showing FAQ results in May 2026.

## Integrations

All optional, all off until an admin fills in the field.

- **Tracking** (SEO, Tracking): Tag Manager, Analytics, Meta Pixel and code for
  every page. IDs are format-checked in `Seo`; pasted code is printed as it is.
- **reCAPTCHA v2** (Settings): once both keys are set, the contact form shows the
  checkbox and the `Recaptcha` rule checks it (mocked in `RecaptchaTest`).
- The CSP (`SecurityHeaders`) allows Google, Meta and reCAPTCHA by name. On a page
  with Tag Manager or pasted code it allows any https address and `unsafe-eval`,
  because nobody can list in advance what a tag loads. The admin never opens up.

## Two-factor auth

Self-service, per-account, at `/admin/security` — any role can enable it for
their own login, independent of admin/editor permissions.

- `app/Support/Totp.php`: hand-rolled RFC 6238 TOTP (HMAC-SHA1, 30s period, 6
  digits) plus its own base32 encode/decode. **Verified against the official
  RFC 6238 Appendix B test vectors**, not just self-consistency — see
  `tests/Unit/TotpTest.php`. No QR code generation (would need an image
  library or a third-party API call that would see the secret in plaintext);
  setup shows a manual entry key instead, which every authenticator app accepts.
- Login flow (`AuthController`): `Auth::validate()` checks the password
  *without* logging in. If the account has 2FA
  (`User::hasTwoFactorEnabled()` — a secret AND a confirmed timestamp, so a
  secret sitting mid-setup never gates login), the user id goes into
  `session('2fa.user.id')` and the request redirects to `/admin/2fa`; only a
  correct TOTP code or an unused recovery code there calls `Auth::login()`.
  There is no intermediate state where the request is "half logged in."
- 8 single-use recovery codes are issued when 2FA is confirmed (and can be
  regenerated), for the lost-device case. Shown exactly once via a flashed
  session value, never stored in plaintext anywhere retrievable afterward
  (`two_factor_recovery_codes` is `encrypted:array` cast, and a used code is
  removed from the array immediately).
- Disabling requires re-entering the current password (`current_password`
  validation rule).
- `TwoFactorAuthTest` covers the full loop: setup → wrong-code rejection →
  confirm → password-required login → correct/wrong TOTP → recovery code
  (and its single-use property) → disable → the secret never appearing in
  `$user->toArray()`.

## Security headers

`app/Http/Middleware/SecurityHeaders.php`, registered globally in
`bootstrap/app.php`, on every response (public and admin): `X-Frame-Options`,
`X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, a CSP
(`'unsafe-inline'` allowed for script/style — the pages use inline
styles and there are a few inline `<script>` blocks; a
nonce-based strict CSP would need those extracted first), and
`Strict-Transport-Security` sent only once `$request->secure()` is true.

## Local environment

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=dbvoid
DB_USERNAME=root
DB_PASSWORD=
```

Admin login: `admin@voidlayer.in` / `password` (from `ADMIN_EMAIL` /
`ADMIN_PASSWORD` in `.env`, applied by `AdminUserSeeder`; role is always
`admin` for this seeded account).

Setup from scratch:
```
php artisan migrate
php artisan storage:link
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=ContentSeeder
php artisan db:seed --class=HomepageContentSeeder
php artisan db:seed --class=ProductSeeder
php artisan db:seed --class=WorkSeeder
```

Tests run against in-memory SQLite (`phpunit.xml`), never touch `dbvoid`:
```
php artisan test
```

## Known non-issues (checked, not bugs)

- `php artisan db:show` throws on this MariaDB instance
  (`performance_schema.session_status` missing) — that command probes a
  MySQL-only table. Real queries work fine; don't use `db:show` to sanity
  check the connection, use a real query instead.
- On this machine, `curl -F` (multipart) from Git Bash silently fails
  (`000`) against `php artisan serve` for file uploads specifically — not a
  server bug. Image upload is verified instead via `Storage::fake()` +
  `UploadedFile::fake()` in the test suite, which exercises the real
  controller code without going through curl.

## Not done / deliberately out of scope

- No rich WYSIWYG editor — `admin/partials/editor.blade.php` is a plain
  textarea with a toolbar that wraps the selection in HTML tags. Dependency-
  free on purpose.
- No picker between the Media library and other image fields (each still uploads
  directly).
- Quotation PDFs keep their own look.
