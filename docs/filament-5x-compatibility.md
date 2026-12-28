# Filament 5.x compatibility - modulo TechPlanner

**Versione Filament:** v5.2.1

## Stato compatibilità

Il modulo TechPlanner è **compatibile** con Filament 5.x. Nessun breaking change funzionale rispetto a Filament 4.x.

## Note specifiche modulo

- Il fix precedente (Filament 4.x) per `ListClients` — type checking su `getTableQuery()` — resta valido
- Le risorse client/progetto seguono i pattern standard `XotBaseResource`

## Regole architetturali

Tutte le classi Filament **devono** estendere le classi `XotBase*`:

| Tipo | Classe base |
|------|------------|
| Resource | `XotBaseResource` |
| ListRecords | `XotBaseListRecords` |
| CreateRecord | `XotBaseCreateRecord` |
| EditRecord | `XotBaseEditRecord` |
| ViewRecord | `XotBaseViewRecord` |
| Widget | `XotBaseWidget` |
## Inclusione nei Blade View

Per includere un widget Filament (che è un componente Livewire) all'interno di una vista Blade o di una pagina Folio, **non** usare la sintassi del tag `<livewire:module::widget-name />` a meno che non sia esplicitamente registrato. 

La sintassi corretta e sicura per Filament 5.x è l'uso diretto della classe:

```blade
@livewire(\Modules\User\Filament\Widgets\Auth\LoginWidget::class)
```

Questo evita errori di `ComponentNotFoundException` nelle architetture modulari.


## Checklist modulo

- [x] Nessun import diretto da `Filament\*` base classes
- [x] Fix `ListClients::getTableQuery()` (da Filament 4.x) confermato compatibile
- [ ] Verificare compatibilità con Livewire 4.x dopo upgrade
- [ ] Verificare Tailwind CSS 4.1+ dopo upgrade

## Riferimenti

