<?php

$page_title = "Login";

include("./querys/queryUsuario.php");  
include("./includes/header.php");       

?>

<!-- SECCIÓN LOGIN -->
<section class="login-section">

    <div class="container">

        <div class="login-box">

            <div class="login-left">
                <img src="img/VALVULAS-HIERRO-DUCTIL-768x512.jpg">
            </div>

            <div class="login-right">

                <h2>Iniciar Sesión</h2>

                <?php if(isset($mensaje) && $mensaje != ""){ ?>
                    <div class="error"><?php echo $mensaje; ?></div>
                <?php } ?>

                <form method="POST">

                    <input type="email" name="correo" placeholder="Correo electrónico" required>

                    <input type="password" name="password" placeholder="Contraseña" required>

                    <button type="submit" name="login">Ingresar</button>

                </form>

            </div>

        </div>

    </div>

</section>

<?php include("./includes/footer.php"); ?>