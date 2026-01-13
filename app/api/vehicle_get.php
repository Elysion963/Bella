<?php
// app/api/vehicle_get.php
require_once __DIR__ . '/../lib/http.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/process_status.php';

require_login(false);

$id = isset($_GET['id']) ? (int)trim((string)$_GET['id']) : 0;
if ($id <= 0) {
    json_response(['success' => false, 'error' => 'invalid_id'], 400);
}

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

$stmt = $pdo->prepare('SELECT * FROM vehicles WHERE id = :id');
$stmt->execute([':id' => $id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    json_response(['success' => false, 'error' => 'not_found'], 404);
}

$stmtChk = $pdo->prepare('SELECT aufgabe, erledigt, datum, bearbeiter FROM vehicle_checklist_items WHERE vehicle_id = :id');
$stmtChk->execute([':id' => $id]);
$checklistRows = $stmtChk->fetchAll();
$checklist = [];
foreach ($checklistRows as $row) {
    $checklist[$row['aufgabe']] = [
        'done'       => (int)$row['erledigt'] === 1,
        'datum'      => $row['datum'],
        'bearbeiter' => $row['bearbeiter'],
    ];
}

if (!_table_exists($pdo, 'vehicle_works')) {
    json_response([
        'success' => false,
        'error'   => 'db_migration_required',
        'message' => 'Die Tabelle "vehicle_works" fehlt in der Datenbank. Bitte spiele das DB-Update (app/db_update_mysql.sql oder app/db_update.sql) ein und lade die Seite neu.',
    ], 500);
}

$stmtWorks = $pdo->prepare('SELECT arbeit, fahrzeugteil, bemerkung FROM vehicle_works WHERE vehicle_id = :id ORDER BY id');
$stmtWorks->execute([':id' => $id]);
$works = [];
foreach ($stmtWorks as $row) {
    $works[] = [
        'arbeit' => $row['arbeit'],
        'fahrzeugteil' => $row['fahrzeugteil'],
        'bemerkung' => $row['bemerkung'],
    ];
}

$prozessStatus = compute_vehicle_prozess_status($vehicle, $checklist);

json_response([
    'success' => true,
    'data'    => [
        'vehicle' => [
            'prozessStatus'     => $prozessStatus,
            'id'                 => (int)$vehicle['id'],
            'index'              => (int)$vehicle['index_no'],
            'vin'                => $vehicle['vin'],
            'fahrgestellnummer'  => $vehicle['vin'],
            'modell'             => $vehicle['modell'],
            'standort'           => $vehicle['standort'],
            'marke'              => $vehicle['marke'],
            'hu_dauer'           => $vehicle['hu_dauer'],
            'huDauer'            => $vehicle['hu_dauer'],
            'gw_wagen'           => $vehicle['gw_wagen'],
            'gwWagen'            => $vehicle['gw_wagen'],
            'antrieb'            => $vehicle['antrieb'],
            'b2b_fahrzeug'       => (int)$vehicle['b2b_fahrzeug'] === 1,
            'b2bFahrzeug'        => (int)$vehicle['b2b_fahrzeug'] === 1,
            'fahrzeug_bezahlt'   => (int)($vehicle['fahrzeug_bezahlt'] ?? 0) === 1,
            'fahrzeugBezahlt'    => (int)($vehicle['fahrzeug_bezahlt'] ?? 0) === 1,
            'fahrzeug_bezahlt_datum' => $vehicle['fahrzeug_bezahlt_datum'] ?? null,
            'fahrzeugBezahltDatum' => $vehicle['fahrzeug_bezahlt_datum'] ?? null,
            'verkaufsbereit_datum' => $vehicle['verkaufsbereit_datum'] ?? null,
            'verkaufsbereitDatum' => $vehicle['verkaufsbereit_datum'] ?? null,
            'ankunft_art'        => $vehicle['ankunft_art'],
            'ankunftArt'         => $vehicle['ankunft_art'],
            'herkunft'           => $vehicle['herkunft'],
            'einkaufdatum'       => $vehicle['einkaufdatum'],
            'einkaeufer'         => $vehicle['einkaeufer'],
            'gutachten'          => $vehicle['gutachten'] ?? null,
            'generelle_arbeiten' => $vehicle['generelle_arbeiten'],
            'generelleArbeiten'  => $vehicle['generelle_arbeiten'],
            'sonstige_arbeiten'  => $vehicle['sonstige_arbeiten'],
            'sonstigeArbeiten'   => $vehicle['sonstige_arbeiten'],
            'fahrzeug_datei'     => $vehicle['fahrzeug_datei'],
            'fahrzeugDatei'      => $vehicle['fahrzeug_datei'],
            'prozess_status'     => $prozessStatus,
        ],
        'checklist' => $checklist,
        'works'     => $works,
    ],
]);
