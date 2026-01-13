-- Datenbank-Schema für Autohaus-Anwendung
-- Update-Skript für bestehende Installationen ohne Demo-Daten

CREATE TABLE IF NOT EXISTS roles (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  label VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  kuerzel VARCHAR(10) NOT NULL,
  role_id TINYINT UNSIGNED NOT NULL,
  freigabe TINYINT(1) NOT NULL DEFAULT 0,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  index_no INT NOT NULL,
  vin VARCHAR(40) NOT NULL,
  modell VARCHAR(120) NOT NULL,
  kundenname VARCHAR(150) NOT NULL,
  verkaufer VARCHAR(120) NOT NULL,
  kunde_standort VARCHAR(50) NULL,
  nutzung VARCHAR(50) NULL,
  standort VARCHAR(120) NULL,
  marke VARCHAR(50) NULL,
  gw_wagen VARCHAR(50) NULL,
  antrieb VARCHAR(50) NULL,
  hu_dauer VARCHAR(15) NULL,
  uebergabe_datum DATE NULL,
  uebergabe_real DATE NULL,
  finanzierung VARCHAR(60) NULL,
  zahlungsart VARCHAR(60) NULL,
  zulassung VARCHAR(60) NULL,
  kaufvertrag TINYINT(1) NOT NULL DEFAULT 0,
  kaufvertrag_storniert TINYINT(1) NOT NULL DEFAULT 0,
  kaufvertrag_datum DATE NULL,
  kaufvertrag_datei VARCHAR(255) NULL,
  kv_nummer VARCHAR(60) NULL,
  audaris_nummer VARCHAR(60) NULL,
  formel_kunde VARCHAR(60) NULL,
  formel_auftrag VARCHAR(60) NULL,
  aufbereitung VARCHAR(120) NULL,
  generelle_arbeiten TEXT NULL,
  gebraucht_arbeiten TEXT NULL,
  sonstige_arbeiten TEXT NULL,
  inzahlungnahme_wahl VARCHAR(60) NULL,
  nachtrag_text TEXT NULL,
  nachtrag_gesendet_am DATETIME NULL,
  uebergabe_bereit_vu_datum DATE NULL,
  uebergabe_bereit_fa_datum DATE NULL,
  uebergabe_bereit_ta_datum DATE NULL,
  ablage_erledigt_datum DATE NULL,
  prozess_status JSON NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_orders_index (index_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Nachrüstung fehlender Spalten bei bestehenden Installationen
ALTER TABLE orders
  ADD COLUMN IF NOT EXISTS hu_dauer VARCHAR(15) NULL AFTER antrieb,
  ADD COLUMN IF NOT EXISTS uebergabe_real DATE NULL AFTER uebergabe_datum,
  ADD COLUMN IF NOT EXISTS kaufvertrag_storniert TINYINT(1) NOT NULL DEFAULT 0 AFTER kaufvertrag,
  ADD COLUMN IF NOT EXISTS kaufvertrag_datei VARCHAR(255) NULL AFTER kaufvertrag_datum,
  ADD COLUMN IF NOT EXISTS kv_nummer VARCHAR(60) NULL AFTER kaufvertrag_datei,
  ADD COLUMN IF NOT EXISTS audaris_nummer VARCHAR(60) NULL AFTER kv_nummer,
  ADD COLUMN IF NOT EXISTS formel_kunde VARCHAR(60) NULL AFTER audaris_nummer,
  ADD COLUMN IF NOT EXISTS formel_auftrag VARCHAR(60) NULL AFTER formel_kunde,
  ADD COLUMN IF NOT EXISTS sonstige_arbeiten TEXT NULL AFTER gebraucht_arbeiten,
  ADD COLUMN IF NOT EXISTS inzahlungnahme_wahl VARCHAR(60) NULL AFTER sonstige_arbeiten,
  ADD COLUMN IF NOT EXISTS nachtrag_text TEXT NULL AFTER inzahlungnahme_wahl,
  ADD COLUMN IF NOT EXISTS nachtrag_gesendet_am DATETIME NULL AFTER nachtrag_text,
  ADD COLUMN IF NOT EXISTS uebergabe_bereit_vu_datum DATE NULL AFTER nachtrag_gesendet_am,
  ADD COLUMN IF NOT EXISTS uebergabe_bereit_fa_datum DATE NULL AFTER uebergabe_bereit_vu_datum,
  ADD COLUMN IF NOT EXISTS uebergabe_bereit_ta_datum DATE NULL AFTER uebergabe_bereit_fa_datum,
  ADD COLUMN IF NOT EXISTS ablage_erledigt_datum DATE NULL AFTER uebergabe_bereit_ta_datum,
  ADD COLUMN IF NOT EXISTS prozess_status JSON NULL AFTER ablage_erledigt_datum;

CREATE TABLE IF NOT EXISTS order_checklist_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  aufgabe VARCHAR(120) NOT NULL,
  erledigt TINYINT(1) NOT NULL DEFAULT 0,
  datum DATE NULL,
  bearbeiter VARCHAR(10) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_parts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  artikel VARCHAR(255) NOT NULL,
  bestellt_am DATE NULL,
  bei VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS vehicles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  index_no INT NOT NULL,
  vin VARCHAR(40) NOT NULL,
  modell VARCHAR(120) NOT NULL,
  standort VARCHAR(120) NULL,
  marke VARCHAR(50) NULL,
  hu_dauer VARCHAR(15) NULL,
  gw_wagen VARCHAR(50) NULL,
  antrieb VARCHAR(50) NULL,
  b2b_fahrzeug TINYINT(1) NOT NULL DEFAULT 0,
  fahrzeug_bezahlt TINYINT(1) NOT NULL DEFAULT 0,
  fahrzeug_bezahlt_datum DATE NULL,
  verkaufsbereit_datum DATE NULL,
  ankunft_art VARCHAR(60) NULL,
  herkunft VARCHAR(50) NULL,
  einkaufdatum DATE NOT NULL,
  einkaeufer VARCHAR(120) NULL,
  gutachten VARCHAR(60) NULL,
  generelle_arbeiten TEXT NULL,
  sonstige_arbeiten TEXT NULL,
  fahrzeug_datei VARCHAR(255) NULL,
  prozess_status JSON NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_vehicles_index (index_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE vehicles
  ADD COLUMN IF NOT EXISTS herkunft VARCHAR(50) NULL AFTER ankunft_art,
  ADD COLUMN IF NOT EXISTS gutachten VARCHAR(60) NULL AFTER einkaeufer,
  ADD COLUMN IF NOT EXISTS b2b_fahrzeug TINYINT(1) NOT NULL DEFAULT 0 AFTER antrieb,
  ADD COLUMN IF NOT EXISTS fahrzeug_bezahlt TINYINT(1) NOT NULL DEFAULT 0 AFTER b2b_fahrzeug,
  ADD COLUMN IF NOT EXISTS fahrzeug_bezahlt_datum DATE NULL AFTER fahrzeug_bezahlt,
  ADD COLUMN IF NOT EXISTS verkaufsbereit_datum DATE NULL AFTER fahrzeug_bezahlt_datum,
  ADD COLUMN IF NOT EXISTS fahrzeug_datei VARCHAR(255) NULL AFTER sonstige_arbeiten,
  ADD COLUMN IF NOT EXISTS prozess_status JSON NULL AFTER fahrzeug_datei;

CREATE TABLE IF NOT EXISTS vehicle_checklist_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT UNSIGNED NOT NULL,
  aufgabe VARCHAR(120) NOT NULL,
  erledigt TINYINT(1) NOT NULL DEFAULT 0,
  datum DATE NULL,
  bearbeiter VARCHAR(10) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS vehicle_works (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT UNSIGNED NOT NULL,
  arbeit VARCHAR(255) NOT NULL,
  fahrzeugteil VARCHAR(255) NULL,
  bemerkung TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Rollen aktualisieren/ergänzen
INSERT INTO roles (name, label) VALUES
  ('admin', 'Administration'),
  ('verkauf', 'Verkauf'),
  ('dispo', 'Disposition'),
  ('verkaufsleiter', 'Verkaufsleiter'),
  ('verkaeufer', 'Verkäufer'),
  ('verkaufsunterstuetzung', 'Verkaufsunterstützung'),
  ('faktura', 'Faktura'),
  ('techAbwicklung', 'Technische Abwicklung')
ON DUPLICATE KEY UPDATE label = VALUES(label);

-- Produktivnutzer (Passwörter müssen nach Deployment gesetzt werden; initial inaktiv)
INSERT INTO users (username, password_hash, full_name, kuerzel, role_id, freigabe, active) VALUES
  ('cziegler', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Christian Ziegler', 'CZ', (SELECT id FROM roles WHERE name='verkaufsleiter'), 1, 0),
  ('amocnik', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Andreas Mocnik', 'AM', (SELECT id FROM roles WHERE name='verkaufsleiter'), 1, 0),
  ('wmerk', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Wolfgang Merk', 'WM', (SELECT id FROM roles WHERE name='techAbwicklung'), 0, 0),
  ('mmellen', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Michael Mellen', 'MM', (SELECT id FROM roles WHERE name='verkaeufer'), 0, 0),
  ('pschober', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Pascal Schober', 'PS', (SELECT id FROM roles WHERE name='verkaeufer'), 0, 0),
  ('ngraf', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Niko Graf', 'NG', (SELECT id FROM roles WHERE name='verkaeufer'), 0, 0),
  ('mpetersdorff', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Marc von Petersdorff', 'MP', (SELECT id FROM roles WHERE name='verkaeufer'), 0, 0),
  ('prat', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Paul Rat', 'PR', (SELECT id FROM roles WHERE name='verkaeufer'), 0, 0),
  ('apuskas', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Adrian Puskas', 'AP', (SELECT id FROM roles WHERE name='verkaeufer'), 0, 0),
  ('fbeqaj', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Florjan Beqaj', 'FB', (SELECT id FROM roles WHERE name='verkaeufer'), 0, 0),
  ('fmeininger', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Felix Meininger', 'FM', (SELECT id FROM roles WHERE name='verkaeufer'), 0, 0),
  ('nguetschow', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Niklas Gütschow', 'NGÜ', (SELECT id FROM roles WHERE name='verkaufsunterstuetzung'), 0, 0),
  ('fhurler', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Felix Hurler', 'FH', (SELECT id FROM roles WHERE name='verkaufsunterstuetzung'), 0, 0),
  ('akomorowsky', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Anica Komorowsky', 'AK', (SELECT id FROM roles WHERE name='verkaufsunterstuetzung'), 0, 0),
  ('jpizza', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Jennifer Pizza', 'JP', (SELECT id FROM roles WHERE name='verkaufsunterstuetzung'), 0, 0),
  ('mleis', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Michaela Leis', 'ML', (SELECT id FROM roles WHERE name='verkaufsunterstuetzung'), 0, 0),
  ('kkoelbl', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Karin Kölbl', 'KK', (SELECT id FROM roles WHERE name='verkaufsunterstuetzung'), 0, 0),
  ('mfleissner', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Manuel Fleissner', 'MF', (SELECT id FROM roles WHERE name='techAbwicklung'), 0, 0),
  ('dveit', '$2y$12$s67NYpNC8dvneov84c.8F.p3/SHYQjgLBY2F7q3n1jLfC5TOo/EZO', 'Dominik Veit', 'DV', (SELECT id FROM roles WHERE name='techAbwicklung'), 0, 0)
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), kuerzel = VALUES(kuerzel), role_id = VALUES(role_id), freigabe = VALUES(freigabe);

/* DEMO DATA (optional)
   Commented out for production go-live.
   If you want demo data, remove this block comment.

-- Demo-Aufträge für Testzwecke (optional)
INSERT INTO orders (
  index_no, vin, modell, kundenname, verkaufer, kunde_standort, nutzung,
  standort, marke, gw_wagen, antrieb, hu_dauer, uebergabe_datum, uebergabe_real,
  finanzierung, zahlungsart, zulassung, kaufvertrag, kaufvertrag_datum,
  aufbereitung, generelle_arbeiten, gebraucht_arbeiten, prozess_status
) VALUES
  (
    900,
    'WBA9DEMO900123456',
    'BMW i5 eDrive40',
    'Sophie Horizon',
    'AM',
    'inland',
    'privat',
    'TG Nord',
    'BMW',
    'Neuwagen',
    'elektro',
    '2027-03',
    '2025-11-05',
    NULL,
    'BMWBank',
    'BezahlDe',
    'DZ',
    1,
    '2025-10-10',
    'gAufbereitung',
    'Kompletträder montieren, Fahrzeug betanken',
    'Checkliste Auslieferung (Standard)',
    JSON_ARRAY(3,3,2,2,1,1,0,0,0)
  ),
  (
    901,
    'WVWDEMO901765432',
    'ORA Funky Cat 400 GT',
    'Maxine Soleil',
    'PS',
    'euKunde',
    'gewerblich',
    'GW West',
    'ORA',
    'Gebrauchtwagen',
    'hybrid',
    '2026-08',
    '2025-12-12',
    NULL,
    'Santander',
    'Überweisung',
    'kunde',
    1,
    '2025-10-22',
    'kAufbereitung',
    'D+Z Aufkleber anbringen',
    'Keine Arbeiten',
    JSON_ARRAY(3,2,1,0,0,0,0,0,0)
  )
ON DUPLICATE KEY UPDATE
  vin = VALUES(vin), modell = VALUES(modell), kundenname = VALUES(kundenname),
  verkaufer = VALUES(verkaufer), kunde_standort = VALUES(kunde_standort),
  nutzung = VALUES(nutzung), standort = VALUES(standort), marke = VALUES(marke),
  gw_wagen = VALUES(gw_wagen), antrieb = VALUES(antrieb), hu_dauer = VALUES(hu_dauer),
  uebergabe_datum = VALUES(uebergabe_datum), uebergabe_real = VALUES(uebergabe_real),
  finanzierung = VALUES(finanzierung), zahlungsart = VALUES(zahlungsart),
  zulassung = VALUES(zulassung), kaufvertrag = VALUES(kaufvertrag),
  kaufvertrag_datum = VALUES(kaufvertrag_datum), aufbereitung = VALUES(aufbereitung),
  generelle_arbeiten = VALUES(generelle_arbeiten), gebraucht_arbeiten = VALUES(gebraucht_arbeiten),
  prozess_status = VALUES(prozess_status);

INSERT INTO order_checklist_items (order_id, aufgabe, erledigt, datum, bearbeiter)
SELECT o.id, 'kaufvertragGenehmigt', 1, '2025-10-10', 'CZ'
FROM orders o
WHERE o.index_no = 900
  AND NOT EXISTS (
    SELECT 1 FROM order_checklist_items c WHERE c.order_id = o.id AND c.aufgabe = 'kaufvertragGenehmigt'
  );

INSERT INTO order_checklist_items (order_id, aufgabe, erledigt, datum, bearbeiter)
SELECT o.id, 'bezahlDEGesendet', 1, '2025-10-12', 'AM'
FROM orders o
WHERE o.index_no = 900
  AND NOT EXISTS (
    SELECT 1 FROM order_checklist_items c WHERE c.order_id = o.id AND c.aufgabe = 'bezahlDEGesendet'
  );

INSERT INTO order_checklist_items (order_id, aufgabe, erledigt, datum, bearbeiter)
SELECT o.id, 'zahlungseingangFahrzeug', 0, NULL, NULL
FROM orders o
WHERE o.index_no = 900
  AND NOT EXISTS (
    SELECT 1 FROM order_checklist_items c WHERE c.order_id = o.id AND c.aufgabe = 'zahlungseingangFahrzeug'
  );

INSERT INTO order_checklist_items (order_id, aufgabe, erledigt, datum, bearbeiter)
SELECT o.id, 'zulassungBeantragt', 1, '2025-10-18', 'FH'
FROM orders o
WHERE o.index_no = 900
  AND NOT EXISTS (
    SELECT 1 FROM order_checklist_items c WHERE c.order_id = o.id AND c.aufgabe = 'zulassungBeantragt'
  );

INSERT INTO order_checklist_items (order_id, aufgabe, erledigt, datum, bearbeiter)
SELECT o.id, 'gelangenheitErhalten', 0, NULL, NULL
FROM orders o
WHERE o.index_no = 901
  AND NOT EXISTS (
    SELECT 1 FROM order_checklist_items c WHERE c.order_id = o.id AND c.aufgabe = 'gelangenheitErhalten'
  );

INSERT INTO order_checklist_items (order_id, aufgabe, erledigt, datum, bearbeiter)
SELECT o.id, 'finanzierungVerschickt', 0, NULL, NULL
FROM orders o
WHERE o.index_no = 901
  AND NOT EXISTS (
    SELECT 1 FROM order_checklist_items c WHERE c.order_id = o.id AND c.aufgabe = 'finanzierungVerschickt'
  );

INSERT INTO order_checklist_items (order_id, aufgabe, erledigt, datum, bearbeiter)
SELECT o.id, 'zahlungseingangZulassung', 0, NULL, NULL
FROM orders o
WHERE o.index_no IN (900, 901)
  AND NOT EXISTS (
    SELECT 1 FROM order_checklist_items c WHERE c.order_id = o.id AND c.aufgabe = 'zahlungseingangZulassung'
  );

-- Demo-Fahrzeuge für Einkaufstests
INSERT INTO vehicles (
  index_no, vin, modell, standort, marke, hu_dauer, gw_wagen, antrieb,
  ankunft_art, herkunft, einkaufdatum, einkaeufer, generelle_arbeiten,
  sonstige_arbeiten, prozess_status
) VALUES
  (
    800,
    'VFDEMO80012345678',
    'ORA Funky Cat 300 Pro+',
    'GW Lager',
    'ORA',
    '2026-06',
    'Gebrauchtwagen',
    'elektro',
    'choice',
    'Inland',
    '2025-08-21',
    'WM',
    'Instandsetzen gemäß Gutachten',
    'Frontstoßfänger Smart-Repair',
    JSON_ARRAY(3,3,2,2,1,1)
  ),
  (
    801,
    'VFDEMO80187654321',
    'BMW 320d Touring',
    'TG Süd',
    'BMW',
    '2027-01',
    'Neuwagen',
    'hybrid',
    'leasingruecklaeufer',
    'EU-Ausland',
    '2025-09-10',
    'CZ',
    'Keine Arbeit',
    'Bremsen prüfen',
    JSON_ARRAY(3,2,1,1,0,0)
  )
ON DUPLICATE KEY UPDATE
  vin = VALUES(vin), modell = VALUES(modell), standort = VALUES(standort),
  marke = VALUES(marke), hu_dauer = VALUES(hu_dauer), gw_wagen = VALUES(gw_wagen),
  antrieb = VALUES(antrieb), ankunft_art = VALUES(ankunft_art), herkunft = VALUES(herkunft),
  einkaufdatum = VALUES(einkaufdatum), einkaeufer = VALUES(einkaeufer),
  generelle_arbeiten = VALUES(generelle_arbeiten), sonstige_arbeiten = VALUES(sonstige_arbeiten),
  prozess_status = VALUES(prozess_status);

INSERT INTO vehicle_checklist_items (vehicle_id, aufgabe, erledigt, datum, bearbeiter)
SELECT v.id, 'fahrzeugEingekauft', 1, '2025-08-21', 'WM'
FROM vehicles v
WHERE v.index_no = 800
  AND NOT EXISTS (
    SELECT 1 FROM vehicle_checklist_items c WHERE c.vehicle_id = v.id AND c.aufgabe = 'fahrzeugEingekauft'
  );

INSERT INTO vehicle_checklist_items (vehicle_id, aufgabe, erledigt, datum, bearbeiter)
SELECT v.id, 'fahrzeugAngeliefert', 1, '2025-08-28', 'WM'
FROM vehicles v
WHERE v.index_no = 800
  AND NOT EXISTS (
    SELECT 1 FROM vehicle_checklist_items c WHERE c.vehicle_id = v.id AND c.aufgabe = 'fahrzeugAngeliefert'
  );

INSERT INTO vehicle_checklist_items (vehicle_id, aufgabe, erledigt, datum, bearbeiter)
SELECT v.id, 'reparaturAbgeschlossen', 0, NULL, NULL
FROM vehicles v
WHERE v.index_no = 800
  AND NOT EXISTS (
    SELECT 1 FROM vehicle_checklist_items c WHERE c.vehicle_id = v.id AND c.aufgabe = 'reparaturAbgeschlossen'
  );

INSERT INTO vehicle_checklist_items (vehicle_id, aufgabe, erledigt, datum, bearbeiter)
SELECT v.id, 'fahrzeugEingekauft', 1, '2025-09-10', 'CZ'
FROM vehicles v
WHERE v.index_no = 801
  AND NOT EXISTS (
    SELECT 1 FROM vehicle_checklist_items c WHERE c.vehicle_id = v.id AND c.aufgabe = 'fahrzeugEingekauft'
  );

INSERT INTO vehicle_checklist_items (vehicle_id, aufgabe, erledigt, datum, bearbeiter)
SELECT v.id, 'zlbGescannt', 0, NULL, NULL
FROM vehicles v
WHERE v.index_no = 801
  AND NOT EXISTS (
    SELECT 1 FROM vehicle_checklist_items c WHERE c.vehicle_id = v.id AND c.aufgabe = 'zlbGescannt'
  );

*/
