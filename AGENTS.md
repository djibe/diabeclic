# AGENTS.md — DiabeClic (SvelteKit)

Guide for AI agents and developers working on this repository. Read it entirely before changing code.

## 1. Project overview

DiabeClic is a French, free, independent therapeutic-education website about type 2 diabetes:

- **283 quiz questions** (Vrai / Faux / Je ne sais pas) with sourced corrections, grouped in 6 active themes;
- **Q/A education pages** per theme (indexable, FAQPage JSON-LD);
- **health calculators** for patients and clinicians (FINDRISC, IPAQ, STOP-BANG, IIEF-5, hypoglycemia
  questionnaire, cardiovascular prevention, diabetes follow-up).

It was ported from a legacy PHP/MySQL/jQuery application, preserved read-only in `legacy/` for reference.
The SvelteKit app lives at the repository root.

**The site is read-only by design.** No database, no server-side persistence, no analytics, no third-party
scripts. Medical calculator inputs never leave the browser. The only outbound user data is the contact
message, handled by Netlify Forms.

## 2. Stack and versions

- SvelteKit **3.5.3** (config in `vite.config.ts`, see §3), Svelte **5.61.1** (runes mode forced), Vite **8.4.4**
- TypeScript **6.0.3** — deliberately not 7.x: `svelte-check@4.8.1` and `@sveltejs/kit@3.5.3` require
  `typescript ^6.0.0 || ^7.1.0`, and 7.0.x is not accepted by their peer range.
- `@sveltejs/adapter-netlify` **7.1.1** with `edge: false`, `nodeVersion: 'nodejs24.x'`, default publish dir `build`
- Bootstrap **5.3.9** compiled from Sass with the PaperKit 2 palette; `@popperjs/core` 2.11.8;
  `@fontsource/roboto` / `@fontsource/montserrat` (self-hosted fonts)
- Zod 4 (data schema), Vitest 5 (unit tests), Playwright 1.66 (e2e), ESLint 10 + Prettier 3
- Node **24** (`.nvmrc`, `netlify.toml`); minimum 22.17

Dependencies are pinned to exact versions in `package.json`. When upgrading, re-run `npm run check`,
`npm test` and `npm run build`; check the SvelteKit v3 migration guide before bumping a major.

## 3. SvelteKit 3 conventions (do not use v2 patterns)

- **No `svelte.config.js`.** Everything is configured in `vite.config.ts` through `sveltekit({...})`.
- **`#lib/*` imports only, with explicit extension**: `import { computeImc } from '#lib/calculators/imc.ts'`.
  The alias is declared in `package.json#imports` (`"#lib/*": "./src/lib/*"`). `$lib` does not exist.
- `$app/state` (`page`, `navigating`), never `$app/stores`.
- `$app/env` (`dev`, `browser`, `building`), `$app/env/public`, `$app/env/private`; `$env/*` is legacy.
- Env variables are declared in `src/env.ts` with `defineEnvVars()` and validated by its schema.
- `error(status, 'message')`; `redirect(status, location)`; `json()`/`text()` helpers are deprecated → use
  `Response.json()` / `new Response()`.
- Server-only modules use a `server` filename segment: `session.server.ts`, `+page.server.ts`,
  `+layout.server.ts`. **Never import a `.server.ts` file from a `.svelte` component or a universal module.**
- Form actions + `use:enhance` for mutations; no experimental remote functions.
- Prerender flags live in `+page.ts` / `+page.server.ts` (`export const prerender = true`). Search params
  (`page.url.searchParams`) are unavailable during prerendering — read them in `onMount` (see `ContactForm.svelte`).
- Server load functions must stay lightweight: only the current quiz question or counts cross the wire, never
  the whole question bank.

## 4. Commands

```bash
npm run dev          # Vite dev server (calculators and quizzes work; Netlify Forms need `netlify dev`)
npm run build        # production build + Netlify output (build/, .netlify/)
npm run preview      # preview the build
npm run check        # svelte-kit sync + svelte-check (must report 0 errors)
npm test             # Vitest unit tests
npm run test:e2e     # Playwright (requires `npx playwright install chromium` once)
npm run lint         # prettier --check . && eslint .
npm run format       # prettier --write .
npm run import:sql   # regenerate src/lib/data/questions.json from legacy/diabeclic.sql
```

