<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Filament\Resources\MedicalDirectorResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Modules\TechPlanner\Filament\Resources\Tables\TechPlannerBaseTable;
use Modules\TechPlanner\Models\MedicalDirector;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Override;

class MedicalDirectorsTable extends TechPlannerBaseTable
{
    /**
     * @return array<int|string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            // Telefono: card con una riga per colonna; id e date di sistema nascosti di default.
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
            'name' => TextColumn::make('name')->sortable()->searchable(),
            'email' => TextColumn::make('email')->sortable()->searchable(),
            'phone' => TextColumn::make('phone')->sortable()->searchable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Filtro per data di creazione: era nella pagina List, dove `XotBaseListRecords::getTableFilters()`
     * (final) lo ignorava; vive nella Table, come da disegno della base.
     *
     * @return array<int|string, mixed>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            ...parent::getTableFilters(),
            'created_at' => SelectFilter::make('created_at')->options(
                function () {
                    $dates = MedicalDirector::selectRaw('DATE(created_at) as date')
                        ->distinct()
                        ->pluck('date', 'date');

                    if (is_object($dates) && method_exists($dates, 'toArray')) {
                        return $dates->toArray();
                    }

                    return [];
                },
            ),
        ];
    }
}
