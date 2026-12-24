<?php

declare(strict_types=1);

namespace Phlix\VoidBloom\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\CoversClass;
use Phlix\VoidBloom\VoidBloomPlugin;

/**
 * Structural contract tests for the theme payload.
 *
 * Naming convention for this suite (and the repo's other test files,
 * `TokenContrastTest` and `SecurityAuditCheckTest`): one voice — camelCase
 * `test*` methods, each also carrying the #[Test] attribute.
 *
 * The token-grammar sweep mirrors the host's `ThemeTokenValidator::isSafeValue`
 * patterns (phlix-server src/Theming/ThemeTokenValidator.php: HEX_PATTERN,
 * FUNCTION_PATTERN + ARGUMENT, NUMBER_PATTERN, KEYWORDS, MAX_VALUE_LENGTH).
 * The mirror is deliberate: the plugin cannot depend on the server package in
 * standalone CI, so the same grammar is re-declared here and kept honest by
 * review. It supersedes the earlier pair of near-identical sweeps that only
 * checked non-emptiness (and, in one, banned `var()`/`url()`), never a real
 * CSS grammar despite claiming one in the name.
 */
#[CoversClass(VoidBloomPlugin::class)]
final class VoidBloomPluginTest extends TestCase
{
    /** Mirrors the host validator's MAX_VALUE_LENGTH. */
    private const MAX_VALUE_LENGTH = 128;

    /** Mirrors the host validator's HEX_PATTERN (`#rgb`, `#rgba`, `#rrggbb`, `#rrggbbaa`). */
    private const HEX_PATTERN =
        '/^#(?:[0-9A-Fa-f]{3}|[0-9A-Fa-f]{4}|[0-9A-Fa-f]{6}|[0-9A-Fa-f]{8})\z/';

    /** Mirrors the host validator's NUMBER_PATTERN (bare numbers like `0.035`). */
    private const NUMBER_PATTERN = '/^[+-]?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)\z/';

    /** Mirrors the host validator's ARGUMENT (one numeric color-function argument). */
    private const ARGUMENT = '[+-]?(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:%|(?i:deg))?';

    /** Mirrors the host validator's FUNCTION_PATTERN (`rgb()/rgba()/hsl()/hsla()`, 3–4 args). */
    private const FUNCTION_PATTERN =
        '/^(?i:rgba?|hsla?)\((?:[ ]*)' . self::ARGUMENT
        . '(?:(?:[ ]*)[,\/](?:[ ]*)' . self::ARGUMENT . '){2,3}(?:[ ]*)\)\z/';

    /** Mirrors the host validator's KEYWORDS accepted as a color value. */
    private const KEYWORDS = ['transparent', 'currentcolor'];

