<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\TechPlanner\Models\MedicalDirector;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Stessa famiglia di `DeviceVerificationsLegacyTableTest`: `medical_directors` esiste gia' in un ambiente senza
 * `fiscal_code`, `license_expiry` e `notes`, e `tableCreate()` non tocca una tabella esistente. Il form, la scheda e il
 * modello li usano: salvare un direttore sanitario dal pannello andava in errore SQL. Le colonne mancanti si aggiungono
 * con una migrazione nuova, sempre nullable e senza togliere nulla (dati sacri).
 */

/** Nell'ordine in cui girano: la prima salta la tabella esistente, la seconda aggiunge le colonne. */
const MEDICAL_DIRECTORS_MIGRATIONS = [
    '2026_11_05_220020_create_medical_directors_table.php',
    '2026_12_10_000002_align_medical_directors_schema.php',
];

/** Colonne che il modello `MedicalDirector`, il form e la scheda danno per scontate. */
const MEDICAL_DIRECTORS_EXPECTED_COLUMNS = ['fiscal_code', 'license_expiry', 'notes'];

function tpRunMedicalDirectorsMigrations(): void
{
    foreach (MEDICAL_DIRECTORS_MIGRATIONS as $file) {
        $loaded = require dirname(__DIR__, 2).'/database/migrations/'.$file;
        if (! is_object($loaded) || ! method_exists($loaded, 'up')) {
            throw new RuntimeException('Migrazione non valida: '.$file);
        }
        $loaded->up();
    }
}

beforeEach(function (): void {
    $this->useIsolatedTechPlannerConnection();

    // La forma reale dell'ambiente di sviluppo: tutto quello che c'e' tranne le tre colonne.
    Schema::connection('tech_planner')->create('medical_directors', function (Blueprint $table): void {
        $table->bigIncrements('id');
        $table->string('name')->nullable();
        $table->string('license_number')->nullable();
        $table->string('specialization')->nullable();
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->unsignedBigInteger('client_id')->nullable();
        $table->string('last_name')->nullable();
        $table->string('first_name')->nullable();
        $table->string('residence')->nullable();
        $table->string('address')->nullable();
        $table->string('street_number')->nullable();
        $table->string('province')->nullable();
        $table->string('birth_place')->nullable();
        $table->date('birth_date')->nullable();
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->timestamps();
        $table->char('created_by', 36)->nullable();
        $table->char('updated_by', 36)->nullable();
        $table->softDeletes();
        $table->char('deleted_by', 36)->nullable();
    });

    DB::connection('tech_planner')->table('medical_directors')->insert(['name' => 'Rossi', 'client_id' => 1]);
});

test('the migration adds the missing columns to a table that already exists', function (): void {
    tpRunMedicalDirectorsMigrations();

    foreach (MEDICAL_DIRECTORS_EXPECTED_COLUMNS as $column) {
        expect(Schema::connection('tech_planner')->hasColumn('medical_directors', $column))
            ->toBeTrue("colonna «{$column}» assente dopo la migrazione");
    }
})->group('TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-1');

test('the migration never removes a column or a row of the existing table', function (): void {
    tpRunMedicalDirectorsMigrations();

    $row = DB::connection('tech_planner')->table('medical_directors')->first();

    expect(Schema::connection('tech_planner')->hasColumn('medical_directors', 'license_number'))->toBeTrue()
        ->and(DB::connection('tech_planner')->table('medical_directors')->count())->toBe(1)
        ->and($row?->name)->toBe('Rossi')
        ->and($row?->fiscal_code)->toBeNull();
})->group('TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-2');

test('the migration can run twice on the same table', function (): void {
    tpRunMedicalDirectorsMigrations();
    tpRunMedicalDirectorsMigrations();

    expect(Schema::connection('tech_planner')->hasColumn('medical_directors', 'license_expiry'))->toBeTrue();
})->group('TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-3');

test('a medical director can be saved with every field of the form', function (): void {
    tpRunMedicalDirectorsMigrations();

    $director = MedicalDirector::query()->create([
        'client_id' => 1,
        'name' => 'Bianchi',
        'fiscal_code' => 'BNCMRA80A01H501Z',
        'license_number' => 'OMCEO-1',
        'specialization' => 'Radiologia',
        'license_expiry' => '2027-06-30',
        'notes' => 'Direttore sanitario',
    ]);

    expect($director->fresh()?->getAttribute('notes'))->toBe('Direttore sanitario');
})->group('TECHPLANNER-MEDICAL-DIRECTORS-LEGACY-INV-4');
