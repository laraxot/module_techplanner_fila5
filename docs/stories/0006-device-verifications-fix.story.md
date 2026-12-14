---
title: "[STORY] TechPlanner - verifiche periodiche degli apparecchi salvabili e corrette (P1)"
type: story
status: review
priority: high
created: 2026-11-05
updated: 2026-11-05
module: TechPlanner
tags: [bmad, techplanner, device, verification, migration, filament, relation-manager]
qmd: "techplanner device_verifications verifications relation manager machines foreign key exposure_parameters needs_verification latest_verification appointment phone call client_id"
related:
  - ../../app/Models/DeviceVerification.php
  - ../../app/Models/Device.php
  - ../../app/Filament/Resources/DeviceResource/RelationManagers/DeviceVerificationsRelationManager.php
  - ../../database/migrations/2026_11_05_220010_create_device_verifications_table.php
  - ../../tests/Feature/DeviceVerificationTest.php
  - ../../database/migrations/2026_12_10_000001_align_device_verifications_schema.php
---

# TechPlanner - verifiche periodiche degli apparecchi

## Scopo

Registrare le verifiche degli apparecchi radiologici è il cuore del prodotto: dalla data della prossima verifica
dipende quando tornare dal cliente. Prima di questa story nessuna verifica poteva essere salvata dal pannello.
Corrisponde al finding TPL-02 dell'audit del 2026-10-29 (report riservato in `bashscripts/docs/audit/`).

## Difetti trovati (verificati nel codice, 2026-11-05)

| # | Dove | Difetto | Effetto |
|---|---|---|---|
| 1 | `DeviceVerificationsRelationManager` | `$relationship = 'deviceVerifications'`, ma `Device` definisce `verifications()` | La scheda Verifiche dell'apparecchio va in errore |
| 2 | migrazione | `exposure_parameters` NOT NULL senza campo nel form | L'insert fallisce |
| 3 | `DeviceVerification::$fillable` | `status` (colonna inesistente); mancavano data prossima verifica, esito, tipo, note | Campi persi in silenzio |
| 4 | form del relation manager | `verification_result`, `verifier_name`, `verifier_company` non esistono nella tabella | Errore SQL al salvataggio |
| 5 | `Device::getLatestVerificationAttribute` | `latest()` ordina per `created_at`; due query identiche | Una verifica vecchia inserita dopo diventava «l'ultima» |
| 6 | `AppointmentForm`, `PhoneCallForm` | Nessun campo cliente fuori dalla scheda del cliente; `PhoneCall` senza relazione `client()` | Dal menu si creavano appuntamenti e chiamate orfani |
| 7 | `AppointmentsTable` | Colonna `client.name`, vuota per i clienti importati (hanno `company_name`) | Elenco appuntamenti senza cliente leggibile |

## Soluzione

- Modello `DeviceVerification`: `$fillable` = colonne reali, cast `date`, relazione `device()`.
- `Device`: ultima verifica per `verification_date` (poi `id`), una query; `needs_verification` tipizzato.
- Relation manager: relazione `verifications`, campi = colonne, `next_verification_date >= verification_date`,
  ordinamento predefinito per data decrescente.
- Migrazione (stesso file, regola «1 modello = 1 migrazione»): `tableCreate` usa `foreignIdFor(Device::class)` verso
  la tabella del modello (`machines`, letta da `Device::getTable()`); `tableUpdate` rende `exposure_parameters`
  facoltativo. Non cancella né riscrive righe.

**Correzione di percorso (2026-11-05).** La prima analisi indicava come difetto la FK `device_id → machines`. Il test
ha mostrato che `Device` usa proprio la tabella `machines` (`$table = 'machines'`, condivisa con `Machine extends
Device`): la FK era corretta. Il blocco che la «riparava» è stato tolto prima di qualsiasi commit.
- Appuntamenti e chiamate: `Select` del cliente (ragione sociale, ricerca), nascosto dentro i relation manager del
  cliente; `PhoneCall::client()`; colonne `client.company_name` negli elenchi.

**Riallineamento degli ambienti esistenti.** Un database installato prima della migrazione completa può avere ancora
`device_verifications.status` senza `next_verification_date`, `result`, `verification_type`, `exposure_parameters` e
`notes`. La migrazione additiva `2026_12_10_000001_align_device_verifications_schema` aggiunge solo le colonne mancanti,
con valori nullable, conserva `status` e non altera i dati storici.

## Rischi e decisioni

- **`->change()` in produzione.** Rendere nullable `exposure_parameters` modifica la colonna: va provato su una copia
  del DB reale prima del rilascio. Nessun dato viene toccato.
