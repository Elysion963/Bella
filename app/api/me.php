<?php
// app/api/me.php
require_once __DIR__ . '/../lib/http.php';
require_once __DIR__ . '/../lib/auth.php';

$user = require_login(false);

json_response([
    'success' => true,
    'data'    => [
        'id'         => (int)$user['id'],
        'username'   => $user['username'],
        'name'       => $user['full_name'],
        'kuerzel'    => $user['kuerzel'],
        'rolle'      => $user['role_name'],
        'rolleLabel' => $user['role_label'],
        'freigabe'   => (int)$user['freigabe'],
    ],
]);
