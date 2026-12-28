<?php

declare(strict_types=1);

namespace Phlix\VoidBloom\Tests;

use Phlix\VoidBloom\VoidBloomPlugin;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Contrast contract law for the shipped token palette.
 *
 * This file is the unified family template [S-themes-08]: one canonical law
 * set instantiated identically across all eleven theme repos (with each
 * repo's own palette and review-lineage extras appended below). The former
 * "ported from the family reference" provenance cohort comments were untrue —
 * each file had in fact drifted into four faint-law generations and two ring
 * shapes — so the truth is stated instead: the templates below ARE the family
 * law, generated from the arctic-shape canonical body per the plan.
 *
 * The token contract assigns each role a WCAG floor, measured on the grounds
 * it is actually painted on:
 *
 *  - `--accent-text` is the accent color AS foreground text/icon — it must
 *    reach AA (>= 4.5:1) on every ground. The ink-on-fill role is
 *    `--text-on-accent`, pinned against `--accent`.
 *  - `--text-subtle` carries form placeholders and hints (ui Input.vue
 *    `::placeholder`, Combobox, CommandPalette, labels/metadata) — body-text
 *    tier, so it must reach AA (>= 4.5:1) on every ground too.
 *  - `--text-faint` is the dimmest hint/placeholder tier; it is AA-bound and
 *    asserted against the full graded+composited ground set, and it must stay
 *    strictly dimmer than `--text-subtle` or the tiers collapse into one.
 *    This palette ships no stated-not-pinned carve-outs: every ink this file
 *    binds clears the AA floor on every ground, raw and composited, so the
 *    family template's carve-out machinery is absent here by measurement,
 *    not by omission.
 *  - The body ramp (`--text`, `--text-muted`) and the accent ramp used as
 *    foreground (`--accent`, `--accent-hover`, `--accent-active`) hold AA on
 *    every shipped ground — every ink the theme itself ships, asserted as
 *    luminance math rather than transcribed ratios.
 *  - `--accent-ring` is the sole desktop focus cue (the ui paints it as
 *    `box-shadow: 0 0 0 Npx var(--accent-ring)` after `outline: none`).
 *    Composited on every ground it is painted on, it must reach the 3:1 WCAG
 *    1.4.11 non-text minimum against its own ground; the full adjacency
 *    matrix below binds it against every adjacent ground.
 *
 * Boundary roles carry their own law [S-themes-22]. WCAG 1.4.11 asks 3:1
 * for UI-component boundaries, but phlix-ui src/tokens/contrast.test.ts
 * designates `--border*` decorative and grades no boundary ratio — this
 * twin carries the duty. Every sub-3:1 pair of `--border` /
 * `--border-strong` against the seven grounds is pinned MEASURED in
 * BOUNDARY_DEBT below: the hairline posture is stated debt, tripwired to
 * 0.02 like the text carve-outs above, so an owner-ruled value lift that
 * clears 3:1 REDDENS the debt law and retires the row into positive law
 * instead of letting the carve-out outlive its reason. Boundary pairs that
 * do clear 3:1 (a high-contrast variant's tiers, where the palette ships
 * one) bind as positive law through the same test. `--border-subtle` is
 * inner-separator decoration: excluded from the ratio law, pinned by the
 * luminance-ramp law (subtle < border < strong) so the tiers never
 * collapse into one another.
 *
 * The seven grounds are the raw elevation stack (--bg, --surface,
 * --surface-2, --surface-3), the two glass layers composited source-over the
 * page background (a raw token hex is not what the eye sees — the browser
 * composites `--surface-glass` and `--surface-glass-strong` over `--bg`), and
 * the input fill: `--surface` at 80% alpha composited over the page
 * background, the translucent auth/overlay control surface.
 *
 * Third authorities, named for reconciliation [S-themes-08]: the CSS-side
 * contract lives in phlix-tokens src/css/colors.css and the web-side twin of
 * these laws lives in phlix-ui src/tokens/contrast.test.ts — this file is the
 * PHP-side reconciliation twin; a law moved here should move there too.

 * Values are parsed from providedThemes() so the law follows the palette;
 * it is not a duplicated constant table. The WCAG 1.4.3 math is recomputed
 * here from the hexes themselves — no external fixture to drift.
 */
#[CoversClass(VoidBloomPlugin::class)]
final class TokenContrastTest extends TestCase
{
    /** WCAG 1.4.3 AA floor for normal-size text. */
    private const AA_TEXT_RATIO = 4.5;

    /** WCAG 1.4.11 floor for the focus-indicator boundary against its ground. */
    private const NON_TEXT_RATIO = 3.0;

    /** The ui paints the translucent input at this alpha over its backdrop. */
    private const INPUT_SURFACE_ALPHA = 0.8;

    /**
     * Raw shipped token counts per theme id — the payload census.
     *
     * @var array<string, int>
     */
    private const TOKEN_COUNTS = [
        'void-bloom' => 32,
    ];

    /**
     * theme id => ground => ink => measured ratio. Every pair here is a
     * documented, pinned, DELIBERATE gap: the ink does not clear AA raw on
     * that ground at the shipped values. This palette measures EMPTY — the
     * faint/subtle/body laws below skip nothing by measurement — and the
     * census tripwire keeps that honest in both directions. Family template
     * [S-themes-08, ported family-wide by S-themes-004, finding themes-035];
     * read through a widened local so level 9 does not convict the empty
     * literal, exactly as the sibling repos read their non-empty tables.
     *
     * @var array<string, array<string, array<string, float>>>
     */
    private const STATED_NOT_PINNED = [];

    /** Inks swept against every ground by the body-ink law. */
    private const BODY_AND_ACCENT_INKS = ['--text', '--text-muted', '--accent', '--accent-hover', '--accent-active'];

    /**
     * Boundary roles swept against every ground by the boundary law.
     */
    private const BOUNDARY_ROLES = ['--border', '--border-strong'];

    /**
     * theme id => ground => boundary role => measured ratio. Every pair
     * here is the shipped hairline posture: a deliberate, documented gap
     * below the WCAG 1.4.11 non-text floor, pending the owner ruling on a
     * `--border-strong` lift [S-themes-22]. Rows are measured from the
     * shipped hexes and tripwired; a lift that clears 3:1 reddens the
     * boundary law and forces each row's retirement into positive law.
     *
     * @var array<string, array<string, array<string, float>>>
     */
    private const BOUNDARY_DEBT = [
        'void-bloom' => [
            '--bg' => ['--border' => 1.29, '--border-strong' => 1.76],
            '--surface' => ['--border' => 1.24, '--border-strong' => 1.69],
            '--surface-2' => ['--border' => 1.17, '--border-strong' => 1.59],
            '--surface-3' => ['--border' => 1.05, '--border-strong' => 1.44],
            '--surface-glass on --bg' => ['--border' => 1.25, '--border-strong' => 1.71],
            '--surface-glass-strong on --bg' => ['--border' => 1.29, '--border-strong' => 1.76],
            'input fill on --bg' => ['--border' => 1.25, '--border-strong' => 1.70],
        ],
    ];

    /**
     * Status-vs-accent separation floors [S-themes-23]. Provenance: jade's
     * N1 law measured its shipped success/accent exemplar at 1.168:1 and
     * 21.3 degrees, setting the family floor at 1.15:1 pair contrast and a
     * 15-degree circular hue gap. Void's themes-032 collision is the worst
     * in the family: the inherited --error #ef5e57 sits 2.8 degrees from
     * the coral accent #ff6b6b — indistinguishable in hue — at 1.181:1.
     */
    private const STATUS_ACCENT_MIN_RATIO = 1.15;
    private const STATUS_ACCENT_MIN_HUE_DEG = 15.0;

    /** Roles the separation criteria sweep, per themes-032. */
    private const STATUS_SEPARATION_ROLES = ['--success', '--warning', '--error'];

    /** Roles the ground/chip AA sweep covers — all four status inks. */
    private const STATUS_READABILITY_ROLES = ['--success', '--warning', '--error', '--info'];

    /**
     * Deuteranopia-separation floor [S-themes-23, finding themes-007]: the
     * accent-vs-warning pair measured 5.0 (reported) / 6.3 (Vienot recheck)
     * under deuteranopia even at a raw dE76 of 51.4 — hue distance is not
     * CVD distance. The cure must clear 20 under BOTH published
     * severity-1.0 simulations (the shipped #ffe194 measures 25.9 Vienot /
     * 28.3 Machado).
     */
    private const DEUTAN_MIN_DELTA_E = 20.0;

    /**
     * Deuteranopia simulation matrices, severity 1.0, applied in linear
     * sRGB. Vienot, Le Stroze-Battista & Schmidt (1999) is the classic
     * two-primaries collapse (it is what re-checks the finding's reported
     * 5.0 as 6.3); Machado, Oliveira & Fernandes (2009) is the published
     * severity ladder — its level-1.0 row. The law binds under both because
     * the two disagree by design (the inherited amber scores 6.3 Vienot but
     * 24.5 Machado) and a cure must survive the pessimist of each axis.
     *
     * @var array{array{float,float,float},array{float,float,float},array{float,float,float}}
     */
    private const DEUTAN_VIENOT = [
        [0.625, 0.375, 0.0],
        [0.700, 0.300, 0.0],
        [0.0, 0.333, 0.667],
    ];

    /**
     * @var array{array{float,float,float},array{float,float,float},array{float,float,float}}
     */
    private const DEUTAN_MACHADO = [
        [0.367322, 1.007920, -0.375007],
        [0.280080, 0.926695, -0.206775],
        [-0.011821, 0.168671, 0.842147],
    ];

    /**
     * Midnight's status inks — the values a theme inherits when it ships no
     * override. Snapshot of phlix-tokens/src/css/colors.css, midnight block
     * (lines 201-204 as vendored 2026-12-10). The copy is stated-not-pinned:
     * nothing re-derives it from the base package the suite cannot see, so
     * if the base ever re-inks a role this constant must be re-derived and
     * the palette re-decided — the law below fails loudly on inherited
     * values it never sanctioned, so drift cannot hide behind the snapshot.
     */
    private const INHERITED_MIDNIGHT_STATUS = [
        '--success' => '#61c073',
        '--warning' => '#e8a33d',
        '--error' => '#ef5e57',
        '--info' => '#5aa9d6',
    ];

    /** Midnight's status chip tints — same snapshot, same drift duty. */
    private const INHERITED_MIDNIGHT_STATUS_BG = [
        '--success-bg' => 'rgba(97, 192, 115, 0.16)',
        '--warning-bg' => 'rgba(232, 163, 61, 0.16)',
        '--error-bg' => 'rgba(239, 94, 87, 0.16)',
        '--info-bg' => 'rgba(90, 169, 214, 0.16)',
    ];

    #[Test]
    public function testTheShippedTokenCountsAreExactlyWhatThePayloadShips(): void
    {
        $raw = [];
        foreach ((new VoidBloomPlugin())->providedThemes() as $theme) {
            $id = $theme['id'] ?? null;
            $this->assertIsString($id);
            $tokens = $theme['tokens'] ?? null;
            $this->assertIsArray($tokens);
            $this->assertArrayHasKey($id, self::TOKEN_COUNTS);
            $this->assertCount(
                self::TOKEN_COUNTS[$id],
                $tokens,
                sprintf('Theme %s shipped a different raw token count', $id)
            );
            $raw[$id] = true;
        }

        $this->assertCount(count(self::TOKEN_COUNTS), $raw);
    }

    #[Test]
    public function testAccentTextMeetsAaAsForegroundOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--accent-text'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --accent-text %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextSubtleMeetsAaAsBodyTierOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-subtle'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                if ($this->isStatedNotPinned($id, $name, '--text-subtle')) {
                    continue;
                }

                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-subtle %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextFaintMeetsAaOnEveryGradedAndCompositedGround(): void
    {
        // The unified faint law [S-themes-08]: hint/placeholder ink is
        // AA-bound against the full graded+composited ground set, and this
        // palette skips nothing: no carve-out rows exist by measurement.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-faint'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                if ($this->isStatedNotPinned($id, $name, '--text-faint')) {
                    continue;
                }

                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-faint %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextFaintStaysStrictlyDimmerThanSubtleOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                $faint = $this->contrastRatio($tokens['--text-faint'], $ground);
                $subtle = $this->contrastRatio($tokens['--text-subtle'], $ground);
                $this->assertLessThan(
                    $subtle,
                    $faint,
                    sprintf(
                        'Theme %s: --text-faint must stay strictly less prominent than --text-subtle on %s — the cure'
                            . ' must lift, not flatten',
                        $id,
                        $name
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextOnAccentMeetsAaAsInkOnTheAccentFill(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-on-accent'];
            $fill = $tokens['--accent'];
            $ratio = $this->contrastRatio($ink, $fill);
            $this->assertGreaterThanOrEqual(
                self::AA_TEXT_RATIO,
                $ratio,
                sprintf(
                    'Theme %s: --text-on-accent %s on --accent fill %s is %.2f:1 — below the 4.5:1 AA floor',
                    $id,
                    $ink,
                    $fill,
                    $ratio
                )
            );
        }
    }

    #[Test]
    public function testBodyAndAccentInksMeetAaOnEveryGround(): void
    {
        // Completes the contrast law beyond the role-swap trio: every ink the
        // theme itself ships must clear AA text on every ground it is painted
        // on — the whole contrast table asserted as luminance math rather
        // than transcribed ratios. --text-faint's own AA law lives in the
        // dedicated faint test above: it is hint/placeholder ink the ui
        // paints, not a decorative tier.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach (self::BODY_AND_ACCENT_INKS as $inkKey) {
                    if ($this->isStatedNotPinned($id, $name, $inkKey)) {
                        continue;
                    }

                    $ink = $tokens[$inkKey];
                    $ratio = $this->contrastRatio($ink, $ground);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: %s %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                            $id,
                            $inkKey,
                            $ink,
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testStatedNotPinnedRowsMatchTheFloorComputedValues(): void
    {
        // Census tripwire [S-themes-004, finding themes-035]: void's
        // stated-not-pinned table is EMPTY by measurement, so the family's
        // per-row "exclusions remain below the floor" loop would perform no
        // assertions at all (a risky zero-assertion test) and a silent
        // dimming could grow the carve-out set unnoticed. This leg closes
        // both doors. It recomputes every ink/ground pair the faint/subtle/
        // body laws consult against the AA floor, and asserts the measured
        // sub-AA set EQUALS the stated table: a palette edit that drops a
        // pair below AA reddens here (the pair must then be listed with its
        // measured ratio and wired into the skip-legs, or the value
        // re-lifted), and a row stated without a measured sub-AA pair
        // reddens too. The rows must match the floor-computed values.
        /** @var array<string, array<string, array<string, float>>> $stated */
        $stated = self::STATED_NOT_PINNED;

        $statedKeys = [];
        foreach ($stated as $id => $byGround) {
            foreach ($byGround as $name => $byInk) {
                foreach (array_keys($byInk) as $inkKey) {
                    $statedKeys[$id][$name][$inkKey] = true;
                }
            }
        }

        $measuredKeys = [];
        $inks = array_merge(['--text-subtle', '--text-faint'], self::BODY_AND_ACCENT_INKS);
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach ($inks as $inkKey) {
                    if ($this->contrastRatio($tokens[$inkKey], $ground) < self::AA_TEXT_RATIO) {
                        $measuredKeys[$id][$name][$inkKey] = true;
                    }
                }
            }
        }

        $this->assertSame(
            $statedKeys,
            $measuredKeys,
            'The stated-not-pinned carve-outs no longer match the sub-AA pairs the AA'
            . ' floor computes: every measured gap must be listed with its measured ratio'
            . ' and skipped by the positive laws, and every listed row must still measure'
            . ' sub-AA. The rows must match the floor-computed values.'
        );
    }

    #[Test]
    public function testAccentRingMeetsNonTextMinimumOnEveryPaintedGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ring = $this->parseRgba($tokens['--accent-ring']);
            foreach ($this->grounds($tokens) as $name => $ground) {
                $painted = $this->toHex($this->compositeOver($ring, $this->parseHex($ground)));
                $ratio = $this->contrastRatio($painted, $ground);
                $this->assertGreaterThanOrEqual(
                    self::NON_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --accent-ring %s painted on %s composites to %s — %.2f:1 against its ground is'
                            . ' below the 3:1 non-text floor',
                        $id,
                        $tokens['--accent-ring'],
                        $name,
                        $painted,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testAccentRingMeetsNonTextMinimumUnderEveryAdjacency(): void
    {
        // The full adjacency matrix [S-themes-08]: the focus cue can be
        // painted on any ground while its neighbour is any other ground, so
        // every painted state must clear the 3:1 non-text floor against
        // every adjacent ground — composited, as painted.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ring = $this->parseRgba($tokens['--accent-ring']);
            $rgb = [];
            foreach ($this->grounds($tokens) as $name => $hex) {
                $rgb[$name] = $this->parseHex($hex);
            }

            foreach ($rgb as $name => $ground) {
                $painted = $this->compositeOver($ring, $ground);
                foreach ($rgb as $adjacentName => $adjacent) {
                    $ratio = $this->contrastRatioRgb($painted, $adjacent);
                    $this->assertGreaterThanOrEqual(
                        self::NON_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: --accent-ring %s painted on %s is %.2f:1 against adjacent %s — below the 3:1'
                                . ' non-text floor',
                            $id,
                            $tokens['--accent-ring'],
                            $name,
                            $ratio,
                            $adjacentName
                        )
                    );
                }
            }
        }
    }
    #[Test]
    public function testAccentTextIsTheAccentHueAsForeground(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            [$inkHue, $inkSat] = $this->toHsl($this->parseHex($tokens['--accent-text']));
            [$accentHue] = $this->toHsl($this->parseHex($tokens['--accent']));

            $this->assertGreaterThanOrEqual(
                0.25,
                $inkSat,
                sprintf(
                    'Theme %s: --accent-text %s has HSL saturation %.2f — an achromatic ink'
                    . ' erases the hue affordance this role exists to carry (contract: accent'
                    . ' AS foreground text/icon)',
                    $id,
                    $tokens['--accent-text'],
                    $inkSat
                )
            );

            $distance = min(abs($inkHue - $accentHue), 360 - abs($inkHue - $accentHue));
            $this->assertLessThanOrEqual(
                20.0,
                $distance,
                sprintf(
                    'Theme %s: --accent-text hue %.1f is %.1f deg from the accent hue %.1f'
                    . ' — outside the 20 deg accent family allowed for this role',
                    $id,
                    $inkHue,
                    $distance,
                    $accentHue
                )
            );
        }
    }

    /**
     * HSL [hue-degrees, saturation, lightness] of an sRGB channel triplet.
     *
     * @param array<int, int> $rgb
     * @return array{float, float, float}
     */
    private function toHsl(array $rgb): array
    {
        [$r, $g, $b] = array_map(static fn (int $v): float => $v / 255, $rgb);
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $lightness = ($max + $min) / 2;

        if ($max === $min) {
            return [0.0, 0.0, $lightness];
        }

        $delta = $max - $min;
        $saturation = $lightness > 0.5
            ? $delta / (2 - $max - $min)
            : $delta / ($max + $min);

        if ($max === $r) {
            $hue = (($g - $b) / $delta) + ($g < $b ? 6 : 0);
        } elseif ($max === $g) {
            $hue = (($b - $r) / $delta) + 2;
        } else {
            $hue = (($r - $g) / $delta) + 4;
        }

        return [$hue * 60, $saturation, $lightness];
    }

    #[Test]
    public function testBorderRolesMeetNonTextContrastUnlessStatedAsHairlineDebt(): void
    {
        // Boundary law [S-themes-22]: the 3:1 non-text floor either holds
        // or the pair is pinned as stated hairline debt. Both branches
        // assert, so the law cannot go vacuous if a palette re-ramps.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach (self::BOUNDARY_ROLES as $role) {
                    $ratio = $this->contrastRatio($tokens[$role], $ground);
                    $documented = self::BOUNDARY_DEBT[$id][$name][$role] ?? null;
                    if ($documented !== null) {
                        $this->assertLessThan(
                            self::NON_TEXT_RATIO,
                            $ratio,
                            sprintf(
                                'Theme %s: the stated hairline debt %s on %s now measures'
                                . ' %.2f:1 — it clears the 3:1 non-text floor, so delete the'
                                . ' BOUNDARY_DEBT row and let the positive law bind',
                                $id,
                                $role,
                                $name,
                                $ratio
                            )
                        );
                        $this->assertEqualsWithDelta(
                            $documented,
                            $ratio,
                            0.02,
                            sprintf(
                                'Theme %s: the documented hairline ratio for %s on %s drifted from %.2f',
                                $id,
                                $role,
                                $name,
                                $documented
                            )
                        );

                        continue;
                    }

                    $this->assertGreaterThanOrEqual(
                        self::NON_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: %s %s on %s (%s) is %.2f:1 — below '
                            . 'the 3:1 non-text floor and not stated as debt',
                            $id,
                            $role,
                            $tokens[$role],
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testTheBorderTiersFormAStrictLuminanceRamp(): void
    {
        // Tier-collapse guard: a re-ramp that dims --border-strong below
        // --border, or --border below --border-subtle, silences the
        // emphasis scale, so the ORDER is law even while the ratios are
        // stated debt [S-themes-22].
        foreach ($this->themeTokens() as $id => $tokens) {
            $subtle = $this->relativeLuminance($this->parseHex($tokens['--border-subtle']));
            $border = $this->relativeLuminance($this->parseHex($tokens['--border']));
            $strong = $this->relativeLuminance($this->parseHex($tokens['--border-strong']));
            $this->assertLessThan(
                $border,
                $subtle,
                sprintf(
                    'Theme %s: --border-subtle %s is not dimmer than --border %s',
                    $id,
                    $tokens['--border-subtle'],
                    $tokens['--border']
                )
            );
            $this->assertLessThan(
                $strong,
                $border,
                sprintf(
                    'Theme %s: --border %s is not dimmer than --border-strong %s',
                    $id,
                    $tokens['--border'],
                    $tokens['--border-strong']
                )
            );
        }
    }

    #[Test]
    public function testColorBorderMirrorsTheBorderRole(): void
    {
        // The legacy --color-border alias must keep carrying the live
        // hairline hex, so any host still reading the old name gets the
        // exact value the boundary law grades [S-themes-22].
        foreach ($this->themeTokens() as $id => $tokens) {
            $this->assertSame(
                $tokens['--border'],
                $tokens['--color-border'],
                sprintf(
                    'Theme %s: --color-border %s no longer mirrors --border %s',
                    $id,
                    $tokens['--color-border'],
                    $tokens['--border']
                )
            );
        }
    }

    #[Test]
    public function testColorErrorMirrorsTheErrorRole(): void
    {
        // [S-themes-23, finding themes-007] phlix-ui still paints error TEXT
        // through the legacy alias (ParentalControlsPage.vue:968, :1116 read
        // var(--color-error)), and the alias-forwarding mechanic
        // (composables/themeTokens.ts) leaves an alias the payload omits at
        // the previously applied theme's colour — so the live error copy
        // rendered the exact red the themes-032 cure re-inked away. The
        // alias must ship and carry the SAME hex as the modern token, or the
        // re-ink is bypassed where it actually renders.
        foreach ($this->themeTokens() as $id => $tokens) {
            $this->assertArrayHasKey(
                '--color-error',
                $tokens,
                sprintf('Theme %s re-inks --error but ships no --color-error', $id)
            );
            $this->assertSame(
                $tokens['--error'],
                $tokens['--color-error'],
                sprintf(
                    'Theme %s: --color-error %s no longer mirrors --error %s',
                    $id,
                    $tokens['--color-error'],
                    $tokens['--error']
                )
            );
        }
    }

    #[Test]
    public function testWarningStaysDistinguishableFromTheAccentUnderDeuteranopia(): void
    {
        // [S-themes-23, finding themes-007] the hue-gap/pair-contrast law
        // above certifies the RAW axes, but the inherited amber #e8a33d sat
        // a raw dE76 of 51.4 from the coral accent and still collapsed to
        // 5.0 under deuteranopia (6.3 on the Vienot recheck) — amber and
        // coral ride the same band on the surviving red-blue axis. The
        // warning ink must therefore clear 20 dE76 against the accent under
        // BOTH published severity-1.0 simulations, not just under the raw
        // geometry the separation law already binds.
        foreach ($this->themeTokens() as $id => $tokens) {
            $accent = $tokens['--accent'];
            $warning = $tokens['--warning'] ?? self::INHERITED_MIDNIGHT_STATUS['--warning'];

            $vienot = $this->deltaE76(
                $this->simulateDeuteranopia($this->parseHex($accent), self::DEUTAN_VIENOT),
                $this->simulateDeuteranopia($this->parseHex($warning), self::DEUTAN_VIENOT)
            );
            $machado = $this->deltaE76(
                $this->simulateDeuteranopia($this->parseHex($accent), self::DEUTAN_MACHADO),
                $this->simulateDeuteranopia($this->parseHex($warning), self::DEUTAN_MACHADO)
            );

            foreach (['Vienot' => $vienot, 'Machado' => $machado] as $sim => $delta) {
                $this->assertGreaterThanOrEqual(
                    self::DEUTAN_MIN_DELTA_E,
                    $delta,
                    sprintf(
                        'Theme %s: --warning %s vs --accent %s is dE76 %.1f under %s deuteranopia'
                        . ' — below the %.0f floor; the reported collapse measured 5.0 (6.3 Vienot)'
                        . ' at a raw dE76 of 51.4, so raw distance is not CVD distance',
                        $id,
                        $warning,
                        $accent,
                        $delta,
                        $sim,
                        self::DEUTAN_MIN_DELTA_E
                    )
                );
            }
        }
    }

    /**
     * S-themes-23 (finding themes-032): the collision law jade proved for
     * --success generalized to every status ink this coral identity can
     * collide with.
     *
     * A status ink at near-equal luminance AND near-equal hue of --accent
     * reads as an accent chip, and contrast alone cannot separate two
     * same-hue lights — jade's N1 criterion (pair contrast >= 1.15 and
     * circular hue separation >= 15 degrees, exemplar 1.168:1 / 21.3°)
     * binds --success/--warning/--error, the warm/green families theme
     * accents in this line rotate through. Void is the family's hardest
     * case: midnight's inherited --error sits 2.8 degrees from the coral
     * accent, and the cure lands 16.6 degrees out — a pair the raw
     * difference would happily report as 343 degrees apart, which is
     * exactly the vacuity the circular gap refuses. --info is exempt from
     * the separation axes by measured construction: its 201.8° sky hue
     * sits 158.2 degrees from even this coral accent, so an equal-
     * luminance/same-hue collision is impossible; it is still swept for
     * ground/chip readability like every other role.
     *
     * Roles this theme does not ship are checked against the inherited
     * midnight snapshot above, so the law binds the whole status ramp, not
     * just the overrides — which is how themes-032's un-overridden --error
     * (2.8 degrees) gets caught here instead of silently inheriting.
     */
    #[Test]
    public function testStatusInksStayDistinguishableFromTheAccentAndMeetAaOnTheirGrounds(): void
    {
        foreach ($this->themeTokens() as $tokens) {
            $accent = $tokens['--accent'];
            $accentHue = $this->hue($accent);

            foreach (self::STATUS_SEPARATION_ROLES as $role) {
                $ink = $tokens[$role] ?? self::INHERITED_MIDNIGHT_STATUS[$role];

                $pairRatio = $this->contrastRatio($ink, $accent);
                $this->assertGreaterThanOrEqual(
                    self::STATUS_ACCENT_MIN_RATIO,
                    $pairRatio,
                    sprintf(
                        '%s %s vs --accent %s is %.3f:1 — status reads as an accent chip'
                        . ' below the %.2f:1 separation floor (themes-032: the un-cured'
                        . ' #ef5e57 measured 1.181:1 here)',
                        $role,
                        $ink,
                        $accent,
                        $pairRatio,
                        self::STATUS_ACCENT_MIN_RATIO
                    )
                );

                $hueGap = $this->circularHueGap($this->hue($ink), $accentHue);
                $this->assertGreaterThanOrEqual(
                    self::STATUS_ACCENT_MIN_HUE_DEG,
                    $hueGap,
                    sprintf(
                        '%s %s sits %.1f degrees from --accent %s — below the %.0f deg hue'
                        . ' separation floor; the raw-difference law would inflate'
                        . ' wrap-around pairs, the circular gap cannot',
                        $role,
                        $ink,
                        $hueGap,
                        $accent,
                        self::STATUS_ACCENT_MIN_HUE_DEG
                    )
                );
            }

            foreach (self::STATUS_READABILITY_ROLES as $role) {
                $ink = $tokens[$role] ?? self::INHERITED_MIDNIGHT_STATUS[$role];

                foreach ($this->grounds($tokens) as $name => $ground) {
                    $ratio = $this->contrastRatio($ink, $ground);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            '%s %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                            $role,
                            $ink,
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }

                $chipTint = $tokens[$role . '-bg'] ?? self::INHERITED_MIDNIGHT_STATUS_BG[$role . '-bg'];
                $chipAlpha = $this->parseRgba($chipTint);
                foreach (['--bg', '--surface'] as $under) {
                    $chip = $this->toHex($this->compositeOver($chipAlpha, $this->parseHex($tokens[$under])));
                    $ratio = $this->contrastRatio($ink, $chip);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            '%s %s on the %s chip composited over %s (%s) is %.2f:1'
                            . ' — below the 4.5:1 AA floor',
                            $role,
                            $ink,
                            $role . '-bg',
                            $under,
                            $chip,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    /**
     * Effective tokens per theme id: the raw payload with its in-payload
     * extends chain merged (later themes override their base).
     *
     * @return array<string, array<string, string>>
     */
    private function themeTokens(): array
    {
        $raw = [];
        $parents = [];
        foreach ((new VoidBloomPlugin())->providedThemes() as $theme) {
            $id = $theme['id'] ?? null;
            $this->assertIsString($id);
            $tokens = $theme['tokens'] ?? null;
            $this->assertIsArray($tokens);
            $clean = [];
            foreach ($tokens as $key => $value) {
                $this->assertIsString($key);
                $this->assertIsString($value);
                $clean[$key] = $value;
            }

            $raw[$id] = $clean;
            $extends = $theme['extends'] ?? null;
            if ($extends !== null) {
                $this->assertIsString($extends);
            }

            $parents[$id] = $extends;
        }

        $effective = [];
        foreach ($raw as $id => $tokens) {
            $parent = $parents[$id];
            if ($parent !== null && isset($raw[$parent])) {
                $tokens = array_merge($raw[$parent], $tokens);
            }

            $effective[$id] = $tokens;
        }

        return $effective;
    }

    /**
     * The seven grounds a token's ratio is measured against, as hex: the raw
     * elevation stack, both glass layers source-over the page background, and
     * the 80% input fill over the page background. Translucent layers are
     * composited exactly as the browser paints them.
     *
     * @param array<string, string> $tokens
     * @return array<string, string>
     */
    private function grounds(array $tokens): array
    {
        $bg = $this->parseHex($tokens['--bg']);
        $surface = $this->parseHex($tokens['--surface']);

        return [
            '--bg' => $tokens['--bg'],
            '--surface' => $tokens['--surface'],
            '--surface-2' => $tokens['--surface-2'],
            '--surface-3' => $tokens['--surface-3'],
            '--surface-glass on --bg' => $this->toHex(
                $this->compositeOver($this->parseRgba($tokens['--surface-glass']), $bg)
            ),
            '--surface-glass-strong on --bg' => $this->toHex(
                $this->compositeOver($this->parseRgba($tokens['--surface-glass-strong']), $bg)
            ),
            'input fill on --bg' => $this->toHex(
                $this->compositeOver([$surface[0], $surface[1], $surface[2], self::INPUT_SURFACE_ALPHA], $bg)
            ),
        ];
    }

    private function isStatedNotPinned(string $id, string $ground, string $inkKey): bool
    {
        // Widened local read: the const is `array{}` for this palette, and
        // isset() over a literal empty array is a level-9 offset finding.
        // The declared type is the family's carve-out shape, so the read is
        // honest wherever a future row is added.
        /** @var array<string, array<string, array<string, float>>> $stated */
        $stated = self::STATED_NOT_PINNED;

        return isset($stated[$id][$ground][$inkKey]);
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function relativeLuminance(array $rgb): float
    {
        $channels = [];
        foreach ($rgb as $channel) {
            $srgb = $channel / 255;
            $channels[] = $srgb <= 0.04045
                ? $srgb / 12.92
                : ((($srgb + 0.055) / 1.055) ** 2.4);
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    private function contrastRatio(string $hexA, string $hexB): float
    {
        return $this->contrastRatioRgb($this->parseHex($hexA), $this->parseHex($hexB));
    }

    /**
     * @param array{int, int, int} $rgbA
     * @param array{int, int, int} $rgbB
     */
    private function contrastRatioRgb(array $rgbA, array $rgbB): float
    {
        $luminanceA = $this->relativeLuminance($rgbA);
        $luminanceB = $this->relativeLuminance($rgbB);
        $brighter = max($luminanceA, $luminanceB);
        $darker = min($luminanceA, $luminanceB);

        return ($brighter + 0.05) / ($darker + 0.05);
    }

    /**
     * source-over composite of an rgba layer onto an opaque ground.
     *
     * @param array{int, int, int, float} $rgba
     * @param array{int, int, int} $ground
     * @return array{int, int, int}
     */
    private function compositeOver(array $rgba, array $ground): array
    {
        $out = [];
        for ($i = 0; $i < 3; $i++) {
            $out[] = (int) round($rgba[3] * $rgba[$i] + (1 - $rgba[3]) * $ground[$i]);
        }

        /** @var array{int, int, int} $out */
        return $out;
    }

    /**
     * @return array{int, int, int, float}
     */
    private function parseRgba(string $value): array
    {
        $matches = [];
        if (preg_match('/^rgba\((\d{1,3}), (\d{1,3}), (\d{1,3}), (0?\.\d+|1|0)\)$/', $value, $matches) !== 1) {
            throw new RuntimeException("Contrast law expects literal rgba(r, g, b, a), got '$value'");
        }

        return [(int) $matches[1], (int) $matches[2], (int) $matches[3], (float) $matches[4]];
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function toHex(array $rgb): string
    {
        return sprintf('#%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
    }

    /**
     * @return array{int, int, int}
     */
    private function parseHex(string $hex): array
    {
        $matches = [];
        if (preg_match('/^#([0-9a-fA-F]{2})([0-9a-fA-F]{2})([0-9a-fA-F]{2})$/', $hex, $matches) !== 1) {
            throw new RuntimeException("Contrast law expects literal #rrggbb, got '$hex'");
        }

        return [(int) hexdec($matches[1]), (int) hexdec($matches[2]), (int) hexdec($matches[3])];
    }

    /**
     * Shortest arc between two hue angles — hues live on a circle, so a
     * 343-degree crimson and a 0-degree coral are 16.6 degrees apart, never
     * the 343 the raw difference reports.
     */
    private function circularHueGap(float $first, float $second): float
    {
        $raw = abs($first - $second);

        return min($raw, 360.0 - $raw);
    }

    /**
     * HSL hue in degrees of a #rrggbb hex — the perceptual partner to the
     * WCAG luminance math, used by the status separation law (contrast
     * alone cannot separate two same-hue lights of similar luminance).
     */
    private function hue(string $hex): float
    {
        return $this->toHsl($this->parseHex($hex))[0];
    }

    /**
     * Linear-light (gamma-removed) channels of an sRGB triplet — the space
     * both deuteranopia matrices below are published in.
     *
     * @param array{int, int, int} $rgb
     * @return array{float, float, float}
     */
    private function toLinear(array $rgb): array
    {
        $out = [];
        foreach ($rgb as $channel) {
            $srgb = $channel / 255;
            $out[] = $srgb <= 0.04045
                ? $srgb / 12.92
                : ((($srgb + 0.055) / 1.055) ** 2.4);
        }

        /** @var array{float, float, float} $out */
        return $out;
    }

    /**
     * Simulate a colour vision deficiency: matrix in linear sRGB, clamp,
     * re-encode to gamma, round to 8-bit — the standard simulation path.
     *
     * @param array{int, int, int} $rgb
     * @param array{array{float,float,float},array{float,float,float},array{float,float,float}} $matrix
     * @return array{int, int, int}
     */
    private function simulateDeuteranopia(array $rgb, array $matrix): array
    {
        $linear = $this->toLinear($rgb);
        $out = [];
        for ($i = 0; $i < 3; $i++) {
            $v = $matrix[$i][0] * $linear[0] + $matrix[$i][1] * $linear[1] + $matrix[$i][2] * $linear[2];
            $v = max(0.0, min(1.0, $v));
            $encoded = $v <= 0.0031308 ? 12.92 * $v : 1.055 * ($v ** (1 / 2.4)) - 0.055;
            $out[] = (int) round(max(0.0, min(1.0, $encoded)) * 255);
        }

        /** @var array{int, int, int} $out */
        return $out;
    }

    /**
     * CIE L*a*b* (D65) of an sRGB triplet — the perceptual space dE76 is
     * measured in. Same linearization as the WCAG math above; the matrix
     * constants are the sRGB-to-XYZ D65 primaries.
     *
     * @param array{int, int, int} $rgb
     * @return array{float, float, float}
     */
    private function cielab(array $rgb): array
    {
        $linear = $this->toLinear($rgb);
        $x = (0.4124564 * $linear[0] + 0.3575761 * $linear[1] + 0.1804375 * $linear[2]) / 0.95047;
        $y = 0.2126729 * $linear[0] + 0.7151522 * $linear[1] + 0.0721750 * $linear[2];
        $z = (0.0193339 * $linear[0] + 0.1191920 * $linear[1] + 0.9503041 * $linear[2]) / 1.08883;

        $f = static fn (float $t): float => $t > 0.008856451679
            ? $t ** (1 / 3)
            : (903.3 * $t + 16) / 116;

        return [116 * $f($y) - 16, 500 * ($f($x) - $f($y)), 200 * ($f($y) - $f($z))];
    }

    /**
     * dE76: Euclidean distance in CIE L*a*b*.
     *
     * @param array{int, int, int} $first
     * @param array{int, int, int} $second
     */
    private function deltaE76(array $first, array $second): float
    {
        $a = $this->cielab($first);
        $b = $this->cielab($second);

        return sqrt(($a[0] - $b[0]) ** 2 + ($a[1] - $b[1]) ** 2 + ($a[2] - $b[2]) ** 2);
    }
}
