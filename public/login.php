<?php
// public/login.php
require_once __DIR__ . '/../app/lib/auth.php';

if (current_user()) {
    header('Location: /uebersicht.php');
    exit;
}

$error = null;
$token = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf     = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($csrf)) {
        $error = 'Sicherheitsprüfung fehlgeschlagen. Bitte neu versuchen.';
    }

    if ($error === null) {
        if ($username !== '' && $password !== '') {
            $stmt = db()->prepare("
                SELECT id, password_hash
                FROM users
                WHERE username = :u AND active = 1
                LIMIT 1
            ");
            $stmt->execute([':u' => $username]);
            $row = $stmt->fetch();

            if ($row && password_verify($password, $row['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                header('Location: /uebersicht.php');
                exit;
            } else {
                $error = 'Benutzername oder Passwort ist falsch.';
            }
        } else {
            $error = 'Bitte Benutzername und Passwort eingeben.';
        }
    }
}
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Login – Verkaufsabwicklung</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h1 class="h4 mb-3 text-center">D+Z Login</h1>

          <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="post" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
            <div class="mb-3">
              <label class="form-label">Benutzername</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Passwort</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Anmelden</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
