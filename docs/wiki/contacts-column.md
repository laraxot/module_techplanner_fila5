---
title: "Topic contacts-column"
type: digest
status: active
qmd: "digest ceiling 100 contacts-column"
---

# Topic contacts-column

Sintesi automatica di 3 documenti (chiave `contacts-column`).

## Correzione Errore ViewColumn - TechPlanner

_Fonte: `filament/contacts-column-error-fix.md`_

# Correzione Errore ViewColumn - TechPlanner

## 🚨 ERRORE RISOLTO

**Data**: 2025-01-06
**Errore**: `Undefined property: Closure::$phone`
**File**: `laravel/Modules/TechPlanner/resources/views/filament/tables/columns/contacts.blade.php:13`
**Stato**: ✅ **RISOLTO**

## 🔍 ANALISI DEL PROBLEMA

### Causa Root
- ViewColumn di default passa una Closure alla view invece del record Client
- La view cercava di accedere a `$record->phone` ma `$record` era una Closure
- Manca `getStateUsing()` per passare i dati corretti

### Implementazione Errata
```php
// ❌ ERRATO - ViewColumn senza getStateUsing()
'contacts' => ViewColumn::make('contacts')
    ->view('techplanner::filament.tables.columns.contacts')
```

## ✅ SOLUZIONE IMPLEMENTATA

### Approccio Scelto: TextColumn con HTML
```php
'contacts' => TextColumn::make('contacts')
    ->label('Contatti')
    ->formatStateUsing(function ($record) {

## Implementazione Colonna Contatti Completata - TechPlanner

_Fonte: `filament/contacts-column-implementation-complete.md`_

# Implementazione Colonna Contatti Completata - TechPlanner

## ✅ IMPLEMENTAZIONE COMPLETATA

**Data**: 2025-01-06
**File**: `laravel/Modules/TechPlanner/app/Filament/Resources/ClientResource/Pages/ListClients.php`
**Stato**: ✅ **COMPLETATA**

## 📋 Riepilogo Implementazione

### 1. **Colonna Contatti Unificata**
```php
'contacts' => TextColumn::make('contacts')
    ->label('Contatti')
    ->formatStateUsing(function ($record) {
        return $this->formatContacts($record);
    })
    ->html()
    ->wrap()
    ->searchable(['phone', 'email', 'pec', 'whatsapp', 'mobile', 'fax'])
    ->sortable(false),
```

### 2. **Metodo Helper Implementato**
```php
/**
 * Formatta i contatti del cliente con icone appropriate.
 *
 * @param \Modules\TechPlanner\Models\Client $record
 * @return string

## Implementazione Colonna Contatti - TechPlanner

_Fonte: `filament/contacts-column-implementation.md`_

# Implementazione Colonna Contatti - TechPlanner

## 📋 Analisi del Requisito

**Richiesta**: Aggiungere una colonna "contatti" in `ListClients.php` che mostri:
- Telefono (icona telefono)
- Email (icona email)
- PEC (icona PEC)
- WhatsApp (icona WhatsApp)

## 🔍 Analisi del Modello Client

### Campi Disponibili per i Contatti
```php
// Dal modello Client.php
'phone',      // Telefono fisso
'fax',        // Fax
'mobile',     // Cellulare
'email',      // Email
'pec',        // PEC
'whatsapp',   // WhatsApp
```

### Struttura Attuale della Tabella
```php
// Colonne esistenti in ListClients.php
'phone' => TextColumn::make('phone')
    ->searchable()
    ->sortable(),
