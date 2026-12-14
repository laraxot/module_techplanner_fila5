<?php

declare(strict_types=1);

return [
    'sections' => [
        'company' => [
            'label' => 'Dati azienda',
            'heading' => 'Dati azienda',
        ],
        'address' => [
            'label' => 'Indirizzo',
            'heading' => 'Indirizzo',
        ],
        'contacts' => [
            'label' => 'Contatti',
            'heading' => 'Contatti',
        ],
        'coordinates' => [
            'label' => 'coordinates',
            'heading' => 'coordinates',
        ],
        'empty' => [
            'heading' => '',
            'label' => '',
        ],
    ],
    'fields' => [
        'competent_health_unit' => [
            'label' => 'ASL/ULSS competente',
            'placeholder' => '',
            'helper_text' => '',
            'description' => 'competent_health_unit',
        ],
        'notes' => [
            'label' => 'Note',
            'placeholder' => '',
            'helper_text' => '',
            'description' => 'notes',
        ],
        'website' => [
            'label' => 'Sito internet',
            'placeholder' => 'https://',
        ],
        'is_banned' => [
            'label' => 'Escluso',
            'helper_text' => 'Fuori dalla lista dei clienti e da «seleziona tutti». Lo rivedi col filtro «Escluso».',
        ],
        'is_banned' => [
            'label' => 'is_banned',
        ],
    ],
];
