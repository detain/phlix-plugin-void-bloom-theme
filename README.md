# Void Bloom Theme for Phlix

A dark, atmospheric Phlix UI theme with coral accents, film grain, glass surfaces and a vignette-darkened surface stack.

## Theme Tokens

The payload registers one theme — id `void-bloom`, name *Void Bloom*,
`dark: true`, extending the built-in `midnight` base — and contributes the 32
CSS custom properties below. Each row names the actual token it ships;
`tests/TokenContrastTest.php` recomputes WCAG math from these values on every run.

### Accent family

| Token | Value | Role |
|-------|-------|------|
| `--accent` | `#ff6b6b` | Coral accent — fills, active states |
| `--accent-hover` | `#ff8787` | Accent hover step |
| `--accent-active` | `#fa5252` | Accent pressed step |
| `--accent-soft` | `rgba(255, 107, 107, 0.15)` | Translucent accent background (soft tints, selected rows) |
| `--accent-ring` | `rgba(255, 107, 107, 0.7)` | Keyboard focus ring — the ui paints `box-shadow: 0 0 0 Npx var(--accent-ring)` after `outline: none`, so this is the only desktop focus cue; 0.7 alpha keeps it ≥3:1 (WCAG 1.4.11) against every ground adjacency |
| `--accent-text` | `#ff6b6b` | **The accent hue as foreground text/icon** — per the contract (`phlix-tokens/src/css/colors.css`: the accent *as* foreground, AA ≥4.5:1 on bg/surfaces); here it is the coral itself, 6.01–7.34:1 on the surface stack. This is *not* the ink painted on accent-filled controls — that role is `--text-on-accent` |

### Status family

| Token | Value | Role |
|-------|-------|------|
| `--error` | `#ed4775` | Error ink — re-inked [S-themes-23] (finding themes-032): midnight's inherited `#ef5e57` sat 2.8° from the 0° coral accent at a near-equal luminance (Y 0.2704 vs 0.3284, 1.181:1) and read as an accent chip; the crimson travel keeps it in the red family at 16.6° / 1.314:1 with AA on all seven graded grounds (tightest 4.57 on `--surface-3`) |
| `--error-bg` | `rgba(237, 71, 117, 0.16)` | Error chip tint — follows the new ink at the base's 0.16 alpha; 4.86:1 over `--bg`, 4.60:1 over `--surface` |
| `--warning` | `#ffe194` | Warning ink — re-inked [S-themes-23] (finding themes-007): midnight's inherited `#e8a33d` sat a raw ΔE76 of 51.4 from the coral accent yet collapsed to ΔE 5.0 under deuteranopia (6.3 on the Vienot recheck) — amber and coral ride the same band on the surviving axis. The pale gold keeps the warning quarter (hue 43.2°, a 43.2° circular gap) and takes the luminance offset the collision cannot (Y 0.7725 vs 0.3284, a 2.174:1 pair), clearing ΔE76 > 20 on both published severity-1.0 simulations (25.9 Vienot / 28.3 Machado); AA on all seven graded grounds (tightest 13.06 on `--surface-3`) and on the inherited 0.16 amber chip (12.79 over `--bg`, 11.89 over `--surface`) |

The success and info roles stay inherited from `midnight` unchanged and are
swept by the same twin: worst-ground ratios 7.38 (success) and 6.42 (info),
all clear of the 4.5:1 AA floor. The warning chip tint also stays inherited
at the base's 0.16 amber — the re-inked ink clears AA on it, so no new
`--warning-bg` ships.

### Background & surfaces

| Token | Value | Role |
|-------|-------|------|
| `--bg` | `#050505` | Primary background |
| `--surface` | `#0c0c0c` | Card/panel surfaces |
| `--surface-2` | `#141414` | Elevated surfaces |
| `--surface-3` | `#1e1e1e` | Highest elevation |
| `--surface-glass` | `rgba(12, 12, 12, 0.65)` | Glass panel overlay |
| `--surface-glass-strong` | `rgba(5, 5, 5, 0.85)` | Stronger glass overlay |

### Text ramp

| Token | Value | Role |
|-------|-------|------|
| `--text` | `#f5f0e8` | Primary text (warm white) |
| `--text-muted` | `#c9c2b8` | Secondary text |
| `--text-subtle` | `#9c948a` | Tertiary text — placeholders/hints, AA ≥4.5:1 on every ground (pinned) |
| `--text-faint` | `#8f877d` | Disabled/hint text — carries form placeholders and help copy, AA ≥4.5:1 on every ground (pinned) |
| `--text-on-accent` | `#050505` | Dark ink painted **on** accent-filled controls (Button, Badge, Switch knob) — the ink-on-fill role, distinct from `--accent-text` |

