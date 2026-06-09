<?php

include("./querys/conexion.php");

$mensaje = "";

if (isset($_POST['login'])) {

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();
        var_dump($row);
        if ($password == $row['password']) {
            $_SESSION['id_usuario'] = $row['id'];
            $_SESSION['usuario'] = $row['nombre'];

            header("Location: index.php");
            exit();

        } else {
            $mensaje = "Contraseña incorrecta";
        }

    } else {
        $mensaje = "Usuario no encontrado";
    }
}