- Non toccati (fuori ambito, censiti nell'audit): `VerificheRelationManager` e
  `Filament/Resources/RelationManagers/DeviceVerificationsRelationManager.php` (duplicati non registrati),
  `Filament/Resources/Pages/*Device*.php` (duplicati), assenza di policy (TPL-04), cancellazione a cascata (TPL-03).

## Criteri di accettazione

- [x] Una verifica con data, prossima data, tipo, esito, parametri e note si salva e si rilegge (test).
- [x] Installazione nuova: FK `device_id` → tabella di `Device` (`machines`) (test).
- [x] Installazione esistente con `exposure_parameters` NOT NULL: diventa facoltativo, la verifica si salva (test).
- [x] `needs_verification` vero senza verifiche o con prossima data passata, falso altrimenti (test).
- [x] L'ultima verifica è quella con la data più recente, non l'ultima inserita (test).
- [x] Il relation manager punta a una relazione esistente (test).
- [x] Appuntamenti e chiamate hanno la relazione `client` (test).
- [ ] Prova nel pannello su un ambiente con DB reale (da fare).
- [ ] `migrate` provato su una copia del DB di produzione (da fare, utente).

## Verifiche eseguite (2026-11-05, PHP 8.4.27, SQLite in memoria)

- Pest `Modules/TechPlanner/tests`: 48 passati. I 12 test nuovi sul codice originale: 9 falliti, 3 passati.
- PHPStan livello max sui 14 file toccati: 0 errori (esclusi i `method.internalClass` di Pest, comuni a tutti i test).
- Pint applicato. Dettagli e limiti dell'ambiente: `docs/audit/TEST_RESULTS.md` nella root del repo.

## Esito: applicazione al DB di sviluppo (claude f5, 2026-12-10)

Causa e fix sono nella sezione seguente; qui solo ciò che ha fatto la sessione f5.

- **Schermate colpite.** Lo scope `withNextVerificationDate` serve il widget «Apparecchi in scadenza»,
  `VerificationOverviewWidget` e la lista Apparecchi: tre schermate, non una.
- **Applicata** al DB di sviluppo da sola (`migrate --path`, senza `--force`, le altre pendenti no). Colonne verificate sul DB
  reale; la query esatta del paste (stessi scope, data 2027-01-09) gira, 0 righe: nessuna verifica registrata. Conteggi del
  `VerificationOverviewWidget` calcolabili (0 scadute, 0 in scadenza). `status` e le righe sono rimaste. Registrata in `migrations`.
- **Perché nullable.** Una riga vecchia non ha un valore da dare, e MySQL rifiuta un `date NOT NULL` senza default su righe
  esistenti: in un database con righe una colonna obbligatoria avrebbe fatto fallire la migrazione.
- **Non fatto / aperti.** Pagina non provata nel browser (server sulla 8000 spento al momento della verifica, nessuna
  credenziale). **Difetto gemello:** `medical_directors`, form e modello usano `fiscal_code` e `license_expiry`, nel DB mancano
  (con `notes`); la pendente `220020` aggiunge solo `license_expiry`, perché `fiscal_code` sta solo nel `create`: da trattare in
  una story a parte. Restano pendenti `220000`, `220020`, `2026_11_10_000000` (non applicate). Su altri ambienti, prima del
  rilascio, guardare lo schema di `device_verifications`.

## Esito del riallineamento (2026-12-10, sessione claude)

Errore visto sulla dashboard `/techplanner/admin`: `Unknown column 'device_verifications.next_verification_date'`.
Causa misurata: `techplanner_data.device_verifications` ha la forma 2024 (`id`, `device_id`, `verification_date`,
`status` + audit, 0 righe) e `tableCreate()` salta una tabella che esiste.

- Unica fonte delle colonne: `2026_12_10_000001_align_device_verifications_schema.php` (additiva, nullable, `hasColumn`).
  Alla prima prova moriva nel costruttore («Expected an existing class name»: `XotBaseMigration` deriva il modello solo
  da `create_*_table`): aggiunto `protected ?string $model_class = DeviceVerification::class;`.
- Provato e scartato un secondo blocco identico dentro la vecchia `2026_11_05_220010_...`: duplicava le stesse cinque
  colonne e non raggiunge gli ambienti dove quella migrazione e' gia' stata applicata. La vecchia resta com'era.
- Test: `tests/Feature/DeviceVerificationsLegacyTableTest.php` (tabella 2024 con una riga, le due migrazioni
  nell'ordine reale, nessuna colonna ne' riga persa, doppia esecuzione, stessa query del widget). Provato rosso prima
  (`no such column: device_verifications.next_verification_date`), verde dopo; con i quattro test che importano la
  migrazione vecchia: 39 passati, PHPStan 0.
- Non applicato al DB di sviluppo da questa sessione: lo fa la sessione f5 con `migrate --path` su questo solo file.
- Debito non mio, visto dal gate `Xot/tests/Unit/Database/MigrationsDeclareTheirModelTest.php`:
  `2026_11_10_000000_ensure_soft_delete_columns_on_techplanner_tables.php` non dichiara il modello.

## Difetto gemello: `medical_directors` (2026-12-10, sessione claude)

Stessa causa, tabella diversa: nel DB di sviluppo mancano `fiscal_code`, `license_expiry` e `notes`, che `$fillable`, il
form e la scheda usano (0 righe). La `220020` le crea solo nel ramo `create` e `license_expiry` solo nell'update.
Risolto allo stesso modo: `2026_12_10_000002_align_medical_directors_schema.php` (additiva, nullable, con
`$model_class`) e `tests/Feature/MedicalDirectorsLegacyTableTest.php` (tabella nella forma reale con una riga, le due
migrazioni nell'ordine reale, nessuna colonna ne' riga persa, doppia esecuzione, salvataggio con tutti i campi del
form). 24 passati con `FormsMatchSchemaTest` e il test delle verifiche, PHPStan 0. Applicazione al DB di sviluppo:
sessione f5, solo quel file.
