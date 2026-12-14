# TechPlanner module docs index

Indice unico per `Modules/TechPlanner/docs/`. Nessun file esistente è stato rinominato o cancellato: questo file organizza solo i link.

Per la conoscenza "second brain" orientata AI (frontmatter, tag, qmd) vedi [wiki/index.md](wiki/index.md) — quello resta l'indice canonico per l'harness AI. Questo `index.md` è l'indice umano/di navigazione per l'intero albero `docs/`.

## Start here

- [README.md](README.md) - overview di business del modulo (clienti, appuntamenti, dispositivi, compliance)
- [models-and-relationships.md](models-and-relationships.md) - struttura dati e relazioni principali
- [roadmap.md](roadmap.md) - piano di sviluppo e completamento
- [changelog.md](changelog.md) - changelog del modulo

## Uso e rilascio

- [manual/manuale-uso.md](manual/manuale-uso.md) - manuale d'uso con screenshot, per ruolo (anche in [PDF](manual/manuale-uso.pdf))
- [../../../../docs/audit/RELEASE.md](../../../../docs/audit/RELEASE.md) - rilascio in produzione: checklist, procedura, ritorno indietro
- [../../../../docs/handoff/riepilogo-sessione.md](../../../../docs/handoff/riepilogo-sessione.md) - riepilogo per riprendere il lavoro
- [stories/0011-production-readiness.story.md](stories/0011-production-readiness.story.md) - ruoli, cestino, scadenze, qualità dati
- [../../../Themes/Two/docs/seo/posizionamento-google.md](../../../Themes/Two/docs/seo/posizionamento-google.md) - SEO del sito sottana.com

## Filosofia e principi

- [concepts/vision-and-philosophy.md](concepts/vision-and-philosophy.md) - **canonico**: filosofia/visione v2.0 (sintetizza le precedenti)
- [concepts/philosophy.md](concepts/philosophy.md) - purpose e design principles del modulo (conciso)
- [concepts/philosophy-complete.md](concepts/philosophy-complete.md) - filosofia estesa precedente (logica, religione, politica, zen)
- [concepts/filosofia-modulo-techplanner.md](concepts/filosofia-modulo-techplanner.md) - versione italiana originale (pre-vision v2.0)
- [companysection-philosophy.md](companysection-philosophy.md) - filosofia del componente CompanySection

## Architettura e regole XotBase

- [concepts/xotbase-never-extend-filament.md](concepts/xotbase-never-extend-filament.md) - regola: mai estendere Filament\*, sempre XotBase*
- [architecture/non-compliant-relationmanagers-audit.md](architecture/non-compliant-relationmanagers-audit.md) - audit RelationManager non conformi
- [no-ai-tool-scaffold-dirs.md](no-ai-tool-scaffold-dirs.md) - niente directory di scaffold per tool AI nell'albero del modulo
- [independent-repo-upstream.md](independent-repo-upstream.md) - repo indipendente TechPlanner, tracking upstream

## Modelli e dati

- [models/model-fillable-enum-pattern.md](models/model-fillable-enum-pattern.md) - pattern fillable con enum
- [models/addressitemenum-migration-pattern.md](models/addressitemenum-migration-pattern.md) - pattern di migrazione per AddressItemEnum
- [models/address-item-enum-integration.md](models/address-item-enum-integration.md) - integrazione AddressItemEnum nel modulo
- [models/company-enum-integration.md](models/company-enum-integration.md) - guida integrazione CompanyEnum
- [models/nestedset-migration-best-practices.md](models/nestedset-migration-best-practices.md) - best practice migrazioni NestedSet
- [models/enums-in-fillable-best-practices.md](models/enums-in-fillable-best-practices.md) - approccio professionale enum in fillable
- vedi "Storico / da consolidare" per `models/dynamic-fillable-enums.md` e `models/dynamic-fillable-enums.md`

## Filament: resources e componenti UI

- [filament-resources.md](filament-resources.md) - overview risorse Filament del modulo
- [filament-resources/appointment-resource.md](filament-resources/appointment-resource.md) - dettaglio AppointmentResource
- [filament/relation-managers-setup.md](filament/relation-managers-setup.md) - setup relation manager
- [filament/components/xotbasesection-errors.md](filament/components/xotbasesection-errors.md) - errori comuni XotBaseSection e soluzioni
- [filament/config-icon-key-analysis.md](filament/config-icon-key-analysis.md) - analisi chiave `icon` mancante in config.php
- [filament/content-blocks.md](filament/content-blocks.md) - gestione content block (Filament Builder)

