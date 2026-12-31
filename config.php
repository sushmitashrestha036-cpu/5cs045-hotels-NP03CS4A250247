<?php
if (PHP_SAPI === 'cli-server') {
    // php -S on your computer: through the tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // on the server
    $host = 'localhost';
}
$username = "np03cs4a250247";
$password = "DXRmwkLVTXdQ4t";
$dbname = "np03cs4a250247";
