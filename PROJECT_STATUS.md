# Projektstatus und DB-Hinweise

## Fertigstellungsgrad
Aktuell sind alle im Template vorgesehenen Felder für Fahrzeugverkauf und -einkauf implementiert, persistiert und werden beim Öffnen zur Bearbeitung wieder befüllt. Offene Restarbeit besteht nur in finaler Abnahme/Abstimmung durch Fachbereiche (z. B. ob alle Checklistenpunkte wie gewünscht priorisiert werden). Geschätzter Fertigstellungsgrad: **~99–100 %** (Go-Live ready, siehe Smoke-Test).

## Welche SQL-Datei ausführen?
- **Bestehende Datenbank aktualisieren:**
  - **MariaDB (empfohlen):** `app/db_update.sql`
  - **MySQL (kompatibel):** `app/db_update_mysql.sql` (kein `ADD COLUMN IF NOT EXISTS`, läuft auch auf älteren MySQL-Versionen)
- **Neue Datenbank aufsetzen:** `app/schema.sql`

> Hinweis: Demo-Daten sind in den SQL-Dateien standardmäßig **deaktiviert** (auskommentiert), damit Produktiv-Deployments sauber bleiben.

> Hinweis: Beide Skripte enthalten identische Tabellen- und Musterdaten-Definitionen; `db_update.sql` ist inkrementell, `schema.sql` ist die Vollversion.

## Neue Migrationen (Teile/Arbeiten + Nachtrag)
- Neue Tabellen für dynamische Tabellen:
  - `order_parts` (Bestellte Teile je Auftrag)
  - `vehicle_works` (Durchgeführte Arbeiten je Fahrzeug)
- Neue Spalte in `orders`: `nachtrag_gesendet_am` (DATETIME) für den Nachtrag-Versandzeitpunkt.
- Für bestehende Installationen reicht das Ausführen von `app/db_update.sql` (legt Tabellen/Spalte an).
- Hinweis: Es gibt derzeit kein `vehicle_delete.php`-Endpoint; Löschungen erfolgen nur über DB/Tools oder müssten separat ergänzt werden.

## Upload-Hinweise (Betrieb)
- Upload-Verzeichnis: `public/uploads` muss durch den Webserver beschreibbar sein (z. B. `chmod 775 public/uploads` + passender Owner/Group).
- PHP-Ini (Beispiele):
  - `upload_max_filesize = 10M`
  - `post_max_size = 12M`
- Server-Sicherheit: Script-Ausführung im Upload-Verzeichnis deaktivieren.
  - Apache (`public/uploads/.htaccess`):
    ```
    php_flag engine off
    Options -Indexes
    <FilesMatch "\.(php|phtml|phar)$">
      Deny from all
    </FilesMatch>
    ```
  - Nginx (Server-Block):
    ```
    location ^~ /uploads/ {
      types { }
      default_type application/octet-stream;
      add_header X-Content-Type-Options "nosniff";
      autoindex off;
      try_files $uri =404;
    }
    ```