Use `netlify dev` (Netlify CLI ≥ 17.31) to test Netlify Forms, `_redirects` and `_headers` locally.

## 5. Directory map

```
legacy/                     Original PHP app + diabeclic.sql. REFERENCE ONLY: never imported, built or linted.
scripts/import-sql.ts       SQL dump → validated JSON content bank.
src/env.ts                  PUBLIC_SITE_URL (public), SESSION_SECRET (private).
src/lib/config/site.ts      Canonical URL, titles, social links, license metadata.
src/lib/content/themes.ts   Single source of truth for themes, colors, icons, pre-quiz profile kind, labels.
src/lib/content/questions.ts Typed, Zod-validated access to the bank (SERVER/LOAD ONLY — pulls the JSON).
src/lib/data/schema.ts      Zod schemas and inferred types (Question, Source, Profile, QuestionBank).
src/lib/data/questions.json GENERATED — never edit by hand.
src/lib/quiz/logic.ts       Pure quiz logic: pickQuestion(), scoring, appreciation, labels.
src/lib/quiz/session.server.ts Signed cookie read/write (HMAC-SHA256, httpOnly, 4 h).
src/lib/calculators/*.ts    Pure, tested calculator modules (imc, findrisc, stopbang, ipaq, iief5, prevention, suivi).
src/lib/components/         Nav, Footer, Seo, Breadcrumb, Icon, ContactForm.
src/lib/seo/                jsonld.ts (JSON-LD builders), sitemap.ts (sitemap entries + XML) — pure and tested.
src/lib/styles/             bootstrap.scss (palette compile), paperkit.scss (PaperKit look), app.scss (theme layer).
src/lib/text.ts             Client-safe text helpers (htmlToText, truncate) — keeps the JSON out of the client bundle.
src/routes/                 Routes (see README table): /, /quiz, /quiz-profil/[theme], /quiz/[theme], /reponse,
                            /resultats, /education/[theme], tools, /mentionslegales, /virement-urssaf, /sitemap.xml,
                            /robots.txt.
static/                     Copied as-is: img/, favicons, manifest.webmanifest, __forms.html.
_redirects, _headers        Must stay at repo ROOT (adapter-netlify copies them; static/ triggers a warning).
netlify.toml                Build command + NODE_VERSION only.
```

## 6. Content and data rules

- **Content source of truth** = `legacy/diabeclic.sql` → `npm run import:sql` → `src/lib/data/questions.json`.
  Never hand-edit the JSON. To fix content, fix the import script or the legacy SQL and regenerate.
- The import script sanitizes HTML: only `<a href="https?://…|mailto:…" target="_blank" rel="nofollow noopener">`
  is kept. Entities (`&lt;`, `&gt;`, `&reg;`) stay as entities. `{@html}` is allowed **only** for this
  sanitized bank content and trusted static JSON-LD/icons — never for user input.
- `vf` was dropped (always 1), answer counters were dropped (read-only site), `profil` empty → `null`.
- Expected invariants (enforced by `src/lib/content/content.test.ts`): 283 questions, 58 sources, distribution
  80/84/61/27/16/15 for alimentation/insuline/suivi/activite/sexualite/traitements, profiles
  neuropathie 9 / rapide 7 / obesite 3, unique ids, ≥ 1 source each.
- Theme `vie` has zero questions and `available: false`: hidden from tiles, sitemap, quiz and education routes
  (redirects to `/#quiz` or `/#liste`). Do not re-enable it without real content and counts.
- Theme metadata (titles, icons, colors, pre-quiz profile kind) lives only in `themes.ts`. CSS color values
  live only in `app.scss` (`$theme-colors-custom`).
- Medical copy is French and must be ported faithfully. Do not reword medical advice, thresholds or
  disclaimers unless the task explicitly asks for a content change. Never translate.

## 7. Quiz engine invariants

- One run = `QUIZ_LENGTH` (10) questions. Cookie payload: `{ theme, profile, asked[], score, pending }`
  signed with `SESSION_SECRET` (read/write in `session.server.ts`). The cookie is rejected if tampered,
  expired, or structurally invalid (`isSession`). Use `clearQuizSession()` when resetting explicitly.
