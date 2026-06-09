<?php

include '../querys/conexion.php';

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$stock = $_POST['stock'];
$id_categoria = $_POST['id_categoria'];
$id_proveedor = $_POST['id_proveedor'];
$id_promo = $_POST['id_promo'] ?? 0;
$id_destacado = $_POST['id_destacado'] ?? 0;
$id_ferreteria = $_POST['id_ferreteria'] ?? 0;

if(
    empty($nombre) ||
    empty($descripcion) ||
    empty($precio_compra) ||
    empty($precio_venta) ||
    empty($stock) ||
    empty($id_categoria) ||
    empty($id_proveedor)
){
    die('Todos los campos son obligatorios');
}

$imagenes = $_FILES['imagenes'];

$nombreImagen = '';

if(count($imagenes['name']) > 0){

    $nombreImagen = time().'_'.$imagenes['name'][0];

    move_uploaded_file(
        $imagenes['tmp_name'][0],
        '../img/productos/'.$nombreImagen
    );

}

$sql = "
INSERT INTO productos(
nombre,
descripcion,
precio_compra,
precio_venta,
stock,
id_categoria,
id_proveedor,
imagen,
estado,
promo,
p_destacado,
p_ferretero
)

VALUES(
'$nombre',
'$descripcion',
'$precio_compra',
'$precio_venta',
'$stock',
'$id_categoria',
'$id_proveedor',
'$nombreImagen',
1,
$id_promo,
$id_destacado,
$id_ferreteria
)
";

if(mysqli_query($conn, $sql)){
    header('Location: productos.php');
}else{
    echo "Error: " . mysqli_error($conn);
}

exit;