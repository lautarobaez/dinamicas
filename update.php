<?php
include "conexion.php";

$id = $_POST["id"];
$nombre = $_POST["nombre"];
$email = $_POST["email"];

$sql = "UPDATE personas SET nombre='$nombre', email='$email' WHERE id=$id";
$conn->query($sql);

header("Location: index.php");
exit;
?>
