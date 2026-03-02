<?php
include "includes/funciones.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
}

$id = $_GET['id'];
$usuario = obtenerUsuario($id);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    actualizarUsuario($id, $_POST);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body class="editar">

<div class="container">

<h1>✏ Editar Usuario</h1>

<form method="POST">
    <input type="text" name="nombre" 
           value="<?= $usuario['nombre'] ?>" required>

    <input type="email" name="email" 
           value="<?= $usuario['email'] ?>" required>

    <button type="submit" class="btn btn-edit">
        Actualizar
    </button>
</form>

<br>
<a href="index.php" class="btn btn-primary">Volver</a>

</div>

</body>
</html>