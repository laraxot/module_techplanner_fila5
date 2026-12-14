<?php

declare(strict_types=1);

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Modules\TechPlanner\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\preg_match;

uses(TestCase::class);

/*
 * Avviso delle feste di sottana.com (blocco Themes/Two `blocks.seasonal.notice`): compare solo nel suo periodo e sparisce da
 * solo; le date scritte nel testo sono quelle del file .ics che si scarica. Story Themes/Two 0018.
 */

/** @return array<string, string> dati del blocco `seasonal-notice` della home italiana */
function techplannerSeasonalNotice(): array
{
    /** @var array{content_blocks: array{it: list<array{slug: string, data: array<string, string>}>}} $home */
    $home = json_decode(file_get_contents(dirname(__DIR__, 4).'/config/local/techplanner/database/content/pages/home.json'), true);
    foreach ($home['content_blocks']['it'] as $block) {
        if ($block['slug'] === 'seasonal-notice') {
            return $block['data'];
        }
    }
    Assert::fail('La home non ha il blocco seasonal-notice');
}

function techplannerRenderSeasonalNotice(): string
{
    $data = techplannerSeasonalNotice();
    unset($data['view']);

    return Blade::render('<x-pub_theme::blocks.seasonal.notice :title="$title" :text="$text" :visible_from="$visible_from" :visible_until="$visible_until" :calendar_url="$calendar_url" :calendar_label="$calendar_label" />', $data);
}

afterEach(fn () => Carbon::setTestNow());

test('the holiday notice shows on its first and last day and disappears outside its window', function (string $now, bool $visible): void {
    Carbon::setTestNow(Carbon::parse($now, 'Europe/Rome'));

    $html = techplannerRenderSeasonalNotice();

    $visible ? expect($html)->toContain('seasonal-notice-title')->toContain('download') : expect(trim($html))->toBe('');
})->with([
    'the day before' => ['2026-11-30 23:30', false],
    'first day' => ['2026-12-01 08:00', true],
    'Christmas' => ['2026-12-25 12:00', true],
    'last day' => ['2027-01-06 22:00', true],
    'reopening day' => ['2027-01-07 08:00', false],
]);

test('the closure dates in the notice are the ones in the downloadable calendar file', function (): void {
    $data = techplannerSeasonalNotice();
    $ics = file_get_contents(dirname(__DIR__, 4).'/Themes/Two/public'.substr($data['calendar_url'], strlen('/themes/Two')));
    $start = [];
    $end = [];
    preg_match('/DTSTART;VALUE=DATE:(\d{8})/', $ics, $start);
    preg_match('/DTEND;VALUE=DATE:(\d{8})/', $ics, $end);

    expect($start[1] ?? null)->toBe('20261224')->and($end[1] ?? null)->toBe('20270107')
        ->and($data['text'])->toContain('24 dicembre 2026')->toContain('6 gennaio 2027')->toContain('7 gennaio 2027')->not->toContain('8 gennaio')
        ->and($data['visible_until'])->toBe('2027-01-06');
});
