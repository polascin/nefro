---
name: publikuj-odborny-clanok
description: Zverejni nový odborný článok na nefro.polascin.net zavedeným overeným postupom — hĺbková vecná kontrola a overenie citácií, slovenská jazyková korektúra, ilustračný obrázok 16:10, commit/SFTP deploy, spustenie cez SSH, sync PDF a live kontrola. Použi, keď používateľ povie „pridaj/vlož/zverejni odborný článok", odovzdá predlohu článku na spracovanie, alebo žiada regeneráciu či opravu už publikovaného odborného článku.
---

# Publikovanie odborného článku (nefro.polascin.net)

Zavedený postup pre `category = 'odborne'`. Pre články v sekcii „Pre pacientov"
(`popularne`) platí [PUBLIKOVANIE_PRE_PACIENTOV.md](../../../PUBLIKOVANIE_PRE_PACIENTOV.md).

**Zásada:** každý článok dokonči úplne (vrátane PDF a live kontroly), až potom začni
ďalší. Pri zásahu do limitu tak ostanú hotové články celé.

### Stojaci postup (skrátený kontrolný zoznam)

1. Vecná kontrola + citácie + slovenská korektúra (bez textGrain / umelého „drsnienia“ textu).
2. Ilustrácia článku 16:10 → `img/<slug>.png` + watermark + WebP.
3. `add_<slug>_article.php` s `'enqueue_newsletter' => false` (ak používateľ v tej istej
   úlohe výslovne nepožiada o avíza).
4. Lint/PHPStan → commit (SK conventional) → push `main` → SFTP deploy cez hooky.
5. UPSERT cez `ssh -4` → over `Zaradených do fronty avíz: 0` (ak avíza neboli vyžiadané).
6. `sync_article_pdfs.sh` → commit/push PDF → live kontrola `https://nefro.polascin.net/`
   (nie `nefro.sk`) + `DEPLOY_COMMIT` vs. `git rev-parse --short HEAD`.
