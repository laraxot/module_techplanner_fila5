<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\TechPlanner\Models\Device;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Un ambiente puo' avere `device_verifications` nella forma vecchia (`device_id`, `verification_date`, `status`):
 * `tableCreate()` non tocca una tabella esistente, quindi la migrazione che la descrive per intero non portava
 * `next_verification_date`, `result`, `verification_type`, `exposure_parameters`, `notes`. La dashboard
 * (`DueDevicesWidget`) andava in 500: «Unknown column 'device_verifications.next_verification_date'».
 * Le colonne mancanti si aggiungono in `tableUpdate()`, sempre nullable e mai togliendo nulla (dati sacri).
 */

/** Nell'ordine in cui girano: la prima salta la tabella esistente, la seconda aggiunge le colonne. */
const DEVICE_VERIFICATIONS_MIGRATIONS = [
    '2026_11_05_220010_create_device_verifications_table.php',
    '2026_12_10_000001_align_device_verifications_schema.php',
];

/** Colonne che il modello `DeviceVerification` e il widget danno per scontate. */
const DEVICE_VERIFICATIONS_EXPECTED_COLUMNS = [
    'next_verification_date',
    'result',
    'exposure_parameters',
    'verification_type',
    'notes',
];

function tpRunMigrationFiles(string ...$files): void
{
    foreach ($files as $file) {
        $loaded = require dirname(__DIR__, 2).'/database/migrations/'.$file;
        if (! is_object($loaded) || ! method_exists($loaded, 'up')) {
            throw new RuntimeException('Migrazione non valida: '.$file);
        }
        $loaded->up();
    }
}

function tpRunDeviceVerificationsMigration(): void
{
    tpRunMigrationFiles(...DEVICE_VERIFICATIONS_MIGRATIONS);
}

beforeEach(function (): void {
    $this->useIsolatedTechPlannerConnection();

    tpRunMigrationFiles('2019_12_12_000012_create_machines_table.php');

    $schema = Schema::connection('tech_planner');
    $schema->create('device_verifications', function (Blueprint $table): void {
        $table->bigIncrements('id');
        $table->unsignedBigInteger('device_id');
        $table->date('verification_date')->nullable();
        $table->string('status')->nullable();
        $table->timestamps();
        $table->char('created_by', 36)->nullable();
        $table->char('updated_by', 36)->nullable();
        $table->softDeletes();
        $table->char('deleted_by', 36)->nullable();
    });

    DB::connection('tech_planner')->table('device_verifications')->insert([
        'device_id' => 1,
        'verification_date' => '2026-01-10',
        'status' => 'legacy',
    ]);
});

test('the migration adds the missing columns to a table that already exists', function (): void {
    tpRunDeviceVerificationsMigration();

    foreach (DEVICE_VERIFICATIONS_EXPECTED_COLUMNS as $column) {
        expect(Schema::connection('tech_planner')->hasColumn('device_verifications', $column))
            ->toBeTrue("colonna «{$column}» assente dopo la migrazione");
    }
})->group('TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-1');

test('the migration never removes a column or a row of the existing table', function (): void {
    tpRunDeviceVerificationsMigration();

    $schema = Schema::connection('tech_planner');
    $row = DB::connection('tech_planner')->table('device_verifications')->first();

    expect($schema->hasColumn('device_verifications', 'status'))->toBeTrue()
        ->and(DB::connection('tech_planner')->table('device_verifications')->count())->toBe(1)
        ->and($row?->status)->toBe('legacy')
        ->and($row?->next_verification_date)->toBeNull();
})->group('TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-2');

test('the migration can run twice on the same table', function (): void {
    tpRunDeviceVerificationsMigration();
    tpRunDeviceVerificationsMigration();

    expect(Schema::connection('tech_planner')->hasColumn('device_verifications', 'next_verification_date'))->toBeTrue();
})->group('TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-3');

test('the due devices query of the dashboard runs on the migrated legacy table', function (): void {
    tpRunDeviceVerificationsMigration();

    $due = Device::query()
        ->withNextVerificationDate()
        ->verificationDueBy(today()->addDays(30))
        ->orderBy('next_verification_date')
        ->get();

    expect($due)->toHaveCount(0);
})->group('TECHPLANNER-DEVICE-VERIFICATIONS-LEGACY-INV-4');
