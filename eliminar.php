<?php
include "includes/funciones.php";

if(!isset($_GET['id']) && !isset($_POST['id'])){
    header("Location: index.php");
    exit;
}

// obtener id desde GET o POST
$id = isset($_POST['id']) ? intval($_POST['id']) : intval($_GET['id']);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    eliminarUsuario($id);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Eliminar Usuario</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body class="eliminar">

<div class="container">

<h1>Confirmar Eliminación</h1>

<p>¿Estás seguro que deseas eliminar este usuario?</p>

<form method="POST">
    <!-- enviamos el id oculto -->
    <input type="hidden" name="id" value="<?= $id ?>">

    <button type="submit" class="btn btn-delete">
        Sí, eliminar
    </button>

    <a href="index.php" class="btn btn-primary">
        Cancelar
    </a>
</form>

</div>

</body>
</html>