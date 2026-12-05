# TODO

## Slučky ACTIVE (obnovené majiteľom 2026-11-06 popoludní)

## Hotové (súhlas 2026-11-07): 8 mŕtvych odkazov v článkoch (Beh 173 → Beh 188)

| Článok (add_*_article.php)                                  | Starý odkaz                                            | Návrh                                                                                                                              |
| ----------------------------------------------------------- | ------------------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------------- |
| nahrada-funkcie-obliciek-stredna-vychodna-europa-era-trendy | portalcris.lsmuni.lt …/0ffc5593…/content               | portalcris.lsmuni.lt/server/api/core/bitstreams/cc93e432-acf8-4aff-8036-1c48170fa481/content                                       |
| vysetrenie-hematurie-nefrologicka-prax-algoritmus           | auanet.org …/Microhematuria-Guideline.pdf              | auanet.org/documents/Guidelines/PDF/2025%20Guidelines/MH%20Unabridged%20FINAL.pdf                                                  |
| improvizovana-hemodialyza-kvalita-vody-dialyzacneho-roztoku | ukkidney.org …/guideline-water-treatment-systems-…     | ukkidney.org/wp-content/uploads/drupal-archive/RAandARTGuidelineVersion%2012_0.pdf (alebo vydanie 2026 na guidelines.ukkidney.org) |
| improvizovana-hemodialyza-kvalita-vody-dialyzacneho-roztoku | chinadaily.com.cn/life/2013-01/22/content_16152514.htm | covid-19.chinadaily.com.cn/life/2013-01/22/content_16152514.htm                                                                    |
| krce-kostroveho-svalstva-dialyza-prevalencia-metaanalyza    | fda.gov …-qualaquin-quinine                            | web.archive.org/web/20260213080223/ (FDA DSC Qualaquin)                                                                            |
| alogliptin-dpp4-inhibitory-oblickove-vysledky-diabetes      | fda.gov/media/96895/download                           | web.archive.org/web/20251214080356/https://www.fda.gov/media/96895/download                                                        |
| skor-nez-pacienta-oznacime-nespolupracujuceho               | library.samhsa.gov …/sma14-4884.pdf                    | web.archive.org/web/20250904005813/ (SAMHSA SMA14-4884)                                                                            |
| krvna-skupina-a-mortalita-hemodialyza                       | omu.ac.jp …/entry-24436.html                           | nenájdené: odstrániť (ostáva DOI 10.1016/j.ekir.2026.106558) alebo AlphaGalileo ako sekundárny zdroj                               |

## Ďalej

1. Audit kalkulačiek bez PubMed odkazu proti primárnemu zdroju (citácia + prahy).
2. Voliteľné so súhlasom: zmazať nahradené vetvy `fix/gupta-mg-cutoff-2026-11-03`, `fix/adpkd-mayo-2026-11-03`.
3. Čaká na majiteľa: limity korekcie hyponatrémie v calculator_na.php (Beh 153).
4. Čaká na majiteľa: CRRT bez korekcie predilúcie a bez citácie KDIGO (Beh 157).
5. Čaká na majiteľa: IgAN koeficienty nezodpovedajú opísanému modelu (Beh 158).
6. Voliteľné: dirty worktree `expert-article-review-social-9d76d4` (mimo main).

## Slučka PAUSED (2026-11-07 07:30)

## Hotové: slučka 2026-11-07-ar (odkazy v článkoch, Beh 188)

- [x] 7 článkov, UPSERT + PDF; naživo overené; deploy `04572420`

## Hotové: slučka 2026-11-07-aq (jeden h1, Beh 187)

- [x] header h1 len bez vlastného nadpisu; článok h1; 13 stránok = 1 h1; deploy `2f2a48c7`

## Hotové: slučka 2026-11-07-ap (PHPStan 6, Beh 186)

- [x] tools/ typy; phpstan.neon.dist level: 6; celý projekt 0 chýb

## Hotové: slučka 2026-11-07-ao (typy runtime, Beh 185)

