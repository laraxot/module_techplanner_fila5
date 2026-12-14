<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\TechPlanner\Filament\Resources\ClientResource\Schemas\ClientForm;
use Modules\TechPlanner\Filament\Resources\ClientResource\Tables\ClientsTable;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * «Tutti tranne il #927» (story TechPlanner 0017): il cliente si esclude una volta, con un clic sulla riga
 * (`is_banned`), e il filtro «Escluso», spento di default, lo toglie dalla lista e quindi da «seleziona tutti».
 */

function tpBannedMigrate(string $file): void
{
    $migration = require dirname(__DIR__, 2).'/database/migrations/'.$file;
    if (! is_object($migration) || ! method_exists($migration, 'up')) {
        throw new RuntimeException("Migrazione non valida: {$file}");
    }
    $migration->up();
}

beforeEach(function (): void {
    $this->useIsolatedTechPlannerConnection();
    tpBannedMigrate('2024_12_26_000008_create_client_table.php');
});

test('the migration adds is_banned false for existing clients and can run twice', function (): void {
    DB::connection('tech_planner')->table('clients')->insert(['id' => 927, 'company_name' => 'Studio esistente']);

    tpBannedMigrate('2026_12_14_000002_add_is_banned_to_clients_table.php');
    tpBannedMigrate('2026_12_14_000002_add_is_banned_to_clients_table.php');

    expect(Schema::connection('tech_planner')->hasColumn('clients', 'is_banned'))->toBeTrue()
        ->and((bool) DB::connection('tech_planner')->table('clients')->where('id', 927)->value('is_banned'))->toBeFalse();
});

test('a client can be banned and readmitted, and is_banned is a boolean', function (): void {
    tpBannedMigrate('2026_12_14_000002_add_is_banned_to_clients_table.php');
    $client = Client::query()->create(['company_name' => 'Studio']);

    expect($client->fresh()?->is_banned)->toBeFalse();
    $client->update(['is_banned' => true]);
    expect($client->fresh()?->is_banned)->toBeTrue();
});

test('the clients list hides banned clients by default, so select all skips them', function (): void {
    tpBannedMigrate('2026_12_14_000002_add_is_banned_to_clients_table.php');
    $kept = Client::query()->create(['company_name' => 'Resta']);
    $banned = Client::query()->create(['company_name' => 'Escluso', 'is_banned' => true]);

    $filter = (new ClientsTable())->getTableFilters()['is_banned'] ?? null;
    expect($filter)->toBeInstanceOf(TernaryFilter::class);
    assert($filter instanceof TernaryFilter);
    expect($filter->getDefaultState())->not->toBeNull()->toBeFalsy();

    $query = Client::query();
    $filter->apply($query, ['value' => false]);
    expect($query->pluck('id')->all())->toBe([$kept->getKey()]);

    $query = Client::query();
    $filter->apply($query, ['value' => true]);
    expect($query->pluck('id')->all())->toBe([$banned->getKey()]);
});

test('each row has a one-click ban toggle and the form edits the flag', function (): void {
    expect((new ClientsTable())->getTableActions()['toggleBanned'] ?? null)->toBeInstanceOf(Action::class)
        ->and(app(ClientForm::class)->getFormSchema()['is_banned'] ?? null)->toBeInstanceOf(Toggle::class);
});
