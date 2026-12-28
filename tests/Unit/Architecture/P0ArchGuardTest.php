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

it('does not grow duplicate create_profiles migrations beyond the ratchet', function (): void {
    // Census riverificato 2026-12-28 su base fresco: 10 in Blog(2)+TechPlanner(2)+User(6),
    // proprietario User. Ratchet: mai una nuova finche Marco non approva il piano dati (ramo C).
    // In clone modulo standalone il conteggio e 0; in base conta tutti i moduli fratelli.
    $count = 0;
    foreach (glob(dirname(tpP0ModulePath()).'/*/database/migrations/*create_profiles_table.php') ?: [] as $f) {
        $count++;
    }
    expect($count)->toBeLessThanOrEqual(10);
});

it('freezes Client billing fields until Billing/Customer are mounted', function (): void {
    // Congelati esistenti (Billing/Customer assenti, dati da non distruggere):
    // sdi_code, vat_number, fiscal_code, tax_code, pec, website.
    // is_banned = escluso operativo TechPlanner, non ban account.
    // Vietati NUOVI campi fatturazione/preventivi su Client.
    $client = (string) file_get_contents(tpP0ModulePath('app/Models/Client.php'));
    foreach (['invoice_', 'quotation', 'preventivo'] as $forbidden) {
        expect(str_contains($client, $forbidden))->toBeFalse($forbidden);
    }
    expect(is_dir(dirname(tpP0ModulePath()).'/Billing'))->toBeFalse()
        ->and(is_dir(dirname(tpP0ModulePath()).'/Customer'))->toBeFalse();
});

it('keeps docs under the 100 markdown / 10 subfolder cap', function (): void {
    // Consolidamento lossless 2026-12-28: 116 .md/25 sottocartelle -> 93/8,
    // manifest heading in docs/wiki/docs-consolidation-manifest.md.
    // Cap Marco: ogni docs/ modulo/tema <=100 .md e <=10 sottocartelle ricorsive.
    $md = 0;
    $dirs = [];
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(tpP0ModulePath('docs'), FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($it as $file) {
        if ($file->isDir()) {
            $dirs[] = $file->getPathname();
        } elseif (str_ends_with($file->getFilename(), '.md')) {
            $md++;
        }
    }
    expect($md)->toBeLessThanOrEqual(100)
        ->and(count($dirs))->toBeLessThanOrEqual(10)
        ->and(is_file(tpP0ModulePath('docs/wiki/docs-consolidation-manifest.md')))->toBeTrue()
        ->and(is_file(tpP0ModulePath('docs/adr/0007-client-profiles-boundary.md')))->toBeTrue();
});
