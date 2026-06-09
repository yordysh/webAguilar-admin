<?php
$page_title = 'Cómo Comprar';
include 'includes/header.php';
?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Cómo Comprar</h1>
            <div class="breadcrumb">
                <a href="index.php">Inicio</a>
                <span>/</span>
                <span>Cómo Comprar</span>
            </div>
        </div>
    </div>

    <!-- Steps Section -->
    <section style="padding: 60px 0;">
        <div class="container">
            <p style="text-align: center; color: var(--gray-text); max-width: 700px; margin: 0 auto 50px; font-size: 16px; line-height: 1.8;">
                Comprar en GRAKO es muy fácil. Sigue estos sencillos pasos para realizar tu pedido:
            </p>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px;">
                <!-- Step 1 -->
                <div style="text-align: center; position: relative;">
                    <div style="width: 80px; height: 80px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 28px; font-weight: 700;">1</div>
                    <h4 style="margin-bottom: 15px; font-size: 18px;">Elige tus productos</h4>
                    <p style="color: var(--gray-text); font-size: 14px; line-height: 1.7;">
                        Navega por nuestro catálogo y selecciona los productos que necesitas. Usa el buscador o las categorías para encontrar lo que buscas.
                    </p>
                </div>

                <!-- Step 2 -->
                <div style="text-align: center; position: relative;">
                    <div style="width: 80px; height: 80px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 28px; font-weight: 700;">2</div>
                    <h4 style="margin-bottom: 15px; font-size: 18px;">Añade al carrito</h4>
                    <p style="color: var(--gray-text); font-size: 14px; line-height: 1.7;">
                        Haz clic en "Añadir al carrito" para agregar los productos. Puedes modificar las cantidades en cualquier momento.
                    </p>
                </div>

                <!-- Step 3 -->
                <div style="text-align: center; position: relative;">
                    <div style="width: 80px; height: 80px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 28px; font-weight: 700;">3</div>
                    <h4 style="margin-bottom: 15px; font-size: 18px;">Completa tu pedido</h4>
                    <p style="color: var(--gray-text); font-size: 14px; line-height: 1.7;">
                        Ingresa tus datos de envío y elige tu método de pago preferido. Aceptamos transferencias y pagos en efectivo.
                    </p>
                </div>

                <!-- Step 4 -->
                <div style="text-align: center; position: relative;">
                    <div style="width: 80px; height: 80px; background: var(--primary-orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 28px; font-weight: 700;">4</div>
                    <h4 style="margin-bottom: 15px; font-size: 18px;">Recibe tu pedido</h4>
                    <p style="color: var(--gray-text); font-size: 14px; line-height: 1.7;">
                        Te enviaremos tu pedido a la dirección indicada. Hacemos entregas a todo Lima y Callao en 24-48 horas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Payment Methods -->
    <section style="padding: 60px 0; background: var(--light-gray);">
        <div class="container">
            <h2 class="section-title" style="text-align: center;">Métodos de Pago</h2>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 40px;">
                <div style="background: white; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <svg viewBox="0 0 24 24" style="width: 60px; height: 60px; fill: var(--primary-orange); margin-bottom: 20px;"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                    <h4 style="margin-bottom: 10px;">Transferencia Bancaria</h4>
                    <p style="color: var(--gray-text); font-size: 14px;">BCP, Interbank, BBVA, Scotiabank</p>
                </div>

                <div style="background: white; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <svg viewBox="0 0 24 24" style="width: 60px; height: 60px; fill: var(--primary-orange); margin-bottom: 20px;"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
                    <h4 style="margin-bottom: 10px;">Pago en Efectivo</h4>
                    <p style="color: var(--gray-text); font-size: 14px;">Contraentrega al recibir tu pedido</p>
                </div>

                <div style="background: white; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <svg viewBox="0 0 24 24" style="width: 60px; height: 60px; fill: var(--primary-orange); margin-bottom: 20px;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                    <h4 style="margin-bottom: 10px;">Yape / Plin</h4>
                    <p style="color: var(--gray-text); font-size: 14px;">Transferencias inmediatas</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Delivery Info -->
    <section style="padding: 60px 0;">
        <div class="container">
            <h2 class="section-title" style="text-align: center;">Información de Envío</h2>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; margin-top: 40px; align-items: center;">
                <div>
                    <h3 style="font-size: 22px; margin-bottom: 20px; color: var(--dark-text);">Envíos a Lima y Callao</h3>
                    <ul style="color: var(--gray-text); line-height: 2;">
                        <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: var(--primary-orange); flex-shrink: 0;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                            Envío GRATIS para compras mayores a S/. 500.00
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: var(--primary-orange); flex-shrink: 0;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                            Entrega en 24-48 horas hábiles
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: var(--primary-orange); flex-shrink: 0;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                            Seguimiento de tu pedido
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: var(--primary-orange); flex-shrink: 0;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                            Productos bien embalados y protegidos
                        </li>
                    </ul>

                    <div style="margin-top: 30px; padding: 20px; background: var(--light-gray); border-radius: 10px;">
                        <p style="font-weight: 600; margin-bottom: 5px;">¿Compras por volumen?</p>
                        <p style="color: var(--gray-text); font-size: 14px;">Consulta por precios especiales para constructoras y distribuidores.</p>
                    </div>
                </div>

                <div style="background: var(--light-gray); padding: 40px; border-radius: 15px;">
                    <h4 style="margin-bottom: 20px;">¿Tienes dudas?</h4>
                    <p style="color: var(--gray-text); margin-bottom: 20px;">Nuestro equipo está listo para ayudarte con tu compra.</p>

                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <a href="tel:967958476" style="display: flex; align-items: center; gap: 10px; color: var(--dark-text);">
                            <svg viewBox="0 0 24 24" style="width: 24px; height: 24px; fill: var(--primary-orange);"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                            967 958 476
                        </a>
                        <a href="https://api.whatsapp.com/send?phone=51967958476" target="_blank" style="display: flex; align-items: center; gap: 10px; color: var(--dark-text);">
                            <svg viewBox="0 0 24 24" style="width: 24px; height: 24px; fill: #25D366;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                            WhatsApp
                        </a>
                        <a href="mailto:info@grako.pe" style="display: flex; align-items: center; gap: 10px; color: var(--dark-text);">
                            <svg viewBox="0 0 24 24" style="width: 24px; height: 24px; fill: var(--primary-orange);"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                            info@grako.pe
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        @media (max-width: 768px) {
            section > .container > div[style*="grid-template-columns: repeat(4"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }
            section > .container > div[style*="grid-template-columns: repeat(3"] {
                grid-template-columns: 1fr !important;
            }
            section > .container > div[style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

<?php include 'includes/footer.php'; ?>
