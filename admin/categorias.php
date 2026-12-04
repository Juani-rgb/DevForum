<?php

require_once __DIR__ . '/../conn.php';
require_once __DIR__ . '/../componentes/flash.php';
require_once __DIR__ . '/../componentes/verificar-admin.php';


$sql = "SELECT id_categoria, nombre
        FROM categorias
        ORDER BY nombre ASC";

$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    http_response_code(500);
    exit("No se pudieron cargar las categorías.");
}

require_once __DIR__ . '/../componentes/header.php';

?>

<main class="admin-contenido">

    <section class="admin-encabezado">

        <h2>Gestión de categorías</h2>

        <p>Desde acá podés administrar las categorías del foro.</p>

    </section>

    <?php mostrarFlash(); ?>

    <section class="formulario-contenedor">

        <h3>Crear nueva categoría</h3>

        <form action="acciones-categoria.php" method="POST" class="formulario">

            <input type="hidden" name="accion" value="crear">

            <label>Nombre de la categoría:</label>

            <input
                type="text"
                name="nombre"
                maxlength="50"
                placeholder="Ejemplo: hacking ético"
                required>

            <button type="submit">
                Crear categoría
            </button>

        </form>

    </section>

    <section class="contenido">

        <h3>Categorías existentes</h3>

        <div class="tabla-admin-contenedor">

            <table class="tabla-admin">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($categoria = mysqli_fetch_assoc($resultado)): ?>

                        <tr>

                            <td>
                                <?php echo (int)$categoria["id_categoria"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($categoria["nombre"]); ?>
                            </td>

                            <td>

                                <div class="acciones-admin">

                                    <form action="acciones-categoria.php" method="POST">

                                        <input
                                            type="hidden"
                                            name="id_categoria"
                                            value="<?php echo (int)$categoria["id_categoria"]; ?>">

                                        <input
                                            type="text"
                                            name="nombre"
                                            value="<?php echo htmlspecialchars($categoria["nombre"]); ?>"
                                            maxlength="50"
                                            required>

                                        <button
                                            type="submit"
                                            name="accion"
                                            value="editar"
                                            class="btn-admin btn-promover">
                                            Guardar nombre
                                        </button>

                                    </form>

                                    <form action="acciones-categoria.php" method="POST">

                                        <input
                                            type="hidden"
                                            name="id_categoria"
                                            value="<?php echo (int)$categoria["id_categoria"]; ?>">

                                        <button
                                            type="submit"
                                            name="accion"
                                            value="eliminar"
                                            class="btn-admin btn-banear">
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </section>

    <a href="index.php" class="boton-publicar admin-volver">
        Volver al panel
    </a>

</main>

<?php require_once __DIR__ . '/../componentes/footer.php'; ?>

</body>

</html>