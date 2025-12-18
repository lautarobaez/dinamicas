<?php
$host = "localhost";
$usuario = "root";   // tu usuario
$clave = "";         // tu contraseña (si usas XAMPP dejar vacío)
$bd = "crud_php";

$conn = new mysqli($host, $usuario, $clave, $bd);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
