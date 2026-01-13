<?php
require_once __DIR__ . '/../app/lib/auth.php';
require_login();
$user = current_user();
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Dashboard – Verkaufsabwicklung</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <style>
    body { background-color: #f4f5f7; }

    header {
      background-color: #ffffff;
      border-bottom: 1px solid #dee2e6;
      padding: 0.75rem 1rem;
    }

    .app-title { font-weight: 600; font-size: 1.15rem; }
    .app-subtitle { font-size: 0.8rem; color: #6c757d; }

    .kpi-card {
      background-color: #ffffff;
      border-radius: 0.75rem;
      padding: 0.8rem 1rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
      margin-bottom: 0.75rem;
    }

    .kpi-label {
      font-size: 0.75rem;
      text-transform: uppercase;
      color: #6c757d;
      margin-bottom: 0.15rem;
    }

    .kpi-value {
      font-size: 1.4rem;
      font-weight: 600;
    }

    .kpi-hint {
      font-size: 0.7rem;
      color: #999;
    }

    .card-panel {
      background-color: #ffffff;
      border-radius: 0.75rem;
      padding: 0.75rem 1rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .card-panel h6 {
      font-size: 0.95rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .small-table {
      font-size: 0.8rem;
    }

    .status-pill {
      display: inline-block;
      padding: 0.1rem 0.5rem;
      border-radius: 999px;
      font-size: 0.7rem;
    }

    .status-open    { background-color: #ffe9e9; color: #b71c1c; }
    .status-progress{ background-color: #fff3cd; color: #856404; }
    .status-done    { background-color: #e6f4ea; color: #1e7e34; }

    .chart-container {
      position: relative;
      flex: 1;
      min-height: 180px;
    }

    @media (max-width: 992px) {
      #kpi-column {
        margin-bottom: 1rem;
      }
    }
  </style>
</head>
<body>
<header>
  <div class="d-flex justify-content-between align-items-center">
    <div>
      <div class="app-title">Drexl + Ziegler – Dashboard</div>
      <div class="app-subtitle">Verkaufsabwicklung &amp; Fahrzeugeinkauf</div>
    </div>
    <div class="text-end">
      <div><strong id="userName"><?= htmlspecialchars($user['full_name']) ?></strong></div>
      <div class="text-muted small" id="userRole">
        <?= htmlspecialchars($user['role_label']) ?> (<?= htmlspecialchars($user['kuerzel']) ?>)
      </div>
      <div class="d-flex gap-2 justify-content-end mt-1">
        <a class="btn btn-sm btn-outline-primary" href="/uebersicht.php">Zur Übersicht</a>
        <a class="btn btn-sm btn-outline-secondary" href="/logout.php">Logout</a>
      </div>
    </div>
  </div>
</header>

<main class="container-fluid my-3">
  <div id="dashAlert" class="alert alert-danger d-none" role="alert"></div>
  <div class="row">
    <!-- KPI-Spalte -->
    <div class="col-lg-3" id="kpi-column">
      <div class="kpi-card">
        <div class="kpi-label">Laufende Aufträge</div>
        <div class="kpi-value" id="kpiLaufendeAuftraege">0</div>
        <div class="kpi-hint">Alle aktiven Verkaufsaufträge</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label" id="kpiFreizugebendeLabel">Freizugebende Kaufverträge</div>
        <div class="kpi-value" id="kpiFreizugebende">–</div>
        <div class="kpi-hint" id="kpiFreizugebendeHint">Noch nicht freigegebene Verträge</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Auslieferbereite Fahrzeuge</div>
        <div class="kpi-value" id="kpiAuslieferbereit">–</div>
        <div class="kpi-hint">Übergabetermin bald oder heute</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Nächster Übergabetermin</div>
        <div class="kpi-value" id="kpiNaechsterTermin">–</div>
        <div class="kpi-hint" id="kpiNaechsterTerminHint">nächster Termin im Kalender</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Aktive Verkäufer</div>
        <div class="kpi-value" id="kpiAktiveVerkaeufer">–</div>
        <div class="kpi-hint">Verkäufer mit mindestens einem Auftrag</div>
      </div>
    </div>

    <!-- Hauptbereich -->
    <div class="col-lg-9">
      <!-- Zeile 0: Rollenabhängige To-dos -->
      <div class="row mb-3">
        <div class="col-12">
          <div class="card-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6>Deine nächsten Aufgaben</h6>
              <small class="text-muted">gefiltert nach deiner Rolle und Zuständigkeit</small>
            </div>
            <div class="table-responsive">
              <table class="table table-sm small-table mb-0">
                <thead>
                  <tr>
                    <th>Bereich</th>
                    <th>Kunde / Modell</th>
                    <th>Verkäufer</th>
                    <th>Termin</th>
                  </tr>
                </thead>
                <tbody id="tableNaechsteAufgaben">
                  <tr><td colspan="4" class="text-muted small">Keine offenen Aufgaben.</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Zeile 1: Liste + Verlauf -->
      <div class="row mb-3">
        <div class="col-lg-5 mb-3 mb-lg-0">
          <div class="card-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6>Zu genehmigende Kaufverträge</h6>
              <span class="badge bg-warning text-dark" id="badgeOffeneVertraege">0 offen</span>
            </div>
            <div class="flex-grow-1 overflow-auto">
              <table class="table table-sm small-table mb-0">
                <thead>
                  <tr>
                    <th>Kunde</th>
                    <th>Modell</th>
                    <th>Verkäufer</th>
                    <th>Übergabe</th>
                  </tr>
                </thead>
                <tbody id="tableOffeneVertraege">
                  <tr>
                    <td colspan="4" class="text-muted small">Keine offenen Verträge.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="card-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6>Verkäufe pro Woche (letzte 12 Wochen)</h6>
              <small class="text-muted" id="infoVerkaufsVerlauf"></small>
            </div>
            <div class="chart-container">
              <canvas id="verkaufsVerlaufCanvas"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Zeile 2: Marken / Neuwagen / Zulassung -->
      <div class="row mb-3">
        <div class="col-lg-4 mb-3 mb-lg-0">
          <div class="card-panel">
            <h6>Markenverteilung</h6>
            <div class="chart-container">
              <canvas id="chartMarken"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-3 mb-lg-0">
          <div class="card-panel">
            <h6>Neuwagenrate</h6>
            <div class="chart-container">
              <canvas id="chartNeuwagen"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card-panel">
            <h6>Zulassungsrate (Autohaus vs. Kunde)</h6>
            <div class="chart-container">
              <canvas id="chartZulassung"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Zeile 3: Finanzierung / Top-Modelle / Top-Verkäufer -->
      <div class="row">
        <div class="col-lg-4 mb-3 mb-lg-0">
          <div class="card-panel">
            <h6>Finanzierungsrate</h6>
            <div class="chart-container">
              <canvas id="chartFinanzierung"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-3 mb-lg-0">
          <div class="card-panel">
            <h6>Top 3 Modelle</h6>
            <div class="chart-container">
              <canvas id="chartTopModelle"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card-panel">
            <h6>Top 3 Verkäufer</h6>
            <div class="chart-container">
              <canvas id="chartTopVerkaeufer"></canvas>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</main>

<script>
  // PHP-User ins JS bringen und für alte Logik im localStorage ablegen
  const CURRENT_USER = {
    id: <?= (int)$user['id'] ?>,
    name: <?= json_encode($user['full_name']) ?>,
    kuerzel: <?= json_encode($user['kuerzel']) ?>,
    rolle: <?= json_encode($user['role_name']) ?>,
    rolleLabel: <?= json_encode($user['role_label']) ?>,
    freigabe: <?= (int)$user['freigabe'] ?>
  };

  localStorage.setItem('aktuellerUser', JSON.stringify({
    userID: CURRENT_USER.id,
    name: CURRENT_USER.name,
    kuerzel: CURRENT_USER.kuerzel,
    rolle: CURRENT_USER.rolle,
    freigabe: CURRENT_USER.freigabe
  }));
  localStorage.setItem('administrationDaten', JSON.stringify([{
    userID: CURRENT_USER.id,
    name: CURRENT_USER.name,
    kuerzel: CURRENT_USER.kuerzel,
    rolle: CURRENT_USER.rolle,
    freigabe: CURRENT_USER.freigabe
  }]));

  let ORDERS = [];
  let VISIBLE_ORDERS = [];
  const STAGE_LABELS = [
    { idx: 0, label: 'Kaufvertrag' },
    { idx: 1, label: 'Zahlungseingang' },
    { idx: 2, label: 'Verkaufsunterstützung' },
    { idx: 3, label: 'Faktura' },
    { idx: 4, label: 'Technische Abwicklung' },
    { idx: 5, label: 'Auslieferung' },
    { idx: 6, label: 'Abschluss' },
  ];

  // Rollen aus dem Template plus Aliase für die drei vorhandenen Rollen in der DB
  const ROLE_ALIASES = {
    admin: 'verkaufsleiter',
    verkauf: 'verkaeufer',
    dispo: 'verkaufsunterstuetzung'
  };

  // Mapping der Kürzel aus der Vorgabe zu den Dashboard-Profilen
  const ROLE_FROM_KUERZEL = {
    CZ: 'verkaufsleiter',
    AM: 'verkaufsleiter',
    WM: 'techAbwicklung',
    MM: 'verkaeufer',
    PS: 'verkaeufer',
    NG: 'verkaeufer',
    MP: 'verkaeufer',
    PR: 'verkaeufer',
    AP: 'verkaeufer',
    FB: 'verkaeufer',
    FM: 'verkaeufer',
    'NGÜ': 'verkaufsunterstuetzung',
    FH: 'verkaufsunterstuetzung',
    AK: 'verkaufsunterstuetzung',
    JP: 'verkaufsunterstuetzung',
    ML: 'verkaufsunterstuetzung',
    KK: 'verkaufsunterstuetzung',
    MF: 'techAbwicklung',
    DV: 'techAbwicklung'
  };

  const ROLE_PROFILES = {
    verkaufsleiter: {
      key: 'verkaufsleiter',
      templateRole: 'verkaufsleiter',
      allowedStages: [0],
      todoTitle: 'Zu genehmigende Kaufverträge',
      freigabeLabel: 'Freizugebende Kaufverträge',
      freigabeHint: 'Noch nicht freigegebene Verträge'
    },
    verkaeufer: {
      key: 'verkaeufer',
      templateRole: 'verkaeufer',
      allowedStages: [1, 5],
      todoTitle: 'Fahrzeuge bereit zur Auslieferung',
      freigabeLabel: 'Freigegebene Kaufverträge',
      freigabeHint: 'Vom Verkaufsleiter freigegeben'
    },
    verkaufsunterstuetzung: {
      key: 'verkaufsunterstuetzung',
      templateRole: 'verkaufsunterstuetzung',
      allowedStages: [2, 3],
      todoTitle: 'Zulassung / Dokumente',
      freigabeLabel: 'Offene Fachaufgaben',
      freigabeHint: 'Zulassung oder Finanzierung offen'
    },
    faktura: {
      key: 'faktura',
      templateRole: 'faktura',
      allowedStages: [3],
      todoTitle: 'Rechnungen & Zahlungen',
      freigabeLabel: 'Offene Zahlungen',
      freigabeHint: 'Bezahl.de / Zahlungseingänge offen'
    },
    techAbwicklung: {
      key: 'techAbwicklung',
      templateRole: 'techAbwicklung',
      allowedStages: [4],
      todoTitle: 'Technische Nacharbeiten',
      freigabeLabel: 'Offene Nacharbeiten',
      freigabeHint: 'Werkstatt / ConnectedDrive offen'
    }
  };
  const CAN_APPROVE = (CURRENT_USER.freigabe === 1) || (CURRENT_USER.rolle === 'admin');

  const resolveRoleKey = () => {
    const kuerzelRole = ROLE_FROM_KUERZEL[CURRENT_USER.kuerzel];
    if (kuerzelRole) return kuerzelRole;
    const raw = CURRENT_USER.rolle || 'verkaufsleiter';
    return ROLE_ALIASES[raw] || raw;
  };

  const currentProfile = () => {
    const key = resolveRoleKey();
    return ROLE_PROFILES[key] || ROLE_PROFILES.verkaufsleiter;
  };
  let charts = {};

  document.addEventListener('DOMContentLoaded', () => {
    ladeDatenUndBaueDashboard();
  });

  async function ladeDatenUndBaueDashboard() {
    try {
      const res = await fetch('/app/api/orders_list.php', {credentials: 'include'});
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const payload = await res.json();
      ORDERS = Array.isArray(payload) ? payload : (payload?.data ?? []);
      if (!Array.isArray(ORDERS)) ORDERS = [];
      localStorage.setItem('auftraege', JSON.stringify(ORDERS)); // für andere Seiten

      const matcher = (o) => {
        const v = (o.verkaufer || '').toLowerCase();
        return v.includes((CURRENT_USER.name || '').toLowerCase()) || v.includes((CURRENT_USER.kuerzel || '').toLowerCase());
      };
      const roleKey = resolveRoleKey();
      const seesAll = roleKey !== 'verkaeufer';
      VISIBLE_ORDERS = seesAll ? [...ORDERS] : ORDERS.filter(matcher);

      applyRoleVisibility();

      renderNaechsteAufgaben();
      berechneKPIs();
      baueOffeneVertraegeListe();
      baueCharts();
      setDashAlert('');
    } catch (e) {
      console.error(e);
      setDashAlert('Fehler beim Laden der Auftragsdaten.');
    }
  }

  function setDashAlert(message) {
    const box = document.getElementById('dashAlert');
    if (!box) return;
    if (message) {
      box.textContent = message;
      box.classList.remove('d-none');
    } else {
      box.textContent = '';
      box.classList.add('d-none');
    }
  }

  function parseDate(iso) {
    if (!iso) return null;
    const d = new Date(iso);
    return isNaN(d.getTime()) ? null : d;
  }

  const statusValue = (order, idx) => {
    const arr = Array.isArray(order.prozessStatus) ? order.prozessStatus : (order.prozess_status || []);
    const val = parseInt(arr[idx] ?? 0, 10);
    return Number.isNaN(val) ? 0 : val;
  };

  const checklistDone = (order, key) => {
    const entry = order.checklist ? order.checklist[key] : undefined;
    return entry ? Boolean(entry.done) : false;
  };

  const checklistDate = (order, key) => {
    const entry = order.checklist ? order.checklist[key] : undefined;
    return entry?.datum || null;
  };

  const isAuslieferbereit = (order) => [3, 4, 5].every((idx) => statusValue(order, idx) === 3);

  const isTechFertig = (order) => statusValue(order, 4) === 3;

  function viewOrders() {
    if (Array.isArray(VISIBLE_ORDERS)) return VISIBLE_ORDERS;
    return Array.isArray(ORDERS) ? ORDERS : [];
  }

  function applyRoleVisibility() {
    const profile = currentProfile();
    const freigabeCard = document.getElementById('kpiFreizugebendeLabel')?.closest('.kpi-card');
    if (freigabeCard) {
      document.getElementById('kpiFreizugebendeLabel').textContent = profile.freigabeLabel;
      document.getElementById('kpiFreizugebendeHint').textContent = profile.freigabeHint;
      freigabeCard.style.display = 'block';
    }
    const roleKey = resolveRoleKey();
    const offeneBox = document.getElementById('tableOffeneVertraege')?.closest('.card-panel');
    if (offeneBox) {
      offeneBox.style.display = roleKey === 'verkaufsleiter' ? 'flex' : 'none';
    }
    const todoTitle = document.querySelector('#tableNaechsteAufgaben')?.closest('.card-panel')?.querySelector('h6');
    if (todoTitle) {
      todoTitle.textContent = profile.todoTitle;
    }
  }

  function formatDate(d) {
    if (!(d instanceof Date)) return '';
    const day = String(d.getDate()).padStart(2, '0');
    const mon = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    return `${day}.${mon}.${year}`;
  }

  function berechneKPIs() {
    const data = viewOrders();
    const total = data.length;
    document.getElementById('kpiLaufendeAuftraege').textContent = total;

    const profile = currentProfile();

    const badge = document.getElementById('badgeOffeneVertraege');
    const kpi = document.getElementById('kpiFreizugebende');

    const freizugebende = data.filter(o => !o.kaufvertrag);
    const freigegeben = data.filter(o => o.kaufvertrag);
    const fachaufgaben = data.filter(o => {
      const status = Array.isArray(o.prozessStatus) ? o.prozessStatus : (o.prozess_status || []);
      return profile.allowedStages.some(idx => {
        const val = parseInt(status[idx] ?? 0, 10);
        return !Number.isNaN(val) && val !== 3;
      });
    });

    if (badge) badge.textContent = freizugebende.length + ' offen';
    if (kpi) {
      const roleKey = profile.templateRole || profile.key;
      if (roleKey === 'verkaufsleiter') {
        kpi.textContent = freizugebende.length;
      } else if (roleKey === 'verkaeufer') {
        kpi.textContent = freigegeben.length;
      } else {
        kpi.textContent = fachaufgaben.length;
      }
    }

    // Auslieferbereit: Übergabetermin innerhalb der nächsten 7 Tage
    const heute = new Date();
    const in7 = new Date();
    in7.setDate(heute.getDate() + 7);

    const auslieferbereit = data.filter(o => {
      const d = parseDate(o.uebergabeDatum);
      return d && d >= heute && d <= in7;
    });
    document.getElementById('kpiAuslieferbereit').textContent =
      auslieferbereit.length || '–';

    // Nächster Übergabetermin
    const zukunft = data
      .map(o => parseDate(o.uebergabeDatum))
      .filter(d => d && d >= heute)
      .sort((a, b) => a - b);

    if (zukunft.length > 0) {
      const next = zukunft[0];
      document.getElementById('kpiNaechsterTermin').textContent = formatDate(next);
      const diffTage = Math.round((next - heute) / (1000*60*60*24));
      document.getElementById('kpiNaechsterTerminHint').textContent =
        diffTage === 0
          ? 'Übergabe heute'
          : diffTage === 1
            ? 'in 1 Tag'
            : 'in ' + diffTage + ' Tagen';
    } else {
      document.getElementById('kpiNaechsterTermin').textContent = '–';
      document.getElementById('kpiNaechsterTerminHint').textContent = 'kein Termin geplant';
    }

    // Aktive Verkäufer
    const verkaeuferSet = new Set(
      data
        .map(o => (o.verkaufer || '').trim())
        .filter(v => v.length > 0)
    );
    document.getElementById('kpiAktiveVerkaeufer').textContent =
      verkaeuferSet.size || '–';
  }

  function baueOffeneVertraegeListe() {
    const tbody = document.getElementById('tableOffeneVertraege');
    tbody.innerHTML = '';

    const freizugebende = viewOrders()
      .filter(o => !o.kaufvertrag)
      .sort((a, b) => {
        const da = parseDate(a.uebergabeDatum);
        const db = parseDate(b.uebergabeDatum);
        if (da && db) return da - db;
        if (da) return -1;
        if (db) return 1;
        return (a.kundenname || '').localeCompare(b.kundenname || '');
      });

    if (freizugebende.length === 0) {
      const tr = document.createElement('tr');
      tr.innerHTML = '<td colspan="4" class="text-muted small">Keine offenen Verträge.</td>';
      tbody.appendChild(tr);
      return;
    }

    for (const o of freizugebende) {
      const tr = document.createElement('tr');
      const d = parseDate(o.uebergabeDatum);
      const datumText = d ? formatDate(d) : '–';
      tr.innerHTML = `
        <td>${o.kundenname || ''}</td>
        <td>${o.modell || ''}</td>
        <td>${o.verkaufer || ''}</td>
        <td>${datumText}</td>
      `;
      tbody.appendChild(tr);
    }
  }

  function renderNaechsteAufgaben() {
    const tbody = document.getElementById('tableNaechsteAufgaben');
    if (!tbody) return;

    const rows = [];
    const data = viewOrders();
    const profile = currentProfile();

    const addRow = (bereich, order, termin, text) => {
      rows.push({ bereich, order, termin, text });
    };

    const formatKundeModell = (o) => {
      const kunden = o.kundenname || '';
      const modell = o.modell || '';
      return modell ? `${kunden} – ${modell}` : kunden;
    };

    const today = new Date();

    if (profile.key === 'verkaufsleiter') {
      data
        .filter((o) => !o.kaufvertrag && !checklistDone(o, 'kaufvertragGenehmigt'))
        .forEach((o) => addRow('Kaufvertrag', o, parseDate(o.uebergabeDatum), `${formatKundeModell(o)} – zur Genehmigung`));
    }

    if (profile.key === 'verkaeufer') {
      data
        .filter((o) => isAuslieferbereit(o) && !o.uebergabeReal)
        .forEach((o) => addRow('Auslieferung', o, parseDate(o.uebergabeDatum), `${formatKundeModell(o)} – Auslieferung planen`));

      data
        .filter((o) => isTechFertig(o) && !o.kaufvertrag)
        .forEach((o) => addRow('Verkaufsfertig', o, parseDate(o.uebergabeDatum), `${o.fahrgestellnummer || ''} – ${o.marke || ''} ${o.modell || ''}`));
    }

    const addNeuigkeit = (label, predicate, textBuilder) => {
      data.filter(predicate).forEach((o) => addRow(label, o, parseDate(o.uebergabeReal) || parseDate(o.uebergabeDatum), textBuilder(o)));
    };

    if (profile.key === 'verkaufsunterstuetzung') {
      addNeuigkeit('Neuigkeiten',
        (o) => checklistDone(o, 'kaufvertragGenehmigt') && !(statusValue(o, 2) > 0 && statusValue(o, 3) > 0 && statusValue(o, 4) > 0),
        (o) => `${o.kundenname || ''} – Kaufvertrag genehmigt (${formatDate(parseDate(checklistDate(o, 'kaufvertragGenehmigt')) || today)})`
      );
      addNeuigkeit('Neuigkeiten',
        (o) => checklistDone(o, 'zahlungseingangFahrzeug') && !isAuslieferbereit(o),
        (o) => `${o.kundenname || ''} – Zahlungseingang Fahrzeug (${formatDate(parseDate(checklistDate(o, 'zahlungseingangFahrzeug')) || today)})`
      );
      addNeuigkeit('Neuigkeiten',
        (o) => !!o.uebergabeReal && statusValue(o, 6) !== 3,
        (o) => `${o.kundenname || ''} – Fahrzeug ausgeliefert (${formatDate(parseDate(o.uebergabeReal))})`
      );
      addNeuigkeit('Neuigkeiten',
        (o) => checklistDone(o, 'kaufvertragStorniert') && statusValue(o, 6) !== 3,
        (o) => `${o.kundenname || ''} – Kaufvertrag storniert (${formatDate(parseDate(checklistDate(o, 'kaufvertragStorniert')) || today)})`
      );

      data
        .filter((o) => (o.zulassung || '').toLowerCase().includes('dz') && !checklistDone(o, 'zulassungBeantragt'))
        .forEach((o) => addRow('Zulassung', o, parseDate(o.uebergabeDatum), `${o.kundenname || ''} – Zulassung beantragen`));

      data
        .filter((o) => (o.zulassung || '').toLowerCase().includes('dz') && checklistDone(o, 'zulassungBeantragt') && !checklistDone(o, 'zulassungEingetroffen'))
        .forEach((o) => addRow('Zulassung', o, parseDate(checklistDate(o, 'zulassungBeantragt')), `${o.kundenname || ''} – Zulassung noch nicht eingetroffen`));

      data
        .filter((o) => (o.finanzierung || '').length > 0 && !!o.uebergabeReal && !checklistDone(o, 'finanzierungVerschickt'))
        .forEach((o) => addRow('Finanzierung', o, parseDate(o.uebergabeReal), `${o.kundenname || ''} – Finanzierung verschicken`));

      data
        .filter((o) => ((o.kundeStandort || '').toLowerCase() === 'eukunde' || (o.kundeStandort || '').toLowerCase() === 'eu-ausland') && !!o.uebergabeReal && !checklistDone(o, 'gelangenheitErhalten'))
        .forEach((o) => addRow('Gelangensbestätigung', o, parseDate(o.uebergabeReal), `${o.kundenname || ''} – Gelangensbestätigung fehlt`));

      data
        .filter((o) => !checklistDone(o, 'zlbImHaus'))
        .forEach((o) => addRow('Fahrzeugbrief', o, parseDate(o.uebergabeDatum), `${o.fahrgestellnummer || ''} – ZLB II nicht hinterlegt`));

      // Faktura-Bestandteile für die gleiche Rolle
      data
        .filter((o) => (o.zahlungsart || '').toLowerCase().includes('bezahl') && checklistDone(o, 'kaufvertragGenehmigt') && !checklistDone(o, 'bezahlDEGesendet'))
        .forEach((o) => addRow('Bezahl.de', o, parseDate(o.kaufvertragDatum), `${o.kundenname || ''} – Bezahl.de verschicken`));

      data
        .filter((o) => checklistDone(o, 'kaufvertragGenehmigt') && !checklistDone(o, 'kundenrechnungFahrzeug'))
        .forEach((o) => addRow('Rechnung', o, parseDate(o.kaufvertragDatum), `${o.kundenname || ''} – Fahrzeugrechnung stellen`));

      data
        .filter((o) => (o.zulassung || '').toLowerCase().includes('dz') && checklistDone(o, 'kaufvertragGenehmigt') && !checklistDone(o, 'kundenrechnungZulassung'))
        .forEach((o) => addRow('Rechnung', o, parseDate(o.kaufvertragDatum), `${o.kundenname || ''} – Zulassungsrechnung stellen`));

      data
        .filter((o) => checklistDone(o, 'kaufvertragGenehmigt') && !checklistDone(o, 'zahlungseingangFahrzeug'))
        .forEach((o) => addRow('Zahlung', o, parseDate(o.kaufvertragDatum), `${o.kundenname || ''} – Zahlung ausstehend`));

      data
        .filter((o) => {
          const bezahlDate = parseDate(checklistDate(o, 'bezahlDEGesendet'));
          if (!bezahlDate || checklistDone(o, 'zahlungseingangFahrzeug')) return false;
          const diff = (today - bezahlDate) / (1000 * 60 * 60 * 24);
          return diff > 5;
        })
        .forEach((o) => addRow('Zahlung', o, parseDate(checklistDate(o, 'bezahlDEGesendet')), `${o.kundenname || ''} – Zahlungseingang überfällig`));

      data
        .filter((o) => checklistDone(o, 'gelangenheitErhalten') && !checklistDone(o, 'mwstRueckerstattung'))
        .forEach((o) => addRow('MwSt.', o, parseDate(checklistDate(o, 'gelangenheitErhalten')), `${o.kundenname || ''} – MwSt. Rückerstattung anstoßen`));
    }

    if (profile.key === 'faktura') {
      data
        .filter((o) => (o.zahlungsart || '').toLowerCase().includes('bezahl') && checklistDone(o, 'kaufvertragGenehmigt') && !checklistDone(o, 'bezahlDEGesendet'))
        .forEach((o) => addRow('Bezahl.de', o, parseDate(o.kaufvertragDatum), `${o.kundenname || ''} – Bezahl.de verschicken`));

      data
        .filter((o) => checklistDone(o, 'kaufvertragGenehmigt') && !checklistDone(o, 'kundenrechnungFahrzeug'))
        .forEach((o) => addRow('Rechnung', o, parseDate(o.kaufvertragDatum), `${o.kundenname || ''} – Fahrzeugrechnung stellen`));

      data
        .filter((o) => (o.zulassung || '').toLowerCase().includes('dz') && checklistDone(o, 'kaufvertragGenehmigt') && !checklistDone(o, 'kundenrechnungZulassung'))
        .forEach((o) => addRow('Rechnung', o, parseDate(o.kaufvertragDatum), `${o.kundenname || ''} – Zulassungsrechnung stellen`));

      data
        .filter((o) => checklistDone(o, 'kaufvertragGenehmigt') && !checklistDone(o, 'zahlungseingangFahrzeug'))
        .forEach((o) => addRow('Zahlung', o, parseDate(o.kaufvertragDatum), `${o.kundenname || ''} – Zahlung ausstehend`));
    }

    if (profile.key === 'techAbwicklung') {
      data
        .filter((o) => !o.uebergabeReal)
        .forEach((o) => addRow('Bestand', o, parseDate(o.uebergabeDatum), `${o.fahrgestellnummer || ''} – im Bestand`));

      data
        .filter((o) => {
          if (!o.hu_dauer) return false;
          const exp = parseDate(o.hu_dauer + '-01');
          if (!exp) return false;
          const limit = new Date();
          limit.setMonth(limit.getMonth() + 12);
          return exp <= limit;
        })
        .forEach((o) => addRow('HU/AU', o, parseDate(o.hu_dauer + '-01'), `${o.fahrgestellnummer || ''} – HU läuft ab ${o.hu_dauer}`));
    }

    rows.sort((a, b) => {
      if (a.termin && b.termin) return a.termin - b.termin;
      if (a.termin) return -1;
      if (b.termin) return 1;
      return a.bereich.localeCompare(b.bereich);
    });

    tbody.innerHTML = '';
    if (rows.length === 0) {
      tbody.innerHTML = '<tr><td colspan="4" class="text-muted small">Keine offenen Aufgaben.</td></tr>';
      return;
    }

    rows.slice(0, 12).forEach(({ bereich, order, termin, text }) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${bereich}</td>
        <td>${text || formatKundeModell(order)}</td>
        <td>${order.verkaufer || ''}</td>
        <td>${termin ? formatDate(termin) : '–'}</td>
      `;
      tbody.appendChild(tr);
    });
  }

  function ensureChart(id, config) {
    if (charts[id]) {
      charts[id].destroy();
    }
    const ctx = document.getElementById(id);
    if (!ctx) return;
    charts[id] = new Chart(ctx, config);
  }

  function baueCharts() {
    baueVerkaufsVerlaufChart();
    baueMarkenChart();
    baueNeuwagenChart();
    baueZulassungChart();
    baueFinanzierungChart();
    baueTopModelleChart();
    baueTopVerkaeuferChart();
  }

  function baueVerkaufsVerlaufChart() {
    const heute = new Date();
    const datenPunkte = {};
    const data = viewOrders();

    const copyDate = d => new Date(d.getFullYear(), d.getMonth(), d.getDate());

    const start = new Date();
    start.setDate(heute.getDate() - (7 * 12)); // ca. 12 Wochen zurück

    for (const o of data) {
      const d = parseDate(o.uebergabeDatum);
      if (!d || d < start || d > heute) continue;
      const w = kalenderwoche(d);
      const key = d.getFullYear() + '-KW' + w;
      datenPunkte[key] = (datenPunkte[key] || 0) + 1;
    }

    const labels = [];
    const values = [];
    const temp = new Date(start);

    while (temp <= heute) {
      const w = kalenderwoche(temp);
      const key = temp.getFullYear() + '-KW' + w;
      if (!labels.includes('KW ' + w)) {
        labels.push('KW ' + w);
        values.push(datenPunkte[key] || 0);
      }
      temp.setDate(temp.getDate() + 7);
    }

    document.getElementById('infoVerkaufsVerlauf').textContent =
      data.length ? data.length + ' Aufträge gesamt' : 'Noch keine Aufträge';

    ensureChart('verkaufsVerlaufCanvas', {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Aufträge',
          data: values,
          tension: 0.3,
          borderWidth: 2,
          pointRadius: 2,
          fill: true
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          x: { ticks: { autoSkip: true, maxTicksLimit: 8 } },
          y: { beginAtZero: true, precision: 0 }
        }
      }
    });
  }

  function kalenderwoche(datum) {
    const date = new Date(Date.UTC(datum.getFullYear(), datum.getMonth(), datum.getDate()));
    const dayNum = date.getUTCDay() || 7;
    date.setUTCDate(date.getUTCDate() + 4 - dayNum);
    const yearStart = new Date(Date.UTC(date.getUTCFullYear(), 0, 1));
    return Math.ceil((((date - yearStart) / 86400000) + 1) / 7);
  }

  function baueMarkenChart() {
    const data = viewOrders();
    const counts = {};
    for (const o of data) {
      const m = (o.marke || 'unbekannt').toUpperCase();
      counts[m] = (counts[m] || 0) + 1;
    }
    const labels = Object.keys(counts);
    const values = Object.values(counts);

    ensureChart('chartMarken', {
      type: 'pie',
      data: {
        labels,
        datasets: [{
          data: values
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  }

  function baueNeuwagenChart() {
    const data = viewOrders();
    let neu = 0, gebraucht = 0;
    for (const o of data) {
      const typ = (o.gwWagen || '').toLowerCase();
      if (typ === 'neuwagen') neu++;
      else if (typ === 'gebrauchtwagen') gebraucht++;
    }
    const sum = neu + gebraucht;

    ensureChart('chartNeuwagen', {
      type: 'doughnut',
      data: {
        labels: ['Neuwagen', 'Gebrauchtwagen'],
        datasets: [{
          data: [neu, gebraucht]
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  }

  function baueZulassungChart() {
    const data = viewOrders();
    let autohaus = 0, kunde = 0, sonst = 0;
    for (const o of data) {
      const z = (o.zulassung || '').toLowerCase();
      if (!z) continue;
      if (z.includes('autohaus')) autohaus++;
      else if (z.includes('kunde')) kunde++;
      else sonst++;
    }

    ensureChart('chartZulassung', {
      type: 'doughnut',
      data: {
        labels: ['Autohaus', 'Kunde', 'Sonstige'],
        datasets: [{
          data: [autohaus, kunde, sonst]
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  }

  function baueFinanzierungChart() {
    const data = viewOrders();
    let mit = 0, ohne = 0;
    for (const o of data) {
      if (o.finanzierung && o.finanzierung.trim().length > 0) mit++;
      else ohne++;
    }

    ensureChart('chartFinanzierung', {
      type: 'doughnut',
      data: {
        labels: ['mit Finanzierung', 'ohne Finanzierung'],
        datasets: [{
          data: [mit, ohne]
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  }

  function baueTopModelleChart() {
    const data = viewOrders();
    const counts = {};
    for (const o of data) {
      const m = (o.modell || '').trim();
      if (!m) continue;
      counts[m] = (counts[m] || 0) + 1;
    }
    const entries = Object.entries(counts)
      .sort((a, b) => b[1] - a[1])
      .slice(0, 3);

    const labels = entries.map(e => e[0]);
    const values = entries.map(e => e[1]);

    ensureChart('chartTopModelle', {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          data: values
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          x: { ticks: { autoSkip: false } },
          y: { beginAtZero: true, precision: 0 }
        }
      }
    });
  }

  function baueTopVerkaeuferChart() {
    const data = viewOrders();
    const counts = {};
    for (const o of data) {
      const v = (o.verkaufer || '').trim();
      if (!v) continue;
      counts[v] = (counts[v] || 0) + 1;
    }
    const entries = Object.entries(counts)
      .sort((a, b) => b[1] - a[1])
      .slice(0, 3);

    const labels = entries.map(e => e[0]);
    const values = entries.map(e => e[1]);

    ensureChart('chartTopVerkaeufer', {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          data: values
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          x: { ticks: { autoSkip: false } },
          y: { beginAtZero: true, precision: 0 }
        }
      }
    });
  }
</script>
</body>
</html>
