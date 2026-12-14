<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match;
use function Safe\preg_match_all;
use function Safe\preg_replace;

/*
 * Regole legali del contenuto di sottana.com (#63, story Themes/Two 0019-conformita-legale-sito).
 * Pubblicità ingannevole (D.Lgs 145/2007, Codice del consumo artt. 20-23): niente promesse che nessuno ha confermato.
 * Partita IVA in home (art. 35 DPR 633/1972): sta nel footer di ogni pagina.
 * Informativa (art. 13 GDPR): il modulo chiede di aver letto l'informativa, non un consenso che la base giuridica non richiede.
 * Test puro sui file, senza applicazione.
 */
$laravel = dirname(__DIR__, 5);

/** @return array<string, string> percorso relativo => testo, per i file di contenuto e le traduzioni del modulo */
$siteTexts = static function () use ($laravel): array {
    $texts = [];
    foreach (Finder::create()->files()->in($laravel.'/config/local/techplanner/database/content')->name('*.json') as $file) {
        $texts[$file->getRelativePathname()] = $file->getContents();
    }
    foreach (['it', 'en'] as $locale) {
        $texts['lang/'.$locale.'/blocks.php'] = file_get_contents($laravel.'/Themes/Two/lang/'.$locale.'/blocks.php');
    }

    return $texts;
};

test('the site makes no promise nobody has confirmed: free offers, guaranteed compliance, response times, results', function (string $pattern) use ($siteTexts): void {
    $offenders = array_keys(array_filter($siteTexts(), static fn (string $text): bool => preg_match($pattern, $text) === 1));

    Assert::assertSame([], $offenders, $pattern);
})->with([
    'gratuito' => ['/gratuit[oaie]|\bfree (consultation|quote)/iu'],
    'garantito' => ['/garantit[oaie]|\bguaranteed\b/iu'],
    'zero non conformità' => ['/zero non[ -](conformit|compliance)/iu'],
    'entro 24 ore' => ['/entro 24 ore|within 24 hours/iu'],
    'esperienza decennale' => ['/decennale/iu'],
    'pagamenti dilazionati' => ['/dilazionat/iu'],
    'clienti soddisfatti' => ['/studi soddisfatti|satisfied (practices|clients|customers)/iu'],
]);

test('privacy and cookie policies name only the social profiles the site really links', function () use ($laravel): void {
    $dir = $laravel.'/config/local/techplanner/database/content';
    $footer = file_get_contents($dir.'/sections/footer.json');

    foreach (['pages/privacy.json', 'pages/cookies.json'] as $page) {
        $text = file_get_contents($dir.'/'.$page);
        foreach (['LinkedIn' => 'linkedin.com', 'Facebook' => 'facebook.com', 'Instagram' => 'instagram.com'] as $name => $host) {
            if (str_contains($text, $name)) {
                Assert::assertStringContainsString($host, $footer, $page.' nomina '.$name.' ma il footer non lo collega');
            }
        }
    }
});

test('VAT number, address and PEC of the business are in the footer and in privacy, terms and cookie policy', function () use ($laravel): void {
    $dir = $laravel.'/config/local/techplanner/database/content';

    foreach (['sections/footer.json', 'pages/privacy.json', 'pages/terms.json'] as $file) {
        $text = file_get_contents($dir.'/'.$file);
        foreach (['05532540266', 'Via Augusto Vanzo 86 A', 'sottanamarco@pec.it'] as $required) {
            Assert::assertStringContainsString($required, $text, $file.' → '.$required);
        }
    }
    Assert::assertStringContainsString('sottanamarco@pec.it', file_get_contents($dir.'/pages/cookies.json'));
});

test('the contact form asks to have read the privacy notice, not to accept it', function (string $locale, string $expected) use ($laravel): void {
    /** @var array{contact: array{form: array{privacy_text: string}}} $blocks */
    $blocks = require $laravel.'/Themes/Two/lang/'.$locale.'/blocks.php';

    expect($blocks['contact']['form']['privacy_text'])->toBe($expected);
})->with([
    'it' => ['it', 'Ho letto l\'informativa sulla privacy.'],
    'en' => ['en', 'I have read the privacy notice.'],
]);

test('the privacy notice says the contact form archives the message, as StoreContactMessageAction does', function () use ($laravel): void {
    Assert::assertFileExists($laravel.'/Modules/TechPlanner/app/Actions/Contact/StoreContactMessageAction.php');
    $privacy = file_get_contents($laravel.'/config/local/techplanner/database/content/pages/privacy.json');

    expect($privacy)->toContain("salva il messaggio nell'archivio del sito")
        ->and($privacy)->toContain("saves the message in the site's archive")
        ->and($privacy)->not->toContain('non salva il messaggio');
});

test('the privacy notice names the processors and the legal basis of the transfer to the United States', function () use ($laravel): void {
    $privacy = file_get_contents($laravel.'/config/local/techplanner/database/content/pages/privacy.json');

    foreach (['Hetzner Online GmbH', 'Google', 'Resend', 'Data Privacy Framework', 'art. 45 GDPR', 'Art. 45 GDPR'] as $required) {
        Assert::assertStringContainsString($required, $privacy, $required);
    }
});

test('the cookie policy names every key the site keeps in the browser local storage', function () use ($laravel): void {
    $policy = file_get_contents($laravel.'/config/local/techplanner/database/content/pages/cookies.json');
    $keys = [];
    $sources = Finder::create()->files()
        ->in([dirname($laravel).'/public_html/js/filament', $laravel.'/Themes/Two/resources/views'])
        ->name(['*.js', '*.blade.php'])
        ->contains('localStorage.setItem');
    foreach ($sources as $file) {
        $matches = [];
        preg_match_all('#(?:localStorage\.setItem\(|\$persist\([^)]*\)\.as\()["\']([a-z_]+[:_][a-z_]*)#i', $file->getContents(), $matches);
        foreach ($matches[1] as $key) {
            $keys[] = preg_replace('#^([a-z]+:[a-z]+).*$|^([a-z]+_).*$#i', '$1$2', $key);
        }
    }
    $keys = array_values(array_unique($keys));
    Assert::assertNotSame([], $keys);

    foreach ($keys as $prefix) {
        Assert::assertStringContainsString($prefix, $policy, 'chiave localStorage non dichiarata: '.$prefix);
    }
});

test('every view that shows the OpenStreetMap map image credits OpenStreetMap, as the ODbL licence requires', function () use ($laravel): void {
    $views = Finder::create()->files()->in($laravel.'/Themes/Two/resources/views')->name('*.blade.php')->contains('map-via-vanzo.png');
    Assert::assertNotCount(0, $views);

    foreach ($views as $view) {
        Assert::assertStringContainsString('https://www.openstreetmap.org/copyright', $view->getContents(), $view->getRelativePathname());
        Assert::assertStringContainsString('footer.fields.map.attribution', $view->getContents(), $view->getRelativePathname());
    }
    foreach (['it', 'en'] as $locale) {
        /** @var array{fields: array{map: array{attribution: string}}} $footer */
        $footer = require $laravel.'/Themes/Two/lang/'.$locale.'/footer.php';
        expect($footer['fields']['map']['attribution'])->toContain('© OpenStreetMap contributors');
    }
});
