<?php
include "conexion.php";

$id = $_GET["id"];

$sql = "SELECT * FROM personas WHERE id=$id";
$res = $conn->query($sql);
$fila = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar registro</title>
</head>
<body>

<h2>Editar registro</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $fila['id'] ?>">
    <input type="text" name="nombre" value="<?= $fila['nombre'] ?>" required>
    <input type="email" name="email" value="<?= $fila['email'] ?>" required>
    <button type="submit">Actualizar</button>
</form>

</body>
</html>
