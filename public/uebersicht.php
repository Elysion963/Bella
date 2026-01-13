<?php
require_once __DIR__ . '/../app/lib/auth.php';
require_login();
$user = current_user();
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Übersicht Verkaufsabwicklung</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name='robots' content='noindex, nofollow' />
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      margin: 0;
    }
    header {
      background-color: white;
      border-bottom: 1px solid #dee2e6;
    }
    footer {
      background-color: white;
      width: 100%;
      color: darkgray;
      padding: 5px;
      display: flex;
      text-align: center;
      align-items: center;
      justify-content: center;
      margin-right: 0;
    }
    .nav-title {
      font-size: 1.4rem;
      font-weight: 600;
      margin: 0;
    }
    .nav-subtitle {
      margin: 0;
      font-size: 0.95rem;
      color: #6c757d;
    }
    .top-bar {
      margin-top: 10px;
      display: flex;
      align-items: center;
      width: 100%;
      gap: 10px;
    }
    .view-toggle {
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .schiebebutton-container {
      position: relative;
      width: 260px;
      height: 40px;
      background-color: #e0e0e0;
      border-radius: 20px;
      overflow: hidden;
      font-family: sans-serif;
    }
    .schiebebutton {
      display: flex;
      position: relative;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }
    .schiebebutton .option {
      flex: 1;
      text-align: center;
      line-height: 40px;
      z-index: 2;
      color: #333;
      font-weight: 500;
      transition: color 0.3s;
      user-select: none;
    }
    .schiebebutton .option.active {
      color: white;
    }
    .schiebebutton .slider {
      position: absolute;
      top: 0;
      left: 0;
      width: 50%;
      height: 100%;
      background-color: #0078D7;
      border-radius: 20px;
      transition: left 0.3s;
      z-index: 1;
    }
    .list-container {
      margin-left: 10px;
      margin-right: 10px;
      max-height: calc(100vh - 230px);
      overflow-y: auto;
      padding-right: 6px;
    }
    .grid-header,
    .grid-row {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 10px;
      align-items: center;
      padding: 10px;
      border-bottom: 1px solid #dee2e6;
    }
    .grid-header {
      background-color: #e9ecef;
      position: sticky;
      top: 0;
      z-index: 5;
      font-weight: 600;
    }
    .grid-row:nth-child(even) {
      background-color: #f7f7f7;
    }
    .badge-marke {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .status-circles {
      display: flex;
      flex-wrap: nowrap;
      gap: 4px;
      align-items: center;
    }
    .status-circle {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      border: 1px solid #ccc;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      flex: 0 0 auto;
    }
    .sep {
      width: 1px;
      height: 22px;
      border-left: 1px dashed #999;
      margin: 0 4px;
      flex: 0 0 auto;
    }
    #emptyHint {
      margin-left: 10px;
      margin-top: 8px;
    }
  </style>
</head>
<body>
<header class="py-2 shadow-sm">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <div class="nav-title" id="uebersichtHeader">Übersicht Verkaufsabwicklung</div>
        <p class="nav-subtitle mb-0">Verkaufsabwicklung &amp; Fahrzeugeinkauf</p>
      </div>
      <div class="text-end">
        <div><strong><?= htmlspecialchars($user['full_name']) ?></strong></div>
        <div class="text-muted small">
          <?= htmlspecialchars($user['role_label']) ?> (<?= htmlspecialchars($user['kuerzel']) ?>)
        </div>
        <a class="btn btn-sm btn-outline-secondary mt-1" href="/logout.php">Logout</a>
      </div>
    </div>
  </div>
</header>

<main class="container-fluid mt-3">
  <div class="top-bar flex-wrap">
    <button id="btnNeuVerkauf" class="btn btn-success btn-sm" style="margin-left: 10px;">Neuen Auftrag erstellen</button>
    <button id="btnNeuEinkauf" class="btn btn-outline-success btn-sm">Fahrzeugeinkauf erfassen</button>
    <button class="btn btn-outline-secondary btn-sm" id="btnArchiv" type="button" disabled>Archivierte Aufträge</button>
    <a href="/Dashboard.php" class="btn btn-outline-secondary btn-sm">Dashboard</a>

    <div class="schiebebutton-container">
      <div class="schiebebutton" id="schiebebutton">
        <div class="option active" id="optEinkauf">Fahrzeugeinkauf</div>
        <div class="option" id="optVerkauf">Fahrzeugverkauf</div>
        <div class="slider" id="slider"></div>
      </div>
    </div>

    <div class="ms-auto d-flex align-items-center gap-2" style="margin-right: 10px;">
      <input id="searchInput" type="search" class="form-control form-control-sm"
             placeholder="Auftrag suchen …" style="min-width: 260px;">
    </div>
  </div>

  <hr style="border: 1.5px solid rgb(84, 128, 148); margin-top: 20px; margin-bottom: 20px;">

  <div id="alertBox" class="alert alert-danger d-none" role="alert"></div>

  <div id="liste" class="list-container"></div>
  <div id="emptyHint" class="text-muted small" style="display:none;">Keine Datensätze gefunden.</div>
</main>

<footer>
  <p class="mb-0">© 2025 Drexl + Ziegler GmbH &amp; Co. KG</p>
</footer>

<script>
let aktuelleSicht = 'verkauf';
let cache = {
  verkauf: [],
  einkauf: []
};

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('optVerkauf').addEventListener('click', () => setzeAnsicht('verkauf'));
  document.getElementById('optEinkauf').addEventListener('click', () => setzeAnsicht('einkauf'));
  document.getElementById('btnNeuVerkauf').addEventListener('click', () => {
    window.location.href = '/Interaktives-Formular.php';
  });
  document.getElementById('btnNeuEinkauf').addEventListener('click', () => {
    window.location.href = '/Interaktives-Formular-Fahrzeugeinkauf.php';
  });
  document.getElementById('searchInput').addEventListener('input', () => renderListe());

  setzeAnsicht('verkauf');
});

