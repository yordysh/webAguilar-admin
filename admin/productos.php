<?php

include '../querys/queryMostrarProductos.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos</title>

    <link rel="stylesheet" href="css/admin.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
</head>

<body>

    <?php include 'partials/sidebar.php'; ?>

    <div class="main">

        <!-- HEADER -->
        <div class="header-admin">

            <div>
                <h1>Administrar Productos</h1>
                <p>Gestiona el inventario de la tienda</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProducto"
                onclick="limpiarFormulario()"> <i class="fa-solid fa-plus"></i>
                Nuevo Producto</button>


        </div>

        <!-- ESTADISTICAS -->
        <div class="cards-admin">

            <div class="card-admin">
                <i class="fa-solid fa-box"></i>
                <div>
                    <h3>Total Productos</h3>
                    <span>
                        <?php echo mysqli_num_rows($resultado); ?>
                    </span>
                </div>
            </div>

            <div class="card-admin warning">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    <h3>Stock Bajo</h3>
                    <span>
                        <?php
                        $bajo = mysqli_query(
                            $conn,
                            "SELECT * FROM productos WHERE stock <= 5"
                        );

                        echo mysqli_num_rows($bajo);
                        ?>
                    </span>
                </div>
            </div>

            <div class="card-admin success">
                <i class="fa-solid fa-circle-check"></i>
                <div>
                    <h3>Activos</h3>
                    <span>
                        <?php
                        $activos = mysqli_query(
                            $conn,
                            "SELECT * FROM productos WHERE estado = 1"
                        );

                        echo mysqli_num_rows($activos);
                        ?>
                    </span>
                </div>
            </div>

        </div>

        <!-- TABLA -->
        <div class="table-box">
            <table id="tablaProductos" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Compra</th>
                        <th>Venta</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>

                        <tr>

                            <td>
                                #<?php echo $row['id']; ?>
                            </td>

                            <td>

                                <?php if ($row['imagen'] != '') { ?>

                                    <img src="../img/productos/<?php echo $row['imagen']; ?>" class="img-product">

                                <?php } else { ?>

                                    <div class="img-empty">
                                        <i class="fa-solid fa-image"></i>
                                    </div>

                                <?php } ?>

                            </td>

                            <td>

                                <div class="product-info">

                                    <strong>
                                        <?php echo $row['nombre']; ?>
                                    </strong>

                                    <small>
                                        <?php echo substr($row['descripcion'], 0, 50); ?>
                                    </small>

                                </div>

                            </td>

                            <td>
                                <?php echo $row['categoria']; ?>
                            </td>

                            <td>
                                <?php echo $row['proveedor']; ?>
                            </td>

                            <td>
                                S/ <?php echo number_format($row['precio_compra'], 2); ?>
                            </td>

                            <td>
                                <strong>
                                    S/ <?php echo number_format($row['precio_venta'], 2); ?>
                                </strong>
                            </td>

                            <td>

                                <?php if ($row['stock'] <= 5) { ?>

                                    <span class="badge warning">
                                        <?php echo $row['stock']; ?>
                                    </span>

                                <?php } else { ?>

                                    <span class="badge stock">
                                        <?php echo $row['stock']; ?>
                                    </span>

                                <?php } ?>

                            </td>

                            <td>

                                <?php if ($row['estado'] == 1) { ?>

                                    <span class="badge success">
                                        Activo
                                    </span>

                                <?php } else { ?>

                                    <span class="badge danger">
                                        Desactivado
                                    </span>

                                <?php } ?>

                            </td>

                            <td>

                                <div class="actions">

                                    <a href="#" class="btn-action edit btnEditar" data-id="<?php echo $row['id']; ?>"
                                        data-nombre="<?php echo $row['nombre']; ?>"
                                        data-imagen="<?php echo $row['imagen']; ?>"
                                        data-stock="<?php echo $row['stock']; ?>"
                                        data-precio_compra="<?php echo $row['precio_compra']; ?>"
                                        data-precio_venta="<?php echo $row['precio_venta']; ?>"
                                        data-descripcion="<?php echo $row['descripcion']; ?>"
                                        data-categoria="<?php echo $row['id_categoria']; ?>"
                                        data-proveedor="<?php echo $row['id_proveedor']; ?>"
                                        data-promo="<?php echo $row['promo']; ?>"
                                        data-destacado="<?php echo $row['p_destacado']; ?>"
                                        data-ferreteria="<?php echo $row['p_ferretero']; ?>" data-bs-toggle="modal"
                                        data-bs-target="#modalProducto">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>
                                    <a href="producto-estado.php?id=<?php echo $row['id']; ?>"
                                        class="btn-action <?php echo ($row['estado'] == 1) ? 'btn-warning' : 'btn-success'; ?>"
                                        onclick="return confirm('¿Desea cambiar el estado del producto?');">
                                        <i class="fa-solid fa-power-off"></i>
                                    </a>
                                </div>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>
    <!-- MODAL PRODUCTO -->

    <?php require 'modal-producto.php'; ?>
    <?php require 'modal-imagen.php'; ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
        document.getElementById('modalProducto').addEventListener('show.bs.modal', function () {

            if (document.getElementById('idProducto').value === '') {
                document.getElementById('formProducto').action = 'producto-guardar.php';
            }

        });
    </script>
    <script>

        $(document).ready(function () {

            $('#tablaProductos').DataTable({

                responsive: false,
                scrollX: true,

                language: {

                    lengthMenu: "Mostrar _MENU_ registros",

                    zeroRecords: "No se encontraron productos",

                    info: "Mostrando _START_ a _END_ de _TOTAL_ productos",

                    infoEmpty: "No hay registros disponibles",

                    infoFiltered: "(filtrado de _MAX_ registros)",

                    search: "Buscar:",

                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "→",
                        previous: "←"
                    }

                },

                pageLength: 10,

                ordering: true

            });

        });

    </script>
    <script>

        document.getElementById('imagenes').addEventListener('change', function (e) {

            const preview = document.getElementById('previewImagenes');

            preview.innerHTML = '';

            const archivos = e.target.files;

            if (archivos.length > 3) {

                alert('Solo puedes subir máximo 3 imágenes');

                e.target.value = '';

                return;

            }

            for (let i = 0; i < archivos.length; i++) {

                const reader = new FileReader();

                reader.onload = function (event) {

                    preview.innerHTML += `
            
            <div class="preview-item">

                <img src="${event.target.result}">

            </div>

            `;

                }

                reader.readAsDataURL(archivos[i]);

            }

        });


        // VALIDACION

        document.getElementById('formProducto')
            .addEventListener('submit', function (e) {

                const form = e.target;

                if (!form.checkValidity()) {

                    e.preventDefault();

                    alert('Todos los campos son obligatorios');

                }

            });


    </script>
    <script>

        document.querySelectorAll('.btnEditar').forEach(boton => {

            boton.addEventListener('click', function () {

                // TITULO
                document.querySelector('.modal-title').innerText = 'Editar Producto';

                // ACTION
                document.getElementById('formProducto').action = 'producto-editar.php';

                // ID
                document.getElementById('idProducto').value = this.dataset.id;

                // CAMPOS
                document.getElementById('nombre').value = this.dataset.nombre;
                document.getElementById('stock').value = this.dataset.stock;
                document.getElementById('precio_compra').value = this.dataset.precio_compra;
                document.getElementById('precio_venta').value = this.dataset.precio_venta;
                document.getElementById('descripcion').value = this.dataset.descripcion;

                // SELECT
                document.getElementById('id_categoria').value = this.dataset.categoria;
                document.getElementById('id_proveedor').value = this.dataset.proveedor;

                // CHECKBOX
                document.getElementById('promo').checked = this.dataset.promo == 1;
                document.getElementById('destacado').checked = this.dataset.destacado == 1;
                document.getElementById('ferreteria').checked = this.dataset.ferreteria == 1;

                const preview = document.getElementById('previewImagenes');

                preview.innerHTML = '';

                if (this.dataset.imagen) {

                    preview.innerHTML = `
                        <div class="preview-item">
                            <img src="../img/productos/${this.dataset.imagen}"
                            style="width:120px;height:120px;object-fit:cover;">
                        </div>
                    `;
                }

            });

        });



    </script>

    <script>

        function limpiarFormulario() {

            document.getElementById('formProducto').reset();

            document.getElementById('idProducto').value = '';

            document.querySelector('.modal-title').innerText = 'Nuevo Producto';

            document.getElementById('formProducto').action = 'producto-guardar.php';

            document.getElementById('previewImagenes').innerHTML = '';
        }

    </script>

    <script>
        document.addEventListener('click', function (e) {

            if (e.target.matches('.preview-item img')) {

                document.getElementById('imagenGrande').src = e.target.src;

                const modal = new bootstrap.Modal(
                    document.getElementById('modalImagen')
                );

                modal.show();
            }

        });
    </script>
</body>

</html>