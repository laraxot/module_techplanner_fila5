---
title: "Logo e icone di sottana.com nel modulo cliente TechPlanner"
type: story
module: TechPlanner
status: done
updated: 2026-12-14
issue: 63
tags: [branding, logo, favicon, modulo-cliente, asset]
related:
  - ../adr/0006-client-module-owns-site-identity.md
  - ../../../Cms/docs/adr/0005-tenant-site-icons.md
  - ../../../../Themes/Two/docs/stories/0022-favicon-mascotte-tenant.story.md
  - ../../../../Themes/Two/docs/stories/0023-logo-elefantino-png-svg.story.md
---

# Logo e icone di sottana.com nel modulo cliente TechPlanner

## Scopo

Correzione di Marco (2026-12-14): «TechPlanner è un modulo cliente, può avere tutte le personalizzazioni; tutti gli altri moduli
sono usati in molti altri progetti». Le story 0022/0023 di Themes/Two avevano messo logo e icone in `config/local/techplanner/public`
con symlink su misura, partendo dall'idea (sbagliata) che anche TechPlanner fosse condiviso.

## Fatto

- `git mv` di `config/local/techplanner/public/{icons,brand}` in `Modules/TechPlanner/public/{icons,brand}`, serviti dal symlink
  standard `public_html/assets/techplanner`; tolti i symlink `public_html/img/sottana.com/{icons,brand}` (creati da queste story).
- `metatag.php` e `site.webmanifest` puntano a `/assets/techplanner/icons/...`.
- Il `logo.jpeg` originale messo da Marco in `Modules/TechPlanner/resources/images` ora è versionato.
- ADR TechPlanner 0006 (modulo cliente); Cms ADR 0005 corretto (l'alternativa «anche TechPlanner è condiviso» era falsa).
- Test `SiteIdentityStaysInClientModuleTest`: nessun modulo condiviso contiene `sottana.com`, «Sottana Service», `studio@sottana`
  (oggi zero occorrenze). `SiteIconsContractTest` aggiornato ai nuovi percorsi.

## Accettazione

- [x] Live: `<link rel="icon">` e manifest su `/assets/techplanner/icons/...`, 200; logo su `/assets/techplanner/brand/logo.svg`.
- [x] Test verdi, PHPStan 0 sui file toccati.

## Da segnalare

- `Themes/Two` (32 file con «sottana») e i layout mail `christmas-sottana-*` di `Themes/Sixteen`: se i temi sono condivisi, valgono le
  stesse regole; l'elefantino dell'header andrebbe preso da `Modules/TechPlanner/public/brand/logo.svg`.
