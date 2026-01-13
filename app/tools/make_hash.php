<?php
// app/tools/make_hash.php
// Usage: php app/tools/make_hash.php 'myPassword'
if (PHP_SAPI !== 'cli') {
    echo "This script must be run from CLI.\n";
    exit(1);
}
$pw = $argv[1] ?? '';
if ($pw === '') {
    echo "Usage: php app/tools/make_hash.php 'myPassword'\n";
    exit(1);
}
echo password_hash($pw, PASSWORD_BCRYPT) . "\n";