7. **Sociálne siete len na výslovnú žiadosť v tej istej úlohe:** SK + EN zhrnutie,
   iná ilustrácia bez textu, kópia na Google Disk
   (`G:\Môj disk\polascin.net obálky blogu\`), zverejnenie na X / Facebook / LinkedIn /
   Threads. Ak MCP chýba: balík + voliteľne browser text+link (over na profile);
   médium cez Computer Use; nikdy nepredstieraj zverejnenie (detaily v sekcii 8).

---

## 0. Čo NErobiť

- **Nespúšťaj per-článok multi-agentové Workflow** na recenziu. Jeden taký beh zožral
  ~1,2 mil. tokenov a zasiahol session limit. Stačí priama expertná kontrola + cielené
  overenie najfalzifikovateľnejších tvrdení.
- **Nespúšťaj `sync_article_pdfs.sh` súbežne s inou prácou v repozitári** — sám robí
  `git add`/`commit`.
- **Nespúšťaj `pre-commit install`** — zruší `core.hooksPath`, čím vypne vodoznak aj deploy.
- **Nepoužívaj WSL** (primárny terminál je PowerShell; `trunk` len natívny).

---

## 1. Hĺbková vecná kontrola a overenie citácií

Predlohy od používateľa bývajú „audit", nie článok — meta-vrstvu („Fakty vs. interpretácie",
otázky adresované agentovi) prepíš na súvislú odbornú prózu.

**Vždy over celý autorský zoznam, DOI/PMID, ročník, číslo a strany.** V dávkach predlôh
mala chybu väčšina z nich.

Poradie nástrojov, ktoré funguje:

| Nástroj                                                                        | Na čo                                                                                                         |
| ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------- |
| PubMed MCP `search_articles` / `get_article_metadata`                          | Úplné krstné mená, afiliácie, strany, abstrakt. Pri >2 PMID naraz môže výstup prekročiť limit → parsuj súbor. |
| `curl -s -H "Accept: application/json" https://api.crossref.org/works/<doi>`   | Najrýchlejšie overenie úplného autorského zoznamu. DOI so zátvorkami v `for` cykle **uvádzaj v úvodzovkách**. |
| `curl .../eutils/efetch.fcgi?db=pubmed&id=<PMID>&rettype=abstract&retmode=xml` | Doslovné znenie štruktúrovaného abstraktu.                                                                    |
| `api.openalex.org/works/doi:<DOI>`                                             | Abstrakt aj pri closed-access prácach (`abstract_inverted_index`).                                            |
| `WebFetch` na CDC/KDIGO/FDA accessdata                                         | Primárne odporúčania a znenie SPC/labelu.                                                                     |

`WebFetch` na `pubmed.ncbi.nlm.nih.gov` padá na reCAPTCHA. Medscape (`medscape.org`)
je od 3. 11. 2026 za výzvou Cloudflare: `curl` vracia 403/429. Byline a disclosures
prečítaš cez Tavily `tavily_extract` s `extract_depth: advanced` (sekcia „CME Author");
pri `medscape.com` skús najprv `curl -s -L` + strip HTML. Plné znenie CME programu býva
uzamknuté: tému preber, všetky tvrdenia over v primárnych zdrojoch a v Poznámke
k dôkazom to priznaj.

**Odporúčania KDIGO doslovne:** `WebFetch` na PDF usmernenia (napr.
`kdigo.org/wp-content/uploads/2024/03/KDIGO-2024-CKD-Guideline.pdf`) uloží binárny
súbor do `tool-results`; text z neho dostaneš cez `pdftotext -enc UTF-8` (Git Bash,
`/ucrt64/bin`). Symbol `‡` vo výstupe znamená `≥`. Odporúčania a praktické body potom
nájdeš regexom `Recommendation 3\.7\.[0-9]` a podobne.

Na Windows nastav `export PYTHONIOENCODING=utf-8`; `python -I` túto premennú ignoruje,
preto v skripte volaj `sys.stdout.reconfigure(encoding='utf-8')`.

### Typické chyby v predlohách — cielene ich hľadaj

- Vymyslené alebo zamenené krstné mená (najčastejšia chyba).
- Spolupracujúci skúšajúci (`Collaborators`) vydávaní za autorov.
- Nesprávny PMID vedúci na úplne inú prácu — kontroluj aj keď názov sedí.
- Citovaný DOI nie je práca, ktorá uvádza titulkové číslo.
- Tlačová správa firmy sa týka inej štúdie než predloha tvrdí.
- **Zbytočný hedging** — „nemožno overiť" o veciach, ktoré sú priamo v abstrakte.
  Najprv over, až potom hedguj. Redakčné poznámky typu „pred publikovaním doplň"
  nikdy nenechaj v tele článku.
- Predloha tvrdí, že dôkaz neexistuje, hoci existuje — prečítaj úvod a diskusiu primárnej práce.
- Predloha kritizuje metódu, ktorú autori správne použili.
- **Predloha oslabí stanovisko zdroja.** Napr. „profylaxiu nemožno považovať za jednoznačne
  účinný štandard", pričom prehľad píše „žiadna štúdia nezistila významný účinok" a
  „odporúča sa vyhnúť sa predtransplantačnej liečbe". Vždy porovnaj formuláciu s plným textom.
- **Redakčné poznámky typu „pred publikovaním doplň" v zozname zdrojov.** Nikdy ich nenechaj
  v článku — sú to úlohy pre teba. Dohľadaj úplné bibliografické údaje (ročník, číslo, strany,
  DOI, PMC) a nahraď nimi hedging. Vágne „priaznivé výsledky" nahraď konkrétnymi číslami
  zo štruktúrovaného abstraktu a dopln kritické zhodnotenie dizajnu (fáza, n, náhradný
  ukazovateľ, otvorený dizajn).
- **Vecné chyby v samotnom zdroji** — ak ich nájdeš, oprav ich a rozdiel v článku vysvetli.
- **Dve prezentácie tej istej štúdie** (ústna prednáška a plagát) môžu mať rôzne uzávierky
  dát, a teda mierne odlišné počty udalostí a odhady. Nie je to rozpor medzi zdrojmi,
  kým to tak zdroj nepodá; over oba abstrakty a v článku vysvetli, že ide o dve
  prezentácie jedného súboru. Pri konferenčnom abstrakte bez recenzovaného plného textu
  to uveď v limitoch a v poznámke k dôkazom, nie ako hedging v každom odseku.

### Slovenská jazyková korektúra

- „dôkazový základ" / „dôkazová základňa", **nie** „evidenčný"; vyhýbaj sa kalkom z angličtiny.
- Konzistentná odborná terminológia naprieč celým článkom.
- Prechyľovanie priezvisk podľa pohlavia autora — over, nehádaj.

---

## 2. Ilustračný obrázok 16:10 (povinné)

1. Canva MCP `generate-image`, `aspect_ratio: LANDSCAPE_3_2` (enum pre 16:10 neexistuje).
   V prompte **vždy**: „no text, no letters, no words, no logos, no watermark, no faces".
   Jednotný vizuálny jazyk: tmavé takmer čierne pozadie, dramatické bočné svetlo,
   volumetrický opar, jeden farebný akcent podľa témy, polopriesvitná anatómia.
   **Ak Canva MCP v session nie je** (over `list_mcp_resources`, prázdny zoznam znamená
   žiadny konektor), vygeneruj obrázok vstavaným generátorom obrázkov
   (`experimental_image_generate`) s tým istým vizuálnym jazykom a požiadavkou na pomer
   16:10. Výstup môže mať iný rozmer: orež na presný pomer 1,6 a zmeň na 1600 × 1000
   (PIL, `LANCZOS`), potom pokračuj krokom 5. Nástroj, ktorým obrázok vznikol, v článku
   ani v poznámke neuvádzaj.
2. Canva design **`DAHWYJ0SGc0`**, strana s rozmermi **1600×1000** (napr. page_index 3,
   `PBSj9SXGdtl93QnB`). Postup:
   - `read-design` s `open_transaction: true` → vráti `transaction_id` a `locator_id`
     existujúceho full-bleed elementu. **Transakciu nemožno vymyslieť**, musí prísť odtiaľto.
   - `edit-design` s `finalize: keep_open` a operáciou `update_fill`
     (`locator_id`, `asset_type: image`, `asset_id`, `alt_text`).
   - `edit-design` s `finalize: commit` a bez operácií.
   - Transakcia vyprší po pár minútach; pri `transaction not found` otvor novú a zopakuj
     _všetky_ zmeny — čiastočné úpravy sa zahodia.
3. `export-design`, `type: png`, `pages: [N]`, `width: 1600`, `height: 1000`,
   `export_quality: pro`. Priamy download z `media.canva.com` nefunguje (podpísaná URL).
4. `curl` → `img/<slug>.png`, over `getimagesize` = 1600×1000.
5. `php tools/watermark_images.php img/<slug>.png`
   a `php tools/convert_images_webp.php img/<slug>.png`.
6. Na začiatok `content`:
   ```html
   <figure>
     <a href="img/<slug>.webp" rel="noopener noreferrer" target="_blank"
       ><img
         src="img/<slug>.webp"
         alt="…"
         width="1600"
         height="1000"
         loading="lazy"
         decoding="async"
     /></a>
     <figcaption>…</figcaption>
   </figure>
   ```
   Popisok **musí** uvádzať, že ide o ilustračnú/poloschematickú scénu, nie o snímku
   konkrétneho pacienta či výrobku.

`generate-image` po ~36 obrázkoch v krátkom slede vráti „Too many requests".

---

## 3. Vytvorenie skriptu

Skopíruj `add_TEMPLATE_article.php` → `add_<slug>_article.php`, alebo (rýchlejšie)
vezmi nedávny článok a nahraď hlavičku, `title`, `slug`, `excerpt`, `content`
a tag v `error_log`.

**Súbory `add_*_article.php` majú CRLF** — pri skriptovanej úprave zachovaj `\r\n`
(v Pythone `io.open(..., newline='')` a na záver `.replace('\n', '\r\n')`). Novovytvorený
súbor môže vyjsť v LF; pred commitom ho na CRLF preveď a over `php -l`.

| Pole      | Pravidlo                                                                                                                   |
| --------- | -------------------------------------------------------------------------------------------------------------------------- |
| `title`   | Čistý text, bez HTML                                                                                                       |
| `slug`    | Len `a-z 0-9 -`; diakritika → ASCII. **Názov súboru aj slug musia byť ASCII** — SFTP deploy zlyhá na diakritike/medzerách. |
| `author`  | `MUDr. Ľubomír Polaščín` (autor projektu, vždy)                                                                            |
| `excerpt` | ~120–220 znakov, čistý text                                                                                                |
| `content` | HTML; **nezačínaj `<h2>` zhodným s titulom**                                                                               |
| `is_top`  | `0` bežný / `1` navrchu s odznakom                                                                                         |

### Povinná typografia a prístupnosť

- Slovenské úvodzovky `„…"`, `≥`/`≤` namiesto `>=`/`<=`, jednotky `µg`/`mg/dl`.
- **Žiadne en dash ani em dash** (globálne pravidlo používateľa): v texte čiarka, dvojbodka alebo nová veta; rozsahy „3 až 7 dní“, „95 % IS 0,84 až 1,27“; strany v literatúre so spojovníkom (`481-490`).
- **Žiadny inline `style="…"`** — CSP `style-src 'self'` ho ticho zahodí; používaj triedy z `index.css`.
- Externé odkazy `target="_blank" rel="noopener noreferrer"`.
- Každá `<table>` obalená v
  `<div class="table-responsive" role="region" aria-label="…" tabindex="0">`,
  `<th scope="col">` v `<thead>`, `<th scope="row">` v riadkových hlavičkách.

### Odporúčaná stavba článku

Figure → dek (2–3 odseky) → `<h2>` sekcie → `<h2>Limity</h2>` → `<hr>` + upozornenie
pre zdravotníckych pracovníkov → `<h2>Literatúra</h2>` s číslovanými zdrojmi →
`Poznámka k dôkazom` (čo bolo overené a ako, vlastný prínos priznaj) →
`<h3>Súvisiace články</h3>` s krížovými odkazmi (slugy si over v repozitári!).

### Autori zdroja

Ak je článok spracovaním **jedného konkrétneho** zdrojového článku, doplň jeho autorov
do [source_authors.php](../../../source_authors.php). Dopĺňaj ich **sám**, aj pri Medscape
(byline je na verejne prístupnej stránke). Do mapy patrí **len autor**, nie recenzent ani
redaktor. NEpridávaj autorov štúdií len _citovaných_ v zdroji. Pôvodný článok bez
konkrétneho zdroja ostáva len pod autorom projektu.

---

## 4. Overenie pred commitom

```bash
php -l add_<slug>_article.php
php tools/phpstan.phar analyse add_<slug>_article.php --no-progress
```

V git worktree (`.claude/worktrees/…`) PHAR nie je, lebo nie je v gite; spusti
`php D:/Dev/nefro/tools/phpstan.phar analyse …` z koreňa worktree (konfigurácia
`phpstan.neon.dist` sa načíta z worktree).

PHPStan už pre nové články baseline **nevyžaduje** (šablóna sa zmenila). Baseline
negeneruj automaticky, pridaj ho len ak analýza skutočne niečo nahlási.

Rýchla kontrola obsahu:

```bash
f=add_<slug>_article.php
grep -n 'style="' $f                      # musí byť prázdne
grep -c '<table' $f; grep -c 'table-responsive' $f   # počty sa musia rovnať
grep -n 'target="_blank"' $f | grep -vc 'rel="noopener'   # musí byť 0
```

---

## 5. Commit → SFTP deploy

```bash
git add add_<slug>_article.php img/<slug>.png img/<slug>.webp tools/.watermark-manifest.json
git commit -m "content(odborne): <názov článku bez diakritiky>"
```

Post-commit hook na `main` pushne a nasadí cez SFTP. Ak článok mení **databázovú schému**,
commitni migráciu **zvlášť a PRED** kódom.

**Práca z worktree (vetva `claude/…`):** commit na vetve sa len zálohuje (`[post-commit]
… produkcia sa nasadzuje iba z main`). Nasadenie spustí až zlúčenie v hlavnom checkoute:

```bash
git -C D:/Dev/nefro status --short          # musí byť prázdne (súbežné agenty!)
git -C D:/Dev/nefro merge --ff-only <vetva> # post-merge -> local_gate -> SFTP -> zálohy
```

Spúšťaj ho na pozadí, trvá viac minút. Deploy **nové** `add_*_article.php` zámerne
nespúšťa (len upravené); UPSERT nového článku urob ručne podľa kroku 6.

`git commit` vrátane hooku beží bežne dlhšie než 2 minúty a Bash ho utne. **Neopakuj ho** —
over skutočný stav: `git log --oneline -1`, `git log --oneline -1 origin/main` a
`sh hooks/deploy.sh --remote-commit`. Ak sa všetky tri zhodujú, commit, push aj nasadenie
prebehli a stačí pokračovať.

---

## 6. Spustenie na serveri

```bash
ssh -i "$HOME/.ssh/nefro_deploy" -p 26650 -o StrictHostKeyChecking=accept-new \
    uid58858@shell.r1.websupport.sk \
    "php /data/8/6/868f981d-e598-4e71-b7f5-246f2e180cef/polascin.net/sub/nefro/add_<slug>_article.php"
```

Očakávaný výstup nového článku: `1 vložených, 0 aktualizovaných` a
`Zaradených do fronty avíz: 0`.

**Avíza sa pri publikovaní článku neposielajú**, pokiaľ používateľ v tej istej
úlohe výslovne nepožiada, aby sa zaradili. V skripte je `'enqueue_newsletter' => false`
povinné aj pri prvom vložení. Do komentára skriptu to napíš. Re-run po úprave
obsahu dá `0 vložených, 1 aktualizovaných` a fronta ostane prázdna. Pri dávke
viacerých článkov by každý odberateľ dostal N e-mailov naraz, preto aj vtedy
ostáva `false`, kým používateľ dávku avíz výslovne neschváli.

### Zaradenie do pravidelného týždenného prehľadu

Po potvrdenom verejnom zverejnení over identifikátor článku, finálny permalink a skutočný čas prvého zverejnenia v publikačnom zázname. Skontroluj zaradenie do príslušného týždenného obdobia v náhľade alebo ekvivalentnej kontrole iba na čítanie. Overenie nezastaví publikáciu už schváleného článku, ale ak článok v prehľade chýba, zaznamenaj to ako otvorený krok a oprav príčinu. Pravidelný prehľad nemá byť podmienený odoslaním individuálneho avíza. Nezapínaj existujúce okamžité avíza, nespúšťaj ručné rozosielanie ani opakované odoslanie starého prehľadu. Zmeny staršieho článku sa samy osebe nerátajú ako nové zverejnenie.

Pozor: úprava obsahu starších článkov so starou šablónou (`INSERT IGNORE`) nemusí
zabrať — vtedy updatuj DB priamo + zavolaj `generateArticlePdf`.

---

## 7. PDF a live kontrola

```bash
sh sync_article_pdfs.sh
```

V PowerShelli `sh` nie je na `PATH`; použi `& 'C:\Program Files\Git\bin\sh.exe' sync_article_pdfs.sh`.
Skript sám commitne aj nasadí, preto ho nespúšťaj súbežne s inou prácou v repozitári.

Preregeneruje neaktuálne PDF na serveri (`--stale`), stiahne ich do `pdf/` a commitne.
Over, že PDF obsahuje ilustráciu:

```bash
php -r '$c=file_get_contents("pdf/<slug>.pdf"); echo preg_match_all("#/Image#",$c)."\n";'
```

`>= 3` = logo + vodoznak + ilustrácia. Menej než 100 kB = obrázok chýba.

Pri hromadnej regenerácii: stiahni PDF **bez commitu medzi regeneráciou a stiahnutím**,
inak deploy prepíše dobré serverové PDF starou verziou.

Live kontrola:

```bash
curl -s "https://nefro.polascin.net/article.php?slug=<slug>" -o /tmp/art.html -w "HTTP %{http_code}\n"
grep -c "<title>" /tmp/art.html        # 1
grep -ci "fatal error" /tmp/art.html   # 0
grep -o 'img/<slug>[^"]*' /tmp/art.html | head -1
```

⚠️ **Nepoužívaj `curl -A "Mozilla/5.0"`** — WAF hostingu tento skrátený UA vyhodnotí ako
skener a vráti HTTP 466. Predvolený `curl` UA aj úplný prehliadačový UA prechádzajú.
Hodnoť **telo odpovede**, nie len stavový kód. Limit `curl` je 20 požiadaviek/min
(`bot_trap.php` zabanuje aj agenta).

---

## 8. Príspevky na sociálne siete

Tento krok nie je tiché pokračovanie každého článku. Odoslanie príspevku je správa
v mene používateľa. Urob ho len vtedy, keď o sociálne siete požiada v tej istej úlohe.

Keď požiada, platia tieto body:

1. Veľmi krátke zhrnutie v slovenčine a v angličtine, až po live kontrole, s odkazom na
   `https://nefro.polascin.net/article.php?slug=<slug>`. V slovenčine odstráň anglicizmy,
   bohemizmy, čechizmy a kalky. V oboch jazykoch skontroluj terminológiu, gramatiku,
   interpunkciu, diakritiku a mieru istoty. Čísla nezaokrúhľuj inak než v článku.
   Nepoužívaj textGrain ani obdobné postupy. Prilož aj verziu do 280 znakov pre X.
2. Ilustrácia k príspevkom bez textu, písmen, čísel, loga a tvárí, v pomere 16:10
   (v Canve najbližší dostupný `LANDSCAPE_3_2`, export 1600 × 1000). Pre príspevky
   použi **iný motív** než v článku, aby sa obrázky na profile neopakovali.
3. **Uloženie na Google Disk účtu polascin@gmail.com.** Konektor Google Drive prijíma
   binárny obsah len cez `base64Content`, čo pri obrázku 1600 × 1000 prekročí limit
   výstupu nástroja (PNG ≈ 1,7 MB → ≈ 2,2 mil. znakov base64). Preto **kopíruj súbor
   priamo do lokálnej synchronizovanej zložky**:

   ```
   G:\Môj disk\polascin.net obálky blogu\<RRRR-MM-DD>-<slug>.png
   ```

   `G:\Môj disk` je koreň Disku účtu polascin@gmail.com (overené cez konektor,
   `parentId` = `0AJovQ1J8xonsUk9PVA`). Plná kvalita, bez limitu veľkosti. Po kopírovaní
   over synchronizáciu konektorom:
   `search_files` s `title contains '<RRRR-MM-DD>-<slug>'` — súbor sa objaví do minúty.
   Texty príspevkov ulož konektorom ako dokument do koreňa Disku pod názvom
   `<RRRR-MM-DD> <téma>, príspevky` (zavedená konvencia). **Ak konektor v session nie je**,
   ulož ich priamo do koreňa `G:\Môj disk` ako `.docx` s tým istým názvom; súbor sa
   zosynchronizuje rovnako, len nebude natívnym Dokumentom Google. Priečinok s obrázkami
   sa volá presne `polascin.net obálky blogu` (bez pomlčky, jedna medzera; Drive id
   `1a_g8vTcMH3hIA2rECaV0aRVoPp3xfwFC`, overené konektorom aj lokálne 3. a 8. 11. 2026;
   staršia verzia skillu uvádzala en dash chybne).
   Dokument s textami vytvoríš cez `create_file` s `parentId: 0AJovQ1J8xonsUk9PVA`,
   `contentMimeType: text/plain` a `textContent`; konektor ho prevedie na Dokument Google.

4. Príspevok aj s obrázkom zverejni na `x.com/polascin`, `facebook.com/lubomir.polascin`,
   `linkedin.com/in/lubomirpolascin` a `threads.com/@lubomirpolascin`.

   ⚠️ **Overené opakovane 1., 3. a 8. 11. 2026:** pre X, Facebook, LinkedIn ani
   Threads nie je pripojený žiadny MCP konektor. Pred odkazom na konektor vždy over
   namespace (`GetDynamicTools`); zoznam sa medzi session mení.

   **Odkaz na Facebooku vlož vždy naraz, nikdy ho nepíš po znakoch.** Facebook si pri písaní sťahuje náhľad každého medzistavu adresy (`/article.p`, `slug=sed` a podobne). Dňa 22. 12. 2026 to bolo až 536 požiadaviek za minútu, čo vyčerpalo limit hostingu, a server potom vracal chybu 429 Facebooku aj ostatným návštevníkom. Limit vynucuje OpenResty pred Apachom, v PHP ani v `.htaccess` sa zmeniť nedá.

   - Nepoužívaj akciu `type` na text s odkazom. Zameraj textové pole a celý odkaz s medzerou na konci vlož cez `document.execCommand('insertText', false, url + ' ')` alebo zo schránky. Overené 22. 12. 2026: 13 požiadaviek, všetky 200, náhľad vznikol aj s obrázkom.
   - Rovnako postupuj na Threads (preventívne, samostatne to merané nebolo).
   - Ak náhľad napriek tomu hlási 429, počkaj niekoľko minút a odkaz vlož znova raz, neopakuj ho v slučke.

   **Keď používateľ social výslovne vyžiadal a MCP chýba:**
   1. Vždy priprav balík (SK+EN + X≤280, ilustrácie 16:10 na Disku
      `G:\Môj disk\polascin.net obálky blogu\`, texty ako Google Doc alebo
      lokálny `.md`/`.docx` v koreňi Disku / `scratch/`).
   2. Ak je v IDE prehliadači aktívna prihlásená session danej siete, môžeš
      skúsiť **text + odkaz** (bez hesla; heslá nikdy nezadávaj). Po kliknutí
      „Uverejniť“ **over na profile**, či príspevok naozaj je; neúspešný pokus
      nevydávaj za zverejnenie.
   3. **Médiá (obrázok):** `DOM.setFileInputFiles` cez CDP je zakázané. Príloha
      vyžaduje Computer Use (OS dialóg). Sidecar Computer Use môže byť
      nedostupný (`sidecar_unavailable`) — vtedy text+odkaz alebo STOP s balíkom.
   4. Ak session nie je prihlásená / pokus zlyhá: povedz rovno, odovzdaj balík,
      nepredstieraj zverejnenie.

   PowerShell: `sh` nie je na PATH; použi
   `& 'C:\Program Files\Git\bin\sh.exe'` (deploy/PDF sync).

5. Po zverejnení skontroluj, že príspevok na profile je a že odkaz na článok sedí.
   Čo sa nepodarilo, povedz menovite.

---

## Regenerácia existujúceho článku

Uprav `content`/`excerpt`/`title` v jeho `add_<slug>_article.php`, potom kroky 4 → 7.
UPSERT prepíše obsah, newsletter sa neposiela, `published_at` ostáva.

## Len preregenerovať PDF

```bash
sh sync_article_pdfs.sh      # všetky chýbajúce + neaktuálne
```

Cielene na serveri: `php generate_all_article_pdfs.php --slug=<slug> --force`.

---
