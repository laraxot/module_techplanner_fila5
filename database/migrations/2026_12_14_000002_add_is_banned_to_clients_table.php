<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\TechPlanner\Models\Client;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Cliente escluso (story TechPlanner 0017): non compare nella lista di default, quindi nemmeno in «seleziona tutti».
 * Solo additiva: booleano false, nessun cliente esistente cambia.
 */
return new class() extends XotBaseMigration
{
    protected ?string $model_class = Client::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('is_banned')) {
                $table->boolean('is_banned')->default(false)->after('business_closed');
            }
        });
    }
};
