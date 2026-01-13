<?php
// app/lib/process_status.php
// Compute UI process status arrays for overview/dashboard.
// Values: 0 = offen, 3 = erledigt (rot/gelb are currently not derived automatically)

function checklist_done(array $checklist, string $key): bool {
    if (!isset($checklist[$key])) return false;
    $entry = $checklist[$key];
    if (is_array($entry) && array_key_exists('done', $entry)) {
        return (bool)$entry['done'];
    }
    // fallback: some callers may pass flat bool/int
    return (bool)$entry;
}

function compute_order_prozess_status(array $orderRow, array $checklist = []): array {
    $kaufvertrag = (int)($orderRow['kaufvertrag'] ?? 0) === 1;
    $storniert = (int)($orderRow['kaufvertrag_storniert'] ?? 0) === 1;

    $has = function(string $k) use ($orderRow): bool {
        $v = $orderRow[$k] ?? null;
        return !empty($v);
    };

    $stage0 = ($kaufvertrag && !$storniert) ? 3 : 0; // Kaufvertrag
    $stage1 = (checklist_done($checklist, 'zahlungseingangFahrzeug') && checklist_done($checklist, 'zahlungseingangZulassung')) ? 3 : 0; // Zahlungseingang
    $stage2 = $has('uebergabe_bereit_vu_datum') ? 3 : 0; // Verkaufsunterstützung: Freigabe
    $stage3 = $has('uebergabe_bereit_fa_datum') ? 3 : 0; // Faktura: Freigabe
    $stage4 = $has('uebergabe_bereit_ta_datum') ? 3 : 0; // Technik: Freigabe
    $stage5 = $has('uebergabe_real') ? 3 : 0;           // Auslieferung: tatsächlich übergeben
    $stage6 = $has('ablage_erledigt_datum') ? 3 : 0;     // Abschluss: Ablage erledigt

    return [$stage0, $stage1, $stage2, $stage3, $stage4, $stage5, $stage6];
}

function compute_vehicle_prozess_status(array $vehicleRow, array $checklist = []): array {
    $has = function(string $k) use ($vehicleRow): bool {
        $v = $vehicleRow[$k] ?? null;
        return !empty($v);
    };

    $stage0 = checklist_done($checklist, 'fahrzeugEingekauft') ? 3 : 0; // bestellt/eingekauft
    $stage1 = checklist_done($checklist, 'fahrzeugAngeliefert') ? 3 : 0; // angeliefert
    $stage2 = checklist_done($checklist, 'werkstattauftragEroeffnet') ? 3 : 0; // werkstattauftrag
    $stage3 = checklist_done($checklist, 'reparaturAbgeschlossen') ? 3 : 0; // reparatur abgeschlossen
    $stage4 = $has('verkaufsbereit_datum') ? 3 : 0; // verkaufsbereit
    $stage5 = ((int)($vehicleRow['fahrzeug_bezahlt'] ?? 0) === 1) ? 3 : 0; // bezahlt

    return [$stage0, $stage1, $stage2, $stage3, $stage4, $stage5];
}
