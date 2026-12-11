<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\TechPlanner\Models\MedicalDirector;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Riconcilia gli ambienti dove `medical_directors` esiste gia' senza tutte le colonne del modello.
 *
 * `2026_11_05_220020_create_medical_directors_table` crea `fiscal_code` e `notes` solo quando la tabella non c'e',
 * e `license_expiry` la aggiunge soltanto nel ramo di aggiornamento: una tabella precedente restava senza, e il
 * form, la scheda e il modello (`$fillable`) andavano in errore SQL. La migrazione e' solo additiva: tutte le
 * colonne sono facoltative, non elimina nulla e non modifica dati esistenti.
 */
return new class() extends XotBaseMigration
{
    protected ?string $model_class = MedicalDirector::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('fiscal_code')) {
                $table->string('fiscal_code')->nullable()->index();
            }

            if (! $this->hasColumn('license_expiry')) {
                $table->date('license_expiry')->nullable();
            }

            if (! $this->hasColumn('notes')) {
                $table->text('notes')->nullable();
            }

            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }
};
