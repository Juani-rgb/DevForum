<?php
require_once __DIR__ . '/../conn.php';
require_once __DIR__ . '/../componentes/verificar-admin.php';
require_once __DIR__ . '/../componentes/flash.php';

$sql = "SELECT id_usuario, nombre, email, rol, baneado
        FROM usuarios
        ORDER BY id_usuario ASC";

$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    http_response_code(500);
    exit("No se pudo cargar la lista de usuarios.");
}

require_once __DIR__ . '/../componentes/header.php';

?>

<main class="admin-contenido">

    <section class="admin-encabezado">

        <h2>Gestión de usuarios</h2>

        <p>Desde acá podés administrar las cuentas de DevForum.</p>

    </section>

    <?php mostrarFlash(); ?>

    <div class="tabla-admin-contenedor">

        <table class="tabla-admin">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

                <?php while ($usuario = mysqli_fetch_assoc($resultado)): ?>

                    <tr>

                        <td><?php echo (int)$usuario["id_usuario"]; ?></td>

                        <td><?php echo htmlspecialchars($usuario["nombre"]); ?></td>

                        <td class="email-usuario">
                            <?php echo htmlspecialchars($usuario["email"]); ?>
                        </td>

                        <td>
                            <?php if ($usuario["rol"] === "admin"): ?>
                                <span class="etiqueta-admin">Administrador</span>
                            <?php else: ?>
                                Usuario
                            <?php endif; ?>
                        </td>

                        <td>

                            <?php if ((int)$usuario["baneado"] === 1): ?>

                                <span class="estado-usuario estado-baneado">
                                    Baneado
                                </span>

                            <?php else: ?>

                                <span class="estado-usuario estado-activo">
                                    Activo
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <div class="acciones-admin">

                                <?php if ($usuario["rol"] !== "admin"): ?>

                                    <form action="acciones-usuario.php" method="POST">

                                        <input
                                            type="hidden"
                                            name="id_usuario"
                                            value="<?php echo (int)$usuario["id_usuario"]; ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="accion"
                                            value="promover"
                                            class="btn-admin btn-promover"
                                        >
                                            Hacer administrador
                                        </button>

                                    </form>

                                <?php endif; ?>

                                <?php if (
                                    (int)$usuario["baneado"] === 0 &&
                                    (int)$usuario["id_usuario"] !== (int)$_SESSION["id_usuario"]
                                ): ?>

                                    <form action="acciones-usuario.php" method="POST">

                                        <input
                                            type="hidden"
                                            name="id_usuario"
                                            value="<?php echo (int)$usuario["id_usuario"]; ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="accion"
                                            value="banear"
                                            class="btn-admin btn-banear"
                                        >
                                            Banear
                                        </button>

                                    </form>

                                <?php elseif ((int)$usuario["baneado"] === 1): ?>

                                    <form action="acciones-usuario.php" method="POST">

                                        <input
                                            type="hidden"
                                            name="id_usuario"
                                            value="<?php echo (int)$usuario["id_usuario"]; ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="accion"
                                            value="reactivar"
                                            class="btn-admin btn-reactivar"
                                        >
                                            Reactivar
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

    <a href="index.php" class="boton-publicar admin-volver">
        Volver al panel
    </a>

</main>

<?php require_once __DIR__ . '/../componentes/footer.php'; ?>

</body>
</html>