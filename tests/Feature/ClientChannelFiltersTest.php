<?php

declare(strict_types=1);

use Modules\Notify\Filament\Tables\Filters\ChannelRecipientFilter;
use Modules\TechPlanner\Filament\Resources\ClientResource\Tables\ClientsTable;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Filtri «Con email / Con SMS / Con WhatsApp» (story TechPlanner 0019): mostrano i clienti che il canale raggiunge
 * davvero, con la stessa regola dell'invio (ChannelEnum::getRecipient), non «campo non vuoto».
 */

function tpChannelMigrate(string $file): void
{
    $migration = require dirname(__DIR__, 2).'/database/migrations/'.$file;
    if (! is_object($migration) || ! method_exists($migration, 'up')) {
        throw new RuntimeException("Migrazione non valida: {$file}");
    }
    $migration->up();
}

beforeEach(function (): void {
    $this->useIsolatedTechPlannerConnection();
    tpChannelMigrate('2024_12_26_000008_create_client_table.php');
});

test('the clients list has one reachability filter per notification channel', function (): void {
    $filters = (new ClientsTable())->getTableFilters();

    foreach (['has_email', 'has_sms', 'has_whatsapp'] as $name) {
        expect($filters[$name] ?? null)->toBeInstanceOf(ChannelRecipientFilter::class);
    }
});

test('has_email keeps the clients that would really get the email', function (): void {
    $valid = Client::query()->create(['company_name' => 'Valida', 'email' => 'studio@example.test']);
    $two = Client::query()->create(['company_name' => 'Due', 'email' => 'a@example.test b@example.test']);
    $broken = Client::query()->create(['company_name' => 'Rotta', 'email' => 'studio.example.test']);
    $none = Client::query()->create(['company_name' => 'Senza']);

    $filter = (new ClientsTable())->getTableFilters()['has_email'];
    assert($filter instanceof ChannelRecipientFilter);

    $with = Client::query();
    $filter->apply($with, ['value' => true]);
    $without = Client::query();
    $filter->apply($without, ['value' => false]);

    expect($with->orderBy('id')->pluck('id')->all())->toBe([$valid->getKey(), $two->getKey()])
        ->and($without->orderBy('id')->pluck('id')->all())->toBe([$broken->getKey(), $none->getKey()]);
});
