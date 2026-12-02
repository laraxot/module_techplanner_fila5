---
title: "GitHub operations — TechPlanner roadmap e milestone"
type: index
module: TechPlanner
created: 2026-11-28
updated: 2026-12-02
qmd: "TechPlanner github roadmap milestone issues discussions governance bmad ecc"
---

# GitHub Operations: roadmap TechPlanner

Fonte del dominio: [docs/roadmap.md](../roadmap.md) · [Epic #2](https://github.com/laraxot/module_techplanner_fila5/issues/2).

## Diagnosi storica

Al 28 novembre 2026 esistevano soltanto due milestone, entrambe tecniche (harness e PHPStan).
Il backlog prodotto era contenuto nelle issue #6–#20 ma non coordinato con milestone di rilascio.
Questo è un problema di governance e pianificazione, non un difetto di GitHub.

## Obiettivo vincolante 10 × 10 × 10

- **Almeno 10 milestone**.
- **Almeno 10 issue** collegate con campo GitHub Milestone a ciascuna.
- **Almeno 10 GitHub Discussions** riferite a ciascuna milestone tramite chiave `[TP-...]`, link alla milestone e link alla issue.
- **Non è possibile assegnare nativamente una Discussion al campo Milestone**: il collegamento è semantico e documentale, non una proprietà GitHub.

La fonte dichiarativa delle 100 coppie issue/decisione è
[bashscripts/github-ops/techplanner-roadmap.json](../../bashscripts/github-ops/techplanner-roadmap.json).
Il provisioning ripetibile è nello
[script](../../bashscripts/github-ops/sync-techplanner-roadmap.cjs) e nel
[workflow GitHub Actions](../../.github/workflows/techplanner-roadmap.yml).

| Codice | Milestone GitHub | Numero obiettivo |
| --- | --- | --- |
| HARN | [Harness docs standardization](https://github.com/laraxot/module_techplanner_fila5/milestone/1) | ≥10 issue, ≥10 discussions |
| QLT | [PHPStan level 10 zero errori](https://github.com/laraxot/module_techplanner_fila5/milestone/2) | ≥10 issue, ≥10 discussions |
| VIS | M1 — Ciclo visite e promemoria | ≥10 issue, ≥10 discussions |
| RPT | M1.1 — Rapportini firmati e PDF | ≥10 issue, ≥10 discussions |
| DSP | M2 — Agenda e dispatch tecnici | ≥10 issue, ≥10 discussions |
| AST | M2.1 — Storico asset per matricola | ≥10 issue, ≥10 discussions |
| CTRL | M2.2 — Controlli, checklist e scadenze | ≥10 issue, ≥10 discussions |
| KPI | M3 — KPI, reporting e audit-ready | ≥10 issue, ≥10 discussions |
| GEO | M4 — Clienti, geografia e comunicazioni | ≥10 issue, ≥10 discussions |
| GOV | M5 — Sicurezza, GDPR, manuali e produzione | ≥10 issue, ≥10 discussions |

Le prime due sono milestone preesistenti; le altre otto sono create dal workflow solo dopo conferma API. Nessuna scadenza fittizia.

## Blocchi e verifica

**Discussions risulta disattivata nelle impostazioni del repository al 2 dicembre 2026.**
Occorre attivarla da Settings > General > Features > Discussions e assicurare una categoria General/Ideas.
È un prerequisito amministrativo; il connettore GitHub non espone l'aggiornamento delle impostazioni.

Il job con permessi `issues: write`, `discussions: write` e `contents: read`
verifica i numeri reali, riutilizza le issue selezionate e crea soltanto quelle mancanti.
Quando le Discussions non sono attive, provisiona le issue/milestone e poi termina con errore chiaro;
non riporta il target 10×10×10 come raggiunto.

[Apri GitHub Actions](https://github.com/laraxot/module_techplanner_fila5/actions/workflows/techplanner-roadmap.yml) ·
[Manuale di esercizio](../../bashscripts/docs/techplanner-roadmap-sync.md) ·
[Milestone](https://github.com/laraxot/module_techplanner_fila5/milestones) ·
[Discussions](https://github.com/laraxot/module_techplanner_fila5/discussions).

## Backlog preesistente e non obiettivi

L'epic #2 e le issue #6–#20 restano consultabili per storico; contenuti funzionalmente simili
non vanno considerati progressi duplicati. I nuovi item hanno chiave stabile e requisiti verificabili.
Niente fatturazione, route optimization complessa o multi-tenant SaaS senza nuova decisione esplicita.
