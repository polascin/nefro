# Git hooky a SFTP deploy

Vývoj a nasadenie **nezávisia od GitHubu**. Overenie robí lokálna brána,
nasadenie ide priamo cez SFTP na WebSupport a vzdialené repozitáre slúžia len
ako zálohy. Repozitár používa verzované hooky priamo z adresára `hooks/`;
inštalácia nastaví lokálny Git `core.hooksPath=hooks`, takže po zmene netreba
kopírovať nové verzie skriptov do `.git/hooks`.

## Inštalácia

```powershell
pwsh -File .\hooks\install.ps1
```

Overenie:

```powershell
git config --local --get core.hooksPath
```

Výsledok musí byť `hooks`.

## Priebeh commitu

1. `pre-commit` spustí sken tajomstiev (ggshield), `git diff --cached --check`,
   kontrolu formátu súborov cez Prettier, PHP syntax lint staged súborov, vodoznak
   a konverziu nových PNG na WebP.
1. `post-commit` na vetve `main` zavolá `deploy.sh`. Báza nasadenia je commit,
   na ktorom stojí produkcia (`deploy.sh --remote-commit`), takže sa dobehne aj
   skorší nenasadený rozdiel.
1. `deploy.sh` pred uploadom spustí **lokálnu bránu** `hooks/local_gate.sh`:
   syntax všetkých PHP súborov, regresnú sadu `tools/run_regressions.php` a syntax
   JS sprievodcov. Brána odmietne, ak sa sledované PHP/JS súbory v pracovnom strome
   líšia od `HEAD` (overoval by sa iný kód, než aký sa nahrá).
1. Po prechode brány `deploy.sh` nahrá súbory z commitu (`git show HEAD:…`, nie
   z pracovného stromu) a v rovnakom SFTP batchi aj `deploy_info.php`.
1. Kroky po nasadení: UPSERT **upravených** `add_*_article.php` cez SSH
   a `generate_all_article_pdfs.php --stale`, potom smoke test `/`, `/privacy.php`
   a `/terms.php`. Nové články (pridané, nie upravené) sa zámerne nespúšťajú,
   lebo pri prvom vložení šablóna rozosiela newsletter avízo.
1. Až potom `post-commit` pushne vetvu do záloh. Zlyhanie zálohy (výpadok siete,
   ochrana vetvy na GitHube) produkciu neblokuje.

Commit na inej vetve sa nenasadzuje, len zálohuje. Na publikovanie stačí vetvu
zlúčiť do `main` (`git switch main && git merge <vetva>`); nasadenie spustí
`post-commit` (merge commit) alebo `post-merge` (fast-forward).

Kódy ukončenia `deploy.sh`: `0` hotovo, `1` brána alebo nasadenie zlyhali
(produkcia nezmenená), `3` súbory sú nasadené, ale zlyhal UPSERT, PDF alebo
smoke test.

### Poistka proti zaostávajúcej main

`deploy.sh` nasadenie odmietne (kód `1`, produkcia nezmenená), ak by `HEAD` neobsahoval
cudzie, už nasadené alebo zálohované commity. Dôvod: 29. 12. 2026 stála produkcia na
commite, ktorý lokálna `main` nemala, rozdiel vyzeral ako zmazanie a z webu zmizlo šesť
súborov. Overuje sa:

1. pred bránou, či je bázový commit predkom `HEAD`,
1. pred bránou, či `HEAD` obsahuje `main` každej zálohy (`git ls-remote`); nedostupná
   záloha vypíše upozornenie a nasadenie neblokuje,
1. tesne pred nahratím, či `HEAD` obsahuje commit, na ktorom stojí produkcia. Ak sa
   nedá zistiť, nasadenie sa odmietne.

Náprava je zlúčenie, nie obídenie. Nasadenie po ňom spustí `post-merge`:

```bash
git fetch --all && git merge origin/main
```

Zámerný návrat na staršiu verziu alebo prvé nasadenie na prázdny server povolí
`NEFRO_DEPLOY_ALLOW_BEHIND=1 hooks/deploy.sh <base-ref>`. Scenáre overuje
`bash tools/integration/deploy_guard_probe.sh` (bez pripojenia na produkciu, asi 45 s),
beží aj v integračnej sade.

### Zálohy (mirrors)

Zoznam remotov, do ktorých sa po commite pushuje, je v `git config nefro.mirrors`
(predvolene `server origin`; neexistujúce remoty sa preskočia).

