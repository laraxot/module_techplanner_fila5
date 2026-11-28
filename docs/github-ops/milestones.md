# GitHub milestones — TechPlanner (second brain)

**Updated:** 2026-11-28  
**Repo:** `laraxot/module_techplanner_fila5`

## RCA (why only 2 milestones was a serious gap)

| Layer | What existed | What was missing |
|---|---|---|
| Quality | Milestone *Harness docs standardization*, *PHPStan level 10 zero errori* | Product phases from `docs/roadmap.md` |
| Board | Epic #2 text-only M0–M3 | Child issues + phase milestones |
| Tooling | Labels BMAD/ECC; `issue_write` can *assign* milestone N | No MCP `create_milestone`; agents cannot invent phase containers |

**Root cause:** milestones were used only for **harness/quality gates**, never as **release phase containers** for domain work (visite → asset → reporting). That made the repo look “almost done” while competitive FSM gaps remained untracked.

This is a **process/modeling error**, not a GitHub platform failure.

## Target milestone map (create in UI or REST)

Create these if missing (titles exact for search):

1. **M0 — Quality gates always-on**  
   Absorb / link: current *Harness docs standardization*, *PHPStan level 10 zero errori*, issues #3 #4 #5.  
   Exit: CI PHPStan+Pest green on `dev`; contracts invariants demonstrated or explicit debt.

2. **M1 — Ciclo di vita visite (P1)**  
   Issues: #13 promemoria, #14 rapportino, #15 appointment potenziato.  
   Exit: reminder path + rapportino PDF/firma + appointment outcome linked to controls.

3. **M2 — Pianificazione e asset (P2)**  
   Issues: #16 dispatch, #17 storico device, #18 checklist.  
   Exit: worker agenda usable; device history; structured checklists by control type.

4. **M3 — Reporting e KPI (P2/P3)**  
   Issues: #19 KPI, #20 export audit-ready.  
   Exit: measurable ops metrics + audit export path.

Existing milestones #1 and #2 may remain as **sub-gates under M0** or be renamed; do not delete open work blindly.

## REST create (when token has `issues` write)

```http
POST /repos/laraxot/module_techplanner_fila5/milestones
{
  "title": "M1 — Ciclo di vita visite (P1)",
  "state": "open",
  "description": "Promemoria Notify, rapportino PDF/firma, appointment esito+controls. Source: docs/roadmap.md P1."
}
```

Repeat for M0/M2/M3. Then `PATCH` issues with `"milestone": <number>`.

## ECC evidence commands

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/TechPlanner --memory-limit=-1
./vendor/bin/pest Modules/TechPlanner/tests
# contracts governance (host):
./vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php
```

## Similar-error scan (org pattern)

Any laraxot module that has **only** PHPStan/docs milestones and a rich `docs/roadmap.md` without phase milestones has the **same root cause**. Fix pattern: roadmap § → milestone titles → child issues under epic → assign milestone numbers → mirror in `docs/github-ops/`.
