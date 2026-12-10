---
title: "Tracking GitHub 10 milestone x 10 issue x 10 discussion sul repo base, con un secondo scrittore attivo"
status: review
date: 2026-12-02
module: TechPlanner
decision-makers:
  - titolare del repository
related:
  - ../../prompts/01.md
qmd: "bmad story github milestone issue discussion label seed concorrenza agenti idempotenza listing REST ritardo indice ricerca"
---

# Tracking GitHub: requisito raggiunto collegando il lavoro di due scrittori

## Context and Problem Statement

Il repository `laraxot/base_techplanner_fila5` deve avere almeno 10 milestone, ognuna con almeno 10 issue e 10 discussion.
Durante l'applicazione del piano (`_bmad-output/plan-github-milestones-issues-discussions.md`) un secondo scrittore popolava lo stesso repository.
Come si raggiunge il requisito senza creare doppioni?

## Decision Drivers

- Il repository e' pubblico: ogni scrittura e' visibile subito.
- Il lavoro altrui non si cancella e non si riscrive senza il titolare.
- Una riesecuzione non deve creare nulla due volte.

## Considered Options

- Continuare a creare issue e discussion dal manifest.
- Fermare le creazioni e, quando l'altro scrittore e' fermo, collegare quanto esiste con sole operazioni aggiuntive o reversibili.
- Ritirare tutto quanto creato da questa esecuzione.

## Decision Outcome

Chosen: **fermare le creazioni e collegare l'esistente**, perche' l'altro scrittore ha poi creato issue e discussion per tutte le 13 milestone.

Passi:

1. Seeding fermato a 20 issue su 67 (m1: 2, m2: 10, m3: 8), 0 discussion.
2. Annullate le scritture sbagliate: link aggiunto alle milestone 5-7 altrui, 13 issue assegnate sotto temi diversi; chiuse le milestone 8-10, allora vuote.
3. L'altro scrittore ha riempito anche 8-10 (10 issue e 10 discussion ciascuna) e creato in tutto 130 discussion.
4. Dopo oltre 10 minuti senza nuovi elementi, `_bmad-output/github-seed/link.py apply`: riaperte 8-10; issue 13, 16, 20, 21, 23, 42, 45 di nuovo nella 10; label `ms-q11`...`ms-q13` create; 132 discussion etichettate secondo la milestone citata nel testo (41 spostata su `ms-q06`, 6 su `ms-q07`); link `Discussioni:` aggiunto alle milestone 5, 6, 7, 11, 12, 13.

Le label seguono il **numero** della milestone, non il "Qn" del titolo (esistono due Q8, Q9, Q10).

### Stato verificato alle 17:12 UTC

| Milestone | Issue | Titoli distinti | Discussion |
|-----------|-------|-----------------|------------|
| 1 | 19 | 15 | 14 |
| 2 | 29 | 20 | 10 |
| 3 | 27 | 18 | 10 |
| 4 | 21 | 15 | 14 |
| 5 | 19 | 10 | 10 |
| 6 | 19 | 10 | 11 |
| 7 | 20 | 10 | 11 |
| 8 | 10 | 10 | 10 |
| 9 | 10 | 10 | 10 |
| 10 | 17 | 14 | 14 |
| 11 | 20 | 10 | 10 |
| 12 | 19 | 10 | 10 |
| 13 | 20 | 10 | 10 |

### Consequences

- Good, because 13 milestone aperte superano la soglia, anche contando solo i titoli distinti.
- Bad, because restano 88 issue con titolo ripetuto, tutte dell'altro scrittore.
- Bad, because due milestone portano Q8, due Q9, due Q10.
- Bad, because la pagina pubblica filtrata per label si aggiorna in ritardo: le label messe verso le 16:23 UTC erano incomplete alle 16:42 e complete alle 17:04; quelle messe tra le 17:07 e le 17:12 erano incomplete subito dopo.
- Bad, because `.github/workflows/stale.yml` marca le issue dopo 30 giorni di inattivita' e le chiude dopo altri 5.

### Confirmation

- `python3 -I _bmad-output/github-seed/link.py selftest`: ok.
- `... link.py verify`: exit 0, "ok: 13 open milestones".
- `... link.py dry` dopo l'applicazione: 0 scritture.
- Pagine pubbliche filtrate: **non ancora confermate** (ritardo dell'indice).
- `seed.py verify` non vale piu': controlla per "Qn" e non per numero di milestone.
- Revisione del workflow `bmad-build-auto` (step 4): non eseguita.
- Pest e PHPStan: non eseguiti, il lavoro tocca solo GitHub, `_bmad-output/` e questo file.

## Claim

| Chi | Cosa | Stato |
|-----|------|-------|
| Agente (Claude Sonnet 5.5) | milestone sul repo base | rilasciato 2026-12-02 |

## Aperto, decide il titolare

1. Chiudere come `duplicate` le 88 copie con titolo ripetuto.
2. Rinominare le milestone 11-13 in Q11-Q13.
3. Titolo della issue 83: suona come un'esposizione accertata, il testo chiede una verifica.
4. Esentare queste issue da `stale.yml`.

## Acceptance Criteria

- [x] Almeno 10 milestone aperte, ognuna con almeno 10 issue
- [x] Almeno 10 discussion per milestone, con label della milestone e link nella descrizione
- [ ] Pagine pubbliche filtrate complete
- [x] Una seconda passata di collegamento non scrive nulla
- [x] Nessuna menzione, IP, email o percorso assoluto nelle 20 issue create da questa esecuzione

## GitHub (tracciamento)

- Milestone: https://github.com/laraxot/base_techplanner_fila5/milestones
- Issue create da questa esecuzione: https://github.com/laraxot/base_techplanner_fila5/issues/135 (e 136, 137, 139-141, 143-145, 147-149, 151, 152, 154-156, 158-160)
- Discussion sul coordinamento tra agenti (dell'altro scrittore): https://github.com/laraxot/base_techplanner_fila5/discussions/411

## Esito

Requisito raggiunto sui conteggi; in attesa dell'indice di ricerca di GitHub per le pagine filtrate. Nessun commit e nessun push.

---

— Agente (Claude Sonnet 5.5)