- [x] 22 súborov; PHPStan 6 = 30; ranný ops_health s kontrolou fatálnych chýb PASS; deploy `59147646`

## Hotové: slučka 2026-11-07-an (veľkosť stránok, Beh 184)

- [x] index 313 → 235 kB (datalist autorov); 64 stránok zmeraných; deploy `ea377a33`

## Hotové: slučka 2026-11-07-am (datalisty adresy, Beh 183)

- [x] register/profil kompaktné datalisty; 1,5 MB → 517 kB; autofill overený v prehliadači; deploy `ddccc9ba`

## Hotové: slučka 2026-11-07-al (typy 9 knižníc, Beh 182)

- [x] PHPStan 6 = 64; deploy `2b19fa48`

## Hotové: slučka 2026-11-07-ak (typy knižníc, Beh 181)

- [x] avatar_upload, legal_data, prevent_model, providers_common; PHPStan 6 = 99; deploy `b1596720`

## Hotové: slučka 2026-11-07-aj (typy auth/newsletter, Beh 180)

- [x] auth + newsletter_notifications + admin_articles; PHPStan 6 = 127; deploy `d2fd6c61`

## Hotové: slučka 2026-11-07-ai (typy vyhľadávania, Beh 179)

- [x] search_helpers + mobile_verification + profile; PHPStan 6 = 145; deploy `9c70b213`

## Hotové: slučka 2026-11-07-ah (typy e-mailu, Beh 178)

- [x] email_verification: PHPStan 6 = 0; deploy `26c03dd8`

## Hotové: slučka 2026-11-07-ag (typy, Beh 177)

- [x] calculators_common: PHPStan 6 = 0; deploy `da0be54a`
- [ ] Majiteľ: v nočnej routine vylúčiť bot_trap.php (sama sa banuje okolo 01:05)

## Hotové: slučka 2026-11-07-af (chybový log, Beh 176)

- [x] ops_health: PHP fatálne chyby 24 h; overené na serveri; deploy `b9fdf971`

## Hotové: slučka 2026-11-07-ae (integračná brána, Beh 175)

