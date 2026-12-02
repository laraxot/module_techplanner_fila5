# Sincronizzazione roadmap GitHub TechPlanner

**Branch:** `dev` · **Sorgenti:** `bashscripts/github-ops/techplanner-roadmap.json`, `bashscripts/github-ops/sync-techplanner-roadmap.cjs`.

## Contratto di governance

- 10 milestone: 2 già preesistenti (Harness, PHPStan) e 8 aree prodotto.
- 10 issue **distinte** per ciascuna milestone. Le issue esistenti selezionate sono riutilizzate, senza sovrascriverne il testo; altre vengono create solo se non esiste la key stabile `TP-XXX-00`.
- 10 GitHub Discussions correlate per milestone. **GitHub non consente di assegnare una Discussion a una milestone**: il collegamento è nei titoli `[TP-...]`, nei testi e nei link a milestone/issue.
- Nessuna data di consegna inventata. Tutte le nuove attività restano aperte fino a verifiche reali.
- L'Action è **idempotente**: un nuovo run rilegge milestone, issue e discussion, integra il mancante senza replicare gli elementi già creati.

## Percorso di adozione

1. Accertarsi che la funzione sia attiva in **Settings → General → Features → Discussions** e che esista almeno una categoria General/Ideas; al 2 dicembre 2026 la funzione risulta disattivata.
2. Andare in **Actions → TechPlanner roadmap coverage → Run workflow**, branch `dev`. Un push della configurazione su `dev` lo esegue anche automaticamente.
3. Verificare che siano almeno **10 milestone, 10 issue in ognuna e 10 discussioni collegate tramite key in ognuna**.
4. Se la funzionalità Discussions è disattivata, il job crea solo milestone/issue e poi termina con errore esplicito, non con falso successo; abilitare Discussions e rieseguire.
5. Un errore di token/permissi non va aggirato con credential hardcoded: il workflow usa soltanto `GITHUB_TOKEN` con `issues: write`, `discussions: write` e `contents: read`.

## Regole di progettazione

Ogni issue include scopo, criteri di accettazione, domanda di design, gate ECC/Pest/PHPStan e riferimento all'owner locale. Ogni discussione chiede un trade-off concreto, elenca alternative e vincoli, e rimanda alla rispettiva issue.

Il modulo usa nwidart e la documentazione resta owner-local in `docs/adr`, `docs/contracts`, `docs/architecture`, `docs/bmad`, `docs/ecc`, `docs/harness`, `docs/wiki`. Nessuna `docs/second-brain/` e nessuno script sotto `resources/`.

## Assunzioni e limiti

Non si dichiarano completati test, runtime screenshot, PR, issue o discussion che non siano verificati. La creazione delle 100 discussioni richiede **Discussions attivo**; il workflow non può abilitare una funzionalità amministrativa che il token non possiede.

Indice precedente: [docs/github-ops/00-index.md](../../docs/github-ops/00-index.md).
