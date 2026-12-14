# CampusConnect — Online College Application Portal

Web Technology — Assignment 2
Topic #8: College Application Form (HTML · CSS · JavaScript · jQuery · PHP)

| | |
|---|---|
| Student | Harsh Abhinav |
| USN | 1SP24CS028 |
| College | SEA College of Engineering & Technology, Bengaluru (VTU) |

A one-portal admissions form where the applicant picks a **degree**, a **branch**, up to **three colleges** from a catalogue, and fills the rest of the form across a 7-step wizard. Submits as a plain POST and the server renders a formatted **Application Receipt** directly in the response.

> Academic assignment demo. All colleges in the catalogue are fictional. Do not enter real ID numbers.

---

## Project structure (Vercel-ready)

```
college-application/
├── api/
│   ├── index.php          GET /         → renders the empty form
│   └── submit.php         POST /submit  → validates → receipt OR form with errors
├── lib/
│   ├── config.php         portal constants, security headers
│   ├── catalogue.php      degrees, branches, quotas, exams, sample colleges
│   ├── helpers.php        e(), old(), err(), HMAC-signed CSRF + captcha
│   ├── validate.php       validators + upload checks
│   └── views/
│       ├── form.php       7-step form markup
│       └── receipt.php    formatted application receipt
├── public/
│   ├── css/style.css      tokens, components, dark-mode, @media print
│   ├── js/app.js          jQuery wizard, college picker, cascading selects
│   └── favicon.svg
├── dev-router.php         local PHP built-in server router
├── vercel.json            Vercel rewrites + PHP runtime
├── .htaccess              Apache rewrites (for Render)
├── Dockerfile             php:8.3-apache (for Render)
└── README.md
```

## Run locally

```bash
cd College_Application
php -S localhost:8000 dev-router.php
```

Open <http://localhost:8000>.

The dev router maps `/` → `api/index.php`, `/submit` → `api/submit.php`, and serves anything under `public/` as a static file.

## Environment variable

Set **`APP_SECRET`** to a random string of 32+ chars. It signs the CSRF and human-check tokens. In local dev the code falls back to a built-in value and logs a warning. In production (`VERCEL=1` or `RENDER=1`) the app refuses to run without it.

## Deploy to Vercel (PHP via community runtime)

Vercel has no official PHP runtime — this project uses [vercel-community/php](https://github.com/vercel-community/php). Pin the version in `vercel.json` and test after each deploy.

1. Push this repo to GitHub.
2. Go to <https://vercel.com/new> → **Import** the repo.
3. Framework Preset: **Other**. Leave Build/Output settings empty.
4. Project **Settings → Environment Variables** → add `APP_SECRET` (Production, Preview, Development).
5. Click **Deploy**.
6. Open the `*.vercel.app` URL.

If a deploy shows "failed to open stream" for a `lib/` file, the `includeFiles` line in `vercel.json` is the fix (it's already there).

## Deploy to Render (Docker — fallback)

The project is also deployable as a Docker web service on Render.

1. In Render: **New → Web Service** → connect this repo → **Runtime: Docker** → **Free**.
2. Add env var **`APP_SECRET`** and `RENDER=1`.
3. Click **Deploy**. The URL is `https://<name>.onrender.com`.

## Form at a glance

**Step 1 — Degree, branch & colleges**
- Degree: B.E., B.Sc., B.Com, BBA, BCA, M.Tech, MBA, MCA (radio cards).
- Branch: filtered by chosen degree, with 2nd/3rd preferences.
- Colleges: card picker with search, city chip filter, max 3 selections, reorderable "Your choices" tray.
- Admission quota: options depend on the degree.

**Step 2 — Personal** full name, DOB (live age), gender chips, blood group, nationality, category, mother tongue.

**Step 3 — Contact** e-mail, mobile (6-9 start, 10 digits), alt mobile, permanent + current address with "same as" copy-and-lock, city, state, PIN (6 digits, no leading 0).

**Step 4 — Parent / guardian** father / mother / guardian details + annual income band.

**Step 5 — Academics** Class X (board / school / year / %), Class XII. PCM block (B.E./M.Tech) or Stream + % block (others). Graduation block for PG degrees. Entrance exam block from the degree's exam list.

**Step 6 — Documents & extras** passport photo (JPG/PNG ≤ 1 MB, 200×250–2000×2500 px with instant preview), optional signature (≤ 500 KB) and marks card (PDF/JPG/PNG ≤ 1.5 MB, name + size only on the receipt), hostel / transport chips, extra-curriculars, SOP (50–300 chars with counter), how did you hear about us.

**Step 7 — Review & submit** jQuery-rendered review cards with Edit links; declaration checkbox; HMAC-signed human-check sum.

## Security notes

- Stateless CSRF: token = `timestamp.hmac_sha256(timestamp, APP_SECRET)`, max age 2 hours, compared with `hash_equals`.
- Stateless human check: form shows `a + b` and carries `timestamp.hmac_sha256(timestamp.a.b, APP_SECRET)` — server recomputes with user's answer.
- Honeypot `website` field — any value → silent 303 redirect.
- Catalogue validation on the server: every degree/branch/quota/exam/college id is re-checked against `lib/catalogue.php`. The browser's filtering is never trusted.
- Every output escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` — `<script>` in any field renders as plain text.
- Uploads: `is_uploaded_file`, real MIME via `finfo`, size limit in PHP code and in `php.ini`.
- Files kept only in memory as base64 data URIs for the receipt — nothing is written to disk.
- Security headers: `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options: DENY`, `Cache-Control: no-store`.
- `display_errors=Off` in production.

## Why stateless

Vercel runs each request in a serverless function; `$_SESSION` and files on disk are unreliable across instances. So:

- No sessions anywhere.
- Flash errors re-render the form in the same POST response (HTTP 422) with values preserved as `$old = $_POST`. Users have to re-pick files after an error.
- The success receipt is rendered as the POST response itself (HTTP 200) — not via redirect. A browser refresh on the receipt will prompt to resubmit; the receipt has a "New application" link and a note pointing to it.

## Viva cheatsheet

- GET vs POST and why uploads need `enctype="multipart/form-data"`.
- Why validation runs twice and which copy is trusted.
- `htmlspecialchars` and what XSS it prevents.
- CSRF explained, then how an HMAC-signed stateless token works (no session needed).
- Why sessions and disk writes don't work on serverless, and how the receipt is rendered in the POST response itself.
- What `vercel.json` rewrites do and why a community PHP runtime is needed on Vercel.
- How the catalogue array drives cascading dropdowns and college filtering without AJAX, and why the server re-validates the choices.
- How jQuery drives the wizard, the college picker, and the review panel.
- How the CSS design tokens make the UI consistent across light and dark themes.

## Confirm / tweak

- `PORTAL_NAME` and `ACADEMIC_YEAR` in `lib/config.php`.
- Degree/branch/quota/exam/college catalogue in `lib/catalogue.php` — replace with your own as long as the shape stays the same.
- Default state (`Karnataka`) and nationality (`Indian`) in `lib/views/form.php`.
