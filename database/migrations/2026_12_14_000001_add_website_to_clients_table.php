<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\TechPlanner\Models\Client;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Sito internet dello studio, trovato con le email dal web (story TechPlanner 0016): prima finiva solo nel jsonl di lavoro.
 * Solo additiva: colonna nullable, nessun dato esistente toccato.
 */
return new class() extends XotBaseMigration
{
    protected ?string $model_class = Client::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('website')) {
                $table->string('website', 255)->nullable()->after('email');
            }
        });
    }
};
