# FinSet — Pass 1: Security Foundation + Shared Design System

This pass rebuilds the *foundation* the rest of the app will sit on. It does not yet
touch every feature page (expenses, income, recurring, goals, reports, admin CRUD) —
that's Pass 2. What's here is meant to be the pattern those pages will follow.

## What changed

**Database layer — `config/database.php`**
Switched from raw `mysqli_query()` string interpolation to PDO with prepared
statements (`query()`, `queryOne()`, `execute()`, `insertGetId()`). This is the fix
for the SQL injection holes that existed in almost every original file
(login, register, categories, users, expenses, budget, recurring, goals, messages).
Every new/rewritten file uses these helpers — no raw SQL strings with variables
baked in anywhere.

**Auth & security — `includes/auth.php`**
- `require_user()` / `require_admin()` — single source of truth for route protection
- CSRF tokens (`csrf_field()` / `csrf_verify()`) on every POST form
- `e()` — short `htmlspecialchars()` wrapper used on all output, closing the XSS gaps
  (e.g. the old `profile.php` echoed name/email raw)
- Session cookie hardened (`httponly`, `SameSite=Lax`), `session_regenerate_id()` on login
- Flash message system (`flash_set()` / `flash_get()`) replacing inline `if(isset($success))` echoes

**Removed / flagged for removal:**
- `phpinfo.php`, `test.php`, `generate_admin.php` — debug/setup files that were
  publicly reachable. Not carried into the new structure at all.
- Google OAuth (`google-login.php` / `google-callback.php`) — left out for now.
  The original had a hardcoded Client ID/Secret and an incomplete callback (it never
  actually exchanged the code or logged anyone in). **You should rotate that secret
  in Google Cloud Console** since it's been in this conversation. If you want Google
  login in the rebuild, I'll implement it properly with env vars in a later pass.

**Design system — `assets/css/style.css`**
One shared visual identity (deep navy/indigo + purple-teal accent, soft shadows,
rounded cards) used by the public site, auth pages, and the app dashboard shell —
replacing the three different inline-styled looks the original had (admin panel,
user panel, public site all looked like different products).

**Shared layout partials — `includes/`**
- `sidebar.php` — single nav component for all user-side pages (was duplicated
  inline in every file before)
- `admin_sidebar.php` — same idea for the admin panel
- `header.php` — topbar with live notification count
- `flash.php` — renders flash messages consistently

**Rewritten with the new foundation:**
`index.php` (landing), `login.php`, `register.php`, `logout.php`, `profile.php`,
`admin/login.php`.

Validation tightened in `register.php`: removed the old 8-character **maximum**
password length (that was a security bug, not a feature), now enforces a sane
minimum instead.

## What's NOT done yet (Pass 2+)

Everything else — expenses, income, budget, recurring transactions, savings goals,
notifications, contact/messages, reports, and the full admin panel (dashboard,
users, categories, messages, logs) — still needs to be ported onto this same
foundation (PDO helpers + CSRF + shared layout + design system). The HTML/CSS in
those files is the old inline-styled Bootstrap markup and the queries are still the
original raw-interpolated ones; I held off rewriting all of them in one pass so you
can review this foundation first rather than getting a huge diff to review blind.

Also still open from your original feature list: advanced filters/bulk actions on
transactions, CSV import/export, receipt attachments, smart insights, calendar view,
financial health score refinements, badges/achievements, etc.

## Before this runs anywhere

1. Run the SQL dump to create the database, then update `config/database.php`
   credentials (or better, set `DB_HOST` / `DB_NAME` / `DB_USER` / `DB_PASS` as real
   environment variables — the file already reads from `getenv()` first).
2. Delete `phpinfo.php`, `test.php`, `generate_admin.php` from your live server if
   they're still deployed anywhere.
3. Rotate the Google OAuth client secret.
4. The `users` table's `status` enum is `active`/`blocked` in your SQL dump, but the
   old admin `users.php` toggled `active`/`inactive` — I aligned `login.php` to the
   real enum (`blocked`) so the block-check actually works; the admin toggle page
   will need the same fix in Pass 2.

## Next step

Pass 2: port expenses, income, budget, recurring, savings, reports, and the admin
panel onto this foundation, page by page, in the same pattern shown here. Let me
know if you want me to proceed straight through, or stop after each module for review.
