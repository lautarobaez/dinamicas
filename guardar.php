<?php
include "conexion.php";

$nombre = $_POST["nombre"];
$email = $_POST["email"];

$sql = "INSERT INTO personas (nombre, email) VALUES ('$nombre', '$email')";
$conn->query($sql);

header("Location: index.php");
exit;
?>
