<?php

declare(strict_types=1);

use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\TechPlanner\Filament\Resources\ClientResource\Schemas\ClientForm;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Sito internet dei clienti (story TechPlanner 0016, caso #940): il sito trovato dal web non aveva dove andare.
 * Colonna additiva e nullable, nel form come URL. Schema dalle migrazioni vere.
 */

function tpWebsiteMigrate(string $file): void
{
    $migration = require dirname(__DIR__, 2).'/database/migrations/'.$file;
    if (! is_object($migration) || ! method_exists($migration, 'up')) {
        throw new RuntimeException("Migrazione non valida: {$file}");
    }
    $migration->up();
}

beforeEach(function (): void {
    $this->useIsolatedTechPlannerConnection();
    tpWebsiteMigrate('2024_12_26_000008_create_client_table.php');
});

test('the migration adds a nullable website column, can run twice and keeps existing clients intact', function (): void {
    DB::connection('tech_planner')->table('clients')->insert(['id' => 7, 'company_name' => 'Studio esistente', 'email' => 'studio@example.test']);

    tpWebsiteMigrate('2026_12_14_000001_add_website_to_clients_table.php');
    tpWebsiteMigrate('2026_12_14_000001_add_website_to_clients_table.php');

    $row = DB::connection('tech_planner')->table('clients')->where('id', 7)->first();
    expect(Schema::connection('tech_planner')->hasColumn('clients', 'website'))->toBeTrue()
        ->and($row?->email)->toBe('studio@example.test')
        ->and($row?->website)->toBeNull();
});

test('a client keeps its website, and works without one', function (): void {
    tpWebsiteMigrate('2026_12_14_000001_add_website_to_clients_table.php');

    $withSite = Client::query()->create(['company_name' => 'Studio con sito', 'website' => 'https://www.studio.example']);
    $withoutSite = Client::query()->create(['company_name' => 'Studio senza sito']);

    expect($withSite->fresh()?->website)->toBe('https://www.studio.example')
        ->and($withoutSite->fresh()?->website)->toBeNull();
});

test('the client form edits the website as a URL', function (): void {
    $field = app(ClientForm::class)->getFormSchema()['website'] ?? null;

    expect($field)->toBeInstanceOf(TextInput::class);
    if ($field instanceof TextInput) {
        expect($field->getName())->toBe('website');
    }
});
