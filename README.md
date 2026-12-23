# TechPlanner — pianificazione tecnica

**Il mattoncino Laraxot per chi fa verifiche e controlli tecnici periodici: clienti, dispositivi, scadenze, appuntamenti e lavoratori in un unico ciclo.**

## Perché esiste

Aziende di servizi tecnici (verifiche elettromedicali, controlli radiologici/intraorali, autorizzazioni sanitarie) vivono di scadenze: ogni dispositivo va controllato entro una data, da un lavoratore, presso un cliente con referente legale e direttore sanitario. TechPlanner modella questo dominio una volta sola, riusabile nelle basi di settore, invece di rifarlo in ogni gestionale.

## Cosa fa (verificato nel codice)

- **Clienti e referenti**: `Client`, `LegalRepresentative`, `LegalOffice`, `MedicalDirector`, `Location`, con coordinate e mappa (widget cliente, azione aggiornamento coordinate).
- **Dispositivi e verifiche**: `Device`, `Machine`, `DeviceVerification` e controlli tipizzati (`ElectromedicalControl`, `RxControl`, `IntraoralControl`, `HealthAuthorizationControl`, `OtherControl`, base `Control`).
- **Pianificazione**: `Appointment` con controllo conflitti (`CheckAppointmentConflictAction`), durata e workflow; `Worker`, `Participant`, `Event`.
- **Contatti**: `PhoneCall`, `ContactMessage`, template mail (Resource Filament dedicata).
- **Pannello Filament**: Resource per appuntamenti, clienti, controlli, dispositivi, sedi legali, referenti, direttori sanitari, telefonate, messaggi e template; Dashboard, widget appuntamenti del giorno, controlli in scadenza, dispositivi dovuti (etichette `lang/it`).
- **Policy** per modello in `app/Models/Policies/` (base `TechPlannerBasePolicy`).

## Confini

- Notifiche e messaggi al cliente: **Notify** (WhatsApp/Email sono canali Notify).
- Documenti, allegati e firma: **Media**.
- Clienti come anagrafica commerciale generica: **Customer**; qui il cliente è il soggetto tecnico delle verifiche.
- Preventivi, fatture e SDI: **Billing**. Personale contrattuale: **Employee** (`Worker` è il tecnico pianificato).
- Mappe/geocoding: **Geo** (dipendenza dichiarata in `module.json` con Xot, UI, User, Notify, Media, Lang).

## Installazione e uso

Modulo nwidart montato come submodule nella base ospite (tipicamente `base_techplanner_fila5`), percorso `laravel/Modules/TechPlanner`, branch `dev`. Si usa dal pannello Filament dell'app ospite. Dipendenza Composer dichiarata: `tightenco/parental`.

## Documentazione

- [docs/](docs/) — indice, ADR, API reference e audit del modulo.
- [docs/manuals/](docs/manuals/) — manuali utente, admin e superadmin.

## Stack e licenza

PHP ^8.3, Laravel, Filament 5, modulo nwidart/laravel-modules. Licenza MIT (`composer.json` e `LICENSE`).