- `server`: holý repozitár na WebSupporte mimo web rootu,
  `ssh://websupport/~/git/nefro.git` (alias z `~/.ssh/config`, kľúč cez
  `core.sshCommand` v lokálnom `.git/config`).
- `origin`: GitHub, ak ho chceš ponechať ako zrkadlo. Pokiaľ je `main` na GitHube
  chránená, push odmietne a hook to len oznámi.

Push do každej zálohy robí `hooks/push_mirror.sh`: tri pokusy s odstupom 5 a 15 s
(spojenie na hosting občas prerušovane zlyhá), potom vypíše skutočnú chybu Gitu.

Obnova z repozitára na serveri:

```bash
git clone ssh://websupport/~/git/nefro.git nefro
```

### Rozšírenia PHP na konkrétnom počítači

Regresná sada potrebuje `dom`, `iconv`, `mbstring` a `pdo_sqlite`. Ak ich systémové PHP
nemá a sú rozbalené inde (Linux bez práv správcu), nastav cestu raz pre daný klon:

```bash
git config nefro.phpIniScanDir "/etc/php/8.5/cli/conf.d:$HOME/.local/lib/nefro-php-ext/conf.d"
```

`hooks/local_gate.sh` ju použije ako `PHP_INI_SCAN_DIR`, ak premenná nie je nastavená
v prostredí. Bez toho brána po `git merge` skončí hlásením o chýbajúcich rozšíreniach
a nenasadí sa nič. Nastavenie je v `.git/config`, medzi počítačmi sa neprenáša.

### Integračná sada v Dockeri

Rovnaká sada, akú predtým spúšťal GitHub ako „Regression gate“
(izolovaná MariaDB, HTTP testy, test nasadenia, záloha a obnova):

```bash
bash tools/integration/run.sh
```

Integračnú sadu (Docker) `hooks/deploy.sh` spustí automaticky, keď nasadzovaná delta
obsahuje kód (nielen články, PDF, obrázky či dokumentáciu) a Docker je dostupný;
`NEFRO_GATE_INTEGRATION=1` ju vynúti, `=0` vypne. Trvá asi 6 minút
(overené 2026-12-08: 350 s).

### GitHub CI

Workflow `deploy.yml` bol 2026-12-08 zrušený. Brána je výlučne lokálna;
`NEFRO_DEPLOY_GATE=github` aj `NEFRO_DEPLOY_MODE=actions` deploy odmietne.

Strojovo lokálne nastavenie sa číta z `~/.config/nefro/deploy.env`, takže Mac
a Windows môžu používať odlišné SSH identity bez synchronizácie cez repozitár.
Na Macu je v tomto súbore nastavený host `websupport` z `~/.ssh/config`.

## Priebeh mergu

`post-commit` sa viaže výlučne na lokálny `git commit`; fast-forward merge commit
nevytvára. `post-merge` túto medzeru zatvára:

1. Squash merge preskočí (zmeny sú zatiaľ len v indexe, nie v `HEAD`).
1. Bázu deployu zistí cez `deploy.sh --remote-commit`, teda z commitu, na ktorom
   produkcia **reálne** stojí. Ak sa server nepodarí osloviť (alebo hlási commit,
   ktorý lokálne neexistuje), padá na `ORIG_HEAD`.
1. Ak sa server rovná `HEAD`, nerobí nič; inak nasadí a potom pushne do záloh.

Pozn.: `post-merge` nevzniká pri `git pull --rebase`, tam Git spúšťa
`post-rewrite`. Projekt má `pull.rebase=false`.

## Kontrola driftu

```bash
# Na akom commite reálne stojí produkcia?
hooks/deploy.sh --remote-commit

# Porovnanie s lokálnym HEAD
test "$(hooks/deploy.sh --remote-commit)" = "$(git rev-parse --short HEAD)" && echo "v súlade" || echo "DRIFT"
```

## Manuálny deploy

```bash
# Iba ukáž plán posledného commitu
hooks/deploy.sh --dry-run

# Dohnanie všetkých zmien od konkrétneho commitu
hooks/deploy.sh <base-ref>

# Lokálna brána samostatne
bash hooks/local_gate.sh
```

