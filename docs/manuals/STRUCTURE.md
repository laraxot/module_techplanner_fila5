# Manuals structure — TechPlanner

**Updated:** 2026-12-28  
**SSoT forma** for `docs/manuals/` in this module.  
**Aligned with:** restaurant manuals template (10 sections) + BMAD/ECC.

## Minimum tree (prototype)

```text
docs/manuals/
├── README.md              # Index + screenshot policy + role map
├── STRUCTURE.md           # This file
├── 01-operatore.md        # Tecnico sul campo / lettura agenda
├── 02-pianificatore.md    # Admin segreteria (ex admin.md)
├── 03-superadmin.md       # Config, import, quality gates
├── screenshots/           # ONLY real captures
│   └── .gitkeep
└── (optional) ui-ux-audit pointer → ../ui-ux-audit.md
```

Legacy stubs `user.md` / `admin.md` / `superadmin.md` remain until content is migrated to `01–03`.

## Required sections per role file

| # | Section |
|---|---|
| 0 | YAML frontmatter (`title`, `role`, `updated`, `sources`, `tracking`, `gaps`) |
| 1 | Scopo e confini |
| 2 | Tracking (issues / discussions / milestones) |
| 3 | Prerequisiti |
| 4 | Flusso operativo (passi; Actions reali se note) |
| 5 | Schermate (path screenshot reali o *pending capture*) |
| 6 | Regole e sicurezza |
| 7 | Errori e recovery |
| 8 | Smoke / accettazione |
| 9 | Gap aperti |
| 10 | Vedi anche |

## Screenshot policy

- **Never invent** UI screenshots.
- Capture from staging with synthetic data only.
- Naming: `screenshots/{role}-{screen}.png`.
- Plan: @see `docs/ui-ux-audit.md` § Screenshot capture plan.

## Relation to code

| UI surface | Code |
|---|---|
| Dashboard | `Filament/Pages/Dashboard.php` + Widgets |
| Clienti | `ClientResource` + Company/Address/Contact sections |
| Appuntamenti | `AppointmentResource` + conflict Action |
| Controlli | `ControlResource` + checklist metadata |
| Dispositivi | `DeviceResource` + due widgets |
