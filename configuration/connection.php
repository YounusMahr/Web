<?php
/* Database credentials. Assuming you are running MySQL server with default setting (user 'root' with no password) */
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'mightyweb');

/* Attempt to connect to MySQL database */
mysqli_report(MYSQLI_REPORT_STRICT);
try {
    $mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
}
catch (Exception $e) {
    $redirect_url = (file_exists('login.php')) ? 'login.php' : '../login.php';
    header("Location: " . $redirect_url . "?error=connect_error");
    exit;
}

// Check connection
if ($mysqli->connect_error) {
    $redirect_url = (file_exists('login.php')) ? 'login.php' : '../login.php';
    header("Location: " . $redirect_url . "?error=connect_error");
    exit;
}
?>