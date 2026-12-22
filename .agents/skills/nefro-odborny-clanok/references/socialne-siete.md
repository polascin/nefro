# Slovenské a anglické anotácie

- Priprav veľmi krátku verziu v slovenčine aj v angličtine. Vyber jednu konkrétnu myšlienku z článku a prirodzený dôvod na prečítanie. Zachovaj rovnaký význam, mieru istoty a klinický kontext. Použi verejnú kanonickú adresu článku a skontroluj, že sa otvára.
- Pri oboch verziách over terminológiu, gramatiku, interpunkciu, štýl a jazykové nuansy. Pri slovenčine prever aj diakritiku, anglicizmy, bohemizmy, čechizmy a kalky. Pri redakcii použi [postup pre prirodzený neodborný text](../../humanizacia-neodborneho-textu/SKILL.md). Dĺžku a formát prispôsob aktuálnym možnostiam služby. Oba jazyky spoj do jedného príspevku tam, kde sa zmestia bez straty zrozumiteľnosti. Inak priprav dva nadväzujúce alebo samostatné príspevky podľa možností účtu.
- Pre každé finálne zhrnutie vytvor a prilož kvalitnú ilustráciu, prednostne 16:10, prípadne prispôsob výrez platforme. Pridaj alternatívny text v jazyku výstupu, ak to služba podporuje. Ulož obrázky aj na vlastníkov Google Disk do podpriečinka `Nefro/Ilustracie/Slovenske-a-anglicke-anotacie/<slug>`. Na konci over dostupnosť súborov.
- Po výslovnom pokyne na zverejnenie pracuj s overenými osobnými účtami pre X, Facebook, LinkedIn a Threads podľa súkromného profilu. Uprednostni autorizované priame API alebo CLI, potom dostupný konektor a nakoniec rozhranie služby. Ak dostupná integrácia podporuje len firemnú stránku, neprenášaj na ňu obsah určený osobnému profilu. Pri nedostupnom účte odovzdaj hotový text a obrázok pre daný účet.
- Pred odoslaním skontroluj či príspevok s rovnakým odkazom už na účte neexistuje. Po publikovaní over konto, text, jazykové verzie, obrázok, odkaz a adresu príspevku. Pri neistej odozve najskôr skontroluj históriu účtu, až potom zvažuj opakovanie. Eviduj skutočný výsledok podľa platformy.

## Vkladanie odkazu

**Odkaz na Facebooku vlož vždy naraz, nikdy ho nepíš po znakoch.** Facebook si pri písaní sťahuje náhľad každého medzistavu adresy (`/article.p`, `slug=sed` a podobne). Dňa 22. 12. 2026 to bolo až 536 požiadaviek za minútu, čo vyčerpalo limit hostingu, a server potom vracal chybu 429 Facebooku aj ostatným návštevníkom. Limit vynucuje OpenResty pred Apachom, v PHP ani v `.htaccess` sa zmeniť nedá.

- Nepoužívaj akciu `type` na text s odkazom. Zameraj textové pole a celý odkaz s medzerou na konci vlož cez `document.execCommand('insertText', false, url + ' ')` alebo zo schránky. Overené 22. 12. 2026: 13 požiadaviek, všetky 200, náhľad vznikol aj s obrázkom.
- Rovnako postupuj na Threads (preventívne, samostatne to merané nebolo).
- Ak náhľad napriek tomu hlási 429, počkaj niekoľko minút a odkaz vlož znova raz, neopakuj ho v slučke.
