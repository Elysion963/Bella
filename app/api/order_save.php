<?php
// app/api/order_save.php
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

function validate_input(array $data): array
{
    $errors = [];

    if (empty(trim($data['vin'] ?? ''))) {
        $errors[] = 'Fahrgestellnummer ist erforderlich.';
    }

    if (empty(trim($data['modell'] ?? ''))) {
        $errors[] = 'Modell ist erforderlich.';
    }

    if (empty(trim($data['kundenname'] ?? ''))) {
        $errors[] = 'Kundenname ist erforderlich.';
    }

    $uebergabe_datum = trim($data['uebergabe_datum'] ?? '');
    if ($uebergabe_datum !== '' && !DateTime::createFromFormat('Y-m-d', $uebergabe_datum)) {
        $errors[] = 'Ungültiges Übergabedatum.';
    }

    return $errors;
}

$orderId           = isset($_POST['id']) ? (int)$_POST['id'] : (int)($_POST['order_id'] ?? 0);
$isNewOrder        = $orderId <= 0;
$vinInput          = trim($_POST['vin']               ?? '');
$vinFallback       = trim($_POST['fahrgestellnummer'] ?? '');
$vin               = $vinInput !== '' ? $vinInput : $vinFallback;
$modell            = trim($_POST['modell']            ?? '');
$kundenname        = trim($_POST['kundenname']        ?? '');
$verkaufer         = trim($_POST['verkaufer']         ?? '');
$kunde_standort    = trim($_POST['kunde_standort']    ?? '');
$nutzung           = trim($_POST['nutzung']           ?? '');
$standort          = trim($_POST['standort']          ?? '');
$marke             = trim($_POST['marke']             ?? '');
$marke_sonst       = trim($_POST['marke_sonst']       ?? '');
$gw_wagen          = trim($_POST['gw_wagen']          ?? '');
$antrieb           = trim($_POST['antrieb']           ?? '');
$hu_dauer          = trim($_POST['hu_dauer']          ?? '');
$uebergabe_datum   = trim($_POST['uebergabe_datum']   ?? '');
$uebergabe_real    = trim($_POST['uebergabe_real']    ?? '');
$finanzierung      = trim($_POST['finanzierung']      ?? '');
$finanzierung_sonst   = trim($_POST['finanzierung_sonst'] ?? '');
$zahlungsart       = trim($_POST['zahlungsart']       ?? '');
$zulassung         = trim($_POST['zulassung']         ?? '');
$kaufvertrag       = !empty($_POST['kaufvertrag']) ? 1 : 0;
$kaufvertrag_storniert = !empty($_POST['kaufvertrag_storniert']) ? 1 : 0;
$kaufvertrag_datum = array_key_exists('kaufvertrag_datum', $_POST)
    ? trim((string)$_POST['kaufvertrag_datum'])
    : null;
$kv_nummer         = trim($_POST['kv_nummer']        ?? '');
$audaris_nummer    = trim($_POST['audaris_nummer']   ?? '');
$formel_kunde      = trim($_POST['formel_kunde']     ?? '');
$formel_auftrag    = trim($_POST['formel_auftrag']   ?? '');
$aufbereitung      = trim($_POST['aufbereitung']      ?? '');
$generelle_arb     = trim($_POST['generelle_arbeiten'] ?? '');
$gebraucht_arb     = trim($_POST['gebraucht_arbeiten'] ?? '');
$sonstige_arb      = trim($_POST['sonstige_arbeiten'] ?? '');
$inzahlungnahme_wahl = trim($_POST['inzahlungnahme_wahl'] ?? '');
$nachtrag_text     = trim($_POST['nachtrag_text']    ?? '');
$nachtrag_gesendet_am = trim($_POST['nachtrag_gesendet_am'] ?? '');
$uebergabe_bereit_vu_datum = trim($_POST['uebergabe_bereit_vu_datum'] ?? '');
$uebergabe_bereit_fa_datum = trim($_POST['uebergabe_bereit_fa_datum'] ?? '');
$uebergabe_bereit_ta_datum = trim($_POST['uebergabe_bereit_ta_datum'] ?? '');
$ablage_erledigt_datum     = trim($_POST['ablage_erledigt_datum'] ?? '');
$orderPartsRaw = $_POST['order_parts_json'] ?? '[]';
$orderPartsInput = [];
if (is_string($orderPartsRaw)) {
    $decodedParts = json_decode($orderPartsRaw, true);
    $orderPartsInput = is_array($decodedParts) ? $decodedParts : [];
} elseif (is_array($orderPartsRaw)) {
    $orderPartsInput = $orderPartsRaw;
}
$checklistRaw      = $_POST['checklist'] ?? [];
$checklistInput    = [];
if (is_string($checklistRaw)) {
    $decoded = json_decode($checklistRaw, true);
    $checklistInput = is_array($decoded) ? $decoded : [];
} elseif (is_array($checklistRaw)) {
    $checklistInput = $checklistRaw;
}
$existingChecklist = [];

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
        }
    }
    return $normalized;
};

