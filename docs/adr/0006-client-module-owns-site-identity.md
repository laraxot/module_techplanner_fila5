---
title: "ADR — TechPlanner è il modulo cliente di sottana.com: le personalizzazioni del sito stanno qui, mai nei moduli condivisi"
type: decision
status: accepted
created: 2026-12-14
updated: 2026-12-14
related:
  - ../../public/brand
  - ../../public/icons
  - ../../../../config/local/techplanner/metatag.php
  - ../../../Cms/docs/adr/0005-tenant-site-icons.md
  - ../stories/0014-client-module-brand-assets.story.md
---

# ADR: TechPlanner è il modulo cliente, le personalizzazioni di sottana.com stanno qui

## Contesto

- Xot, Cms, User, Notify, Geo, Seo e gli altri moduli (e i temi) sono usati in molti progetti. TechPlanner no: è il modulo
  «cliente» di sottana.com (Marco, 2026-12-14).
- Prima di saperlo, logo e icone del sito erano finiti in una cartella `config/local/techplanner/public` con symlink su misura
  (`public_html/img/sottana.com/{icons,brand}`), fuori dalla convenzione degli asset di modulo.

Domanda: dove vanno codice, asset e contenuti che valgono solo per sottana.com?

## Driver della decisione

- Un modulo condiviso non deve mai cambiare comportamento o aspetto per un solo cliente.
- Gli asset seguono una sola convenzione: `Modules/<Modulo>/public` pubblicato da `public_html/assets/<modulo>` (symlink relativo).
- La configurazione di runtime del sito resta in `config/local/techplanner` (letta da `GetTenantConfigArrayAction`).

## Alternative scartate

- Asset in `config/local/techplanner/public` con symlink dedicati: funziona, ma è una seconda convenzione per gli asset e
  mescola configurazione e file binari.
- Personalizzazioni nel tema o nei moduli condivisi dietro un `if` sul dominio: ogni altro progetto se le porta dietro.

## Decisione

- **TechPlanner può contenere ogni personalizzazione di sottana.com**: logo (`public/brand`), icone (`public/icons`), immagini,
  blocchi, testi, azioni.
- `config/local/techplanner/*.php` dichiara *quali* file usare (per esempio `metatag.php` → `/assets/techplanner/icons/...`);
  i moduli condivisi leggono solo chiavi opzionali con un default neutro (Cms ADR 0005).
- Nessun modulo condiviso contiene l'identità del sito (dominio `sottana.com`, «Sottana Service», `studio@sottana`).

## Conseguenze

- Positiva: un solo posto per tutto ciò che è di sottana.com; gli altri progetti non ereditano niente.
- Negativa/debito: i file in `Modules/TechPlanner/public` vanno versionati con `git add -f` (`public/` è in `.gitignore`).
- I temi non sono coperti da questo ADR: `Themes/Two` contiene ancora testi e l'elefantino dell'header di sottana.com.

## Conferma

- `Modules/TechPlanner/tests/Unit/Architecture/SiteIdentityStaysInClientModuleTest.php`: nessun modulo condiviso contiene i
  marcatori d'identità del sito.
- `Modules/TechPlanner/tests/Unit/Content/SiteIconsContractTest.php`: icone e logo esistono in `Modules/TechPlanner/public`.
