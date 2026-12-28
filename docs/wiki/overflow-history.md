# Overflow history e alias rimossi — TechPlanner

Pagina canonica consolidata (storico overflow e alias rimossi).


---

## Consolidato da `docs/digests/aliases-removed.md`

---
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
---

# Alias/superseded rimossi

Rimossi 1 stub alias/superseded:

- `stories/legal-texts-banner-and-login-identity.story.md`


---

## Consolidato da `docs/digests/overflow-history.md`

---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 39 file oltre target 100.

### `address-contact-columns-implementation-complete.md` — AddressColumn and ContactColumn Implementation Complete

# AddressColumn and ContactColumn Implementation Complete

**Date**: 2025-12-12  
**Module**: TechPlanner  
**Status**: ✅ **COMPLETED**

## Summary

Successfully implemented AddressColumn and ContactColumn traits in the TechPlanner module, providing centralized, reusable helpers for address and contact column management following DRY + KISS principles.

## Implementation Details

### 1. AddressColumn Trait

**File**: `Modules/TechPlanner/app/Traits/AddressColumn.php`

#### Key Methods
```php
AddressColumn::add($table, $migration);              // Standard address fields
AddressColumn::addWithLegacy($table, $migration);     // + Legacy compatibility

### `address-contact-columns-plan.md` — AddressColumn and ContactColumn Implementation Plan

# AddressColumn and ContactColumn Implementation Plan

**Date**: 2025-12-12  
**Module**: TechPlanner  
**Status**: 📋 **PLANNING**

## Overview

This document outlines the implementation of AddressColumn and ContactColumn as centralized helpers for the TechPlanner module, following the DRY + KISS principles and Laraxot migration philosophy.

## Current Implementation Analysis

### 1. Client Table (2024) - Modern Pattern
```php
// In CREATE block:
AddressItemEnum::columns($table, null, true);

// In UPDATE block:  
AddressItemEnum::columns($table, $this, true);
```

### `architecture/non-compliant-relationmanagers-audit.md` — Audit: RelationManager Non Conformi all'Architettura Laraxot

# Audit: RelationManager Non Conformi all'Architettura Laraxot

## Executive Summary

Nel modulo TechPlanner sono stati identificati **4 RelationManager** che **violano l'architettura Laraxot** estendendo direttamente le classi Filament invece di utilizzare `XotBaseRelationManager`.

**Impatto:**
- ❌ Perdita di funzionalità centralizzate (HasXotTable, validazione, caching)
- ❌ Manutenibilità ridotta (modifiche non propagate automaticamente)
- ❌ Inconsistenza con il resto del codebase (88% usa XotBase)
- ❌ Testing più difficile (mancanza di hook standardizzati)

## File Non Conformi

### 1. DeviceVerificationsRelationManager (Duplicato in 2 posizioni)

#### File #1
**Path:** `/laravel/Modules/TechPlanner/app/Filament/Resources/RelationManagers/DeviceVerificationsRelationManager.php`

```php

### `audits/code-quality-improvement-report.md` — Code Quality Improvement Report — TechPlanner


# Code Quality Improvement Report — TechPlanner

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 141 |
| File di test PHP | 3 |
| Rapporto test/file PHP | 2% |
| Candidati senza strict types | 141 |
| Marker TODO/FIXME/HACK/XXX | 1 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **alta** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

### `audits/quality-analysis-report.md` — 📊 Quality Analysis Report - Clean Code Fix

# 📊 Quality Analysis Report - Clean Code Fix

## 📋 Executive Summary

**Task**: Fix Clean Code violation in `ListClients.php` - remove inline geocoding logic and use reusable Geo module actions
**Status**: ✅ **COMPLETED SUCCESSFULLY**
**Date**: December 2025
**Architectural Compliance**: Separation of Concerns ✅

## 🔍 Analysis Results

### **PHPStan Analysis** ✅ **PASSED**
```
[OK] No errors
```