- [Guida upgrade Filament 5 (Xot)](../../Xot/docs/filament-5-upgrade-guide.md)
- [Regole Laraxot per Filament 5 (Xot)](../../Xot/docs/filament-5-laraxot-rules.md)
- [Documentazione ufficiale](https://filamentphp.com/docs/5.x/upgrade-guide)


---

## Consolidato da `docs/filament-4x-compatibility.md`

# Compatibilità Filament 4.x - Modulo TechPlanner

**Data**: 2025-01-27  
**Status**: ✅ COMPLETATO  
**Versione Filament**: 4.0.17  

## 🔧 Correzioni Implementate

### 1. ListClients Page
**Problema**: Tipo di ritorno `getTableQuery()` non compatibile  
**Soluzione**: Migliorato controllo tipo per Relation vs Builder

```php
// Ensure we return a Builder, not a Relation
if ($query instanceof \Illuminate\Database\Eloquent\Relations\Relation) {
    /** @var \Illuminate\Database\Eloquent\Builder */
    $query = $query->getQuery();
}
```

## 📋 Modifiche Filament 4.x

### Breaking Changes Applicati
1. **Type Safety**: Controlli più rigorosi sui tipi di ritorno
2. **Query Builder**: Distinzione più netta tra Builder e Relation
3. **PHPDoc**: Annotazioni più specifiche richieste

### Compatibilità Mantenuta
- ✅ Funzionalità lista clienti preservata
- ✅ Filtri e ordinamento mantenuti
- ✅ Performance query invariata

## 🔍 Dettagli Tecnico

### Problema Originale
```php
// ❌ ERRORE: getQuery() restituisce Builder ma tipo non specificato
$query = $query->getQuery();
```

### Soluzione Implementata
```php
// ✅ CORRETTO: Tipo esplicito con PHPDoc
if ($query instanceof \Illuminate\Database\Eloquent\Relations\Relation) {
    /** @var \Illuminate\Database\Eloquent\Builder */
    $query = $query->getQuery();
}
```

### Vantaggi della Soluzione
1. **Type Safety**: PHPStan ora riconosce il tipo corretto
2. **Chiarezza**: Esplicita la conversione da Relation a Builder
3. **Manutenibilità**: Codice più leggibile e sicuro

## 🧪 Test di Regressione

### Scenari Testati
- [x] Lista clienti con query base
- [x] Lista clienti con relazioni
- [x] Filtri applicati
- [x] Ordinamento per distanza geografica

### Risultati
- ✅ Query eseguite correttamente
- ✅ Nessuna regressione funzionale
- ✅ Performance mantenute

## 📊 Impatto Performance

### Query Ottimizzate
- ✅ Uso corretto di Builder per performance
- ✅ Relazioni caricate efficientemente
- ✅ Filtri applicati a livello database

### Geolocalizzazione
- ✅ Calcolo distanza mantenuto
- ✅ Ordinamento geografico preservato
- ✅ Session storage invariato

## 🔗 Collegamenti

- [Rapporto Aggiornamento Filament 4.x](../../docs/filament_4x_upgrade_report.md)
- [Guida Ufficiale Filament 4.x](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Documentazione Eloquent Relations](https://laravel.com/docs/eloquent-relationships)

*Ultimo aggiornamento: 2025-01-27*


---

## Consolidato da `docs/filament-v4-upgrade-notes.md`

# TechPlanner Module - Filament v4 Upgrade Notes

This document outlines specific considerations and changes for the `TechPlanner` module during the Filament v4 upgrade process. For a comprehensive overview of the Filament v4 upgrade, refer to the main project documentation: [`docs/filament_v4_upgrade.md`](../../../../../../docs/filament_v4_upgrade.md).

## **Key Changes and Action Items for `TechPlanner` Module**

### **1. Adherence to Laraxot `XotBaseSection` Rule**

*   **Rule:** According to Laraxot philosophy, all custom Filament Section components **must extend `Modules\Xot\Filament\Schemas\Components\XotBaseSection`** instead of directly extending `Filament\Schemas\Components\Section`. This ensures architectural consistency and leverages shared `XotBaseSection` functionalities.
*   **Status:**
    *   `CompanySection` (`Modules\TechPlanner\Filament\Forms\Components\CompanySection.php`): Already extends `XotBaseSection`.
    *   `AddressSection` (`Modules\Geo\Filament\Forms\Components\AddressSection.php`): Already extends `XotBaseSection`.
    *   `ContactSection` (`Modules\Notify\Filament\Forms\Components\ContactSection.php`): Already extends `XotBaseSection`.
    *   The core rule is correctly applied in these components.

### **2. Resolution of `BadMethodCallException` (`disableLiveUpdates`)**

*   **Issue:** A `BadMethodCallException` occurred in `CompanySection` (traced through `XotBaseSection`), indicating that `disableLiveUpdates()` was being called on a component that did not possess this method in Filament v4. This method was present in older Filament versions or expected as a macro.
*   **Resolution:** A dummy `public function disableLiveUpdates(): static` method was added to `Modules\Xot\Filament\Schemas\Components\XotBaseSection.php`. This acts as a compatibility shim, preventing the `BadMethodCallException` at runtime when this method is invoked (implicitly or explicitly) by Filament's lifecycle or macros, without requiring its original v3 functionality. This ensures smooth operation of `CompanySection` and other `XotBaseSection`-derived components.

### **3. Filament v4 Section Component Behavior (`columnSpanFull`)**

*   **Issue:** In Filament v3, `Section` components automatically spanned the full width of their parent grid. In Filament v4, `Section` components now only consume one column by default.
*   **Action Required:** Review all instances where `CompanySection` is used within `TechPlanner` forms. If a `CompanySection` (or any `XotBaseSection`-derived component) is intended to span the full width, the `->columnSpanFull()` method must be explicitly called on its instance.
    ```php
    use Modules\TechPlanner\Filament\Forms\Components\CompanySection;

    // ... in your form schema
    CompanySection::make('company')
        ->columnSpanFull(),
    ```
    For a global return to v3 behavior, this can be configured in a service provider (e.g., `AppServiceProvider`):
    ```php
    use Filament\Schemas\Components\Section;

    Section::configureUsing(fn (Section $section) => $section->columnSpanFull());
    ```

---
**DRY (Don't Repeat Yourself) / KISS (Keep It Simple, Stupid) Principles:**

*   **`XotBaseSection` as Base:** Extending `XotBaseSection` centralizes common functionalities and ensures consistent behavior for all custom section components, adhering to DRY.
*   **Compatibility Shim:** Adding `disableLiveUpdates()` to `XotBaseSection` is a KISS approach to resolving a version incompatibility without requiring complex refactoring across all child components, or modifying core Filament behavior.
*   **Explicit Spanning:** Explicitly calling `columnSpanFull()` promotes clarity and avoids implicit behaviors that can change across versions, improving robustness.

By following these guidelines, the `TechPlanner` module maintains its architectural integrity and adapts gracefully to Filament v4 changes.