### Compatibilità Filament (versioni)

- [filament-5x-compatibility.md](filament-5x-compatibility.md)
- [filament-4x-compatibility.md](filament-4x-compatibility.md)
- [filament-v4-upgrade-notes.md](filament-v4-upgrade-notes.md)

### AddressSection / ContactColumn

- [filament/addresssection-implementation.md](filament/addresssection-implementation.md)
- [address-contact-columns-plan.md](address-contact-columns-plan.md) - piano
- [address-contact-columns-implementation-complete.md](address-contact-columns-implementation-complete.md) - implementazione completata
- [filament/contacts-column-implementation.md](filament/contacts-column-implementation.md) - implementazione colonna contatti
- [filament/contacts-column-implementation-complete.md](filament/contacts-column-implementation-complete.md) - implementazione completata
- [filament/contacts-column-error-fix.md](filament/contacts-column-error-fix.md) - fix errore colonna contatti

### CompanySection

- [filament/company-section.md](filament/company-section.md) - pattern campi aziendali riusabili
- [filament/companysection-implementation-complete.md](filament/companysection-implementation-complete.md) - implementazione completata

## Mappe e componenti Geo

- [using-geo-components.md](using-geo-components.md) - utilizzo componenti Geo
- [genera-mappa-manuale.md](genera-mappa-manuale.md) - generazione manuale mappa statica
- [mappa-statica-contatti.md](mappa-statica-contatti.md) - mappa statica pagina contatti
- [refactoring/client-coordinate-actions.md](refactoring/client-coordinate-actions.md) - refactor bulk action coordinate client
- vedi "Storico / da consolidare" per `refactoring/refactoring-update-coordinates.md`

## Refactoring

- [refactoring/client-address-enum-migration.md](refactoring/client-address-enum-migration.md) - refactoring tabella Client con AddressItemEnum
- [refactoring/client-coordinate-actions.md](refactoring/client-coordinate-actions.md) - refactor bulk action coordinate

## Qualità del codice e PHPStan

- [phpstan/phpstan-level-10-compliance.md](phpstan/phpstan-level-10-compliance.md) - stato compliance Level 10
- [phpstan/phpstan-compliance-status.md](phpstan/phpstan-compliance-status.md) - stato compliance (aggiornamento più recente)
- [phpstan/phpstan-compliance.md](phpstan/phpstan-compliance.md) - stato compliance
- [phpstan/phpstan-complete-fixes.md](phpstan/phpstan-complete-fixes.md) - riepilogo fix completati
- [phpstan/phpstan-fixes-implemented.md](phpstan/phpstan-fixes-implemented.md) - fix implementati
- [phpstan/phpstan-errors-analysis.md](phpstan/phpstan-errors-analysis.md) - analisi errori
- [phpstan/phpstan-widget-formschema-and-pest-bridge-fixes.md](phpstan/phpstan-widget-formschema-and-pest-bridge-fixes.md) - fix widget formSchema e bridge Pest
- [dry-kiss-improvements.md](dry-kiss-improvements.md) - miglioramenti DRY + KISS
- [clean-code-violation-fix.md](clean-code-violation-fix.md) - fix violazione clean code (UpdateCoordinates action)
- vedi "Storico / da consolidare" per i report qualità generici (`code-quality-improvement-report.md`, `code-quality-report.md`, `quality-analysis-report.md`)

## Testing

- [testing/testing-guide.md](testing/testing-guide.md) - guida ai test del modulo
- [testing/testing-rules.md](testing/testing-rules.md) - riepilogo regole di test
- [testing/pest-testing-guide.md](testing/pest-testing-guide.md) - guida Pest specifica

## Troubleshooting e fix puntuali

- [troubleshooting.md](troubleshooting.md) - guida troubleshooting generale
- [homepage-issues-analysis.md](homepage-issues-analysis.md) - analisi problemi homepage
- [legal-representatives-relationship-fix.md](legal-representatives-relationship-fix.md) - fix relazione Legal Representatives
- [memory-optimization-summary.md](memory-optimization-summary.md) - riepilogo ottimizzazione memoria

## Compliance, notifiche, contenuti

