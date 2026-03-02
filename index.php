<?php
include "includes/funciones.php";
$usuarios = obtenerUsuarios();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Listado de Usuarios</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body class="home">

<div class="container">

<h1>Usuarios</h1>

<a href="crear.php" class="btn btn-primary">+ Crear Usuario</a>

<table>
    <tr>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Acciones</th>
    </tr>

<?php while($usuario = $usuarios->fetch_assoc()): ?>
    <tr>
        <td><?= $usuario['nombre'] ?></td>
        <td><?= $usuario['email'] ?></td>
        <td><?= $usuario['telefono'] ?></td>
        <td>
            <a href="editar.php?id=<?= $usuario['id'] ?>" class="btn btn-edit">Editar</a>
            <a href="eliminar.php?id=<?= $usuario['id'] ?>" class="btn btn-delete">Eliminar</a>
        </td>
    </tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>