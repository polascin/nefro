<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

/*
 * IgAN Prediction Tool: výpočet stiahnutý 2026-12-17.
 * Predchádzajúci zjednodušený model (eGFR, proteinúria, MAP, RASB, IS; S0 0,972) nemal
 * koeficienty dohľadateľné v Barbour 2019 (JAMA Intern Med 2019;179(7):942–952) ani v jeho
 * suplemente. Stránka do implementácie overeného modelu odkazuje na oficiálny nástroj.
 * Staré uložené záznamy zostávajú v histórii výpočtov (calculator_key "igan").
 */

$baseUrl = "https://nefro.polascin.net/";
$officialToolUrl = "https://qxcalc.app.link/igarisk";
?>
<!DOCTYPE html>
<html lang="sk">
<head>
  <?php
  $pageTitle =
      "IgAN Prediction Tool: riziko progresie IgA nefropatie | Nefro-projekt Slovensko";
  $canonicalUrl = "https://nefro.polascin.net/calculator_igan.php";
  $seoDescription =
      "International IgA Nephropathy Prediction Tool (Barbour 2019): aké údaje pripraviť a kde nájsť oficiálny validovaný nástroj na odhad rizika progresie IgA nefropatie.";
  $structuredData = [
      [
          "@context" => "https://schema.org",
          "@type" => "BreadcrumbList",
          "itemListElement" => [
              [
                  "@type" => "ListItem",
                  "position" => 1,
                  "name" => "Domov",
                  "item" => $baseUrl,
              ],
              [
                  "@type" => "ListItem",
                  "position" => 2,
                  "name" => "Kalkulačky",
                  "item" => $baseUrl . "calculators.php",
              ],
              [
                  "@type" => "ListItem",
                  "position" => 3,
                  "name" => "IgAN Prediction Tool",
                  "item" => $baseUrl . "calculator_igan.php",
              ],
          ],
      ],
  ];
  include "head_meta.php";
  ?>
</head>
<body>
    <a href="#main-content" class="skip-link">Preskočiť na hlavný obsah</a>
    <?php
    $headerTitle = "IgAN Prediction Tool";
    $headerIntro = "Predikcia progresie IgA nefropatie";
    $showLogo = false;
    include "header.php";
    ?>

    <?php include 'main_nav.php'; ?>

    <main id="main-content" class="container main-content main-content--single-col" role="main">
        <div class="content-wrapper">
            <div class="auth-container auth-container--wide">
                <h2>IgAN Prediction Tool</h2>
                <p class="auth-subtitle">Odhad rizika poklesu eGFR o ≥&thinsp;50&thinsp;% alebo zlyhania obličiek pri IgA nefropatii podľa medzinárodného modelu Barbour a&nbsp;kol. (2019).</p>

                <div class="info-box-yellow">
                    <strong>Výpočet je dočasne stiahnutý.</strong>
                    Pôvodná zjednodušená verzia na tejto stránke používala koeficienty, ktoré sa nepodarilo overiť v primárnom zdroji,
                    preto sme ju odstránili. Kým nebude implementovaný overený model, použite oficiálny validovaný nástroj.
                </div>

                <div class="form-actions">
                    <a href="<?= htmlspecialchars($officialToolUrl) ?>" class="btn-primary" target="_blank" rel="noopener noreferrer">Otvoriť International IgAN Prediction Tool (QxMD)</a>
                    <a href="calculators.php" class="btn-secondary">Späť na prehľad</a>
                </div>

                <div class="form-section calc-result-mt24">
                    <h3>Čo si pripraviť</h3>
                    <p>Údaje platia k obdobiu biopsie obličky:</p>
                    <ul>
                        <li>eGFR (CKD-EPI) a vek,</li>
                        <li>systolický a diastolický krvný tlak (nástroj z nich počíta stredný arteriálny tlak),</li>
                        <li>proteinúria v g/deň,</li>
                        <li>histologické skóre Oxford MEST (M, E, S, T),</li>
                        <li>liečba blokátorom RAAS v čase biopsie,</li>
                        <li>imunosupresívna liečba v čase biopsie alebo pred ňou.</li>
                    </ul>
                    <p>Model bol odvodený u dospelých s biopticky overenou IgA nefropatiou. Výsledok je odhad pre populáciu podobnú derivačnej kohorte a nenahrádza klinické posúdenie.</p>
                </div>

                <div class="info-box-green">
                    <strong>Zdroj:</strong>
                    <a href="https://pubmed.ncbi.nlm.nih.gov/30980653/" target="_blank" rel="noopener noreferrer">Barbour SJ a&nbsp;kol. Evaluating a New International Risk-Prediction Tool in IgA Nephropathy. JAMA Intern Med. 2019;179(7):942–952</a>
                    (<a href="https://doi.org/10.1001/jamainternmed.2019.0600" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamainternmed.2019.0600</a>).
                    Staré uložené výsledky nájdete v <a href="calculator_history.php?calc=igan">histórii výpočtov</a>; vznikli neoverenou verziou a nemajú sa používať na klinické rozhodnutia.
                </div>
            </div>

            <?php include "calculator_disclaimer.php"; ?>
        </div>
    </main>
    <?php include "footer.php"; ?>
</body>
</html>
