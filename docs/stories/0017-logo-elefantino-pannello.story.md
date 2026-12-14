---
title: "Logo del pannello e del sito: l'elefantino al posto del segnaposto «SOTTANA»"
type: story
module: TechPlanner
status: done
updated: 2026-12-14
issue: 432
related:
  - 0014-client-module-brand-assets.story.md
  - ../adr/0006-client-module-owns-site-identity.md
---

# Logo del pannello: l'elefantino

## Problema

Su `/techplanner/admin/login` (Marco, 14/12/2026) si vedeva un logo che non era l'elefante: `/img/sottana.com/logo.svg`, segnaposto
del febbraio 2026 (scritta «SOTTANA» su rettangolo blu). La story 0014 aveva spostato favicon e icone, ma le cinque chiavi
`logo_*` di `config/local/techplanner/metatag.php` puntavano ancora al segnaposto.

## Fatto

- `Modules/TechPlanner/public/brand/logo-orizzontale.svg` e `logo-orizzontale-bianco.svg`: elefantino + «Sottana / SERVICE»,
  versione chiara (corpo bianco, contorno blu #0f2b46) e scura (tutto bianco) per il tema scuro di Filament. Testo con
  `textLength`: la larghezza resta la stessa con qualunque font di ripiego (con DejaVu la parola veniva tagliata).
- Il `<title>` (testo alternativo) è la battuta: «un elefante non dimentica una scadenza», cioè lo scadenzario dei controlli.
- Tutte le chiavi `logo_*` passano all'elefantino: header, header scuro, img, footer usano la versione orizzontale; `logo_square` usa
  l'elefantino quadrato. `logo_height` = 2.75rem (il marchio orizzontale a 2em era poco leggibile).
- Test `BrandLogoContractTest` (fallisce senza la correzione: 3 su 3).

## Accettazione

- [x] Live: login con elefantino, chiaro e scuro; i due SVG rispondono 200 `image/svg+xml`.
- [x] Test TechPlanner Content verdi (50), PHPStan 0, Pint ok.

## Nota

Anche le email Spatie prendono il logo da `logo_header` (`getBrandLogoBase64`): prima era il segnaposto SVG, ora l'elefantino
SVG. Per i client email che non mostrano SVG servirebbe un PNG: da valutare con i layout di Notify (ADR Notify 0008).
