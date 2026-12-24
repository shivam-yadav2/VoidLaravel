VOID LAYER — UPDATE PACKAGE (built 18 Oct 2026)
===============================================

The live server (voidlayer.in) is running commit dffd5a9 ("optimised", 18 Aug),
plus one newer custom.css. Everything after that is missing, which is why
https://voidlayer.in/products currently shows a 500 error.

This package brings the server up to date with the latest code.

CONTENTS
  upload.zip         165 files, already in their correct folders
  UPLOAD-FILES.txt   the same list as plain text
  DELETE-FILES.txt   51 old files to remove from the server

0. BACK UP FIRST
   - Export the live database (phpMyAdmin → Export, or mysqldump).
   - Download a copy of the current site folder.

1. UPLOAD
   Extract upload.zip into the Laravel project root on the server (the
   folder that contains app/, public/, routes/ …) and overwrite existing files.
   Do NOT upload or overwrite the server's .env, vendor/ or storage/ folders.

2. DELETE OLD FILES (recommended)
   Delete the files in DELETE-FILES.txt. Nothing breaks if some are left behind,
   but please DO delete:
     - public/assets/webfonts/fa-duotone-*, fa-light-*, fa-thin-*
       (Font Awesome PRO fonts, which need a paid licence)
     - public/assets/js/ScrollToPlugin.min.js, TextPlugin.js
       (old paid GSAP plugins)

3. RUN THESE COMMANDS ON THE SERVER (SSH / hosting terminal), in the project root
     php artisan migrate --force
     php artisan storage:link              (it's fine if it says "already exists")
     php artisan db:seed --class=ProductSeeder --force
     php artisan optimize:clear
     php artisan config:cache
     php artisan route:cache
     php artisan view:cache

   What `migrate` does to the live database (none of it touches blog posts or leads):
     - adds the 2FA replay-protection column to users
     - removes only the three fake template testimonials (exact text match)
     - fixes support hours "8/7" and the phone format, only if still the defaults
     - updates the privacy policy cookie paragraph, only if it's still the seeded text
     - creates the products tables
   ProductSeeder adds SolarOS (skipped if it already exists).

4. CHECK THE SERVER .env (keep production values)
     APP_ENV=production
     APP_DEBUG=false
     APP_URL=https://voidlayer.in
     SESSION_SECURE_COOKIE=true
   Optional:
     MAIL_MAILER / MAIL_HOST / MAIL_PORT / MAIL_USERNAME / MAIL_PASSWORD
       → so new contact-form leads are emailed to you
     APP_DISPLAY_TIMEZONE=Asia/Kolkata   (already the default)
   If you change .env, run `php artisan config:cache` again.

5. VERIFY
   https://voidlayer.in            new header ("void layer" + plus menu)
   https://voidlayer.in/products   SolarOS card → click → detail modal
   https://voidlayer.in/admin      log in → Products appears in the sidebar
   Submit the contact form once  → it appears under Admin → Leads