async function setzeAnsicht(ansicht) {
  aktuelleSicht = ansicht;

  const slider = document.getElementById('slider');
  const optEinkauf = document.getElementById('optEinkauf');
  const optVerkauf = document.getElementById('optVerkauf');
  if (ansicht === 'verkauf') {
    slider.style.left = '50%';
    optEinkauf.classList.remove('active');
    optVerkauf.classList.add('active');
    document.getElementById('uebersichtHeader').textContent = 'Übersicht Verkaufsabwicklung';
  } else {
    slider.style.left = '0%';
    optVerkauf.classList.remove('active');
    optEinkauf.classList.add('active');
    document.getElementById('uebersichtHeader').textContent = 'Übersicht Fahrzeugeinkauf';
  }

  if (cache[ansicht].length === 0) {
    await ladeDaten(ansicht);
  }
  renderListe();
}

async function ladeDaten(ansicht) {
  const url = ansicht === 'verkauf'
    ? '/app/api/orders_list.php'
    : '/app/api/vehicles_list.php';

  try {
    const res = await fetch(url, {credentials: 'include'});
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const payload = await res.json();
    const data = Array.isArray(payload) ? payload : (payload?.data ?? []);
    cache[ansicht] = Array.isArray(data) ? data : [];
    setAlert('');
  } catch (e) {
    console.error(e);
    setAlert('Fehler beim Laden der Daten für ' + ansicht + '.');
    cache[ansicht] = [];
  }
}

