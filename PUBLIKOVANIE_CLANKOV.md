# Ako publikovať články

Na portáli sú **dve kategórie** článkov:

| Kategória                          | `category`  | Kde sa zobrazí                                        | Šablóna                            |
| ---------------------------------- | ----------- | ----------------------------------------------------- | ---------------------------------- |
| **Odborné**                        | `odborne`   | Úvodná stránka ([index.php](index.php))               | `add_TEMPLATE_article.php`         |
| **Pre pacientov** (populariza­čné) | `popularne` | Sekcia „Pre pacientov“ ([populars.php](populars.php)) | `add_TEMPLATE_popular_article.php` |

Oba typy zdieľajú rovnakú databázovú tabuľku `articles`, rovnaké zobrazenie cez
[article.php](article.php), newsletter, vyhľadávanie aj sitemap. Líšia sa len
poľom `category` a tým, kde sú vypísané.

---

## Postup (platí pre obe kategórie)

1. **Skopíruj šablónu** podľa typu článku → `add_<slug>_article.php`
   ```bash
   # odborný článok
   cp add_TEMPLATE_article.php add_<slug>_article.php
   # článok pre pacientov
   cp add_TEMPLATE_popular_article.php add_<slug>_article.php
   ```
2. **Obrázky** (ak nejaké sú) ulož do priečinka `img/`, odkazuj relatívne `src="img/…"`.
3. **Vyplň polia** `title`, `slug`, `excerpt`, `content` (a prípadne `is_top`, `published_at`).
4. **Commit** → súbory sa automaticky nahrajú na produkciu (post-commit SFTP hook):
   ```bash
   git add add_<slug>_article.php img/<obrazky>
   git commit -m "content(<sekcia>): <názov článku>"
   ```
5. **Spusti skript na serveri** cez SSH (vloží článok do databázy):
   ```bash
   ssh -i "$HOME/.ssh/nefro_deploy" -p 26650 \
       uid58858@shell.r1.websupport.sk \
       "php /data/8/6/868f981d-e598-4e71-b7f5-246f2e180cef/polascin.net/sub/nefro/add_<slug>_article.php"
   ```
6. **Skontroluj** výsledok na webe.

---

## Pre AI agentov — presný recept

> Deterministický postup pre automatizované pridanie aj regeneráciu. Skript je
> **idempotentný UPSERT** — ten istý súbor sa používa na vloženie aj na úpravu.

### 0) Predletová kontrola (povinná, pred písaním článku)

```bash
sh tools/publish_preflight.sh
```

V PowerShelli: `& 'C:\Program Files\Git\bin\sh.exe' tools/publish_preflight.sh`.
Overí vetvu, hooky, zaostávanie za `origin/main`, nesledované súbory, ktoré by
prekážali zlúčeniu, dostupnosť zálohy `server` a produkcie a spustí lokálnu bránu.
Pri chybe najprv odstráň príčinu; bránu neobchádzaj. Dôvod: 28. 12. 2026 sa chyba
testu zálohovania na Windows ukázala až pri commite hotových článkov.

- Pracovnú kópiu nezakladaj v `.claude/`, vzdialené nástroje tam nemajú povolený
  zápis. Použi hlavný checkout alebo `tmp/` (ignorovaný Gitom).
- Pri nahrávaní obrázkov konektorom Google Drive nastav
  `disableConversionToGoogleType: true`, inak z PNG vznikne dokument Google.
- Príspevky na sociálne siete zverejni až po HTTP 200 článku.
- Súhrnné číslo z metaanalýzy uvádzaj v perexe aj v príspevku s tým menovateľom,
  z ktorého pochádza (napr. „v dvoch štúdiách“), nie s počtom všetkých štúdií.

### Bez avíz a newslettera

