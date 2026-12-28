# ADR 0007 — Confine Client e profiles duplicate (G6/G7, census 2026-12-27)

Stato: accepted per freeze Client e ratchet profiles (guard in
`tests/Unit/Architecture/P0ArchGuardTest.php`, snapshot P0 S4 `b6c57d0`);
landing docs avvenuto con il consolidamento lossless sotto il cap
(vedi `docs/wiki/docs-consolidation-manifest.md`). Il piano dati profiles
resta decisione di Marco: nessuna migrazione schema prima della sua scelta.

## Client: freeze, zero schema (Billing/Customer assenti)
- Montati: 20 moduli, Billing e Customer NON presenti. Nessun mattone inventato.
- Congelati su Client con dati esistenti, migrazioni idempotenti 2026-12-14:
  `sdi_code` (string 7, dopo pec), `website` (255), `is_banned` (bool default false),
  piu' anagrafica fiscale `vat_number/fiscal_code/tax_code/pec`.
- Semantica corretta: `is_banned` = «Escluso: fuori dalla lista di default e da
  seleziona tutti» (Client.php:86, test ClientBannedTest, toggle in ClientsTable).
  E' stato operativo TechPlanner, NON ban account: proprietario resta TechPlanner;
  rename futuro candidato `excluded_from_selection` solo con expand/contract.
- `sdi_code`+fiscale = Billing/Customer futuri: expand/contract solo quando i
  mattoni saranno montati, con conteggi prima=dopo e lettura compatibile.
  Fino ad allora guard: nessun nuovo campo fatturazione/preventivi su Client.
- `website` = anagrafica studio: resta, futuro Customer.

## Profiles: ramo C, stop dati a Marco
- 10 `create_profiles_table`: Blog 2, TechPlanner 2 (2024 stretta con
  fiscal_code/notes; 2026 canonica idempotente uuid+bigint), User 6 + 1 fix.
  Proprietario: User (`BaseProfile`, TechPlanner Profile lo estende).
- `XotBaseMigration::tableCreate` salta se la tabella esiste: fresh install =
  prima migrazione in ordine che crea, le altre aggiungono colonne mancanti in
  modo diseguale (addMissingColumns TechPlanner 2026 non copre tutto lo schema).
  Schema risultante dipende dall'ordine: difetto reale, dati reali ignoti.
- Niente cancellazione/edit di migrazioni applicate. Ratchet guard <=10.
- Decisione Marco: piano dati (ambienti, conteggi, canonica User unica,
  migrazione correttiva idempotente nuova) prima di qualsiasi snapshot schema.

— Rat-Man 🐀