- Flow: `/quiz-profil/[theme]` (only for themes with `profileKind`) starts a session → `/quiz/[theme]` picks
  a question (sets `pending`, appends to `asked`) → `POST /reponse` validates `questionId === pending` and the
  choice, computes correctness server-side, updates `score`, clears `pending` → next link to `/quiz/[theme]`
  or `/resultats` when 10 answers are done.
- Never send `answer` or `explanation` to the client before the answer is submitted: the `/quiz/[theme]` load
  returns only `{ id, statement }`.
- Selection rules (`pickQuestion`): general questions (`profile === null`) always eligible; profile-specific
  only when `session.profile` matches; `random` draws general questions from all themes; never repeat an asked
  id; if the pool is exhausted avoid only the last question; themes without eligible questions return `null`
  (route responds 404). Injectable `rng` exists for deterministic tests.
- Choice encoding: `1` = Vrai, `0` = Faux, `2` = Je ne sais pas (never counted as correct).
- No persistence: do not add counters, answer logging or server storage. If a future task requires
  persistence, treat it as a product + privacy decision first.

## 8. Calculators rules

- Every calculator is a **pure TypeScript module** in `src/lib/calculators/` with typed input/result and no
  Svelte/DOM imports, unit-tested in `src/lib/calculators/calculators.test.ts`.
- Pages compute **client-side** in an `onsubmit` handler: health data must not be posted to the server, logged,
  stored or sent to third parties. The forms state this explicitly ("Calcul effectué dans votre navigateur…").
- Keep the legacy numeric thresholds and reference values unless the task explicitly asks for a medical
  update. When porting a rule, add the threshold to tests.
- Legacy quirks kept on purpose (documented in code): FINDRISC IMC boundary (25–30 inclusive = 1 point; score
  20 = "élevé"); FINDRISC/STOP-BANG take height in **cm**; IPAQ MET formula (per-day minutes × MET, walking =
  episodes × 6 min × 3.3) and level-3 conditions.
- Deliberate fixes vs legacy (do not revert): quiz alimentation IMC in cm; "neuropathie" profile applied;
  random quiz works; IPAQ level 3 no longer overwritten by level-2 checks and no division by zero; prevention
  moderate IRC → "risque élevé" and AOMI screening shown only when indicated; IIEF-5 uses the official 1–5
  values/severity bands (legacy page had no scoring code); `suivi-du-diabete` rule engine restructured from
  the 102 KB legacy controller into typed recommendations (core targets and triggers preserved; long legacy
  text fragments were condensed, and recommendations whose form inputs do not exist were omitted).
- `suivi.ts` and `prevention.ts` are the largest modules: change them with tests. `computeScore()` lookup
  tables come verbatim from `legacy/controleurCV.inc.php`.

## 9. Styling rules

- **Bootstrap 5 compiled from SCSS** (`src/lib/styles/bootstrap.scss`) with the PaperKit palette
  (`$primary #51cbce`, `$secondary #66615b`, `$success #6bd098`, `$info #51bcda`, `$warning #fbc658`,
  `$danger #f5593d`, `$dark #252a34`). Never override Bootstrap with the CDN or plain prebuilt CSS.
- **PaperKit look** lives in `paperkit.scss` (pill buttons, soft shadows, `.card-over-top`, `.bandeau`,
  form focus, navbar brand in Montserrat). It is a reduced, Bootstrap-5-compatible port of Paper Kit 2 (MIT,
  Creative Tim) — keep the attribution header. Do not reintroduce the 300 KB `paperkit.css`.
- Theme colors are CSS custom properties generated in `app.scss` from `$theme-colors-custom` (`--alimentation`,
  `--alimentation-dark`, `--alimentation-contrast`, …: pastel base/dark for tiles and the `.bg-{name}` /
  `.text-{name}` utilities) and `$theme-inks` (`--alimentation-ink`, `--alimentation-ink-contrast`: contrast-safe
  solid variants for the 7 quiz themes). Components consume them through `themeStyle(color)` (`--theme-color`,
  `--theme-color-dark`, `--theme-contrast`, `--theme-ink`, `--theme-ink-contrast`) with the `.bg-theme`
  (ink gradient), `.text-theme` (ink on white), `.btn-theme` and checked `.btn-choice` helpers. Never hard-code a
  theme hex in a component. Contrast ratios are enforced by `src/lib/styles/contrast.test.ts` (WCAG AA 4.5:1
  text, 3:1 borders/focus): update the test deliberately with any palette change.
