<?php
require_once("configuration/connection.php");

$email = isset($_GET['email']) ? $_GET['email'] : 'admin@example.com';
$password = isset($_GET['password']) ? $_GET['password'] : 'admin';

echo "<h1>Debug Login</h1>";
echo "Testing Email: " . htmlspecialchars($email) . "<br>";
echo "Testing Password: " . htmlspecialchars($password) . "<br>";

$md5_pass = md5($password);
echo "Calculated MD5: " . $md5_pass . "<br><br>";

// 1. Check if email exists
$query = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($mysqli, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($mysqli));
}

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo "User Found in DB!<br>";
    echo "Stored Email: " . $row['email'] . "<br>";
    echo "Stored Password Hash: " . $row['password'] . "<br>";

    if ($row['password'] == $md5_pass) {
        echo "<h2 style='color:green'>MATCH! Login should work.</h2>";
    }
    else {
        echo "<h2 style='color:red'>MISMATCH! Password incorrect.</h2>";
        echo "The password you entered hashes to: $md5_pass <br>";
        echo "But the database has: " . $row['password'] . "<br>";
    }
}
else {
    echo "<h2 style='color:red'>User NOT found with this email.</h2>";
}
?>
