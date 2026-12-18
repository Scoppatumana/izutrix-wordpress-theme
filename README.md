# IzuTrix WordPress theme

Custom WordPress theme I designed and wrote from scratch for **IzuTrix**, an IT support company for businesses. Live at **https://izutrix.com** since November 2026.

No page builder: every page is a PHP template, and the client edits all text and photos from the normal WordPress page editor through custom fields.

## What I built

- **Templates:** `front-page.php`, `home.php`, `archive.php`, `single.php`, `page.php`, `404.php`, and 11 page templates (`tpl-*.php`) for the service and company pages, with shared parts in `parts/`.
- **Custom field system:** each page's editable fields are defined in JSON (`fields/*.json`) and rendered as meta boxes in the editor, with sensible defaults so the site never shows empty sections.
- **Theme settings:** Settings > IzuTrix Settings for contact details and integration keys (stored in options, never in code).
- **Google reviews:** `inc/reviews.php` pulls live reviews from the Google Places API (New) and caches them.
- **Enquiry endpoint:** `api/enquiry.php` handles the contact form with validation, spam protection and rate limiting; private files live outside the web root.
- **Site chat assistant:** `api/chat.php` answers visitor questions from the site's own content (`api/chat_kb.php`), with rate limits, a same-origin check and a built-in fallback answer engine. It is switched off on the live site at the client's request.
- **Performance:** deferred scripts, responsive images and lean hand-written CSS (`assets/`).

## Install

Copy the folder to `wp-content/themes/`, activate it, then fill in Settings > IzuTrix Settings. API keys are entered in the admin, not in code.

Shared with the client's permission. All keys and private files are excluded.
