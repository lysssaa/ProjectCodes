<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "campus_equipment_loan";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";
$msgType = "success";