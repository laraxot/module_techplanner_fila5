---
title: "TechPlanner Module Wiki Index"
type: index
module: TechPlanner
tags: [techplanner, wiki, index, client, device, appointment, planning]
created: 2026-06-06
updated: 2026-06-06
qmd: "techplanner module wiki index business domain client device appointment filament"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/7"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/8"
related:
  - ../../../../../docs/wiki/concepts/agent-bootstrap-compact.md
  - ../../../../../docs/wiki/skills/cursor-second-brain-max-workflow.md
  - ./concepts/techplanner-business-domain.md
  - ./concepts/ai-harness-techplanner-discipline.md
---

# TechPlanner Module LLM Wiki

Modulo **dominio business** del progetto: gestione clienti, dispositivi, appuntamenti, conformità e pianificazione tecnica.

## AI / second brain

- [ai-harness-techplanner-discipline](ai-harness-techplanner-discipline.md)
- [techplanner-business-domain](techplanner-business-domain.md) — **perché** del modulo
- [client-coordinate-editing-ux](client-coordinate-editing-ux.md) — UX e contratto di aggiornamento coordinate
- [last-appointment-purpose](last-appointment-purpose.md) — ultimo appuntamento + tipo via `controls.control_type`
- [client-map](client-map.md) — mappa clienti admin: cluster Leaflet, controlli UX, decisioni e trappole
- [second-brain-local-discipline](second-brain-local-discipline.md) — stub → canon Xot
- [cursor-second-brain-max-workflow](../../../../bashscripts/ai/wiki/skills/cursor-second-brain-max-workflow.md)

## QMD

```bash
bashscripts/docs/llm-wiki-qmd.sh search "TechPlanner client" -c tp-mod-techplanner-wiki -n 5 --files
```

## Struttura

