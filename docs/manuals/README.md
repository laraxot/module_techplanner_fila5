# Manuali — TechPlanner

**Updated:** 2026-12-28

| Ruolo | File | Audience |
|---|---|---|
| Operatore / tecnico | [user.md](user.md) → migrate to `01-operatore.md` | Agenda, visite, controlli sul campo |
| Pianificatore / admin | [admin.md](admin.md) → `02-pianificatore.md` | Anagrafiche, dispatch, scadenze |
| Superadmin | [superadmin.md](superadmin.md) → `03-superadmin.md` | Import, quality, configurazione |

## Policy

- Tipi utente dedotti da Resource/Policy **reali**.
- Screenshot **solo** da app accesa con dati fittizi — nessuno inventato (`screenshots/`).
- Forma obbligatoria: [STRUCTURE.md](README.md#consolidato-da-docsmanualsstructuremd).
- Audit UI/UX back office: [../ui-ux-audit.md](../audits/ui-ux-audit.md).

## Capture checklist (pending staging)

- [ ] TP-DASH Dashboard
- [ ] TP-CLI-LIST / TP-CLI-FORM Clienti
- [ ] TP-APT-CREATE Appuntamento + conflitto
- [ ] TP-DEV-DUE Dispositivi in scadenza
- [ ] TP-CTL-FORM Controllo + checklist


---

## Consolidato da `docs/manual/README.md`

# Manuale d'uso TechPlanner

| File | Cosa è |
| --- | --- |
| [manuale-uso.md](manuale-uso.md) | Il manuale, versione Markdown (fonte da modificare) |
| [manuale-uso.pdf](manuale-uso.pdf) | Lo stesso manuale in PDF A4, da stampare o inviare |
| `images/` | I 31 screenshot reali del pannello, con riquadri rossi numerati |
| `build-pdf.sh`, `manual.css` | Rigenerano il PDF dal Markdown |
| `seed-demo.php`, `screenshots.cjs` | Rigenerano dati demo e screenshot |

Regole del manuale: **ogni capitolo ha screenshot**, linguaggio "per principianti", **un capitolo per tipo di utente**
(segreteria, tecnico, amministratore, gestore utenti, visitatori del sito). Dopo ogni modifica al `.md` rigenera il PDF.

## Rigenerare il PDF

```bash
./build-pdf.sh   # richiede pandoc e Playwright con Chromium
# se il Playwright della repo non ha il browser installato:
PLAYWRIGHT_MODULE=/percorso/node_modules/playwright ./build-pdf.sh
```

## Rigenerare gli screenshot

1. Ambiente locale di prova (mai produzione), DB vuoto migrato.
2. `export MANUAL_DEMO_PASSWORD=...` (non committare la password).
3. `php artisan tinker --execute="require 'Modules/TechPlanner/docs/manual/seed-demo.php';"` — utenti demo
   (`super-admin`, due `techplanner::operator`, `user::admin`), clienti, apparecchi, verifiche, chiamate,
   un cliente nel cestino, un appuntamento oggi.
4. Servire il sito con il nome host del tenant demo. Il tenant si ricava da `$_SERVER['SERVER_NAME']`, che il server
   integrato di PHP imposta all'indirizzo su cui ascolta: si aggiunge `127.0.0.1 manuale.local` a `/etc/hosts` e, dalla
   cartella `public_html`, si avvia
   `php -S manuale.local:8000 ../laravel/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php`
   (`artisan serve` e `php -S 127.0.0.1:8000` aprono il tenant predefinito, non quello demo).
5. `node docs/manual/screenshots.cjs <cartella>` — Playwright, deviceScaleFactor 2 (`PLAYWRIGHT_MODULE` se serve);
   i nomi delle scene corrispondono alle immagini di `images/`.

Fonte di riferimento: `manuale-uso.md` e `manuale-uso.pdf` di questa cartella. Il documento Claude Docs «TechPlanner — Manuale d'uso» è la prima versione (5 novembre) e non contiene le novità del 10-11 novembre.


---

## Consolidato da `docs/manuals/STRUCTURE.md`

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
