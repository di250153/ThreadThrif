<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "db_threadthrif";

$conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("Sambungan gagal: " . $conn->connect_error);
}
?>