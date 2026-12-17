<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/calculators_common.php';

$errors = [];
$messages = [];
$calculated = null;
$savedResults = [];

$form = [
    "u_pre" => calculatorPostString("u_pre"),
    "u_post" => calculatorPostString("u_post"),
    "weight_post" => calculatorPostString("weight_post"),
    "time_hours" => calculatorPostString("time_hours"),
    "uf_volume" => calculatorPostString("uf_volume"),
    "patient_first_name" => calculatorPostString("patient_first_name"),
    "patient_last_name" => calculatorPostString("patient_last_name"),
    "patient_birth_date" => calculatorPostString("patient_birth_date"),
    "patient_birth_number" => calculatorPostString("patient_birth_number"),
    "patient_insurance_code" =>
        calculatorPostString("patient_insurance_code"),
    "examination_date" => calculatorPostString("examination_date", date("Y-m-d")),
];

calculatorHandleLoadId($pdo, $form, $messages);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = calculatorPostString("action");

    if (!validateCsrfToken(calculatorPostString("csrf_token"))) {
        $errors[] = "Neplatný CSRF token.";
    } elseif ($action === "delete_saved") {
        calculatorHandleDeleteSaved($pdo, $errors, $messages, 'calculator_ktv');
    } elseif ($action === "calculate" || $action === "save") {
        $patient = calculatorPatientDataFromRequest($_POST);
        calculatorValidateOptionalPatientData($patient, $errors);

        $upre = calculatorParsePositiveFloat($form["u_pre"]);
        $upost = calculatorParsePositiveFloat($form["u_post"]);
        $w = calculatorParsePositiveFloat($form["weight_post"]);
        $t = calculatorParsePositiveFloat($form["time_hours"]);
        $uf = calculatorParseNonNegativeFloat($form["uf_volume"]);

        if ($upre === null || $upost === null || $w === null || $t === null || $uf === null) {
            $errors[] = "Vyplňte všetky hodnoty platnými číslami.";
        } elseif ($upost >= $upre) {
            $errors[] = "S-Urea PO dialýze musí byť nižšia ako PRED dialýzou.";
        } else {
            $r = $upost / $upre;
            $urr = (1 - $r) * 100;

            $ktv = calculatorKtvDaugirdas2($r, $t, $uf, $w);
            if ($ktv === null) {
                $errors[] =
                    "Zadané hodnoty neumožňujú výpočet logaritmu v Daugirdasovej rovnici (extrémne nízke U_post alebo dlhý čas).";
            } else {
                $calculated = [
                    "urr" => round($urr, 1),
                    "ktv" => round($ktv, 2),
                    "interpretation" =>
                        ($ktv >= 1.4
                            ? "Dávka spĺňa cieľ KDOQI 2015 pre HD 3× týždenne (spKt/V ≥ 1,4)."
                            : ($ktv >= 1.2
                                ? "Minimálna dávka splnená (spKt/V ≥ 1,2), cieľ KDOQI 2015 pre HD 3× týždenne je spKt/V 1,4."
                                : "Suboptimálna dialyzačná dávka (spKt/V < 1,2). Zvážte predĺženie času alebo zvýšenie prietoku krvi či dialyzátu."))
                        . ($urr < 65 ? " URR je pod 65 %." : ""),
                ];

                if ($action === "save") {
                    if (!isLoggedIn()) {
                        $errors[] = "Pre uloženie sa prihláste.";
                    } else {
                        $inPayload = [
                            "examination_date" => $form["examination_date"],
                            "u_pre" => $upre,
                            "u_post" => $upost,
                            "weight_post" => $w,
                            "time_hours" => $t,
                            "uf_volume" => $uf,
                        ];
                        calculatorSaveResult(
                            $pdo,
                            (int) $_SESSION["user_id"],
                            "hd_ktv",
                            "Kt/V a URR",
                            $patient,
                            $inPayload,
                            $calculated,
                        );
                        $messages[] = "Výsledok uložený.";
                    }
                }
            }
        }
    }
}