Súbory v `hooks/deploy-ignore.txt` sa nikdy neposielajú do verejného web rootu.
SSH cieľ, remote cestu a ignore súbor možno pre test prepísať premennými
`NEFRO_SFTP_TARGET`, `NEFRO_REMOTE_PATH` a `NEFRO_DEPLOY_IGNORE_FILE`. Pre spätnú
kompatibilitu sú podporované aj `NEFRO_SFTP_HOST`, `NEFRO_SFTP_PORT`,
`NEFRO_SFTP_USER` a `NEFRO_SFTP_KEY`. Iný konfiguračný súbor možno určiť
cez `NEFRO_DEPLOY_CONFIG`. Izolovaný test podstrčí bránu cez `NEFRO_GATE_CMD`
a vypne kroky po nasadení cez `NEFRO_SKIP_POST_DEPLOY=1`.

## Monitoring

Prevádzkový stav kontroluje na serveri cron `ops_health.php --mail` (06:10,
pozri `tools/crontab.example`), vrátane verejných stránok. Workflow
`.github/workflows/ops-monitor.yml` zostáva zámerne: kontroluje web zvonka,
takže ohlási aj výpadok servera, pri ktorom nebeží ani cron, a navyše overuje,
že interné cesty vracajú 403/404. Lokálna úloha by bežala iba pri zapnutom
počítači, preto ho plnohodnotne nenahradí.

## Trunk

Trunk git-hook actions musia zostať vypnuté. Trunk podľa svojej dokumentácie pri
zapnutej action s Git triggerom automaticky preberie správu `core.hooksPath`, čím
by obišiel projektový deploy. Trunk preto volá priamo náš `pre-commit`.

Pri commite spúšťa `bash hooks/check-staged-trunk.sh` všetky linty zapnuté
v `.trunk/trunk.yaml` (gitleaks, markdownlint, prettier, shellcheck, shfmt,
taplo, yamllint) nad súbormi v indexe Gitu. Je to lokálna náhrada workflow
`.github/workflows/trunk-check.yaml`:

|         | GitHub workflow                           | Lokálny hook                           |
| ------- | ----------------------------------------- | -------------------------------------- |
| Spúšťač | push na `main`, pull request, merge queue | každý commit na ľubovoľnej vetve       |
| Súbory  | zmenené voči predchádzajúcemu commitu     | zmenené v indexe voči `HEAD`           |
| Nálezy  | iba nové (hold-the-line)                  | iba nové; Prettier celý dotknutý súbor |
| Výstup  | log behu a anotácie na GitHube            | terminál, chyba zastaví commit         |

Prettier beží s `--show-existing`, takže dotknutý súbor musí byť naformátovaný
celý. Ostatné linty hlásia iba nálezy, ktoré pridáva commit, rovnako ako
workflow. O type súboru, verziách nástrojov a výnimkách rozhoduje Trunk podľa
`.trunk/trunk.yaml` a pripnutého pluginu. Ak je v indexe iba časť úprav
konfigurácie Trunku, hook použije dočasnú lokálnu kópiu s pravidlami z indexu.
Formát opraví `trunk fmt cesta/k/suboru`, ostatné nálezy treba opraviť ručne
a zmeny znova pridať do indexu. Bez Trunk CLI v `PATH` hook commit zastaví.

Plugin Trunku nemá shellcheck pre Windows, preto `.trunk/trunk.yaml` dopĺňa
oficiálny Windows balík v rovnakej verzii. Bez neho by sa shellcheck na Windows
ticho vynechal a lokálna kontrola by bola slabšia ako na GitHube.

Overenie 2026-12-08 v dočasnom klone: riadok pridaný do súboru so starým nálezom
prejde, nová holá URL (MD034), shellcheck SC2045 a duplicitný kľúč v YAML commit
zastavia, holá URL v `editorial/social/` prejde podľa výnimky.

Na ďalšom počítači hook overíš príkazom `bash tools/verify_trunk_hook.sh`.
Skript pracuje v dočasnom klone bez hookov, nič nenasadí a vypíše šesť scenárov
(OK/FAIL). Windows (HEROELPIW): všetky OK 2026-12-08. MacBook Neo (macOS 27.2.1, arm64):
všetky OK 2026-12-08.

Starý názov `hooks/check-staged-prettier.sh` a `hooks/check-editorial-format.sh`
zostávajú ako odkazy na nový skript.

Workflow `.github/workflows/trunk-check.yaml` bol 2026-12-08 zrušený. Hook
nepokryje commity vytvorené bez projektových hookov (cloudové relácie,
`--no-verify`, iný počítač bez `hooks/install.ps1`); takéto commity pred
zlúčením do `main` skontroluj ručne cez
`trunk check --upstream=<základ> --no-fix --ci`.
