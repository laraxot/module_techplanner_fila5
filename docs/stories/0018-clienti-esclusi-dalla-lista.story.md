---
title: "Clienti esclusi: «seleziona tutti tranne …» con un clic sulla riga"
type: story
module: TechPlanner
status: done
updated: 2026-12-14
issue: 435
related:
  - ../../../Notify/docs/stories/0057-escludi-record-invio-in-blocco.story.md
---

# Clienti esclusi: «seleziona tutti tranne …» con un clic sulla riga

## Richiesta (Marco, 14/12/2026)

«Devo poter selezionare tutti e poi deselezionare uno, ad esempio tutti tranne il #927.» Prima soluzione (campo
«Escludi» nel modale di «Invia notifiche», commit 49f97b11d9) **bocciata**: «era meglio aggiungere un campo is_banned e lo
toglievo dal filtro». Revertita (36d3ab8552).

## Perché non bastava Filament

Filament gestisce «seleziona tutti» + spunte tolte, ma ogni ricerca o filtro chiama `deselectAllTableRecords()`: per
trovare #927 fra centinaia di righe si perde la selezione. Escludere nel modale costringeva a ripetere la scelta a ogni
invio e la nascondeva in fondo a un form.

## Decisione

- Colonna `clients.is_banned` (booleano, default false; migrazione solo additiva `2026_12_14_000002`).
- Bottone sulla riga (icona «divieto», accanto al segnaposto della mappa): un clic esclude, la notifica dice come
  rivederlo; sul cliente escluso lo stesso bottone (freccia) lo riammette. Niente modale: è reversibile.
- Filtro «Escluso» spento di default, come «Attività cessata»: lista e «seleziona tutti» non prendono gli esclusi.
- Toggle «Escluso» nel form del cliente, voce nella scheda.

Fuori scope (da decidere): se i comandi automatici (promemoria appuntamenti, scadenze dei controlli) debbano saltare
gli esclusi. Oggi `is_banned` vale solo per la lista e la selezione.

## Verifica

- `Modules/TechPlanner/tests/Feature/ClientBannedTest.php`: migrazione idempotente senza toccare i clienti, cast,
  filtro di default che nasconde gli esclusi e li mostra con «Sì», bottone di riga e toggle del form.
- Smoke Livewire su `ListClients` con dati veri dentro una transazione annullata: 607 → clic su #927 → «seleziona tutti»
  606 senza #927; filtro «Escluso = Sì» mostra solo #927; dopo il rollback nessun cliente escluso.
- Migrazione applicata in produzione: 916 clienti, 0 esclusi.
