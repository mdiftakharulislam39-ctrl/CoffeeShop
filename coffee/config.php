<?php
// config.php
// Update these with your DB credentials
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';        // set your MySQL password
$db_name = 'coffee_shop';

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}

// start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