if (isLoggedIn()) {
    $savedResults = calculatorFetchSavedResults(
        $pdo,
        (int) $_SESSION["user_id"],
        "hd_ktv",
        25,
    );
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
  <?php
  $pageTitle =
      "Hodnotenie hemodialýzy Kt/V a URR | Kalkulačky | Nefro-projekt Slovensko";
  $canonicalUrl = "https://nefro.polascin.net/calculator_ktv.php";
  $seoDescription =
      "Nefrologická kalkulačka a nástroj: Hodnotenie hemodialýzy Kt/V a URR. Hodnotenie adekvátnosti HD. Presné klinické výpočty podľa najnovších odporúčaní pre lekárov na Slovensku.";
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
                  "name" => "Kt/V (Daugirdas II) a Urea Reduction Ratio (URR)",
                  "item" => $baseUrl . "calculator_ktv.php",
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
    $headerTitle = "Kt/V a URR";
    $headerIntro = "Hodnotenie adekvátnosti HD";
    $showLogo = false;
    include "header.php";
    ?>
    <?php include 'main_nav.php'; ?>
    <main id="main-content" class="container main-content main-content--single-col" role="main">
        <div class="content-wrapper">
            <div class="auth-container auth-container--wide">
                <h2>Kt/V (Daugirdas II) a Urea Reduction Ratio (URR)</h2>

                <details class="calc-formula-box">
                    <summary>Vzorce: Kt/V (Daugirdas II) a URR</summary>
                    <div class="calc-formula-content">
                        <div class="calc-formula-line">\[ \text{URR} = \left(1 - \frac{U_{\text{post}}}{U_{\text{pre}}}\right) \times 100\% \]</div>
                        <div class="calc-formula-line">\[ \begin{aligned} r &= \frac{U_{\text{post}}}{U_{\text{pre}}} \\ \text{Kt/V} &= -\ln(r - 0.008 \cdot t) + (4 - 3.5r) \cdot \frac{UF}{W} \end{aligned} \]</div>
                        <div class="calc-formula-vars">
                            $U_{\text{pre/post}}$ = sérová urea pred/po dialýze &bull;
                            $t$ = čas dialýzy (h) &bull;
                            $UF$ = ultrafiltrát (L) &bull;
                            $W$ = postdialyzačná hmotnosť (kg)
                        </div>
                    </div>
                </details>

                <?php foreach (
                    $messages
                    as $m
                ): ?><div class="alert alert-success" role="status"><?= htmlspecialchars(
    $m,
) ?></div><?php endforeach; ?>
                <?php if (
                    !empty($errors)
                ): ?><div class="alert alert-error" role="alert"><ul><?php foreach (
    $errors
    as $e
): ?><li><?= htmlspecialchars(
    $e,
) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

                <form method="POST" action="calculator_ktv.php">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                        generateCsrfToken(),
                    ) ?>">

                    <div class="form-section">
                        <h3>Povinné vstupy na výpočet</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="examination_date">Dátum vyšetrenia <span class="required">*</span></label>
                                <input type="date" id="examination_date" name="examination_date" required class="form-control" max="<?= htmlspecialchars(formatUserTimestamp(time(), 'Y-m-d')) ?>" value="<?= htmlspecialchars($form['examination_date']) ?>">
                            </div>
                                                        <div class="form-group"><label for="u_pre">S-Urea PRED dialýzou (mmol/L)</label><input type="text" id="u_pre" name="u_pre" class="form-control" value="<?= htmlspecialchars(
                                $form["u_pre"],
                            ) ?>" required></div>
                            <div class="form-group"><label for="u_post">S-Urea PO dialýze (mmol/L)</label><input type="text" id="u_post" name="u_post" class="form-control" value="<?= htmlspecialchars(
                                $form["u_post"],
                            ) ?>" required></div>
                            <div class="form-group"><label for="time_hours">Trvanie dialýzy (hodiny)</label><input type="text" id="time_hours" name="time_hours" class="form-control" value="<?= htmlspecialchars(
                                $form["time_hours"],
                            ) ?>" required></div>
                            <div class="form-group"><label for="weight_post">Hmotnosť PO dialýze (kg)</label><input type="text" id="weight_post" name="weight_post" class="form-control" value="<?= htmlspecialchars(
                                $form["weight_post"],
                            ) ?>" required></div>
                            <div class="form-group"><label for="uf_volume">Ultrafiltrácia (L alebo kg)</label><input type="text" id="uf_volume" name="uf_volume" class="form-control" value="<?= htmlspecialchars(
                                $form["uf_volume"],
                            ) ?>" required></div>
                        </div>
                    </div>
                    <?php include __DIR__ . '/calculator_patient_fields.php'; ?>
                    <div class="form-actions">
                        <button type="submit" name="action" value="calculate" class="btn-primary">Vypočítať</button>
                        <button type="submit" name="action" value="save" class="btn-secondary">Vypočítať a uložiť</button>
                    </div>
                </form>

                <?php if ($calculated !== null): ?>
                    <div class="form-section calculator-result-block" role="status" aria-live="polite">
                        <h3>Výsledok</h3>
                        <p><strong>Kt/V (Daugirdas II):</strong> <?= htmlspecialchars(
                            (string) $calculated["ktv"],
                        ) ?></p>
                        <p><strong>URR (Urea Reduction Ratio):</strong> <?= htmlspecialchars(
                            (string) $calculated["urr"],
                        ) ?> %</p>
                        <p class="calc-accent-text">Interpretácia: <?= htmlspecialchars(
                            $calculated["interpretation"],
                        ) ?></p>
                        <div class="form-actions no-print calc-formula-mt24">
                            <button type="button" class="btn-primary js-print">Vytlačiť výpočet</button>
                            <a href="calculator_history.php?calc=hd_ktv" class="btn-secondary">História Kt/V</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php include "calculator_disclaimer.php"; ?>
            <?php calculatorRenderSavedResultsTable(
                $savedResults,
                'calculator_ktv.php',
                function (array $row): void {
                    $result = is_array($row['result_payload']) ? $row['result_payload'] : [];
                    echo 'Kt/V: ' . number_format((float) ($result['ktv'] ?? 0), 2) . '<br>';
                    echo 'URR: '  . number_format((float) ($result['urr'] ?? 0), 1)  . ' %';                }
            ); ?>
        </div>
    </main>
    <script src="patient_autofill.js?v=<?= filemtime("patient_autofill.js") ?>" defer></script>
    <?php include "footer.php"; ?>
</body>
</html>
