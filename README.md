# Gallery Desk

Gallery Desk gives a small gallery one place to publish a Turkish and English exhibition programme, catalogue the works, and print their wall labels. The public site and the private studio share the same catalogue.

![English exhibition programme on desktop](docs/screenshots/gallery-en.png)

[Turkish exhibition on mobile](docs/screenshots/exhibition-tr.png) · [Editor studio](docs/screenshots/studio-en.png) · [Printable wall labels](docs/screenshots/labels.png)

Dark theme:

![English exhibition programme in the dark theme](docs/screenshots/gallery-en-dark.png)

[Turkish exhibition on mobile in the dark theme](docs/screenshots/exhibition-tr-dark.png)

## Features

- Browse the featured exhibition and the published archive. Language switching preserves the current page.
- Draft an exhibition with a title, description, venue, and date range in both languages. Editors publish and unpublish directly from the studio.
- Catalogue works by artist, title, medium, dimensions, and display order. Upload a JPEG, PNG, or WebP up to 4 MB. A private storage disk keeps draft uploads behind the same publication check as the public detail page.
- Print an entire exhibition or one work in Turkish, English, or both. The A4 print stylesheet removes navigation and fits the labels into two columns.
- Use the public catalogue and studio on mobile, with keyboard navigation, named form controls, validation messages, and local fonts.
- Switch between light and dark themes with the header toggle, labeled in Turkish and English. Without a saved choice, the site follows the system color scheme. Printed labels always use black on white.

## Design and theming

The interface pairs Instrument Serif headings with DM Sans text on a warm paper palette. It uses a sticky translucent header with pill-shaped navigation, language, and studio filter switches, rounded cards with soft shadows that lift on hover, and pill buttons.

Every color is a CSS custom property at the top of `public/gallery.css`. The light palette is the default and `:root[data-theme="dark"]` overrides it, so the public site, the studio forms, and the label preview switch together.

| Token | Light | Dark | Used for |
| --- | --- | --- | --- |
| `--paper` / `--surface` | `#F7F4EC` / `#FEFBF4` | `#14120F` / `#1C1A16` | Page and cards |
| `--ink` | `#2D2924` | `#F1EBE1` | Text |
| `--dark` | `#302C25` | `#EFE6D8` | Logo, primary buttons, active language |
| `--accent` | `#875238` | `#E8A985` | Eyebrows, icons, card arrows |
| `--green` on `--green-bg` | `#315748` on `#E2EEE6` | `#9FD0B6` on `#183027` | Published badges and success messages |

`public/theme-init.js` loads before the stylesheet's first paint and sets `data-theme` from the saved choice (`gallery-desk.theme` in localStorage) or `prefers-color-scheme`. `public/gallery.js` reveals the toggle and keeps the theme in sync with system changes and other tabs. The button labels are the `theme_to_dark` and `theme_to_light` keys in `lang/en/gallery.php` and `lang/tr/gallery.php`.

## Stack

| Technology | Why it fits |
| --- | --- |
| Laravel 13 and PHP 8.5 | Form requests, session authentication, migrations, and storage adapters cover the editorial workflow. |
| Blade, CSS, and browser JavaScript | The server renders all routes. JavaScript handles printing, artwork deletion confirmation, and the theme toggle. |
| SQLite | A file-backed catalogue works for a single instance with a small team. Foreign keys, write-ahead logging, and a busy timeout support coordinated reads and writes. |
| PHPUnit, Playwright, and axe-core | PHPUnit exercises the application and SQLite. Chromium verifies full editorial journeys and checks rendered pages for accessibility issues. |
| Docker Compose and GitHub Actions | Compose packages Apache and PHP with the application. Actions verifies branches against the same runtime layout. |

## Layout

```text
app/
  Console/Commands/         Editor provisioning
  Http/Controllers/         Public gallery and private studio
  Http/Middleware/          Locale selection
  Http/Requests/            Input and upload validation
  Models/                   Catalogue, publication scopes, and relations
database/
  factories/                Isolated test data
  migrations/               SQLite schema and constraints
  seeders/                  Optional demo catalogue
lang/                       Turkish and English interface translations
resources/views/            Blade pages and shared components
public/                     Styles, images, fonts, and browser scripts
tests/                      Unit, feature, and browser tests
.github/workflows/          CI and environment verification
```

