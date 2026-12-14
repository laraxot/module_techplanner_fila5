---
title: "Clienti dall'export del gestionale di fatturazione: xlsx unificato, email mancanti, nuovi campi"
type: story
module: TechPlanner
status: in-progress
updated: 2026-12-14
issue: 429
tags: [clients, import, xlsx, fatturazione, email, dedup, data-quality]
related:
  - ../adr/0006-client-module-owns-site-identity.md
  - ../../app/Models/Client.php
---

# Clienti dall'export del gestionale di fatturazione

## Scopo

Richiesta di Marco (2026-12-14): aggiornare la tabella `clients` con l'estrazione del sistema di fatturazione. Prima un xlsx
unificato dei due export, poi per ogni cliente: email mancante trovata → c'è già nel DB? se no, c'è uno studio allo stesso
indirizzo? se no, c'è un nome simile (scritto in modo diverso)? Ipotizzare nuovi campi e relazioni.

**Dati personali**: export e risultati stanno solo in `laravel/storage/xlsx` (in `.gitignore`). In repository, issue e wiki
vanno solo conteggi e metodo, mai nomi, email o partite IVA.

## Passo 1 — xlsx unificato (fatto)

Script `laravel/storage/xlsx/unifica-clienti.php` (locale, accanto ai dati; si rilancia sui prossimi export) →
`storage/xlsx/clienti-unificato-<data export più recente>.xlsx`, fogli: Clienti, Variazioni lug-dic, Anomalie,
Campi e relazioni proposti, Fonti.

### Cosa dicono i dati (export 27-07-2026: 569 righe, 26 colonne; 14-12-2026: 581 righe, 17 colonne)

- Dicembre = luglio + 12 clienti nuovi, nessuno tolto; 41 variazioni di campo (email 11, PEC 9, note, SDI, comune...).
- Allineamento: 557 per P.IVA, 6 per codice fiscale, 6 per denominazione+CAP. Il nome da solo non è una chiave: ci sono
  omonimi veri (due società con la stessa denominazione in comuni diversi).
- **Email mancante in 168 clienti su 581.** Altre 18 righe hanno più email nella stessa cella; 18 email aggiuntive stanno
  solo nelle note (amministrazione, dottore, segreteria, mail vecchie «= studio chiuso»).
- Colonne di luglio assenti a dicembre (termini di pagamento, sconto, lettera d'intento): tutte a valore di default.
- «Note indirizzo» non è un indirizzo: contiene lo **stato dell'anagrafica** (cessato, non usare, vecchia intestazione,
  cambio ragione sociale, ceduto a…), il **rimando a un altro cliente** («fatturare a», «vedi», «poi»), **istruzioni di
  fatturazione** (no proforma, copia su PEC, assegno) e la **sede operativa** quando lo studio non è all'indirizzo fiscale.
- «Note» contiene P.IVA finite nel campo sbagliato, persone con ruolo e telefono, cambi di intestazione con data.
- Validazioni: 2 P.IVA non valide (12 cifre / checksum), 1 codice fiscale con carattere di controllo errato, 11 senza P.IVA,
  33 senza né SDI né PEC, 4 CAP non validi; su elenco ISTAT (modulo Geo, 7904 comuni) 1 provincia incoerente col CAP, 1
  sede operativa con provincia sbagliata, 1 CAP di un altro comune, 1 nome di comune non ISTAT. 497 comuni risolti al codice ISTAT
  (gli altri sono frazioni).
- Tabella `clients` oggi: 852 righe, 318 con email, 165 con PEC, 309 `business_closed`. Mancano SDI, stato anagrafica,
  successore, intestatario fattura; `legal_offices`, `legal_representatives`, Geo `addresses` e Notify `contacts` esistono ma sono vuote.

### Metodo (per non perdere precisione)

- Valori correnti = export più recente; campi solo di luglio conservati; email tolte a dicembre in una colonna a parte
  (sono candidate per le email mancanti).