### Borders & atmosphere

| Token | Value | Role |
|-------|-------|------|
| `--border` | `#252220` | Default borders |
| `--border-subtle` | `#1a1918` | Subtle dividers |
| `--border-strong` | `#3d3835` | Emphasized borders |
| `--grain-opacity` | `0.035` | Film grain overlay strength |
| `--vignette` | `rgba(0, 0, 0, 0.7)` | Edge darkening |
| `--ambient` | `rgba(255, 107, 107, 0.18)` | Ambient coral glow |

### Boundary contrast posture [S-themes-22]

Measured against the seven graded surfaces
`tests/TokenContrastTest.php` grades (the elevation stack, both composited
glass layers, and the input fill), the graded boundary tiers are
`--border` `#252220` at 1.05..1.29:1 and `--border-strong` `#3d3835` at 1.44..1.76:1;
`--border-subtle` `#1a1918` is inner-separator decoration, pinned only by
the luminance-ramp law. These are decorative hairlines — below WCAG
1.4.11's 3:1 non-text floor on every ground — and deliberately so until
the owner rules on a boundary lift; no shipped hex moves here.

Where the host paints it: phlix-ui sets `var(--border)` panel and control
rules and `var(--border-strong)` card and menu outlines (68
`var(--border-strong)` seats across 49 files, measured at phlix-ui f07d5abb23f6, e.g. `MediaCard.vue`,
`UserMenu.vue`, `AuthCard.vue`), while its static contrast lock
`src/tokens/contrast.test.ts` designates `--border*` decorative and grades
no boundary ratio. The theme-side twin carries the duty: every sub-floor
pair is pinned as measured `BOUNDARY_DEBT`, and a `--border-strong` lift
that clears 3:1 reddens that debt law, forcing each row's retirement into
positive law. The luminance ramp subtle < border < strong stays strict
either way.

### Legacy `--color-*` aliases

The six legacy aliases whose modern twins this theme overrides, each mirrored
one-for-one. The host's built-in payloads declare all 22 `--color-*` aliases as
independent literals — once flattened, `--color-bg` no longer *follows* an
override of `--bg` — so the governing law is the pairing rule: a theme that
overrides one half of a pair must set both (`phlix-server`
`src/Theming/BuiltInThemes.php`, class docblock). The keys are read live —
re-census 2026-12-02 at `phlix-ui` origin/master `14eb7ca8`, component-only
(exact-form `var(--NAME)` reads in `phlix-ui`'s `src` tree, `*.vue` / `*.ts`,
excluding the `deadColorTokens.test.ts` pin literals and the dev-only
`swatches.html` page): `--color-bg` 4 shipped-SPA sites, `--color-surface` 6,
`--color-text` 9, `--color-text-muted` 15 (the photo pages and MyServersPage)
and `--color-border` 8; the phlix-tokens base stylesheet (`src/css/index.css`)
additionally consumes `--color-bg` and `--color-text`. An earlier revision of
this section claimed `--color-text-muted` had "no non-dev reader
estate-wide" — the same census disproves it: it is the most-read alias of the
five, and it ships for pair completeness *and* those readers alike. The sixth
row is the [S-themes-23, finding themes-007] cure: `--color-error` ships the
re-inked error hex because phlix-ui still paints error TEXT through the legacy
name — 2 sites, `ParentalControlsPage.vue:968` and `:1116` (measured
2026-12-23 at `phlix-ui` `0c906b3e`) — and the SPA's alias-forwarding list
(`composables/themeTokens.ts:139`) leaves an alias the payload omits at the
previously applied theme's colour. An earlier revision of this section
claimed the base stylesheet's `var(--error)` status aliases made a copy
unnecessary; that is what the finding measured false on the plugin path —
the live error copy rendered the exact `#ef5e57` the themes-032 re-ink had
removed. The remaining `--color-*` halves are not overridden here and
inherit `midnight`:

| Token | Value | Alias of |
|-------|-------|----------|
| `--color-bg` | `#050505` | `--bg` |
| `--color-surface` | `#0c0c0c` | `--surface` |
| `--color-text` | `#f5f0e8` | `--text` |
| `--color-text-muted` | `#c9c2b8` | `--text-muted` |
| `--color-border` | `#252220` | `--border` |
| `--color-error` | `#ed4775` | `--error` |

## Color Palette

The swatch block below is deliberately a language-less plain fence — ASCII
art, not code; do not let a linter "fix" it into a tagged block.

