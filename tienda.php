<?php
$page_title = 'Tienda';
include 'includes/header.php';

// Get category filter
$categoria = isset($_GET['categoria']) ? $_GET['categoria'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Nuestra Tienda</h1>
            <div class="breadcrumb">
                <a href="index.php">Inicio</a>
                <span>/</span>
                <span>Tienda</span>
                <?php if ($categoria): ?>
                <span>/</span>
                <span><?php echo ucfirst(str_replace('-', ' ', $categoria)); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Store Layout -->
    <div class="container">
        <div class="store-layout">
            <!-- Sidebar -->
            <aside class="store-sidebar">
                <h3 class="sidebar-title">Categorías</h3>
                <ul class="category-list">
                    <li><a href="tienda.php?categoria=electricidad"><span>Electricidad e Iluminación</span><span class="count">25</span></a></li>
                    <li><a href="tienda.php?categoria=ferreteria"><span>Ferretería</span><span class="count">18</span></a></li>
                    <li><a href="tienda.php?categoria=galvanizados"><span>Galvanizados</span><span class="count">42</span></a></li>
                    <li><a href="tienda.php?categoria=gasfiteria"><span>Gasfitería</span><span class="count">35</span></a></li>
                    <li><a href="tienda.php?categoria=herramientas"><span>Herramientas de Mano</span><span class="count">15</span></a></li>
                    <li><a href="tienda.php?categoria=pegamentos"><span>Pegamentos y Adhesivos</span><span class="count">20</span></a></li>
                    <li><a href="tienda.php?categoria=seguridad"><span>Seguridad Industrial</span><span class="count">28</span></a></li>
                    <li><a href="tienda.php?categoria=tuberias-pvc"><span>Tuberías y Conexiones PVC</span><span class="count">56</span></a></li>
                </ul>
            </aside>

            <!-- Products Grid -->
            <main>
                <?php if ($search): ?>
                <p style="margin-bottom: 20px; color: var(--gray-text);">Resultados para: <strong>"<?php echo htmlspecialchars($search); ?>"</strong></p>
                <?php endif; ?>

                <div class="products-grid">
                    <!-- Product 1 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/3198678262.jpeg" alt="Tubo PVC desagüe">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">PVC</span>
                            <h3 class="product-title"><a href="producto.php?id=1">Tubo PVC desagüe 4" sal x 3mt – Pavco</a></h3>
                            <div class="product-price">S/ 61.00</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/1414100968.jpeg" alt="Yee RAMAL PVC">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">PVC</span>
                            <h3 class="product-title"><a href="producto.php?id=2">Yee (RAMAL) PVC 4" SAL – Pavco</a></h3>
                            <div class="product-price">S/ 18.20</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/2511905688.jpeg" alt="Codo PVC">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">PVC</span>
                            <h3 class="product-title"><a href="producto.php?id=3">Codo PVC 4" x 90° SAL – Pavco</a></h3>
                            <div class="product-price">S/ 9.59</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/1040955318.jpeg" alt="Reducción excéntrica">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">PVC</span>
                            <h3 class="product-title"><a href="producto.php?id=4">Reducción excéntrica Sal 4" – 2" – Pavco</a></h3>
                            <div class="product-price">S/ 7.19</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 5 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/895027094.jpeg" alt="Tee RAMAL">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">PVC</span>
                            <h3 class="product-title"><a href="producto.php?id=5">Tee (RAMAL) Sal 4" – Pavco</a></h3>
                            <div class="product-price">S/ 16.10</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 6 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/277012637.png" alt="Válvula Check">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">TEMPO</span>
                            <h3 class="product-title"><a href="producto.php?id=6">Válvula Check Anti-Retorno en Pvc 4"</a></h3>
                            <div class="product-price">S/ 190.00</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 7 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/2321831099.png" alt="Pegamento PVC">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">PEGAMENTOS OATEY</span>
                            <h3 class="product-title"><a href="producto.php?id=7">PEGAMENTO PVC REGULAR DORADO 1/4 (32 OZ)</a></h3>
                            <div class="product-price">S/ 39.00</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 8 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/3206022715.png" alt="Pegamento PVC Negro">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">PEGAMENTOS OATEY</span>
                            <h3 class="product-title"><a href="producto.php?id=8">PEGAMENTO PVC MED. NEGRO 1/4 (32 OZ)</a></h3>
                            <div class="product-price">S/ 58.00</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 9 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/2827351248.jpeg" alt="Conector SAP">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">ACCESORIOS SAP</span>
                            <h3 class="product-title"><a href="producto.php?id=9">Conector SAP 1/2 PVC Electrico – TUBOPLAST</a></h3>
                            <div class="product-price">S/ 0.30</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 10 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/3294299666.jpeg" alt="Curva SAP">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">ACCESORIOS SAP</span>
                            <h3 class="product-title"><a href="producto.php?id=10">Curva SAP 1/2 PVC Electrico – TUBOPLAST</a></h3>
                            <div class="product-price">S/ 0.65</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 11 -->
                    <div class="product-card">
                        <div class="product-image">
                            <span class="product-badge">Oferta!</span>
                            <img src="https://ext.same-assets.com/3470234694/3242731663.jpeg" alt="Luz de emergencia">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">ELECTRICIDAD E ILUMINACIÓN</span>
                            <h3 class="product-title"><a href="producto.php?id=11">Luz de emergencia 9101SMD Led</a></h3>
                            <div class="product-price">
                                <span class="old-price">S/ 120.00</span>
                                S/ 95.00
                            </div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>

                    <!-- Product 12 -->
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://ext.same-assets.com/3470234694/1270955306.jpeg" alt="Tubo PVC electrico">
                            <button class="product-quick-add">
                                <svg viewBox="0 0 24 24"><path d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category">ELECTRICIDAD E ILUMINACIÓN</span>
                            <h3 class="product-title"><a href="producto.php?id=12">Tubo PVC electrico SAP Pavco</a></h3>
                            <div class="product-price">S/ 9.00</div>
                            <button class="btn-add-cart">Añadir al carrito</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