**Before Fix**: 3 errors
1. Return type mismatch in `getTableBulkActions()`
2. Undefined static method `UpdateClientCoordinatesBulkAction::make()`
3. Parameter type mismatch in `UpdateCoordinatesAction::execute()`

### `audits/seo-head-deep-verification.md` — SEO Head Deep Verification — Sottana Service


# SEO Head Deep Verification — Sottana Service

**Owner:** Techplanner Module
**Date:** 2026-11-01
**Status:** Consolidated from bashscripts audit units

## Purpose

Verify the `<head>` section of the Sottana Service theme for SEO correctness, accessibility, and technical health. This audit consolidates findings previously scattered across bashscripts audit units into a single project-specific artifact under `laravel/Modules/TechPlanner/docs/audits/`.

## Source Material

This document consolidates findings from the following bashscripts audit units (shared, read-only references):

- `bashscripts/ai/wiki/audits/units/theme-two-audit.md` — Theme Two served at `http://192.168.1.40:8000`
- `bashscripts/ai/wiki/audits/units/i18n-blade-theme-two-chrome.md` — CMS title "Consulenza Sicurezza Stu

### `audits/techplanner-documentation-audit.md` — TechPlanner documentation integrity audit


# TechPlanner documentation integrity audit

## Scope and evidence

This review compares the TechPlanner BMAD stories, blueprint, module wiki and
root BMAD output with the current source contracts. Evidence checked:

- `app/Models/Control.php`, its Parental children and `ControlTypeEnum`;
- `database/migrations/*create_controls_table.php`;
- `app/Models/Client.php` and the client list/table query integration;
- the TechPlanner stories for controls, expiry and client distance;
- the root `docs/wiki` index and the Sixteen/Two theme documentation (read-only).

Only documentation under the approved paths was eligible for change.

## Findings resolved

| Finding | Resolution |
| --- | --- |

### `competitive-analysis-field-controls.md` — Competitive analysis


# Competitive analysis

## Scope

The relevant competitors are not only dental or veterinary practice-management
systems. The technician's job combines field-service dispatch, customer asset
history and inspection readiness.

## Findings

| Competitor/category | Strength to learn from | Weakness/opportunity for TechPlanner |
|---|---|---|
| Jobber | simple customer workflow and route optimisation | generic home-service model; does not centre regulated equipment checks |
| Housecall Pro | live map, route view, scheduling and customer communication | broad service-business focus; compliance history is not the core record |
| SAP/Dynamics/Salesforce Field Service | mature map filters, asset history, last-service data and history | enterprise complexity and heavier implementation burden |
| D

### `concepts/filosofia-modulo-techplanner.md` — Analisi Approfondita del Modulo TechPlanner

# Analisi Approfondita del Modulo TechPlanner

> **Scopo**: Documentare la filosofia, logica, business logic e architettura del modulo TechPlanner  
> **Status**: ✅ Documentazione completa e aggiornata

