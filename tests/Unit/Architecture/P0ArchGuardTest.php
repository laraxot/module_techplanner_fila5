<?php

declare(strict_types=1);

use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Guard P0 2026-12-27/28 (lang unnamed, host-config, profiles ratchet, Client freeze).
 * Solo lettura filesystem del modulo: nessuna scrittura, nessun DB.
 * Aggiunto per snapshot: S2 lang, S3 config, S4 profiles/Client.
 */

function tpP0ModulePath(string $relative = ''): string
{
    return dirname(__DIR__, 3).($relative === '' ? '' : '/'.$relative);
}

it('has no unnamed lang file in any locale', function (): void {
    $found = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(tpP0ModulePath('lang')));
    foreach ($it as $file) {
        if ($file->isFile() && $file->getFilename() === '.php') {
            $found[] = $file->getPathname();
        }
    }
    expect($found)->toBe([]);
});

it('keeps module config to domain files only, no base config copies', function (): void {
    $files = array_map('basename', glob(tpP0ModulePath('config/*.php')) ?: []);
    sort($files);
    // Consumatori reali riverificati 2026-12-28 su modulo e base fresco:
    // solo techplanner.contact.* (+ techplanner.name da config.php).
    expect($files)->toBe(['config.php', 'contact.php']);
});
