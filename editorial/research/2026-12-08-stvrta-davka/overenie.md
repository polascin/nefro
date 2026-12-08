# Overenie zdrojov, štvrtá dávka z 2026-12-08

Pätnásť kandidátov zo súboru `kandidati.md` som overil v PubMed cez E-utilities (esearch, esummary, efetch). Všetky záznamy existujú. Žiadny hlavný zdroj nie je stiahnutý a nemá erratum ani vyjadrenie znepokojenia (expression of concern). Doplnkové zdroje (odporúčania KDIGO, randomizované skúšania, metaanalýzy, kohorty) som overil podľa záznamov v PubMed; ich PMID sú v `clanky.json` (pole `refs`). Autorov hlavných zdrojov som doplnil do `source_authors.php` podľa bylinu v PubMed.

Errata k doplnkovým zdrojom 30675420, 16310551, 38388102 a 40975112 sú drobné opravy, ktoré sa netýkajú údajov citovaných v článkoch. Zdroje som preto ponechal.

## Úroveň prístupu

| Č.  | PMID     | Prístup               | Slug                                                              |
| --- | -------- | --------------------- | ----------------------------------------------------------------- |
| 1   | 43007857 | abstrakt              | sertralin-intradialyzacna-hypotenzia-skrizene-skusanie            |
| 2   | 43035176 | abstrakt              | protilatky-proti-nefrinu-rekurencia-fsgs-transplantacia           |
| 3   | 43020183 | abstrakt              | inhibitory-ras-apol1-ckd-cric-sprint                              |
| 4   | 43034494 | plný text PMC13768951 | pokles-egfr-po-inhibitoroch-sglt2-kratkodoba-mortalita            |
| 5   | 43032270 | plný text PMC13760220 | hypokalciemia-denosumab-romosozumab-dialyza                       |
| 6   | 43008308 | abstrakt              | svrbenie-pokrocila-ckd-bez-dialyzy-studia-equal                   |
| 7   | 43057619 | abstrakt              | sklon-gfr-fenofibrat-skusanie-field                               |
| 8   | 43145004 | abstrakt              | hepatitida-e-po-transplantacii-solidnych-organov-prehlad          |
| 9   | 43012443 | abstrakt              | balon-s-liekom-juxtaanastomoticka-stenoza-radiocefalickej-fistuly |
| 10  | 43084341 | abstrakt              | darca-po-obehovej-smrti-vek-darcu-kdri                            |
| 11  | 43051363 | abstrakt              | prestat-fajcit-akutne-poskodenie-obliciek-korejska-kohorta        |
| 12  | 43022805 | plný text PMC13756177 | citratova-antikoagulacia-nizka-davka-ckrt                         |
| 13  | 43071488 | abstrakt              | vymena-plazmy-anca-vaskulitida-po-pexivas                         |
| 14  | 43070923 | abstrakt              | tirzepatid-deti-diabetes-2-typu-hyperfiltracia                    |
| 15  | 43032296 | plný text PMC13761348 | mezagitamab-anti-cd38-iga-nefropatia-96-tyzdnov                   |

Články spracované z abstraktu to uvádzajú v časti Obmedzenia.

## Nezrovnalosti a obmedzenia zdrojov

- 4 (pokles eGFR po inhibítoroch SGLT2): abstrakt uvádza expozíciu „≥20 %“, metódy „>20 %“; model mal približne 4 udalosti na premennú, čo článok uvádza ako obmedzenie.
- 8 (hepatitída E po transplantácii): abstrakt uvádza jednotku ALT „IU/ml“, čo je zjavný preklep; článok používa IU/l.
- 12 (citrátová antikoagulácia): obdobie štúdie je v abstrakte 2022 až 2024, v metódach január 2023 až december 2024; článok uvádza oba údaje a rozpor pomenúva.
- 13 (výmena plazmy pri ANCA vaskulitíde): odporúčanie KDIGO 2024 (Practice Point 9.3.1.9) som overil na kdigo.org a v komentári KDOQI v AJKD.
- 15 (mezagitamab): cieľ proteinúrie podľa KDIGO 2025 (< 0,5 g/d, ideálne < 0,3 g/d) som overil v abstrakte súhrnu odporúčaní (PMID 40975525). Ide o jednoramennú štúdiu fázy 1b so 17 pacientmi; výsledky po 96 týždňoch nie sú dôkazom účinku na zlyhanie obličiek.
- 26174461 (Iran J Kidney Dis) nemá DOI; v článku je iba odkaz na PubMed.

## Odkazy

`links-http.tsv`: PubMed vracia nástrojom HTTP 203, rovnako ako v predchádzajúcich dávkach; záznamy sú overené cez E-utilities. Všetkých 40 DOI sa rozlišuje; 24 stránok vydavateľov vrátilo 200, 16 vrátilo 403 (ochrana proti robotom: OUP, NEJM, JAMA, Wiley, SAGE, ADA).

## Ilustrácie

Canva, 1600 × 1000 px, jeden motív, bez textu, log a tvárí. Kópie sú v `G:/Môj disk/nefro.polascin.net/obrazky/2026-12/`.

## Publikovanie

- Nasadenie: `main@58ab15ad` cez post-merge hook (brána, SFTP, smoke test 200).
- Skripty spustené na serveri 2026-12-08 o 20:28: 15 vložených, fronta newslettera 0. Opakovaný beh: 0 vložených, 0 aktualizovaných.
- PDF vygenerované na serveri 2026-12-08 o 20:28 (15 súborov, 192 až 312 kB).
- HTTP: všetkých 15 článkov 200, obrázky WebP 200, všetky slugy sú na titulnej stránke.

## Rozosielanie

`enqueue_newsletter => false` vo všetkých skriptoch; avízo ani newsletter sa neposiela.
