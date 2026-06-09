<?php
$page_title = 'Inicio';
include 'includes/header.php';
?>

<!-- Hero Section 
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span class="hero-label">AGUA Y DESAGUE</span>
                <h1>ACCESORIOS Y TUBERÍAS</h1>
                <p>Optimice su sistema de gasfitería con nuestras tuberías de agua y desagüe de primera calidad, junto con los accesorios más fiables y duraderos del mercado.</p>
                <div class="hero-buttons">
                    <a href="tienda.php" class="btn btn-primary">Ver Producto</a>
                    <a href="contacto.php" class="btn btn-outline">Contáctanos</a>
                </div>
            </div>
        </div>
    </section>-->
<!-- Hero Carousel -->
<section class="hero-slider">

    <div class="slide active"
        style="background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), url('./img/slide-bronce.jpg');">
        <div class="container">
            <div class="hero-content">
                <span class="hero-label">AGUA Y DESAGÜE</span>
                <h1>ACCESORIOS Y TUBERÍAS</h1>
                <p>Optimice su sistema de gasfitería con productos resistentes y de máxima calidad.</p>

                <div class="hero-buttons">
                    <a href="tienda.php" class="btn btn-primary">Ver Productos</a>
                    <a href="contacto.php" class="btn btn-outline">Contáctanos</a>
                </div>
            </div>
        </div>
    </div>

    <div class="slide"
        style="background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=1600');">
        <div class="container">
            <div class="hero-content">
                <span class="hero-label">FERRETERÍA PROFESIONAL</span>
                <h1>TODO PARA TU CONSTRUCCIÓN</h1>
                <p>Encuentra materiales, herramientas y accesorios para proyectos grandes y pequeños.</p>

                <div class="hero-buttons">
                    <a href="tienda.php" class="btn btn-primary">Comprar Ahora</a>
                    <a href="contacto.php" class="btn btn-outline">Solicitar Cotización</a>
                </div>
            </div>
        </div>
    </div>

    <div class="slide"
        style="background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), url('https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=1600');">
        <div class="container">
            <div class="hero-content">
                <span class="hero-label">CALIDAD GARANTIZADA</span>
                <h1>MARCAS LÍDERES DEL MERCADO</h1>
                <p>Trabajamos con productos certificados para garantizar seguridad y durabilidad.</p>

                <div class="hero-buttons">
                    <a href="tienda.php" class="btn btn-primary">Ver Catálogo</a>
                    <a href="contacto.php" class="btn btn-outline">Hablar con un Asesor</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones -->
    <button class="slider-btn prev">&#10094;</button>
    <button class="slider-btn next">&#10095;</button>

</section>

<!-- Products Section -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Venta y comercialización de productos ferreteros</h2>

        <div class="products-grid">
            <!-- Product 1 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://ext.same-assets.com/3470234694/3198678262.jpeg" alt="Tubo PVC desagüe">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2zm-9.83-3.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.86-7.01L17.42 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25z" />
                        </svg>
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
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2zm-9.83-3.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.86-7.01L17.42 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25z" />
                        </svg>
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
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2zm-9.83-3.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.86-7.01L17.42 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25z" />
                        </svg>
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
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2zm-9.83-3.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.86-7.01L17.42 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">PVC</span>
                    <h3 class="product-title"><a href="producto.php?id=4">Reducción excéntrica Sal 4" – 2" – Pavco</a>
                    </h3>
                    <div class="product-price">S/ 7.19</div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Banners -->
<section class="category-banners">
    <div class="container">
        <div class="banners-grid">
            <div class="banner-card">
                <img src="https://ext.same-assets.com/3470234694/240101896.jpeg" alt="Tubería PVC">
                <div class="banner-overlay">
                    <h3>De todo en Tubería de PVC y CPVC</h3>
                    <p>Contamos con un amplio stock de productos y accesorios.</p>
                    <a href="tienda.php?categoria=pvc" class="btn btn-primary btn-small">Ver productos</a>
                </div>
            </div>
            <div class="banner-card">
                <img src="https://ext.same-assets.com/3470234694/4159270377.jpeg" alt="Válvulas">
                <div class="banner-overlay">
                    <h3>De todo en Válvulas y Conexiones</h3>
                    <p>Contamos con un amplio stock de productos y accesorios.</p>
                    <a href="tienda.php?categoria=galvanizados" class="btn btn-primary btn-small">Ver productos</a>
                </div>
            </div>
            <div class="banner-card full-width">
                <img src="https://ext.same-assets.com/3470234694/4089706693.jpeg" alt="Materiales Ferreteros">
                <div class="banner-overlay">
                    <h3>Amplio Stock de Materiales Ferreteros</h3>
                    <p>Contamos con un amplio stock de productos y accesorios.</p>
                    <a href="tienda.php" class="btn btn-primary btn-small">Ver productos</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brands Section -->
