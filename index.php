<?php include "conexion.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CRUD con PHP y MySQL</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f0f0f0; }
        table { width: 50%; background: white; padding: 10px; border-collapse: collapse; }
        td, th { border: 1px solid #ccc; padding: 10px; }
        form { margin-top: 20px; background: white; padding: 15px; width: 40%; }
        input { width: 100%; padding: 5px; margin-bottom: 10px; }
        button { padding: 8px 15px; }
        a { text-decoration: none; padding: 5px 10px; background: red; color: white; }
    </style>
</head>
<body>

<h2>Gestión de Tabla (MySQL)</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Acciones</th>
    </tr>

    <?php
    $sql = "SELECT * FROM personas";
    $res = $conn->query($sql);

    while ($fila = $res->fetch_assoc()):
    ?>
    <tr>
        <td><?= $fila["id"] ?></td>
        <td><?= $fila["nombre"] ?></td>
        <td><?= $fila["email"] ?></td>
        <td>
            <a href="editar.php?id=<?= $fila['id'] ?>">Editar</a>
            <a href="eliminar.php?id=<?= $fila['id'] ?>">Borrar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h3>Agregar nuevo registro</h3>
<form action="guardar.php" method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Guardar</button>
</form>

</body>
</html>
