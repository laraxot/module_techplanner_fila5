<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\TechPlanner\Models\Client;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Codice destinatario SDI della fattura elettronica, dall'export del gestionale di fatturazione (story TechPlanner 0015).
 * Solo additiva: colonna nullable, nessun dato esistente toccato.
 */
return new class() extends XotBaseMigration
{
    protected ?string $model_class = Client::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('sdi_code')) {
                $table->string('sdi_code', 7)->nullable()->after('pec');
            }
        });
    }
};
