<?php
include '../querys/conexion.php';
$totalProductos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM productos"));
$activos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM productos WHERE estado=1"));
$agotados = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM productos WHERE stock<=0"));
$stockbajo = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM productos WHERE stock<=5"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>
<?php include 'partials/sidebar.php'; ?>
<div class="main">
<div class="header-admin">
<h1>Dashboard Inventario</h1>
<input type="text" class="search" placeholder="Buscar productos...">
</div>
<div class="cards">
<div class="card"><h3>Total Productos</h3><p><?php echo $totalProductos['total'] ?? 0; ?></p></div>
<div class="card"><h3>Productos Activos</h3><p><?php echo $activos['total'] ?? 0; ?></p></div>
<div class="card"><h3>Productos Agotados</h3><p><?php echo $agotados['total'] ?? 0; ?></p></div>
<div class="card"><h3>Stock Bajo</h3><p><?php echo $stockbajo['total'] ?? 0; ?></p></div>
</div>
<div class="table-box">
<h2>Resumen de Inventario</h2>
<p>Desde este panel puedes administrar tus productos, activar o desactivar stock y controlar tu inventario de manera moderna y amigable.</p>
</div>
</div>
</body>
</html>
