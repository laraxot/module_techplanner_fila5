# Techplanner — audit front/back 2026-12-26 (BMAD + second brain)

Stato onesto: audit codice completo NON chiuso. Census reale 2026-12-26:
base `dev` cb79691, modulo `dev` 4db7b39, 20 moduli + 6 temi in
gitmodules.ini, issue aperte base 249 / modulo 201, PR base #420
(Dependabot major), PR modulo 0. Esecuzione clone/app/test bloccata da
controllo sicurezza sul contenuto scaricato: nessuna percentuale inventata.

## Percentuali
- Front: Sviluppo non misurabile (tema attivo e folio:list ignoti),
  Verificato 0% sessione (0 screenshot app reale).
- Back/sicurezza: Sviluppo non misurabile, Verificato 0% sessione.
  NO-GO dati reali finche policy default-deny non provata (Filament:
  policy mancante non nega di default).
- Manuals 26 unita: piano 156 pagine, screenshot reali 0/167.
- Preparazione pacchetti 01-16: completa, D-TP-01..24 approvati Marco
  2026-12-25, ADR-006..013 draft.

## P0 da riverificare file:line sul clone
Host config nel modulo; lang/it/.php unnamed; policies in
app/Models/Policies; migrazioni profiles duplicate; Client
sdi_code/is_banned (SDI in Billing, standing in Customer).
README base: tabella Architecture 7 moduli vs 20 censiti (difetto certo);
posizionamento generico senza dominio controlli/scadenze.

## Lotti top
FT-0 census front; FT-1 guest; FT-2 portale cliente prove negative;
FT-3 agenda tecnico; FT-4 WCAG/performance; FT-5 copy/i18n/enum;
FT-6 screenshot/manuals cap 100. Back B1-B9 policy prima.
Manuals M-0..M-9 ogni modulo/tema, 1 snapshot per unita.

Firma: Rat-Man 🐀 2026-12-26
