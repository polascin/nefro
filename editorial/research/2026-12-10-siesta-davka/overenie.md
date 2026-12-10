# Overenie zdrojov, šiesta dávka z 2026-12-10

Pätnásť hlavných zdrojov som overil v PubMed cez E-utilities (esearch, efetch). Všetky záznamy existujú a žiadny hlavný zdroj nie je stiahnutý. Doplnkové zdroje (odporúčania KDIGO a EULAR, randomizované skúšania, kohorty) som overil podľa záznamov v PubMed; ich PMID sú v `clanky.json` (pole `refs`). Autorov hlavných zdrojov som doplnil do `source_authors.php` podľa bylinu v PubMed. Odkazy PubMed a DOI som skontroloval cez HTTP (`links-http.tsv`): PubMed vracia 200 alebo 203, DOI sa presmerúva na stránku vydavateľa; kód 403 znamená ochranu vydavateľa pred automatickým prístupom (NEJM, OUP, JAMA, Science, LWW), PLOS vrátil počas kontroly 502.

## Úroveň prístupu

| Č.  | PMID     | Prístup               | Slug                                                              |
| --- | -------- | --------------------- | ----------------------------------------------------------------- |
| 1   | 42061616 | abstrakt              | zivi-darcovia-nad-65-rokov-prezivanie-stepu-vek-prijemcu          |
| 2   | 42999669 | plný text PMC13744213 | sparsentan-prva-linia-iga-nefropatia-spartan                      |
| 3   | 43158531 | abstrakt              | mocovy-egf-progresia-ckd-metaanalyza                              |
| 4   | 43022087 | plný text PMC13755577 | fibraty-niacin-statiny-ckd-kardiovaskularne-prihody               |
| 5   | 43160267 | abstrakt              | davka-ckrt-mortalita-mimic-iv                                     |
| 6   | 43137048 | abstrakt              | ubytok-hmotnosti-ckd-from-j-multidisciplinarna-starostlivost      |
| 7   | 43094215 | abstrakt              | pohybova-rehabilitacia-ckd-g3-g4-rct                              |
| 8   | 43003189 | abstrakt              | indukcia-basiliximab-atg-skore-vysadenie-kortikoidov              |
| 9   | 43070420 | abstrakt              | periferne-arteriove-ochorenie-hemodialyza-prevalencia-metaanalyza |
| 10  | 43024079 | abstrakt              | kofein-aki-novorodenci-perinatalna-asfyxia-rct                    |
| 11  | 42991662 | plný text PMC13738129 | ciele-eular-lupusova-nefritida-oblickove-vysledky                 |
| 12  | 43106767 | plný text PMC13814690 | transplantacia-en-bloc-detski-darcovia-dospeli-prijemcovia        |
| 13  | 43147955 | abstrakt              | karvedilol-aki-kriticky-chori-mortalita                           |
| 14  | 43021516 | abstrakt              | avakopan-minimalne-kortikoidy-anca-vaskulitida                    |
| 15  | 43022100 | plný text PMC13755581 | iga-nefropatia-dlhodobe-riziko-zlyhania-obliciek-kanada           |

Články spracované z abstraktu to uvádzajú v časti Obmedzenia.

## Nezrovnalosti a obmedzenia zdrojov

- 1 (živí darcovia od 65 rokov): k článku PMID 42061616 vyšlo erratum PMID 43161120; čísla v jeho abstrakte sa zhodujú s pôvodnými. Článok cituje pôvodnú publikáciu aj opravu.
- 14 (avakopan): publikácia skúšania ADVOCATE (PMID 33596356) je v PubMed označená ako stiahnutá (Retraction Notice PMID 42377355, NEJM jún 2026). Článok ju preto necituje ako zdroj účinnosti; cituje oznámenie o stiahnutí a stránku EMA o zrušení registrácie lieku Tavneos v EÚ (rozhodnutie Európskej komisie zo 4. 8. 2026).
- 2 (SPARTAN): štúdiu financovala spoločnosť Travere Therapeutics (údaj z plného textu).
- 11 (lupusová nefritída): pri zohľadnení zhlukovania podľa pracovísk interval spoľahlivosti pre 6-mesačný cieľ obsahuje nulový efekt; článok to uvádza.
- 13 (karvedilol): veľkosť asociácie (HR 0,53) článok interpretuje ako pravdepodobné skreslenie indikáciou.
- Doplnkové zdroje s erratom (ATN 18492867, Harmony 27871759, AWAKEN 29610830, Barbour 30980653, KDIGO 2024 AAV 38388102) citované údaje neovplyvňujú.

## Obrázky

Ilustrácie vygenerované v Canve, orezané na 1600 x 1000, bez osôb a log. Na obrázku 15 sú v rozmazanom pozadí plagát obličky a kalendár s nečitateľnými znakmi. Kópie v `G:\Môj disk\nefro.polascin.net\obrazky\2026-12`.