- Ogni valore estratto dalle note sta in una colonna sua, accanto al testo originale: niente viene riscritto.
- Ogni parser verificato rileggendo l'xlsx prodotto contro le note originali (stati, rimandi, sedi, etichette «Studio:»).
- Province/CAP controllati sull'elenco ISTAT, non sulla maggioranza dei dati (i prefissi 330xx sono condivisi da UD e PN).

## Passo 2 — confronto con il DB (fatto, sola lettura)

Script `laravel/storage/xlsx/abbina-clienti-db.php` (avvia Laravel, legge `tech_planner.clients`, non scrive niente) →
`storage/xlsx/abbinamento-clienti-db-<data>.xlsx`, fogli: Riepilogo, Email, Abbinamento, Email dal DB, Conflitti, DB non abbinati.

### Cosa si è scoperto

- **Nel DB una riga è uno studio (sede operativa), nel gestionale una riga è un intestatario di fattura**: 54 P.IVA compaiono
  su 2-3 righe del DB con indirizzi diversi (lo stesso dentista in più studi), 35 di quei gruppi con sedi chiuse. Un cliente del
  gestionale può quindi abbinarsi a più studi; l'email va sugli studi aperti.
- Le due anagrafiche condividono solo 299 P.IVA: il DB ha 231 righe con P.IVA assente dal gestionale (168 chiuse: ex clienti),
  il gestionale 271 P.IVA assenti dal DB. 151 clienti abbinati per email/indirizzo non hanno la P.IVA nel DB (si può completare).
- P.IVA del DB importate come numero: zeri iniziali persi (10, 9 e 4 cifre); normalizzate a 11 cifre prima del confronto.
- 11 P.IVA differiscono per una cifra o due cifre scambiate: il checksum dice quale è giusta (10 il gestionale, 1 il DB).
- 18 email sono usate da due righe del gestionale (vecchia/nuova intestazione, gruppi): da sole valgono MEDIA, non ALTA.

### Livelli (in ordine; il primo che risponde decide)

| Livello | Confidenza |
|---|---|
| P.IVA (11 cifre) o codice fiscale | ALTA |
| email già nel DB (`email`, `pec`, note) non condivisa | ALTA |
| email già nel DB ma condivisa con un'altra intestazione | MEDIA |
| P.IVA con un refuso + stesso indirizzo o nome | ALTA |
| stesso indirizzo (via normalizzata + civico, anche con lettera o interno diversi, + CAP o comune) e nome simile | ALTA |
| stesso indirizzo e una parola del nome in comune (cognome, sigla, nome compatto «Sana-Dent» = «Sanadent») | MEDIA |
| stesso indirizzo ma altro nome (studio condiviso o subentro) | BASSA, da verificare |
| nome uguale (token, ordine indifferente) + stesso comune/CAP | MEDIA |
| nome contenuto o molto simile + stesso comune/CAP | MEDIA |
| stessa via e comune, civico diverso, parola del nome in comune | BASSA, da verificare |
| solo nome simile (Jaccard sui token, Jaro-Winkler, refusi di una lettera) | BASSA, da verificare |

Nomi: via titoli e forme (Dott., Dr., Dott.ssa, Studio Dentistico, Ambulatorio, Srl/S.r.l./STP…), accenti e apostrofi.
Ogni regola è stata rivista a mano sui casi reali: un nome di battesimo in comune non basta mai (omonimi veri esistono).

### Risultato (2026-12-14)

581 clienti del gestionale: 515 abbinati (ALTA 447, MEDIA 27, BASSA 41 da verificare), 66 senza abbinamento.
Email del gestionale: 248 già nel DB, 224 mancanti → 94 da impostare come email (lo studio non ne ha), 73 da aggiungere come
aggiuntive, 20 da verificare (abbinamento incerto), 7 su studi chiusi, 4 tolte dal gestionale a dicembre, 26 di clienti non
trovati nel DB. 24 clienti senza email nel gestionale hanno email/PEC nel DB (si può completare il gestionale).

