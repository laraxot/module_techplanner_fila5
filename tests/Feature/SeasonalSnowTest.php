<?php

declare(strict_types=1);

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Modules\TechPlanner\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\json_decode;

uses(TestCase::class);

/*
 * Neve delle feste su tutto sottana.com (blocco Themes/Two `blocks.seasonal.snow` nella sezione footer): leggera, si può
 * fermare (WCAG 2.2.2), sparisce con prefers-reduced-motion e da sola dopo le feste. Story Themes/Two 0021.
 */

/** @return array<string, array<string, int|string>> locale => dati del blocco `seasonal-snow` del footer */
function techplannerSeasonalSnow(): array
{
    /** @var array{blocks: array<string, list<array{slug: string, data: array<string, int|string>}>>} $footer */
    $footer = json_decode(file_get_contents(dirname(__DIR__, 4).'/config/local/techplanner/database/content/sections/footer.json'), true);
    $found = [];
    foreach ($footer['blocks'] as $locale => $blocks) {
        foreach ($blocks as $block) {
            if ($block['slug'] === 'seasonal-snow') {
                $found[$locale] = $block['data'];
            }
        }
    }

    return $found;
}

function techplannerRenderSeasonalSnow(string $locale = 'it'): string
{
    $data = techplannerSeasonalSnow()[$locale];
    unset($data['view']);

    return Blade::render('<x-pub_theme::blocks.seasonal.snow :visible_from="$visible_from" :visible_until="$visible_until" :flakes="$flakes" :stop_label="$stop_label" :start_label="$start_label" />', $data);
}

afterEach(fn () => Carbon::setTestNow());

test('the snow falls only in its window, in both languages', function (string $now, bool $visible): void {
    Carbon::setTestNow(Carbon::parse($now, 'Europe/Rome'));

    foreach (['it', 'en'] as $locale) {
        $html = techplannerRenderSeasonalSnow($locale);
        $visible ? expect($html)->toContain('seasonal-snow__flake') : expect(trim($html))->toBe('');
    }
})->with([
    'the day before' => ['2026-11-30 23:30', false],
    'first day' => ['2026-12-01 08:00', true],
    'last day' => ['2027-01-06 22:00', true],
    'reopening day' => ['2027-01-07 08:00', false],
]);

test('the snow is light, invisible to screen readers, never in the way and can always be stopped', function (): void {
    Carbon::setTestNow(Carbon::parse('2026-12-20 12:00', 'Europe/Rome'));
    $html = techplannerRenderSeasonalSnow();

    expect(substr_count($html, 'class="seasonal-snow__flake"'))->toBeLessThanOrEqual(30)
        ->and($html)->toContain('class="seasonal-snow" aria-hidden="true"')
        ->and($html)->toContain('pointer-events: none')
        ->and($html)->toContain('background: url("data:image/svg+xml,')
        ->and($html)->not->toContain('<svg')
        ->and($html)->toContain('@media (prefers-reduced-motion: reduce) { .seasonal-snow, .seasonal-snow-toggle { display: none; } }')
        ->and($html)->toContain('<button type="button" class="seasonal-snow-toggle"')
        ->and($html)->toContain('❄ Ferma la neve')
        ->and($html)->toContain("localStorage.setItem('seasonal:snow', 'off')");
});

test('the snow ends with the holiday notice', function (): void {
    /** @var array{content_blocks: array{it: list<array{slug: string, data: array<string, string>}>}} $home */
    $home = json_decode(file_get_contents(dirname(__DIR__, 4).'/config/local/techplanner/database/content/pages/home.json'), true);
    $notice = array_values(array_filter($home['content_blocks']['it'], static fn (array $block): bool => $block['slug'] === 'seasonal-notice'))[0]['data'] ?? [];
    Assert::assertNotSame([], $notice);

    foreach (techplannerSeasonalSnow() as $locale => $snow) {
        expect($snow['visible_from'])->toBe($notice['visible_from'], $locale)
            ->and($snow['visible_until'])->toBe($notice['visible_until'], $locale);
    }
    expect(array_keys(techplannerSeasonalSnow()))->toBe(['it', 'en']);
});
