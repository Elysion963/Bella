<?php
require_once __DIR__ . '/../app/lib/auth.php';
require_login();
$user = current_user();
$kuerzel = htmlspecialchars($user['kuerzel'] ?? '', ENT_QUOTES);
$verkauferName = htmlspecialchars($user['full_name'] ?? '', ENT_QUOTES);
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Fahrzeugverkauf Checkliste</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name='robots' content='noindex, nofollow' />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .card.shadow-lg { border-radius: 10px; border: 1px solid #dee2e6; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
    h1 { font-weight: 600; letter-spacing: 0.01em; color: #234055; }
    .status-circle {
      width: 55px;
      height: 55px;
      border-radius: 50%;
      background-color: #fff;
      border: 2px solid #ccc;
      box-shadow: inset 0 0 2px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.1);
      transition: background-color 0.3s ease;
      cursor: default;
    }
    footer {
      background-color: white;
      color: darkgray;
      padding: 8px;
      text-align: center;
      margin-top: 40px;
    }
    .ueberschrift-checkliste { font-weight: 300; font-size: 3.0rem; }
    .versteckt { display: none !important; margin: 0 !important; padding: 0 !important; min-height: 0 !important; }
    input.deaktiviert:disabled,
    textarea.deaktiviert:disabled,
    select.deaktiviert:disabled {
      background-color: #fafafa !important;
      color: #000000 !important;
      border: 1px solid #ddd !important;
      cursor: not-allowed;
    }
    .status-circle-container { width: 60px; text-align: center; }
    .status-circle-container small { display: block; word-wrap: break-word; overflow-wrap: break-word; white-space: normal; font-size: 0.56rem; font-weight: bold; }
    .trennlinie { width: 0; border-left: 4px dashed #555; height: 80px; align-self: flex-start; margin-top: 0; }
    table th { font-weight: normal; }
    .kaufvertrag-wrapper { border: 1px solid #ccc; border-radius: 6px; padding: 15px; margin-top: 15px; background-color: #f9f9f9; }
    .kaufvertrag-wrapper:hover { box-shadow: 0 0 8px rgba(0, 0, 0, 0.1); }
    .date-inline { border: none; background: transparent; font-size: 0.85rem; color: gray; padding: 0; margin-left: 4px; vertical-align: middle; }
    .date-inline::-webkit-calendar-picker-indicator { margin-left: -15px; padding: 0; cursor: pointer; opacity: 0.6; }
    .form-check-input { width: 20px; height: 20px; border: 2px solid #548094; border-radius: 4px; background-color: white; cursor: pointer; transition: all 0.2s ease-in-out; margin-top: 2px; }
    .form-check-input:checked { background-color: #548094; border-color: #548094; }
    .form-check-input:checked::after { content: ""; color: white; font-size: 14px; position: relative; left: 2px; top: -1px; }
    .form-label { margin-bottom: 0; vertical-align: middle; }
    .section-divider { border: 1.5px solid rgb(84, 128, 148); margin: 20px 0; opacity: 1; }
    .section-shell { background: #f1f3f5; border: 1px solid #dee2e6; border-radius: 8px; padding: 16px; margin-bottom: 22px; }
    .section-title { font-size: 1.25rem; font-weight: 700; color: #234055; }
  </style>
</head>
<body class="d-flex justify-content-center align-items-start min-vh-100 py-4">
<div class="container">
  <div class="card shadow-lg p-4 w-100">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap">
        <div class="d-flex flex-row gap-3 flex-wrap">
          <?php
          $statusLabels = ['Kaufvertrag','Zahlungs-eingang','Verkaufs-unterstützung','Faktura','Technische Abwicklung','Fahrzeug-auslieferung','Abschluss'];
          foreach ($statusLabels as $i => $label): ?>
            <?php if ($i === 1 || $i === 5): ?><div class="trennlinie"></div><?php endif; ?>
            <div class="status-circle-container">
              <div class="status-circle bg-light"></div>
              <small><?= htmlspecialchars($label) ?></small>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="d-flex flex-row gap-2 flex-wrap">
          <button type="button" class="btn btn-secondary" id="btnBack">Zurück</button>
          <button type="button" class="btn btn-primary" id="saveButton">Sichern und zur Übersicht</button>
        </div>
      </div>

      <h1 class="text-center mb-4 ueberschrift-checkliste">Fahrzeugverkauf Checkliste</h1>

        <form id="orderForm" class="row g-3">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES) ?>">
          <input type="hidden" name="id" id="orderId">
          <input type="hidden" name="nachtrag_gesendet_am" id="nachtragGesendetAm">
          <input type="hidden" name="nachtrag_senden" id="nachtragSenden">

          <div class="col-12">
            <label class="form-label"><b>Fahrzeugdaten</b></label><br>
          </div>
          <div class="col-md-4">
            <label class="form-label">Fahrgestellnr.</label>
            <select id="vin" name="vin" class="form-select" required>
              <option value="">Bitte wählen</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Modell</label>
            <input type="text" id="modell" name="modell" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">HU Gültigkeit</label>
            <input type="month" id="huDateAblauf" name="hu_dauer" class="form-control">
          </div>

          <div class="col-12">
            <label class="form-label"><b>Marke</b></label><br>
            <?php foreach(['BMW','MINI','ORA','WEY','MAXUS'] as $marke): ?>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="marke" value="<?= $marke ?>">
                <label class="form-check-label"><?= $marke ?></label>
              </div>
            <?php endforeach; ?>
            <div class="form-check form-check-inline">
              <label class="form-label">Sonstiges:</label>
              <input type="text" id="markeSonstiges" name="marke_sonst" class="form-control d-inline-block" style="width: 200px;">
            </div>
          </div>

          <div class="col-12">
            <label class="form-label"><b>Art</b></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gw_wagen" value="Gebrauchtwagen">
              <label class="form-check-label">Gebrauchtwagen</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gw_wagen" value="Neuwagen">
              <label class="form-check-label">Neuwagen</label>
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label">Antriebsart</label>
            <select id="antrieb" name="antrieb" class="form-select">
              <option value="">Bitte wählen</option>
              <option value="verbrenner">Verbrenner</option>
              <option value="hybrid">Hybrid</option>
              <option value="elektro">Elektrisch</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Standplatz</label>
            <input type="text" id="standort" name="standort" class="form-control">
          </div>

          <div class="col-12">
            <label class="form-label"><b>Durchzuführende Arbeiten</b></label>
          </div>
          <div class="col-md-4">
            <select id="generalActionSelect" class="form-select">
              <option value="" disabled selected>Wähle eine Arbeit</option>
              <option value="keine">Keine Arbeit</option>
              <option value="betanken">Fahrzeug betanken</option>
              <option value="komplettraeder">Kompletträder montieren</option>
              <option value="sommerMitgeben">Sommerräder mitgeben</option>
              <option value="sommerEinlagern">Sommerräder einlagern</option>
              <option value="winterMitgeben">Winterräder mitgeben</option>
              <option value="winterEinlagern">Winterräder einlagern</option>
              <option value="aufkleber">D+Z Aufkleber anbringen</option>
              <option value="beklebung">Fahrzeugbeklebung / Scheibentönung</option>
            </select>
          </div>
          <div class="col-md-8">
            <input type="text" id="generalActiontTextField" name="generelle_arbeiten" class="form-control" placeholder="Hier erscheint die gewählte Arbeit">
          </div>

          <div class="col-md-4">
            <label class="form-label">Wähle eine GW-Arbeit</label>
            <select id="GWactionSelect" class="form-select">
              <option value="" disabled selected>Wähle eine GW-Arbeit</option>
              <option value="keine">Keine Arbeiten</option>
              <option value="checkliste">Checkliste Auslieferung (Standard)</option>
              <option value="fahrzeugCheck">Fahrzeug-Check</option>
              <option value="hu">Haupt-/Abgasuntersuchung</option>
              <option value="oel">Motorölwechsel mit Ölfilter</option>
              <option value="bremsfluss">Bremsflüssigkeitswechsel/Jahreskontrolle</option>
              <option value="bremseV">Bremse vorne instand setzen</option>
              <option value="bremseH">Bremse hinten instand setzen</option>
              <option value="zusatz">Zusatzarbeiten zum 3. Ölwechsel</option>
            </select>
          </div>
          <div class="col-md-8">
            <label class="form-label">&nbsp;</label>
            <input type="text" id="GWtextField" name="gebraucht_arbeiten" class="form-control" placeholder="Hier erscheint die gewählte Arbeit">
          </div>

          <div class="col-md-4">
            <label class="form-label">Wähle eine Aufbereitung</label>
            <select id="aufbereitungAction" name="aufbereitung" class="form-select">
              <option value="" disabled selected>Wähle eine Aufbereitung</option>
              <option value="keineAufbereitung">Keine</option>
              <option value="gAufbereitung">Große Aufbereitung</option>
              <option value="kAufbereitung">Kleine Aufbereitung</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Sonstige Arbeiten / Karosserieschäden instand setzen / Bemerkungen</label>
            <textarea id="sonstArbeitenText" name="sonstige_arbeiten" class="form-control" rows="3" placeholder="Hier sonstige Arbeiten / Bemerkungen eintragen"></textarea>
          </div>

          <div class="col-12">
            <b>Bestellte Teile:</b>
            <table class="table table-bordered mt-2" id="teileTabelle">
              <thead>
                <tr>
                  <th>Artikel</th>
                  <th>bestellt am</th>
                  <th>bei</th>
                  <th style="width: 50px;" class="text-center">
                    <button type="button" class="btn btn-outline-success btn-sm" title="Teil hinzufügen" onclick="teileZeileHinzufuegen()">+</button>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><input type="text" class="form-control"></td>
                  <td><input type="date" class="form-control"></td>
                  <td><input type="text" class="form-control"></td>
                  <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm rounded-circle" onclick="entferneZeile(this)">×</button></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="col-12">
            <label class="form-label" style="margin-top: 15px;"><b>Kundendaten</b></label><br>
          </div>
          <div class="col-md-6">
            <label class="form-label">Kunde</label>
            <input type="text" id="kundenname" name="kundenname" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Kundentyp</label>
            <select id="kundenTyp" name="nutzung" class="form-select">
              <option value="">Bitte wählen</option>
              <option value="privat">Privat</option>
              <option value="gewerblich">Gewerblich</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Kundenstandort</label>
            <select id="kundenStandort" name="kunde_standort" class="form-select">
              <option value="">Bitte wählen</option>
              <option value="inland">Inland</option>
              <option value="euKunde">EU-Ausland</option>
              <option value="ausland">Ausland</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Geplante Auslieferung</label>
            <input type="date" id="dateAuslieferung" name="uebergabe_datum" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Erfolgte Auslieferung</label>
            <input type="date" id="dateAuslieferungReal" name="uebergabe_real" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Verkäufer</label>
            <input type="text" id="verkaufer" name="verkaufer" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
          </div>
          <div class="col-12">
            <label class="form-label"><b>Finanzierung / Leasing</b></label><br>
            <?php foreach(['BMWBank'=>'BMW-Bank','Santander'=>'Santander','gwm'=>'GWM-Finance','Alphabet'=>'Alphabet','Keine'=>'Keine'] as $val=>$label): ?>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="finanzierung" value="<?= $val ?>">
                <label class="form-check-label"><?= $label ?></label>
              </div>
            <?php endforeach; ?>
            <div class="form-check form-check-inline">
              <label class="form-label">Sonstiges:</label>
              <input type="text" id="sonstigeFinanzierung" name="finanzierung_sonst" class="form-control d-inline-block" style="width: 200px;">
            </div>
          </div>

          <div class="col-12">
            <label class="form-label"><b>Zahlungsart</b></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="zahlungsart" value="BezahlDe" id="BezahlDERadio">
              <label class="form-check-label">Bezahl.de</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="zahlungsart" value="Überweisung" id="Überweisung">
              <label class="form-check-label">Überweisung</label>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label"><b>Inzahlungnahme</b></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="inzahlungnahme_wahl" value="inzahlungnahme">
              <label class="form-check-label">Kundenfahrzeug zur Inzahlungnahme</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="inzahlungnahme_wahl" value="keine">
              <label class="form-check-label">Keine Inzahlungnahme</label>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label"><b>Zulassung</b></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="zulassung" value="kunde">
              <label class="form-check-label">durch Kunden</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="zulassung" value="DZ">
              <label class="form-check-label">durch D+Z</label>
            </div>
          </div>

          <hr class="section-divider">


    <div class="section-shell w-100">
      <div class="section-title">An Verkaufsleiter übermitteln</div>
      <hr class="section-divider">
      <div class="row g-3">
        <div class="col-12 d-flex flex-wrap gap-2">
          <button type="button" class="btn btn-success mb-2" id="uebermittelnButton">Speichern &amp; an Verkaufsleiter übermitteln</button>
          <button type="button" class="btn btn-warning mb-2" id="btnNachtrag">Nachtrag einreichen</button>
          <button type="button" class="btn btn-danger mb-2" id="btnDelete">Auftrag löschen</button>
        </div>
        <div class="col-12">
          <div id="nachtragContainer" class="mt-3 d-none">
            <label class="form-label">Nachtrag</label>
            <textarea class="form-control" id="nachtragText" name="nachtrag_text" rows="3" placeholder="Bitte tragen Sie hier Ihren Nachtrag ein..."></textarea>
            <div class="d-flex justify-content-end mt-2">
              <button type="button" class="btn btn-primary" id="btnNachtragSend">Nachtrag an Verkaufsleiter senden</button>
            </div>
          </div>
        </div>

          <div class="col-12">
            <div class="kaufvertrag-wrapper w-100">
              <div class="row g-3 align-items-center">
                <div class="col-md-4">
                  <label class="form-label mb-1"><b>Kaufvertrag</b></label>
                <div class="form-check">
                  <input type="checkbox" id="kaufvertrag" name="kaufvertrag" class="form-check-input">
                  <label class="form-check-label" for="kaufvertrag">Kaufvertrag genehmigt</label>
                </div>
                <div class="form-check">
                  <input type="checkbox" id="kaufvertrag_storniert" name="kaufvertrag_storniert" class="form-check-input">
                  <label class="form-check-label" for="kaufvertrag_storniert">Kaufvertrag storniert</label>
                </div>
              </div>
                <div class="col-md-4">
                  <label class="form-label mb-1">Datum</label>
                  <input type="date" id="kaufvertrag_datum" name="kaufvertrag_datum" class="form-control">
                </div>
                <div class="col-md-4">
                  <label class="form-label mb-1">Datei-Upload</label>
                  <input type="file" class="form-control" name="kaufvertrag_datei" accept="image/*,application/pdf">
                  <div class="form-text">Erlaubt: PNG, JPG, PDF, SVG</div>
                  <div id="kaufvertragDateiLink" class="form-text"></div>
                </div>
              </div>
            </div>
          </div>
      </div>
    </div>

    <div class="section-shell w-100">
      <div class="section-title">Verkaufsunterstützung</div>
      <hr class="section-divider">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Kaufvertragnummer</label>
          <input type="text" class="form-control" name="kv_nummer">
        </div>
        <div class="col-md-3">
          <label class="form-label">Audaris Kundennummer</label>
          <input type="text" class="form-control" name="audaris_nummer">
        </div>
        <div class="col-md-3">
          <label class="form-label">Formel1 Kundennummer</label>
          <input type="text" class="form-control" name="formel_kunde">
        </div>
        <div class="col-md-3">
          <label class="form-label">Formel1 Auftragsnummer</label>
          <input type="text" class="form-control" name="formel_auftrag">
        </div>

        <div class="col-12 mt-2"><b>Aufgaben vor Fahrzeugübergabe:</b></div>
        <?php
        $vorUebergabe = [
          'zlbImHaus' => 'Fahrzeugbrief (ZLB II) im Haus und eingescannt',
          'zulassungBeantragt' => 'Zulassung beantragt',
          'zulassungEingetroffen' => 'Zulassungsdokumente eingegangen',
          'zulassungVerschickt' => 'Zulassungsdokumente an Kunden versendet',
          'finanzierungBeantragt' => 'Finanzierung beantragt'
        ];
        foreach ($vorUebergabe as $id => $label): ?>
          <div class="col-12 d-flex align-items-center">
            <input type="checkbox" class="form-check-input me-2" id="<?= $id ?>" name="<?= $id ?>">
            <label class="form-label me-2" for="<?= $id ?>"><?= $label ?></label>
            <input type="date" class="form-control" style="width:200px;" name="<?= $id ?>_datum">
          </div>
        <?php endforeach; ?>

        <div class="col-12 mt-3">
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="button" class="btn btn-danger" id="auslieferungButtonVU">
              <span id="auslieferungTextVU">Nicht auslieferbereit</span>
            </button>
            <input type="date" class="form-control" style="width:200px;" id="uebergabeBereitVKDate" name="uebergabe_bereit_vu_datum">
          </div>
        </div>

        <div class="col-12 mt-2"><b>Aufgaben nach Fahrzeugübergabe:</b></div>
        <?php
        $nachUebergabe = [
          'gelangenheitErhalten' => 'Gelangensbestätigung erhalten',
          'herstelllerMeldung' => 'Auslieferungsmeldung an Hersteller',
          'praemien' => 'Prämien einreichen',
          'vermittlung' => 'Vermittlungsprovision abgewickelt',
          'finanzierungVerschickt' => 'Finanzierung eingereicht'
        ];
        foreach ($nachUebergabe as $id => $label): ?>
          <div class="col-12 d-flex align-items-center">
            <input type="checkbox" class="form-check-input me-2" id="<?= $id ?>" name="<?= $id ?>">
            <label class="form-label me-2" for="<?= $id ?>"><?= $label ?></label>
            <input type="date" class="form-control" style="width:200px;" name="<?= $id ?>_datum">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-shell w-100">
      <div class="section-title">Faktura 2</div>
      <hr class="section-divider">
      <div class="row g-3">
        <div class="col-12"><b>Aufgaben vor Fahrzeugübergabe:</b></div>
        <?php
        $fakturaVor = [
          'bezahlDEGesendet' => 'Bezahl.de gesendet',
          'kundenrechnungFahrzeug' => 'Fahrzeugrechnung gestellt',
          'kundenrechnungZulassung' => 'Zulassungsrechnung gestellt',
          'zahlungseingangFahrzeug' => 'Zahlungseingang Fahrzeug erhalten',
          'zahlungseingangZulassung' => 'Zahlungseingang Zulassung erhalten'
        ];
        foreach ($fakturaVor as $id => $label): ?>
          <div class="col-12 d-flex align-items-center">
            <input type="checkbox" class="form-check-input me-2" id="<?= $id ?>" name="<?= $id ?>">
            <label class="form-label me-2" for="<?= $id ?>"><?= $label ?></label>
            <input type="date" class="form-control" style="width:200px;" name="<?= $id ?>_datum">
          </div>
        <?php endforeach; ?>

        <div class="col-12 mt-3">
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="button" class="btn btn-danger" id="auslieferungButtonFA">
              <span id="auslieferungTextFA">Nicht auslieferbereit</span>
            </button>
            <input type="date" class="form-control" style="width:200px;" id="uebergabeBereitFADate" name="uebergabe_bereit_fa_datum">
          </div>
        </div>

        <div class="col-12"><b>Aufgaben nach Fahrzeugübergabe:</b></div>
        <?php
        $fakturaNach = [
          'inzahlungnahme' => 'Inzahlungnahme verbuchen',
          'mwstRueckerstattung' => 'MwSt. Rückerstattung',
          'finanzierungszahlung' => 'Finanzierungszahlung erhalten',
          'internenAuftragGeschlossen' => 'Interne Faktura abgeschlossen'
        ];
        foreach ($fakturaNach as $id => $label): ?>
          <div class="col-12 d-flex align-items-center">
            <input type="checkbox" class="form-check-input me-2" id="<?= $id ?>" name="<?= $id ?>">
            <label class="form-label me-2" for="<?= $id ?>"><?= $label ?></label>
            <input type="date" class="form-control" style="width:200px;" name="<?= $id ?>_datum">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-shell w-100">
      <div class="section-title">Technische Abwicklung</div>
      <hr class="section-divider">
      <div class="row g-3">
        <div class="col-12"><b>Aufgaben vor Fahrzeugübergabe:</b></div>
        <?php
        $techVor = [
          'technischeAktion' => 'Fahrzeug auf technische Aktion geprüft',
          'huGeplant' => 'HU/AU terminiert auf den:',
          'werkstattauftrag' => 'Nacharbeiten in Werkstatt durchgeführt',
          'connectedDrive' => 'ConnectedDrive geändert'
        ];
        foreach ($techVor as $id => $label): ?>
          <div class="col-12 d-flex align-items-center">
            <input type="checkbox" class="form-check-input me-2" id="<?= $id ?>" name="<?= $id ?>">
            <label class="form-label me-2" for="<?= $id ?>"><?= $label ?></label>
            <input type="date" class="form-control" style="width:200px;" name="<?= $id ?>_datum">
          </div>
        <?php endforeach; ?>
        <div class="col-12 mt-3">
          <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
            <button type="button" class="btn btn-danger" id="auslieferungButtonTA">
              <span id="auslieferungTextTA">Keine Freigabe zur Fahrzeugübergabe</span>
            </button>
            <input type="date" class="form-control" style="width:200px;" id="uebergabeBereitTADate" name="uebergabe_bereit_ta_datum">
          </div>
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <button type="button" class="btn btn-danger" id="ablageButton">
              <span id="ablageText">Ablage nicht erledigt</span>
            </button>
            <input type="date" class="form-control" style="width:200px;" id="ablageErledigtDate" name="ablage_erledigt_datum">
          </div>
        </div>
      </div>
    </div>

    <div class="section-shell w-100">
      <div class="row g-3 align-items-center">
        <div class="col-12 d-flex justify-content-end mt-2">
          <button type="submit" class="btn btn-primary" id="btnSubmit">Speichern</button>
        </div>
        <div class="col-12">
          <div id="formInfo" class="small text-muted mt-2"></div>
        </div>
      </div>
    </div>

      </form>
    </div>
  </div>
  <footer>
    <p>© 2025 Drexl + Ziegler GmbH &amp; Co. KG</p>
  </footer>
</div>

<script>
function addActionText(selectId, textId) {
  const select = document.getElementById(selectId);
  const text = document.getElementById(textId);
  if (!select || !text) return;
  select.addEventListener('change', () => {
    const value = select.options[select.selectedIndex]?.text || '';
    text.value = text.value ? `${text.value}, ${value}` : value;
  });
}

function toggleReadyButton(buttonId, readyText, notReadyText, dateFieldId) {
  const btn = document.getElementById(buttonId);
  if (!btn) return;
  const span = btn.querySelector('span');
  const dateField = dateFieldId ? document.getElementById(dateFieldId) : null;
  const isReady = btn.classList.contains('btn-success');
  if (isReady) {
    btn.classList.remove('btn-success');
    btn.classList.add('btn-danger');
    if (span) span.textContent = notReadyText;
    if (dateField) dateField.value = '';
  } else {
    btn.classList.remove('btn-danger');
    btn.classList.add('btn-success');
    if (span) span.textContent = readyText;
    if (dateField && !dateField.value) {
      dateField.value = new Date().toISOString().slice(0, 10);
    }
  }
}

function setReadyButtonFromDate(buttonId, readyText, notReadyText, dateValue) {
  const btn = document.getElementById(buttonId);
  if (!btn) return;
  const span = btn.querySelector('span');
  if (dateValue) {
    btn.classList.remove('btn-danger');
    btn.classList.add('btn-success');
    if (span) span.textContent = readyText;
  } else {
    btn.classList.remove('btn-success');
    btn.classList.add('btn-danger');
    if (span) span.textContent = notReadyText;
  }
}

function buildTeileRow(values = {}) {
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td><input type="text" class="form-control"></td>
    <td><input type="date" class="form-control"></td>
    <td><input type="text" class="form-control"></td>
    <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm" onclick="entferneZeile(this)">×</button></td>`;
  const inputs = tr.querySelectorAll('input');
  if (inputs[0]) inputs[0].value = values.artikel || '';
  if (inputs[1]) inputs[1].value = values.bestellt_am || '';
  if (inputs[2]) inputs[2].value = values.bei || '';
  return tr;
}

function teileZeileHinzufuegen(values = {}) {
  const tbody = document.querySelector('#teileTabelle tbody');
  tbody.appendChild(buildTeileRow(values));
}
function entferneZeile(btn) {
  const row = btn.closest('tr');
  if (row) row.remove();
}

function collectOrderParts() {
  const rows = Array.from(document.querySelectorAll('#teileTabelle tbody tr'));
  return rows.map((row) => {
    const inputs = row.querySelectorAll('input');
    return {
      artikel: inputs[0]?.value.trim() || '',
      bestellt_am: inputs[1]?.value || '',
      bei: inputs[2]?.value.trim() || ''
    };
  }).filter((part) => part.artikel);
}

function renderOrderParts(parts = []) {
  const tbody = document.querySelector('#teileTabelle tbody');
  tbody.innerHTML = '';
  if (!Array.isArray(parts) || parts.length === 0) {
    tbody.appendChild(buildTeileRow());
    return;
  }
  parts.forEach((part) => tbody.appendChild(buildTeileRow(part)));
}

const checklistKeys = [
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

const checklistAlias = {
  zlbImHaus: ['fahrzeugbrief'],
  finanzierungBeantragt: ['finBeantragt'],
  finanzierungVerschickt: ['finEingereicht'],
  gelangenheitErhalten: ['gelang'],
  herstelllerMeldung: ['hersteller'],
  bezahlDEGesendet: ['bezahlDe'],
  kundenrechnungFahrzeug: ['fahrzeugrechnung'],
  kundenrechnungZulassung: ['zulassungRechnung'],
  zahlungseingangFahrzeug: ['zahlungFzg'],
  zahlungseingangZulassung: ['zahlungZulassung'],
  mwstRueckerstattung: ['mwst'],
  finanzierungszahlung: ['finZahlung'],
  internenAuftragGeschlossen: ['interneFaktura'],
  technischeAktion: ['ta'],
  huGeplant: ['hu'],
  werkstattauftrag: ['werkstatt'],
  connectedDrive: ['cd'],
};

function resolveChecklistValue(key, checklist) {
  if (checklist[key]) return checklist[key];
  const alts = checklistAlias[key] || [];
  for (const alt of alts) {
    if (checklist[alt]) return checklist[alt];
  }
  return null;
}

function applyOrderChecklist(checklist) {
  if (!checklist) return;
  checklistKeys.forEach((key) => {
    const cb = key === 'kaufvertragGenehmigt'
      ? document.getElementById('kaufvertrag')
      : document.querySelector(`input[name="${key}"]`);
    const dt = key === 'kaufvertragGenehmigt'
      ? document.getElementById('kaufvertrag_datum')
      : document.querySelector(`input[name="${key}_datum"]`);
    const value = resolveChecklistValue(key, checklist);
    if (cb && value) cb.checked = !!value.done;
    if (dt && value && value.datum) dt.value = value.datum;
  });
}

addActionText('generalActionSelect','generalActiontTextField');
addActionText('GWactionSelect','GWtextField');

function setFormInfo(msg, isError=false){
  const el=document.getElementById('formInfo');
  if(!el) return;
  el.textContent = msg;
  el.classList.remove('text-muted','text-success','text-danger');
  el.classList.add(isError ? 'text-danger' : 'text-muted');
}


function setzeStatusUebersicht(statusArr){
  try{
    if(!Array.isArray(statusArr)) return;
    const colors = {0:'#ffffff', 1:'#ff4d4f', 2:'#faad14', 3:'#52c41a'};
    const circles = document.querySelectorAll('.status-circle-container .status-circle');
    circles.forEach((c, idx) => {
      const v = statusArr[idx] ?? 0;
      c.style.backgroundColor = colors[v] || '#ffffff';
    });
  }catch(e){ console.error(e); }
}



async function ladeVinListe() {
  try {
    const res = await fetch('/app/api/vehicles_list.php', {credentials:'include'});
    if (!res.ok) {
      const txt = await res.text().catch(()=> '');
      setFormInfo('Fehler beim Laden der VIN-Liste (vehicles_list). Prüfe DB-Update & API: ' + (txt ? txt.slice(0,200) : 'HTTP '+res.status), true);
      return;
    }
    const payload = await res.json();
    if (payload && payload.success === false) {
      setFormInfo(payload.message || payload.error || 'VIN-Liste konnte nicht geladen werden.', true);
      return;
    }
    const data = Array.isArray(payload) ? payload : (payload?.data ?? []);
    const select = document.getElementById('vin');
    data.forEach(v => {
      const opt = document.createElement('option');
      opt.value = v.fahrgestellnummer;
      opt.textContent = v.fahrgestellnummer;
      select.appendChild(opt);
    });
  } catch(e) {
    console.warn('VIN-Liste konnte nicht geladen werden', e);
  }
}

async function ladeAuftrag() {
  const params = new URLSearchParams(window.location.search);
  const id = params.get('id');
  if (!id) return;
  try {
    const res = await fetch('/app/api/order_get.php?id=' + encodeURIComponent(id), {credentials:'include'});
    if (!res.ok) {
      const txt = await res.text().catch(()=> '');
      setFormInfo('Fehler beim Laden des Auftrags (order_get). Prüfe DB-Update & API: ' + (txt ? txt.slice(0,200) : 'HTTP '+res.status), true);
      return;
    }
    const payload = await res.json();
    const data = payload.data || payload || {};
    const order = data.order || {};
    setzeStatusUebersicht(order.prozessStatus || order.prozess_status || []);
    document.getElementById('orderId').value = order.id || '';
    const vinSelect = document.getElementById('vin');
    if (order.vin && !vinSelect.querySelector(`option[value="${order.vin}"]`)) {
      const opt = document.createElement('option');
      opt.value = order.vin;
      opt.textContent = order.vin;
      vinSelect.appendChild(opt);
    }
    vinSelect.value = order.vin || '';
    document.getElementById('modell').value = order.modell || '';
    document.getElementById('huDateAblauf').value = order.hu_dauer || '';
    document.getElementById('standort').value = order.standort || '';
    document.getElementById('dateAuslieferung').value = order.uebergabe_datum || '';
    document.getElementById('dateAuslieferungReal').value = order.uebergabe_real || '';
    document.getElementById('kundenname').value = order.kundenname || '';
    document.getElementById('kundenTyp').value = order.nutzung || '';
    document.getElementById('kundenStandort').value = order.kunde_standort || '';
    document.getElementById('verkaufer').value = order.verkaufer || '';
    document.getElementById('antrieb').value = order.antrieb || '';
    document.getElementById('aufbereitungAction').value = order.aufbereitung || '';
    if (order.marke) {
      const radio = document.querySelector(`input[name="marke"][value="${order.marke}"]`);
      if (radio) radio.checked = true; else document.getElementById('markeSonstiges').value = order.marke;
    }
    if (order.gw_wagen) {
      const radio = document.querySelector(`input[name="gw_wagen"][value="${order.gw_wagen}"]`);
      if (radio) radio.checked = true;
    }
    if (order.finanzierung) {
      const finRadio = document.querySelector(`input[name="finanzierung"][value="${order.finanzierung}"]`);
      if (finRadio) finRadio.checked = true; else document.getElementById('sonstigeFinanzierung').value = order.finanzierung;
    }
    if (order.zahlungsart) {
      const zahlRadio = document.querySelector(`input[name="zahlungsart"][value="${order.zahlungsart}"]`);
      if (zahlRadio) zahlRadio.checked = true;
    }
    if (order.zulassung) {
      const zulRadio = document.querySelector(`input[name="zulassung"][value="${order.zulassung}"]`);
      if (zulRadio) zulRadio.checked = true;
    }
    if (order.inzahlungnahme_wahl) {
      const inzRadio = document.querySelector(`input[name="inzahlungnahme_wahl"][value="${order.inzahlungnahme_wahl}"]`);
      if (inzRadio) inzRadio.checked = true;
    }
    document.getElementById('generalActiontTextField').value = order.generelle_arbeiten || '';
    document.getElementById('GWtextField').value = order.gebraucht_arbeiten || '';
    document.getElementById('sonstArbeitenText').value = order.sonstige_arbeiten || '';
    document.getElementById('kaufvertrag').checked = order.kaufvertrag == 1;
    document.getElementById('kaufvertrag_storniert').checked = order.kaufvertrag_storniert === true;
    document.getElementById('kaufvertrag_datum').value = order.kaufvertrag_datum || '';
    const kvNummer = document.querySelector('input[name="kv_nummer"]');
    if (kvNummer) kvNummer.value = order.kv_nummer || '';
    const audarisNummer = document.querySelector('input[name="audaris_nummer"]');
    if (audarisNummer) audarisNummer.value = order.audaris_nummer || '';
    const formelKunde = document.querySelector('input[name="formel_kunde"]');
    if (formelKunde) formelKunde.value = order.formel_kunde || '';
    const formelAuftrag = document.querySelector('input[name="formel_auftrag"]');
    if (formelAuftrag) formelAuftrag.value = order.formel_auftrag || '';
    const nachtragText = document.getElementById('nachtragText');
    if (nachtragText) nachtragText.value = order.nachtrag_text || '';
    const vuDate = document.getElementById('uebergabeBereitVKDate');
    if (vuDate) vuDate.value = order.uebergabe_bereit_vu_datum || '';
    const faDate = document.getElementById('uebergabeBereitFADate');
    if (faDate) faDate.value = order.uebergabe_bereit_fa_datum || '';
    const taDate = document.getElementById('uebergabeBereitTADate');
    if (taDate) taDate.value = order.uebergabe_bereit_ta_datum || '';
    const ablageDate = document.getElementById('ablageErledigtDate');
    if (ablageDate) ablageDate.value = order.ablage_erledigt_datum || '';
    setReadyButtonFromDate('auslieferungButtonVU', 'Freigabe zur Fahrzeugübergabe', 'Nicht auslieferbereit', order.uebergabe_bereit_vu_datum);
    setReadyButtonFromDate('auslieferungButtonFA', 'Freigabe zur Fahrzeugübergabe', 'Nicht auslieferbereit', order.uebergabe_bereit_fa_datum);
    setReadyButtonFromDate('auslieferungButtonTA', 'Freigabe zur Fahrzeugübergabe', 'Keine Freigabe zur Fahrzeugübergabe', order.uebergabe_bereit_ta_datum);
    setReadyButtonFromDate('ablageButton', 'Ablage erledigt', 'Ablage nicht erledigt', order.ablage_erledigt_datum);
    const kaufvertragDatei = document.getElementById('kaufvertragDateiLink');
    if (kaufvertragDatei) {
      kaufvertragDatei.innerHTML = order.kaufvertrag_datei
        ? `<a href="${order.kaufvertrag_datei}" target="_blank" rel="noopener">Aktuelle Datei anzeigen</a>`
        : '';
    }
    applyOrderChecklist(data.checklist || {});
    renderOrderParts(data.parts || []);
  } catch(e) {
    console.warn('Auftrag konnte nicht geladen werden', e);
  }
}

document.getElementById('saveButton').addEventListener('click', () => document.getElementById('orderForm').requestSubmit());
document.getElementById('btnBack').addEventListener('click', () => window.location.href = '/uebersicht.php');
document.getElementById('uebermittelnButton').addEventListener('click', () => document.getElementById('orderForm').requestSubmit());
document.getElementById('btnNachtrag').addEventListener('click', () => document.getElementById('nachtragContainer').classList.toggle('d-none'));
document.getElementById('btnNachtragSend').addEventListener('click', () => {
  const text = document.getElementById('nachtragText').value.trim();
  if (!text) {
    alert('Bitte Nachtrag eintragen.');
    return;
  }
  const now = new Date();
  const formatted = new Date(now.getTime() - now.getTimezoneOffset() * 60000)
    .toISOString()
    .slice(0, 19)
    .replace('T', ' ');
  document.getElementById('nachtragGesendetAm').value = formatted;
  document.getElementById('nachtragSenden').value = '1';
  document.getElementById('orderForm').requestSubmit();
});
document.getElementById('btnDelete').addEventListener('click', async () => {
  const orderId = document.getElementById('orderId').value;
  if (!orderId) return;
  if (!confirm('Auftrag löschen?')) return;
  const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';
  try {
    const res = await fetch('/app/api/order_delete.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: new URLSearchParams({id: orderId, csrf_token: csrfToken}).toString(),
      credentials: 'include'
    });
    const data = await res.json();
    if (data.success) {
      window.location.href = '/uebersicht.php';
    } else {
      alert('Löschen fehlgeschlagen.');
    }
  } catch (err) {
    console.error(err);
    alert('Löschen fehlgeschlagen.');
  }
});

document.getElementById('auslieferungButtonVU').addEventListener('click', () => toggleReadyButton('auslieferungButtonVU','Freigabe zur Fahrzeugübergabe','Nicht auslieferbereit','uebergabeBereitVKDate'));
document.getElementById('auslieferungButtonFA').addEventListener('click', () => toggleReadyButton('auslieferungButtonFA','Freigabe zur Fahrzeugübergabe','Nicht auslieferbereit','uebergabeBereitFADate'));
document.getElementById('auslieferungButtonTA').addEventListener('click', () => toggleReadyButton('auslieferungButtonTA','Freigabe zur Fahrzeugübergabe','Keine Freigabe zur Fahrzeugübergabe','uebergabeBereitTADate'));
document.getElementById('ablageButton').addEventListener('click', () => toggleReadyButton('ablageButton','Ablage erledigt','Ablage nicht erledigt','ablageErledigtDate'));

document.getElementById('orderForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const info = document.getElementById('formInfo');
  info.textContent = 'Speichere...';
  const formData = new FormData(e.target);
  formData.set('order_parts_json', JSON.stringify(collectOrderParts()));
  const existingId = document.getElementById('orderId').value;
  const isNachtragSend = formData.get('nachtrag_senden') === '1';
  if (!formData.get('marke') && formData.get('marke_sonst')) {
    formData.set('marke', formData.get('marke_sonst'));
  }
  if (!formData.get('finanzierung') && formData.get('finanzierung_sonst')) {
    formData.set('finanzierung', formData.get('finanzierung_sonst'));
  }
  if (existingId) formData.set('id', existingId);

  checklistKeys.forEach((key) => {
    if (key === 'kaufvertragGenehmigt') {
      const checked = document.getElementById('kaufvertrag')?.checked;
      const datum = document.getElementById('kaufvertrag_datum')?.value;
      formData.set(`checklist[${key}][done]`, checked ? '1' : '0');
      if (datum) formData.set(`checklist[${key}][datum]`, datum);
      if (!formData.get(`checklist[${key}][bearbeiter]`)) {
        formData.set(`checklist[${key}][bearbeiter]`, '<?= htmlspecialchars($kuerzel, ENT_QUOTES) ?>');
      }
      return;
    }

    const cb = document.querySelector(`input[name="${key}"]`);
    const dt = document.querySelector(`input[name="${key}_datum"]`);
    const doneVal = cb ? (cb.checked ? '1' : '0') : '0';
    formData.set(`checklist[${key}][done]`, doneVal);
    if (dt && dt.value) {
      formData.set(`checklist[${key}][datum]`, dt.value);
    }
    if (!formData.get(`checklist[${key}][bearbeiter]`)) {
      formData.set(`checklist[${key}][bearbeiter]`, '<?= htmlspecialchars($kuerzel, ENT_QUOTES) ?>');
    }
  });
  try {
    const res = await fetch('/app/api/order_save.php', { method:'POST', body: formData, credentials:'include' });
    const data = await res.json();
    if (!data.success) throw new Error(data?.data?.errors ? data.data.errors.join(' | ') : 'Fehler beim Speichern');
    info.classList.remove('text-danger');
    info.classList.add('text-success');
    if (isNachtragSend) {
      info.textContent = 'Nachtrag gespeichert.';
      document.getElementById('nachtragSenden').value = '';
    } else {
      info.textContent = 'Auftrag gespeichert. Weiterleitung zur Übersicht...';
      setTimeout(() => window.location.href = '/uebersicht.php', 800);
    }
  } catch(err) {
    info.classList.remove('text-muted');
    info.classList.add('text-danger');
    info.textContent = err.message || 'Unerwarteter Fehler beim Speichern.';
  }
});

ladeVinListe();
ladeAuftrag();
</script>
</body>
</html>
