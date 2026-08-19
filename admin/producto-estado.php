<?php

//include '../querys/conexion.php';
include '../querys/conexion.php';

if (isset($_GET['id'])) {

    $id = (int)$_GET['id'];

    // Obtener el estado actual
    $sql = "SELECT estado FROM productos WHERE id = $id";
    $resultado = mysqli_query($conn, $sql);

    if ($fila = mysqli_fetch_assoc($resultado)) {

        // Cambiar el estado
        $nuevoEstado = ($fila['estado'] == 1) ? 0 : 1;

        mysqli_query($conn, "UPDATE productos
                             SET estado = $nuevoEstado
                             WHERE id = $id");
    }
}

header("Location: productos.php");
exit;