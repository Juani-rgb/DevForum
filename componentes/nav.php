<nav>

    <a href="<?php echo BASE_URL; ?>/index.php">Inicio</a>

    <a href="<?php echo BASE_URL; ?>/contacto.php">Contacto</a>

    <?php if (isset($_SESSION["id_usuario"])): ?>

        <a href="<?php echo BASE_URL; ?>/perfil.php">
            Mi perfil
        </a>

        <?php if (($_SESSION["rol"] ?? "") === "admin"): ?>

            <a href="<?php echo BASE_URL; ?>/admin/index.php">
                Panel de administración
            </a>

        <?php endif; ?>

        <a href="<?php echo BASE_URL; ?>/logout.php">
            Cerrar sesión
        </a>

        <span>
            Hola, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>
        </span>

    <?php else: ?>

        <a href="<?php echo BASE_URL; ?>/login.php">Iniciar sesión</a>

        <a href="<?php echo BASE_URL; ?>/registro.php">Registrarse</a>


    <?php endif; ?>

</nav>