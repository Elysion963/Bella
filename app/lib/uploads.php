<?php
// app/lib/uploads.php

function store_upload(string $field, string $prefix, ?string $existingPath = null): ?string
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return $existingPath;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        json_response(['success' => false, 'error' => 'upload_failed'], 400);
    }

    $maxBytes = 10 * 1024 * 1024;
    if (!isset($_FILES[$field]['size']) || $_FILES[$field]['size'] <= 0 || $_FILES[$field]['size'] > $maxBytes) {
        json_response(['success' => false, 'error' => 'upload_invalid_size'], 400);
    }

    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    $original = $_FILES[$field]['name'] ?? '';
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if ($ext === '' || !in_array($ext, $allowed, true)) {
        json_response(['success' => false, 'error' => 'upload_invalid_type'], 400);
    }

    $tmpName = $_FILES[$field]['tmp_name'] ?? '';
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $tmpName !== '' ? $finfo->file($tmpName) : '';
    $allowedMimes = [
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png' => ['image/png', 'image/x-png'],
        'pdf' => ['application/pdf', 'application/x-pdf'],
    ];
    $validMimes = $allowedMimes[$ext] ?? [];
    if ($mime === '' || !in_array($mime, $validMimes, true)) {
        json_response(['success' => false, 'error' => 'upload_invalid_type'], 400);
    }

    $uploadDir = dirname(__DIR__, 3) . '/public/uploads';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            json_response(['success' => false, 'error' => 'upload_failed'], 500);
        }
    }

    $filename = sprintf('%s_%s.%s', $prefix, bin2hex(random_bytes(8)), $ext);
    $target = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
        json_response(['success' => false, 'error' => 'upload_failed'], 400);
    }

    return '/uploads/' . $filename;
}
