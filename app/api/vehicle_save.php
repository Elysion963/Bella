<?php
// app/api/vehicle_save.php
require_once __DIR__ . '/../lib/http.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/uploads.php';

$user = require_login(false);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'method_not_allowed'], 405);
}

$csrf_token = $_POST['csrf_token'] ?? '';
if (!verify_csrf_token($csrf_token)) {
    json_response(['success' => false, 'error' => 'csrf_token_invalid'], 403);
}

// Eingaben
$vehicle_id      = isset($_POST['vehicle_id']) ? (int)$_POST['vehicle_id'] : 0;
$isNewVehicle    = $vehicle_id <= 0;
$vinInput        = trim($_POST['vin']             ?? '');
$vinFallback     = trim($_POST['fahrgestellnummer'] ?? '');
$vin             = $vinInput !== '' ? $vinInput : $vinFallback;
$modell          = trim($_POST['modell']          ?? '');
$standort        = trim($_POST['standort']        ?? '');
$marke           = trim($_POST['marke']           ?? '');
$hu_dauer        = trim($_POST['hu_dauer']        ?? '');
$gw_wagen        = trim($_POST['gw_wagen']        ?? '');
$antrieb         = trim($_POST['antrieb']         ?? '');
$b2b_fahrzeug    = !empty($_POST['b2b_fahrzeug']) ? 1 : 0;
$fahrzeug_bezahlt = !empty($_POST['fahrzeug_bezahlt']) ? 1 : 0;
$fahrzeug_bezahlt_datum = trim($_POST['fahrzeug_bezahlt_datum'] ?? '');
$verkaufsbereit_datum = trim($_POST['verkaufsbereit_datum'] ?? '');
$ankunft_art     = trim($_POST['ankunft_art']     ?? '');
$herkunft        = trim($_POST['herkunft']        ?? '');
$einkaufdatum    = trim($_POST['einkaufdatum']    ?? '');
$einkaeufer      = trim($_POST['einkaeufer']      ?? '');
$gutachten       = trim($_POST['gutachten']       ?? '');
$generelle_arb   = trim($_POST['generelle_arbeiten'] ?? '');
$sonstige_arb    = trim($_POST['sonstige_arbeiten'] ?? '');
$vehicleWorksRaw = $_POST['vehicle_works_json'] ?? '[]';
$vehicleWorksInput = [];
if (is_string($vehicleWorksRaw)) {
    $decodedWorks = json_decode($vehicleWorksRaw, true);
    $vehicleWorksInput = is_array($decodedWorks) ? $decodedWorks : [];
} elseif (is_array($vehicleWorksRaw)) {
    $vehicleWorksInput = $vehicleWorksRaw;
}
$checklistRaw    = $_POST['checklist'] ?? [];
$checklistInput  = [];
if (is_string($checklistRaw)) {
    $decoded = json_decode($checklistRaw, true);
    $checklistInput = is_array($decoded) ? $decoded : [];
} elseif (is_array($checklistRaw)) {
    $checklistInput = $checklistRaw;
}

if (!isset($checklistInput['fahrzeugAnlegen'])) {
    $checklistInput['fahrzeugAnlegen'] = [
        'done' => 1,
    ];
}
if (!isset($checklistInput['fahrzeugAnlegen']['done'])) {
    $checklistInput['fahrzeugAnlegen']['done'] = 1;
}
if ($isNewVehicle && empty($checklistInput['fahrzeugAnlegen']['datum'])) {
    $checklistInput['fahrzeugAnlegen']['datum'] = date('Y-m-d');
}
if (empty($checklistInput['fahrzeugAnlegen']['bearbeiter']) && isset($user['kuerzel'])) {
    $checklistInput['fahrzeugAnlegen']['bearbeiter'] = $user['kuerzel'];
}

