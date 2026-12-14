---
title: "Email mancanti dei clienti cercate sul web (sito ufficiale ed elenchi), con fonte e confidenza"
type: story
module: TechPlanner
status: in-progress
updated: 2026-12-14
issue: 429
related:
  - 0015-clienti-da-export-fatturazione.story.md
---

# Email mancanti dei clienti cercate sul web

## Richiesta (Marco, 14/12/2026)

«Almeno la email su ogni client ci deve essere: aggiorna il campo email se vuoto su tutti i clients, e se vuoto aggiorna
anche gli altri dati che trovi con Google.» Esempio: #945, email reperibile da una scheda online.

## Metodo

- Solo clienti **non chiusi** con email vuota (183 su 468 senza email). Per uno studio chiuso l'email trovata oggi sul
  web è quasi sempre quella di chi c'è adesso a quell'indirizzo: dato sbagliato, quindi esclusi.
- Ricerca in parallelo (agenti in sola lettura): sito ufficiale (pagina contatti) o schede d'elenco. Un'email vale solo se la
  pagina indica lo stesso soggetto: nome compatibile **e** stesso indirizzo, telefono o P.IVA. ALTA = sito ufficiale o due
  fonti concordi; MEDIA = una scheda aperta coerente. Escluse le email lette solo nei riassunti di ricerca.
- Applicazione con `storage/xlsx/email-dal-web.php` (piano xlsx → `--apply`): solo campi vuoti, query builder (non
  Eloquent: l'Updater azzererebbe `updated_by`), backup delle righe toccate, verifica cella per cella. Un'email già di un
  altro cliente non si duplica; più sedi dello stesso studio trovate nella stessa ricerca possono condividerla.
- Dati e risultati (con le fonti) solo in `laravel/storage/xlsx` (gitignored): `email-dal-web-<data>.xlsx`, `web/*.jsonl`.

## Risultato (14/12/2026, prima tornata)

| | Prima | Dopo |
|---|---|---|
| Email non PEC distinte nel campo `email` | 432 | 493 |
| Email non PEC distinte, compresi i contatti aggiuntivi | 489 | 550 |
| Clienti non chiusi senza email | 183 | 120 |

Scritti su 88 clienti: 62 email, 26 telefoni, 32 cellulari, 8 PEC. Verifica cella per cella: OK.

Non scritte: 7 email già usate da un altro cliente (probabili doppioni dello stesso studio, da unire a mano), 4 viste solo
nei riassunti di ricerca (da verificare), il resto non trovato online (spesso lo studio pubblica solo il telefono).

## Da fare

- **36 clienti non ancora cercati**: il limite di ricerche web della sessione (200) si è esaurito. Rilanciare la ricerca
  su quegli id quando il limite si ricarica.
- 3 clienti nel DB senza nome né indirizzo: impossibili da cercare, da completare a mano o eliminare.
- Decidere con Marco i 7 doppioni di email e i clienti chiusi (285 senza email).

## Tornata «telefoni» (secondo agente, 14/12/2026)

Divisione del lavoro col primo agente tramite `web/CLAIM-telefoni-*.txt`: il primo copre i clienti non chiusi **senza
email**; questa tornata i **33 clienti non chiusi che hanno l'email ma non il fisso** (cercando anche cellulare, WhatsApp,
PEC). Tre agenti in parallelo, ordine casuale; stesso schema `web/risultati-20-telefoni-*.jsonl` (+ campo `whatsapp`).
WhatsApp solo se presentato dallo studio stesso (es. link wa.me sul sito), non da un elenco.

Applicato con `storage/xlsx/telefoni-dal-web.php` (solo campi vuoti, query builder, backup, verifica cella per cella: OK;
rilancio idempotente = 0 scritture): **23 clienti, 22 fissi, 4 cellulari, 1 WhatsApp, 1 PEC**.

Da verificare a mano (esclusi dalla scrittura, motivo nella nota del jsonl): 2 fissi (fonte datata; civico diverso senza
P.IVA), 1 WhatsApp solo da elenco; 6 clienti con un'email ufficiale del sito diversa da quella in DB (non sostituita);
1 cliente con un dominio al posto dell'email nel campo `email`; 8 clienti senza alcuna fonte coerente.

## Seconda tornata «cerca meglio» (14/12/2026, ordine casuale, swarm)

Tutti i 401 clienti senza email (anche i chiusi: email accettata solo se lo stesso studio risulta attivo online), mescolati
e divisi in 16 lotti da 26. Partiti i lotti 1–8 (208 clienti): **7 email nuove** (tutte ALTA, dal sito ufficiale), 2 fissi,
3 cellulari, verifica cella per cella OK. Il limite di ricerche web della sessione era già esaurito e Pagine Bianche/Gialle,
ufficiocamerale, firmania rispondono 403 ai fetch automatici: gli agenti hanno potuto usare solo siti ufficiali e MioDottore.

Da fare: lotti 9–16 (192 clienti, `scratchpad/emailweb2/r2-09..16.json`) e 70 clienti dei lotti 1–8 marcati «non cercato»,
quando il limite si ricarica (~100/h) o con `CLAUDE_CODE_MAX_WEB_SEARCHES_PER_SESSION` più alto. Casi a mano: 2 studi
trasferiti (email del nuovo indirizzo non scritta), 6 email già usate da un altro cliente (probabili doppioni).

## Correzione alla fonte (caso #940, segnalato da Marco)

#940 aveva email, sito e P.IVA trovati dalla prima tornata, ma non è stato scritto nulla. Due errori miei:

1. **Regola troppo rigida**: un'email letta solo nel riassunto di ricerca era declassata «da verificare» anche quando lo
   stesso risultato la legava al cliente con telefono, cellulare o P.IVA identici ai nostri. Ora lo script la promuove a
   MEDIA se c'è questo legame (controllo automatico sulle cifre, non a giudizio).
2. **Sovrascrittura tra tornate**: la seconda tornata, che non aveva più ricerche, riscriveva il cliente con campi vuoti e
   cancellava quello che la prima aveva trovato. Ora le tornate si **fondono**: un campo vuoto non cancella un valore
   trovato, per l'email vince la confidenza più alta, le fonti si sommano.
3. **Il sito non aveva dove andare**: nuova colonna `clients.website` (migrazione additiva nullable, form come URL,
   scheda con link), test `ClientWebsiteTest`.

Errori simili corretti nello stesso giro: #745, #776, #911 (stessa regola del punto 1); #248 e #229, stessi professionisti
con lo studio trasferito (stessa situazione di #940: prima scartati perché l'indirizzo era cambiato); #673 e #776, lo
stesso studio con lo stesso telefono (email e sito condivisi).

Risultato: **8 email in più** (fra cui #940), **96 siti** salvati, 1 cellulare. Rilancio dello script = 0 scritture
(idempotente), verifica cella per cella OK. Da verificare a mano: #943 (allo stesso indirizzo due società con email
diverse). La PEC di #940 non è pubblicata online (solo INI-PEC, col codice fiscale).
