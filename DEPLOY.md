# Deploy – nefro.polascin.net

Predvolený spôsob nasadenia je lokálny SFTP hook (`hooks/post-commit`,
`hooks/post-merge`, `hooks/deploy.sh`). Hooky sa zapájajú cez
`pwsh -File ./hooks/install.ps1` a `core.hooksPath=hooks`.

Jediným spôsobom nasadenia je lokálny SFTP hook. Workflow GitHub Actions
`.github/workflows/deploy.yml` bol 2026-12-08 zrušený (najprv vypnutý na GitHube,
potom odstránený z repozitára). Jeho produkčný job sa od 2026-10-27 preskakoval,
lebo repository variable `NEFRO_DEPLOY_MODE` mala hodnotu `sftp`; na `main` teda
vykonával iba PHP lint a integračnú sadu `regressions.yml`.

Tieto kontroly na `main` nahrádza lokálna brána `hooks/local_gate.sh` (PHP lint,
regresie, syntax JS) pred každým SFTP nasadením. Integračnú sadu (Docker)
`hooks/deploy.sh` spustí automaticky, keď delta obsahuje kód a Docker je
dostupný; na pracovných vetvách ju naďalej spúšťa `branch-regressions.yml`. `NEFRO_DEPLOY_MODE=actions` aj
`NEFRO_DEPLOY_GATE=github` `hooks/deploy.sh` odmietne.

`.deployignore` zostáva ako druhý zoznam interných adresárov, ktorý kontroluje
`tools/test_internal_dirs_deny.php`.

## Prevádzkové signály a zálohy

Verejné odpovede kontroluje denne workflow `.github/workflows/ops-monitor.yml`
(HTTP 200, jediný `<title>`, bez PHP chýb a úniku cesty, hlavičky CSP a HSTS,
interné cesty 403/404). Beží bez secrets; zlyhanie behu oznámi GitHub podľa
notifikácií účtu. Serverovú časť pokrýva `php ops_health.php` (CLI): vek
najstaršej čakajúcej položky vo frontoch newslettera a právnych oznámení,
zlyhania za 24 h, vek logu retenčného cronu, produkčný marker a tie isté
verejné kontroly; `--mail` pošle agregované upozornenie na `SMTP_ADMIN_EMAIL`
pri výsledku FAIL. Záznamy bez osobných údajov sa pripájajú do
`private/logs/ops_health.log`. Odporúčaný cron: denne po behu workerov.

Aplikačnú zálohu s transakčným snapshotom DB vytvára `php backup_snapshot.php`:
SQL dump v jednej transakcii s konzistentným snapshotom a tar adresárov `pdf`,
`img`, `uploads` a `private/publications` v tom istom behu,
s manifestom, počtami riadkov a SHA-256. DB a súbory vznikajú postupne;
spoločná konzistencia sa musí overiť pri obnove. Prázdna, vynechaná alebo
chybná časť znamená neúplnú zálohu a nesmie spustiť retenciu. Snapshoty sú v `private/backups/`,
predvolená retencia sú dva kompletné snapshoty; počas behu treba miesto na tretí.
S `--git-dir=$HOME/git/nefro.git` sa neukladajú súbory, ktorých obsah je zhodný
s vetvou `main` v tomto repozitári: 25. 12. 2026 to bolo 2,0 GB z 2,8 GB, takže
snapshot má približne 0,8 GB. Obnova takého snapshotu vyžaduje aj repozitár
s commitom z manifestu. Odporúčaný cron: denne po zálohe poskytovateľa. Obnova a overenie
podľa `tools/restore/README.md`. Zápis cron úloh na serveri je produkčný zásah,
ktorý vyžaduje samostatné rozhodnutie vlastníka.

## Cron úlohy

Úplný plán úloh je v jedinom súbore `tools/crontab.example` — je to jediný zdroj
pravdy, z ktorého sa plánovač na serveri riadi. Predtým boli jednotlivé úlohy
rozptýlené po README.md, DEPLOY.md a hlavičkách skriptov, takže sa dali ľahko
minúť; auditná historie zaznamenala prípad, keď `newsletter_worker.php` existoval
a fungoval, ale nikdy nebol v crontabe a fronta ticho rástla.

Overenie, že úlohy naozaj bežia:

```bash
crontab -l | grep -c newsletter_worker.php          # musí byť >= 1
```

a nad frontou, ktorú daný worker spracúva:

```sql
SELECT status, COUNT(*) FROM article_newsletter_queue GROUP BY status;
```

Položka `pending` staršia než dva intervaly cronu je nález. Deploy schéma
nezahŕňa, takže `setup_db.php` (migrácie) treba po nasadení spustiť ručne.

## Povinné regresie

Pred SFTP nasadením musí prejsť lokálna brána `hooks/local_gate.sh` pre presný
HEAD. Úplnú izolovanú sadu podľa
[`tools/integration/README.md`](tools/integration/README.md) brána spustí sama,
keď nasadzovaná delta obsahuje kód (nielen články, PDF, obrázky či dokumentáciu)
a Docker je dostupný; `NEFRO_GATE_INTEGRATION=1` ju vynúti, `=0` vypne. `--dry-run` a `--remote-commit` bránu nepotrebujú.

## UPSERT zmenených článkov

Po SFTP uploade `hooks/deploy.sh` spustí cez SSH každý **upravený**
`add_*_article.php` z nasadzovanej delty a potom `generate_all_article_pdfs.php --stale`.
Nové články sa automaticky nespúšťajú: pri prvom vložení šablóna rozosiela
newsletter avízo, preto ich publikuj ručne podľa
[PUBLIKOVANIE_CLANKOV.md](PUBLIKOVANIE_CLANKOV.md).

## Odstránené prístupové údaje workflow

Dňa 2026-12-08 boli z GitHubu odstránené secrets `DEPLOY_HOST`, `DEPLOY_USER`,
`DEPLOY_PORT`, `DEPLOY_SSH_KEY`, `DEPLOY_KNOWN_HOSTS` a `DEPLOY_REMOTE_PATH`.
Zo servera bol odstránený verejný CI kľúč `nefro-ci-github-20260911` (ED25519,
`SHA256:tELE+ZdlFIgmYxTY1dkdhQucbI6ulFOT7O6ji6XKxs8`); záloha pred zmenou je
`~/.ssh/authorized_keys.bak-20261208-090801`. Lokálny hook používa kľúč
`nefro-deploy-20260519`, ktorého sa zmena netýka.

Hooky neodinštalúvaj mazaním `.git/hooks/post-commit`; projekt používa `hooks/`
cez `core.hooksPath` a validácia musí zostať zapnutá.
