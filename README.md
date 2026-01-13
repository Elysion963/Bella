# Autohaus Projektüberblick

Dieser Stand entspricht dem produktiven Aufbau ohne Demo-Aufträge oder Demo-Fahrzeuge.

> Hinweis: Demo-Blöcke in den SQL-Dateien sind **auskommentiert** und laufen nicht automatisch auf Produktivsystemen.

## Wichtige Punkte
- **Nutzer & Rollen**: In `app/schema.sql` und `app/db_update.sql` werden nur die realen Rollen/Nutzer angelegt. Die Konten sind standardmäßig **deaktiviert** und besitzen Platzhalter-Hashes (kein bekanntes Passwort). Für den Live-Betrieb bitte die gewünschten Konten aktivieren und Passwörter setzen.
- **Datenbankaufbau**:
  - Neu-Installation: `app/schema.sql` ausführen.
  - Bestehende Installation:
    - MariaDB: `app/db_update.sql` ausführen
    - MySQL: `app/db_update_mysql.sql` ausführen (kompatibel ohne `ADD COLUMN IF NOT EXISTS`)
- **Gleichstand Schema/Update**: Beide Skripte besitzen identische Tabellen (inkl. `herkunft` bei Fahrzeugen) und unterscheiden sich nur dadurch, dass `db_update.sql` bestehende Installationen per `ALTER` nachzieht.
- **Formulare**: Die Einkaufs- und Verkaufsformulare laden und speichern alle Felder inkl. Checklisten; bestehende Datensätze können geöffnet und bearbeitet werden.
- **Übersicht/Dashboard**: Rollenbezogene KPIs/To-dos greifen auf `orders_list.php` zurück und zeigen nur die für die jeweilige Rolle freigegebenen Aufgaben.

## Warum die jüngsten Änderungen notwendig waren
- **Sicherheit**: Alle Login- und Speicher-Endpunkte verlangen jetzt gültige CSRF-Tokens und nutzen konsequent vorbereitete Statements, damit Sitzungen nicht gekapert und Eingaben nicht injiziert werden können.
- **Datenkonsistenz**: Felder und Schlüssel richten sich streng nach dem DB-Schema (z. B. `vin`, `uebergabe_datum`, `hu_dauer`), wodurch Laden/Speichern und Dashboard-Auswertungen dieselben Namen verwenden.
- **Checklisten-Synchronität**: Formular, APIs und Dashboard teilen sich eine einheitliche Aufgabenliste samt Alias-Auflösung, damit erledigte Schritte überall gleich angezeigt werden.

## Login-Hinweis
Standard-Passwörter werden nicht mehr mitgeliefert. Setze für jedes Konto im Feld `password_hash` ein eigenes bcrypt-Hash und aktiviere das Konto über `active = 1`.


## Nutzer anlegen / Passwörter setzen (Pflicht vor Go-Live)
- In `app/schema.sql` und `app/db_update.sql` sind Beispiel-Nutzer enthalten, **aber standardmäßig inaktiv (active=0)**.
- Setze vor dem ersten Login für mindestens einen Nutzer ein eigenes Passwort-Hash und aktiviere das Konto.
- Hash erzeugen (auf dem Server): `php app/tools/make_hash.php 'DEIN_PASSWORT'`
- Beispiel-Update (SQL): `UPDATE users SET password_hash='<HASH>', active=1 WHERE username='cziegler';`