$checklistInput = $normalizeChecklistKeys($checklistInput);

try {
    if ($orderId > 0) {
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

        $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute([':id' => $orderId]);
        $existing = $stmt->fetch();
        if (!$existing) {
            json_response(['success' => false, 'error' => 'order_not_found'], 404);
        }

        $stmtChk = $pdo->prepare('SELECT aufgabe, erledigt, datum, bearbeiter FROM order_checklist_items WHERE order_id = :id');
        $stmtChk->execute([':id' => $orderId]);
        foreach ($stmtChk as $row) {
            $existingChecklist[$row['aufgabe']] = [
                'done'       => (int)$row['erledigt'] === 1,
                'datum'      => $row['datum'],
                'bearbeiter' => $row['bearbeiter'],
            ];
        }

        $existingChecklist = $normalizeChecklistKeys($existingChecklist);

        // Fehlende Felder aus der bestehenden Bestellung übernehmen, damit Teilbearbeitungen möglich sind
        $vin             = $vin !== '' ? $vin : $existing['vin'];
        $modell          = $modell !== '' ? $modell : $existing['modell'];
        $kundenname      = $kundenname !== '' ? $kundenname : $existing['kundenname'];
        $verkaufer       = $verkaufer !== '' ? $verkaufer : $existing['verkaufer'];
        $uebergabe_datum = $uebergabe_datum !== '' ? $uebergabe_datum : $existing['uebergabe_datum'];
        $kunde_standort  = $kunde_standort !== '' ? $kunde_standort : ($existing['kunde_standort'] ?? '');
        $nutzung         = $nutzung !== '' ? $nutzung : ($existing['nutzung'] ?? '');
        $standort        = $standort !== '' ? $standort : ($existing['standort'] ?? '');
        $marke           = $marke !== '' ? $marke : ($existing['marke'] ?? '');
        $gw_wagen        = $gw_wagen !== '' ? $gw_wagen : ($existing['gw_wagen'] ?? '');
        $antrieb         = $antrieb !== '' ? $antrieb : ($existing['antrieb'] ?? '');
        $hu_dauer        = $hu_dauer !== '' ? $hu_dauer : ($existing['hu_dauer'] ?? '');
        $finanzierung    = $finanzierung !== '' ? $finanzierung : ($existing['finanzierung'] ?? '');
        $finanzierung_sonst = $finanzierung_sonst !== '' ? $finanzierung_sonst : ($existing['finanzierung'] ?? '');
        $zahlungsart     = $zahlungsart !== '' ? $zahlungsart : ($existing['zahlungsart'] ?? '');
        $zulassung       = $zulassung !== '' ? $zulassung : ($existing['zulassung'] ?? '');
        if ($kaufvertrag_datum === null) {
            $kaufvertrag_datum = $existing['kaufvertrag_datum'] ?? '';
        }
        if ($kv_nummer === '') {
            $kv_nummer = $existing['kv_nummer'] ?? '';
        }
        if ($audaris_nummer === '') {
            $audaris_nummer = $existing['audaris_nummer'] ?? '';
        }
        if ($formel_kunde === '') {
            $formel_kunde = $existing['formel_kunde'] ?? '';
        }
        if ($formel_auftrag === '') {
            $formel_auftrag = $existing['formel_auftrag'] ?? '';
        }
        if ($nachtrag_text === '') {
            $nachtrag_text = $existing['nachtrag_text'] ?? '';
        }
        if ($nachtrag_gesendet_am === '') {
            $nachtrag_gesendet_am = $existing['nachtrag_gesendet_am'] ?? '';
        }
        if ($uebergabe_bereit_vu_datum === '') {
            $uebergabe_bereit_vu_datum = $existing['uebergabe_bereit_vu_datum'] ?? '';
        }
        if ($uebergabe_bereit_fa_datum === '') {
            $uebergabe_bereit_fa_datum = $existing['uebergabe_bereit_fa_datum'] ?? '';
        }
        if ($uebergabe_bereit_ta_datum === '') {
            $uebergabe_bereit_ta_datum = $existing['uebergabe_bereit_ta_datum'] ?? '';
        }
        if ($ablage_erledigt_datum === '') {
            $ablage_erledigt_datum = $existing['ablage_erledigt_datum'] ?? '';
        }
        $aufbereitung    = $aufbereitung !== '' ? $aufbereitung : ($existing['aufbereitung'] ?? '');
        $uebergabe_real  = $uebergabe_real !== '' ? $uebergabe_real : ($existing['uebergabe_real'] ?? '');
        $generelle_arb   = $generelle_arb !== '' ? $generelle_arb : ($existing['generelle_arbeiten'] ?? '');
        $gebraucht_arb   = $gebraucht_arb !== '' ? $gebraucht_arb : ($existing['gebraucht_arbeiten'] ?? '');
        $sonstige_arb    = $sonstige_arb !== '' ? $sonstige_arb : ($existing['sonstige_arbeiten'] ?? '');
        $inzahlungnahme_wahl = $inzahlungnahme_wahl !== '' ? $inzahlungnahme_wahl : ($existing['inzahlungnahme_wahl'] ?? '');
    }
} catch (Throwable $e) {
    json_response(['success' => false, 'error' => 'db_error'], 500);
}