Pri pokyne „bez avíz a newslettera“ alebo rovnocennom pokyne nastav v odbornej aj pacientskej šablóne `$suppressNewsletter = true;` a ponechaj `'enqueue_newsletter' => false`. V skripte bez tejto premennej odovzdaj funkcii `upsertArticles()` vo voľbách `'suppress_newsletter' => true`. Po opakovanom spustení v produkcii vždy over všetky dotknuté články príkazom `bash tools/verify_article_newsletter.sh SLUG [ĎALŠÍ_SLUG ...]`. Namiesto zástupných názvov uveď skutočné slugy oddelené medzerami. Bez úspešnej kontroly na WebSupporte neoznač úlohu za dokončenú. Samotné „bez avíz“ nemení zaradenie do týždenného prehľadu.

Voľba platí pre celú dávku. Pri rôznych pokynoch rozdeľ články do samostatných volaní. Zákaz sa uloží súčasne s článkom do `articles.suppress_newsletter` a zostane zachovaný aj po bežnej úprave. Nové slugy nepridávaj do zoznamu historických výnimiek. Bez výslovného pokynu zákaz neruš.

Pri každom spustení so zákazom vrátane opakovaného behu bez zmien sa automaticky kontrolujú obidva fronty avíz, výber do prehľadu aj jeho HTML za sedemdňové obdobie zahŕňajúce dátum publikácie. Záverečná kontrola cez SSH vyžaduje aj verejný stav článku. Pre každý slug over ID, kategóriu, `suppress_newsletter=1`, `user_queue=0`, `subscriber_queue=0`, `digest=false` a `digest_html=false`. Pri chybe skontroluj príčinu a overenie zopakuj. Nevymazávaj staré záznamy vo frontoch a nespúšťaj rozosielanie ani zápis do histórie prehľadov.

Pri prvom nasadení na staršiu databázu doplň pred nahratím kódu stĺpec podľa `setup_db.php` príkazom `ALTER TABLE articles ADD COLUMN IF NOT EXISTS suppress_newsletter TINYINT(1) NOT NULL DEFAULT 0`. Pri ďalších článkoch už zmena schémy nie je potrebná.

### A) Pridať nový článok

1. **Vyber šablónu podľa kategórie** a skopíruj na `add_<slug>_article.php`:
   - odborný → `cp add_TEMPLATE_article.php add_<slug>_article.php`
   - pre pacientov → `cp add_TEMPLATE_popular_article.php add_<slug>_article.php`
     (kategória `popularne` je v popular šablóne napevno — needituj ju).
2. **Slug:** len `a-z 0-9 -`, diakritika → ASCII (`á→a č→c š→s ž→z ľ→l ý→y í→i …`).
   Názov súboru aj `slug` musia byť ASCII (SFTP deploy zlyhá na diakritike/medzerách).
3. **Vyplň** `title`, `slug`, `excerpt` (~120–220 znakov, čistý text), `content` (HTML),
   prípadne `is_top`, `published_at`. `author` ponechaj `MUDr. Ľubomír Polaščín`,
   ak nie je dôvod inak. Obrázky do `img/`, relatívne `src="img/…"`, `loading="lazy"`.
4. **Typografia (povinné):** slovenské úvodzovky `„…"`, pomlčka `–`, `≥`/`≤` namiesto
   `>=`/`<=`, jednotky `µl`/`mg/dl`. Žiadny inline `style="…"` (CSP `style-src 'self'`
   ho ticho zahodí — používaj triedy z `index.css`). `content` **nezačínaj `<h2>`**
   zhodným s titulom. Externé odkazy `target="_blank" rel="noopener noreferrer"`.
5. **Tabuľky (povinné, RES/ACC):** každá `<table>` musí byť obalená v
   `<div class="table-responsive" role="region" aria-label="…" tabindex="0">`,
   inak široká tabuľka spôsobí horizontálne rolovanie celej stránky na mobile.
   Hlavičky `<thead>` majú mať `<th scope="col">`, riadkové hlavičky `<th scope="row">`.
