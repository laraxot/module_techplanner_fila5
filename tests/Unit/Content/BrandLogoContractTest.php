<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\simplexml_load_string;

/*
 * Logo del pannello e del sito (story TechPlanner 0017): ogni chiave logo_* del tenant mostra l'elefantino, file del modulo
 * cliente TechPlanner. Il login /techplanner/admin/login mostrava ancora il segnaposto «SOTTANA» su rettangolo blu
 * (/img/sottana.com/logo.svg), rimasto in metatag.php dopo che favicon e icone erano già passati all'elefantino.
 * Test puro sui file, senza applicazione.
 */
$laravel = dirname(__DIR__, 5);
$elephantEye = '<circle cx="150.5" cy="95.5" r="8.2"';

/** @return array<string, string> */
$declaredLogos = static function () use ($laravel): array {
    /** @var array<string, mixed> $metatag */
    $metatag = require $laravel.'/config/local/techplanner/metatag.php';
    $logos = [];
    foreach (['logo_header', 'logo_header_dark', 'logo_img', 'logo_footer_img', 'logo_square'] as $key) {
        Assert::assertIsString($metatag[$key] ?? null, $key);
        $logos[$key] = $metatag[$key];
    }

    return $logos;
};

test('every logo the tenant declares is the elephant, served from the client module TechPlanner', function () use ($declaredLogos, $laravel, $elephantEye): void {
    foreach ($declaredLogos() as $key => $path) {
        expect($path)->toStartWith('/assets/techplanner/brand/', $key);
        $file = dirname($laravel).'/public_html'.$path;
        Assert::assertFileExists($file, $key);
        $svg = file_get_contents($file);
        simplexml_load_string($svg);

        expect(str_contains($svg, $elephantEye))->toBeTrue($key.': non è l\'elefantino')
            ->and($svg)->toContain('<title>Sottana Service');
    }
});

test('the dark panel logo is drawn in white, the light one in the brand navy (white body, navy outline)', function () use ($declaredLogos, $laravel): void {
    $read = static fn (string $path): string => file_get_contents(dirname($laravel).'/public_html'.$path);
    $logos = $declaredLogos();

    expect($read($logos['logo_header']))->toContain('stroke="#0f2b46"')->toContain('<g fill="#0f2b46"')
        ->and($read($logos['logo_header_dark']))->toContain('stroke="#fff"')->toContain('<g fill="#fff"')->not->toContain('#0f2b46');
});

test('the old SOTTANA placeholder is referenced nowhere in the tenant', function () use ($laravel): void {
    expect(file_get_contents($laravel.'/config/local/techplanner/metatag.php'))->not->toContain('/img/sottana.com/logo');
});