$validation_errors = validate_input([
    'vin'             => $vin,
    'modell'          => $modell,
    'kundenname'      => $kundenname,
    'uebergabe_datum' => $uebergabe_datum,
]);
if ($validation_errors) {
    json_response([
        'success' => false,
        'error'   => 'validation_failed',
        'data'    => ['errors' => $validation_errors],
    ], 422);
}

// Kaufvertrag auch als Teil der Checkliste sichern
if (!isset($checklistInput['kaufvertragGenehmigt'])) {
    $checklistInput['kaufvertragGenehmigt'] = [];
}
$checklistInput['kaufvertragGenehmigt']['done']  = $kaufvertrag ? 1 : 0;
if ($kaufvertrag_datum !== '') {
    $checklistInput['kaufvertragGenehmigt']['datum'] = $kaufvertrag_datum;
}

try {
    $pdo = db();
    if ($marke === '' && $marke_sonst !== '') {
        $marke = $marke_sonst;
    }
    if ($finanzierung === '' && $finanzierung_sonst !== '') {
        $finanzierung = $finanzierung_sonst;
    }
    if ($verkaufer === '' && isset($user['full_name'])) {
        $verkaufer = $user['full_name'];
    }
    if ($kundenname === '') {
        $kundenname = 'Unbekannt';
    }
    if ($uebergabe_datum === '') {
        $uebergabe_datum = null;
    }

    $pdo->beginTransaction();

    if ($orderId > 0) {
        $stmt = $pdo->prepare('SELECT id, index_no, kaufvertrag_datei FROM orders WHERE id = :id');
        $stmt->execute([':id' => $orderId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$existing) {
            throw new RuntimeException('order_not_found');
        }

        $kaufvertrag_datei = store_upload('kaufvertrag_datei', 'kaufvertrag', $existing['kaufvertrag_datei'] ?? null);

        $stmt = $pdo->prepare('
            UPDATE orders SET
              vin = :vin,
              modell = :modell,
              kundenname = :kundenname,
              verkaufer = :verkaufer,
              kunde_standort = :kunde_standort,
              nutzung = :nutzung,
              standort = :standort,
              marke = :marke,
              gw_wagen = :gw_wagen,
              antrieb = :antrieb,
              hu_dauer = :hu_dauer,
              uebergabe_datum = :uebergabe_datum,
              uebergabe_real = :uebergabe_real,
              finanzierung = :finanzierung,
              zahlungsart = :zahlungsart,
              zulassung = :zulassung,
              kaufvertrag = :kaufvertrag,
              kaufvertrag_storniert = :kaufvertrag_storniert,
              kaufvertrag_datum = :kaufvertrag_datum,
              kaufvertrag_datei = :kaufvertrag_datei,
              kv_nummer = :kv_nummer,
              audaris_nummer = :audaris_nummer,
              formel_kunde = :formel_kunde,
              formel_auftrag = :formel_auftrag,
              aufbereitung = :aufbereitung,
              generelle_arbeiten = :generelle_arbeiten,
              gebraucht_arbeiten = :gebraucht_arbeiten,
              sonstige_arbeiten = :sonstige_arbeiten,
              inzahlungnahme_wahl = :inzahlungnahme_wahl,
              nachtrag_text = :nachtrag_text,
              nachtrag_gesendet_am = :nachtrag_gesendet_am,
              uebergabe_bereit_vu_datum = :uebergabe_bereit_vu_datum,
              uebergabe_bereit_fa_datum = :uebergabe_bereit_fa_datum,
              uebergabe_bereit_ta_datum = :uebergabe_bereit_ta_datum,
              ablage_erledigt_datum = :ablage_erledigt_datum
            WHERE id = :id
        ');

        $stmt->execute([
            ':vin'                => $vin,
            ':modell'             => $modell,
            ':kundenname'         => $kundenname,
            ':verkaufer'          => $verkaufer,
            ':kunde_standort'     => $kunde_standort ?: null,
            ':nutzung'            => $nutzung ?: null,
            ':standort'           => $standort ?: null,
            ':marke'              => $marke ?: null,
            ':gw_wagen'           => $gw_wagen ?: null,
            ':antrieb'            => $antrieb ?: null,
            ':hu_dauer'           => $hu_dauer ?: null,
            ':uebergabe_datum'    => $uebergabe_datum ?: null,
            ':uebergabe_real'     => $uebergabe_real ?: null,
            ':finanzierung'       => $finanzierung ?: null,
            ':zahlungsart'        => $zahlungsart ?: null,
            ':zulassung'          => $zulassung ?: null,
            ':kaufvertrag'        => $kaufvertrag,
            ':kaufvertrag_storniert' => $kaufvertrag_storniert,
            ':kaufvertrag_datum'  => $kaufvertrag_datum ?: null,
            ':kaufvertrag_datei'  => $kaufvertrag_datei,
            ':kv_nummer'          => $kv_nummer ?: null,
            ':audaris_nummer'     => $audaris_nummer ?: null,
            ':formel_kunde'       => $formel_kunde ?: null,
            ':formel_auftrag'     => $formel_auftrag ?: null,
            ':aufbereitung'       => $aufbereitung ?: null,
            ':generelle_arbeiten' => $generelle_arb ?: null,
            ':gebraucht_arbeiten' => $gebraucht_arb ?: null,
            ':sonstige_arbeiten'  => $sonstige_arb ?: null,
            ':inzahlungnahme_wahl' => $inzahlungnahme_wahl ?: null,
            ':nachtrag_text'      => $nachtrag_text ?: null,
            ':nachtrag_gesendet_am' => $nachtrag_gesendet_am ?: null,
            ':uebergabe_bereit_vu_datum' => $uebergabe_bereit_vu_datum ?: null,
            ':uebergabe_bereit_fa_datum' => $uebergabe_bereit_fa_datum ?: null,
            ':uebergabe_bereit_ta_datum' => $uebergabe_bereit_ta_datum ?: null,
            ':ablage_erledigt_datum'     => $ablage_erledigt_datum ?: null,
            ':id'                 => $existing['id'],
        ]);

        $orderId  = (int)$existing['id'];
        $nextIndex = (int)$existing['index_no'];
    } else {
        // Nächsten Index ermitteln
        $stmt = $pdo->prepare('SELECT COALESCE(MAX(index_no) + 1, 0) AS next_index FROM orders');
        $stmt->execute();
        $nextIndex = (int)($stmt->fetch()['next_index'] ?? 0);

        // Prozessstatus (7 Schritte, alle 0 = offen)
        $prozessStatus = json_encode(array_fill(0, 7, 0), JSON_THROW_ON_ERROR);

        $kaufvertrag_datei = store_upload('kaufvertrag_datei', 'kaufvertrag', null);

        $stmt = $pdo->prepare('
            INSERT INTO orders (
                index_no, vin, modell,
                kundenname, verkaufer, kunde_standort, nutzung,
                standort, marke, gw_wagen, antrieb,
                uebergabe_datum, uebergabe_real, finanzierung, zahlungsart, zulassung,
                kaufvertrag, kaufvertrag_storniert, kaufvertrag_datum, kaufvertrag_datei,
                kv_nummer, audaris_nummer, formel_kunde, formel_auftrag, aufbereitung,
                generelle_arbeiten, gebraucht_arbeiten, sonstige_arbeiten, inzahlungnahme_wahl,
                nachtrag_text, nachtrag_gesendet_am,
                uebergabe_bereit_vu_datum, uebergabe_bereit_fa_datum, uebergabe_bereit_ta_datum,
                ablage_erledigt_datum, prozess_status
            ) VALUES (
                :index_no, :vin, :modell,
                :kundenname, :verkaufer, :kunde_standort, :nutzung,
                :standort, :marke, :gw_wagen, :antrieb,
                :uebergabe_datum, :uebergabe_real, :finanzierung, :zahlungsart, :zulassung,
                :kaufvertrag, :kaufvertrag_storniert, :kaufvertrag_datum, :kaufvertrag_datei,
                :kv_nummer, :audaris_nummer, :formel_kunde, :formel_auftrag, :aufbereitung,
                :generelle_arbeiten, :gebraucht_arbeiten, :sonstige_arbeiten, :inzahlungnahme_wahl,
                :nachtrag_text, :nachtrag_gesendet_am,
                :uebergabe_bereit_vu_datum, :uebergabe_bereit_fa_datum, :uebergabe_bereit_ta_datum,
                :ablage_erledigt_datum, :prozess_status
            )
        ');

        $stmt->execute([
            ':index_no'           => $nextIndex,
            ':vin'                => $vin,
            ':modell'             => $modell,
            ':kundenname'         => $kundenname,
            ':verkaufer'          => $verkaufer,
            ':kunde_standort'     => $kunde_standort ?: null,
            ':nutzung'            => $nutzung ?: null,
            ':standort'           => $standort ?: null,
            ':marke'              => $marke ?: null,
            ':gw_wagen'           => $gw_wagen ?: null,
            ':antrieb'            => $antrieb ?: null,
            ':uebergabe_datum'    => $uebergabe_datum ?: null,
            ':uebergabe_real'     => $uebergabe_real ?: null,
            ':finanzierung'       => $finanzierung ?: null,
            ':zahlungsart'        => $zahlungsart ?: null,
            ':zulassung'          => $zulassung ?: null,
            ':kaufvertrag'        => $kaufvertrag,
            ':kaufvertrag_storniert' => $kaufvertrag_storniert,
            ':kaufvertrag_datum'  => $kaufvertrag_datum ?: null,
            ':kaufvertrag_datei'  => $kaufvertrag_datei,
            ':kv_nummer'          => $kv_nummer ?: null,
            ':audaris_nummer'     => $audaris_nummer ?: null,
            ':formel_kunde'       => $formel_kunde ?: null,
            ':formel_auftrag'     => $formel_auftrag ?: null,
            ':aufbereitung'       => $aufbereitung ?: null,
            ':generelle_arbeiten' => $generelle_arb ?: null,
            ':gebraucht_arbeiten' => $gebraucht_arb ?: null,
            ':sonstige_arbeiten'  => $sonstige_arb ?: null,
            ':inzahlungnahme_wahl' => $inzahlungnahme_wahl ?: null,
            ':nachtrag_text'      => $nachtrag_text ?: null,
            ':nachtrag_gesendet_am' => $nachtrag_gesendet_am ?: null,
            ':uebergabe_bereit_vu_datum' => $uebergabe_bereit_vu_datum ?: null,
            ':uebergabe_bereit_fa_datum' => $uebergabe_bereit_fa_datum ?: null,
            ':uebergabe_bereit_ta_datum' => $uebergabe_bereit_ta_datum ?: null,
            ':ablage_erledigt_datum'     => $ablage_erledigt_datum ?: null,
            ':prozess_status'     => $prozessStatus,
        ]);

        $orderId = (int)$pdo->lastInsertId();

        // Checkliste mit allen Punkten anlegen
        $aufgaben = [
            'kaufvertragGenehmigt',
            'zlbImHaus',
            'zulassungBeantragt',
            'zulassungEingetroffen',
            'zulassungVerschickt',
            'finanzierungBeantragt',
            'gelangenheitErhalten',
            'maxusMeldung',
            'herstelllerMeldung',
            'finanzierungVerschickt',
            'bezahlDEGesendet',
            'zahlungseingangFahrzeug',
            'zahlungseingangZulassung',
            'kundenrechnungFahrzeug',
            'kundenrechnungZulassung',
            'mwstRueckerstattung',
            'finanzierungszahlung',
            'technischeAktion',
            'huGeplant',
            'werkstattauftrag',
            'connectedDrive',
            'internenAuftragGeschlossen',
        ];
    }

    $uiAufgaben = [
        'kaufvertragGenehmigt',
        'zlbImHaus',
        'zulassungBeantragt',
        'zulassungEingetroffen',
        'zulassungVerschickt',
        'finanzierungBeantragt',
        'gelangenheitErhalten',
        'herstelllerMeldung',
        'praemien',
        'vermittlung',
        'finanzierungVerschickt',
        'bezahlDEGesendet',
        'kundenrechnungFahrzeug',
        'kundenrechnungZulassung',
        'zahlungseingangFahrzeug',
        'zahlungseingangZulassung',
        'inzahlungnahme',
        'mwstRueckerstattung',
        'finanzierungszahlung',
        'internenAuftragGeschlossen',
        'technischeAktion',
        'huGeplant',
        'werkstattauftrag',
        'connectedDrive',
    ];

    $legacyAufgaben = [
        'maxusMeldung',
    ];

    $aufgaben = array_unique(array_merge($uiAufgaben, $legacyAufgaben, array_keys($existingChecklist)));

    $pdo->prepare('DELETE FROM order_checklist_items WHERE order_id = :id')->execute([':id' => $orderId]);

    $stmtChk = $pdo->prepare('
        INSERT INTO order_checklist_items (order_id, aufgabe, erledigt, datum, bearbeiter)
        VALUES (:order_id, :aufgabe, :erledigt, :datum, :bearbeiter)
    ');

    foreach ($aufgaben as $aufgabe) {
        $input = is_array($checklistInput[$aufgabe] ?? null) ? $checklistInput[$aufgabe] : [];
        $existingItem = $existingChecklist[$aufgabe] ?? [];
        $erledigt = isset($input['done']) ? (!empty($input['done']) ? 1 : 0) : (!empty($existingItem['done']) ? 1 : 0);
        $datumRaw = $input['datum'] ?? ($existingItem['datum'] ?? null);
        $datum = $datumRaw === '' ? null : $datumRaw;
        $bearbeiter = $input['bearbeiter'] ?? ($existingItem['bearbeiter'] ?? ($user['kuerzel'] ?? null));

        $stmtChk->execute([
            ':order_id'  => $orderId,
            ':aufgabe'   => $aufgabe,
            ':erledigt'  => $erledigt,
            ':datum'     => $datum,
            ':bearbeiter'=> $bearbeiter,
        ]);
    }

    $orderParts = [];
    foreach ($orderPartsInput as $item) {
        if (!is_array($item)) {
            continue;
        }
        $artikel = trim((string)($item['artikel'] ?? ''));
        $bestelltAm = trim((string)($item['bestellt_am'] ?? ''));
        $bei = trim((string)($item['bei'] ?? ''));
        if ($artikel === '') {
            continue;
        }
        $orderParts[] = [
            'artikel' => $artikel,
            'bestellt_am' => $bestelltAm !== '' ? $bestelltAm : null,
            'bei' => $bei,
        ];
    }

    if (!_table_exists($pdo, 'order_parts')) {
    json_response(['success'=>false,'error'=>'db_migration_required','message'=>'DB-Update erforderlich: Tabelle "order_parts" fehlt. Bitte app/db_update_mysql.sql (MySQL) bzw. app/db_update.sql (MariaDB) einspielen.'], 500);
}

$pdo->prepare('DELETE FROM order_parts WHERE order_id = :id')->execute([':id' => $orderId]);
    if ($orderParts) {
        $stmtParts = $pdo->prepare('
            INSERT INTO order_parts (order_id, artikel, bestellt_am, bei)
            VALUES (:order_id, :artikel, :bestellt_am, :bei)
        ');
        foreach ($orderParts as $part) {
            $stmtParts->execute([
                ':order_id' => $orderId,
                ':artikel' => $part['artikel'],
                ':bestellt_am' => $part['bestellt_am'],
                ':bei' => $part['bei'],
            ]);
        }
    }

    $pdo->commit();

    json_response([
        'success' => true,
        'data'    => [
            'order_id' => $orderId,
            'index'    => $nextIndex,
            'message'  => 'Auftrag gespeichert.',
        ],
    ], $isNewOrder ? 201 : 200);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['success' => false, 'error' => 'db_error'], 500);
}
