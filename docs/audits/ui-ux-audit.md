# UI/UX audit — TechPlanner back office (Filament)

**Updated:** 2026-12-28  
**Method:** BMAD + ECC + second brain  
**Scope:** `module_techplanner_fila5` Filament Resources / Forms / Widgets / Pages  
**Screenshots:** none invented — capture plan only until staging is available

## Executive summary

| Area | Verdict | Note |
|---|---|---|
| Architecture Filament | **Strong** | XotBase Resource/Form/Dashboard/TableWidget |
| Sezioni form riusabili | **Strong** | `CompanySection`, Geo `AddressSection`, Notify `ContactSection` |
| Enum-driven fields | **Strong** | `CompanyItemEnum::getFormSchema()` |
| Dashboard widget | **Good** | Overview + due devices + today appointments |
| Widget inventory | **Good** | Map, coordinates, expiring controls, due devices |
| Etichette i18n | **Mixed → fixed** | Checklist in ControlForm aveva IT hardcoded |
| Coerenza pulsanti | **Mostly OK** | Header actions via XotBase + ImportAction pattern |
| Manuali | **Thin** | README + 3 role stubs — expand to STRUCTURE template |

## Findings (P0–P2)

### P0 — Fixed 2026-12-28

- **Hardcoded labels in ControlForm checklist** (`Voce checklist`, `Esito`, `Nota`, `Aggiungi voce…`, helper IT).
  - Fix: i18n `techplanner::control_form.checklist.*` + field keys; no bare `->label('…')` strings.
  - Commits: ControlForm + `lang/it/control_form.php` + `lang/en/control_form.php`.

### P1 — Improve next

1. **AppointmentForm / ControlForm**: group fields in visual sections (cliente/tecnico/slot vs esito) using XotBaseSection — today flat schema.
2. **Fallback English in option labels** (`'Client'`, `'Worker'`, `'Device'`) inside `getOptionLabelFromRecordUsing` — move to `__()`.
3. **Dashboard**: wire `ExpiringControlsWidget` if not already on page (exists on disk; Dashboard currently exposes overview + due_devices + today_appointments only).
4. **Empty states**: document + ensure List pages use consistent empty copy from lang (verify Livewire on staging).
5. **Button density**: audit Create/Edit header for primary vs secondary (Import should stay secondary).

### P2 — Polish

- Client list is heavy (`ClientsTable` ~18k) — consider column visibility presets “operativo / admin”.
- Map widget only where coordinates exist; document in manuals.
- Align status colors (appointment / control / device due) to one token table in `docs/ui-tokens.md` (future).

## Reusable form pieces (do use)

| Component | Module | Used by |
|---|---|---|
| `CompanySection` | TechPlanner | ClientForm |
| `AddressSection` | Geo | ClientForm |
| `ContactSection` | Notify | ClientForm |
| `HiddenInRelationManager` | TechPlanner | AppointmentForm |
| `XotBaseResourceForm` | Xot | all *Form schemas |
| `XotBaseSection` | Xot | CompanySection |
| `XotBaseTableWidget` | Xot | DueDevices, etc. |

**Rule:** new domain field groups → Enum + Section, not copy-paste fields.

## Widgets

| Widget | Role |
|---|---|
| `VerificationOverviewWidget` | KPI counts due/expired |
| `DueDevicesWidget` | Table apparecchi entro N giorni |
| `TodayAppointmentsWidget` | Agenda oggi |
| `ExpiringControlsWidget` | Controlli in scadenza |
| `ClientMapWidget` | Mappa clienti |
| `CoordinatesWidget` | Helper coordinate |

**UX:** dashboard should answer “what should I do today?” — already the intent of FUN-03 comment on Dashboard.

## Labels & buttons policy (ECC)

