---
title: "Filtri «Con email / SMS / WhatsApp» sui clienti e invii che saltavano in silenzio"
type: story
module: TechPlanner
status: done
updated: 2026-12-14
issue: 436
related:
  - 0018-clienti-esclusi-dalla-lista.story.md
---

# Filtri «Con email / SMS / WhatsApp» sui clienti e invii che saltavano in silenzio

## Richiesta (Marco, 14/12/2026)

«Nei filtri potremmo mettere un filtro has_mail che mi mostra solo i clienti con le email; anche questo dovevi suggerirlo
te: capisci perché non l'hai suggerito, trova la fonte dell'errore, correggila, cerca e correggi errori simili.»

## Perché non l'avevo suggerito (fonte dell'errore)

Nella 0018 ho risolto la frase («tutti tranne #927») e verificato il passo («seleziona tutti» = 606), non il lavoro di Marco:
**scegliere i destinatari e mandare loro una notifica**. Non ho mai contato quanti selezionati la notifica la ricevono davvero.
Le regole degli agenti (karpathy-guidelines) chiedono obiettivi verificabili sul compito chiesto, non sul flusso dell'utente:
il controllo si fermava al passo. Correzione alla fonte: in `bashscripts/ai/wiki/rules/karpathy-guidelines.md` la regola
«Il lavoro dell'utente, non solo la frase» (§1) e la riga «UI/UX» nella tabella dei criteri (§4).

## Errori simili trovati percorrendo il flusso sui dati veri (606 clienti attivi in lista)

| Errore | Clienti | Correzione |
|---|---|---|
| Campo email con due indirizzi («a@x.it b@y.it»): `FILTER_VALIDATE_EMAIL` falliva, **nessuna email inviata, nessun avviso** | 11 | `ChannelEnum::getRecordEmail` usa il primo indirizzo valido (spazi, `;`, `,`) |
| SMS al **fisso** quando ci sono fisso e cellulare (`phone` prima di `mobile`); idem il ripiego WhatsApp | 266 | `getRecordPhone`: `mobile` prima di `phone` |
| Email malformate (`.it`, dominio senza `@`, virgola al posto del punto) | 4 | dati: correzione a mano (#100, #231, #703, #738); il filtro le mostra in «No» |

## Decisione

`Modules\Notify\Filament\Tables\Filters\ChannelRecipientFilter` (condiviso, neutro): «Sì, la notifica arriva / No, verrebbe
saltato» con **la stessa regola dell'invio** (`ChannelEnum::getRecipient`), non «campo non vuoto». Sulla lista clienti tre
filtri: `has_email`, `has_sms`, `has_whatsapp`. Flusso: filtro «Con email = Sì» → seleziona tutti → Invia notifiche.

## Verifica

- `Notify/tests/Unit/Enums/ChannelEnumTest.php`: due indirizzi, `;`, primo rotto, solo dominio, vuoto; cellulare prima del fisso.
- `TechPlanner/tests/Feature/ClientChannelFiltersTest.php`: tre filtri; «Con email» Sì/No su email valida, doppia, rotta, assente.
- Smoke Livewire in sola lettura su `ListClients`: lista 606; Con email 489 sì / 117 no; SMS e WhatsApp 582 / 24; etichette visibili.