- [x] tools/integration/** eol=lf; Integration 45 PASS, restore self-test PASS
- [ ] Na D:\Dev\nefro a Mac raz obnoviť tools/integration/ (CRLF → LF)

## Hotové: slučka 2026-11-07-ad (PHPStan 5, Beh 174)

- [x] PHPStan úroveň 5, 5× array_values; deploy `83b72b8d`
- [x] cron vs crontab.example: zhodné
- [ ] Voliteľné: PHPStan úroveň 6 (227 nálezov, typy iterable)

## Hotové: slučka 2026-11-06-ab (externé odkazy, Beh 172)

- [x] CYNMA bez odkazu, TNDTHD, APAR; deploy `80d811e0`
- [x] admin requireAdmin/noindex, CSRF, session cookie: bez nálezu

## Hotové: slučka 2026-11-06-aa (JSON-LD kalkulačiek, Beh 171)

- [x] WebApplication + MedicalWebPage pre 33 kalkulačiek; regresia; deploy `a11ba838`
- [x] robots.txt, meta description, JSON-LD vzorky: bez chyby

## Hotové: slučka 2026-11-06-z (head DSA stránok, Beh 170)

- [x] content_report.php cez legal_head; admin_content_notices head; regresia; deploy `e544b159`

## Hotové: slučka 2026-11-06-y (deny include-only, Beh 169)

- [x] calculator_ekfc_logic + widget_participating_authors v deny; regresia; deploy `8cf39b0c`
- [x] prístupnosť formulárov, sitemap: bez nálezu

## Hotové: slučka 2026-11-06-x (výkon, Beh 168)

- [x] datalist autorov len na index.php; regresia; deploy `52aa602a`

## Hotové: slučka 2026-11-06-w (CKM G4 bez uACR, Beh 167)

- [x] CKM 3 pri eGFR < 30 bez uACR; popis štádia 3; testy; deploy `2e1941d9`

## Hotové: slučka 2026-11-06-v (KDIGO G4×A1, Beh 166)

- [x] heatmapa G4×A1 = veľmi vysoké; pin; poučenie; deploy `20a30272`
- [x] 11 textových citácií OK (ecitmatch); interné odkazy OK; serverové logy OK

## Hotové: slučka 2026-11-06-u (ADPKD Mayo, Beh 165)

- [x] Mayo triedy podľa r (ročný %); citácia PMID 24904092; pin; deploy `7ec81e1c`
- [x] Beh 165: PHPStan 0; živé kontroly PASS

## Hotové: slučka 2026-11-06-t (Gupta Mg, Beh 164)

- [x] Gupta: Mg &lt; 0,82 mmol/L (PMC10964715); pin; changelog; deploy `43858b6d`
- [x] Beh 164: PHPStan 0; živé kontroly PASS

## Hotové: close-WIP 2026-11-06 (pauza)

- [x] Overenie `calculatorEkfcModeLabel` na main; clinical 134 PASS
- [x] Dobehnutie deployu `28bcf11e` → `f695d7aa` (Git Bash + Windows PHP; WSL mbstring FAIL)
- [x] RSI: ADPKD/Gupta merge odložené (DECISIONS)
- [x] SESSION/handoff: PAUSED; loop nespustený

## Hotové: slučka 2026-11-06-s (calculatorEkfcModeLabel)

- [x] `ekfcModeLabel` → `calculatorEkfcModeLabel` v common; pin; suite 56 PASS; deploy `f695d7aa`

## Hotové: slučka 2026-11-06-r (adpkdClassify)

- [x] `adpkdClassify` → `calculators_common`; golden pin 7 scenárov + 4 hranice k + wiring; clinical 127 PASS; suite 56 PASS; deploy `28bcf11e`

## Hotové: slučka 2026-11-06-q (CKD-PC label helpery)

- [x] `boolLabel`/`sexLabel`/`smokingLabel` → `calculatorBool/Sex/SmokingLabel` v common; pin + wiring; CKD-PC/CKM 53 PASS; suite 56 PASS; deploy `e8ae58c6`

## Hotové: slučka 2026-11-06-p (iganRisk pin)

- [x] `iganRisk` → `calculators_common`; golden pin 8 scenárov + koeficienty; wiring; clinical 116 PASS; suite 56 PASS; deploy `715c6dcc`

## Hotové: slučka 2026-11-06-o (iganInterpretation)

- [x] `iganInterpretation` → `calculators_common`; pin pásiem 5/15/40 + wiring; `iganRisk` lokálne; clinical 107 PASS; suite 56 PASS; deploy `36c6541b`

## Hotové: slučka 2026-11-06-n (adpkdInterpretation)

- [x] `adpkdInterpretation` → `calculators_common`; pin 1A–1E + wiring; `adpkdClassify` lokálne; clinical 101 PASS; suite 56 PASS; deploy `f947f90b`

## Hotové: slučka 2026-11-06-m (kfreInterpretation)

- [x] `kfreInterpretation` → `calculators_common`; pin pásiem 3–5 / >5 / 10 / 40 + wiring; clinical 93 PASS; suite 56 PASS; deploy `98753a08`

## Hotové: slučka 2026-11-06-l (ckdpcInterpretation)

- [x] `ckdpcInterpretation` → `calculators_common`; pin pásiem 5/10/20 + wiring; CKD-PC/CKM 42 PASS; suite 56 PASS; deploy `2a00246a`

## Hotové: slučka 2026-11-06-k (ckmStageClass)

- [x] `ckmStageClass` → `calculators_common`; pin + správanie; CKD-PC/CKM 40 PASS; suite 56 PASS; deploy `5110a7f9`

## Hotové: slučka 2026-11-06-j (ParseNonNeg)

- [x] Lokálne `*ParseNonNeg` + `kdpiParseNonNeg` → `calculatorParseNonNegativeFloat`; CRRT empty→0; suite 56 PASS; deploy `e676e53b`

## Hotové: slučka 2026-11-06-i (kreatinín µmol ↔ mmol)

- [x] `CREATININE_UMOL_PER_MMOL` + helpery; AKI + CrCl; units 199 PASS; urine 24 PASS; deploy `a165e6d1`

## Hotové: slučka 2026-11-06-h (UACR albumín g/L → mg/L)

- [x] `MASS_CONC_GL_TO_MGL` + helpery; UACR; units 193 PASS; clinical 87 PASS; scores 26 PASS; deploy `e6a7bd6c`

## Hotové: slučka 2026-11-06-g (UACR albumín mg/dL → mg/L)

- [x] `massConcGdlToGl` v UACR; units 187 PASS; clinical 85 PASS; scores 26 PASS; deploy `600e2f50`

## Hotové: slučka 2026-11-06-f (eGFR ml/min ↔ ml/s)

- [x] `EGFR_ML_MIN_TO_ML_S` + helpery; prevodník + egfr/cys/ekfc; units 185 PASS; scores 26 PASS; deploy `d8adc96c`

## Hotové: slučka 2026-11-06-e (Hb/Alb)

- [x] `MASS_CONC_GDL_TO_GL` + helpery; Gupta + prevodník; units 172 PASS; scores 26 PASS; deploy `135590d9`

## Hotové: slučka 2026-11-06-d (bilirubín)

- [x] `BILIRUBIN_MGDL_TO_UMOLL` + `BILIRUBIN_UMOLL_TO_MGDL` + helpery; units 162 PASS; scores 26 PASS; deploy `3807b84a`

## Hotové: slučka 2026-11-06-c (triglyceridy)

- [x] `TRIGLYCERIDES_MGDL_TO_MMOLL` + `TRIGLYCERIDES_MMOLL_TO_MGDL` + helpery; units 153 PASS; scores 26 PASS; deploy `33814da9`

## Hotové: slučka 2026-11-06-b (cholesterol)

- [x] `CHOLESTEROL_MGDL_TO_MMOLL` + `CHOLESTEROL_MMOLL_TO_MGDL` + helpery; PREVENT; units 145 PASS; scores 26 PASS; deploy `64712578`

## Hotové: slučka 2026-11-06-a (kyselina močová)

- [x] `URIC_ACID_MGDL_TO_UMOLL` + `URIC_ACID_UMOLL_TO_MGDL` + helpery; units 136 PASS; scores 26 PASS; deploy `2f5ea0cb`

## Hotové: slučka 2026-11-05-o (magnézium)

- [x] `MAGNESIUM_MGDL_TO_MMOLL` + `MAGNESIUM_MMOLL_TO_MGDL` + helpery; units 128 PASS; scores 26 PASS; deploy `c7a18acd`

## Hotové: slučka 2026-11-05-n (fosfát)

- [x] `PHOSPHATE_MGDL_TO_MMOLL` + `PHOSPHATE_MMOLL_TO_MGDL` + helpery; units 120 PASS; scores 26 PASS; deploy `b576b78f`

## Hotové: slučka 2026-11-05-m (vápnik)

- [x] `CALCIUM_MGDL_TO_MMOLL` + `CALCIUM_MMOLL_TO_MGDL` + helpery; units 112 PASS; scores 26 PASS; deploy `55f1d254`

## Hotové: slučka 2026-11-05-l (glukóza)

- [x] `GLUCOSE_MGDL_TO_MMOLL` + `GLUCOSE_MMOLL_TO_MGDL` + helpery; units 104 PASS; sodium 31 PASS; deploy `e34dc727`

## Hotové: slučka 2026-11-05-k (BUN/urea)

- [x] `BUN_MGDL_TO_UREA_MMOLL` + `UREA_MMOLL_TO_BUN_MGDL` + helpery; units 96 PASS; deploy `792c16ce`

## Hotové: slučka 2026-11-05-j (MW kreatinínu)

- [x] `CREATININE_MOLAR_MASS_G_PER_MOL` + creatinineMmolLToGL; UACR bez 113.12; units 87 PASS; deploy `8c5348a8`

## Hotové: slučka 2026-11-05-i (UACR helpery)

- [x] `UACR_MG_G_PER_MG_MMOL` + uacrToMgG; 5 súborov; units 81 PASS; deploy `69906449`

## Hotové: slučka 2026-11-05-h (kreatinín helpery)

- [x] `CREATININE_UMOL_PER_MGDL` + MgDl⇄Umol/Mmol helpery; 7 kalkulačiek; test 69 PASS; deploy `61b09a7f`

## Hotové: slučka 2026-11-05-g (prevodník)

- [x] `calculatorUnitConversionRows` + konverzie v calculators_common; test 53 PASS; deploy `8108f319`

## Hotové: slučka 2026-11-05-f (Mehran)

- [x] `mehranScore` v calculators_common + test 24 PASS; deploy `a9e99f84`

## Hotové: slučka 2026-11-05-e (alkalóza)

- [x] Javaheri 0,7 · HCO₃ + 20 ± 5 v calculators_common + test 42 PASS; deploy `8d5793b8`

## Hotové: slučka 2026-11-05-d (Winters)

- [x] Wintersova rovnica v calculators_common + test 31 PASS; deploy `e1606d38`

## Hotové: slučka 2026-11-05-c (AG / Figge / ΔΔ)

- [x] Logika v calculators_common + test 21 PASS; deploy `23b0ffe1`

## Hotové: slučka 2026-11-05-b (eGFR Cr–Cys)

- [x] Vzorec v calculators_common + test 27 PASS; deploy `fc543a83`

## Hotové: slučka 2026-11-05 (MGRS + KDRI)

- [x] Logika v calculators_common + testy 11+26 PASS; deploy `a6c6b4b1`

## Hotové: slučka 2026-11-03-v (MGUS)

- [x] Logika v calculators_common + test 16 PASS; deploy `3c118c65`

## Hotové: slučka 2026-11-03-u (textové citácie)

- [x] 23 citácií overených, 3 tituly opravené, register; deploy `623953eb`

## Hotové: slučka 2026-11-03-t (PubMed odkazy)

- [x] 12 odkazov overených, MGRS opravený; check tool + offline register; deploy `3d09b657`

## Hotové: slučka 2026-11-03-s (CRRT)

- [x] Výpočet v calculators_common + test 16 PASS; deploy `bcffbf85`

## Hotové: slučka 2026-11-03-r (Furst, FENa, FEurea)

- [x] Vzorce v calculators_common + test 24 PASS; deploy `1a601bdc`

## Hotové: slučka 2026-11-03-q (sklon eGFR, vápnik)

- [x] Vzorce v calculators_common + test 21 PASS; deploy `7a70938a`

## Hotové: slučka 2026-11-03-p (PLASMIC, TLS)

- [x] Logika v calculators_common + test 26 PASS; deploy `143687e2`

## Hotové: slučka 2026-11-03-o (CrCl 24 h, nátrium)

- [x] Vzorce v calculators_common + test 28 PASS; deploy `b3e0f4df`

## Hotové: slučka 2026-11-03-n (CG, recirkulácia, voľná voda)

- [x] Vzorce v calculators_common + test 25 PASS; deploy `c4eddcc2`

## Hotové: slučka 2026-11-03-m (Kt/V, nPCR)

- [x] Vzorce v calculators_common + test 25 PASS; deploy `9a1861e7`

## Hotové: slučka 2026-11-03-l (skalárne superglobály)

- [x] admin/profile/refresh_article cez request* helpery + regresia
- [x] PHPStan 0; deploy `effbd221`

## Hotové: slučka 2026-11-03-k (legal claim/lease)

- [x] Port claim/lease do legal_notifications
- [x] Migrácia ENUM sending; ops_health; reclaim regresia
- [x] deploy `d4f12dcf`; produkčná migrácia

## Hotové: slučka 2026-11-03-j … a

- [x] cron sync + newsletter sending; a11y; scalar; clinical refs

## Vedomé mimo rozsahu

- Newsletter avíza (default off).
- Sociálne siete.
- `provider_notice_worker --send` (nie cron).