**Indice**:
1. [LOGICA - Come funziona il sistema](#1-logica---come-funziona-il-sistema)
2. [FILOSOFIA - Principi di Domain-Driven Design](#2-filosofia---principi-di-domain-driven-design)
3. [BUSINESS LOGIC - Entità Principali](#3-business-logic---entità-principali)
4. [POLITICA - Regole Business e Validazioni](#4-politica---regole-business-e-validazioni)
5. [RELIGIONE - Dogmi del Dominio Tecnico](#5-religione---dogmi-del-dominio-tecnico)
6. [SCOPO - Obiettivo Business del Modulo](#6-scopo---obiettivo-business-del-modulo)
7. [ZEN - L'Essenza del Business Domain](#7-zen---lessenza-del-busine

### `concepts/philosophy-complete.md` — TechPlanner - Filosofia Completa: Logica, Religione, Politica, Zen

# TechPlanner - Filosofia Completa: Logica, Religione, Politica, Zen

**Data Creazione**: 2025-12-23  
**Status**: Documentazione Filosofica Completa  
**Versione**: 1.0.0

## 📋 Indice Filosofico

1. [Logica (Logic)](#logica-logic)
2. [Religione (Religion)](#religione-religion)
3. [Politica (Politics)](#politica-politics)
4. [Zen (Zen)](#zen-zen)
5. [Manifestazioni Pratiche](#manifestazioni-pratiche)

---

## 🧠 Logica (Logic)

### Principio Fondamentale


### `concepts/vision-and-philosophy.md` — TechPlanner Module: Complete Philosophy & Vision

# TechPlanner Module: Complete Philosophy & Vision

**Latest Update**: 2026-09-06  
**Status**: Comprehensive Visionary Analysis  
**Version**: 2.0.0 (Synthesized from 2 prior philosophy documents)

---

## Preface: What This Document Is

This document supersedes and synthesizes the prior `filosofia_modulo_techplanner.md` and `philosophy-complete.md`. It preserves what worked, deepens what was shallow, and adds missing sections. This is a visionary, honest take on what TechPlanner is, why it matters, and how it should evolve.

---

## RELIGIONE: Core Domain Dogmas

### The Sacred Truths

**1. Client is the Universe's Center**
Everything orbits Client. Not as an afterthought, but as the gravitational source. Every relationship, every workflow, every data point traces back to a client. This 

### `concepts/xotbase-never-extend-filament.md` — Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`


# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/TechPlanner` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.

### `filament/addresssection-implementation.md` — AddressSection Implementation in ClientResource

# AddressSection Implementation in ClientResource

**Data**: 2025-12-12  
**Modulo**: TechPlanner  
**Status**: ✅ **COMPLETATO**

## Overview

AddressSection è già implementato nel ClientResource seguendo la filosofia di riutilizzo dei componenti Geo.

## Analisi Preliminare

### Stato Attuale
```php
// In ClientResource::form() - GIÀ IMPLEMENTATO
'address' => AddressSection::make('address'),
```

### Vantaggi Ottenuti
1. **Nessuna duplicazione codice** - Usa AddressSection da Geo

### `filament/client-controls-blueprint.md` — Filament Blueprint


# Filament Blueprint

## Surface

`ClientResource` remains an XotBase resource. Table configuration belongs in
`ClientResource/Tables/ClientsTable.php`; page-level query and widgets belong in
`Pages/ListClients.php`.

## Table contract

| Concern | Component | Rule |
|---|---|---|
| Latest RX | `TextColumn` | correlated max date, sortable, `—` when absent |
| Latest intraoral | `TextColumn` | separate detail column, hidden-toggle friendly |
| Latest electromedical | `TextColumn` | correlated max date, sortable |
| Latest authorization | `TextColumn` | correlated max date, sortable |
| Presence filters | `TernaryFilter` | relationship query, not SQL alias query |
| Distance | `TextColumn` | `5rem`, no wrap, km or `—` |
| Map | header widget | progressive enhancement; table remains complete

### `filament/companysection-implementation-complete.md` — CompanySection Implementation Complete

# CompanySection Implementation Complete

**Date**: 2025-12-12  
**Module**: TechPlanner  
**Status**: ✅ **COMPLETED**

## Summary

Successfully created and implemented CompanyItemEnum following the established patterns, and refactored CompanySection to use enum-driven architecture for consistency with AddressSection and ContactSection.

## Implementation Details

### 1. CompanyItemEnum Created

**File**: `Modules/TechPlanner/app/Enums/CompanyItemEnum.php`

#### Features Implemented
- **Complete enum definition** with all company fields
- **Form schema generation** with proper field types
- **Migration helper methods** for database consistency

### `filament/components/xotbasesection-errors.md` — XotBaseSection Common Errors and Solutions

# XotBaseSection Common Errors and Solutions

## Error: BadMethodCallException - disableLiveUpdates does not exist

### Problem
```
BadMethodCallException - Internal Server Error
Method Modules\TechPlanner\Filament\Forms\Components\CompanySection::disableLiveUpdates does not exist.
```

### Root Cause
The `disableLiveUpdates()` method doesn't exist in Filament v4 Section components. This method was either:
1. Removed in Filament v4
2. Never existed in the base Section class
3. Only available in specific Filament components

### Solution
**Remove the `disableLiveUpdates` property or method call from custom Section components.**

#### Before (❌ WRONG):

### `filament/config-icon-key-analysis.md` — Analisi e Risoluzione: Chiave "icon" Mancante in config.php

# Analisi e Risoluzione: Chiave "icon" Mancante in config.php

**Data**: 2025-01-27  
**Modulo**: TechPlanner  
**Problema**: Manca la chiave `icon` nel file `config/config.php`  
**Status**: ✅ RISOLTO

---

## 🔍 Analisi del Problema

### Contesto
Il file `config/config.php` del modulo TechPlanner non contiene la chiave `icon`, che è utilizzata dal sistema di navigazione Filament per visualizzare l'icona del modulo nel pannello admin.

### Pattern Identificato

Analizzando i file di configurazione di altri moduli, emergono due pattern principali:

#### Pattern 1: Icone Heroicon Dirette
```php

### `filament/relation-managers-setup.md` — Setup Relation Managers per TechPlanner

# Setup Relation Managers per TechPlanner

## Problema Risolto

L'errore `BadMethodCallException: Call to undefined method legalRepresentatives()` è stato risolto aggiungendo la relazione mancante nel modello `Client`.

## Relazioni Implementate

### Client Model
```php
/**
 * Get the legal representatives for the client.
 */
public function legalRepresentatives(): HasMany
{
    return $this->hasMany(\Modules\TechPlanner\Models\LegalRepresentative::class);
}
```

### LegalRepresentative Model

### `filament-resources/appointment-resource.md` — AppointmentResource - TechPlanner

# AppointmentResource - TechPlanner

## 📋 Overview

**Resource**: `Modules\TechPlanner\Filament\Resources\AppointmentResource`
**Model**: `Modules\TechPlanner\Models\Appointment`

## 🎯 Purpose

Manages appointments within the TechPlanner module, providing CRUD operations for scheduling and tracking client appointments.

## 🔧 Current Implementation

### Form Schema
```php
public static function getFormSchema(): array
{
    return [
        Forms\Components\Select::make('client_id')
            ->relationship('client', 'name')

### `legal-representatives-relationship-fix.md` — Fix: Legal Representatives Relationship Error

# Fix: Legal Representatives Relationship Error

## Problema
Errore `BadMethodCallException: Call to undefined method Modules\TechPlanner\Models\Client::legalRepresentatives()` quando si accede alla pagina di modifica di un cliente in Filament.

## Causa
Il `LegalRepresentativesRelationManager` di Filament tentava di chiamare il metodo `legalRepresentatives()` sul modello `Client`, ma questo metodo non era definito.

## Soluzione Implementata

### 1. Aggiunta relazione nel modello Client
Aggiunto il metodo `legalRepresentatives()` nel file `laravel/Modules/TechPlanner/app/Models/Client.php`:

```php
/**
 * Get the legal representatives for the client.
 */
public function legalRepresentatives(): HasMany
{
    return $this->hasMany(\Modules\TechPlanner\Models\LegalRepresentative::class);

### `memory-optimization-summary.md` — TechPlanner Module - Memory Optimization Summary

# TechPlanner Module - Memory Optimization Summary

## Problema Risolto
Il pannello admin di TechPlanner (`/techplanner/admin`) aveva elevato utilizzo di memoria causando rallentamenti e potenziali crash.

## Ottimizzazioni Implementate

### 1. AdminPanelProvider Ottimizzato
```php
// Modules/TechPlanner/app/Providers/Filament/AdminPanelProvider.php

/**
 * Risorse essenziali TechPlanner per ridurre memory usage
 */
protected function getEssentialResources(): array
{
    return [
        \Modules\TechPlanner\Filament\Resources\ClientResource::class,
        \Modules\TechPlanner\Filament\Resources\AppointmentResource::class,
        \Modules\TechPlanner\Filament\Resources\DeviceResource::class,

### `models/address-item-enum-integration.md` — AddressItemEnum e Modulo TechPlanner

# AddressItemEnum e Modulo TechPlanner

## Scopo

Questo documento descrive come il modulo TechPlanner utilizza la filosofia di `Modules\Geo\Enums\AddressItemEnum` per:

- **standardizzare** i campi di indirizzo nella tabella `clients`;
- **allineare** i nomi colonna al modello `Address` del modulo Geo;
- **preparare** una futura migrazione verso l'uso polimorfo di `HasAddress`.

## Mappatura concettuale (Client → AddressItemEnum)

La migration `2024_12_26_000007_create_client_table.php` ora utilizza **direttamente** i value di `AddressItemEnum` come nomi colonna per i campi di indirizzo. Non esistono più alias tipo `address` o `city`: il nome colonna è esattamente quello dell'enum.

- `route` → `AddressItemEnum::ROUTE`
- `street_number` → `AddressItemEnum::STREET_NUMBER`
- `locality` → `A

### `models/addressitemenum-migration-pattern.md` — AddressItemEnum Migration Pattern

# AddressItemEnum Migration Pattern

## Overview

`AddressItemEnum` fornisce un pattern centralizzato per la gestione dei campi contatto nelle migrazioni, seguendo la filosofia DRY + KISS e il pattern XotBaseMigration.

## Filosofia

### Logica
Definizione matematicamente precisa di tutti i campi indirizzo e contatto gestiti da AddressItemEnum:
- `phone` - Numero di telefono associato all'indirizzo
- `name` - Nome identificativo per l'indirizzo (e.g., "Casa", "Ufficio")
- `description` - Descrizione aggiuntiva o note sull'indirizzo
- `route` - Nome della via o strada (e.g., "Via Roma", "Piazza Duomo")
- `street_number` - Numero civico (e.g., "123", "1/A")
- `locality` - Città o località (e.g., "Milano")
- `administrative_area_level_3` - Comune
- `administrative_area_level_2` - Provincia
- 

### `models/company-enum-integration.md` — CompanyEnum Integration Guide

# CompanyEnum Integration Guide

## Overview

`CompanyItemEnum` centralizza tutti i campi aziendali del dominio TechPlanner, seguendo la filosofia Laraxot di Single Source of Truth per i dati business italiani.

## Struttura dell'Enum

### 1. Campi Aziendali Definiti

```php
enum CompanyItemEnum: string implements HasLabel, HasIcon, HasColor
{
    case BUSINESS_CLOSED = 'business_closed';    // Stato attività
    case ACTIVITY = 'activity';                  // Settore merceologico
    case COMPANY_NAME = 'company_name';          // Ragione sociale
    case TAX_CODE = 'tax_code';                  // Codice fiscale azienda
    case VAT_NUMBER = 'vat_number';              // Partita IVA
    case FISCAL_CODE = 'fiscal_code';            // Codice fiscale rappresentante
}

### `models/dynamic-fillable-enums.md` — Managing Dynamic Fillable Properties with Enums in Laraxot Models

# Managing Dynamic Fillable Properties with Enums in Laraxot Models

This document outlines a professional approach for handling model `$fillable` properties dynamically, especially when fields are derived from PHP Enums, ensuring adherence to Laraxot principles (DRY, KISS, SOLID) and promoting maintainability.

## 1. The Challenge: Static `$fillable` vs. Dynamic Enum Fields

Eloquent's `$fillable` property is typically a static array of column names. However, in a modular and enum-driven architecture like Laraxot, many model fields might correspond directly to enum cases (e.g., `AddressItemEnum` defining address parts, `ContactTypeEnum` defining contact fields, `CompanyItemEnum` defining company details).

Manually updating `$fillable` every time an enum changes or a new enum is introduce

### `models/enums-in-fillable-best-practices.md` — Professional Approach for Managing Enums in Model Fillable Fields

# Professional Approach for Managing Enums in Model Fillable Fields

## Current Situation Analysis

In `Client.php`, there's an inconsistent approach to handling enum fields in fillable:

### The Problem
1. **Static fillable array**: Contains hardcoded field names
2. **Dynamic getFillable() override**: Only adds AddressItemEnum fields
3. **Missing enums**: ContactTypeEnum and CompanyItemEnum fields are not included
4. **Inconsistent pattern**: Some fields are in static array, others added dynamically

### Current Implementation Issues
```php
// ❌ PROBLEMATIC APPROACH
protected $fillable = [
    'name',
    'vat_number',
    'fiscal_code',
    // Some hardcoded fields...

### `models/model-fillable-enum-pattern.md` — Model Fillable con Enum - Best Practices

# Model Fillable con Enum - Best Practices

## Problema Attuale

Nel modello `Client.php`, la gestione dei campi `fillable` presenta diverse problematiche:

1. **Approccio ibrido non coerente**: Alcuni campi sono definiti staticamente nell'array `$fillable`, altri vengono aggiunti dinamicamente tramite `getFillable()`
2. **Mancanza di ContactTypeEnum**: Nonostante il modello usi campi di contatto, non integra `ContactTypeEnum`
3. **Duplicazione della logica**: La logica per estrarre i campi dagli enum è duplicata e non centralizzata
4. **Mantenibilità complessa**: Aggiungere nuovi campi richiede modifiche in più punti

## Architettura Consigliata

### 1. Pattern Centralizzato con Enum

```php
<?php

class Client extends BaseModel
{

### `models/nestedset-migration-best-practices.md` — NestedSet Migration Best Practices - TechPlanner Module

# NestedSet Migration Best Practices - TechPlanner Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo TechPlanner utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Categorie Servizi

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\TechPlanner\Models\ServiceCategory::class;

    public function up(): void

### `phpstan/phpstan-complete-fixes.md` — Correzioni PHPStan Complete - TechPlanner Project 2025

# Correzioni PHPStan Complete - TechPlanner Project 2025

**Data Completamento**: 2025-01-18  
**Status**: ✅ **TUTTI GLI ERRORI RISOLTI**  
**Risultato Finale**: **0 errori PHPStan** (da 24 errori iniziali)  
**Livello PHPStan**: 9 → **Target Level 10 raggiunto**

## 🎯 Obiettivo Raggiunto

**SUCCESSO COMPLETO**: Tutti gli errori PHPStan sono stati risolti con successo, portando il progetto da 24 errori a **0 errori** con una **riduzione del 100%**.

## 📊 Riepilogo Risultati Finali

### Prima delle Correzioni
- **Totale Errori**: 24
- **Errori Critici**: 2 (view exists)
- **Errori Type Safety**: 8 (comparison, callable, nullsafe)
- **Errori PHPDoc**: 6 (parametri mancanti)
- **Errori Qualità**: 8 (magic constants, assertions)


### `phpstan/phpstan-compliance-status.md` — PHPStan Level 10 Compliance Status

# PHPStan Level 10 Compliance Status

**Last Updated**: 2026-07-06

**Status**: ✅ FULLY COMPLIANT (0 errors, level max)

Baseline sessione 2026-07-06: 254 → 0, in una passata condivisa con Employee/Notify/User/Xot. TechPlanner era, insieme a Employee, l'unico modulo la cui `tests/TestCase.php` estendeva direttamente `Illuminate\Foundation\Testing\TestCase` invece di `Modules\Xot\Tests\XotBaseTestCase`; il resto del batch di errori è stato risolto in parallelo (vedi `Modules/Employee/docs/phpstan-compliance-status.md` per l'analisi completa della causa radice condivisa).

## Summary
The TechPlanner module is fully compliant with PHPStan Level 10 analysis. All static analysis errors have been resolved, ensuring type safety and code quality.

## Fixed Issues

### 1. Property Access on Eloquen

### `phpstan/phpstan-errors-analysis.md` — Analisi Errori PHPStan - TechPlanner Project 2025

# Analisi Errori PHPStan - TechPlanner Project 2025

**Data Analisi**: 2025-01-18  
**Totale Errori**: 48  
**Livello PHPStan**: 9  
**Obiettivo**: Correzione sistematica per raggiungere PHPStan Level 10

## 📊 Categorizzazione per Priorità

### 🔴 PRIORITÀ 1 - CRITICI (Fix Immediato)
**Totale**: 8 errori

#### 1.1 View String Type Errors (2 errori)
- **File**: `Employee/app/Filament/Widgets/TeamPresenceWidget.php`
- **Linee**: 52, 60
- **Errore**: `Parameter #1 $view of function view expects view-string|null, string given`
- **Causa**: Passaggio di stringhe dinamiche alla funzione `view()` invece di view-string tipizzate
- **Impatto**: Potenziali errori runtime se le view non esistono

#### 1.2 Offset Access Errors (3 errori)

### `phpstan/phpstan-fixes-implemented.md` — Correzioni PHPStan Implementate - TechPlanner Project 2025

# Correzioni PHPStan Implementate - TechPlanner Project 2025

**Data Implementazione**: 2025-01-18  
**Errori Risolti**: 28 su 48 (58% di riduzione)  
**Livello PHPStan**: 9 → Target Level 10  
**Status**: ✅ Correzioni critiche e type safety implementate

## 📊 Riepilogo Risultati

### Prima delle Correzioni
- **Totale Errori**: 48
- **Errori Critici**: 8
- **Errori Type Safety**: 25
- **Errori Qualità**: 15

### Dopo le Correzioni
- **Totale Errori**: ~20 (58% riduzione)
- **Errori Critici**: ✅ RISOLTI
- **Errori Type Safety**: ✅ PARZIALMENTE RISOLTI
- **Errori Qualità**: ✅ PARZIALMENTE RISOLTI

### `phpstan/phpstan-level-10-compliance.md` — PHPStan Level 10 Compliance - TechPlanner Module

# PHPStan Level 10 Compliance - TechPlanner Module

**Ultimo aggiornamento**: 2025-12-10  
**Status**: ✅ Completamente conforme a PHPStan Level 10

## 📊 Stato Corrente
- **Errori PHPStan**: 0
- **Livello analisi**: Level 10 (massimo)
- **Data ultima verifica**: 2025-12-10

## 🔧 Correzioni Applicate

### 1. property_exists() su Modelli Eloquent
**Problema**: Utilizzo di `property_exists()` su modelli Eloquent
- **File corretto**: `app/Filament/Resources/ClientResource/Pages/ListClients.php`
- **Errore**: `property_exists() non puoi usarlo coi modelli perche' gli attributi dei modelli sono magici`
- **Soluzione**: Sostituito con `getAttribute()`

```php
// PRIMA (errato)

### `phpstan/phpstan-widget-formschema-and-pest-bridge-fixes.md` — PHPStan fixes — Widget getFormSchema + Pest bridge

# PHPStan fixes — Widget getFormSchema + Pest bridge

Sessione di fix dei 10 errori PHPStan (level max) riportati per il modulo TechPlanner.
Config usata: `laravel/phpstan.neon` (immutabile, unica sorgente).

## Errori risolti

### 1. `method.childReturnType` nei widget (3 errori)

File:
- `app/Filament/Widgets/ClientMapWidget.php`
- `app/Filament/Widgets/CoordinatesWidget.php`
- `app/Filament/Widgets/MapWidget.php`

**Causa**: il PHPDoc dichiarava `@return array<string, Component>` per
`getFormSchema()`, incompatibile con il tipo del genitore
`Modules\Xot\Filament\Widgets\XotBaseWidget::getFormSchema()` che dichiara
`@return array<int, mixed>`. Una chiave `string` non è sottotipo di una chiave `int`,
quindi l'override viola la covarianza del tipo di ritorno.


### `refactoring/client-address-enum-migration.md` — Client Table Refactoring - AddressItemEnum Integration

# Client Table Refactoring - AddressItemEnum Integration

## Scopo (Purpose)

Refactoring della tabella `clients` per allineare i campi indirizzo alla nomenclatura standard definita da `AddressItemEnum`. Questo garantisce:

- **Consistenza** con il modulo Geo e tutti gli altri modelli
- **Type safety** attraverso l'uso dell'enum
- **Traduzioni uniformi** per tutti i campi indirizzo
- **Facilità di manutenzione** attraverso una single source of truth

## Stato Attuale (Current State)

La migrazione `2024_12_26_000007_create_client_table.php` contiene campi indirizzo con nomenclatura mista e inconsistente:

### Problemi Identificati

| Campo Attuale | Problema | Campo Standard AddressItemEnum |
|---------------|----------|--------------------------------|
| `address` | Nome generico, non str

### `refactoring/client-coordinate-actions.md` — Client Coordinate Bulk Action Refactor

# Client Coordinate Bulk Action Refactor

## Perché interveniamo

- **Clean code**: la bulk action `updateCoordinates` viveva direttamente dentro `ListClients` con oltre 40 righe di logica (loop, notifiche, raccolta errori).
- **Riutilizzo**: l'aggiornamento delle coordinate serve anche ad altri moduli (Geo, Job, Tenant) e va centralizzato.
- **Queueability**: l'operazione può richiedere diversi secondi e deve poter girare in background tramite Spatie Queueable Actions.

## Strategia

1. **Filament Action dedicata** in `Modules\Geo\app\Filament\Actions\UpdateClientCoordinatesAction`.
   - Configurata via `setUp()`, con label/icone tradotte (`geo::actions.update_coordinates.*`).
   - Responsabile solo dell'orchestrazione Filament (modal, conferme, notifiche).
2. **Spatie Queueable Action** 

### `refactoring/refactoring-update-coordinates.md` — Refactoring Update Coordinates Action

# Refactoring Update Coordinates Action

**Date**: 2025-12-18
**Context**: "Super Cow" Clean Code Refactoring

## Objective
Decouple coordinate update logic from `ListClients` UI and move it to `Modules/Geo` for reusability and clean architecture.

## Plan
1.  **Logic Layer**: Create `Modules\Geo\Actions\UpdateCoordinatesAction` (Spatie Queueable Action).
2.  **UI Layer**: Create `Modules\Geo\Filament\Actions\UpdateCoordinatesBulkAction` (Filament Bulk Action).
3.  **Refactor**: Replace inline logic in `ListClients.php` with the new Bulk Action.

## Philosophy
- **Single Responsibility**: The UI should not know how to fetch coordinates.
- **Reusability**: Other modules may need to update coordinates for their models.
- **Queueing**: Coordinate fetching is an external API call and should be

### `stories/phpstan-cleanup-techplanner.dev.md` — [DEV] PHPStan cleanup — TechPlanner


# [DEV] PHPStan cleanup — TechPlanner

## Technical Plan

- Non implementare una mappatura inventata: il commento nel codice referenzia modelli inesistenti
- Rendere onesto il comportamento e usare i dati letti

## Files to Modify

- `app/Console/Commands/ImportAccessDataCommand.php`
- `docs/testing/coverage.md` (le due voci `UnusedLocalVariable` sono ora risolte), `docs/index.md` (write-back)

## Implementation Steps

- [x] Letto il comando, la storia git (`1b3b708`), i modelli `Client`/`Device`, gli importer Filament e `AnalyzeMdbCommand`
- [x] Usate le righe lette (info con il conteggio)
- [x] Sostituito il messaggio finale con un avviso
- [x] `escapeshellarg()` per il percorso
- [x] PHPStan + `php -l`

### `testing/pest-testing-guide.md` — Pest Testing Guide for TechPlanner Module

# Pest Testing Guide for TechPlanner Module

## Overview

This guide outlines the Pest testing standards and practices for the TechPlanner module, following Laraxot conventions and ensuring comprehensive test coverage for project management functionality.

## Laraxot Testing Standards

### Header Requirements

```php
<?php

declare(strict_types=1);

uses(\Modules\TechPlanner\Tests\TestCase::class);
```

### Key Principles
