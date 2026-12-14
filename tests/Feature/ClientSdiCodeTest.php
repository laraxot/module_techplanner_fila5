<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Codice destinatario SDI dei clienti (story TechPlanner 0015): colonna additiva e nullable. Schema dalle migrazioni vere.
 */

function tpSdiMigrate(string $file): void
{
    $migration = require dirname(__DIR__, 2).'/database/migrations/'.$file;
    if (! is_object($migration) || ! method_exists($migration, 'up')) {
        throw new RuntimeException("Migrazione non valida: {$file}");
    }
    $migration->up();
}

beforeEach(function (): void {
    $this->useIsolatedTechPlannerConnection();
    tpSdiMigrate('2024_12_26_000008_create_client_table.php');
});

test('the migration adds a nullable SDI code column, can run twice and keeps existing clients intact', function (): void {
    DB::connection('tech_planner')->table('clients')->insert(['id' => 7, 'company_name' => 'Studio esistente', 'email' => 'studio@example.test']);

    tpSdiMigrate('2026_12_14_000000_add_sdi_code_to_clients_table.php');
    tpSdiMigrate('2026_12_14_000000_add_sdi_code_to_clients_table.php');

    $row = DB::connection('tech_planner')->table('clients')->where('id', 7)->first();
    expect(Schema::connection('tech_planner')->hasColumn('clients', 'sdi_code'))->toBeTrue()
        ->and($row?->company_name)->toBe('Studio esistente')
        ->and($row?->email)->toBe('studio@example.test')
        ->and($row?->sdi_code)->toBeNull();
});

test('a client keeps its SDI code, and works without one', function (): void {
    tpSdiMigrate('2026_12_14_000000_add_sdi_code_to_clients_table.php');

    $withCode = Client::query()->create(['company_name' => 'Studio con SDI', 'sdi_code' => 'W7YVJK9']);
    $withoutCode = Client::query()->create(['company_name' => 'Studio senza SDI']);

    expect($withCode->fresh()?->sdi_code)->toBe('W7YVJK9')
        ->and($withoutCode->fresh()?->sdi_code)->toBeNull();
});
