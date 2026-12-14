---
title: "Quota GitHub del modulo raggiunta senza duplicare il lavoro di altri agenti"
status: review # proposed | in-progress | review | done | superseded
date: 2026-12-02
module: TechPlanner
related:
  - ../../prompts/01.md
  - ../../../../../Themes/Two/docs/stories/0011-public-pages-500-faq-cookie-profile-register.story.md
  - https://github.com/laraxot/module_techplanner_fila5/milestones
  - https://github.com/laraxot/module_techplanner_fila5/issues/24
qmd: "bmad story TechPlanner github milestones issues discussions quota doppioni partita IVA codice fiscale 404"
---

<!-- Il numero 0001 e' prenotato dal piano di un'altra sessione. -->

# Quota GitHub del modulo raggiunta senza duplicare il lavoro di altri agenti

## Context and Problem Statement

Il repository del modulo doveva avere almeno 10 milestone, ciascuna con almeno 10 issue e 10 discussion. Il 2026-12-02 un workflow del repository e un'altra sessione di agente stavano gia' creando milestone, issue e discussion, e la funzione Discussions era spenta. Come si raggiunge la quota senza moltiplicare i doppioni?

## Decision Drivers

- Non fermare ne' sovrascrivere il lavoro di altri.
- Repository pubblico: niente dettagli sfruttabili nei contenuti.
- Davanti ai doppioni solo azioni reversibili.
- L'elenco REST delle issue resta indietro di minuti dopo molte scritture: i conteggi si leggono via GraphQL.

## Considered Options

- Creare un secondo insieme di contenuti con uno script proprio.
- Attivare Discussions, lasciare pubblicare la coda gia' presente, chiudere le copie e verificare i conteggi.
- Fermare gli altri processi prima di procedere.

## Decision Outcome

Chosen: **attivare Discussions, pulire in modo reversibile e verificare**, perche' evita una seconda serie di doppioni senza toccare il lavoro altrui.

- Discussions attivate sul repository.
- 45 issue identiche (stesso titolo e corpo, stessa milestone, senza commenti) chiuse come `not planned`, con etichetta `duplicate` e milestone rimossa: si riaprono singolarmente.
- 4 discussion create da questa sessione prima di scoprire la coda (#271, #274, #277, #280) chiuse come doppioni.
- Mentre la coda pubblicava: casi limite di partita IVA e codice fiscale aggiunti a `tests/Feature/ClientDataQualityTest.php` (issue #24).
- La suite del modulo ha mostrato una pagina inesistente che rispondeva 500 invece di 404: corretta nel tema Two (story collegata).

### Consequences

- Good, because ogni milestone raggiunge la quota con un solo insieme di discussion aperte.
- Bad, because restano serie di milestone sovrapposte (per esempio M1-M5 in due varianti): unirle e' una decisione del titolare.
- Bad, because il workflow `TechPlanner roadmap coverage` non riconosce i titoli della coda: se riparte (avvio manuale, oppure push su `dev` di `bashscripts/github-ops/` o del suo file) puo' aggiungere circa 200 discussion e duplicare issue.

### Confirmation

- GitHub (GraphQL, 2026-12-02, dopo la fine della pubblicazione): 20 milestone, ognuna con almeno 10 issue e almeno 10 discussion collegate; nessun titolo di discussion ripetuto.
- Pest: `ClientDataQualityTest` 45 passati; suite del modulo 157 passati, 1 saltato; `composer harness:check` 43 passati.
- PHPStan sul modulo: nessun errore. Pint: passato.
- PHPMD su `app/Rules` e sul test: 2 avvisi `UnusedFormalParameter` sul parametro `$attribute`, richiesto dalla firma di `ValidationRule`.
- PHPInsights su `app/Rules`: punteggio di complessita' sotto soglia, su codice non modificato.

## Acceptance Criteria

- [x] Almeno 10 milestone, ciascuna con almeno 10 issue e 10 discussion.
- [x] Casi limite di partita IVA e codice fiscale coperti da test verdi.
- [ ] Tutti i gate dell'issue #24 verdi: mancano PHPMD e PHPInsights.
- [x] Modifiche committate nei repository del modulo e del tema Two (branch `dev`).
- [ ] Copia delle stesse modifiche nel repository base: non eseguita, un'altra sessione ci stava lavorando.
- Sprint key: non applicabile, il modulo non ha `docs/sprint-status.yaml`.

## Esito

Quota raggiunta e verificata. L'issue #24 resta aperta.

Decisioni aperte per il titolare:

- unire o chiudere le milestone sovrapposte;
- disattivare o allineare il workflow `TechPlanner roadmap coverage`;
- decidere se `00000000000` debba restare accettato come partita IVA.