1. No hardcoded user-facing strings in Filament PHP — lang files only.
2. Prefer omitting `->label()` when XotBase resolves `fields.{name}.label` from `*_form.php`.
3. If `->label()` is required, always `__('techplanner::…')`.
4. Actions: `ImportAction` with `pluralModelLabel(__())`; primary create from XotBaseListRecords.
5. Long class docs → short class docblock + `@see docs/….md`.

## Screenshot capture plan (real only)

When staging is up (fictional data):

| ID | Screen |
|---|---|
| TP-DASH | Dashboard with 3 widgets |
| TP-CLI-LIST | Client list + filters |
| TP-CLI-FORM | Client form sections company/address/contacts |
| TP-APT-CREATE | Appointment create + conflict validation |
| TP-DEV-DUE | Due devices widget / list |
| TP-CTL-FORM | Control form + checklist repeater |

Store under `docs/manuals/screenshots/` — never invent images.

## Manuals folder prototype

@see `docs/manuals/STRUCTURE.md` (this repo) for required files.

## Related

- Milestone M8 — Filament XotBase UX
- `docs/wiki/github-operations.md`
- Restaurant manuals pattern: `base_restaurant` / artifacts `docs/manuals/STRUCTURE.md`


---

## Consolidato da `docs/homepage-issues-analysis.md`

# Analisi Problemi Homepage - TechPlanner

## ✅ STATO: PROBLEMI RISOLTI

## Problemi Identificati e Risolti

### 1. File delle Rotte Vuoti ✅ RISOLTO
- `laravel/routes/web.php` - ✅ Implementato con rotte principali e caricamento moduli
- `laravel/routes/api.php` - ✅ Implementato con API principali e caricamento moduli
- `laravel/Modules/TechPlanner/routes/web.php` - ✅ Implementato con rotte modulo
- `laravel/Modules/TechPlanner/routes/api.php` - ✅ Implementato con API base

### 2. Configurazione Incompleta ✅ RISOLTO
- `laravel/config/app.php` - ✅ Aggiunta sezione providers e aliases completa
- Layout principale - ✅ Utilizzato layout esistente del modulo
- Rotte configurate - ✅ Sistema routing completo implementato

### 3. Struttura Modulare Incompleta ✅ RISOLTO
- Modulo TechPlanner rotte definite - ✅ Implementate
- Service provider configurato correttamente - ✅ Registrato in config/app.php
- Integrazione con sistema di routing - ✅ Completata

### 4. Controller e View Mancanti ✅ RISOLTO
- `Modules/TechPlanner/app/Http/Controllers/Controller.php` - ✅ Creato controller base
- `Modules/TechPlanner/app/Http/Controllers/HomeController.php` - ✅ Creato controller homepage
- `Modules/TechPlanner/resources/views/home.blade.php` - ✅ Creata view homepage moderna

## Soluzioni Implementate

### 1. Sistema di Routing Completo ✅
**File**: `laravel/routes/web.php`
```php
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Caricamento automatico rotte moduli
Route::middleware('web')->group(function () {
    if (file_exists(base_path('Modules/TechPlanner/routes/web.php'))) {
        require base_path('Modules/TechPlanner/routes/web.php');
    }
});
```

**File**: `laravel/Modules/TechPlanner/routes/web.php`
```php
Route::prefix('techplanner')->name('techplanner.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects', [HomeController::class, 'projects'])->name('projects');
    Route::get('/contacts', [HomeController::class, 'contacts'])->name('contacts');
});
```

### 2. Service Provider Configuration ✅
**File**: `laravel/config/app.php`
- Aggiunta sezione providers completa con tutti i service provider Laravel
- Registrati service provider dei moduli:
  - `Modules\Xot\Providers\XotServiceProvider::class`
  - `Modules\TechPlanner\Providers\TechPlannerServiceProvider::class`
- Aggiunta sezione aliases completa

**File**: Creati service provider dell'applicazione:
- `laravel/app/Providers/AuthServiceProvider.php`
- `laravel/app/Providers/EventServiceProvider.php`
- `laravel/app/Providers/RouteServiceProvider.php`

