<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\TechPlanner\Models\DeviceVerification;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Riconcilia gli ambienti installati prima della migrazione delle verifiche.
 *
 * La tabella legacy contiene `status` e `verification_date`; il modello attuale
 * usa anche la prossima data, l'esito, il tipo, i parametri e le note. La
 * migrazione e' solo additiva: non elimina `status` e non modifica dati storici.
 */
return new class() extends XotBaseMigration
{
    protected ?string $model_class = DeviceVerification::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('next_verification_date')) {
                $table->date('next_verification_date')->nullable()->index();
            }

            if (! $this->hasColumn('result')) {
                $table->string('result')->nullable()->index();
            }

            if (! $this->hasColumn('exposure_parameters')) {
                $table->string('exposure_parameters')->nullable();
            }

            if (! $this->hasColumn('verification_type')) {
                $table->string('verification_type')->nullable()->index();
            }

            if (! $this->hasColumn('notes')) {
                $table->text('notes')->nullable();
            }

            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        }, (new DeviceVerification())->getTable());
    }
};
