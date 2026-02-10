<?php
require_once("../configuration/connection.php");

echo "<h1>Debug Info</h1>";

// 1. Check database for App Configuration
$query = "SELECT * FROM `app_settings` WHERE `key` = 'appconfiguration'";
$result = mysqli_query($mysqli, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo "<h3>Database (appconfiguration):</h3>";
    echo "<pre>" . print_r(json_decode($row['value'], true), true) . "</pre>";
}
else {
    echo "<p>App Configuration not found in DB.</p>";
}

// 2. Check filesystem for app_logo.png
$file = '../upload/app_logo.png';
echo "<h3>Filesystem:</h3>";
if (file_exists($file)) {
    echo "<p>File: $file</p>";
    echo "<p>Size: " . filesize($file) . " bytes</p>";
    echo "<p>Last Modified: " . date("Y-m-d H:i:s", filemtime($file)) . "</p>";
}
else {
    echo "<p>File $file does not exist.</p>";
}

// 3. Check current server time
echo "<h3>Server Context:</h3>";
echo "<p>Current Time: " . date("Y-m-d H:i:s", time()) . " (" . time() . ")</p>";
echo "<p>HTTP_REFERER: " . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'Not Set') . "</p>";
echo "<p>PHP User: " . get_current_user() . "</p>";

?>
