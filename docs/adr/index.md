---
title: "Indice degli ADR — TechPlanner"
type: index
module: TechPlanner
status: active
updated: 2026-12-10
---

# Indice degli ADR — TechPlanner

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-techplanner-owns-planning-domain](0001-techplanner-owns-planning-domain.md) | accepted | TechPlanner è l'owner di clienti, controlli e appuntamenti; i moduli condivisi forniscono solo contratti e integrazioni. | `phpstan analyse Modules/TechPlanner` e i test Pest del modulo |
| [0002-appointment-conflict-half-open-at-form-level](0002-appointment-conflict-half-open-at-form-level.md) | accepted | Il doppio appuntamento del tecnico si blocca nel form, con intervallo semiaperto `[inizio, fine)`. | Sì: `CheckAppointmentConflictActionTest.php`, 6 casi |
| [0003-contact-form-archive-then-forward](0003-contact-form-archive-then-forward.md) | accepted | Il form archivia prima e dice «inviato» solo se la mail è partita; nessun default per casella e retention. | Sì: `--group=TP-CONTACT-DELIVER-INV-*`, `TP-CONTACT-SUBMIT-INV-*`, `TP-CONTACT-PURGE-INV-*` |
| [0004-controls-single-table-parental](0004-controls-single-table-parental.md) | accepted | I controlli periodici sono una tabella sola con figli Parental per tipo (`controls` + `control_type`). | Sì: `ControlTest.php` |
| [0005-device-verifications-schema-compatibility](0005-device-verifications-schema-compatibility.md) | accepted | Gli ambienti legacy vengono riallineati in modo additivo: le colonne mancanti sono nullable, `status` e i record storici restano intatti. | Sì: `DeviceVerificationsLegacyTableTest.php` (4 invarianti) |
| [0006-client-module-owns-site-identity](0006-client-module-owns-site-identity.md) | accepted | TechPlanner è il modulo cliente di sottana.com: personalizzazioni qui o nel tenant, mai nei moduli condivisi. | Sì: `SiteIdentityStaysInClientModuleTest.php`, `SiteIconsContractTest.php` |

Decisione dettagliata: [0005-device-verifications-schema-compatibility](0005-device-verifications-schema-compatibility.md).

Decisione condivisa applicata al dominio: [Xot 0047 — MFA per dominio](../../../Xot/docs/adr/0047-mfa-mode-per-domain.md). TechPlanner usa `optional`: provider TOTP disponibile, attivazione dal profilo.

Formato e regole: [README](README.md).