- [gdpr-compliance-analysis.md](gdpr-compliance-analysis.md) - analisi e raccomandazioni GDPR
- [client-notifications.md](client-notifications.md) - aggiornamenti gestione client/notifiche
- [mail-template-translations.md](mail-template-translations.md) - traduzioni template email
- [api-reference.md](api-reference.md) - riferimento API del modulo
- [competitive-analysis-field-controls.md](competitive-analysis-field-controls.md) - analisi competitiva controlli da campo (2026-11)

## Roadmap collegate

- [blog-replication.md](blog-replication.md) - roadmap replica pagina blog

## Second brain / wiki AI

- [wiki/index.md](wiki/index.md) - indice wiki AI (concepts, entities, rules, skills, memories)
- [wiki/concepts/INDEX.md](wiki/concepts/INDEX.md)
- [wiki/entities/INDEX.md](wiki/entities/INDEX.md)
- [wiki/rules/INDEX.md](wiki/rules/INDEX.md)
- [wiki/skills/INDEX.md](wiki/skills/INDEX.md)
- [wiki/memories/INDEX.md](wiki/memories/INDEX.md)
- [wiki/commands/INDEX.md](wiki/commands/INDEX.md)
- [wiki/log.md](wiki/log.md)

## BMAD

- [stories/0001-docs-index-audit.story.md](stories/0001-docs-index-audit.story.md) - story dell'audit che ha prodotto questo indice
- [stories/0003-mobile-ux-pass.story.md](stories/0003-mobile-ux-pass.story.md) - UX da telefono: tabelle a card corte, durata chiamata numerica, cliente per nome nei dispositivi
- [stories/0004-blade-i18n-no-hardcoded-text.story.md](stories/0004-blade-i18n-no-hardcoded-text.story.md) - niente testi fissi nelle Blade: chiavi `techplanner::` in it, en, de, es, numeri e residui

## Storico / da consolidare

File non cancellati/rinominati (per policy) ma sovrapposti o superati da altri documenti in questa lista. Da rivedere in un task dedicato di consolidamento, non in questo audit.

- [index.md](index.md) - redirect a questo `index.md` (stub)
- `concepts/PHILOSOPHY.md` → rinominato `concepts/vision-and-philosophy.md`; `filosofia_modulo_techplanner.md` → `concepts/filosofia-modulo-techplanner.md`; `filament_v4_upgrade_notes.md` → `filament-v4-upgrade-notes.md`; 7 file `phpstan-*` → `phpstan/`; 3 report qualità → `audits/`
- [models/dynamic-fillable-enums.md](models/dynamic-fillable-enums.md) - mantenuto; `models/dynamic_fillable_enums.md` (versione obsoleta) rimosso
- [audits/code-quality-improvement-report.md](audits/code-quality-improvement-report.md), [audits/code-quality-report.md](audits/code-quality-report.md), [audits/quality-analysis-report.md](audits/quality-analysis-report.md) - tre report di qualità del codice sovrapposti, snapshot in date diverse (in `audits/`)
- [phpstan-compliance.md](phpstan/phpstan-compliance.md), [phpstan-compliance-status.md](phpstan/phpstan-compliance-status.md), [phpstan-level-10-compliance.md](phpstan/phpstan-level-10-compliance.md), [phpstan-complete-fixes.md](phpstan/phpstan-complete-fixes.md), [phpstan-fixes-implemented.md](phpstan/phpstan-fixes-implemented.md), [phpstan-errors-analysis.md](phpstan/phpstan-errors-analysis.md) - sei documenti PHPStan sovrapposti nel tempo; `phpstan-compliance-status.md` risulta l'aggiornamento più recente
- [filament/contacts-column-implementation.md](filament/contacts-column-implementation.md), [filament/contacts-column-implementation-complete.md](filament/contacts-column-implementation-complete.md), [filament/contacts-column-error-fix.md](filament/contacts-column-error-fix.md) - sequenza piano/completamento/fix sulla stessa feature, sovrapposti
- [refactoring/refactoring-update-coordinates.md](refactoring/refactoring-update-coordinates.md) vs [refactoring/client-coordinate-actions.md](refactoring/client-coordinate-actions.md) - stesso refactor (bulk update coordinate), documentato due volte

## Note

- Standard filename: minuscolo, trattini, niente date nel nome. `README.md` e `CHANGELOG.md` restano maiuscoli. I file con `_` sono stati normalizzati.
- Non creare nuovi moduli/temi per la sola documentazione: le story BMAD di questo modulo vivono in `Modules/TechPlanner/docs/stories/`.