<section class="brands-section">
    <div class="container">
        <div class="brands-grid">
            <img src="https://ext.same-assets.com/3470234694/3947446641.jpeg" alt="Coflex">
            <img src="https://ext.same-assets.com/3470234694/2288158901.jpeg" alt="Metusa">
            <img src="https://ext.same-assets.com/3470234694/2737738650.jpeg" alt="Oatey">
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Productos destacados</h2>

        <div class="products-grid">
            <!-- Product 1 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://ext.same-assets.com/3470234694/277012637.png" alt="Válvula Check">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">TEMPO</span>
                    <h3 class="product-title"><a href="producto.php?id=5">Válvula Check Anti-Retorno en Pvc 4" –
                            Desague</a></h3>
                    <div class="product-price">S/ 190.00</div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://ext.same-assets.com/3470234694/2321831099.png" alt="Pegamento PVC">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">PEGAMENTOS OATEY</span>
                    <h3 class="product-title"><a href="producto.php?id=6">PEGAMENTO PVC REGULAR DORADO 1/4 (32 OZ)</a>
                    </h3>
                    <div class="product-price">S/ 39.00</div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://ext.same-assets.com/3470234694/3206022715.png" alt="Pegamento PVC Negro">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">PEGAMENTOS OATEY</span>
                    <h3 class="product-title"><a href="producto.php?id=7">PEGAMENTO PVC MED. NEGRO 1/4 (32 OZ)</a></h3>
                    <div class="product-price">S/ 58.00</div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card">
                <div class="product-image">
                    <span class="product-badge">Oferta!</span>
                    <img src="https://ext.same-assets.com/3470234694/3242731663.jpeg" alt="Luz de emergencia">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">ELECTRICIDAD E ILUMINACIÓN</span>
                    <h3 class="product-title"><a href="producto.php?id=8">Luz de emergencia 9101SMD Led</a></h3>
                    <div class="product-price">
                        <span class="old-price">S/ 120.00</span>
                        S/ 95.00
                    </div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z" />
                    </svg>
                </div>
                <h4>Envíos a todo Lima y Callao</h4>
                <p>Entregas rápidas y seguras</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z" />
                    </svg>
                </div>
                <h4>Trabajamos con marcas líderes</h4>
                <p>Productos de calidad garantizada</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                    </svg>
                </div>
                <h4>Ventas al por mayor a constructoras</h4>
                <p>Precios especiales por volumen</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="about-content">
            <span class="about-label">Somos líderes</span>
            <h2>Productos de calidad para la construcción, industria y hogar</h2>
            <p>Tenemos amplia experiencia brindando soluciones para el sector de la construcción, distribuidores y
                clientes finales.</p>
            <a href="quienes-somos.php" class="btn btn-primary">Conoce más de PERUVAL</a>
        </div>
    </div>
</section>

<!-- Products On Sale -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Productos en oferta</h2>

        <div class="products-grid">
            <!-- Product 1 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://ext.same-assets.com/3470234694/204585065.jpeg" alt="Tee Bronce">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">GALVANIZADOS</span>
                    <h3 class="product-title"><a href="producto.php?id=9">Tee Bronce c/rosca 3/8 NPT</a></h3>
                    <div class="product-price">S/ 8.00</div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://ext.same-assets.com/3470234694/2050387023.jpeg" alt="Cinta Masking">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">PEGAMENTOS Y ADHESIVOS</span>
                    <h3 class="product-title"><a href="producto.php?id=10">Cinta Masking Tape Azul 2 x 40 Yrd
                            Shurtape</a></h3>
                    <div class="product-price">S/ 18.00</div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://ext.same-assets.com/3470234694/3934225471.jpeg" alt="Registro Premium">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">DESAGÜES</span>
                    <h3 class="product-title"><a href="producto.php?id=11">Registro Premium Bronce Cromado 2"</a></h3>
                    <div class="product-price">S/ 11.88</div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://ext.same-assets.com/3470234694/2246784828.jpeg" alt="Sumidero Premium">
                    <button class="product-quick-add">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M11 9h2V6h3V4h-3V1h-2v3H8v2h3v3zm-4 9c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                        </svg>
                    </button>
                </div>
                <div class="product-info">
                    <span class="product-category">DESAGÜES</span>
                    <h3 class="product-title"><a href="producto.php?id=12">Sumidero Premium Bronce Cromado 2"</a></h3>
                    <div class="product-price">S/ 10.63</div>
                    <button class="btn-add-cart">Añadir al carrito</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section" id="contacto">
    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-info">
                <h2>¿Interesado en compras al por mayor?</h2>
                <p>Si buscas comprar en cantidades mayores y a un menor precio, conviértete en nuestro aliado
                    estratégico, llámanos o escríbenos.</p>

                <div class="contact-details">
                    <div class="contact-item">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                        </svg>
                        <span>977 126 714</span>
                    </div>
                    <div class="contact-item">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                        </svg>
                        <span>+51 977 126 714</span>
                    </div>
                    <div class="contact-item">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                        </svg>
                        <span>alias@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <form action="procesar-contacto.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" id="nombre" name="nombre" placeholder="Nombre" required>
                        </div>
                        <div class="form-group">
                            <label for="apellido">Apellido</label>
                            <input type="text" id="apellido" name="apellido" placeholder="Apellido" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Correo electrónico</label>
                            <input type="email" id="email" name="email" placeholder="Correo electrónico" required>
                        </div>
                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input type="tel" id="telefono" name="telefono" placeholder="Teléfono">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="empresa">Empresa</label>
                        <input type="text" id="empresa" name="empresa" placeholder="Nombre o razón Social">
                    </div>
                    <div class="form-group">
                        <label for="mensaje">Mensaje</label>
                        <textarea id="mensaje" name="mensaje" placeholder="Mensaje" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Enviar solicitud</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>