```mermaid
flowchart LR
    Browser --> Router["Laravel web routes"]
    Router --> Locale["Locale middleware"]
    Locale --> Gallery["Public gallery controller"]
    Locale --> Auth["Session authentication"]
    Auth --> Studio["Studio controllers"]
    Studio --> Validation["Form requests"]
    Studio --> Catalogue["Eloquent models"]
    Gallery --> Catalogue
    Catalogue --> SQLite[(SQLite)]
    Studio --> Images[("Private image disk")]
    Gallery --> Images
    Gallery --> Views["Blade pages"]
    Studio --> Views
    Views --> Browser
```

## Catalogue schema

```mermaid
erDiagram
    EXHIBITIONS ||--o{ ARTWORKS : contains
    EXHIBITIONS {
        integer id PK
        string slug UK
        string title_tr
        string title_en
        text description_tr
        text description_en
        string venue_tr
        string venue_en
        date starts_on
        date ends_on
        datetime published_at
    }
    ARTWORKS {
        integer id PK
        integer exhibition_id FK
        string artist
        string title_tr
        string title_en
        string medium_tr
        string medium_en
        integer year
        string dimensions
        integer position
        string image_path
        string demo_image
    }
    USERS {
        integer id PK
        string email UK
        string name
        string password
    }
```

A null publication timestamp denotes a draft. The artwork index supports ordering by exhibition and position, with the record ID breaking ties. Uploaded images live on the private disk. SQLite stores their relative paths and the catalogue metadata. Session and cache tables use the standard Laravel migrations.

## Run with Docker

Install Docker with Compose. Run these commands from the repository root in a Bash-compatible shell. On Windows, use Git Bash or WSL for the commands that generate the key.

```bash
cp .env.example .env
docker compose build
docker compose run --rm --no-deps app php artisan key:generate --show
```

Copy the generated value to `APP_KEY` in `.env`, then initialize the database and choose an editor password of at least 12 characters.

```bash
docker compose run --rm --no-deps --user www-data app touch /var/www/html/storage/app/gallery.sqlite
docker compose run --rm --no-deps --user www-data app php artisan migrate --seed --force
docker compose run --rm --no-deps --user www-data app php artisan gallery:editor editor@example.test
docker compose up -d --wait
```

Open the [English gallery](http://127.0.0.1:4187/en), the [Turkish gallery](http://127.0.0.1:4187/tr), or the [studio](http://127.0.0.1:4187/en/studio). Omit `--seed` for a blank catalogue. The Compose volume persists SQLite and uploads through container restarts. Keep the same `APP_KEY` for a persistent instance.

For a public installation, terminate TLS at a reverse proxy, set `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, and set `APP_URL` to the public HTTPS URL. Use one application instance with a persistent volume, and back up the SQLite database and private uploads together.

## Run the tests

PHPUnit uses PHP 8.5, Composer, the SQLite extension, and an isolated in-memory database.

```bash
composer install
cp -n .env.example .env
php artisan key:generate
vendor/bin/pint --test
php artisan test
```

With Xdebug active, run `XDEBUG_MODE=coverage php artisan test --coverage --min=60`. To verify the browser journeys, start a **disposable seeded** instance, provision an editor, and export that account's password. Browser tests create their own exhibition and end with it unpublished.

```bash
npm ci
npx playwright install chromium
export GALLERY_TEST_EMAIL=editor@example.test
read -rsp 'Disposable editor password: ' GALLERY_TEST_PASSWORD
export GALLERY_TEST_PASSWORD
npm run test:e2e
npm run screenshots
```

## GitHub Actions environments

Each push to `main`, `dev`, or `test` runs PHP formatting, dependency audit, PHPUnit coverage, a Docker build, and Chromium tests. A successful branch run attaches a compressed Docker image, then records verification in the matching GitHub Environment. The environment status describes the build. Public hosting requires a PHP runtime and persistent storage.

## Demo artwork

The demo gallery uses original illustrative images generated with OpenAI image generation for this project. The artworks, artists, and exhibition details are fictional.

| File | Subject |
| --- | --- |
| `public/images/still-ring.webp` | An ivory fired-clay ring on sandstone, with a warm plaster wall and a diagonal window shadow. |
| `public/images/folded-shadow.webp` | Overlapping charcoal stoneware planes on a pale gallery pedestal. |
| `public/images/shoreline-weave.webp` | Stitched bands of sage and oxidized linen on a pale plaster wall. |

DM Sans and Instrument Serif are self-hosted. The font licenses are in [public/fonts](public/fonts).

## Roadmap

- Separate editor and publisher permissions and record publication history.
- Add catalogue import and multilingual artwork alt text.

## License

Gallery Desk is available under the [MIT License](LICENSE).
