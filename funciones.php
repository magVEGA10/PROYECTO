<?php
include "database.php";

function obtenerUsuarios() {
    global $conexion;
    $resultado = $conexion->query("SELECT * FROM usuarios");
    return $resultado;
}

function insertarUsuario($datos) {
    global $conexion;

    $stmt = $conexion->prepare("INSERT INTO usuarios 
    (nombre, apellido, email, telefono, direccion, ciudad, estado, codigo_postal, fecha_nacimiento, genero)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssssss",
        $datos['nombre'],
        $datos['apellido'],
        $datos['email'],
        $datos['telefono'],
        $datos['direccion'],
        $datos['ciudad'],
        $datos['estado'],
        $datos['codigo_postal'],
        $datos['fecha_nacimiento'],
        $datos['genero']
    );

    $stmt->execute();
}

function obtenerUsuario($id){
    global $conexion;
    return $conexion->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();
}

function actualizarUsuario($id, $datos){
    global $conexion;

    $stmt = $conexion->prepare("UPDATE usuarios SET 
    nombre=?, apellido=?, email=?, telefono=?, direccion=?, ciudad=?, estado=?, codigo_postal=?, fecha_nacimiento=?, genero=?
    WHERE id=?");

    $stmt->bind_param("ssssssssssi",
        $datos['nombre'],
        $datos['apellido'],
        $datos['email'],
        $datos['telefono'],
        $datos['direccion'],
        $datos['ciudad'],
        $datos['estado'],
        $datos['codigo_postal'],
        $datos['fecha_nacimiento'],
        $datos['genero'],
        $id
    );

    $stmt->execute();
}

function eliminarUsuario($id){
    global $conexion;
    $conexion->query("DELETE FROM usuarios WHERE id=$id");
}
?>