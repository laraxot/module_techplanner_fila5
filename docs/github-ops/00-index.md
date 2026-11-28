---
title: "GitHub operations — TechPlanner milestone board"
type: index
module: TechPlanner
created: 2026-11-28
updated: 2026-11-28
qmd: "TechPlanner github milestone roadmap M1 M2 M3 bmad ecc second brain"
---

# Milestone e roadmap GitHub — TechPlanner

Fonte di verità delle priorità: [docs/roadmap.md](../roadmap.md), epic [#2](https://github.com/laraxot/module_techplanner_fila5/issues/2); le prove tecniche restano nelle issue e nei contract owner-locali.

## Stato reale verificato il 2026-11-28

**2 milestone effettivamente presenti su GitHub, entrambe aperte:**

| Milestone esistente | Issue collegate | Gate |
| --- | --- | --- |
| [PHPStan level 10 zero errori](https://github.com/laraxot/module_techplanner_fila5/milestone/2) | #3, #5 | Analisi statica e CI riproducibili |
| [Harness docs standardization](https://github.com/laraxot/module_techplanner_fila5/milestone/1) | #4 | Copertura reale invarianti Pest |

## Sei nuove milestone proposte (ancora da creare nella UI)

I titoli sotto sono **target di pianificazione, non milestone create**. Nessuna scadenza è stata inventata.

| Priorità | Titolo esatto | Issue target | Criterio di chiusura |
| --- | --- | --- | --- |
| P1 | M1 — Ciclo visite e promemoria | [#8](https://github.com/laraxot/module_techplanner_fila5/issues/8), [#11](https://github.com/laraxot/module_techplanner_fila5/issues/11) | Notifiche idempotenti, appointment state machine, test |
| P1 | M1.1 — Rapportino firmato e PDF | [#9](https://github.com/laraxot/module_techplanner_fila5/issues/9) | Firma tracciabile, PDF e privacy verificati |
| P2 | M2 — Agenda e dispatch tecnici | [#6](https://github.com/laraxot/module_techplanner_fila5/issues/6) | Assegnazioni senza conflitti, calendario e UX mobile |
| P2 | M2.1 — Storico asset per matricola | [#10](https://github.com/laraxot/module_techplanner_fila5/issues/10) | Timeline cliente-device-control verificabile |
| P2 | M2.2 — Checklist controlli versionate | [#12](https://github.com/laraxot/module_techplanner_fila5/issues/12) | Checklist per tipo con versione, allegati e test |
| P3 | M3 — KPI e reporting audit-ready | [#7](https://github.com/laraxot/module_techplanner_fila5/issues/7) | KPI espliciti e export con autorizzazione/audit |

## Governance operativa

1. Creare le sei milestone nella UI GitHub: il connettore GitHub collegato permette read/issue/write, ma **non espone il metodo create milestone**. Il browser pubblico in questa sessione non è autenticato; finché non viene creato realmente, il conteggio resta 2.
2. Creata una milestone, assegnare le rispettive issue usando il numero milestone GitHub restituito dal sito. Non assegnare date arbitrarie o numeri inventati.
3. Mantenere [epic #2](https://github.com/laraxot/module_techplanner_fila5/issues/2) come panoramica cross-milestone, senza spostarlo a caso in una milestone.
4. Ogni issue deve avere acceptance criteria, story BMAD owner-local, ADR solo per trade-off durevoli, contract per Action con effetti, prove ECC Pest/PHPStan eseguite o debito dichiarato.
5. Second Brain: indicizzare epic, roadmap e contract tramite QMD/Graphify nell'ambiente effettivo; non trattare un link o un test menzionato come prova verde.
6. A chiusura dei gate aggiornare issue, milestone e questo indice. La sola creazione delle milestone non completa alcun requisito di prodotto.

## Non obiettivi

Niente fatturazione/preventivi, route optimization complessa o SaaS multi-tenant in questa roadmap: sono esplicitamente esclusi da [docs/roadmap.md](../roadmap.md).
