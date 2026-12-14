# Online College Application Portal

Web Technology — Assignment 2
Topic #8: **College Application Form** (HTML · CSS · JavaScript · jQuery · PHP)

| | |
|---|---|
| Student | Harsh Abhinav |
| USN | 1SP24CS028 |
| College | SEA College of Engineering & Technology, Bengaluru (VTU) |

> This repository is an **academic demo**. Do not enter real ID numbers.
> The site uses a placeholder institution name (`Demo Institute of Engineering & Technology`), which can be changed in `config.php`.

---

## What this app is

A multi-step B.E. admission application form that:

1. Collects programme, personal, contact, parent/guardian, academic, document and declaration details across **7 wizard steps** (jQuery).
2. Validates every rule on the **client** (jQuery/JS) *and* re-validates on the **server** (PHP) — the server-side check is authoritative.
3. On success, renders a styled **acknowledgement page** with an application number, the applicant's photo, every entered field, and a Print button (print stylesheet included).
4. Submits as a plain HTTP `POST` (no AJAX), so the browser shows the PHP-rendered result page.

## Technology map (as graded)

| Requirement | Where |
|---|---|
| HTML5 semantic form | `index.php`, `success.php` |
| CSS (screen + print) | `assets/css/style.css` |
| Vanilla JavaScript | live age, `FileReader` photo preview, `beforeunload` guard — `assets/js/app.js` |
| jQuery 3.7.1 | 7-step wizard, inline validation, conditional fields, review panel — `assets/js/app.js` |
| PHP 8.x | `index.php`, `submit.php`, `success.php`, `includes/helpers.php`, `includes/validate.php` |

## Project layout

```
college-application/
|-- index.php            # form page (7 steps), sticky errors and values
|-- submit.php           # POST handler: validate -> $_SESSION -> redirect
|-- success.php          # formatted acknowledgement / print page
|-- config.php           # COLLEGE_NAME, ACADEMIC_YEAR, allowed option lists
|-- includes/
|   |-- helpers.php      # e(), old(), error(), csrf_token(), captcha, fmt
|   `-- validate.php     # field validators + master validate_application()
|-- assets/
|   |-- css/style.css    # screen + @media print
|   `-- js/app.js        # jQuery wizard, validators, review panel
|-- Dockerfile           # for Render deployment
|-- .dockerignore
`-- README.md
```

## Run locally

Requires PHP 8.1+.

```bash
cd College_Application
php -S localhost:8000
```

Open <http://localhost:8000>.

## Deploy to Render (free Docker web service)

1. Push this repo to **GitHub**.
2. In Render: **New -> Web Service -> connect the repo -> Runtime: Docker -> Instance type: Free -> Deploy**.
3. If the deploy log says "no open port detected", add environment variable `PORT=80` and redeploy.
4. The live URL looks like `https://your-service.onrender.com`.

> The free tier sleeps after inactivity and takes a few seconds to wake. Open the URL once a minute before any demo.

**Note.** Netlify, Vercel and GitHub Pages cannot host this project — they are static-only and will not execute `submit.php`.

## Fields and validation rules (summary)

Server-side rules in [`includes/validate.php`](includes/validate.php). The client-side mirrors them for immediate feedback.

### Step 1 — Programme
- Programme: `Bachelor of Engineering` (fixed).
- 1st and 2nd branch preference: required, must be from the allowed list, must differ.
- 3rd branch preference: optional, must differ from 1 and 2.
- Admission quota: one of Government (KCET) / Management / COMEDK.

### Step 2 — Personal
- Full name: 3–60 chars, letters / spaces / `.` / `'` only.
- DOB: not in the future; age 16–30; live age display.
- Gender, Category, Nationality: required (whitelisted selects).
- Blood group, Mother tongue: optional.

### Step 3 — Contact
- E-mail: `filter_var(FILTER_VALIDATE_EMAIL)`, up to 120 chars.
- Mobile / alternate mobile / guardian mobile: `^[6-9]\d{9}$`.
- PIN: `^[1-9]\d{5}$`.
- Permanent address, Current address: 10–200 chars. "Same as permanent" copies and locks the current address.
- City, State: required.

### Step 4 — Parent / guardian
- Father / mother name: name rules.
- Father occupation (R), mother occupation (O): 2–40 chars.
- Annual family income: band select, required.

### Step 5 — Academics
- Class X: board, school (3–80), year (last 8), percentage (35.00–100.00).
- Class XII: board, college (3–80), year (last 6; ≥ X year + 2).
- PCM: obtained ≤ maximum; **total and percentage are recomputed in PHP** (the server value wins).
- PCM < 45% → non-blocking warning.
- Entrance exam block (KCET/COMEDK): roll (6–15 alphanumeric), year, positive score.

### Step 6 — Documents
- Photo (R): JPG/PNG, ≤ 1 MB, 200×250 — 2000×2500 px. MIME checked via `finfo`, dimensions via `getimagesize`. Thumbnail preview with `FileReader`.
- Signature (O): JPG/PNG, ≤ 500 KB.
- Marks card (O): PDF/JPG/PNG, ≤ 2 MB — only name/size shown on the acknowledgement.
- Hostel / Transport (R).
- Extra-curriculars (O, checkbox group whitelisted on server).
- Statement of purpose (R): 50–300 chars with a live counter.

### Step 7 — Review & declaration
- Review panel built by jQuery from live field values, with per-section **Edit** links.
- Declaration checkbox (R) — Submit button disabled until ticked.
- Human check: server-side additive sum stored in `$_SESSION`.
- Honeypot (`website`) and per-session CSRF token.

## Security notes

- CSRF token generated with `random_bytes(32)`, compared with `hash_equals`.
- Session cookie flags: `httponly`, `samesite=Lax`, `secure` behind HTTPS/proxy.
- Session ID regenerated on successful submit.
- Every output is escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` — try typing `<script>alert(1)</script>` into any field and it shows as plain text.
- Uploads: `is_uploaded_file`, real MIME via `finfo`, size limit in PHP and in `php.ini` (`upload_max_filesize=3M`, `post_max_size=8M`).
- Files are read into memory as base64 data URIs on success; **nothing is written to disk**, and PHP removes its temporary upload files at the end of the request.
- Redirect-after-POST (`303 See Other`) — refreshing the success page never resubmits.
- Response headers: `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`.
- `display_errors=Off` in production.

## Viva checklist

- GET vs POST and why uploads need `enctype="multipart/form-data"`.
- Why validation is done twice; the server is the authority.
- `htmlspecialchars` and what XSS it prevents.
- CSRF token: creation, storage, comparison.
- `$_SESSION` as the bridge between `submit.php` and `success.php`.
- Redirect-after-POST pattern.
- `$_FILES` and the `finfo` real-MIME check vs trusting the extension.
- How jQuery controls the wizard, hides exam fields by quota, builds the review.
- Why this project cannot be hosted on Netlify / Vercel / GitHub Pages.

## Confirm choices

Items marked **[CONFIRM]** in the PRD you can review here:

- `COLLEGE_NAME` and `COLLEGE_SHORT` in `config.php`.
- Default state (`Karnataka`) in the State select.
- Default nationality (`Indian`).
- Academic year `2026-27`.