| Cartella | Contenuto |
|----------|-----------|
| [concepts/](index.md#consolidato-da-docswikiconceptsindexmd) | Business logic, pattern Filament, harness |
| [entities/](index.md#consolidato-da-docswikientitiesindexmd) | Modelli core (Client, Device, Appointment) |
| [audits/](../audits/) | Report audit e quality gate |
| [../](../index.md) | Corpus sorgente legacy (`docs/` non-wiki) |

## Scopo operativo

1. **Client** come entità centrale — anagrafica, geo, contatti, uffici legali
2. **Device / Machine** — verifiche, scadenze, relation manager su Client
3. **Appointment** — pianificazione visite, partecipanti, worker
4. **Control** — controlli STI unificati e date di ultima verifica
5. **Filament admin** — risorse XotBase, widget mappa (Geo), enum in fillable

## Audit del modulo

- [techplanner-documentation-audit](../audits/techplanner-documentation-audit.md) — allineamento BMAD/ECC/second-brain e contratti del dominio.
- [seo-head-deep-verification](../audits/seo-head-deep-verification.md) — verifica SEO specifica del sito TechPlanner e Theme Two.
- [module-techplanner-audit](../audits/module-techplanner-audit.md) — audit del dominio e delle risorse Filament del modulo.
- [site-reaudit](../audits/site-reaudit.md) — sintesi del re-audit del sito live su 12 aspetti, correzioni e piano per priorita'.
- [gdpr-privacy-accessibility-audit](../audits/gdpr-privacy-accessibility-audit.md) — audit eseguito dal prompt GDPR, con sicurezza, form, lingue, cookie e WCAG.

## Regole

- [canonical-cms-url-contract](canonical-cms-url-contract.md) — URL CMS con `container0.index`/`container0.view`, mai path localizzati nei JSON.

## Source layer (evidence)

- [philosophy.md](philosophy.md)
- [models-and-relationships.md](../models-and-relationships.md)
- [filament-resources.md](../filament-resources.md)
- [using-geo-components.md](../using-geo-components.md)


---

## Consolidato da `docs/wiki/commands/INDEX.md`

---
title: "Commands Index — TechPlanner"
type: index
module: TechPlanner
tags: [techplanner, commands, index, qmd, phpstan, pest]
created: 2026-06-06
updated: 2026-06-06
qmd: "techplanner commands index qmd search phpstan pest test"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/9"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/10"
related:
  - ../concepts/ai-harness-techplanner-discipline.md
---

# Commands — TechPlanner

```bash
bashscripts/docs/llm-wiki-qmd.sh search "TechPlanner" -c tp-mod-techplanner-wiki -n 5 --files
cd laravel && ./vendor/bin/phpstan analyse --memory-limit=-1          # tutti i moduli (gate)
cd laravel && ./vendor/bin/phpstan analyse Modules/TechPlanner --memory-limit=-1
php artisan test --filter=TechPlanner
```

Gate qualità: vedi [phpstan-modules-zero-2026-06-06.md](../../../../../docs/wiki/memories/phpstan-modules-zero-2026-06-06.md)


---

## Consolidato da `docs/wiki/concepts/INDEX.md`

---
title: "TechPlanner Concepts Index"
type: index
module: TechPlanner
tags: [techplanner, concepts, index, wiki]
created: 2026-06-06
updated: 2026-06-06
qmd: "techplanner concepts index business domain ai harness second brain"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/7"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/8"
related:
  - ./techplanner-business-domain.md
  - ./ai-harness-techplanner-discipline.md
---

# Concepts — TechPlanner

| Pagina | Argomento |
|--------|-----------|
| [techplanner-business-domain.md](techplanner-business-domain.md) | Dominio business (SSoT perché) |
| [ai-harness-techplanner-discipline.md](ai-harness-techplanner-discipline.md) | Harness agenti modulo |
| [second-brain-local-discipline.md](second-brain-local-discipline.md) | Stub → canon Xot |
| [competitor-landscape.md](competitor-landscape.md) | Confronto FSM/CMMS e gap competitivo |
| [last-appointment-purpose.md](last-appointment-purpose.md) | Ultimo appuntamento: tipo intervento derivato da `controls.control_type` |
| [client-map.md](client-map.md) | Mappa clienti: cluster, controlli, fullscreen, permalink, trappole blade/asset |


## Resource schema contract

Ogni Resource concreta espone tre classi speculari nel proprio namespace: `Schemas/<Name>Form`, `Schemas/<Name>Infolist` e `Tables/<PluralName>Table`. Queste classi estendono rispettivamente `XotBaseResourceForm`, `XotBaseResourceInfolist` e `XotBaseResourceTable`; i componenti Filament sono usati nella composizione, mai come superclassi. `MailTemplateResource` mantiene così il filtro TechPlanner ma possiede il contratto UI localmente, senza dipendere dal resolver namespace di Notify.


---

## Consolidato da `docs/wiki/entities/INDEX.md`

---
title: "TechPlanner Entities Index"
type: index
module: TechPlanner
tags: [techplanner, entities, index, client, device, appointment, control]
created: 2026-06-06
updated: 2026-06-06
qmd: "techplanner entities index client device appointment models"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/7"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/8"
related:
  - ./client.md
  - ./device.md
  - ./appointment.md
  - ./control.md
---

# Entities — TechPlanner

| Entity | File |
|--------|------|
| Client (core) | [client.md](client.md) |
| Device / Verification | [device.md](device.md) |
| Appointment | [appointment.md](appointment.md) |
| Control / inspection | [control.md](control.md) |

Schema completo: [models-and-relationships.md](../models-and-relationships.md)


---

## Consolidato da `docs/wiki/memories/INDEX.md`

---
title: "Memories Index — TechPlanner"
type: index
module: TechPlanner
tags: [techplanner, memories, index, wiki]
created: 2026-06-06
updated: 2026-06-06
qmd: "techplanner memories index standing rules bugfix decisions"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/11"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/12"
related:
  - ../../../../../../docs/wiki/memories/INDEX.md
---

# Memories — TechPlanner

| Memoria | Scopo |
|---------|-------|
| [wiki-frontmatter-github-standing.md](wiki-frontmatter-github-standing.md) | **Obbligatorio** — `issues` + `discussions` su ogni `.md` wiki |

Indice root: [frontmatter-github-links-mandatory-standing.md](../../../../../docs/wiki/memories/frontmatter-github-links-mandatory-standing.md)


---

## Consolidato da `docs/wiki/readme.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-10-06
updated: 2026-10-06
qmd: "README"
issues: []
discussions: []
---

# TechPlanner Docs Wiki

This folder is the module's LLM wiki (docs/wiki). Use it to store synthesized, curated docs optimized for LLM ingestion.

Structure:
- raw/: original source docs
- wiki/: distilled summaries and canonical pages for LLM
- archived/: historical/obsolete docs

Use qmd to serve or convert these documents (https://github.com/tobi/qmd).


---

## Consolidato da `docs/wiki/rules/INDEX.md`

---
title: "Rules Index — TechPlanner"
type: index
module: TechPlanner
tags: [techplanner, rules, index, wiki]
created: 2026-06-06
updated: 2026-06-06
qmd: "techplanner rules index trigger map enum geo module"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/11"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/12"
related:
  - ../../../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md
---

# Rules — TechPlanner

Regole cross-cutting: [00-TRIGGER_MAP.md](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md) (root).

Frontmatter obbligatorio: [wiki-markdown-frontmatter-mandatory.md](../../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md).

Regole modulo-specifiche: da aggiungere qui quando emergono (enum fillable, Geo boundary).


---

## Consolidato da `docs/wiki/skills/INDEX.md`

---
title: "Skills Index — TechPlanner"
type: index
module: TechPlanner
tags: [techplanner, skills, index, wiki]
created: 2026-06-06
updated: 2026-06-06
qmd: "techplanner skills index second brain harness workflow"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/9"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/10"
related:
  - ../concepts/ai-harness-techplanner-discipline.md
  - ../../../../../../docs/wiki/skills/cursor-second-brain-max-workflow.md
---

# Skills — TechPlanner

Workflow sessione: [cursor-second-brain-max-workflow.md](../../../../../../docs/wiki/skills/cursor-second-brain-max-workflow.md)

Harness modulo: [ai-harness-techplanner-discipline.md](ai-harness-techplanner-discipline.md)
