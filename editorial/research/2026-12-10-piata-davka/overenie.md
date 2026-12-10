# Overenie zdrojov, piata dávka z 2026-12-10

Pätnásť hlavných zdrojov som overil v PubMed cez E-utilities (esearch, efetch). Všetky záznamy existujú. Žiadny hlavný zdroj nie je stiahnutý a nemá erratum ani vyjadrenie znepokojenia (expression of concern). Doplnkové zdroje (odporúčania KDIGO, KDOQI a ISPD, randomizované skúšania, metaanalýzy, kohorty) som overil podľa záznamov v PubMed; ich PMID sú v `clanky.json` (pole `refs`). Autorov hlavných zdrojov som doplnil do `source_authors.php` podľa bylinu v PubMed.

Kandidát 42985534 (skúšanie OPEN pri relabujúcom nefrotickom syndróme detí) je iba protokol bez výsledkov. Nahradil som ho rezervou 43106802 (lipozomálne železo u detí s CKD).

Doplnkové zdroje s erratom: 29910040 (BICAR-ICU), 33060160 (Poggio), 32778223 (KDOQI 2019), 26816011 (BENEFIT), 25402495 (HARMONIZE), 35264029 (ISPD 2022). Pri BICAR-ICU článok cituje opravenú hodnotu prežívania vo vrstve AKIN 2 a 3 z aktuálneho abstraktu (54 oproti 37 %). Ostatné errata sa netýkajú citovaných údajov.

## Úroveň prístupu

| Č.  | PMID     | Prístup               | Slug                                                            |
| --- | -------- | --------------------- | --------------------------------------------------------------- |
| 1   | 42978858 | plný text PMC13728342 | inhibitory-ras-neproteinuricka-ckd-emulacia-skusania            |
| 2   | 43024395 | abstrakt              | pegcetakoplan-c3g-ic-mpgn-valiant-52-tyzdnov                    |
| 3   | 43159134 | abstrakt              | peritonealna-dialyza-po-hemodialyze-usrds-vysledky              |
| 4   | 43083837 | abstrakt              | menej-casta-hemodialyza-anzdata-mortalita                       |
| 5   | 42970124 | plný text PMC13793128 | hydrogenuhlicitan-sodny-metabolicka-acidoza-jis-metaanalyza     |
| 6   | 42985525 | plný text PMC13733331 | skore-k-bit-krvacanie-biopsia-oblicky                           |
| 7   | 43159135 | abstrakt              | transplantacia-oblicky-v-noci-cez-vikend-metaanalyza            |
| 8   | 42977693 | plný text PMC13731160 | transplantacia-oblicky-hbsag-pozitivny-darca-metaanalyza        |
| 9   | 43153406 | abstrakt              | blokada-baff-april-iga-nefropatia-sietova-metaanalyza           |
| 10  | 42985088 | plný text PMC13733332 | cervena-kvasnicova-ryza-beni-kodzi-poskodenie-obliciek-priebeh  |
| 11  | 43002475 | abstrakt              | arteriovenozny-pristup-srdcove-komplikacie-medicare             |
| 12  | 43106802 | plný text PMC13814709 | lipozomalne-zelezo-anemia-deti-ckd-rct                          |
| 13  | 43156110 | abstrakt              | konverzia-na-belatacept-metaanalyza-cas-konverzie               |
| 14  | 43147952 | abstrakt              | cyklokremicitan-sodno-zirkonicity-akutna-hyperkaliemia-japonsko |
| 15  | 42979901 | abstrakt              | kultivacne-negativna-peritonitida-pd-lyza-vodou-16s-rrna        |

Články spracované z abstraktu to uvádzajú v časti Obmedzenia.

## Nezrovnalosti a obmedzenia zdrojov

- 2 (pegcetakoplan): časť ročných výsledkov je post hoc; článok to uvádza v tabuľke aj v obmedzeniach.
- 6 (K-BIT): abstrakt uvádza rozsah skóre 0 až 9, tabuľka 2 prideľuje jednotlivým premenným 0 až 3 body; článok uvádza celkový rozsah 0 až 9.
- 10 (červená kvasnicová ryža): PubMed uvádza skupinové autorstvo „Collaborators“; ponechané podľa záznamu. Kohorta 190 pacientov je upravená verzia 192 pacientov z prvého prieskumu (PMID 39708997).
- 12 (lipozomálne železo): skupiny dostávali rozdielne dávky elementárneho železa (1 až 1,5 oproti 3 až 4 mg/kg/deň); zmeny sérového železa a saturácie transferínu sú porovnania v rámci skupiny.
- 15 (kultivačne negatívna peritonitída): plný text odporúčaní ISPD 2022 nebol dostupný; článok z nich cituje iba údaje z abstraktu (cieľ najviac 0,40 epizódy na rok rizika).
- 04: výsledok registra ANZDATA (HR 1,10) je v rozpore s metaanalýzou PMID 36130107 (HR 0,99); článok rozpor pomenúva a vysvetľuje možné príčiny.

## Odkazy

`links-http.tsv`: PubMed vracia nástrojom HTTP 203, rovnako ako v predchádzajúcich dávkach; záznamy sú overené cez E-utilities. Všetkých 41 DOI sa rozlišuje; 21 stránok vydavateľov vrátilo 200, 20 vrátilo 403 (ochrana proti robotom).
