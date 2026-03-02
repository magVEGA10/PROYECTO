<?php
$conexion = new mysqli("localhost", "root", "", "proyecto_web");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>