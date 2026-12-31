{{-- Self-contained on purpose: no layout, no $site, no database. A 500 can
     mean the database (or the app itself) is down, and an error page that
     needs either would fail too. --}}
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <title>Something went wrong | {{ config('app.name') }}</title>
    <style>
      body { margin: 0; min-height: 100vh; display: grid; align-content: center; padding: 6vw; box-sizing: border-box; background: #f3f4f6; color: #0e0f12; font: 18px/1.5 Geist, system-ui, -apple-system, "Segoe UI", sans-serif; }
      h1 { font-size: clamp(46px, 7vw, 104px); line-height: 1; letter-spacing: -.045em; font-weight: 600; margin: 0 0 22px; }
      p { color: #5d6068; max-width: 34em; margin: 0 0 30px; }
      a { display: inline-block; background: #0e0f12; color: #fff; padding: 12px 24px; border-radius: 24px; font-weight: 500; text-decoration: none; }
    </style>
  </head>
  <body>
    <main>
      <h1>Something went wrong</h1>
      <p>An unexpected error happened on our side. It has been logged. Please try again in a few minutes.</p>
      <a href="/">Go to the home page</a>
    </main>
  </body>
</html>
