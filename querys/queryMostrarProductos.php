<?php

// include("../querys/conexion.php");

// $sql = "SELECT p.*, c.nombre AS categoria, pr.nombre AS proveedor
// FROM productos p
// LEFT JOIN categorias c ON c.id = p.id_categoria
// LEFT JOIN proveedores pr ON pr.id = p.id_proveedor
// ORDER BY p.id DESC";
// $resultado = mysqli_query($conn, $sql);
include("../querys/conexion.php");

$sql = "SELECT 

p.*,

c.id AS id_categoria,
c.nombre AS categoria,

pr.id AS id_proveedor,
pr.nombre AS proveedor

FROM productos p

LEFT JOIN categorias c 
ON c.id = p.id_categoria

LEFT JOIN proveedores pr 
ON pr.id = p.id_proveedor

ORDER BY p.id DESC";

$resultado = mysqli_query($conn, $sql);