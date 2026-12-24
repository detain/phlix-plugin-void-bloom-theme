<?php

/**
 * Phlix Void Bloom theme plugin.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

namespace Phlix\VoidBloom;

use Phlix\Shared\Plugin\LifecycleInterface;
use Phlix\Theming\ThemeSourceInterface;
use Psr\Container\ContainerInterface;

/**
 * Void Bloom UI Theme Plugin for Phlix.
 *
 * A dark, atmospheric Phlix UI theme with coral accents, film grain, glass
 * surfaces and a vignette-darkened surface stack; the shadow ramp is
 * inherited from the host baseline, and of the status colors --error,
 * --error-bg and --warning are re-inked (the themes-032 coral collision and
 * the themes-007 deuteranopia collapse) while the success and info roles
 * stay inherited from midnight; the --color-error legacy alias ships in
 * step with the error re-ink.
 *
 * @package Phlix\VoidBloom
 */
final class VoidBloomPlugin implements LifecycleInterface, ThemeSourceInterface
{
    /**
     * Canonical provenance key for this source.
     *
     * The host keys the registry's provenance map on this, so re-enabling
     * REPLACES this plugin's themes instead of duplicating them, and disabling
     * removes exactly this id. Keep it constant across versions.
     */
    public const SOURCE_NAME = 'void-bloom';

    /**
     * Nothing to do — the host registers the themes off the `instanceof`.
     *
     * @param ContainerInterface $container The host container (unused).
     */
    public function onEnable(ContainerInterface $container): void
    {
    }

    /**
     * Nothing to do — the host deregisters this source by name on disable.
     */
    public function onDisable(): void
    {
    }

    /**
     * A theme plugin subscribes to no events.
     *
     * @return array<class-string, string|callable> Always empty.
     */
    public function subscribedEvents(): array
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function themeSourceName(): string
    {
        return self::SOURCE_NAME;
    }

    /**
     * @inheritDoc
     *
     * @return list<array<array-key, mixed>>
     */
    public function providedThemes(): array
    {
        return [
            [
                'id' => 'void-bloom',
                'name' => 'Void Bloom',
                'dark' => true,
                'extends' => 'midnight',
                'tokens' => [
                    '--accent' => '#ff6b6b',
                    '--accent-hover' => '#ff8787',
                    '--accent-active' => '#fa5252',
                    '--accent-soft' => 'rgba(255, 107, 107, 0.15)',
                    '--accent-ring' => 'rgba(255, 107, 107, 0.7)',
                    '--accent-text' => '#ff6b6b',
                    // Status ink — the coral accent collides with midnight's
                    // inherited red, so --error is re-inked [S-themes-23,
                    // finding themes-032]: #ef5e57 sits 2.8 degrees from the
                    // 0-degree accent at Y 0.2704 vs 0.3284 — a status that
                    // reads as an accent chip. #ed4775 travels 19.4 degrees
                    // into the crimson quarter of the same red family
                    // (Y 0.2380, delta −0.0324) for a 1.314:1 pair and a
                    // 16.6-degree circular gap, clears AA on all seven
                    // grounds (tightest 4.57 on --surface-3) and on its chip
                    // (4.86 over --bg, 4.60 over --surface); the 0.16 tint
                    // follows the new ink. --warning joins the re-ink
                    // [S-themes-23, finding themes-007]: midnight's inherited
                    // #e8a33d is a raw dE76 of 51.4 from the accent yet
                    // collapses to 6.3 under deuteranopia (5.0 as reported) —
                    // amber and coral ride the same band on the surviving
                    // axis. #ffe194 keeps the warning quarter (hue 43.2
                    // degrees, a 43.2-degree circular gap) and takes the
                    // luminance offset the collision cannot: Y 0.7725 vs
                    // 0.3284, a 2.174:1 pair, and a deutan dE76 of 25.9
                    // (Vienot) / 28.3 (Machado) — clear of the finding's 20
                    // on both simulators. AA holds on all seven grounds
                    // (tightest 13.06 on --surface-3) and on the inherited
                    // 0.16 amber chip (12.79 over --bg, 11.89 over
                    // --surface). --success and --info stay inherited — the
                    // contrast twin re-checks every role on every run.
                    '--error' => '#ed4775',
                    '--error-bg' => 'rgba(237, 71, 117, 0.16)',
                    '--warning' => '#ffe194',
                    '--bg' => '#050505',
                    '--surface' => '#0c0c0c',
                    '--surface-2' => '#141414',
                    '--surface-3' => '#1e1e1e',
                    '--surface-glass' => 'rgba(12, 12, 12, 0.65)',
                    '--surface-glass-strong' => 'rgba(5, 5, 5, 0.85)',
                    '--text' => '#f5f0e8',
                    '--text-muted' => '#c9c2b8',
                    '--text-subtle' => '#9c948a',
                    '--text-faint' => '#8f877d',
                    '--text-on-accent' => '#050505',
                    // Borders — warm-neutral hairlines; boundary law carried by the
                    // contrast twin tests/TokenContrastTest.php [S-themes-22].
                    // Measured on the seven graded grounds, --border sits
                    // 1.05..1.29:1 and --border-strong 1.44..1.76:1 — below WCAG 1.4.11's
                    // 3:1 non-text floor on every ground. phlix-ui paints the
                    // tiers as elevation seams (var(--border) rules,
                    // var(--border-strong) card and menu outlines) while its
                    // src/tokens/contrast.test.ts designates --border* as
                    // decoration; this palette keeps the hairline posture, the
                    // ramp stays strict (subtle < border < strong), and every
                    // sub-floor pair is stated as BOUNDARY_DEBT in the twin —
                    // an owner-gated 3:1 lift of --border-strong reddens that
                    // debt law into positive law the moment it lands.
                    '--border' => '#252220',
                    '--border-subtle' => '#1a1918',
                    '--border-strong' => '#3d3835',
                    '--grain-opacity' => '0.035',
                    '--vignette' => 'rgba(0, 0, 0, 0.7)',
                    '--ambient' => 'rgba(255, 107, 107, 0.18)',
                    '--color-bg' => '#050505',
                    '--color-surface' => '#0c0c0c',
                    '--color-text' => '#f5f0e8',
                    '--color-text-muted' => '#c9c2b8',
                    '--color-border' => '#252220',
                    // [S-themes-23, finding themes-007] the live legacy
                    // error-TEXT path (phlix-ui ParentalControlsPage.vue:968
                    // and :1116 read var(--color-error) directly) must not
                    // paint the red this payload re-inked away: an alias a
                    // payload omits is left to the alias-forwarding mechanic
                    // (phlix-ui composables/themeTokens.ts), so the re-inked
                    // hex ships in step with its modern token.
                    '--color-error' => '#ed4775',
                ],
            ],
        ];
    }
}
