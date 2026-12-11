---
title: "Compatibilità dello schema delle verifiche degli apparecchi"
type: adr
status: accepted
module: TechPlanner
---

# Compatibilità dello schema delle verifiche degli apparecchi

## Contesto

La dashboard degli apparecchi legge `next_verification_date` dall'ultima riga di
`device_verifications`. Installazioni precedenti alla migrazione completa avevano
la tabella con `device_id`, `verification_date` e `status`, ma senza le colonne
usate dal modello e dal widget.

## Driver della decisione

- il database può contenere dati storici reali;
- `tableCreate()` non modifica una tabella già esistente;
- il riallineamento deve eliminare il 500 senza perdita di dati;
- la migrazione deve essere ripetibile e compatibile con installazioni parziali.

## Alternative scartate

- ricreare la tabella: distruggerebbe dati storici;
- rinominare o eliminare `status`: rompe installazioni e integrazioni legacy;
- correggere solo il widget: lascia il modello e i relation manager incompatibili.

## Decisione

La migrazione `2026_12_10_000001_align_device_verifications_schema` aggiunge in
modo idempotente le colonne mancanti (`next_verification_date`, `result`,
`exposure_parameters`, `verification_type`, `notes`) come nullable. Conserva
`status`, le righe esistenti, i timestamp e i soft delete; non esegue operazioni
distruttive.

## Conseguenze

Le righe legacy senza una prossima data non entrano nell'elenco delle verifiche
in scadenza, ma restano disponibili per la compilazione dal relation manager.
Le nuove righe possono usare lo schema completo. Gli ambienti con la migrazione
originale ancora pendente la possono eseguire dopo il riallineamento: la creazione
è protetta dalla presenza della tabella e l'aggiornamento è compatibile.

## Verifica

`DeviceVerificationsLegacyTableTest.php` dimostra: colonne aggiunte, `status` e
record preservati, doppia esecuzione senza errore e query della dashboard
eseguibile. In produzione, verificare inoltre `php artisan migrate:status` e le
colonne di `device_verifications` prima di riaprire il pannello.