## Passo 3 — import nel DB (fatto, 2026-12-14)

Richiesta di Marco: «non devi perdere nulla della tabella clients»; importare i clienti mancanti, le email e gli altri dati mancanti.

### Sicurezza

- Backup prima di tutto: `storage/xlsx/backup/clients-before-<ts>.json` (clients, legal_offices, contacts) e `.sql` (mysqldump);
  piano applicato e id dei nuovi clienti nella stessa cartella (permessi 600, gitignored).
- Migrazione **solo additiva** `2026_12_14_000000_add_sdi_code_to_clients_table` (colonna `sdi_code` nullable), idempotente, con test
  `ClientSdiCodeTest` (dati esistenti intatti, due esecuzioni di fila).
- Scritture col query builder, non con Eloquent: l'`Updater` di Xot imposta `updated_by = authId()` anche quando non c'è utente e
  avrebbe azzerato `updated_by` su 837 righe.
- Piano prima, applicazione poi (`storage/xlsx/importa-clienti.php` e `--apply`): ogni scrittura è una riga dell'xlsx del piano con
  valore prima/dopo, riga del gestionale e motivo; l'applicazione si ferma se un campo è cambiato dopo il piano.

### Regole

- Si riempiono **solo campi vuoti**; nessun valore esistente cambia (gli zeri persi della P.IVA erano previsti ma non è servito).
- Solo righe del gestionale con anagrafica attiva; abbinamenti BASSA mai scritti; email condivise fra intestazioni mai usate.
- P.IVA e CF solo da abbinamenti ALTA e se la P.IVA coincide o il nome ha una parola significativa in comune (fermati due casi
  in cui una persona sarebbe finita su una società diversa).
- Un'email già presente su un altro cliente non viene duplicata; più studi della stessa entità possono averla.
- Email trovate nelle note del gestionale (possono essere vecchie: «studio chiuso», «mail valida?») solo come contatto aggiuntivo.
- Email aggiuntive → Notify `contacts` (model_type Client, contact_type email, attribute_1 fonte, attribute_2 origine, attribute_3 riga).
- Indirizzo: stesso posto (via simile, stesso civico di base, interni esclusi, stesso CAP/comune) → si completano CAP/provincia/comune;
  studio senza via → indirizzo del gestionale; indirizzo diverso → `legal_offices` (sede legale/fiscale).
- Clienti chiusi nel DB ma attivi nel gestionale: si riempiono i campi vuoti, restano chiusi.

### Risultato

| | Prima | Dopo |
|---|---|---|
| Clienti | 852 | 916 (+64 nuovi) |
| Clienti con email | 313 | 443 |
| Email distinte nel campo `email` | 315 | 432 |
| Email distinte su email + PEC + contatti | 473 | 831 |
| Contatti email aggiuntivi (Notify) | 0 | 71 |
| Sedi legali (`legal_offices`) | 0 | 147 |

928 campi vuoti riempiti su 452 clienti esistenti (SDI 379, PEC 174, CF 110, email 107, P.IVA 96, provincia 25, CAP 20, comune 12,
civico/indirizzo 4, telefono 1). Verifica indipendente sul backup: 852 righe originali tutte presenti, **0 valori non vuoti cambiati**,
nessun nuovo cliente con P.IVA già esistente.

Restano da decidere a mano (foglio «Esclusi» del piano): 40 abbinamenti BASSA, 17 righe non attive (sostituito/non usare/cessato),
P.IVA e CF fermati per nome diverso o abbinamento MEDIA, 7 abbinamenti per sola email condivisa.

## Passo 4 — da fare

Campi e relazioni restanti (stato anagrafica, «fatturare a», «sostituito da», categoria) e un'Action d'import ripetibile con test,
quando Marco avrà rivisto le righe escluse.
