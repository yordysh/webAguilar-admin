<?php
// login_ferreteria.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conexión a base de datos
$host = "localhost";
$user = "root";
$pass = "";
$db = "ferreteria";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}