# Changelog — phlix-plugin-void-bloom-theme

Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versions follow
Semantic Versioning. `plugin.json`'s `version` is the shipped marker. This file
was created on 2026-12-02 by the S-themes-12 theme-family convention step — the
sample theme is the reference holder of this history surface — so every later
change in this repo has a readable home beyond the git log.

## [Unreleased]
### S-themes-23 — Status-vs-accent parity law; --error re-inked off the coral collision (2026-12-10)

Owner ruling option A (cure the values). Finding themes-032 named this theme's
inherited --error #ef5e57: 2.8 degrees of hue from the coral accent #ff6b6b at
1.181:1 — the family's hardest collision (indistinguishable in hue from the
theme identity). The payload now ships --error #ed4775 and its matching 0.16
chip tint: the crimson travel stays in the red family (19.4 degrees out from
midnight's salmon, Y 0.2704 -> 0.2380) and measures 1.314:1 / 16.6 degrees
against the floor pair 1.15:1 / 15 degrees with the margin rule (achieved >=
floor + 0.10 x (achieved - collision): ratio target 1.1466, gap target 16.36 —
both cleared); AA holds on all seven grounds (tightest 4.57 on --surface-3)
and on the chip (4.86 over --bg, 4.60 over --surface). tests/TokenContrastTest
.php gains the generalized status law (pair contrast + circular hue gap on
--success/--warning/--error, effective-ink resolution against a stated-not-
pinned midnight snapshot, and the four-role ground/chip AA sweep; --info is
readability-only by measured construction — 158.2 degrees from the coral
accent, collision impossible), plus hue()/circularHueGap() helpers (hue
delegates to the file's existing toHsl). TOKEN_COUNTS re-pinned 28 -> 30 from
the measured red. README: Status family table added; the 28-token census
sentences updated to 30; the alias note now states that the base's status
aliases follow the re-ink through their var() references.

### S-themes-19 — Dead-alias law, README palette drift guard, lifecycle standard (2026-12-10)

Family test laws ported per S-themes-19. (1) Dead colour-alias law — shipped
payloads must never set the ten alias tokens no shipped SPA rule reads (S228
origin; the S-themes-11 re-census of 2026-12-02 at phlix-ui 14eb7ca8 split the
original thirteen into ten dead and three re-livened; finding phlix-themes-024).
Repos whose suites already carry an equivalent or broader law (sample's
thirteen-name list, obsidian-flame's exact-set alias pin) keep it. (2) A
README-to-payload palette drift guard now re-checks every table and bullet hex
citation in this README against providedThemes(), with theme-id and alias arms
and an anti-vacuity floor pin (finding phlix-themes-025). (3) Lifecycle
standard — subscribedEvents() is pinned with a strict empty-array comparison,
and the remaining always-true assertion sites were replaced with real
postconditions (zero-container-interaction doubles plus state pins). Test-only;
zero token-value moves (colour values are owner-gated).


### S-themes-08 — void-bloom theme
Test-only: unified the family contrast template. tests/TokenContrastTest.php now binds the
WCAG AA laws on the seven shipped grounds (four raw surfaces + --surface-glass over --bg +
--surface-glass-strong over --bg + input fill --surface@0.8 over --bg), iterates every theme
in providedThemes() via foreach (indexing removed), pins the per-theme token census with
assertCount, and carries the stated-not-pinned carve-out table with an anti-vacuity floor pin.
Corrected the false 'family reference' provenance; added the reconciliation line naming
phlix-tokens src/css/colors.css and phlix-ui src/tokens/contrast.test.ts as co-authorities.
Zero token-value moves (colors are owner-gated; none changed).
This palette ships no stated-not-pinned carve-outs: every bound ink clears the AA floor on every raw and composited ground, so the carve-out machinery is absent by measurement.

#### fix1 ([S-themes-08-r1] MAJOR cure — test-file docblock wording only)
Re-scoped the carve-out justification to truth: the command-palette placeholder pair
(--text-faint on --surface-2, painted today by phlix-ui src/components/CommandPalette.vue)
is recorded as a KNOWINGLY-SUB-AA painted pair at an owner-frozen value — debt pending the
owner-side token lift — not as an unreachable pair. This palette ships no carve-out table
at all (every bound ink clears AA on every raw and composited ground), so the fix1 here is
the one inline comment reword inside the faint law stating that nothing is skipped here by
measurement. Zero token-value moves, zero src hunks,
zero assertion churn (targeted suite counts byte-identical to carrier-era); there is nothing to re-bind here: the palette ships no carve-out rows at all. The corrected wording is identical within the ten table-bearing
TokenContrastTest.php headers; this file ships the honest
no-carve-out variant.

#### fix2 ([S-themes-08-r2] MINOR-1 forward-fix — bank prose only, zero repo commits)
Bank overclaims cured per verdict prescription: (1) the inline-mark statement is now scoped
truthfully — present only in the four banks whose repos carry the s2-faint row and its inline
mark (jade 4.23, mystic-jade 4.09, phantom-violet 4.41, sample 4.17); the six mark-less
table-bearing banks state that this palette ships no s2-faint row and no inline mark.
(2) The family-wide claim now reads "identical within the ten table-bearing
TokenContrastTest.php headers; void-bloom ships an honest no-carve-out variant".
(3) void-bloom's re-bound clause replaced with "nothing to re-bind here: the palette ships
no carve-out rows at all". Repo files untouched this round: verdict PASS(a)-(f) attests the
fix1 headers honest (CommandPalette.vue :362/:383/:390-391 re-verified at phlix-ui
f07d5abb; grep 'never paints' = 0 in all 11). The fix2 brief's claimed repo-side
targets ("never bound in any ui template" clause, canvas-alias/golden figures 4.29/3.21/2.81,
census-overclaim sentence) grep 0 across all eleven fix1-tip tests/TokenContrastTest.php
files — premises absent, so no header rewrite was owed; landing state for all 11 repos
remains the fix1 shas.

### S-themes-22 — void-bloom theme
Boundary (non-text) contrast fold for card S-themes-22 / finding phlix-themes-031 (Low):
WCAG 1.4.11's 3:1 floor for the painted boundary roles is bound as law WITHOUT any token
value move — palette value lifts are owner-gated (themes-03 posture), so the measured hairline
posture is pinned as explicit debt with a drift tripwire. --border 1.05..1.29, --border-strong 1.44..1.76.

tests/TokenContrastTest.php (+127): header gains BOUNDARY_ROLES (--border, --border-strong)
and BOUNDARY_DEBT, the per-theme/per-ground measured hairline table (14 rows at 2dp, every
role x ground pair reproducing the template's own contrast math), plus three methods:
- testBorderRolesMeetNonTextContrastUnlessStatedAsHairlineDebt: each pair either meets 3:1 or its
  documented ratio holds within +/-0.02; a lift that clears a floor reddens the row and forces its
  retirement into the positive law (both branches assert, so the law is never vacuous).
- testTheBorderTiersFormAStrictLuminanceRamp: --border-subtle < --border < --border-strong strictly
  by relative luminance, per theme (the sample idiom, now family-wide).
- testColorBorderMirrorsTheBorderRole: --color-border string-equals --border for every theme id.

src/VoidBloomPlugin: the hairline-posture docblock is inserted above the border entries (+13/0); no hex moves.

README.md (+22): new boundary-contrast posture section — border hexes, measured ranges, and the
where-the-host-paints-it pointer: phlix-ui paints var(--border-strong) at 68 seats across 49 files at phlix-ui f07d5abb23f6
(MediaCard, UserMenu, AuthCard among them) while phlix-ui src/tokens/contrast.test.ts designates
--border* decorative and untested; this theme-side law now owns that floor in the PHP twin.

Measured: TokenContrastTest OK (13 tests, 981 assertions); phpcs PSR12 0 errors on touched files; phpstan
phpstan.neon 'No errors' (rc=0); php -l clean; README border hexes set-checked against shipped
src values (all pass). Mutation probe (arctic carrier): a temporary large --border-strong lift reddened the
debt-RETIREMENT assert, and small drift beyond +/-0.02 reddens the drift tripwire (M2),
each exactly as designed, then reverted. Zero token-value moves; zero new wire
surface; owner lift path = BOUNDARY_DEBT retirement, already wired.

## [1.0.0] — 2026-08-07 (`8136f48`), tagged 2026-11-02

### Added
- Initial release: Void Bloom theme plugin (`8136f48`, 2026-08-07), built on the estate's
  reference `ui-theme` plugin shape (`ThemeSourceInterface`).
- The annotated `v1.0.0` tag was cut in the 2026-11-02 estate theme-tag wave,
  peeling to `99f12bd` (repo tip at tag time, 2026-10-30). The phlix-plugins catalog
  release entry tracks that tag; everything between `8136f48` and the tag is
  recorded in the git log.