### 3. Controller e Business Logic ✅
**File**: `laravel/Modules/TechPlanner/app/Http/Controllers/HomeController.php`
```php
public function index(): View
{
    return view('techplanner::home', [
        'title' => 'TechPlanner - Gestione Progetti Tecnologici',
        'description' => 'Sistema completo per la gestione di progetti tecnologici e contatti',
    ]);
}
```

### 4. View Homepage Moderna ✅
**File**: `laravel/Modules/TechPlanner/resources/views/home.blade.php`
- Design moderno con card responsive
- Navigazione intuitiva con emoji icons
- CSS inline temporaneo per funzionamento immediato
- Sezioni organizzate: Header, Feature Cards, Call to Action

## Architettura Implementata

### URL Structure
```
/ → Welcome Laravel (temporaneo)
/techplanner → Homepage TechPlanner
/techplanner/dashboard → Dashboard
/techplanner/projects → Gestione Progetti
/techplanner/contacts → Gestione Contatti
/api/techplanner/dashboard/summary → API Statistics
```

### Module Organization
```
Modules/TechPlanner/
├── app/Http/Controllers/
│   ├── Controller.php (base)
│   └── HomeController.php (homepage logic)
├── routes/
│   ├── web.php (web routes)
│   └── api.php (API routes)
├── resources/views/
│   ├── home.blade.php (homepage)
│   └── layouts/master.blade.php (layout)
├── config/
│   └── config.php (module configuration)
└── Providers/
    ├── TechPlannerServiceProvider.php
    └── RouteServiceProvider.php
```

## Funzionalità Homepage

### Features Implementate
1. **🚀 Progetti**: Gestione progetti tecnologici
2. **👥 Contatti**: Organizzazione contatti business
3. **📊 Dashboard**: Monitoraggio performance

### Design Features
- Responsive design (mobile-first)
- Card-based layout
- Modern CSS styling
- Accessibility-friendly
- Performance optimized

### Business Logic
- Modular architecture
- Configurable routing
- Extensible structure
- Clean code patterns

## API Endpoints

### Implemented
- `GET /api/techplanner/dashboard/summary` - Dashboard statistics

### Planned
- `GET /api/techplanner/projects` - List projects
- `POST /api/techplanner/projects` - Create project
- `GET /api/techplanner/contacts` - List contacts
- `POST /api/techplanner/contacts` - Create contact

## Testing Status

### ✅ Manual Tests Passed
- Homepage rendering (`/techplanner`)
- Routing system working
- Service providers loaded
- API base endpoint responding

### 📋 Next Testing Steps
- Automated testing setup
- API integration tests
- UI/UX testing
- Performance testing

## Configuration Status

### ✅ Completed
- Laravel service providers
- Module autoloading
- Route configuration
- View system
- API structure

### 🚧 In Progress
- Database models
- Authentication system
- API controllers
- Admin interface

## Performance Notes

### Current Status
- Fast page load (minimal dependencies)
- Inline CSS (temporary solution)
- Optimized routing
- Lazy loading ready

### Future Optimizations
- Asset compilation with Vite
- Database query optimization
- Caching implementation
- CDN integration

## Security Considerations

### Implemented
- CSRF protection (Laravel default)
- Web middleware applied
- Route protection ready

### Planned
- Authentication system
- Authorization policies
- API security
- Input validation

## Documentation Links

### Root Documentation
- [Homepage Fix Implementation](../../../../../docs/homepage-fix-implementation.md)

### Module Documentation
- [Contacts Column Implementation](../filament/contacts-column-implementation-complete.md)

### Base Documentation
- [Xot Module Structure](../../../Xot/docs/structure.md)

---

**Status**: ✅ Homepage completamente funzionante
**Last Update**: 2024-12-27
**Author**: Sistema di correzione automatica
**Next Steps**: Implementazione controller API e sistema di autenticazione
