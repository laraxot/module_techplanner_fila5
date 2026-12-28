# TechPlanner Module Roadmap

**Module**: TechPlanner
**Status**: Active Development
**Last Updated**: 2026-11-06
**Fonte strategica**: [analisi competitor FSM/CMMS](../../../../docs/research/market-fsm-competitors-research.md) e [concept competitor-landscape](wiki/competitor-landscape.md)

## Contest

TechPlanner serve un'impresa di assistenza tecnica che esegue sopralluoghi
periodici presso studi dentistici e veterinari. La ricerca di mercato
(2026-11-06) ha confrontato FSM globali (Jobber, Housecall Pro, ServiceTitan,
Workiz, Service Fusion, mHelpDesk, Simpro, Fergus, FieldEdge), CMMS
biomedicali (Bravio, InspectWrk, FieldEx, Medusa) e FSM italiani (Radix+,
Sistema, Machina Web, ADonePRO, Soraia, IDxitaly, Appsistance, Assist, ARCA,
Romaldent, CMMS Medical).

**Conclusione**: nessun concorrente SMB combina (a) tassonomia di controllo
medicale/dentistica di prima classe, (b) mappa+prossimità, (c) ciclo di vita
delle scadenze. I biomed CMMS sono ospedalieri e cari; gli FSM italiani
generici non hanno gli oggetti di conformità.

## Completato

- Gestione Client (anagrafica, geo, contatti, uffici legali, rappresentanti)
- Device/Machine registry per cliente (`machines`, `device_verifications` legacy)
- **Unified controls STI** (`controls` + Parental): rx, intraoral,
  electromedical, health_authorization, other — `control_type` discriminante
- **Expiry workflow controlli** (2026-11-06):
  - `ExpiringControlsWidget` in `ListControls`
  - `techplanner:controls:expiring-reminder` digest admin, daily 07:00
  - Auto-cadenza `next_control_date` (12 mesi per tipi normati)
  - Filtro `schedule_status` + filtri/colonne scadenze su ClientsTable
- **Clients proximity workflow**: ordinamento per distanza da origine
  (sessione+cookie), widget coordinate, azione per-record, mappa Leaflet
  self-hosted con marker/popup/azioni
- Multi-canale notify (email/SMS/WhatsApp/Telegram/Firebase) via modulo Notify
- GDPR, audit, PHPStan L10 cleanup

## Prossime priorità (gap vs concorrenti)

### P1 — ciclo di vita visite
- [ ] **Promemoria appuntamento al cliente** via Notify (SMS/email/WhatsApp):
      canali pronti, manca workflow su `Appointment` (tutti i concorrenti
      lo danno per scontato)
- [ ] **Rapporto intervento firmato/PDF** ("rapportino"): firma cliente,
      checklists per tipo, export PDF — differenziale chiave degli FSM italiani
- [ ] **Appointment potenziato**: nota tecnica, esito visita, collegamento
      ai controls eseguiti, storico per cliente

### P2 — pianificazione e asset
- [ ] **Dispatch/agenda tecnico**: vista calendario/board dei tecnici,
      assegnazione appuntamenti a `worker_id`
- [ ] **Storico per matricola device**: `Device` collegato a Control,
      garanzia/scadenza, vista "tutto ciò che è stato fatto su questo apparecchio"
- [ ] **Checklist per tipo di controllo**: VSE (IEC 60601), CQ radiologici
      (D.Lgs. 187/101), autorizzazione sanitaria — `metadata` JSON esiste già,
      serve UI/struttura

### P3 — reporting e automazione
- [ ] **KPI**: produttività tecnico, controlli scaduti per cliente,
      tempo medio tra scadenze e visita
- [ ] **Report/export audit-ready** per conformità (pattern InspectWrk/Bravio)

## Non obiettivi (decisioni consapevoli)

- **Fatturazione/preventivi**: resta nel gestionale esterno; TechPlanner è
  il livello operativo (visite, controlli, scadenze)
- **Route optimization complessa**: sort-by-distance + mappa coprono il caso
  d'uso; routing vero solo se il volume giustificherà un servizio esterno
- **Multi-tenant SaaS**: self-hosted single-tenant per l'azienda

## Riferimenti

- Story: `stories/0008-controls-expiry-workflow.story.md`,
  `stories/0009-unified-controls-parental.story.md`,
  `stories/0007-clients-distance-sort.story.md`
- Wiki: `wiki/control.md`, `wiki/client.md`,
  `wiki/competitor-landscape.md`

## Governance milestone su GitHub (2026-11-28)

Il backlog di prodotto viene distribuito in sei milestone di **rilascio/capability** proposte (non ancora create nel sito), oltre alle due esistenti per qualità tecnica. Ogni milestone ha almeno una issue con criteri di accettazione e gate ECC. Non introdurre scadenze prima di avere capacità/owner confermati.

- **M1 — Ciclo visite e promemoria**: [#8](https://github.com/laraxot/module_techplanner_fila5/issues/8) e [#11](https://github.com/laraxot/module_techplanner_fila5/issues/11).
- **M1.1 — Rapportino firmato e PDF**: [#9](https://github.com/laraxot/module_techplanner_fila5/issues/9).
- **M2 — Agenda e dispatch tecnici**: [#6](https://github.com/laraxot/module_techplanner_fila5/issues/6).
- **M2.1 — Storico asset per matricola**: [#10](https://github.com/laraxot/module_techplanner_fila5/issues/10).
- **M2.2 — Checklist controlli versionate**: [#12](https://github.com/laraxot/module_techplanner_fila5/issues/12).
- **M3 — KPI e reporting audit-ready**: [#7](https://github.com/laraxot/module_techplanner_fila5/issues/7).

Stato effettivo e procedure: [GitHub Operations index](wiki/github-operations.md#consolidato-da-docsgithub-ops00-indexmd), epic [#2](https://github.com/laraxot/module_techplanner_fila5/issues/2). Le milestone oggi esistenti sono soltanto `PHPStan level 10 zero errori` e `Harness docs standardization`.


---

## Consolidato da `docs/changelog.md`

# Changelog

All notable changes to `:package_name` will be documented in this file.

## 1.0.0 - 202X-XX-XX

- initial release
