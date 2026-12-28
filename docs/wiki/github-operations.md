# GitHub operations — TechPlanner

Pagina canonica consolidata (indice e milestone GitHub del modulo).


---

## Consolidato da `docs/github-ops/00-index.md`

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


---

## Consolidato da `docs/wiki/github-operations.md`

# GitHub milestones — TechPlanner (second brain)

**Updated:** 2026-12-02 (sera)  
**Repo:** `laraxot/module_techplanner_fila5`  
**Quota target:** ≥ **10 milestones**; per milestone ≥ **10 issues** + ≥ **10 discussions**.

## Stato reale (2026-12-02, sera)

- **20 milestone** su GitHub, tutte con almeno 10 issue: le 10 canoniche qui sotto (M0–M9) più 10 create in parallelo da un
  altro agente (M1 «Ciclo visite e promemoria», M1.1, M2, M2.1, M2.2, M3 «KPI, reporting e audit-ready», M4, M5,
  «Harness docs standardization», «PHPStan level 10 zero errori»). Le due milestone storiche 1 e 2 sono state rinominate in M0 e M1.
- **Discussion:** 200 testi pronti in `.github/discussions-queue/` (10 per milestone). Le pubblica l'Action
  `publish-discussions` appena **Discussions è attivo** (Settings → Features → Discussions), poi «Run workflow».
  Da questa sessione le impostazioni del repo non si possono cambiare.
- Le milestone doppie per tema vanno unite quando Marco sceglie quale serie tenere.

## Hard blockers (agent / MCP)

| Capability | Status |
|---|---|
| Create milestone | **Missing** tool (`github___create_milestone` does not exist). REST unauthenticated → 401. |
| Assign issue → milestone | OK via `issue_write` **after** milestone number exists |
| Create discussion | **Missing** tool (only list/get/comment). |
| Discussions feature | **Disabled** on repo (404 on `/discussions`, categories totalCount=0) |

Until a human enables Discussions and creates the 10 milestones (UI or authenticated REST), the agent **cannot** meet the quota end-to-end.

## RCA (2 milestones only)

Only quality gates existed (*Harness docs*, *PHPStan L10*). Product phases from `docs/roadmap.md` were never projected. Process error, not platform bug.

## Canonical 10 milestones (create in UI — titles exact)

| # | Title | Scope | Existing issues to absorb |
|---|---|---|---|
| 1 | M0 — Quality gates always-on | CI, PHPStan L10, contracts Pest, XotBase | #3 #4 #5 + rename/absorb old #1 #2 |
| 2 | M1 — Ciclo di vita visite (P1) | Promemoria, rapportino, appointment | #13 #14 #15 |
| 3 | M2 — Pianificazione e asset (P2) | Dispatch, storico device, checklist | #16 #17 #18 |
| 4 | M3 — Reporting e KPI | KPI, export audit | #19 #20 |
| 5 | M4 — Clienti e prossimità | Distance sort, geocoding, client UX | fill to 10 |
| 6 | M5 — Controlli e scadenze | Expiry, parental controls, due verifications | fill to 10 |
| 7 | M6 — Dispositivi e matricole | Device registry, warranty, serial history | fill to 10 |
| 8 | M7 — Notify e canali | Templates, opt-out, multi-channel | fill to 10 |
| 9 | M8 — Filament XotBase UX | Resources, relation managers, no `->label()` | fill to 10 |
| 10 | M9 — Security GDPR ops | Soft-delete, retention, RBAC, threat tests | fill to 10 |

Existing open milestones on GitHub today (2026-12-02):

1. Harness docs standardization  
2. PHPStan level 10 zero errori  

Treat as **M0 sub-gates** after M0 is created; do not delete open work blindly.

## Per-milestone content quota

For each of the 10 milestones:

1. **≥10 issues** — BMAD story + AC + ECC evidence path; labels `track-techplanner`, `bmad`, `ecc-gate` as appropriate; `milestone: N` after create.  
2. **≥10 discussions** — category Ideas/Q&A/General once Discussions is enabled; each discussion = design decision, open question, or ADR draft for that phase. Discussions are **not** issue substitutes.

## REST create milestone (authenticated PAT with `repo`)

```http
POST /repos/laraxot/module_techplanner_fila5/milestones
{
  "title": "M0 — Quality gates always-on",
  "state": "open",
  "description": "CI PHPStan Pest contracts XotBase. Quota: ≥10 issues + ≥10 discussions."
}
```

Repeat for M1…M9 titles above. Then enable **Settings → Features → Discussions**.

## ECC evidence commands

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/TechPlanner --memory-limit=-1
./vendor/bin/pest Modules/TechPlanner/tests
./vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php
```

## Agent resume checklist

1. User creates 10 milestones (UI/REST) → agent assigns/creates issues to numbers.  
2. User enables Discussions → agent needs `create_discussion` tool or user creates discussions; comments via `discussion_comment_write` only after discussions exist.  
3. Update this file with real milestone numbers and issue/discussion counts.
