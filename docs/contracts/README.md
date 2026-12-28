---
title: "Contratti — modulo TechPlanner"
type: index
tags: [contracts, actions, techplanner]
created: 2026-11-24
updated: 2026-11-27
---

# Contratti del modulo TechPlanner

Cosa promettono le Action del dominio che scrivono dati, mandano mail o chiamano servizi esterni. Ogni invariante ha un
ID stabile; il group Pest la prova (`vendor/bin/pest Modules/TechPlanner/tests --group=<ID>`), «—» è debito dichiarato.
L'elenco dei contratti obbligatori del modulo è in `tests/Unit/Docs/ActionContractsTest.php`.

Leggili prima di chiamare, modificare o imitare un'Action del form di contatto o del geocoding. Formato:
`Modules/Xot/docs/rules/action-behavioral-contract.md`.

## Formato

Un file per Action, nome in kebab-case della classe, frontmatter `type: contract` e `action: "Modules\\TechPlanner\\Actions\\..."`,
e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con `@contract docs/contracts/<file>.md`. Template: [_template.md](_template.md).
Inventario machine-readable: [INDEX.md](README.md#consolidato-da-docscontractsindexmd); tabella di lavoro: [index.md](README.md#consolidato-da-docscontractsindexmd).

## Contratti di Action

- [SubmitContactFormAction](submit-contact-form-action.md) — POST del form: honeypot, validazione, esito in sessione.
- [DeliverContactMessageAction](deliver-contact-message-action.md) — archivia, inoltra, decide l'esito `Sent`/`Received`/`Failed`.
- [SendContactMessageAction](send-contact-message-action.md) — mail sincrona alla casella del titolare, oggetto fisso.
- [PurgeExpiredContactMessagesAction](purge-expired-contact-messages-action.md) — cancella i messaggi scaduti; inerte senza retention.
- [UpdateAllClientCoordinatesAction](update-all-client-coordinates-action.md) — geocodifica con Google i clienti senza coordinate.

## Harness minimo: ownership, evidenza e recupero (2026-11-27)

I contratti di **module_techplanner_fila5** restano accanto alle Action, interfacce o superfici di questo package; root e Xot definiscono lo standard, non copiano le promesse. Un contratto comportamentale esplicita **Input, Output, Invarianti, Effetti collaterali, Errori, Non fa**; ogni ID di invariante punta a un group Pest effettivo oppure segnala `non dimostrata`. Se esiste la classe, il docblock deve rimandare al file con `@contract` e `@see`; per temi senza classi PHP non inventare Action/contratti.

- [Standard Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md) · [runbook ECC/Second Brain](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md).
- **BMAD**: prima di cambiare una promessa, fissa nella story owner scope, esclusioni, evidenza e approvazioni richieste.
- **ECC**: i marker di merge rendono invalido l'indice; citare una suite non significa averla eseguita. Distingui `pass`, `fail`, `non eseguito` e registra il debito in [rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Consolidato da `docs/contracts/INDEX.md`

---
title: "INDEX contratti — TechPlanner"
type: index
module: TechPlanner
status: active
created: 2026-11-27
updated: 2026-11-27
qmd: "techplanner contracts index machine readable"
---

# TechPlanner behavioral contract index

Inventario machine-readable dei contratti di comportamento del modulo **TechPlanner**.
Ogni file `type: contract` in questa cartella e' elencato qui; la tabella di lavoro
e le coperture dei group Pest sono in [index.md](README.md#consolidato-da-docscontractsindexmd).

## Contratti

- [deliver-contact-message-action](deliver-contact-message-action.md)
- [purge-expired-contact-messages-action](purge-expired-contact-messages-action.md)
- [send-contact-message-action](send-contact-message-action.md)
- [submit-contact-form-action](submit-contact-form-action.md)
- [update-all-client-coordinates-action](update-all-client-coordinates-action.md)

## Autore

Usa lo standard di authoring Xot `Modules/Xot/docs/contracts/contract-authoring-standard.md`
e il template [_template.md](_template.md). Il comportamento legacy e' documentato cosi'
com'e' e non e' un modello per codice nuovo.


---

## Consolidato da `docs/contracts/index.md`

---
title: "Indice operativo dei contratti — TechPlanner"
type: index
module: TechPlanner
status: active
updated: 2026-11-27
---

# Indice operativo dei contratti — TechPlanner

Registro dei contratti `type: contract` presenti in questa cartella (ADR 0012 di Xot). Ogni file ha le sei sezioni
canoniche (`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`) e il marker `action:`; la classe
implementatrice rimanda al file con `@contract docs/contracts/<file>.md`. Copertura = invarianti il cui group Pest
esiste davvero in `tests/` del modulo. Comandi da `laravel/`; un gruppo = una promessa:
`vendor/bin/pest Modules/TechPlanner/tests --group=<ID>`.

## Form di contatto

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| SubmitContactFormAction | [submit-contact-form-action](submit-contact-form-action.md) | `Modules\TechPlanner\Actions\Contact\SubmitContactFormAction` | `TP-CONTACT-SUBMIT-INV-1..4` | 4/4 | `vendor/bin/pest Modules/TechPlanner/tests --group=TP-CONTACT-SUBMIT-INV-1` |
| DeliverContactMessageAction | [deliver-contact-message-action](deliver-contact-message-action.md) | `Modules\TechPlanner\Actions\Contact\DeliverContactMessageAction` | `TP-CONTACT-DELIVER-INV-1..6` | 6/6 | `vendor/bin/pest Modules/TechPlanner/tests --group=TP-CONTACT-DELIVER-INV-1` |
| SendContactMessageAction | [send-contact-message-action](send-contact-message-action.md) | `Modules\TechPlanner\Actions\Contact\SendContactMessageAction` | `TP-CONTACT-SEND-INV-1..3` | 3/3 | `vendor/bin/pest Modules/TechPlanner/tests --group=TP-CONTACT-SEND-INV-1` |
| PurgeExpiredContactMessagesAction | [purge-expired-contact-messages-action](purge-expired-contact-messages-action.md) | `Modules\TechPlanner\Actions\Contact\PurgeExpiredContactMessagesAction` | `TP-CONTACT-PURGE-INV-1..3` | 2/3 | `vendor/bin/pest Modules/TechPlanner/tests --group=TP-CONTACT-PURGE-INV-1` |

## Clienti

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| UpdateAllClientCoordinatesAction | [update-all-client-coordinates-action](update-all-client-coordinates-action.md) | `Modules\TechPlanner\Actions\UpdateAllClientCoordinatesAction` | `TP-CLIENT-GEOCODE-INV-1..2` | 0/2 | — |

## Note

- L'inventario machine-readable e' [INDEX.md](README.md#consolidato-da-docscontractsindexmd); il formato e' descritto in [README.md](README.md) e il template in [_template.md](_template.md).
- Le decisioni dietro i contratti stanno in [../adr/](../adr/README.md#consolidato-da-docsadrindexmd) (soprattutto 0003 per il form di contatto).
