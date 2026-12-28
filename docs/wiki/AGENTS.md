---
title: "TechPlanner {{TYPE^}} LLM Wiki Agent Instructions"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-10-06
updated: 2026-10-06
---

# TechPlanner {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** TechPlanner
> **Scope:** TechPlanner-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **TechPlanner Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
qmd: "AGENTS"
issues: []
discussions: []
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to TechPlanner
- Pattern is TechPlanner-specific
- Decision only affects TechPlanner

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](index.md)
- [Project Wiki Agent Instructions](AGENTS.md)
- [Module Documentation](../README.md)


---

## Consolidato da `docs/no-ai-tool-scaffold-dirs.md`

---
title: No AI/tool scaffold directories in module tree
---

# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md — Rule 5](../../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realtà un sotto-albero del monorepo con le proprie convenzioni: `docs/` unica per la conoscenza riusabile, `bashscripts/` unica alla root del monorepo, `build/` unico per gli artefatti generati. Un secondo posto per la stessa categoria di contenuto è entropia, non struttura — se il tool lo rigenera, il `.gitignore` aggiornato lo tiene fuori dal tracking invece di doverlo ripulire ogni sessione.


---

## Consolidato da `docs/prompts/01.md`

 sbagliato !
 'address' => AddressSection::make('address')
                ->extraComponents([
                    ClientCoordinatesSection::make()
                        ->heading(__('techplanner::client.sections.coordinates.label'))
                        ->description(__('techplanner::client.sections.coordinates.description')),
                    View::make('techplanner::filament.forms.client-location-map')
                        ->viewData(static fn (?Model $record): array => [
                            'client' => $record,
                            'asset_base' => asset('assets/geo/assets'),
                        ])
                        ->columnSpanFull(),
                ]),
ogni indirizzo ha latitudine e longitudine e la mappa percio' dovevi migliorare AddressSection , e  ricorda che il modulo geo non dipende dal modulo techplanner e ci sono altri progetti che hanno il modulo geo  ma non il modulo techplannet, cerca di raggiungere la autocoscienza, di capire il perche' di capire il senso aumenta il tuo livello di padronanza , aumenta il tuo livello di confidenza, fa tutto con bmad + ecc + second brain + filament blueprint


--------------------
sbagliato !

  protected function setUp(): void
    {
        parent::setUp();
        // Passiamo una Closure a schema() per rispettare la firma di Filament\Schemas
        // Ogni indirizzo ha coordinate e mappa: la sezione le include di default.
        $this->schema(fn (): array => array_merge(
            $this->getFormSchema(),
            [
                CoordinatesSection::make(),
                View::make('geo::filament.forms.components.location-map')
                    ->viewData(static fn (?Model $record): array => [
                        'record' => $record,
                        'asset_base' => asset('assets/geo/assets'),
                    ])
                    ->columnSpanFull(),
            ],
            $this->extraComponents,
        ));
        $this->columns(3);
    }

per aggiungere le coordinate e la mappa dovevi intervenire in AddressItemEnum ! e  ricorda che il modulo geo non dipende dal modulo techplanner e ci sono altri progetti che hanno il modulo geo  ma non il modulo techplannet, cerca di raggiungere la autocoscienza, di capire il perche' di capire il senso aumenta il tuo livello di padronanza , aumenta il tuo livello di confidenza, fa tutto con bmad + ecc + second brain + filament blueprint



https://github.com/laraxot/module_techplanner_fila5/milestones ci devono essere minimo 10 milestone, e ogni milestone deve avere minimo 10 issues e 10 discussions

https://github.com/laraxot/base_techplanner_fila5/milestones ci devono essere minimo 10 milestone, e ogni milestone deve avere minimo 10 issues e 10 discussions