- No jQuery. Bootstrap's ESM bundle is loaded browser-side only (`onMount(() => import('bootstrap'))` in
  `+layout.svelte`) for collapse and other `data-bs-*` components. FAQ accordions use native
  `<details>/<summary>`, selectable answers use Bootstrap `.btn-check` + `.btn-choice`, print views use
  `window.print()` and `@media print`.
- No remote assets/CDNs: fonts via `@fontsource/*`, icons via `Icon.svelte` + `src/lib/icons.ts`, images from
  `/img`. Keeping the CSP in `_headers` working depends on it.
- Svelte 5 runes only (`$state`, `$derived`, `$props`, `$effect`, `onclick`, `{@render}`); no `export let`,
  no `$:` (except in the `derived.by` form), no stores unless justified.
- French UI copy, `lang="fr"`, accessibility: labels on every input, `aria-live` on result cards, buttons with
  `type`, visible focus states.

## 10. Netlify / hosting rules

- Adapter options live in `vite.config.ts`: `adapterNetlify({ edge: false, nodeVersion: 'nodejs24.x' })`.
  Publish directory defaults to `build`; do not set `publish` in `netlify.toml` (ignored in adapter v7).
- `_redirects` and `_headers` go in the **project root**; adapter copies them to the publish dir. Legacy URL
  redirects are 301s listed in `_redirects`. Old PHP view names are mapped to the new routes.
- CSP and security headers live in `_headers`; inline scripts/styles are allowed (`'unsafe-inline'`) because
  SvelteKit hydration needs them. Do not add third-party origins without updating the CSP deliberately.
- **Netlify Forms contract**: form `name="contact"`, fields `email` + `message` (maxlength 200/3000),
  hidden `form-name=contact`, honeypot `netlify-honeypot="bot-field"` with `.honeypot-field` wrapper. The form
  must exist in prerendered HTML (home page) and in `static/__forms.html` (detection safety net). Keep both in
  sync when fields change. No hardcoded email recipient: notifications are configured in Netlify. Never remove
  the honeypot or replace Forms with a plain `mailto:`.
- Netlify Functions must not use `fs` at runtime: content is bundled by import; no runtime file writes.

## 11. Security and privacy

- Never commit secrets. `legacy/modele/modele.php` and `legacy/mail.php` contain real production credentials
  and reCAPTCHA keys from the old site: they are reference-only and must be considered compromised/rotated.
- Health data minimisation: calculators stay client-side; no logging of form payloads; no analytics or social
  embeds. The mention "Aucune donnée de santé n'est enregistrée ni transmise" in `mentionslegales` must remain
  true — update it if a feature ever changes that.
- Contact form asks users not to include medical information; Netlify Forms stores submissions on Netlify
  (configure retention/notifications in the dashboard).
- The quiz cookie is the only cookie: signed, `httpOnly`, `sameSite=lax`, `secure` in production (`!dev`),
  `maxAge` 4 h, path `/`. Do not store personal data in it.
- Validate everything from the request; CSRF is handled by SvelteKit for form actions. `{@html}` only for
  trusted content (see §6).

## 12. SEO

- Each page renders `<Seo>` with title, description, robots (default `index, follow` plus
  `max-image-preview:large` and `max-snippet:-1`), canonical (`path`), Open Graph/Twitter tags (incl.
  `og:image:alt`) and optional JSON-LD. Canonical origin comes from `PUBLIC_SITE_URL` (default
  `https://www.diabeclic.com`). Pages without a `path` (error pages) emit no canonical and no `og:url` — never
  canonicalize a 404 to the home page.
- Indexable: home, `/education/[theme]`, and the 8 tool pages (all prerendered). Quiz flow pages, results,
  `/reponse`, `/mentionslegales`, `/virement-urssaf` are `noindex`; `/quiz` and `/quiz-profil/[theme]` are
  `noindex, follow`.
