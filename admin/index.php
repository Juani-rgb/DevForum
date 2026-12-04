<?php

require_once __DIR__ . '/../componentes/verificar-admin.php';

require_once __DIR__ . '/../componentes/header.php';

?>

<main>

    <section class="bienvenida">

        <h2>Panel de Administración</h2>

        <p>Bienvenido al panel de administración de DevForum.</p>

        <p>Desde acá vas a poder gestionar usuarios, publicaciones y categorías.</p>

    </section>

    <section class="contenido">

        <h2>Administración</h2>

        <div class="acciones-panel-admin">

            <a href="usuarios.php" class="btn-panel btn-gestionar">
                Gestionar usuarios
            </a>

            <a href="categorias.php" class="btn-panel btn-gestionar">
                Gestionar categorías
            </a>

            <a href="<?php echo BASE_URL; ?>/index.php" class="btn-panel btn-volver">
                ← Volver al foro
            </a>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../componentes/footer.php'; ?>

</body>

</html>