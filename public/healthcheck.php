<?php
require_once __DIR__ . '/../app/lib/http.php';
require_once __DIR__ . '/../app/lib/auth.php';
require_login();

header('Content-Type: text/html; charset=utf-8');

$pdo = db();

function table_exists(PDO $pdo, string $table): bool {
    $stmt = $pdo->prepare("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t LIMIT 1");
    $stmt->execute([':t' => $table]);
    return (bool)$stmt->fetchColumn();
}

$tables = [
    'users',
    'vehicles',
    'orders',
    'vehicle_checklist_items',
    'order_checklist_items',
    'order_parts',
    'vehicle_works',
];

$version = $pdo->query('SELECT VERSION()')->fetchColumn();
?><!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Healthcheck</title>
  <meta name="robots" content="noindex,nofollow" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h1 class="h4 mb-3">Healthcheck</h1>
  <div class="mb-3">
    <div><b>PHP:</b> <?= htmlspecialchars(PHP_VERSION) ?></div>
    <div><b>DB:</b> <?= htmlspecialchars((string)$version) ?></div>
  </div>

  <h2 class="h6">Benötigte Tabellen</h2>
  <table class="table table-sm">
    <thead><tr><th>Tabelle</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($tables as $t): ?>
      <?php $ok = table_exists($pdo, $t); ?>
      <tr>
        <td><?= htmlspecialchars($t) ?></td>
        <td><?= $ok ? '<span class="text-success">OK</span>' : '<span class="text-danger">FEHLT</span>' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <div class="alert alert-warning">
    <b>Wenn order_parts oder vehicle_works fehlt:</b> spiele das DB-Update ein.<br>
    MySQL: <code>app/db_update_mysql.sql</code> &nbsp;|&nbsp; MariaDB: <code>app/db_update.sql</code>
  </div>

  <a class="btn btn-secondary btn-sm" href="/uebersicht.php">Zurück zur Übersicht</a>
</body>
</html>