```
Coral Accent:   #ff6b6b  ████
Coral Hover:    #ff8787  ████
Coral Active:   #fa5252  ████

Background:     #050505  ████████
Surface:        #0c0c0c  ████████
Surface 2:      #141414  ████████
Surface 3:      #1e1e1e  ████████

Text:           #f5f0e8  ████████
Text Muted:     #c9c2b8  ████████
Text Subtle:    #9c948a  ████████
Text Faint:     #8f877d  ████████
```

## Features

- Dark atmospheric design with warm coral accents
- Layered four-tier surface stack under the `--vignette` edge-darkening (values in the
  table above) — shadow ramps are host-baseline layout tokens inherited from `midnight`
  unchanged; this theme ships none and deepens nothing on its own
- Ambient coral glow effects
- Film grain texture overlay
- Vignette edge darkening
- Extends the built-in `midnight` base: the 32 tokens above are what this
  theme overrides — everything else it inherits from `midnight` unchanged

## Installation

### The supported route: the plugin catalog

The Phlix server installs plugins from a **catalog** (`plugins.json`). A catalog
entry pins an exact commit (`ref`) and the sha256 of that commit's tarball
(`artifactSha256`), and the server verifies those bytes before it extracts
anything. Without a pin, `PluginLoader::install()` refuses outright — that is a
deliberate default-deny, not a bug to work around.

**Admin UI** — *Admin → Plugins* (`/app/admin/plugins`), find **Void Bloom
Theme**, press **Install**, then flip its switch to **Enable**.

**CLI** — from the server root, pass the **repository URL**, not the plugin
name (the URL is what gets rewritten to the pinned tarball):

```bash
php bin/phlix plugin:install https://github.com/detain/phlix-plugin-void-bloom-theme
php bin/phlix plugin:enable  phlix-plugin-void-bloom-theme
```

While iterating on a local fork (no catalog entry yet), build an archive and
install it over `file://`, which is exempt from the pin requirement because the
bytes are already yours:

```bash
tar --exclude=vendor --exclude=.git -czf /tmp/void-bloom.tar.gz phlix-plugin-void-bloom-theme/
php bin/phlix plugin:install file:///tmp/void-bloom.tar.gz
php bin/phlix plugin:enable  phlix-plugin-void-bloom-theme
```

### What does **not** work

`composer require detain/phlix-plugin-void-bloom-theme` into the server, or
cloning this repository into the plugins directory, registers nothing by itself:
no ambient path auto-registers a plugin. Registration happens only through an
install route, and every install route writes the plugin's database row in
`PluginLoader::finalizeInstall()` — that row, not the bytes on disk, is what
makes the plugin (and its themes) visible to the host. The catalog
(`PluginLoader::install()`), `file://` tarballs, and the explicit
dev-install escape `PluginLoader::installFromDirectory()` (the loader *can*
stage a bare directory when an operator invokes it on purpose) all flow through
it; a checkout left in `vendor/` or in the plugins directory is read by none of
them unless someone triggers an install.

### Install, enable, and selection are three different acts

Installing downloads and stages the plugin. **Enabling** it is what registers
the theme: `PluginLoader::enable()` finds the `ThemeSourceInterface` on the
entry class and contributes the `void-bloom` theme id. Choosing the theme is a
**per-user preference**, not an admin action — each user picks *Void Bloom*
under **Settings → Appearance**. None of the three steps implies the next.

## Requirements

- PHP 8.3+
- Phlix 0.44.0+

## Development

Install dependencies:

```bash
composer install
```

Run the test suite (`phpunit.xml` boots `tests/bootstrap.php`):

```bash
vendor/bin/phpunit --colors=always
```

Run static analysis and coding standard checks:

```bash
composer phpstan
composer phpcs
```

`phpstan.neon` scans `dev-stubs/`, which holds minimal copies of the theme's
TWO host contracts: `Phlix\Shared\Plugin\LifecycleInterface`, which ships in
`detain/phlix-shared` and so is supplied by `composer install`, and
`Phlix\Theming\ThemeSourceInterface`, which is declared by the server and ships
in **no** Composer package at all — only that second one is host-only.
`tests/bootstrap.php` loads each stub only when the real interface is absent,
so a run inside a server checkout still exercises the host's own contracts.
`phpcs.xml` applies `PSR12` to `src/`, `tests/` and `dev-stubs/`.

`.github/workflows/test.yml` runs those three gates on PHP 8.3 and 8.4, plus a
fourth: the S440 `composer-audit` job, which audits the whole committed
`composer.lock` — runtime AND development dependencies. Run it locally with
`php scripts/security-audit-check.php` (PHP 8.3 leg in CI). Its containment
rules — a single bare run line, no `continue-on-error`, the job kept LAST in
the file — are policed by `tests/SecurityAuditCheckTest.php`, so neutering the
gate fails the suite.

## License

MIT License — see LICENSE file for details.
