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
- `docs/github-ops/milestones.md`
- Restaurant manuals pattern: `base_restaurant` / artifacts `docs/manuals/STRUCTURE.md`
