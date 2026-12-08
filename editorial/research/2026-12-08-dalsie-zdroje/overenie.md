# Overenie zdrojov, dávka z 2026-12-08

Pätnásť schválených kandidátov (pozri `kandidati.md`) som overil v PubMed cez E-utilities (esearch, esummary, efetch). Všetky záznamy existujú, žiadny nie je stiahnutý ani nemá erratum. Doplnkové zdroje (odporúčania KDIGO a KDOQI, randomizované štúdie, metaanalýzy, kohorty) sú overené podľa abstraktov v PubMed; zoznam PMID je v `clanky.json` (pole `refs`).

## Úroveň prístupu

| Č.  | PMID     | Prístup               | Slug                                                             |
| --- | -------- | --------------------- | ---------------------------------------------------------------- |
| 1   | 43084787 | abstrakt              | znizovanie-krvneho-tlaku-kardiovaskularne-riziko-metaanalyza     |
| 2   | 43148651 | abstrakt              | belatacept-everolimus-mykofenolat-cmv-transplantacia-obliciek    |
| 3   | 43107264 | plný text PMC13815564 | hemodialyza-dvakrat-tyzdenne-komplikacie-cievneho-pristupu       |
| 4   | 43146455 | abstrakt              | choroba-anti-gbm-turecky-register-tsn-gold                       |
| 5   | 43121877 | plný text PMC13821727 | antagonisty-endotelinovych-receptorov-iga-nefropatia-metaanalyza |
| 6   | 43146207 | plný text PMC13841283 | daratumumab-recidiva-fsgs-po-transplantacii-obliciek             |
| 7   | 43105560 | plný text PMC13814087 | armanniho-ebsteinove-lezie-inhibitory-sglt2-biopsia              |
| 8   | 43107050 | plný text PMC13815294 | gd-iga1-dapagliflozin-iga-nefropatia                             |
| 9   | 43143791 | plný text PMC13838722 | frakcna-exkrecia-horcika-hypomagneziemia-diagnostika             |
| 10  | 43133329 | plný text PMC13835747 | ct-fenotypy-svalov-myosteatoza-hemodialyza                       |
| 11  | 43131397 | abstrakt              | d-dimer-fdp-sledovanie-cievneho-pristupu-hemodialyza             |
| 12  | 43104321 | plný text PMC13813371 | chlopnovy-uzaver-arteriovenoznej-fistuly-angioplastika           |
| 13  | 43142080 | plný text PMC13838323 | tehotenstvo-na-dialyze-prakticke-odporucania                     |
| 14  | 43131399 | abstrakt              | dfpp-plazmafereza-ab0-inkompatibilna-transplantacia-obliciek     |
| 15  | 43137051 | abstrakt              | kdigo-rizikove-kategorie-iga-nefropatia-j-igacs                  |

Články spracované z abstraktu to uvádzajú v časti Obmedzenia.

## Nezrovnalosti v zdrojoch

- 3 (DOMESTICO): vek v texte 64,3 roka, v tabuľke 68,2 roka; uvedené v obmedzeniach.
- 9 (hypomagneziémia): AUC 0,694 v abstrakte, 0,672 v plnom texte; uvedené v článku.
- 5 (metaanalýza ERA): hodnoty hemoglobínu v zmiešaných jednotkách, preto vynechané.
- 12 (VVRO): hraničné hodnoty prediktorov odvodené z vlastných údajov (maximálne vybrané poradové štatistiky); v článku označené ako hypotéza.
- 14 (DFPP): autori opisujú pomer šancí 0,142 ako „o 85,8 % nižšie riziko“; článok to opravuje na pomer šancí.
- 13: systematický prehľad s 2754 tehotenstvami je citovaný len sprostredkovane cez prehľad [1], primárny zdroj som neoveril.

## Odkazy

`links-http.tsv`: PubMed vracia nástrojom HTTP 203 (rovnako ako v predchádzajúcich dávkach), záznamy sú overené cez E-utilities. Všetkých 45 DOI sa na doi.org rozlišuje (HTTP 302); stránky vydavateľov (NEJM, OUP, LWW, ACP) vracajú automatizovaným požiadavkám 403 (ochrana proti robotom), Physiology 202, ostatné 200.

## Rozosielanie

`enqueue_newsletter => false` vo všetkých skriptoch; avízo ani newsletter sa neposiela.
