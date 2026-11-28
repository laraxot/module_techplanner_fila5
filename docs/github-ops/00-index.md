---
title: "GitHub operations — TechPlanner milestone board"
type: index
module: TechPlanner
created: 2026-11-28
updated: 2026-11-28
qmd: "TechPlanner github milestone roadmap M0 M1 M2 M3 bmad ecc second brain"
---

# Milestone e roadmap GitHub — TechPlanner

Fonte di verità: [docs/roadmap.md](../roadmap.md), [milestones.md](./milestones.md), epic [#2](https://github.com/laraxot/module_techplanner_fila5/issues/2).

## RCA (2026-11-28)

Solo **2** milestone GitHub (harness + PHPStan) mentre la roadmap prodotto P1–P3 non era proiettata. Causa: modellazione “solo quality gates”, non bug piattaforma. Dettaglio: [milestones.md](./milestones.md).

## Milestone esistenti (UI)

| Milestone | Issue | Gate |
| --- | --- | --- |
| [Harness docs standardization](https://github.com/laraxot/module_techplanner_fila5/milestone/1) | #4 | Contracts / Pest invariants |
| [PHPStan level 10 zero errori](https://github.com/laraxot/module_techplanner_fila5/milestone/2) | #3, #5 | PHPStan + CI |

Da assorbire sotto **M0 — Quality gates always-on** quando M0 viene creato in UI.

## Milestone prodotto da creare (UI o REST)

Il connettore non espone `create_milestone`. Finché non esistono in UI, il conteggio resta 2.

| Title | Issue child (epic #2) | Exit |
| --- | --- | --- |
| M0 — Quality gates always-on | #3, #4, #5 | CI + PHPStan + contracts demonstrated |
| M1 — Ciclo di vita visite (P1) | #13, #14, #15 | Promemoria + rapportino + appointment potenziato |
| M2 — Pianificazione e asset (P2) | #16, #17, #18 | Dispatch + storico device + checklist |
| M3 — Reporting e KPI (P2/P3) | #19, #20 | KPI + export audit-ready |

## Child issues create sotto epic #2

- #13 M1 promemoria Notify
- #14 M1 rapportino PDF/firma
- #15 M1 appointment potenziato
- #16 M2 dispatch/agenda
- #17 M2 storico matricola
- #18 M2 checklist controllo
- #19 M3 KPI
- #20 M3 export audit-ready

## Governance

1. Creare le 4 milestone prodotto in UI; poi assegnare le issue con il **numero reale** restituito da GitHub.
2. Epic #2 resta panoramica cross-milestone.
3. Ogni issue: AC + BMAD + ECC (Pest/PHPStan o debito esplicito).
4. Confronto sano: `module_ai_fila5` ha già milestone di fase (es. M3 outreach); TechPlanner deve allinearsi a quel pattern.
5. Projects V2: 403 integration finché lo scope `project` non è sul token utente.

## Non obiettivi

Fatturazione, route optimization pesante, multi-tenant SaaS — esclusi da roadmap.
