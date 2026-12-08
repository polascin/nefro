# Lokálne vývojárske nástroje

Kontrola kvality PHP kódu **bez Composera** — nástroje sa sťahujú ako samostatné
PHAR súbory (sú v `.gitignore`, na server sa nedeployujú).

## Inštalácia (raz)

```powershell
.\tools\install-dev-tools.ps1
```

Stiahne `phpstan.phar` + `php-cs-fixer.phar` do `tools/` vo verziách z registra
`tools/dependencies.json` a pred uložením overí ich SHA-256. Existujúci
`phpstan-baseline.neon` neprepisuje; nový baseline vznikne iba s prepínačom
`-GenerateBaseline`. Pri povýšení verzie uprav `version` v registri, spusti skript
s `-AllowHashMismatch`, over nástroje a spusti `php tools/dependency_register.php --update`.

## Každodenné použitie

```powershell
.\tools\quality.ps1          # PHPStan analýza + náhľad formátovania (nič nemení)
.\tools\quality.ps1 -Fix     # aplikuje opravy formátovania (PHP-CS-Fixer)
```

Alebo priamo:

```powershell
php tools\phpstan.phar analyse --no-progress
php tools\php-cs-fixer.phar fix --dry-run --diff
```

## Konfigurácia

| Súbor                    | Účel                                                                   |
| ------------------------ | ---------------------------------------------------------------------- |
| `phpstan.neon.dist`      | PHPStan — úroveň 4 (postupne zvyšuj k 9), vylúčené generované adresáre |
| `phpstan-baseline.neon`  | zoznam ignorovaných existujúcich nálezov (regeneruje install skript)   |
| `.php-cs-fixer.dist.php` | PHP-CS-Fixer — konzervatívna sada nízkorizikových pravidiel            |

## Git hook

`hooks/pre-commit` robí pri každom commite rýchly `php -l` syntax check staged
PHP súborov. Hlbšiu analýzu (PHPStan/Fixer) spúšťaj ručne cez `quality.ps1`.

Inštalácia hookov: `.\hooks\install.ps1`

## Existujúci `tools/lint_all.php`

Prejde `php -l` cez **celý** projekt naraz (nie len staged) — užitočné na jednorazovú
revíziu: `php tools\lint_all.php`.

## Regresie platieb a dodania publikácií

```powershell
php tools\test_publication_stripe.php
php tools\test_publication_delivery.php
```

Testy používajú SQLite v pamäti a CLI SMTP stub; neotvárajú Checkout,
nevykonávajú platbu ani neposielajú živú poštu. Stripe test počíta priamo
volania SMTP: prvé potvrdenie úhrady odošle jednu správu, opakované potvrdenie
žiadnu ďalšiu a samostatné opätovné dodanie jednu ďalšiu. Pridané druhé volanie
`sendPublicationOrderDeliveryEmail()` pri prvom potvrdení musí test odmietnuť.

## Trunk a lokálna kontrola Prettieru

Projekt používa verziu Trunku pripnutú v `.trunk/trunk.yaml`. Na Windows spúšťa
Git Bash natívny launcher `trunk`. Ak ho v ceste PATH ešte nemáš, s nainštalovaným
Node.js ho pridáš príkazom `npm install --global @trunkio/launcher`. Verziu over
v repozitári príkazom `trunk --version`.

Projektové hooky zapneš príkazom `pwsh -File .\hooks\install.ps1`. Pri commite
hook spustí všetky linty Trunku nad zmenenými súbormi pripravenými v indexe.
Rovnakú kontrolu spustíš ručne cez `bash hooks/check-staged-trunk.sh`. Podrobnosti sú v
[návode k hookom](../hooks/README.md#trunk).

Inštalátor používa verzované hooky v priečinku `hooks/`. Podrobnosti o lokálnych
nastaveniach Gitu sú v `hooks/install.ps1`. Konce riadkov určuje `.gitattributes`.
Ak Trunk ohlási „single player mode“ pre už verzovanú konfiguráciu, príkaz
`trunk config share` odstráni jej lokálne ignorovanie.

Celú sadu nakonfigurovaných nástrojov spustíš príkazom `trunk check --all`
na platforme, ktorá podporuje všetky jej závislosti. Na kontrolu PHP slúži
`quality.ps1` a nástroje PHAR uvedené vyššie.

## Izolované regresie a integračné CI

Brána zahŕňa aj syntetickú skúšku obnovy. Postup pre existujúce zálohy,
výsledok čiastkovej skúšky a jej obmedzenia opisuje
[návod obnovy](restore/README.md).

Celú sadu spustí `bash tools/integration/run.sh`; postup a hranice overenia sú
v [integračnom návode](integration/README.md). Rýchle samostatné testy spustí
`php tools/run_regressions.php`. Povinný CI job vykonáva aj PHPStan a testy nad MariaDB.
