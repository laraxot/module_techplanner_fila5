---
title: "ADR — modulo TechPlanner"
type: index
tags: [adr, decisioni, techplanner, dominio]
created: 2026-11-24
updated: 2026-11-27
---

# ADR del modulo TechPlanner

TechPlanner è il dominio del progetto: clienti (studi), apparecchi, controlli periodici, appuntamenti dei tecnici, sito
pubblico. Qui sta il **perché** delle scelte di dominio che un agente potrebbe "semplificare": una tabella sola per i
controlli, il conflitto d'agenda nel form, il form di contatto che archivia prima di inoltrare.

Leggili prima di toccare `Control*`, `Appointment*` o `Actions/Contact/*`. Formato e regole:
`Modules/Xot/docs/rules/action-behavioral-contract.md`.

Un file per decisione, nome `NNNN-argomento-in-kebab-case.md` senza date (la data sta nella frontmatter);
eccezioni: `README.md`, `index.md`, `0000-template.md`. Ogni ADR ha le sezioni `Contesto`, `Driver della decisione`,
`Alternative scartate`, `Decisione`, `Conseguenze`, `Conferma` (o `Verifica`).

## Decisioni

- [0001](0001-techplanner-owns-planning-domain.md) — TechPlanner possiede il dominio di pianificazione (accepted).
- [0002](0002-appointment-conflict-half-open-at-form-level.md) — `[inizio, fine)`, stati terminali esclusi, filtro in PHP (accepted).
- [0003](0003-contact-form-archive-then-forward.md) — archivio prima, «inviato» solo se la mail parte; nessun default per casella e retention (accepted).
- [0004](0004-controls-single-table-parental.md) — `controls` + `control_type`, cadenza automatica di 12 mesi (accepted).
- [0006](0006-client-module-owns-site-identity.md) — TechPlanner è il modulo cliente: logo, icone e personalizzazioni di sottana.com qui, mai nei moduli condivisi (accepted).
- [0007](0007-client-profiles-boundary.md) — confine Client e profiles duplicate: freeze Billing/Customer, ratchet profiles, piano dati a Marco (accepted).

La politica MFA del dominio è condivisa con Xot e si applica qui tramite
`config/local/techplanner/xra.php`: [Xot ADR 0047](../../../Xot/docs/adr/0047-mfa-mode-per-domain.md).

Elenco con stato e conferma: [index.md](README.md#consolidato-da-docsadrindexmd).

## Harness minimo: ownership, evidenza e recupero (2026-11-27)

Questo indice appartiene a **module_techplanner_fila5**: ogni decisione su codice, dominio o tema va nell'ADR del package owner; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice.

- [Confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md); [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md).
- **BMAD**: la story owner-local conserva `scope`, `must_not_change`, `evidence`, `approval_required` nei cambi rischiosi.
- **ECC**: nessun marker di merge; distinguere la prova eseguita dal semplice riferimento a un test; se la conferma non è disponibile segnare `non eseguita`.
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR. [Runbook](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md) · [Rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Consolidato da `docs/adr/index.md`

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