6. **Overenie pred commitom:** `php -l add_<slug>_article.php` a
   `php tools/phpstan.phar analyse add_<slug>_article.php --no-progress`
   Pri celoprojektovej kontrole použi `--memory-limit=1G`. Aktuálna šablóna
   nevyžaduje novú položku v baseline. Ak PHPStan preukáže mŕtvy fallback
   `?? '(bez titulu)'` nad známym literálovým poľom, odstráň ho v danom súbore;
   pri neistom tvare poľa ho zachovaj. Chybu neopravuj automatickým rozšírením
   ani regenerovaním `phpstan-baseline.neon`.
   Štýl over ešte pred prvým commitom:
   `php tools/php-cs-fixer.phar fix --dry-run --diff add_<slug>_article.php`
   (častá odchýlka: chýbajúci prázdny riadok za `<?php` pred komentárom `//`).
   Po zverejnení by oprava štýlu pri nasadení spustila produkčný UPSERT článku.
   Redakčné doklady (snímky príspevkov, kontroly zdrojov, `posts.json`) patria do
   `editorial/`; adresár sa nenasadzuje a `.htaccess` ho zamieta. Nedávaj doň nič,
   čo má byť verejne dostupné, a obrázky článku ukladaj iba do `img/`.
7. **Commit** (post-commit hook nahrá SFTP na produkciu):
   `git add add_<slug>_article.php img/… && git commit -m "content(<sekcia>): <titul>"`
8. **Spusti na serveri** cez SSH (vloží do DB + podľa skriptu prípadne PDF):
   ```bash
   ssh websupport "cd polascin.net/sub/nefro && php add_<slug>_article.php"
   ```
   V šablóne je `'enqueue_newsletter' => false`. Avíza sa **neposielajú**, pokiaľ
   používateľ v tej istej úlohe výslovne nepožiada o zaradenie. Očakávaný výstup
   pri prvom vložení bez avíz: `1 vložených, 0 aktualizovaných` a
   `Zaradených do fronty avíz: 0`. Zopakuj migráciu. Pri nezmenenom článku očakávaj preskočenie bez nového vloženia. Pri zákaze rozosielania dokonči aj kontrolu podľa časti „Bez avíz a newslettera“.
9. **Sync PDF do gitu:** `sh sync_article_pdfs.sh` (stiahne PDF zo servera + commitne).
10. **Over live:** `curl -s "https://nefro.polascin.net/article.php?slug=<slug>"` —
   ⚠️ **nepoužívaj skrátené `-A "Mozilla/5.0"`** — WAF hostingu tento reťazec vyhodnotí
   ako skener a vráti **HTTP 466 „Access Forbidden"**. Predvolený `curl` UA aj úplný
   prehliadačový UA prechádzajú (HTTP 200). Hodnoť **telo**, nie stavový kód —
   HTTP 200, žiadny `Fatal error`, jeden `<title>`, správna typografia.