    private VoidBloomPlugin $plugin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->plugin = new VoidBloomPlugin();
    }

    /**
     * The shipped token map, parsed once at the test boundary.
     *
     * @return array<string, string>
     */
    private function themeTokens(): array
    {
        $themes = $this->plugin->providedThemes();
        /** @var array<string, string> $tokens */
        $tokens = $themes[0]['tokens'];

        return $tokens;
    }

    #[Test]
    public function testImplementsLifecycleInterface(): void
    {
        $this->assertInstanceOf(\Phlix\Shared\Plugin\LifecycleInterface::class, $this->plugin);
    }

    #[Test]
    public function testImplementsThemeSourceInterface(): void
    {
        $this->assertInstanceOf(\Phlix\Theming\ThemeSourceInterface::class, $this->plugin);
    }

    #[Test]
    public function testReturnsCorrectSourceName(): void
    {
        $this->assertSame('void-bloom', $this->plugin->themeSourceName());
    }

    #[Test]
    public function testProvidesAtLeastOneTheme(): void
    {
        $themes = $this->plugin->providedThemes();
        $this->assertNotEmpty($themes, 'Plugin must provide at least one theme');
    }

    #[Test]
    public function testProvidesVoidBloomThemeWithCorrectId(): void
    {
        $themes = $this->plugin->providedThemes();
        $theme = $themes[0];

        $this->assertSame('void-bloom', $theme['id']);
        $this->assertSame('Void Bloom', $theme['name']);
        $this->assertTrue($theme['dark'], 'Theme must be marked as dark');
    }

    #[Test]
    public function testExtendsMidnightBase(): void
    {
        $themes = $this->plugin->providedThemes();
        $this->assertSame('midnight', $themes[0]['extends']);
    }

    /**
     * The six legacy `--color-*` aliases this theme ships and documents
     * (README "Legacy `--color-*` aliases"). The name deliberately drops the
     * old "required" claim: the host's pairing law (phlix-server
     * src/Theming/BuiltInThemes.php:62-66 — a theme that extends a built-in
     * and overrides one half of a pair "should set both") implies the full
     * 22-key legacy set, and this payload carries 6 — the five surface/text/
     * border mirrors plus `--color-error`, shipped in step with the error
     * re-ink [S-themes-23, finding themes-007] so the live legacy error-text
     * path renders the re-inked hex. The 16 orphaned halves are OWNER-PARKED
     * in fixlog/W-min161-void-bloom__report.md (adding token values is
     * owner-gated); this test pins today's shipped subset, not a spec of
     * what should ship.
     */
    #[Test]
    public function testProvidesDocumentedLegacyColorAliases(): void
    {
        $tokens = $this->themeTokens();

        $this->assertArrayHasKey('--color-bg', $tokens);
        $this->assertArrayHasKey('--color-surface', $tokens);
        $this->assertArrayHasKey('--color-text', $tokens);
        $this->assertArrayHasKey('--color-text-muted', $tokens);
        $this->assertArrayHasKey('--color-border', $tokens);
        $this->assertArrayHasKey('--color-error', $tokens);
    }

    #[Test]
    public function testProvidesAccentTokens(): void
    {
        $tokens = $this->themeTokens();

        $this->assertArrayHasKey('--accent', $tokens);
        $this->assertArrayHasKey('--accent-hover', $tokens);
        $this->assertArrayHasKey('--accent-active', $tokens);
        $this->assertArrayHasKey('--accent-soft', $tokens);
        $this->assertArrayHasKey('--accent-ring', $tokens);
        $this->assertArrayHasKey('--accent-text', $tokens);
    }

    #[Test]
    public function testProvidesSurfaceTokens(): void
    {
        $tokens = $this->themeTokens();

        $this->assertArrayHasKey('--surface', $tokens);
        $this->assertArrayHasKey('--surface-2', $tokens);
        $this->assertArrayHasKey('--surface-3', $tokens);
        $this->assertArrayHasKey('--surface-glass', $tokens);
        $this->assertArrayHasKey('--surface-glass-strong', $tokens);
    }

    #[Test]
    public function testProvidesBorderTokens(): void
    {
        $tokens = $this->themeTokens();

        $this->assertArrayHasKey('--border', $tokens);
        $this->assertArrayHasKey('--border-subtle', $tokens);
        $this->assertArrayHasKey('--border-strong', $tokens);
    }

    #[Test]
    public function testProvidesAtmosphericTokens(): void
    {
        $tokens = $this->themeTokens();

        $this->assertArrayHasKey('--grain-opacity', $tokens);
        $this->assertArrayHasKey('--vignette', $tokens);
        $this->assertArrayHasKey('--ambient', $tokens);
    }

    #[Test]
    public function testReturnsNoSubscribedEvents(): void
    {
        // subscribedEvents(): array is enforced by the signature itself.
        $events = $this->plugin->subscribedEvents();
        // Family standard [S-themes-19]: the empty map is pinned EXACTLY.
        $this->assertSame([], $events, 'Theme plugins should not subscribe to events');
    }

    #[Test]
    public function testHandlesEnableWithoutErrors(): void
    {
        $container = $this->createStub(\Psr\Container\ContainerInterface::class);

        // Should not throw — the test failing IS the assertion.
        $this->expectNotToPerformAssertions();
        $this->plugin->onEnable($container);
    }

    #[Test]
    public function testHandlesDisableWithoutErrors(): void
    {
        // Should not throw — the test failing IS the assertion.
        $this->expectNotToPerformAssertions();
        $this->plugin->onDisable();
    }

    #[Test]
    public function testConstantSourceNameIsCorrect(): void
    {
        $this->assertSame('void-bloom', VoidBloomPlugin::SOURCE_NAME);
    }

    #[Test]
    public function testAllTokenValuesMatchTheHostTokenGrammar(): void
    {
        foreach ($this->themeTokens() as $token => $value) {
            $trimmed = trim($value);

            $this->assertLessThanOrEqual(
                self::MAX_VALUE_LENGTH,
                strlen($trimmed),
                sprintf('Token %s exceeds the host validator length cap: %s', $token, $value)
            );

            $this->assertTrue(
                preg_match(self::HEX_PATTERN, $trimmed) === 1
                || preg_match(self::FUNCTION_PATTERN, $trimmed) === 1
                || preg_match(self::NUMBER_PATTERN, $trimmed) === 1
                || in_array(strtolower($trimmed), self::KEYWORDS, true),
                sprintf(
                    'Token %s value %s matches no host grammar family (hex, color function,'
                    . ' bare number, keyword) — empty strings, var()/url() indirection and any'
                    . ' other shape fail here exactly as the host would reject them',
                    $token,
                    $value
                )
            );
        }
    }

    /**
     * [S-themes-19, finding phlix-themes-024] The ten `--color-*` aliases with
     * zero `var()` consumers in the shipped SPA, per the 2026-12-02 re-census
     * at phlix-ui `14eb7ca8` that split the S228 thirteen into ten dead and
     * three re-livened names. The live trio — `--color-primary`,
     * `--color-text-secondary` and `--color-error-bg` — gained consumers and is
     * deliberately NOT listed; ported from the sample reference law
     * (SampleThemePluginTest::DEAD_ALIASES). Setting a dead alias is a no-op
     * that only inflates the payload, so it stays forbidden here.
     *
     * @var list<string>
     */
    private const DEAD_ALIASES = [
        '--color-primary-hover',
        '--color-primary-active',
        '--color-text-subtle',
        '--color-surface-hover',
        '--color-surface-elevated',
        '--color-surface-active',
        '--color-border-subtle',
        '--color-success-bg',
        '--color-warning-bg',
        '--color-info-bg',
    ];

    /**
     * Ported family law [S-themes-19, finding phlix-themes-024]: no theme in
     * this payload may set a dead alias token.
     */
    #[Test]
    public function testNoThemeSetsADeadColorAliasToken(): void
    {
        foreach ($this->plugin->providedThemes() as $payload) {
            $id = $payload['id'] ?? null;
            $this->assertIsString($id);
            $tokens = (array) ($payload['tokens'] ?? []);

            foreach (self::DEAD_ALIASES as $dead) {
                $this->assertArrayNotHasKey(
                    $dead,
                    $tokens,
                    "Theme {$id} sets {$dead}, which no shipped SPA rule reads."
                );
            }
        }
    }


    /**
     * [S-themes-19, finding phlix-themes-025] README <-> providedThemes()
     * drift guard: the README palette is the user-facing colour contract, so
     * every colour it documents must exist in a shipped payload. Table rows
     * pairing a backticked `--token` cell with a backticked colour are bound
     * to that token (PAIR law); label-form rows bind their first lone-colour
     * cell to ANY payload value (MEMBERSHIP law); token-led bullets and
     * `--...` prose lines pair each token with its first following colour,
     * and a colour leading a token-free line is membership-checked (the rest
     * of such a line is scoping prose and never parsed). Every other column
     * is documentation prose and deliberately untouched. Each shipped theme
     * id and every `--color-*` token name must appear in the README text.
     * The count floors are the coverage measured 2026-12-10: additions to
     * the palette tables stay free, deletions go loud.
     */
    #[Test]
    public function testTheReadmePaletteMatchesTheShippedPayload(): void
    {
        $path = __DIR__ . '/../README.md';
        $this->assertFileExists($path);
        $readme = (string) file_get_contents($path);

        $tokenValues = [];
        $allValues = [];
        foreach ($this->plugin->providedThemes() as $payload) {
            $id = $payload['id'] ?? null;
            $this->assertIsString($id);
            $this->assertStringContainsString(
                $id,
                $readme,
                "Theme id {$id} is not named in the README."
            );
            foreach ((array) ($payload['tokens'] ?? []) as $key => $value) {
                $this->assertIsString($value);
                $token = strtolower((string) $key);
                $colour = strtolower($value);
                $tokenValues[$token][$colour] = true;
                $allValues[$colour] = true;
            }
        }

        $colourPattern = '(?:#[0-9a-fA-F]{3,8}|rgba\([0-9.,\s]*\)'
            . '|hsla\([0-9.,%\s]*\)|[01]\.\d+)';
        $failures = [];
        $pairs = 0;
        $memberships = 0;

        $scanInline = static function (string $line) use (
            &$pairs,
            &$memberships,
            &$failures,
            $colourPattern,
            $tokenValues,
            $allValues
        ): void {
            $cellPattern = '/`(--[a-z0-9-]+)`|`(' . $colourPattern . ')`/';
            if (preg_match_all($cellPattern, $line, $cells, PREG_SET_ORDER) < 1) {
                return;
            }

            $pending = null;
            $sawToken = false;
            foreach ($cells as $cell) {
                if (($cell[1] ?? '') !== '') {
                    $pending = strtolower($cell[1]);
                    $sawToken = true;
                } elseif (($cell[2] ?? '') !== '') {
                    $value = strtolower($cell[2]);
                    if ($pending !== null) {
                        if (!isset($tokenValues[$pending][$value])) {
                            $failures[] = "line pairs {$pending} with {$value},"
                                . ' which no shipped payload sets for it';
                        }
                        ++$pairs;
                        $pending = null;
                    } elseif (!$sawToken) {
                        if (!isset($allValues[$value])) {
                            $failures[] = "line documents {$value},"
                                . ' which no shipped payload sets';
                        }
                        ++$memberships;
                        return;
                    }
                }
            }
        };

        foreach (explode("\n", $readme) as $line) {
            $trimmed = trim($line);
            if (str_starts_with($trimmed, '|')) {
                $cells = array_map('trim', explode('|', $trimmed));
                $cellCount = count($cells);
                $paired = false;
                for ($i = 0; $i + 1 < $cellCount; ++$i) {
                    $tokenPattern = '/^`--[a-z0-9-]+`$/';
                    $valuePattern = '/`(' . $colourPattern . ')`/';
                    if (
                        preg_match($tokenPattern, $cells[$i]) === 1
                        && preg_match($valuePattern, $cells[$i + 1], $hit) === 1
                    ) {
                        $token = strtolower(trim($cells[$i], '`'));
                        $value = strtolower($hit[1]);
                        if (!isset($tokenValues[$token][$value])) {
                            $failures[] = "table row pairs {$token} with {$value},"
                                . ' which no shipped payload sets for it';
                        }
                        ++$pairs;
                        $paired = true;
                        break;
                    }
                }
                if (!$paired) {
                    for ($i = 1; $i < $cellCount; ++$i) {
                        $lonePattern = '/^`(' . $colourPattern . ')`$/';
                        if (preg_match($lonePattern, $cells[$i], $hit) === 1) {
                            $value = strtolower($hit[1]);
                            if (!isset($allValues[$value])) {
                                $failures[] = "table row documents {$value},"
                                    . ' which no shipped payload sets';
                            }
                            ++$memberships;
                            break;
                        }
                    }
                }
            } elseif (
                str_starts_with($trimmed, '- ')
                || str_starts_with($trimmed, '* ')
                || str_starts_with($trimmed, '`--')
            ) {
                $scanInline($trimmed);
            }
        }

        foreach (array_keys($tokenValues) as $token) {
            if (str_starts_with($token, '--color-')) {
                $this->assertStringContainsString(
                    $token,
                    $readme,
                    "Shipped alias token {$token} is not named in the README."
                );
            }
        }

        $this->assertSame(
            [],
            $failures,
            "README palette drifted from providedThemes():\n  - "
                . implode("\n  - ", $failures)
        );

        $this->assertGreaterThanOrEqual(
            31,
            $pairs,
            'README paired-value coverage fell below the measured floor'
                . ' (31): silently dropping palette rows is what this'
                . ' guard exists to catch.'
        );
    }
}
