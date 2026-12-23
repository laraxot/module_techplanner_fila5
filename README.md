# TechPlanner — pianificazione tecnica

Modulo di dominio per aziende di servizi tecnici: pianificazione e gestione di verifiche e controlli su dispositivi (anche elettromedicali e radiologici), clienti, appuntamenti e lavoratori.

## Perché esiste

Chi fa verifiche periodiche su dispositivi deve tenere insieme clienti, scadenze, controlli e referenti: TechPlanner è il mattoncino Laraxot che modella questo dominio una volta sola, riusabile nelle basi di settore.

## Cosa fa

- Modelli verificati in `app/Models`: `Client`, `Device`, `Machine`, `Appointment`, `DeviceVerification`, `ElectromedicalControl`, `RxControl`, `HealthAuthorizationControl`, `IntraoralControl`, `Worker`, `LegalOffice`, `LegalRepresentative`, `MedicalDirector`, `Location`, `PhoneCall`, `ContactMessage`.
- Risorse Filament e pannello amministrativo (provider in `module.json`).
- Struttura modulo completa: `config/`, `database/`, `lang/`, `resources/`, `routes/`, `tests/`, `docs/`.

## Confini — cosa non fa

- Non è la base TechPlanner (`base_techplanner_fila5`): questo è il modulo di dominio che la base monta.
- Non gestisce utenti/ruoli (User), notifiche (Notify) né documenti/firma (Media): li usa dall’app ospite secondo i confini Laraxot.
- Preventivi e fatturazione, se serviranno, vivono in Billing (confine Marco 23/12/2026), non qui.

## Stack e requisiti

- Laravel con Filament 5, moduli nwidart.
- `tightenco/parental ^1.6` dichiarato in `composer.json` (`laraxot/module_techplanner_fila5`, MIT).

## Installazione e uso

Si installa come modulo nwidart dentro una base Laraxot (tipicamente `base_techplanner_fila5`) e si usa dal pannello Filament dell’app ospite. Dettagli in `docs/`.

## Documentazione

Documentazione in `docs/`; changelog in `CHANGELOG.md`.

## Sviluppo

- Branch di lavoro: `dev`.
- Prima di modificare: leggere `docs/` se presente e rispettare le convenzioni Laraxot (moduli grandi e chiari, niente duplicati di dominio).
- Contributi via issue e pull request su GitHub, con descrizione del cambiamento e verifica effettuata.

## Licenza

MIT (dichiarata in `composer.json` e `LICENSE`).
