# DiabeClic — SvelteKit

Portage complet de l'application PHP DiabeClic (quiz et outils d'éducation thérapeutique sur le diabète de
type 2) vers **SvelteKit 3**, déployable sur **Netlify**.

Le site est **entièrement en lecture seule** : aucun compteur, aucune base de données, aucun questionnaire
enregistré. Les calculateurs de santé s'exécutent dans le navigateur ; le seul formulaire qui transmet des
données est le formulaire de contact, traité par Netlify Forms.

## Stack

| Outil                              | Version                                                       |
| ---------------------------------- | ------------------------------------------------------------- |
| SvelteKit                          | 3.5.3                                                         |
| Svelte (runes)                     | 5.61.1                                                        |
| Vite                               | 8.4.4                                                         |
| TypeScript                         | 6.0.3 (dernière version compatible avec `svelte-check` 4.8.1) |
| Bootstrap (SCSS, palette PaperKit) | 5.3.9                                                         |
| @sveltejs/adapter-netlify          | 7.1.1 (runtime `nodejs24.x`)                                  |
| Vitest / Playwright                | 5.1.2 / 1.66.0                                                |
| Node.js                            | 24 (minimum 22.17)                                            |

## Démarrage

```bash
nvm use            # Node 24 (.nvmrc)
npm install
cp .env.example .env   # puis renseigner SESSION_SECRET
npm run dev
```

| Script                            | Rôle                                                                 |
| --------------------------------- | -------------------------------------------------------------------- |
| `npm run dev`                     | Serveur de développement Vite                                        |
| `npm run build`                   | Build de production + sortie Netlify (`build/`, `.netlify/`)         |
| `npm run preview`                 | Prévisualisation du build                                            |
| `npm run check`                   | `svelte-kit sync` + `svelte-check`                                   |
| `npm test`                        | Tests unitaires Vitest                                               |
| `npm run test:e2e`                | Tests Playwright (build + preview)                                   |
| `npm run lint` / `npm run format` | Prettier + ESLint                                                    |
| `npm run import:sql`              | Régénère `src/lib/data/questions.json` depuis `legacy/diabeclic.sql` |

## Données : le bank de questions en JSON