function renderListe() {
  const container = document.getElementById('liste');
  const emptyHint = document.getElementById('emptyHint');
  const search = document.getElementById('searchInput').value.toLowerCase().trim();

  let rows = cache[aktuelleSicht] || [];
  if (search) {
    rows = rows.filter(row => {
      const concat = Object.values(row)
        .filter(v => typeof v === 'string')
        .join(' ')
        .toLowerCase();
      return concat.includes(search);
    });
  }

  container.innerHTML = '';

  if (aktuelleSicht === 'verkauf') {
    const header = document.createElement('div');
    header.className = 'grid-header';
    header.innerHTML = `
      <div>Kd.-ID</div>
      <div>Fahrgestellnr.</div>
      <div>Modell</div>
      <div>Kunde</div>
      <div>Verkäufer</div>
      <div>Übergabe</div>
      <div>Prozessstatus</div>
    `;
    container.appendChild(header);

    rows.forEach(row => {
      const prozess = Array.isArray(row.prozessStatus) ? row.prozessStatus.slice(0, 7) : [];
      const rowEl = document.createElement('div');
      rowEl.className = 'grid-row';
      rowEl.style.cursor = 'pointer';
      rowEl.addEventListener('click', () => {
        window.location.href = `/Interaktives-Formular.php?id=${row.id}`;
      });
      rowEl.innerHTML = `
        <div><b>ID ${row.index ?? ''}</b></div>
        <div>${row.fahrgestellnummer ?? ''}</div>
        <div class="badge-marke">${row.marke ? `<img src="/${row.marke}.png" alt="${row.marke}" style="height: 20px;">` : ''}${row.modell ?? ''}</div>
        <div>${row.kundenname ?? ''}</div>
        <div>${row.verkaufer ?? ''}</div>
        <div>${row.uebergabeDatum ?? ''}</div>
        <div class="status-circles">${renderCircles(prozess, true)}</div>
      `;
      container.appendChild(rowEl);
    });
  } else {
    const header = document.createElement('div');
    header.className = 'grid-header';
    header.innerHTML = `
      <div>Fzg.-ID</div>
      <div>Fahrgestellnr.</div>
      <div>Modell</div>
      <div>Ankaufquelle</div>
      <div>Standplatz</div>
      <div>HU</div>
      <div>Prozessstatus</div>
    `;
    container.appendChild(header);

    rows.forEach(row => {
      const prozess = Array.isArray(row.prozessStatus) ? row.prozessStatus.slice(0, 6) : [];
      const ankunftArtMapping = {
        choice: 'Choice',
        wk: 'W&K',
        avis: 'Avis',
        inzahlungnahme: 'Inzahlungnahme',
        gwAnkauf: 'Gebrauchtwagen Ankauf',
        leasingruecklaeufer: 'Leasingrückläufer'
      };
      const ankunftText = ankunftArtMapping[row.ankunftArt] || row.ankunftArt || '';
      const rowEl = document.createElement('div');
      rowEl.className = 'grid-row';
      rowEl.style.cursor = 'pointer';
      rowEl.addEventListener('click', () => {
        window.location.href = `/Interaktives-Formular-Fahrzeugeinkauf.php?id=${row.id}`;
      });
      rowEl.innerHTML = `
        <div><b>ID ${row.index ?? ''}</b></div>
        <div>${row.fahrgestellnummer ?? ''}</div>
        <div class="badge-marke">${row.marke ? `<img src="/${row.marke}.png" alt="${row.marke}" style="height: 20px;">` : ''}${row.modell ?? ''}</div>
        <div>${ankunftText}</div>
        <div>${row.standort ?? ''}</div>
        <div>${row.huDauer ?? ''}</div>
        <div class="status-circles">${renderCircles(prozess, false)}</div>
      `;
      container.appendChild(rowEl);
    });
  }

  emptyHint.style.display = rows.length === 0 ? 'block' : 'none';
}

function renderCircles(prozessStatus, isVerkauf) {
  if (!Array.isArray(prozessStatus)) return '';
  const colors = { 0: 'white', 1: 'red', 2: 'yellow', 3: 'green' };
  const seps = isVerkauf ? [0, 5] : [0, 4];
  return prozessStatus.map((status, idx) => {
    const circle = `<span class="status-circle" style="background-color: ${colors[status] || 'white'}"></span>`;
    const sep = seps.includes(idx) ? '<span class="sep"></span>' : '';
    return circle + sep;
  }).join('');
}

function setAlert(message) {
  const box = document.getElementById('alertBox');
  if (!box) return;
  if (message) {
    box.textContent = message;
    box.classList.remove('d-none');
  } else {
    box.textContent = '';
    box.classList.add('d-none');
  }
}
</script>
</body>
</html>
