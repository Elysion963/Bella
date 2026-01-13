<?php
// app/api/vehicles_list.php
require_once __DIR__ . '/../lib/http.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/process_status.php';

require_login(false);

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

    $stmt = $pdo->prepare('SELECT * FROM vehicles ORDER BY index_no ASC');
    $stmt->execute();
    $rows = $stmt->fetchAll();

    if (!_table_exists($pdo, 'vehicle_checklist_items')) {
    json_response([
        'success' => false,
        'error'   => 'db_migration_required',
        'message' => 'Die Tabelle "vehicle_checklist_items" fehlt in der Datenbank. Bitte spiele das DB-Update (app/db_update_mysql.sql oder app/db_update.sql) ein und lade die Seite neu.',
    ], 500);
}

$stmtChecklist = $pdo->prepare('SELECT vehicle_id, aufgabe, erledigt, datum, bearbeiter FROM vehicle_checklist_items');
    $stmtChecklist->execute();
    $checklistMap = [];
    foreach ($stmtChecklist as $row) {
        $vehicleId = (int)$row['vehicle_id'];
        if (!isset($checklistMap[$vehicleId])) {
            $checklistMap[$vehicleId] = [];
        }
        $checklistMap[$vehicleId][$row['aufgabe']] = [
            'done'       => (int)$row['erledigt'] === 1,
            'datum'      => $row['datum'],
            'bearbeiter' => $row['bearbeiter'],
        ];
    }
} catch (Throwable $e) {
    json_response(['success' => false, 'error' => 'db_error'], 500);
}

$fahrzeuge = array_map(function ($row) use ($checklistMap) {
    $vehicleId = (int)$row['id'];
    $checklist = $checklistMap[$vehicleId] ?? [];
    $prozessStatus = compute_vehicle_prozess_status($row, $checklist);

    return [
        'id'                => (int)$row['id'],
        'index'             => (int)$row['index_no'],
        'vin'               => $row['vin'],
        'fahrgestellnummer' => $row['vin'],
        'modell'            => $row['modell'],
        'standort'          => $row['standort'],
        'marke'             => $row['marke'],
        'huDauer'           => $row['hu_dauer'],
        'hu_dauer'          => $row['hu_dauer'],
        'gwWagen'           => $row['gw_wagen'],
        'gw_wagen'          => $row['gw_wagen'],
        'antrieb'           => $row['antrieb'],
        'b2bFahrzeug'        => (int)($row['b2b_fahrzeug'] ?? 0) === 1,
        'b2b_fahrzeug'       => (int)($row['b2b_fahrzeug'] ?? 0) === 1,
        'fahrzeugBezahlt'    => (int)($row['fahrzeug_bezahlt'] ?? 0) === 1,
        'fahrzeug_bezahlt'   => (int)($row['fahrzeug_bezahlt'] ?? 0) === 1,
        'fahrzeugBezahltDatum' => $row['fahrzeug_bezahlt_datum'] ?? null,
        'fahrzeug_bezahlt_datum' => $row['fahrzeug_bezahlt_datum'] ?? null,
        'verkaufsbereitDatum' => $row['verkaufsbereit_datum'] ?? null,
        'verkaufsbereit_datum' => $row['verkaufsbereit_datum'] ?? null,
        'ankunftArt'        => $row['ankunft_art'],
        'ankunft_art'       => $row['ankunft_art'],
        'herkunft'          => $row['herkunft'],
        'einkaufdatum'      => $row['einkaufdatum'],
        'einkaeufer'        => $row['einkaeufer'],
        'generelleArbeiten' => $row['generelle_arbeiten'],
        'generelle_arbeiten'=> $row['generelle_arbeiten'],
        'sonstigeArbeiten'  => $row['sonstige_arbeiten'],
        'sonstige_arbeiten' => $row['sonstige_arbeiten'],
        'prozessStatus'     => $prozessStatus,
        'prozess_status'     => $prozessStatus,
        'checklist'         => $checklistMap[(int)$row['id']] ?? [],
    ];
}, $rows);

json_response([
    'success' => true,
    'data'    => $fahrzeuge,
]);
