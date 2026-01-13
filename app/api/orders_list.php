<?php
// app/api/orders_list.php
require_once __DIR__ . '/../lib/http.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/process_status.php';

require_login(false);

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

try {
    $pdo  = db();

    $stmt = $pdo->prepare('SELECT * FROM orders ORDER BY index_no ASC');
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $stmtChecklist = $pdo->prepare('SELECT order_id, aufgabe, erledigt, datum, bearbeiter FROM order_checklist_items');
    $stmtChecklist->execute();
    $checklistMap = [];
    foreach ($stmtChecklist as $row) {
        $orderId = (int)$row['order_id'];
        if (!isset($checklistMap[$orderId])) {
            $checklistMap[$orderId] = [];
        }
        $checklistMap[$orderId][$row['aufgabe']] = [
            'done'       => (int)$row['erledigt'] === 1,
            'datum'      => $row['datum'],
            'bearbeiter' => $row['bearbeiter'],
        ];
    }

    foreach ($checklistMap as $orderId => $items) {
        $checklistMap[$orderId] = $normalizeChecklistKeys($items);
    }
} catch (Throwable $e) {
    json_response(['success' => false, 'error' => 'db_error'], 500);
}

$auftraege = array_map(function ($row) use ($checklistMap) {
    $orderId = (int)$row['id'];
    $checklist = $checklistMap[$orderId] ?? [];
    $prozessStatus = compute_order_prozess_status($row, $checklist);

    return [
        'id'                => (int)$row['id'],
        'index'             => (int)$row['index_no'],
        'vin'               => $row['vin'],
        'fahrgestellnummer' => $row['vin'],
        'modell'            => $row['modell'],
        'kundenname'        => $row['kundenname'],
        'verkaufer'         => $row['verkaufer'],
        'kundeStandort'     => $row['kunde_standort'],
        'kunde_standort'    => $row['kunde_standort'],
        'nutzung'           => $row['nutzung'],
        'standort'          => $row['standort'],
        'marke'             => $row['marke'],
        'gwWagen'           => $row['gw_wagen'],
        'gw_wagen'    => $row['gw_wagen'],
        'antrieb'           => $row['antrieb'],
        'huDauer'           => $row['hu_dauer'],
        'hu_dauer'    => $row['hu_dauer'],
        'uebergabeDatum'    => $row['uebergabe_datum'],
        'uebergabe_datum'    => $row['uebergabe_datum'],
        'uebergabeReal'     => $row['uebergabe_real'],
        'uebergabe_real'    => $row['uebergabe_real'],
        'finanzierung'      => $row['finanzierung'],
        'zahlungsart'       => $row['zahlungsart'],
        'zulassung'         => $row['zulassung'],
        'kaufvertrag'       => (int)$row['kaufvertrag'] === 1,
        'kaufvertragInt'    => (int)$row['kaufvertrag'],
        'kaufvertragDatum'  => $row['kaufvertrag_datum'],
        'kaufvertrag_datum'    => $row['kaufvertrag_datum'],
        'aufbereitung'      => $row['aufbereitung'],
        'generelleArbeiten' => $row['generelle_arbeiten'],
        'gebrauchtArbeiten' => $row['gebraucht_arbeiten'],
        'prozessStatus'     => $prozessStatus,
        'prozess_status'    => $prozessStatus,
        'checklist'         => $checklistMap[(int)$row['id']] ?? [],
    ];
}, $rows);

json_response([
    'success' => true,
    'data'    => $auftraege,
]);
