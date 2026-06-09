<div class="modal fade" id="modalProducto" tabindex="-1">

        <div class="modal-dialog modal-xl">

            <div class="modal-content">

                <form id="formProducto" action="producto-guardar.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="idProducto">
                    <div class="modal-header">

                        <h5 class="modal-title">
                            Nuevo Producto
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                    </div>

                    <div class="modal-body">

                        <div class="row">

                            <!-- NOMBRE -->

                            <div class="col-md-6 mb-3">

                                <label>Nombre</label>

                                <input type="text" id="nombre" name="nombre" class="form-control" required>

                            </div>

                            <!-- STOCK -->

                            <div class="col-md-6 mb-3">

                                <label>Stock</label>

                                <input type="number" id="stock" name="stock" class="form-control" required>

                            </div>

                            <!-- PRECIO COMPRA -->

                            <div class="col-md-6 mb-3">

                                <label>Precio Compra</label>

                                <input type="number" step="0.01" id="precio_compra" name="precio_compra"
                                    class="form-control" required>

                            </div>

                            <!-- PRECIO VENTA -->

                            <div class="col-md-6 mb-3">

                                <label>Precio Venta</label>

                                <input type="number" step="0.01" id="precio_venta" name="precio_venta"
                                    class="form-control" required>

                            </div>

                            <!-- CATEGORIA -->

                            <div class="col-md-6 mb-3">

                                <label>Categoría</label>

                                <select name="id_categoria" id="id_categoria" class="form-select" required>

                                    <option value="">
                                        Seleccionar
                                    </option>

                                    <?php
                                    $categorias = mysqli_query(
                                        $conn,
                                        "SELECT * FROM categorias"
                                    );

                                    while ($cat = mysqli_fetch_assoc($categorias)) {
                                        ?>

                                        <option value="<?php echo $cat['id']; ?>">

                                            <?php echo $cat['nombre']; ?>

                                        </option>

                                    <?php } ?>

                                </select>

                            </div>

                            <!-- PROVEEDOR -->

                            <div class="col-md-6 mb-3">

                                <label>Proveedor</label>

                                <select id="id_proveedor" name="id_proveedor" class="form-select" required>

                                    <option value="">
                                        Seleccionar
                                    </option>

                                    <?php
                                    $proveedores = mysqli_query(
                                        $conn,
                                        "SELECT * FROM proveedores"
                                    );

                                    while ($pro = mysqli_fetch_assoc($proveedores)) {
                                        ?>

                                        <option value="<?php echo $pro['id']; ?>">

                                            <?php echo $pro['nombre']; ?>

                                        </option>

                                    <?php } ?>

                                </select>

                            </div>

                            <!-- ACTIVAR PROMO -->

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Activar Promo
                                </label>

                                <div class="form-check form-switch">

                                    <input class="form-check-input" type="checkbox" id="promo" name="id_promo"
                                        value="1">

                                    <label class="form-check-label" for="promo">
                                        Promoción activa
                                    </label>
                                </div>
                            </div>

                            <!-- ACTIVAR DESTACADO -->

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Activar Destacado
                                </label>

                                <div class="form-check form-switch">

                                    <input class="form-check-input" type="checkbox" id="destacado" name="id_destacado"
                                        value="1">

                                    <label class="form-check-label" for="destacado">
                                        Destacado activa
                                    </label>
                                </div>
                            </div>

                            <!-- ACTIVAR FERRETERIA -->

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Activar Ferreteria
                                </label>

                                <div class="form-check form-switch">

                                    <input class="form-check-input" type="checkbox" id="ferreteria" name="id_ferreteria"
                                        value="1">

                                    <label class="form-check-label" for="ferreteria">
                                        Ferreteria activa
                                    </label>
                                </div>
                            </div>

                            <!-- DESCRIPCION -->

                            <div class="col-12 mb-3">

                                <label>Descripción</label>

                                <textarea id="descripcion" name="descripcion" class="form-control" rows="4"
                                    required></textarea>

                            </div>

                            <!-- IMAGENES -->

                            <div class="col-12 mb-3">

                                <label>Imágenes (Máximo 3)</label>

                                <input type="file" name="imagenes[]" id="imagenes" class="form-control" accept="image/*"
                                    multiple>

                            </div>

                            <!-- PREVIEW -->

                            <div class="col-12">

                                <div id="previewImagenes" class="preview-container"></div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                            Cancelar

                        </button>

                        <button type="submit" class="btn btn-primary">

                            Guardar Producto

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>