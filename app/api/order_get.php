<?php
// app/api/order_get.php
require_once __DIR__ . '/../lib/http.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/process_status.php';

require_login(false);

$id = isset($_GET['id']) ? (int)trim((string)$_GET['id']) : 0;
if ($id <= 0) {
    json_response(['success' => false, 'error' => 'invalid_id'], 400);
}

$pdo = db();

// Helper: check if a table exists in the current database
function _table_exists(PDO $pdo, string $table): bool {
    try {
        $stmt = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t LIMIT 1");
        $stmt->execute([':t' => $table]);
        return (bool)$stmt->fetchColumn();
    } catch (Throwable $e) {
        return false;
    }
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
$stmt->execute([':id' => $id]);
$order = $stmt->fetch();

if (!$order) {
    json_response(['success' => false, 'error' => 'not_found'], 404);
}

$checklistAliases = [
    'fahrzeugbrief'       => 'zlbImHaus',
    'finBeantragt'        => 'finanzierungBeantragt',
    'finEingereicht'      => 'finanzierungVerschickt',
    'gelang'              => 'gelangenheitErhalten',
    'hersteller'          => 'herstelllerMeldung',
    'bezahlDe'            => 'bezahlDEGesendet',
    'fahrzeugrechnung'    => 'kundenrechnungFahrzeug',
    'zulassungRechnung'   => 'kundenrechnungZulassung',
    'zahlungFzg'          => 'zahlungseingangFahrzeug',
    'zahlungZulassung'    => 'zahlungseingangZulassung',
    'mwst'                => 'mwstRueckerstattung',
    'finZahlung'          => 'finanzierungszahlung',
    'interneFaktura'      => 'internenAuftragGeschlossen',
    'ta'                  => 'technischeAktion',
    'hu'                  => 'huGeplant',
    'werkstatt'           => 'werkstattauftrag',
    'cd'                  => 'connectedDrive',
];

$normalizeChecklistKeys = function (array $items) use ($checklistAliases): array {
    $normalized = [];
    foreach ($items as $key => $value) {
        $target = $checklistAliases[$key] ?? $key;

        if (!array_key_exists($target, $normalized)) {
            $normalized[$target] = $value;
            continue;
        }

        $existing = $normalized[$target];

        // Robuste Zusammenführung: "done" soll nicht durch Alias-Kollisionen verloren gehen.
        if (is_array($existing) && is_array($value)) {
            $existingDone = !empty($existing['done']);
            $valueDone = !empty($value['done']);
            $mergedDone = $existingDone || $valueDone;

            $mergedDatum = $existing['datum'] ?? null;
            $mergedBearb = $existing['bearbeiter'] ?? null;

            // Wenn der neue Wert "done" ist oder bisher kein Datum/Bearbeiter existiert, übernehme die Infos.
            if ((!$existingDone && $valueDone) || $mergedDatum === null || $mergedDatum === '') {
                if (!empty($value['datum'])) {
                    $mergedDatum = $value['datum'];
                }
            }
            if ((!$existingDone && $valueDone) || $mergedBearb === null || $mergedBearb === '') {
                if (!empty($value['bearbeiter'])) {
                    $mergedBearb = $value['bearbeiter'];
                }
            }

            $normalized[$target] = [
                'done'       => $mergedDone,
                'datum'      => $mergedDatum,
                'bearbeiter' => $mergedBearb,
            ];
            continue;
        }

        // Fallback: bevorzugt einen truthy Wert
        $normalized[$target] = !empty($existing) ? $existing : $value;
    }
    return $normalized;
};

$stmtChk = $pdo->prepare('SELECT aufgabe, erledigt, datum, bearbeiter FROM order_checklist_items WHERE order_id = :id');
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

$checklist = $normalizeChecklistKeys($checklist);

if (!_table_exists($pdo, 'order_parts')) {
    json_response([
        'success' => false,
        'error'   => 'db_migration_required',
        'message' => 'Die Tabelle "order_parts" fehlt in der Datenbank. Bitte spiele das DB-Update (app/db_update_mysql.sql oder app/db_update.sql) ein und lade die Seite neu.',
    ], 500);
}

$stmtParts = $pdo->prepare('SELECT artikel, bestellt_am, bei FROM order_parts WHERE order_id = :id ORDER BY id');
$stmtParts->execute([':id' => $id]);
$parts = [];
foreach ($stmtParts as $row) {
    $parts[] = [
        'artikel' => $row['artikel'],
        'bestellt_am' => $row['bestellt_am'],
        'bei' => $row['bei'],
    ];
}

$prozessStatus = compute_order_prozess_status($order, $checklist);

json_response([
    'success' => true,
    'data'    => [
        'order'     => [
            'prozessStatus'     => $prozessStatus,
            'id'                => (int)$order['id'],
            'index'             => (int)$order['index_no'],
            'vin'               => $order['vin'],
            'fahrgestellnummer' => $order['vin'],
            'modell'            => $order['modell'],
            'kundenname'        => $order['kundenname'],
            'verkaufer'         => $order['verkaufer'],
            'kunde_standort'    => $order['kunde_standort'],

            'kundeStandort' => $order['kunde_standort'],
            'nutzung'           => $order['nutzung'],
            'standort'          => $order['standort'],
            'marke'             => $order['marke'],
            'gw_wagen'          => $order['gw_wagen'],

            'gwWagen' => $order['gw_wagen'],
            'antrieb'           => $order['antrieb'],
            'hu_dauer'          => $order['hu_dauer'],

            'huDauer' => $order['hu_dauer'],
            'uebergabe_datum'   => $order['uebergabe_datum'],

            'uebergabeDatum' => $order['uebergabe_datum'],
            'uebergabe_real'    => $order['uebergabe_real'],

            'uebergabeReal' => $order['uebergabe_real'],
            'finanzierung'      => $order['finanzierung'],
            'zahlungsart'       => $order['zahlungsart'],
            'zulassung'         => $order['zulassung'],
            'kaufvertrag'       => (int)$order['kaufvertrag'] === 1,
            'kaufvertrag_storniert' => (int)$order['kaufvertrag_storniert'] === 1,

            'kaufvertragStorniert' => (int)$order['kaufvertrag_storniert'] === 1,
            'kaufvertrag_datum' => $order['kaufvertrag_datum'],

            'kaufvertragDatum' => $order['kaufvertrag_datum'],
            'kaufvertrag_datei' => $order['kaufvertrag_datei'],

            'kaufvertragDatei' => $order['kaufvertrag_datei'],
            'kv_nummer'         => $order['kv_nummer'],
            'audaris_nummer'    => $order['audaris_nummer'],
            'formel_kunde'      => $order['formel_kunde'],
            'formel_auftrag'    => $order['formel_auftrag'],
            'aufbereitung'      => $order['aufbereitung'],
            'generelle_arbeiten'=> $order['generelle_arbeiten'],

            'generelleArbeiten' => $order['generelle_arbeiten'],
            'gebraucht_arbeiten'=> $order['gebraucht_arbeiten'],

            'gebrauchtArbeiten' => $order['gebraucht_arbeiten'],
            'sonstige_arbeiten' => $order['sonstige_arbeiten'] ?? null,

            'sonstigeArbeiten' => $order['sonstige_arbeiten'] ?? null,
            'inzahlungnahme_wahl' => $order['inzahlungnahme_wahl'] ?? null,

            'inzahlungnahmeWahl' => $order['inzahlungnahme_wahl'] ?? null,
            'nachtrag_text'     => $order['nachtrag_text'],

            'nachtragText' => $order['nachtrag_text'],
            'nachtrag_gesendet_am' => $order['nachtrag_gesendet_am'] ?? null,

            'nachtragGesendetAm' => $order['nachtrag_gesendet_am'] ?? null,
            'uebergabe_bereit_vu_datum' => $order['uebergabe_bereit_vu_datum'],
            'uebergabe_bereit_fa_datum' => $order['uebergabe_bereit_fa_datum'],
            'uebergabe_bereit_ta_datum' => $order['uebergabe_bereit_ta_datum'],
            'ablage_erledigt_datum'     => $order['ablage_erledigt_datum'],
            'prozess_status'    => (function ($value) {
                $decoded = is_array($value) ? $value : json_decode((string)$value, true);
                return is_array($decoded) ? $decoded : [];
            })($order['prozess_status']),
        ],
        'checklist' => $checklist,
        'parts'     => $parts,
    ],
]);
