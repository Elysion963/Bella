<?php
require_once __DIR__ . '/../app/lib/auth.php';
require_login();
$user = current_user();
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Drexl + Ziegler Interaktives Formular</title>
  <meta name='robots' content='noindex, nofollow' />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .page-card { max-width: 1280px; margin: 0 auto; border: 1px solid #e6ecef; }
    .section-divider { border: 1.5px solid rgb(84, 128, 148); margin: 12px 0 18px; }
    .status-circle {
      width: 55px;
      height: 55px;
      border-radius: 50%;
      background-color: white;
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


  .ueberschrift-checkliste {
    font-weight: 300;
    font-size: 3.0rem;
  }


  .versteckt {
    display: none !important;
    margin: 0 !important;
    padding: 0 !important;
    min-height: 0 !important;
  }
 

  .status-circle-container {
    width: 60px; /* feste Breite für gleichmäßigen Abstand */
    text-align: center;
  }

  
  .status-circle-container small {
    display: block;
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: normal;
    font-size: 0.6rem;
    font-weight: bold;
  }



.trennlinie {
  width: 0;
  border-left: 4px dashed #555;
  height: 80px; /* oder mehr, je nach gewünschter Länge */
  align-self: flex-start; /* statt center */
  margin-top: 0; /* optional */
}


table th {
  font-weight: normal;
}


.kaufvertrag-wrapper {
  border: 1px solid #ccc;
  border-radius: 6px;
  padding: 15px;
  margin-top: 15px;
  background-color: #f9f9f9; /* optional für leichte Hintergrundfarbe */
}


.kaufvertrag-wrapper:hover {
  box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
}


  </style>
</head>

<body class="d-flex justify-content-center align-items-start min-vh-100 py-4">
  <div class="container">
    <div class="card shadow-lg p-4 page-card">
      <div class="card-body">

        <!-- Buttons und Kreise zuerst -->
        <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap">

          <!-- Kreise links -->
          <div class="d-flex flex-row gap-3 flex-wrap">
            <div class="status-circle-container">
              <div id="kreis1" class="status-circle"></div>
              <small>Fahrzeug gekauft</small>
            </div>

            <div class="trennlinie"></div>

            <div class="status-circle-container">
              <div id="kreis2" class="status-circle"></div>
              <small>Einkaufs-rechnung</small>
            </div>
            <div class="status-circle-container">
              <div id="kreis3" class="status-circle"></div>
              <small>Anlieferung</small>
            </div>
            <div class="status-circle-container">
              <div id="kreis4" class="status-circle"></div>
              <small>Instand-setzung</small>
            </div>
            <div class="status-circle-container">
              <div id="kreis5" class="status-circle"></div>
              <small>Verkaufs-bereit</small>
            </div>

            <div class="trennlinie"></div>

            <div class="status-circle-container">
              <div id="kreis6" class="status-circle"></div>
              <small>Bestand</small>
            </div>
          </div>

          <!-- Buttons rechts -->
          <div class="d-flex flex-row gap-2">
            <a href="/uebersicht.php" id="zurück" class="btn btn-secondary">Zurück</a>
            <button type="submit" form="vehicleForm" id="saveButton" class="btn btn-primary">Sichern und zur Übersicht</button>
          </div>

        </div>

        <!-- Formular -->
        <form id="vehicleForm" class="row g-3">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES) ?>">
          <input type="hidden" name="vehicle_id" id="vehicleId" value="">
        





          <!-------------------------------------------------------------------------------------
          ------------------------------------ Fahrzeugdaten ------------------------------------
          -------------------------------------------------------------------------------------->


          <!-- Fahrgestellnummer & Modell -->
          <div class="col-md-12">
            <label class="form-label"><b>Fahrzeugdaten</b></label><br>
          </div>

          <div class="col-md-6">
          <label id="vinLabel" for="vin" class="form-label">
            Fahrgestellnr.
            <span id="vinWarning" style="color: red; margin-left: 10px;"></span>
          </label>
          <input type="text" id="vin" name="vin" class="form-control">
        </div>

          <div class="col-md-3">
            <label id = "modelLabel" for="modell" class="form-label">Modell</label>
            <input type="text" id="modell" name="modell" class="form-control">
          </div>

          <div class="col-md-3">
            <label for="antrieb" class="form-label">Antriebsart</label>
            <select id="antrieb" name="antrieb" class="form-select">
              <option value="">Bitte wählen</option>
              <option value="verbrenner">Verbrenner</option>
              <option value="hybrid">Hybrid</option>
              <option value="elektro">Elektrisch</option>
            </select>
          </div>


          <div class="col-md-3">
            <label for="ankaufArt" class="form-label">Ankaufquelle</label>
            <select id="ankaufArt" name="ankunft_art" class="form-select">
              <option value="">Bitte wählen</option>
              <option value="choice">Choice</option>
              <option value="wk">W&amp;K</option>
              <option value="avis">AVIS</option>
              <option value="inzahlungnahme">Inzahlungnahme</option>
              <option value="gwAnkauf">Gebrauchtwagen Ankauf</option>
              <option value="leasingruecklaeufer">Leasingrückläufer</option>
            </select>
          </div>


          <div class="col-md-3">
            <label class="form-label">Fahrzeugherkunft</label>
            <select id="herkunft" name="herkunft" class="form-select">
              <option value="">Bitte wählen</option>
              <option value="Inland">Inland</option>
              <option value="EU-Ausland">EU-Ausland</option>
              <option value="Ausland">Ausland</option>
            </select>
          </div>


          <!-- Einkaufdatum -->
          <div class="col-md-3">
            <label for="einkaufdatum" class="form-label">Einkaufdatum</label>
            <input type="date" id="einkaufdatum" name="einkaufdatum" class="form-control">
          </div>


          <!-- Einkäufer des Fahrzeugs -->
          <div class="col-md-3">
            <label id = "einkaeuferLabel" for="einkaeufer" class="form-label">Einkäufer</label>
            <input type="text" id="einkaeufer" name="einkaeufer" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>">
          </div>




          <div class="col-md-6">
            
          </div>


          <!-- HU Gültigkeit -->
          <div class="col-md-3">
            <label id="huLabel" for="hu_dauer" class="form-label">HU Gültigkeit</label>
            <input type="month" id="hu_dauer" name="hu_dauer" class="form-control">
          </div>

          <!-- Standplatz des Fahrzeugs -->
          <div class="col-md-3">
            <label id = "standortLabel" for="standort" class="form-label">Standplatz</label>
            <input type="text" id="standort" name="standort" class="form-control">
          </div>

          <!-- Marke -->
          <div class="col-md-12">
            <label class="form-label"><b>Marke</b></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="marke" value="BMW" id="marke_bmw">
              <label class="form-check-label" for="marke_bmw">BMW</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="marke" value="MINI" id="marke_mini">
              <label class="form-check-label" for="marke_mini">MINI</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="marke" value="ORA" id="marke_ora">
              <label class="form-check-label" for="marke_ora">ORA</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="marke" value="WEY" id="marke_wey">
              <label class="form-check-label" for="marke_wey">Wey</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="marke" value="MAXUS" id="marke_maxus">
              <label class="form-check-label" for="marke_maxus">Maxus</label>
            </div>
            <div class="form-check form-check-inline">
              <label class="form-label">Sonstiges:</label>
              <input type="text" name="marke_custom" class="form-control d-inline-block" style="width: 200px;">
            </div>
          </div>

          <!-- Fahrzeugart -->
          <div class="col-md-12">
            <label class="form-label"><b>Art</b></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gw_wagen" value="Gebrauchtwagen" id="GW">
              <label class="form-check-label" for="GW">Gebrauchtwagen</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gw_wagen" value="Neuwagen" id="NW">
              <label class="form-check-label" for="NW">Neuwagen</label>
            </div>
          </div>


          <!-- Gutachten -->
          <div class="col-md-12">
            <label class="form-label"><b>Gutachten</b></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gutachten" value="gutachtenDa" id="GA">
              <label class="form-check-label" for="GA">Gutachten vorhanden</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gutachten" value="gutachtenNichtDa" id="keinGA">
              <label class="form-check-label" for="keinGA">Kein Gutachten vorhanden</label>
            </div>
          </div>


          <!-- Durchzuführende Arbeiten -->
          <div class="col-md-12">
            <label id = "arbeitenHeader" class="form-label"><b>Durchzuführende Arbeiten</b></label>
          </div>

          <div class="col-md-4">
            <select id="generalActionSelect" class="form-select">
              <option value="" disabled selected>Wähle eine Arbeit</option>
              <option value="Keine Arbeit">Keine Arbeit</option>
              <option value="Instandsetzen gemäß Gutachten">Instandsetzen gemäß Gutachten</option>
              <option value="Arbeit 2">Arbeit 2</option>
              <option value="Arbeit 3">Arbeit 3</option>
              <option value="Arbeit 4">Arbeit 4</option>
            </select>
          </div>
          <div class="col-md-8">
            <input type="text" id="generalActiontTextField" name="generelle_arbeiten" class="form-control" placeholder="Hier erscheint die gewählte Arbeit">
          </div>


          <!-- Sonstige Arbeiten -->
          <div class="col-md-12">
            <label for="sonstArbeitenText" class="form-label">Sonstige Arbeiten / Karosserieschäden instand setzen / Bemerkungen</label>
            <textarea id="sonstArbeitenText" name="sonstige_arbeiten" class="form-control" rows="3" placeholder="Hier sonstige Arbeiten / Bemerkungen eintragen"></textarea>
          </div>






          <!-- An Verkaufsleiter übermitteln -->
        <div id = "fahrzeugAnlegenButtonContainer" class="col-md-12 mt-3">
          <label class="form-label"><b>Fahrzeug neu anlegen</b></label>
          <button type="submit" id="uebermittelnButton" class="btn btn-success d-flex align-items-center gap-2 px-4 py-2">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" class="bi bi-send" viewBox="0 0 16 16">
                <path d="M15.854.146a.5.5 0 0 1 .11.54l-6 14a.5.5 0 0 1-.948-.032L7.5 10.5 1.346 8.984a.5.5 0 0 1-.032-.948l14-6a.5.5 0 0 1 .54.11ZM6.634 9.366l1.5 3.768L13.79 2.21 6.634 9.366ZM6.5 8.5 2.232 7.5l3.768 1.5L6.5 8.5Z"/>
              </svg>
              <span>Speichern &amp; das Fahrzeug anlegen</span>
            </button>
        </div>


        <hr class="section-divider">


          <!-- Kaufvertrag + Datum + Datei-Upload in einer Zeile -->
        <div class="kaufvertrag-wrapper">
          <div class="row g-3">
            <!-- Kaufvertrag -->
            <div class="col-md-4" style="margin-top: 5px;">
              <label class="form-label mb-1"><b>Fahrzeugstatus</b></label>
              <div class="mt-1">
                <div class="form-check">
                  <input type="checkbox" id="gekauftCheckbox" style="margin-top: 14px;" name="checklist[fahrzeugEingekauft][done]" value="1" class="form-check-input">
                  <label for="gekauftCheckbox" style="margin-top: 10px;" class="form-check-label">Fahrzeug bestellt</label>
                </div>

                <div class="form-check">
                  <input type="checkbox" id="haendlerFahrzeugCheckbox" name="b2b_fahrzeug" style="margin-top: 14px;" class="form-check-input">
                  <label id="haendlerFahrzeugLabel" style="margin-top: 10px;" class="form-check-label">B2B Fahrzeug</label>
                </div>
              </div>
            </div>
            
            <!-- Datum -->
            <div class="col-md-4" style="margin-top: 10px;">
              <label for="gekauftDate" class="form-label mb-1">Datum</label>
              <input type="date" id="gekauftDate" name="checklist[fahrzeugEingekauft][datum]" class="form-control">
            </div>

            <!-- Datei-Upload -->
            <div class="col-md-4" style="margin-top: 10px;">
              <label for="fileInput" class="form-label mb-1">Datei-Upload</label>
              <input id="fileInput" name="fahrzeug_datei" type="file" accept="image/*,application/pdf" class="form-control" aria-describedby="fileHelp">
              <div id="fileHelp" class="form-text">Erlaubt: PNG, JPG, PDF, SVG</div>
              <div id="error" class="text-danger" aria-live="polite"></div>
              <div id="fahrzeugDateiLink" class="form-text"></div>
            </div>
          </div>
        </div>


          


        <!---------------------------------VERKAUFSUNTERSTÜTZUNG------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->



        <div class="subheader-container mt-4">
  <hr class="section-divider">
          <h2 class="mb-3">Verkaufsunterstützung</h2>

          <div class="row g-3">

            <!-- ZLB II (Fahrzeugbrief) im Haus -->
            <div id = "fahrzeugbriefContainer" class="col-12 d-flex align-items-center">
              <input type="checkbox" id="fahrzeugbriefCheckbox" name="checklist[zlbGescannt][done]" value="1" class="form-check-input me-2">
              <label id = "fahrzeugbrief" for="fahrzeugbriefCheckbox" class="form-label me-2">Fahrzeugbrief (ZLB II) im Haus und eingescannt</label>
              <input type="date" id="fahrzeugbriefDate" name="checklist[zlbGescannt][datum]" class="form-control" style="width: 200px;">
            </div>

          </div>
        </div>




        <!---------------------------------FAKTURA------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->



<div class="subheader-container mt-4">
  <hr class="section-divider">
          <h2 class="mb-3">Faktura 1</h2>

          <div class="row g-3">

            <!-- Einkaufsrechnung verbucht -->
            <div class="col-12 d-flex align-items-center" id="BezahlDEContainer">
              <input type="checkbox" id="einkaufsrechnungCheckbox" name="checklist[einkaufsrechnungVerbucht][done]" value="1" class="form-check-input me-2">
              <label id = "einkaufsrechnungLabel" for="einkaufsrechnungCheckbox" class="form-label me-2">Einkaufsrechnung verbucht</label>
              <input type="date" id="einkaufsrechnungDate" name="checklist[einkaufsrechnungVerbucht][datum]" class="form-control" style="width: 200px;">
            </div>


            <!-- Fahrzeug bezahlt -->
            <div class="col-12 d-flex align-items-center" id="fahrzeugBezahltContainer">
              <input type="checkbox" id="fahrzeugBezahltCheckbox" name="fahrzeug_bezahlt" class="form-check-input me-2">
              <label id = "fahrzeugBezahltLabel" class="form-label me-2">Fahrzeug bezahlt</label>
              <input type="date" id="fahrzeugBezahltDate" name="fahrzeug_bezahlt_datum" class="form-control" style="width: 200px;">
            </div>



      </div>




        <!---------------------------------TECHNISCHE ABWICKLUNG---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->


<div class="subheader-container mt-4">
  <hr class="section-divider">
          <h2 class="mb-3">Technische Abwicklung</h2>

          <div class="row g-3">

            <!-- Technische Aktion geprüft -->
            <div class="col-12 d-flex align-items-center">
              <input type="checkbox" id="fahrzeugAngeliefertCheckbox" name="checklist[fahrzeugAngeliefert][done]" value="1" class="form-check-input me-2">
              <label for="fahrzeugAngeliefertCheckbox" class="form-label me-2">Fahrzeug angeliefert</label>
              <input type="date" id="fahrzeugAngeliefertDate" name="checklist[fahrzeugAngeliefert][datum]" class="form-control" style="width: 200px;">
            </div>



            <!-- Werkstattauftrag eröffnet -->
            <div class="col-12 d-flex align-items-center">
              <input type="checkbox" id="werkstattAuftragCheckbox" name="checklist[werkstattauftragEroeffnet][done]" value="1" class="form-check-input me-2">
              <label for="werkstattAuftragCheckbox" class="form-label me-2">Werkstattauftrag eröffnet</label>
              <input type="date" id="werkstattAuftragDate" name="checklist[werkstattauftragEroeffnet][datum]" class="form-control" style="width: 200px;">
            </div>
           

            <!-- Reparatur abgeschlossen -->
            <div class="col-12 d-flex align-items-center">
              <input type="checkbox" id="reparaturCheckbox" name="checklist[reparaturAbgeschlossen][done]" value="1" class="form-check-input me-2">
              <label for="reparaturCheckbox" class="form-label me-2">Instandsetzung abgeschlossen</label>
              <input type="date" id="reparaturDate" name="checklist[reparaturAbgeschlossen][datum]" class="form-control" style="width: 200px;">
            </div>





        <div class="col-12">
          <b>Durchgeführte Arbeiten:</b>
          <table id="teileTabelle" class="table table-bordered mt-2">
            <thead>
              <tr>
                <th>Arbeit</th>
                <th>Fahrzeugteil</th>
                <th>Bemerkung</th>
                <th style="width: 50px;" class="text-center">
                  <button type="button"
                          class="btn btn-outline-success btn-sm"
                          title="Teil hinzufügen"
                          onclick="teileZeileHinzufuegen()">
                    +
                  </button>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <select class="form-control">
                    <option value="">Bitte wählen</option>
                    <option value="Lack">Lack</option>
                    <option value="Smart Repair">Smart Repair</option>
                  </select>
                </td>
                <td>
                  <select class="form-control">
                    <option value="">Bitte wählen</option>
                    <option value="Stoßstange">Stoßstange</option>
                    <option value="Seitenwand links">Seitenwand links</option>
                    <option value="Seitenwand rechts">Seitenwand rechts</option>
                    <option value="Motorhaube">Motorhaube</option>
                  </select>
                </td>
                <td><input type="text" class="form-control"></td>
                <td class="text-center">
                  <button type="button" class="btn btn-outline-danger btn-sm rounded-circle" onclick="entferneZeile(this)">×</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>



            <!-- Zur Aufbereitung und für Fotos freigeben -->
            <div class="col-12 d-flex align-items-center">
              <input type="checkbox" id="zurAufbereitungCheckbox" name="checklist[zurAufbereitungFreigegeben][done]" value="1" class="form-check-input me-2">
              <label for="zurAufbereitungCheckbox" class="form-label me-2">Fahrzeug zur Aufbereitung und für Fotos freigegeben</label>
              <input type="date" id="zurAufbereitungDate" name="checklist[zurAufbereitungFreigegeben][datum]" class="form-control" style="width: 200px;">
            </div>


            <div class="col-md-12 mt-3">
              <div class="d-flex align-items-center gap-3 flex-wrap">
                <button 
                  type="button" 
                  id="auslieferungButtonTechAbwicklung" 
                  class="btn btn-danger d-flex align-items-center gap-2 px-5 py-2"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" class="bi bi-truck" viewBox="0 0 16 16">
                    <path d="M0 1v11h1a2 2 0 1 0 4 0h6a2 2 0 1 0 4 0h1V4.5L13.5 1H0zm1 1h11.5L15 4.5V11h-1a2 2 0 0 0-4 0H5a2 2 0 0 0-4 0H1V2z"/>
                  </svg>
                  <span id="auslieferungTextTechAbwicklung">Nicht verkaufsbereit</span>
                </button>

                <input type="date" id="verkaufsbereitDate" name="verkaufsbereit_datum" class="form-control" style="width: 200px;">
              </div>
            </div>

          </div>
        </div>



        <div class="col-12 mt-3">
          <div id="formInfo" class="small text-muted mt-2"></div>
        </div>

      </form>


        


      <script>
function toggleReadyButton(buttonId, readyText, notReadyText, dateFieldId) {
  const btn = document.getElementById(buttonId);
  if (!btn) return;
  const span = btn.querySelector('span');
  const dateField = document.getElementById(dateFieldId);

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

function bindBezahltFields(checkboxId, dateId) {
  const cb = document.getElementById(checkboxId);
  const dt = document.getElementById(dateId);
  if (!cb || !dt) return;

  cb.addEventListener('change', () => {
    if (cb.checked) {
      if (!dt.value) dt.value = new Date().toISOString().slice(0, 10);
    } else {
      dt.value = '';
    }
  });

  dt.addEventListener('change', () => {
    cb.checked = !!dt.value;
  });
}


  window.onload = function() {
    addActionText('generalActionSelect'

function setFormInfo(msg, isError=false){
  const el=document.getElementById('formInfo');
  if(!el) return;
  el.textContent = msg;
  el.classList.remove('text-muted','text-success','text-danger');
  el.classList.add(isError ? 'text-danger' : 'text-muted');
}

, 'generalActiontTextField');
  };


 

function checkFelder(IdList) {

  let kaufvertragCheckbox = document.getElementById("gekauftCheckbox")

  kaufvertragCheckbox.addEventListener("change", function() {

    IdList.forEach(([labelID, inputID]) => {

      let label = document.getElementById(labelID);
      let textInput = document.getElementById(inputID);

      if (kaufvertragCheckbox.checked === true && textInput.value.trim() === "") {

        if (!label.textContent.includes("*")) {

          label.innerHTML += ' <span style="color:red">*</span>';
        } else {

          label.innerHTML = label.innerHTML.replace(/<span style="color:red">\*<\/span>/, '').trim();
        }
      } else {

        label.innerHTML = label.innerHTML.replace(/<span style="color:red">\*<\/span>/, '').trim();
      }
      

    });
  });

}


function setDateOnCheckbox(elementId, dateFieldId) {
  const element = document.getElementById(elementId);
  const dateField = document.getElementById(dateFieldId);

  if (!element || !dateField) {
    console.error('Element oder Datumsfeld nicht gefunden!');
    return;
  }

  const setDate = () => {
    const heute = new Date();
    const yyyy = heute.getFullYear();
    const mm = String(heute.getMonth() + 1).padStart(2, '0');
    const dd = String(heute.getDate()).padStart(2, '0');
    dateField.value = `${yyyy}-${mm}-${dd}`;
  };

  const clearDate = () => {
    dateField.value = '';
  };

  if (element.type === 'checkbox') {
    element.addEventListener('change', () => {
      if (element.checked) {
        setDate();
      } else {
        clearDate();
      }
    });
  } else {
    element.addEventListener('click', () => {
      setDate();
    });
  }
}




function changeColor(labelElement) {
  labelElement.style.color = 'red';
}

document.addEventListener('DOMContentLoaded', () => {
  setzeStatusUebersicht();
  const params = new URLSearchParams(window.location.search);
  if (params.has('id')) {
    ladeBestehendesFahrzeug(params.get('id'));
  }

  // Bind UI-only status buttons to persisted date fields
  const verkaufsbereitDate = document.getElementById('verkaufsbereitDate');
  if (verkaufsbereitDate) {
    verkaufsbereitDate.addEventListener('change', () => {
      setReadyButtonFromDate('auslieferungButtonTechAbwicklung', 'Verkaufsfertig', 'Nicht verkaufsbereit', verkaufsbereitDate.value);
    });
    // initial state for new vehicles
    setReadyButtonFromDate('auslieferungButtonTechAbwicklung', 'Verkaufsfertig', 'Nicht verkaufsbereit', verkaufsbereitDate.value);
  }

  const verkaufsbereitBtn = document.getElementById('auslieferungButtonTechAbwicklung');
  if (verkaufsbereitBtn) {
    verkaufsbereitBtn.addEventListener('click', () => {
      toggleReadyButton('auslieferungButtonTechAbwicklung', 'Verkaufsfertig', 'Nicht verkaufsbereit', 'verkaufsbereitDate');
    });
  }

  // Bind "Fahrzeug bezahlt" checkbox + date
  bindBezahltFields('fahrzeugBezahltCheckbox', 'fahrzeugBezahltDate');
});


// Färbt Statuskreise gemäß des aktuellen Prozessstatus ein
function setzeStatusUebersicht(statuses = []) {
  const statusFarben = { 0: "white", 1: "red", 2: "yellow", 3: "green" };
  const kreisIds = ["kreis1", "kreis2", "kreis3", "kreis4", "kreis5", "kreis6"];

  kreisIds.forEach((kreisId, idx) => {
    const kreisElement = document.getElementById(kreisId);
    if (kreisElement) {
      const wert = Array.isArray(statuses) && typeof statuses[idx] !== 'undefined' ? statuses[idx] : 0;
      kreisElement.style.backgroundColor = statusFarben[wert] || statusFarben[0];
    }
  });
}


function addActionText (dropdownID, textFieldID) {

    const selectElement = document.getElementById(dropdownID);
    const textField = document.getElementById(textFieldID);

    selectElement.addEventListener('change', function() {
      // Den ausgewählten Text in das Textfeld einfügen
      if (textField.value === "") {
        textField.value = selectElement.options[selectElement.selectedIndex].text;
      } else {
        textField.value += ", " + selectElement.options[selectElement.selectedIndex].text;
      }
    });
  }



  // Setze Button auf verkaufsfertig (grün) oder nicht verkaufsfertig (rot)
function setButtonStatus (buttonID, textID, aktuellerProzessStatus) {

  const button = document.getElementById(buttonID);
  const text = document.getElementById(textID);


  if (aktuellerProzessStatus === 3) {
    button.classList.remove("btn-danger");
    button.classList.add("btn-success");
    text.textContent = "Verkaufsfertig";
  } else {
    button.classList.remove("btn-success");
    button.classList.add("btn-danger");
    text.textContent = "Nicht verkaufsfertig";
  }


}

function applyVehicleChecklist(checklist) {
  if (!checklist) return;
  Object.entries(checklist).forEach(([key, value]) => {
    const cb = document.querySelector(`[name="checklist[${key}][done]"]`);
    const dt = document.querySelector(`[name="checklist[${key}][datum]"]`);
    if (cb) cb.checked = !!value.done;
    if (dt && value.datum) dt.value = value.datum;
  });
}

function setRadioValue(name, value) {
  if (!value) return;
  const radio = document.querySelector(`input[name="${name}"][value="${value}"]`);
  if (radio) radio.checked = true;
}

function fillVehicleForm(vehicle, checklist) {
  const assign = (id, value) => {
    const el = document.getElementById(id);
    if (el) el.value = value || '';
  };

  assign('vehicleId', vehicle.id);
  assign('vin', vehicle.vin);
  assign('modell', vehicle.modell);
  assign('antrieb', vehicle.antrieb);
  assign('ankaufArt', vehicle.ankunft_art);
  assign('herkunft', vehicle.herkunft);
  assign('einkaufdatum', vehicle.einkaufdatum);
  assign('einkaeufer', vehicle.einkaeufer);
  assign('hu_dauer', vehicle.hu_dauer);
  assign('standort', vehicle.standort);
  assign('generalActiontTextField', vehicle.generelle_arbeiten);
  assign('sonstArbeitenText', vehicle.sonstige_arbeiten);

  setRadioValue('marke', vehicle.marke);
  setRadioValue('gw_wagen', vehicle.gw_wagen);
  setRadioValue('gutachten', vehicle.gutachten);
  const b2bCheckbox = document.getElementById('haendlerFahrzeugCheckbox');
  if (b2bCheckbox) b2bCheckbox.checked = vehicle.b2b_fahrzeug === true;
  const bezahltDate = document.getElementById('fahrzeugBezahltDate');
  if (bezahltDate) bezahltDate.value = vehicle.fahrzeug_bezahlt_datum || '';
  const bezahltCheckbox = document.getElementById('fahrzeugBezahltCheckbox');
  if (bezahltCheckbox) bezahltCheckbox.checked = !!(vehicle.fahrzeug_bezahlt || vehicle.fahrzeug_bezahlt_datum);

  const verkaufsbereitDate = document.getElementById('verkaufsbereitDate');
  if (verkaufsbereitDate) verkaufsbereitDate.value = vehicle.verkaufsbereit_datum || '';
  setReadyButtonFromDate('auslieferungButtonTechAbwicklung', 'Verkaufsfertig', 'Nicht verkaufsbereit', vehicle.verkaufsbereit_datum || '');

  const custom = document.querySelector('[name="marke_custom"]');
  const hasStandardRadio = document.querySelector(`input[name="marke"][value="${vehicle.marke}"]`);
  if (custom && vehicle.marke && !hasStandardRadio) {
    custom.value = vehicle.marke;
  }

  applyVehicleChecklist(checklist);
  setzeStatusUebersicht(vehicle.prozess_status || []);
  const fahrzeugDatei = document.getElementById('fahrzeugDateiLink');
  if (fahrzeugDatei) {
    fahrzeugDatei.innerHTML = vehicle.fahrzeug_datei
      ? `<a href="${vehicle.fahrzeug_datei}" target="_blank" rel="noopener">Aktuelle Datei anzeigen</a>`
      : '';
  }
}


async function ladeBestehendesFahrzeug(id) {
  try {
    const res = await fetch(`/app/api/vehicle_get.php?id=${id}`, {credentials:'include'});
    if (!res.ok) {
      const txt = await res.text().catch(()=> '');
      setFormInfo('Fehler beim Laden des Fahrzeugs (vehicle_get). ' + (txt ? txt.slice(0,200) : 'HTTP '+res.status), true);
      return;
    }
    let payload = null;
    try { payload = await res.json(); } catch(e) { payload = null; }
    if (!payload || payload.success === false) {
      setFormInfo(payload?.message || payload?.error || 'Fahrzeug konnte nicht geladen werden.', true);
      return;
    }
    const data = payload.data || payload || {};
    fillVehicleForm(data.vehicle || {}, data.checklist || {});
    renderVehicleWorks(data.works || []);
    setFormInfo('', false);
  } catch (err) {
    console.error('Fahrzeug konnte nicht geladen werden', err);
    setFormInfo('Fahrzeug konnte nicht geladen werden. Details in der Konsole.', true);
  }
}


 function teileZeileHinzufuegen() {
    const tabelle = document.getElementById("teileTabelle").getElementsByTagName("tbody")[0];
    tabelle.appendChild(buildWorkRow());
  }

  function buildWorkRow(values = {}) {
    const neueZeile = document.createElement("tr");
    neueZeile.innerHTML = `
      <td>
          <select class="form-control">
            <option value="">Bitte wählen</option>
            <option value="Lack">Lack</option>
            <option value="Smart Repair">Smart Repair</option>
          </select>
        </td>
        <td>
          <select class="form-control">
            <option value="">Bitte wählen</option>
            <option value="Stoßstange">Stoßstange</option>
            <option value="Seitenwand links">Seitenwand links</option>
            <option value="Seitenwand rechts">Seitenwand rechts</option>
            <option value="Motorhaube">Motorhaube</option>
          </select>
        </td>
        <td><input type="text" class="form-control"></td>
      <td class="text-center">
        <button type="button" class="btn btn-outline-danger btn-sm rounded-circle" onclick="entferneZeile(this)">×</button>
      </td>
    `;
    const selects = neueZeile.querySelectorAll('select');
    const input = neueZeile.querySelector('input');
    const ensureOption = (select, value) => {
      if (!value || !select) return;
      const exists = Array.from(select.options).some((opt) => opt.value === value);
      if (!exists) {
        const opt = document.createElement('option');
        opt.value = value;
        opt.textContent = value;
        select.appendChild(opt);
      }
      select.value = value;
    };
    ensureOption(selects[0], values.arbeit || '');
    ensureOption(selects[1], values.fahrzeugteil || '');
    if (input) input.value = values.bemerkung || '';
    return neueZeile;
  }

  function entferneZeile(button) {
    const zeile = button.closest("tr");
    zeile.remove();
  }

  function collectVehicleWorks() {
    const rows = Array.from(document.querySelectorAll('#teileTabelle tbody tr'));
    return rows.map((row) => {
      const selects = row.querySelectorAll('select');
      const input = row.querySelector('input');
      return {
        arbeit: selects[0]?.value || '',
        fahrzeugteil: selects[1]?.value || '',
        bemerkung: input?.value.trim() || ''
      };
    }).filter((work) => work.arbeit);
  }

  function renderVehicleWorks(works = []) {
    const tbody = document.querySelector('#teileTabelle tbody');
    tbody.innerHTML = '';
    if (!Array.isArray(works) || works.length === 0) {
      tbody.appendChild(buildWorkRow());
      return;
    }
    works.forEach((work) => tbody.appendChild(buildWorkRow(work)));
  }


  // API-Speicherung
  document.getElementById('vehicleForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const info = document.getElementById('formInfo');
    info.textContent = 'Speichere...';
    info.classList.remove('text-success', 'text-danger');

    const form = e.target;
    const formData = new FormData(form);
    formData.set('vehicle_works_json', JSON.stringify(collectVehicleWorks()));

    // Ensure checkboxes are always sent (also when unchecked)
    const b2b = document.getElementById('haendlerFahrzeugCheckbox');
    if (b2b) formData.set('b2b_fahrzeug', b2b.checked ? '1' : '0');
    const bezahlt = document.getElementById('fahrzeugBezahltCheckbox');
    if (bezahlt) formData.set('fahrzeug_bezahlt', bezahlt.checked ? '1' : '0');


    const checklistKeys = [
      'fahrzeugAnlegen',
      'fahrzeugEingekauft',
      'zlbGescannt',
      'einkaufsrechnungVerbucht',
      'fahrzeugAngeliefert',
      'werkstattauftragEroeffnet',
      'reparaturAbgeschlossen',
      'zurAufbereitungFreigegeben'
    ];

    // Standardwerte für nicht gesetzte Checkboxen
    checklistKeys.forEach((key) => {
      if (!formData.has(`checklist[${key}][done]`)) {
        formData.set(`checklist[${key}][done]`, '0');
      }
      if (!formData.has(`checklist[${key}][bearbeiter]`)) {
        formData.set(`checklist[${key}][bearbeiter]`, '<?= htmlspecialchars($user['kuerzel'] ?? '') ?>');
      }
    });

    if (!formData.has('checklist[fahrzeugAnlegen][datum]')) {
      const heute = new Date().toISOString().slice(0, 10);
      formData.set('checklist[fahrzeugAnlegen][datum]', heute);
    }

    // Marke aus Freitext übernehmen, falls kein Radio gewählt
    if (!formData.get('marke') && formData.get('marke_custom')) {
      formData.set('marke', formData.get('marke_custom'));
    }

    try {
      const res = await fetch('/app/api/vehicle_save.php', {
        method: 'POST',
        body: formData,
        credentials: 'include'
      });
      const data = await res.json();

      if (!data.success) {
        if (data?.data?.errors) {
          info.textContent = 'Fehler: ' + data.data.errors.join(' | ');
        } else {
          info.textContent = 'Fehler beim Speichern.';
        }
        info.classList.add('text-danger');
        return;
      }

      info.classList.add('text-success');
      info.textContent = 'Fahrzeug gespeichert. Weiterleitung zur Übersicht...';

      setTimeout(() => {
        window.location.href = '/uebersicht.php';
      }, 800);
    } catch (err) {
      console.error(err);
      info.textContent = 'Unerwarteter Fehler beim Speichern.';
      info.classList.add('text-danger');
    }
  });

  </script>
</body>
</html>