try {
    $pdo = db();

function _table_exists(PDO $pdo, string $table): bool {
    try {
        $stmt = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t LIMIT 1");
        $stmt->execute([':t' => $table]);
        return (bool)$stmt->fetchColumn();
    } catch (Throwable $e) {
        return false;
    }
}

    $existing = null;
    $existingChecklist = [];
    if ($vehicle_id > 0) {
        $stmt = $pdo->prepare('SELECT * FROM vehicles WHERE id = :id');
        $stmt->execute([':id' => $vehicle_id]);
        $existing = $stmt->fetch();
        if (!$existing) {
            json_response(['success' => false, 'error' => 'vehicle_not_found'], 404);
        }

        // Fehlende Eingaben mit vorhandenen Werten füllen, damit Teilbearbeitungen nicht scheitern
        $vin          = $vin !== '' ? $vin : $existing['vin'];
        $modell       = $modell !== '' ? $modell : $existing['modell'];
        $standort     = $standort !== '' ? $standort : ($existing['standort'] ?? '');
        $marke        = $marke !== '' ? $marke : ($existing['marke'] ?? '');
        $hu_dauer     = $hu_dauer !== '' ? $hu_dauer : ($existing['hu_dauer'] ?? '');
        $gw_wagen     = $gw_wagen !== '' ? $gw_wagen : ($existing['gw_wagen'] ?? '');
        $antrieb      = $antrieb !== '' ? $antrieb : ($existing['antrieb'] ?? '');
        if (!array_key_exists('b2b_fahrzeug', $_POST)) {
            $b2b_fahrzeug = (int)($existing['b2b_fahrzeug'] ?? 0);
        }
        if (!array_key_exists('fahrzeug_bezahlt', $_POST)) {
            $fahrzeug_bezahlt = (int)($existing['fahrzeug_bezahlt'] ?? 0);
        }
        if (!array_key_exists('fahrzeug_bezahlt_datum', $_POST)) {
            $fahrzeug_bezahlt_datum = (string)($existing['fahrzeug_bezahlt_datum'] ?? '');
        }
        if (!array_key_exists('verkaufsbereit_datum', $_POST)) {
            $verkaufsbereit_datum = (string)($existing['verkaufsbereit_datum'] ?? '');
        }
        $ankunft_art  = $ankunft_art !== '' ? $ankunft_art : ($existing['ankunft_art'] ?? '');
        $herkunft     = $herkunft !== '' ? $herkunft : ($existing['herkunft'] ?? '');
        $einkaufdatum = $einkaufdatum !== '' ? $einkaufdatum : ($existing['einkaufdatum'] ?? '');
        $einkaeufer   = $einkaeufer !== '' ? $einkaeufer : ($existing['einkaeufer'] ?? '');
        $gutachten    = $gutachten !== '' ? $gutachten : ($existing['gutachten'] ?? '');
        if (!array_key_exists('generelle_arbeiten', $_POST)) {
            $generelle_arb = (string)($existing['generelle_arbeiten'] ?? '');
        }
        if (!array_key_exists('sonstige_arbeiten', $_POST)) {
            $sonstige_arb = (string)($existing['sonstige_arbeiten'] ?? '');
        }

        // Bestehende Checkliste laden (für robuste Teil-Updates)
        $stmtChkExisting = $pdo->prepare('SELECT aufgabe, erledigt, datum, bearbeiter FROM vehicle_checklist_items WHERE vehicle_id = :id');
        $stmtChkExisting->execute([':id' => $vehicle_id]);
        foreach ($stmtChkExisting->fetchAll() as $row) {
            $existingChecklist[$row['aufgabe']] = [
                'done'       => (int)$row['erledigt'] === 1,
                'datum'      => $row['datum'],
                'bearbeiter' => $row['bearbeiter'],
            ];
        }

    }

    $errors = [];
    if ($vin === '')          $errors[] = 'Fahrgestellnummer fehlt.';
    if ($modell === '')       $modell = 'Unbekannt';
    if ($einkaufdatum === '') $einkaufdatum = date('Y-m-d');

    if ($errors) {
        json_response([
            'success' => false,
            'error'   => 'validation_failed',
            'data'    => ['errors' => $errors],
        ], 422);
    }

    $pdo->beginTransaction();

    if ($vehicle_id > 0) {
        $nextIndex = (int)$existing['index_no'];
        $prozessStatus = $existing['prozess_status'];

        $fahrzeug_datei = store_upload('fahrzeug_datei', 'fahrzeug', $existing['fahrzeug_datei'] ?? null);

        $stmt = $pdo->prepare('UPDATE vehicles SET
            vin = :vin, modell = :modell,
            standort = :standort, marke = :marke, hu_dauer = :hu_dauer, gw_wagen = :gw_wagen, antrieb = :antrieb,
            b2b_fahrzeug = :b2b_fahrzeug,
            fahrzeug_bezahlt = :fahrzeug_bezahlt,
            fahrzeug_bezahlt_datum = :fahrzeug_bezahlt_datum,
            verkaufsbereit_datum = :verkaufsbereit_datum,
            ankunft_art = :ankunft_art, herkunft = :herkunft, einkaufdatum = :einkaufdatum, einkaeufer = :einkaeufer,
            gutachten = :gutachten,
            generelle_arbeiten = :generelle_arbeiten, sonstige_arbeiten = :sonstige_arbeiten,
            fahrzeug_datei = :fahrzeug_datei
            WHERE id = :id');

        $stmt->execute([
            ':id'                 => $vehicle_id,
            ':vin'                => $vin,
            ':modell'             => $modell,
            ':standort'           => $standort ?: null,
            ':marke'              => $marke ?: null,
            ':hu_dauer'           => $hu_dauer ?: null,
            ':gw_wagen'           => $gw_wagen ?: null,
            ':antrieb'            => $antrieb ?: null,
            ':b2b_fahrzeug'       => $b2b_fahrzeug,
            ':fahrzeug_bezahlt'   => $fahrzeug_bezahlt,
            ':fahrzeug_bezahlt_datum' => $fahrzeug_bezahlt_datum ?: null,
            ':verkaufsbereit_datum' => $verkaufsbereit_datum ?: null,
            ':ankunft_art'        => $ankunft_art ?: null,
            ':herkunft'           => $herkunft ?: null,
            ':einkaufdatum'       => $einkaufdatum ?: null,
            ':einkaeufer'         => $einkaeufer ?: null,
            ':gutachten'          => $gutachten ?: null,
            ':generelle_arbeiten' => $generelle_arb ?: null,
            ':sonstige_arbeiten'  => $sonstige_arb ?: null,
            ':fahrzeug_datei'     => $fahrzeug_datei,
        ]);

        $vehicleId = $vehicle_id;
            } else {
        $stmt = $pdo->prepare('SELECT COALESCE(MAX(index_no) + 1, 0) AS next_index FROM vehicles');
        $stmt->execute();
        $nextIndex = (int)($stmt->fetch()['next_index'] ?? 0);

        // 6 Schritte im Einkauf
        $prozessStatus = json_encode(array_fill(0, 6, 0), JSON_THROW_ON_ERROR);

        $fahrzeug_datei = store_upload('fahrzeug_datei', 'fahrzeug', null);

        $stmt = $pdo->prepare('
            INSERT INTO vehicles (
                index_no, vin, modell,
                standort, marke, hu_dauer, gw_wagen, antrieb, b2b_fahrzeug,
                fahrzeug_bezahlt, fahrzeug_bezahlt_datum, verkaufsbereit_datum,
                ankunft_art, herkunft, einkaufdatum, einkaeufer, gutachten,
                generelle_arbeiten, sonstige_arbeiten, fahrzeug_datei, prozess_status
            ) VALUES (
                :index_no, :vin, :modell,
                :standort, :marke, :hu_dauer, :gw_wagen, :antrieb, :b2b_fahrzeug,
                :fahrzeug_bezahlt, :fahrzeug_bezahlt_datum, :verkaufsbereit_datum,
                :ankunft_art, :herkunft, :einkaufdatum, :einkaeufer, :gutachten,
                :generelle_arbeiten, :sonstige_arbeiten, :fahrzeug_datei, :prozess_status
            )
        ');

        $stmt->execute([
            ':index_no'           => $nextIndex,
            ':vin'                => $vin,
            ':modell'             => $modell,
            ':standort'           => $standort ?: null,
            ':marke'              => $marke ?: null,
            ':hu_dauer'           => $hu_dauer ?: null,
            ':gw_wagen'           => $gw_wagen ?: null,
            ':antrieb'            => $antrieb ?: null,
            ':b2b_fahrzeug'       => $b2b_fahrzeug,
            ':fahrzeug_bezahlt'   => $fahrzeug_bezahlt,
            ':fahrzeug_bezahlt_datum' => $fahrzeug_bezahlt_datum ?: null,
            ':verkaufsbereit_datum' => $verkaufsbereit_datum ?: null,
            ':ankunft_art'        => $ankunft_art ?: null,
            ':herkunft'           => $herkunft ?: null,
            ':einkaufdatum'       => $einkaufdatum ?: null,
            ':einkaeufer'         => $einkaeufer ?: null,
            ':gutachten'          => $gutachten ?: null,
            ':generelle_arbeiten' => $generelle_arb ?: null,
            ':sonstige_arbeiten'  => $sonstige_arb ?: null,
            ':fahrzeug_datei'     => $fahrzeug_datei,
            ':prozess_status'     => $prozessStatus,
        ]);

        $vehicleId = (int)$pdo->lastInsertId();
    }

    // Checkliste
    $aufgaben = [
        'fahrzeugAnlegen',
        'fahrzeugEingekauft',
        'zlbGescannt',
        'einkaufsrechnungVerbucht',
        'fahrzeugAngeliefert',
        'werkstattauftragEroeffnet',
        'reparaturAbgeschlossen',
        'zurAufbereitungFreigegeben',
    ];

    $pdo->prepare('DELETE FROM vehicle_checklist_items WHERE vehicle_id = :id')->execute([':id' => $vehicleId]);

    $stmtChk = $pdo->prepare('
        INSERT INTO vehicle_checklist_items (vehicle_id, aufgabe, erledigt, datum, bearbeiter)
        VALUES (:vehicle_id, :aufgabe, :erledigt, :datum, :bearbeiter)
    ');

    foreach ($aufgaben as $aufgabe) {
        $input = is_array($checklistInput[$aufgabe] ?? null) ? $checklistInput[$aufgabe] : [];
        $existingItem = $existingChecklist[$aufgabe] ?? [];

        // Merge: Wenn der Client das Feld nicht sendet, bleibt der vorhandene Stand erhalten.
        $erledigt = isset($input['done'])
            ? (!empty($input['done']) ? 1 : 0)
            : (!empty($existingItem['done']) ? 1 : 0);

        $datumRaw = $input['datum'] ?? ($existingItem['datum'] ?? null);
        $datum = $datumRaw === '' ? null : $datumRaw;

        $bearbRaw = $input['bearbeiter'] ?? ($existingItem['bearbeiter'] ?? null);
        $bearb = ($bearbRaw !== null && $bearbRaw !== '') ? trim((string)$bearbRaw) : ($user['kuerzel'] ?? null);

        $stmtChk->execute([
            ':vehicle_id' => $vehicleId,
            ':aufgabe'    => $aufgabe,
            ':erledigt'   => $erledigt,
            ':datum'      => $datum,
            ':bearbeiter' => $bearb,
        ]);
    }

    $vehicleWorks = [];
    foreach ($vehicleWorksInput as $item) {
        if (!is_array($item)) {
            continue;
        }
        $arbeit = trim((string)($item['arbeit'] ?? ''));
        $fahrzeugteil = trim((string)($item['fahrzeugteil'] ?? ''));
        $bemerkung = trim((string)($item['bemerkung'] ?? ''));
        if ($arbeit === '') {
            continue;
        }
        $vehicleWorks[] = [
            'arbeit' => $arbeit,
            'fahrzeugteil' => $fahrzeugteil,
            'bemerkung' => $bemerkung,
        ];
    }

    if (!_table_exists($pdo, 'vehicle_works')) {
    json_response(['success'=>false,'error'=>'db_migration_required','message'=>'DB-Update erforderlich: Tabelle "vehicle_works" fehlt. Bitte app/db_update_mysql.sql (MySQL) bzw. app/db_update.sql (MariaDB) einspielen.'], 500);
}

$pdo->prepare('DELETE FROM vehicle_works WHERE vehicle_id = :id')->execute([':id' => $vehicleId]);
    if ($vehicleWorks) {
        $stmtWorks = $pdo->prepare('
            INSERT INTO vehicle_works (vehicle_id, arbeit, fahrzeugteil, bemerkung)
            VALUES (:vehicle_id, :arbeit, :fahrzeugteil, :bemerkung)
        ');
        foreach ($vehicleWorks as $work) {
            $stmtWorks->execute([
                ':vehicle_id' => $vehicleId,
                ':arbeit' => $work['arbeit'],
                ':fahrzeugteil' => $work['fahrzeugteil'],
                ':bemerkung' => $work['bemerkung'],
            ]);
        }
    }

    $pdo->commit();

    json_response([
        'success' => true,
        'data'    => [
            'vehicle_id' => $vehicleId,
            'index'      => $nextIndex,
            'message'    => 'Fahrzeug gespeichert.',
        ],
    ], $isNewVehicle ? 201 : 200);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['success' => false, 'error' => 'db_error'], 500);
}
