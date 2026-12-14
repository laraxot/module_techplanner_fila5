<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

/*
 * TechPlanner è il modulo cliente di sottana.com (ADR TechPlanner 0006): le personalizzazioni del sito stanno qui o nella
 * configurazione del tenant, mai nei moduli condivisi con altri progetti. Test puro sui file, senza applicazione.
 * Marcatori d'identità, non il cognome: «Sottana» è anche l'autore dei pacchetti e il nome di comuni italiani.
 */
test('no shared module carries the identity of sottana.com', function (): void {
    $modules = dirname(__DIR__, 4);
    $dirs = [];
    foreach (Finder::create()->directories()->in($modules)->depth(0)->notName('TechPlanner') as $module) {
        foreach (['app', 'config', 'lang', 'resources', 'public'] as $folder) {
            if (is_dir($module->getPathname().'/'.$folder)) {
                $dirs[] = $module->getPathname().'/'.$folder;
            }
        }
    }

    $offenders = [];
    foreach (Finder::create()->files()->in($dirs)->contains('/sottana\.com|Sottana Service|studio@sottana/i') as $file) {
        $offenders[] = substr($file->getPathname(), strlen($modules) + 1);
    }
    sort($offenders);

    expect($offenders)->toBe([], 'Sposta in Modules/TechPlanner o in config/local/techplanner (ADR TechPlanner 0006)');
});
