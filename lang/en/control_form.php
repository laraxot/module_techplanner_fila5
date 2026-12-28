<?php

declare(strict_types=1);

return [
    'fields' => [
        'client_id' => ['label' => 'Client', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'device_id' => ['label' => 'Device', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'worker_id' => ['label' => 'Technician', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'appointment_id' => ['label' => 'Appointment', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'control_type' => ['label' => 'Control type', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'control_date' => ['label' => 'Control date', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'next_control_date' => ['label' => 'Next control', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'status' => ['label' => 'Status', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'result' => ['label' => 'Result', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'notes' => ['label' => 'Notes', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'checklist' => ['label' => 'Checklist', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'item' => ['label' => 'Checklist item', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
        'note' => ['label' => 'Note', 'placeholder' => '', 'helper_text' => '', 'description' => ''],
    ],
    'checklist' => [
        'result_ok' => 'OK',
        'result_ko' => 'KO',
        'result_na' => 'N/A',
        'add_action' => 'Add checklist item',
        'helper' => 'Control checklist (e.g. VSE/IEC 60601, radiological quality, sanitary authorization).',
    ],
];
