<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Filament\Resources\ControlResource\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Modules\TechPlanner\Enums\ControlTypeEnum;
use Modules\TechPlanner\Models\Appointment;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\Device;
use Modules\TechPlanner\Models\Worker;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * Form controllo tecnico (device / tipo / checklist).
 *
 * @see docs/audits/ui-ux-audit.md Sezioni form, sezioni riusabili, policy etichette
 * @see lang/it/control_form.php Chiavi etichette (no stringhe hardcoded nel form)
 */
class ControlForm extends XotBaseResourceForm
{
    /**
     * @return array<string, Component>
     */
    public function getFormSchema(): array
    {
        return [
            'client_id' => Select::make('client_id')
                ->relationship('client', 'company_name')
                ->getOptionLabelFromRecordUsing(
                    static fn (Client $client): string => $client->company_name
                        ?: ($client->name ?: 'Client'),
                )
                ->searchable()
                ->preload()
                ->required(),
            'device_id' => Select::make('device_id')
                ->relationship('device', 'name')
                ->getOptionLabelFromRecordUsing(
                    static fn (Device $device): string => $device->name
                        ?: ($device->serial_number ?: 'Device'),
                )
                ->searchable(),
            'worker_id' => Select::make('worker_id')
                ->relationship('worker', 'first_name')
                ->getOptionLabelFromRecordUsing(
                    static fn (Worker $worker): string => $worker->full_name
                        ?: 'Worker',
                )
                ->searchable(),
            'appointment_id' => Select::make('appointment_id')
                ->relationship('appointment', 'date')
                ->getOptionLabelFromRecordUsing(
                    static fn (Appointment $appointment): string => $appointment->date?->format('d/m/Y H:i')
                        ?: 'Appointment #'.SafeStringCastAction::cast($appointment->getKey()),
                )
                ->searchable(),
            'control_type' => Select::make('control_type')
                ->options(ControlTypeEnum::class)
                ->required()
                ->disabledOn('edit'),
            'control_date' => DatePicker::make('control_date'),
            'next_control_date' => DatePicker::make('next_control_date'),
            'status' => TextInput::make('status')->maxLength(100),
            'result' => TextInput::make('result')->maxLength(100),
            'notes' => Textarea::make('notes')->maxLength(65535)->columnSpanFull(),
            'checklist' => Repeater::make('checklist')
                ->statePath('metadata.checklist')
                ->schema([
                    TextInput::make('item')
                        ->required()
                        ->columnSpan(2),
                    Select::make('result')
                        ->options([
                            'ok' => __('techplanner::control_form.checklist.result_ok'),
                            'ko' => __('techplanner::control_form.checklist.result_ko'),
                            'na' => __('techplanner::control_form.checklist.result_na'),
                        ]),
                    TextInput::make('note')->maxLength(255),
                ])
                ->columns(4)
                ->defaultItems(0)
                ->addActionLabel(__('techplanner::control_form.checklist.add_action'))
                ->columnSpanFull()
                ->helperText(__('techplanner::control_form.checklist.helper')),
        ];
    }
}
