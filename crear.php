<?php
include "includes/funciones.php";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    insertarUsuario($_POST);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="build/css/styles.css">
    <script src="build/js/validations.js"></script>
</head>
<body class="crear">

<div class="container">

<h1> Crear Usuario</h1>

<form method="POST" onsubmit="return validarFormulario()">

    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="apellido" placeholder="Apellido" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="telefono" placeholder="Teléfono" required>
    <input type="text" name="direccion" placeholder="Dirección">
    <input type="text" name="ciudad" placeholder="Ciudad">
    <input type="text" name="estado" placeholder="Estado">
    <input type="text" name="codigo_postal" placeholder="Código Postal">
    <input type="date" name="fecha_nacimiento">
    <input type="text" name="genero" placeholder="Género">

    <button type="submit" class="btn btn-primary">
        Guardar
    </button>

</form>

<br>
<a href="index.php" class="btn">Volver</a>

</div>

</body>
</html>