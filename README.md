# Void Layer — Laravel site

The Voidlayer studio site: a 3D market lane where every shop is a project,
with a full content-managed backend: lead capture, portfolio, a blog, admin-editable policy pages, a
dynamic homepage/about/services CMS, role-based admin accounts, a media
library, marketing integrations, redirects, and optional two-factor auth —
all editable from `/admin` without touching code.

**See also:** [`context.md`](context.md) for how the project is put
together, [`memory.md`](memory.md) for decisions and gotchas hit along the
way, [`DEPLOYMENT.md`](DEPLOYMENT.md) for the production checklist. Read
those before making structural changes or going live.

## Requirements

- PHP 8.2+ with `pdo_mysql`
- XAMPP MySQL/MariaDB
- Composer
- Node 20+, only to change CSS or JS (`npm install`, then `npm run dev` or `npm run build`)

## Database

Configured in `.env` to match the local XAMPP instance:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=dbvoid
DB_USERNAME=root
DB_PASSWORD=
```

Set up (or reset) the schema, admin account and default content:

```bash
php artisan migrate
php artisan storage:link
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=ContentSeeder
php artisan db:seed --class=HomepageContentSeeder
php artisan db:seed --class=ProductSeeder
php artisan db:seed --class=WorkSeeder
```

All seeders are safe to re-run: they never overwrite an admin's edits.

## Running

```bash
php artisan serve
```

To serve through Apache instead, point the vhost **document root at `public/`**
(never the project root — that would expose `.env`).

## Admin

| | |
|---|---|
| URL | `/admin/login` |
| Email | `admin@voidlayer.in` |
| Password | `password` |

**Change the password before this is reachable from anywhere but localhost.**
Credentials come from `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env`; edit those and
re-run `AdminUserSeeder`.

From `/admin` you can manage:

- **Leads** — contact form submissions with a stage (new, contacted, quote
  sent, won, lost, archived), notes, a next call date and WhatsApp, call and
  email buttons. Search, CSV export, and a "Call today" list on the dashboard.
- **Quotations** — items, discount, GST and terms become a PDF. The client gets
  a private link (`/quote/{token}`) by WhatsApp or email, and you see when it
  was opened. Sending or accepting one moves its lead along.
- **Report** — visits a day, most viewed projects, where visits and leads come
  from. Daily totals only; staff and bots are left out.
- **Website text** — the words on the fixed pages (headline, six layers, the
  steps, About, SolarOS). An emptied field goes back to its original text.
- **Work** — the portfolio: the shops on the home page lane and the pages at
  `/work`. Text, colours, lettering, live link, screens, reels. The "Lane order
  and shutters" tab sets the order by dragging, and what each shutter says.
- **Drafts** — "Preview draft" on posts, projects, products and pages opens the
  real page for signed-in staff only.
- **Blog** — posts with a featured image, category, draft/published status,
  scheduled publishing, reading time, and per-post SEO fields.
- **Categories** — deleting one keeps its posts; they just become
  uncategorised.
- **Pages** — generic content pages. Privacy Policy and Terms & Conditions
  ship pre-seeded and *locked*: editable, not deletable, slug fixed. Add
  more pages freely.
- **Testimonials / FAQs / Feature cards / Tech badges / Stats** — the
  homepage, About, and Services content blocks that used to be hardcoded
  (including fake placeholder testimonial names) are now fully admin-managed.
- **Media library** — standalone image uploads; copy a URL to use anywhere.
  Pictures uploaded anywhere in the admin are shrunk and saved as WebP.
- **Team** *(admin only)* — add/edit/remove accounts, each `admin` or
  `editor`. Editors can't reach Settings, SEO, Team, or Redirects. The last
  remaining admin can't be demoted or deleted.
- **Security** *(every account)* — optional TOTP two-factor auth (Google
  Authenticator, Authy, 1Password, …), self-service per account, with
  one-time recovery codes.
- **SEO** *(admin only)* — per-page meta title/description/social
  image/noindex for the fixed pages. Blog posts and content pages carry
  their own meta fields on their own edit screens.
- **Settings** *(admin only)* — contact details, social links, footer copy, lead
  emails (where alerts go, the automatic reply, a test button),
  and Integrations (Google Analytics, Meta Pixel, reCAPTCHA v2, custom
  head/body code) — all optional, off until filled in.
- **Redirects** *(admin only)* — 301/302 redirects for old URLs, with a hit
  counter. Only fires for URLs that don't match a real page or route.

## Structure

```
resources/views/
  layouts/app.blade.php      page shell: head, header, footer, tracking
  partials/                  header, footer, seo, tracking, reel, work-video, stages
  pages/                     home, work, services, about, contact, blog, products, page
  pages/products/custom/     a product's own designed page, named after its slug
  admin/                     one folder per resource; layout.blade.php has the sidebar nav

resources/css/site.css       the whole public site's CSS
resources/js/site.js         every page: menu, videos, reels
resources/js/home.js         home page: text over the lane, six layers
resources/js/lane.js         the 3D lane (three.js), downloaded after the page is on screen

public/build/                built by Vite and committed, the server needs no Node
public/site/                 the design's files: 3D shops, videos, pictures
public/assets/css/admin*.css the admin UI, separate from the public site

config/lane.php              which 3D shops exist, their shutters, the clock
config/studio.php            services layers, stages, SolarOS page lists
config/site.php              settings defaults + the fields on /admin/settings and /admin/seo

app/Support/Lane.php         the JSON the 3D lane reads
app/Support/Menu.php         the main menu
```

Routes are in `routes/web.php`. Public write endpoint: `POST /contact`. The
catch-all `GET /{page}` for admin-managed pages (which also checks the
`redirects` table) is registered **last** so it can never shadow a real route.

## Notes

- After changing `resources/css` or `resources/js`, run `npm run build` and
  commit `public/build`.
- The contact form posts to Laravel with CSRF, server-side validation, a
  honeypot field, and optional reCAPTCHA v2 (once configured in Settings).
  `budget` is validated against `Lead::BUDGETS`, which also renders the pills.
- `POST /contact` is rate limited to 8/min per IP; admin login and the 2FA
  challenge to 6/min each.
- The admin's rich text editor is a dependency-free plain textarea with a
  toolbar (`admin/partials/editor.blade.php`) — no CDN, works offline.
  Content is stored and rendered as raw HTML; safe because only authenticated
  admins can write it. Same trust model applies to the custom head/body code
  and reCAPTCHA/TOTP secrets — all admin-only surfaces.
- `php artisan test` runs the full suite (including a TOTP unit
  test verified against the official RFC 6238 vectors) against in-memory
  SQLite — it never touches the real `dbvoid` database.
