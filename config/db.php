<?php
$host = "localhost";
$user = "root";          // your DB username
$pass = "";              // your DB password
$db = "clothing_shop";   // new database

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