- Structured data builders live in `src/lib/seo/jsonld.ts`: home = `WebSite` + `Organization` graph (`@id`
  links), education = `FAQPage` (duplicates dropped by `faqJsonLd`) + `MedicalWebPage`, tool/education pages =
  visible `Breadcrumb` component (`<nav aria-label="Fil d'Ariane">`) + matching `BreadcrumbList` with item URLs.
- `sitemap.xml` is generated by `src/routes/sitemap.xml/+server.ts` via `#lib/seo/sitemap.ts` from
  `educationThemes` + tool list, with `lastmod` from question `updatedAt` and the tools' displayed update dates;
  update `toolEntries` in `sitemap.ts` when adding an indexable route.
- `robots.txt` is a prerendered route (`src/routes/robots.txt/+server.ts`) built from `PUBLIC_SITE_URL`; there is
  no `static/robots.txt`. It disallows only `/reponse` and `/resultats`. `/quiz` is deliberately crawlable so
  crawlers can read its `noindex` meta (do not re-add `Disallow: /quiz`).

## 13. Definition of done

Before considering a change complete:

1. `npm run check` → 0 errors, 0 warnings.
2. `npm test` → all green; add tests for every logic/rule change (counts, thresholds, triggers).
3. `npm run build` → succeeds and prerenders `/`, `/quiz`, `/education/*`, the tool pages, `/sitemap.xml` and
   `/robots.txt` without errors.
4. `npm run lint` → passes (run `npm run format` first if needed).
5. For user-facing flows, run `npm run test:e2e` (Playwright starts `npm run build && npm run preview`).
6. Update `README.md`/`AGENTS.md` if routes, env vars, data format, Netlify form fields or deliberate legacy
   deviations change.

## 14. Known legacy defects and the decisions taken

| Legacy defect                                                                        | Decision in SvelteKit                                                                     |
| ------------------------------------------------------------------------------------ | ----------------------------------------------------------------------------------------- |
| `/quiz/random` builds invalid SQL (`AND profil=''` without `WHERE`)                  | Fixed: `random` mode across general questions of all themes                               |
| `vie` theme has 0 questions; tiles link to it                                        | Theme hidden (`available: false`), routes redirect to home anchors, excluded from sitemap |
| Quiz alimentation IMC computed from metres with `/100` → obesity profile unreachable | Height collected in cm, `IMC = kg / m²`, profile `obesite` when ≥ 30                      |
| `profil-neuropathie` checkbox never read                                             | `suivi` profile `neuropathie` correctly applied                                           |
| Contact form captcha commented out while `mail.php` requires it → always fails       | Netlify Forms + honeypot, old keys dropped                                                |
| Educator questionnaire unreachable (`$_SESSION['educateur']` never set)              | Satisfactions questionnaires removed (read-only site); URLs redirect to `/`               |
| DB password + reCAPTCHA secret committed                                             | Not carried over; rotate them                                                             |
| SQL injection in `vueListe.php` theme parameter                                      | Static validated theme params; 404 otherwise                                              |
| Unauthenticated question insert (`nouvellequestion_post.php`)                        | Dropped; content changes go through SQL → JSON import                                     |
| `chiffres` / privacy text claimed no cookie while GA ran                             | No analytics; privacy section rewritten, quiz cookie documented                           |
| IPAQ level 3 overwritten, division by zero                                           | Level 3 preserved, safe guards                                                            |
| Prevention: irc modérée classified very high; AOMI screening always shown (`= 1`)    | Corrected as documented in `prevention.ts`                                                |
| IIEF-5 page had no scoring code                                                      | Official IIEF-5 scoring implemented in `iief5.ts`                                         |

## 15. License

Repository content and code: **CC BY-NC 4.0** (`LICENSE`). Any redistribution or adaptation must credit
DiabeClic (Jean-Baptiste Fron et les diabétologues du CH de Béthune), link the license and indicate changes;
commercial use is forbidden. Third-party components keep their own licenses (Bootstrap MIT, PaperKit 2 MIT,
fonts SIL OFL).
