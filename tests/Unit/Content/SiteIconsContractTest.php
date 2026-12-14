<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\getimagesize;
use function Safe\json_decode;
use function Safe\readlink;
use function Safe\simplexml_load_string;
use function Safe\unpack;

/*
 * Icone e logo di sottana.com (ADR Cms 0005-tenant-site-icons, story Themes/Two 0022 e 0023): l'elefantino, file nel modulo cliente TechPlanner,
 * percorsi dichiarati nel tenant.
 * Ogni file dichiarato in metatag.php esiste sotto public_html ed è un'immagine valida della misura giusta. Il PNG
 * va letto dalla firma: l'apple-touch-icon del tema era stato corrotto da una conversione CRLF→LF e nessuno se n'era accorto.
 * Test puro sui file, senza applicazione.
 */
$laravel = dirname(__DIR__, 5);

/** @return array<string, string> chiave di metatag.php => percorso pubblico */
$declaredIcons = static function () use ($laravel): array {
    /** @var array<string, mixed> $metatag */
    $metatag = require $laravel.'/config/local/techplanner/metatag.php';
    $icons = [];
    foreach (['favicon', 'favicon_svg', 'apple_touch_icon', 'web_manifest'] as $key) {
        Assert::assertIsString($metatag[$key] ?? null, $key);
        $icons[$key] = $metatag[$key];
    }

    return $icons;
};

$publicFile = static fn (string $path): string => dirname($laravel).'/public_html'.$path;

test('every icon the tenant declares is a public file of the client module TechPlanner', function () use ($declaredIcons, $publicFile): void {
    foreach ($declaredIcons() as $key => $path) {
        expect($path)->toStartWith('/assets/techplanner/icons/');
        Assert::assertFileExists($publicFile($path), $key);
    }
});

test('the PNG icons are real PNGs of the declared size, full-bleed for iOS', function (string $file, int $size) use ($publicFile): void {
    $path = $publicFile('/assets/techplanner/icons/'.$file);
    expect(file_get_contents($path, false, null, 0, 8))->toBe("\x89PNG\r\n\x1a\n");
    $info = getimagesize($path);

    expect([$info[0], $info[1]])->toBe([$size, $size]);
})->with([
    'apple-touch-icon' => ['apple-touch-icon.png', 180],
    'icon-192' => ['icon-192.png', 192],
    'icon-512' => ['icon-512.png', 512],
    'icon-512-maskable' => ['icon-512-maskable.png', 512],
]);

test('the ICO favicon holds the 16, 32 and 48 pixel images', function () use ($declaredIcons, $publicFile): void {
    $ico = file_get_contents($publicFile($declaredIcons()['favicon']));
    /** @var array{reserved: int, type: int, count: int} $header */
    $header = unpack('vreserved/vtype/vcount', substr($ico, 0, 6));
    expect([$header['reserved'], $header['type']])->toBe([0, 1]);

    $sizes = [];
    for ($i = 0; $i < $header['count']; $i++) {
        $width = ord($ico[6 + $i * 16]);
        $sizes[] = $width === 0 ? 256 : $width;
    }
    sort($sizes);

    expect($sizes)->toBe([16, 32, 48]);
});

test('the SVG favicon is a square vector image with the logo drawn in white on the brand colour', function () use ($declaredIcons, $publicFile): void {
    $svg = simplexml_load_string(file_get_contents($publicFile($declaredIcons()['favicon_svg'])));

    expect((string) $svg['viewBox'])->toBe('0 0 100 100')
        ->and($svg->asXML())->toContain('fill="#0f2b46"')
        ->and($svg->asXML())->toContain('stroke="#fff"');
});

test('the logo exists as the faithful original and as the improved version, in SVG and transparent PNG', function (string $name) use ($publicFile): void {
    $dir = $publicFile('/assets/techplanner/brand/');
    $svg = simplexml_load_string(file_get_contents($dir.$name.'.svg'));
    $png = $dir.$name.'.png';

    expect((string) $svg->title)->toBe('Sottana Service')
        ->and(file_get_contents($png, false, null, 0, 8))->toBe("\x89PNG\r\n\x1a\n")
        ->and(getimagesize($png)[0])->toBe(1024)
        ->and(ord(file_get_contents($png, false, null, 25, 1)))->toBe(6, $name.': PNG RGBA, sfondo trasparente');
})->with(['logo-originale', 'logo', 'logo-bianco']);

test('the web manifest names the site and lists icons that exist, including a maskable one', function () use ($declaredIcons, $publicFile): void {
    /** @var array{name: string, start_url: string, theme_color: string, icons: list<array{src: string, sizes: string, type: string, purpose?: string}>} $manifest */
    $manifest = json_decode(file_get_contents($publicFile($declaredIcons()['web_manifest'])), true);

    expect($manifest['name'])->toBe('Sottana Service')
        ->and($manifest['start_url'])->toBe('/it')
        ->and($manifest['theme_color'])->toBe('#0f2b46')
        ->and(array_column($manifest['icons'], 'purpose'))->toContain('maskable');
    foreach ($manifest['icons'] as $icon) {
        Assert::assertFileExists($publicFile($icon['src']), $icon['src']);
    }
});

test('icons and logo live in the client module TechPlanner, published by its standard relative symlink', function () use ($laravel): void {
    $link = dirname($laravel).'/public_html/assets/techplanner';

    expect(is_link($link))->toBeTrue()
        ->and(readlink($link))->toBe('../../laravel/Modules/TechPlanner/public')
        ->and(is_dir($laravel.'/Modules/TechPlanner/public/icons'))->toBeTrue()
        ->and(is_dir($laravel.'/Modules/TechPlanner/public/brand'))->toBeTrue();
});
