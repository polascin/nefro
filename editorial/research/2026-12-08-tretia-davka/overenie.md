# Overenie zdrojov, tretia dávka z 2026-12-08

Pätnásť schválených kandidátov (pozri `kandidati.md`) som overil v PubMed cez E-utilities (esearch, esummary, efetch). Všetky záznamy existujú, žiadny nie je stiahnutý, nemá erratum ani vyjadrenie znepokojenia (expression of concern). Doplnkové zdroje (odporúčania KDIGO, randomizované skúšania, metaanalýzy, kohorty) sú overené podľa záznamov v PubMed; zoznam PMID je v `clanky.json` (pole `refs`). Autori hlavných zdrojov sú doplnení v `source_authors.php` podľa bylinu v PubMed.

## Úroveň prístupu

| Č.  | PMID     | Prístup               | Slug                                                          |
| --- | -------- | --------------------- | ------------------------------------------------------------- |
| 1   | 43147561 | abstrakt              | eplerenon-transplantacia-obliciek-darca-rozsirene-kriteria    |
| 2   | 43147956 | abstrakt              | vysadenie-inhibitorov-ras-metaanalyza-randomizovanych-studii  |
| 3   | 43106794 | plný text PMC13814698 | obinutuzumab-membranozna-nefropatia-metaanalyza               |
| 4   | 43147948 | abstrakt              | finerenon-idiopaticka-membranozna-nefropatia                  |
| 5   | 43147949 | abstrakt              | trajektorie-protilatok-anti-pla2r-membranozna-nefropatia      |
| 6   | 43131046 | plný text PMC13835194 | objem-a-osmolalita-moca-recidiva-urolitiazy-push              |
| 7   | 43115753 | plný text PMC13818723 | cvicenie-pocas-hemodialyzy-mortalita-hospitalizacie           |
| 8   | 43115352 | plný text PMC13816838 | strojova-perfuzia-studene-skladovanie-dcd-5-rokov             |
| 9   | 43104957 | plný text PMC13811973 | priciny-umrtia-po-transplantacii-obliciek-francuzska-kohorta  |
| 10  | 43147953 | abstrakt              | febuxostat-ckd-asymptomaticka-hyperurikemia-emulacia          |
| 11  | 43115867 | plný text PMC13817776 | nahrada-funkcie-obliciek-sepsa-jis-dlhodobe-prezivanie        |
| 12  | 43131318 | abstrakt              | intravitrealne-anti-vegf-obliciek-kardiovaskularne-udalosti   |
| 13  | 43126779 | abstrakt              | predoperacne-inhibitory-sglt2-kardiorenalne-vysledky          |
| 14  | 43095837 | abstrakt              | techniky-punkcie-arteriovenoznej-fistuly-systematicky-prehlad |
| 15  | 43128144 | abstrakt              | agonisty-glp1-inhibitory-dpp4-trajektorie-egfr                |

Články spracované z abstraktu to uvádzajú v texte aj v časti Obmedzenia.

## Nezrovnalosti a obmedzenia zdrojov

- 13 (SGLT2i pred operáciou): abstrakt striedavo uvádza pomer šancí a relatívne riziko; článok preberá ukazovateľ tak, ako je pri každom výsledku uvedený.
- 14 (techniky punkcie AVF): abstrakt neuvádza veľkosti účinku, článok preto opisuje iba smer výsledkov; chýbajúci rozdiel v infekciách pri technike buttonhole je v rozpore so staršími údajmi a článok to uvádza.
- 8 (strojová perfúzia DCD): register nerozlišuje kontinuálnu perfúziu od perfúzie na konci ischémie; uvedené v obmedzeniach.
- 7 (cvičenie počas hemodialýzy): 17,8 % pacientov sa stratilo zo sledovania; porovnanie s pacientmi, ktorí cvičenie odmietli, nesie riziko výberového skreslenia.
- Z textov som pri kontrole odstránil tvrdenia, ktoré zdroje nepodopierali (krajiny skúšaní FEATHER a CKD-FIX, „neutrálny účinok inhibítorov DPP-4“, kontext metformínu, odporúčania k asepse pri technike buttonhole, mechanizmus obinutuzumabu).

## Odkazy

`links-http.tsv`: PubMed vracia nástrojom HTTP 203 (rovnako ako v predchádzajúcich dávkach), záznamy sú overené cez E-utilities. Všetky DOI sa rozlišujú; 15 stránok vydavateľov vrátilo 200, 27 vrátilo 403 (ochrana proti robotom: NEJM, OUP, JAMA, LWW, Wiley, SAGE, AUA).

## Publikovanie

- Nasadenie: `main@d8140412` (ručný `hooks/deploy.sh 951442c7`, lebo post-merge hook prerušil súbežný commit v main), smoke test 200.
- Skripty spustené na serveri; opakovaný beh: 0 vložených, 0 aktualizovaných, 0 avíz.
- PDF vygenerované na serveri 2026-12-08 o 12:09 (15 súborov, 137 až 325 kB). Priamy prístup na `/pdf/` vracia 403 zámerne (`pdf/.htaccess`, sťahovanie iba cez `download_pdf.php` pre prihlásených).
- HTTP: všetkých 15 článkov 200, obrázky WebP 200, všetky slugy sú na titulnej stránke.
- Ilustrácie: Canva, 1600 × 1000 px, kópie v `G:/Môj disk/nefro.polascin.net/obrazky/2026-12/`. Obrázky 03, 07 a 08 boli vygenerované znova (03: nepresvedčivá histológia, 07: vložený text na prístroji, 08: srdce namiesto obličky).

## Rozosielanie

`enqueue_newsletter => false` vo všetkých skriptoch; avízo ani newsletter sa neposiela.
