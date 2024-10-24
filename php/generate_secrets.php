<?php
function generateSecret($length = 32) {
    return bin2hex(random_bytes($length));
}

$jwtSecret = generateSecret();
$refreshJwtSecret = generateSecret();

echo "JWT_SECRET: $jwtSecret\n";
echo "REFRESH_JWT_SECRET: $refreshJwtSecret\n";
?>
