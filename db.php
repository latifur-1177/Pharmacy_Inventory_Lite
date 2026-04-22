<?php
$conn = new mysqli("localhost", "root", "", "pharmacy_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$host = "localhost";
$user = "root"; // apnar mysql username
$pass = "";     // apnar mysql password
$dbname = "pharmacy_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>