> 👥 **Pôvodní autori zdroja (krok navyše, ak je článok spracovaním cudzieho
> zdroja).** Pole `author` je vždy len **autor projektu** (`MUDr. Ľubomír
> Polaščín`), takže pôvodní autori zdrojového článku sa k autorom **nepridajú
> sami**. Ak je článok slovenským spracovaním KONKRÉTNEHO zdrojového článku,
> doplň jeho autorov do **[source_authors.php](source_authors.php)** (mapa
> `slug => [mená]`) — je **autoritatívna** a zobrazí ich vo widgete „Zúčastnení
> autori" aj vo filtri `?autor=`. Mená získavaj len z **otvorených
> bibliografických API** (Crossref `filter=alternative-id:<PII>`, PubMed/eutils,
> DOI), z verejných tlačových správ alebo z **bylinu na verejne prístupnej
> stránke zdroja** (Medscape Reference a pod. — stačí `curl` + strip HTML;
> `WebFetch` tam vracia 402) — **nikdy obchádzaním paywallu**. Autorov z
> Medscape dopĺňaj sám, nenechávaj to na používateľa. Do mapy patrí len
> **autor** (byline), nie recenzent ani redaktor. Notácia „Meno Priezvisko" kvôli
> agregácii naprieč článkami. Bez mapy funguje len obmedzený fallback: prvý
> autor z presnej značky `Zdroj:` v obsahu (zoznam `Zdroje` sa neparsuje).
> Pôvodný (originálny) článok bez konkrétneho zdroja ostáva len pod autorom
> projektu — to je správne. **NEpridávaj autorov štúdií/odporúčaní len
> _citovaných_ v origináli** (napr. zoznam „Zdroje" pod pôvodným článkom) —
> mapa je len pre autorov skutočného spracovaného zdroja.

> 📣 **Sociálne siete** nie sú automatická súčasť publikovania. SK + EN zhrnutie,
> ilustrácia bez textu, uloženie na Google Disk a zverejnenie na X, Facebook,
> LinkedIn a Threads rob len vtedy, keď o to používateľ v tej istej úlohe výslovne
> požiada. Nepoužívaj textGrain ani obdobné postupy. Čo sa nepodarí zverejniť,
> nevydávaj za hotové. Postup: `.claude/skills/publikuj-odborny-clanok/SKILL.md`
> (sekcia 8) a `.cursor/rules/odborny-clanok-social.mdc`.

### B) Regenerovať / upraviť existujúci článok

1. **Uprav `content`/`excerpt`/`title`** priamo v jeho `add_<slug>_article.php`
   (alebo v šablóne, ak skript ešte neexistuje — vtedy ho najprv vytvor ako v A).
2. Kroky **6–7** ako vyššie (lint + commit/deploy).
3. **Spusti na serveri** ten istý skript (krok 8). UPSERT prepíše obsah; očakávaný
   výstup: `0 vložených, 1 aktualizovaných` a **`Zaradených do fronty avíz: 0`**
   (pri update sa newsletter zámerne neposiela). `updated_at` sa posunie.
4. **Sync PDF:** `sh sync_article_pdfs.sh` — `--stale` na serveri preregeneruje PDF
   (deteguje zmenu podľa `updated_at`), stiahne ho do `pdf/` a commitne.
5. **Over live** (krok 10).

> ⚠️ **Newsletter avíza** sa predvolene **neposielajú** (`enqueue_newsletter` => false
> v šablóne aj pri prvom vložení). Zaradenie do fronty len na výslovnú žiadosť
> v tej istej úlohe. Pri regenerácii (`rc === 2`) sa avíza neposielajú vždy.

### C) Len preregenerovať PDF (bez zmeny obsahu)

Ak je obsah v DB správny, ale PDF chýba/je neaktuálne:

```bash
sh sync_article_pdfs.sh          # všetky chýbajúce + neaktuálne (--stale)
```

Alebo cielene na serveri: `php generate_all_article_pdfs.php --slug=<slug> --force`.

---

## Polia článku

| Pole           | Význam          | Pravidlá                                                                                                                         |
| -------------- | --------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `title`        | Nadpis (`<h1>`) | Čistý text, bez HTML                                                                                                             |
| `slug`         | Časť URL        | Len `a-z 0-9 -`, unikátny, diakritika → ASCII (á→a, č→c, š→s, ž→z, ľ→l)                                                          |
| `author`       | Autor           | Predvolene `MUDr. Ľubomír Polaščín`                                                                                              |
| `published_at` | Dátum/čas       | Predvolene teraz; uprav ak treba                                                                                                 |
| `is_top`       | Odporúčaný      | `0` bežný / `1` navrchu s odznakom                                                                                               |
| `excerpt`      | Perex           | 1–2 vety, čistý text, ~120–220 znakov                                                                                            |
| `content`      | Telo (HTML)     | Nezačínaj `<h2>` zhodným s titulom; nadpisy `<h2>/<h3>`, zoznamy `<ul>/<ol>`, odkazy `target="_blank" rel="noopener noreferrer"` |

> **UPSERT (idempotentné):** šablóny používajú `INSERT … ON DUPLICATE KEY UPDATE`.
> Prvé spustenie článok **vloží** a pri `regenerate_pdf` vygeneruje PDF; newsletter
> avízo sa predvolene **neposiela**. Opätovné spustenie po úprave obsahu článok
> **prepíše** (regenerácia obsahu aj PDF) a fronta ostáva prázdna.
> `published_at` ostáva zachované. Alternatíva bez skriptu: **Administrácia → Správa článkov**.

---

## PDF verzia článku (bonus na stiahnutie)

Pri spustení `add_<slug>_article.php` na serveri sa **automaticky vygeneruje PDF**
verzia článku z jeho obsahu (cez `wkhtmltopdf`), uloží sa do `pdf/<slug>.pdf` a priradí
k článku (`articles.pdf_file`). PDF je bonus na stiahnutie pre **prihlásených**
používateľov — servíruje [download_pdf.php](download_pdf.php); priečinok `/pdf` je inak
cez `.htaccess` blokovaný.

- Generovanie zabezpečuje [pdf_generator.php](pdf_generator.php) (`generateArticlePdf()`).
  Volá sa **automaticky**:
  - zo **šablón** po vložení nového článku,
  - z **Administrácia → Správa článkov** po vytvorení aj **úprave** článku
    (po audite, slovenskej korektúre/revízii… sa PDF preregeneruje),
- Vyžaduje `wkhtmltopdf` (na produkčnom serveri je k dispozícii). Ak chýba, uloženie
  článku prebehne normálne, len bez PDF.
- **Hromadné / stale dogenerovanie** na serveri:
  `php generate_all_article_pdfs.php` (chýbajúce), `--stale` (chýbajúce **aj
  neaktuálne** podľa `updated_at`), `--force` (všetky), `--slug=<slug>`, `--limit=N`.

### Zosúladenie PDF do gitu (po zmene obsahu)

PDF vznikajú na serveri. Po zmene obsahu (audit, korektúra, nový/upravený článok)
spusti z koreňa projektu:

```bash
sh sync_article_pdfs.sh
```

Skript na serveri preregeneruje neaktuálne PDF (`--stale`), stiahne ich do `pdf/`
a commitne zmeny (post-commit hook → push + deploy). Tým ostávajú PDF v gite
zosúladené s aktuálnym obsahom článkov.

---

## Rozdiely podľa kategórie

- **Odborné** (`add_TEMPLATE_article.php`) — odborný jazyk, určené lekárom; zobrazujú
  sa na úvodnej stránke.
- **Pre pacientov** (`add_TEMPLATE_popular_article.php`) — jednoduchý jazyk, obrázky,
  pre verejnosť. **Prvý `<img>` v obsahu** sa stane náhľadom karty.
  👉 Detailný návod: **[PUBLIKOVANIE_PRE_PACIENTOV.md](PUBLIKOVANIE_PRE_PACIENTOV.md)**.

## Zmena kategórie / úprava

Cez **Administrácia → Správa článkov** vieš pri každom článku prepnúť pole
**Kategória** (Odborný ↔ Pre pacientov) a upraviť titul, perex, obsah, dátum a
stav „Zverejnený“ — bez nového skriptu.

---

## Súvisiace súbory

- [add_TEMPLATE_article.php](add_TEMPLATE_article.php) — šablóna odborného článku
- [add_TEMPLATE_popular_article.php](add_TEMPLATE_popular_article.php) — šablóna článku pre pacientov
- [PUBLIKOVANIE_PRE_PACIENTOV.md](PUBLIKOVANIE_PRE_PACIENTOV.md) — detailný návod pre sekciu „Pre pacientov“
- [admin_articles.php](admin_articles.php) — správa a kategorizácia článkov
