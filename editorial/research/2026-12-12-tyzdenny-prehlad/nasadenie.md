# Nasadenie: osem odborných článkov z týždenného prehľadu 5. až 11. 12. 2026

Vetva: `claude/clanky-tyzdenny-prehlad-2026-12-11` (GitHub `origin`).
Texty článkov, `source_authors.php` a texty pre siete sú na vetve hotové. Chýbajú ilustrácie
`img/<slug>.png` a `.webp`, nasadenie, UPSERT, PDF, kontroly a siete.

Postup podľa skillu `publikuj-odborny-clanok`. Avíza ani newsletter neposielať
(`enqueue_newsletter => false` je v každom skripte).

## Články a ilustrácie (Canva media id)

| # | Slug | Ilustrácia článku | Obrázok pre siete |
|---|------|-------------------|-------------------|
| 1 | semaglutid-rocny-sklon-egfr-metaanalyza | MAHdi9PCAfk | MAHdi8aYxc8 |
| 2 | vysoko-normalna-albuminuria-a1-diabetes-pokles-egfr | MAHdi0bi8mI | MAHdi3nLn88 |
| 3 | romosozumab-alendronat-kardiovaskularne-riziko-ckd | MAHdi7VXqYM | MAHdiwTq4D4 |
| 4 | modifikovany-kreatininovy-index-mortalita-peritonealna-dialyza | MAHdi4Qz5rY | MAHdi0yc-ZI |
| 5 | citrat-heparin-uzatvaracie-roztoky-dialyzacne-katetre | MAHdi08aShk | MAHdiwK9MkY |
| 6 | kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi | MAHdiwfR4Lk | MAHdiy42Vvg |
| 7 | skorovaci-balon-balon-s-liekom-stenoza-dialyzacneho-pristupu | MAHdi7kuvSU | MAHdi8d-tC0 |
| 8 | lokoregionalna-lokalna-anestezia-zakladanie-avf | MAHdi3bZRWo | MAHdi7Pc9WY |

Všetky obrázky sú vygenerované v Canve v pomere 3:2, bez textu. Export na 1600 × 1000 cez
design `DAHWYJ0SGc0` (strana 1600 × 1000, `update_fill`, potom `export-design`), alebo
stiahnuť a orezať na pomer 1,6 a zmenšiť na 1600 × 1000 (PIL, LANCZOS).

## Kroky pre každý článok (postupne, každý dokončiť celý)

1. `img/<slug>.png` 1600 × 1000, `php tools/watermark_images.php img/<slug>.png`,
   `php tools/convert_images_webp.php img/<slug>.png`. Skript článku už odkazuje na `img/<slug>.webp`.
2. `php -l` a PHPStan na `add_<slug>_article.php`.
3. Commit obrázka (a manifestu vodoznaku) na vetvu, potom `git merge --ff-only` do `main`
   v hlavnom checkoute (post-merge hook nasadí cez SFTP). Pred merge `git status --short` musí byť prázdne.
4. UPSERT cez SSH: `php .../add_<slug>_article.php` → očakávané `1 vložených` a
   `Zaradených do fronty avíz: 0`. Druhý beh (idempotencia) → `0 vložených, 1 aktualizovaných`, fronta 0.
5. `sh sync_article_pdfs.sh`, over `/Image` ≥ 3 v `pdf/<slug>.pdf`.
6. Live kontrola `https://nefro.polascin.net/article.php?slug=<slug>` (HTTP 200, 1× `<title>`,
   0× „fatal error“, obrázok v HTML) a domovskej stránky; `DEPLOY_COMMIT` vs. `git rev-parse --short HEAD`.
7. Kópia ilustrácie článku aj obrázka pre siete na Google Disk účtu polascin@gmail.com do priečinka
   `nefro.polascin.net/obrazky/2026-12` (vytvoriť, ak neexistuje), názvy
   `2026-12-12-<slug>.png` a `2026-12-12-<slug>-siete.png`.

## Siete

Texty: `socialne-siete.md` v tomto priečinku (SK a EN, X a Threads ako vlákno SK potom EN,
Facebook a LinkedIn SK a EN v jednom príspevku). Zverejniť až po live kontrole článku.
Pre X, Facebook, LinkedIn ani Threads nie je MCP konektor; postup podľa sekcie 8 skillu
(prihlásená session v prehliadači, médiá cez Computer Use, overiť viditeľnosť na profile,
nikdy nepredstierať zverejnenie). Čo sa nepodarí, nahlásiť menovite.
