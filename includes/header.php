<?php
include("./querys/conexion.php");
// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($page_title) ? $page_title . ' | AGUILAR' : 'Venta de Productos Ferreteros Mayorista y Minorista | GRAKO'; ?>
    </title>
    <meta name="description"
        content="Somos distribuidores de Productos Ferreteros. Venta al por mayor y menor, amplio stock. Atendemos constructoras a nivel nacional.">
    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
</head>

<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                Repartos a todo Lima Metropolitana para compras mayores a S/. 500.00
            </div>
            <div class="top-bar-right">
                <a href="tel:913489287">
                    <!-- <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg> -->
                    <i class="fa-solid fa-phone"></i>
                    977 126 714
                </a>
                <a href="mailto:yordysh28@gmail.com">
                    <!-- <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg> -->
                    <i class="fa-solid fa-envelope"></i>
                    yordysh28@gmail.com
                </a>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <a href="index.php" class="logo">
                <img src="img/logo/logo_detallado.png" alt="AGUILAR">
            </a>

            <form class="search-bar" action="tienda.php" method="GET">
                <input type="text" name="search" placeholder="Buscar productos...">
                <button type="submit">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                    </svg>
                </button>
            </form>

            <div class="header-actions">

                <?php if (isset($_SESSION['usuario'])) { ?>

                    <a href="logout.php" class="header-action">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <div>
                            <span>Salir</span>
                            <strong><?php echo $_SESSION['usuario']; ?></strong>
                        </div>
                    </a>

                <?php } else { ?>

                    <a href="login-ferreteria.php" class="header-action">
                        <i class="fa-solid fa-user"></i>
                        <div>
                            <span>Ingresa</span>
                            <strong>Mi cuenta</strong>
                        </div>
                    </a>

                <?php } ?>

            </div>
            <a href="carrito.php" class="header-action">
                <i class="fa-solid fa-cart-shopping"></i>
                <div>
                    <span>S/0.00</span>
                    <strong>Carrito <span class="cart-count">0</span></strong>
                </div>
            </a>
        </div>
        </div>
    </header>

    <!-- Main Navigation -->
    <nav class="main-nav">
        <div class="container">
            <div class="categories-dropdown">
                <button class="categories-btn">
                    CATEGORÍAS
                    <svg viewBox="0 0 24 24">
                        <path d="M7 10l5 5 5-5z" />
                    </svg>
                </button>
                <ul class="categories-menu">
                    <li>
                        <a href="tienda.php?categoria=electricidad">
                            Electricidad e Iluminación
                            <svg viewBox="0 0 24 24">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                            </svg>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="tienda.php?categoria=accesorios-sap">Accesorios SAP</a></li>
                            <li><a href="tienda.php?categoria=cables">Cables y Accesorios</a></li>
                            <li><a href="tienda.php?categoria=canalizacion">Canalización</a></li>
                            <li><a href="tienda.php?categoria=iluminacion">Iluminación</a></li>
                            <li><a href="tienda.php?categoria=llaves-termomagneticas">Llaves Termomagnéticas</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="tienda.php?categoria=ferreteria">
                            Ferretería
                            <svg viewBox="0 0 24 24">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="tienda.php?categoria=galvanizados">
                            Galvanizados
                            <svg viewBox="0 0 24 24">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                            </svg>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="tienda.php?categoria=adaptadores-racor">Adaptadores Racor</a></li>
                            <li><a href="tienda.php?categoria=codo-bronce">Codo Bronce</a></li>
                            <li><a href="tienda.php?categoria=niples-bronce">Niples Bronce</a></li>
                            <li><a href="tienda.php?categoria=tapones">Tapones</a></li>
                            <li><a href="tienda.php?categoria=tees">Tees</a></li>
                            <li><a href="tienda.php?categoria=valvula-check">Válvula Check</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="tienda.php?categoria=gasfiteria">
                            Gasfitería
                            <svg viewBox="0 0 24 24">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                            </svg>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="tienda.php?categoria=accesorios-sanitarios">Accesorios Sanitarios</a></li>
                            <li><a href="tienda.php?categoria=desagues">Desagües</a></li>
                            <li><a href="tienda.php?categoria=medidores">Medidores</a></li>
                            <li><a href="tienda.php?categoria=tanques-agua">Tanques de Agua</a></li>
                            <li><a href="tienda.php?categoria=trampas">Trampas</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="tienda.php?categoria=herramientas">
                            Herramientas de Mano
                            <svg viewBox="0 0 24 24">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="tienda.php?categoria=pegamentos">
                            Pegamentos y Adhesivos
                            <svg viewBox="0 0 24 24">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="tienda.php?categoria=seguridad">
                            Seguridad Industrial
                            <svg viewBox="0 0 24 24">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="tienda.php?categoria=tuberias-pvc">
                            Tuberías y Conexiones PVC
                            <svg viewBox="0 0 24 24">
                                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
                            </svg>
                        </a>
                        <ul class="sub-menu">
                            <li><a href="tienda.php?categoria=corrugadas">Corrugadas</a></li>
                            <li><a href="tienda.php?categoria=ppr">PPR</a></li>
                            <li><a href="tienda.php?categoria=pvc">PVC</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <button class="mobile-menu-btn">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="nav-menu">
                <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Inicio</a>
                </li>
                <li><a href="quienes-somos.php"
                        class="<?php echo $current_page == 'quienes-somos.php' ? 'active' : ''; ?>">Aguilar</a></li>
                <li><a href="marcas.php" class="<?php echo $current_page == 'marcas.php' ? 'active' : ''; ?>">Marcas</a>
                </li>
                <li><a href="tienda.php" class="<?php echo $current_page == 'tienda.php' ? 'active' : ''; ?>">Tienda</a>
                </li>
                <li><a href="como-comprar.php"
                        class="<?php echo $current_page == 'como-comprar.php' ? 'active' : ''; ?>">Cómo comprar</a></li>
                <li><a href="contacto.php"
                        class="<?php echo $current_page == 'contacto.php' ? 'active' : ''; ?>">Contáctanos</a></li>
                <?php if (isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] == "1") { ?>

                    <li>

                        <a href="admin/dashboard.php"
                            class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">

                            <i class="fa-solid fa-chart-line"></i>
                            Dashboard

                        </a>

                    </li>

                <?php } ?>
            </ul>

        </div>
    </nav>