<?php

include '../querys/conexion.php';

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$stock = $_POST['stock'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$descripcion = $_POST['descripcion'];
$id_categoria = $_POST['id_categoria'];
$id_proveedor = $_POST['id_proveedor'];

$id_promo = isset($_POST['id_promo']) ? 1 : 0;
$id_destacado = isset($_POST['id_destacado']) ? 1 : 0;
$id_ferreteria = isset($_POST['id_ferreteria']) ? 1 : 0;

/*
|--------------------------------------------------------------------------
| Obtener imagen actual
|--------------------------------------------------------------------------
*/
$sqlImagen = "SELECT imagen FROM productos WHERE id = $id";
$resultadoImagen = mysqli_query($conn, $sqlImagen);
$producto = mysqli_fetch_assoc($resultadoImagen);

$imagen = $producto['imagen'];

/*
|--------------------------------------------------------------------------
| Si seleccionó nueva imagen
|--------------------------------------------------------------------------
*/
if (
    isset($_FILES['imagenes']) &&
    !empty($_FILES['imagenes']['name'][0])
) {

    $imagen = time() . "_" . $_FILES['imagenes']['name'][0];

    move_uploaded_file(
        $_FILES['imagenes']['tmp_name'][0],
        "../img/productos/" . $imagen
    );
}

/*
|--------------------------------------------------------------------------
| Actualizar producto
|--------------------------------------------------------------------------
*/
$sql = "UPDATE productos SET

nombre = '$nombre',
stock = '$stock',
precio_compra = '$precio_compra',
precio_venta = '$precio_venta',
descripcion = '$descripcion',
id_categoria = '$id_categoria',
id_proveedor = '$id_proveedor',
promo = '$id_promo',
p_destacado = '$id_destacado',
p_ferretero = '$id_ferreteria',
imagen = '$imagen'

WHERE id = '$id'";

if (mysqli_query($conn, $sql)) {

    header("Location: productos.php");
    exit;

} else {

    echo "Error al actualizar:<br>";
    echo mysqli_error($conn);
}