Les contenus de quiz proviennent de `legacy/diabeclic.sql` (dump MySQL de l'application PHP). Seules les
tables de contenu sont reprises : `questions` (283 lignes) et `sources` (58 lignes). Les tables `membres`,
`deja_fait`, `questionnaire_patient` et `questionnaire_educateur` étaient vides et ne sont pas migrées.

`npm run import:sql` (script `scripts/import-sql.ts`) produit `src/lib/data/questions.json` :

- normalisation des échappements SQL (`\r\n` → vrais sauts de ligne), `bonne_reponse` en booléen, `profil`
  vide en `null`, `vf` supprimé ;
- résolution des clés `id_source1..3` en tableau `sources[]` embarqué (et liste complète `sources` en tête) ;
- nettoyage HTML : seules les balises `<a href="…" target="_blank" rel="nofollow noopener">` sont conservées ;
- validation Zod (`src/lib/data/schema.ts`) et comptages attendus vérifiés par les tests.

Répartition : alimentation 80, insuline 84, suivi 61, activite 27, sexualite 16, traitements 15, vie 0.
Profils : neuropathie 9, rapide 7, obesite 3, aucun 264.

Le JSON est importé côté serveur uniquement (sauf pages prérendues) ; il n'est jamais envoyé en entier au
navigateur. Le thème `vie` (vie quotidienne / travail) n'a aucune question : ses tuiles sont masquées.

## Déploiement Netlify

1. Connecter le dépôt à Netlify (build command `npm run build`, Node 24 via `netlify.toml`).
2. L'adaptateur `@sveltejs/adapter-netlify` 7 génère la configuration Netlify (Frameworks API), les fonctions
   serveur et le dossier de publication `build` (option de l'adaptateur dans `vite.config.ts`).
3. Variables d'environnement (Site configuration → Environment variables) :
   - `SESSION_SECRET` (obligatoire en production) : clé HMAC de signature du cookie de quiz ;
   - `PUBLIC_SITE_URL` (optionnelle, défaut `https://www.diabeclic.com`).
4. `_redirects` et `_headers` sont à la racine du projet (emplacement imposé par l'adaptateur) : redirections
   301 des anciennes URL PHP, en-têtes de sécurité et cache.
5. `netlify.toml` ne contient que la commande de build et la version de Node.

### Formulaire de contact (Netlify Forms)

- Formulaire `contact` (`email`, `message`) avec piège à robots `netlify-honeypot="bot-field"` et champ
  `bot-field` masqué en CSS (`.honeypot-field`).
- Détection : la page d'accueil est prérendue (`src/routes/+page.ts`) et un fichier de secours
  `static/__forms.html` reprend le formulaire caché pour garantir la détection au déploiement.
- Soumission native (sans JS) : `POST /` → redirection vers `/?contact=merci#contact`. Avec JS : `fetch`
  vers `/` et confirmation en ligne.
- Local : utiliser `netlify dev` (Netlify CLI ≥ 17.31) pour tester l'envoi ; avec `vite dev` le POST n'est
  pas intercepté par Netlify.
- Notifications email : à configurer dans le tableau de bord Netlify (Forms → Form notifications). Aucune
  adresse n'est codée en dur. Quota indicatif de l'offre gratuite : 100 soumissions/mois.

## Structure

```
legacy/                  sources PHP/CSS/JS/SQL d'origine (référence, non compilées)
scripts/import-sql.ts    conversion SQL → JSON
src/
  app.html, app.d.ts     gabarit HTML et types globaux
  env.ts                 déclaration typée des variables d'environnement
  lib/
    config/site.ts       URL canonique, métadonnées, licence
    content/             thèmes (themes.ts) et accès au bank (questions.ts)
    data/                questions.json + schéma Zod
    quiz/                logique pure + session cookie signée (.server.ts)
    calculators/         findrisc, stopbang, ipaq, iief5, prevention, suivi, imc
    components/          Nav, Footer, Seo, Breadcrumb, Icon, ContactForm
    seo/                 jsonld.ts (JSON-LD), sitemap.ts (sitemap)
    styles/              bootstrap.scss (palette PaperKit), paperkit.scss, app.scss
    text.ts              helpers texte côté client
  routes/                pages SvelteKit (voir tableau ci-dessous)
static/                  images, favicons, manifest, __forms.html
tests/e2e/               tests Playwright
_redirects, _headers     configuration Netlify
```

## Routes

| Route                      | Origine PHP                                                                      |
| -------------------------- | -------------------------------------------------------------------------------- |
| `/`                        | `index.php` (+ formulaire de contact Netlify)                                    |
| `/quiz`                    | sélecteur de thème (remplace l'entrée `/quiz` sans thème)                        |
| `/quiz-profil/[theme]`     | `vuePre_Quiz.php` (alimentation : IMC ; insuline : rapide ; suivi : neuropathie) |
| `/quiz/[theme]`            | `vueQuiz.php`                                                                    |
| `/reponse`                 | `vueReponse.php`                                                                 |
| `/resultats`               | `vueResultats.php`                                                               |
| `/education/[theme]`       | `vueListe.php` (prérendues, JSON-LD FAQPage + MedicalWebPage)                    |
| `/findrisc`                | `vueFindrisc.php`                                                                |
| `/activite-physique-ipaq`  | `vueIPAQ.php`                                                                    |
| `/questionnaire-stop-bang` | `vueSTOPBANG.php`                                                                |
| `/hypoglycemie`            | `vueHypoglycemie.php` (formulaire imprimable)                                    |
| `/suivi-du-diabete`        | `vueSuivi.php` + `controleurSuivi.php`                                           |
| `/prevention`              | `vuePrevention.php` + `controleurPrevention.php`                                 |
| `/dysfonction-erectile`    | `vueDysfonctionErectile.php` (IIEF-5, scoring officiel rétabli)                  |
| `/epreuve-effort`          | `vueEpreuveEffort.php`                                                           |
| `/mentionslegales`         | `vueMentions.php` (hébergement Netlify, confidentialité, licence)                |
| `/virement-urssaf`         | `vueURSSAF.php`                                                                  |
| `/sitemap.xml`             | `sitemap.xml` généré dynamiquement (prérendu, avec `lastmod`)                    |
| `/robots.txt`              | généré depuis `PUBLIC_SITE_URL` (prérendu)                                       |

Les questionnaires de satisfaction (`/questionnaire`, `/questionnaire-fin`) et l'ajout de question sans
authentification (`nouvellequestion_post.php`) sont supprimés ; les anciennes URL sont redirigées.

## Choix et corrections notables

- **Cookie de quiz signé** (HMAC SHA-256, `httpOnly`, `sameSite=lax`, 4 h) : `thème`, `profil`, questions
  posées, score, question en cours. La bonne réponse et la correction ne sont envoyées au navigateur
  qu'après la réponse.
- **Profils corrigés** : l'IMC du quiz alimentation est calculé avec une taille en cm (le legacy mélangeait
  mètres et centimètres, rendant les questions « obésité » inatteignables) ; le profil « neuropathie » est
  réellement appliqué.
- **Quiz aléatoire réparé** (le legacy générait une requête SQL invalide).
- **IPAQ** : le niveau « élevé » n'est plus écrasé par les critères de niveau 2 ; les divisions par zéro sont
  protégées. Les METs-minutes reprennent la formule du legacy.
- **Prévention** : l'IRC modérée donne bien « risque élevé » ; le dépistage de l'AOMI n'est affiché que
  lorsqu'il est indiqué.
- **Suivi du diabète** : moteur de recommandations structuré (objectifs HbA1c, LDL, tension, statine,
  aspirine, vaccinations, dépistages, insuline…) à partir des règles et cibles du contrôleur legacy.
- **Aucun traceur** : pas de Google Analytics, pas de SDK Facebook, pas de CDN (Bootstrap, polices et icônes
  sont servis par le site).
- Détail complet dans [`AGENTS.md`](./AGENTS.md).

## Licence

[CC BY-NC 4.0](./LICENSE) — DiabeClic, Jean-Baptiste Fron et les diabétologues du CH de Béthune.
Utilisation non commerciale uniquement, avec attribution.
