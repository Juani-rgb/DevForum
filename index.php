<?php


session_start();

require_once 'conn.php';
require_once 'componentes/flash.php';

if (isset($_SESSION["id_usuario"])) {
    require_once __DIR__ . '/componentes/verificar-sesion.php';
}




$categoriaGuardada = $_COOKIE['ultima_categoria'] ?? '';


if (isset($_GET['categoria'])) {

    $categoria = trim($_GET['categoria']);

    setcookie("ultima_categoria", $categoria, time() + (30 * 24 * 60 * 60), "/");
} else {

    $categoria = $categoriaGuardada;
}

$buscar = trim($_GET['buscar'] ?? '');
$sqlCategorias = "SELECT id_categoria, nombre
                  FROM categorias
                  ORDER BY nombre ASC";

$resultadoCategorias = mysqli_query($conexion, $sqlCategorias);

if (!$resultadoCategorias) {
    exit("No se pudieron cargar las categorías.");
}

$sql = "SELECT 
            publicaciones.id_publicacion,
            publicaciones.id_usuario,
            publicaciones.titulo,
            publicaciones.contenido,
            publicaciones.fecha_creacion,
            usuarios.nombre AS autor,
            categorias.nombre AS categoria
        FROM publicaciones
        INNER JOIN usuarios 
            ON publicaciones.id_usuario = usuarios.id_usuario
        INNER JOIN categorias 
            ON publicaciones.id_categoria = categorias.id_categoria
        WHERE 
            publicaciones.eliminado = 0
            AND (publicaciones.titulo LIKE ? OR publicaciones.contenido LIKE ? OR ? = '')
            AND (categorias.nombre = ? OR ? = '')
        ORDER BY publicaciones.fecha_creacion DESC";

$buscarSQL = "%" . $buscar . "%";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $buscarSQL,
    $buscarSQL,
    $buscar,
    $categoria,
    $categoria
);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

?>



<?php require_once 'componentes/header.php'; ?>



<?php if (isset($_GET['publicacion']) && $_GET['publicacion'] == 'creada'): ?>
    <p class="mensaje-exito">
        ¡Publicación creada correctamente! Ya está disponible en DevForum.
    </p>
<?php endif; ?>





<main>
    <?php mostrarFlash(); ?>


    <section class="bienvenida">
        <h2>Bienvenido a DevForum</h2>
        <p>Un espacio para compartir ideas, aprender y hablar sobre tecnología.</p>
    </section>


    <section class="herramientas">

        <form action="index.php" method="GET">

            <input
                type="text"
                name="buscar"
                placeholder="Buscar publicaciones...">

            <select name="categoria">

                <option value="" <?php if ($categoria == "") echo "selected"; ?>>
                    Todas las categorías
                </option>

                <?php while ($categoriaItem = mysqli_fetch_assoc($resultadoCategorias)): ?>

                    <option
                        value="<?php echo htmlspecialchars($categoriaItem["nombre"], ENT_QUOTES, "UTF-8"); ?>"
                        <?php if ($categoria == $categoriaItem["nombre"]) echo "selected"; ?>>
                        <?php echo htmlspecialchars($categoriaItem["nombre"]); ?>
                    </option>

                <?php endwhile; ?>

            </select>

            <button type="submit">Buscar</button>

        </form>

    </section>





    <section class="contenido">

        <div class="encabezado-publicaciones">

            <h2>Publicaciones recientes</h2>

            <?php if (isset($_SESSION["id_usuario"])): ?>

                <a href="publicar.php" class="boton-publicar">
                    + Crear publicación
                </a>

            <?php else: ?>

                <p class="mensaje-login">
                    Para publicar tenés que <a href="login.php">iniciar sesión</a>.
                </p>

            <?php endif; ?>

        </div>

        <?php while ($publicacion = mysqli_fetch_assoc($resultado)): ?>

            <article class="publicacion">

                <span class="categoria">
                    <?php echo htmlspecialchars($publicacion["categoria"]); ?>
                </span>

                <h3>
                    <?php echo htmlspecialchars($publicacion["titulo"]); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($publicacion["contenido"]); ?>
                </p>

                <div class="informacion-publicacion">
                    <small>Por <?php echo htmlspecialchars($publicacion["autor"]); ?></small>
                    <small><?php echo htmlspecialchars($publicacion["fecha_creacion"]); ?></small>
                </div>

                <div class="acciones-publicacion">

                    <a href="ver-publicacion.php?id=<?php echo (int)$publicacion['id_publicacion']; ?>"
                        class="ver-publicacion">
                        Ver publicación
                    </a>

                    <?php if (
                        isset($_SESSION["id_usuario"]) &&
                        (
                            (int)$_SESSION["id_usuario"] === (int)$publicacion["id_usuario"]
                            || ($_SESSION["rol"] ?? "") === "admin"
                        )
                    ): ?>

                        <a href="editar-publicacion.php?id=<?php echo (int)$publicacion['id_publicacion']; ?>"
                            class="ver-publicacion">
                            Editar
                        </a>

                        <form action="eliminar-publicacion.php" method="POST" class="form-eliminar-publicacion">

                            <input type="hidden"
                                name="id_publicacion"
                                value="<?php echo (int)$publicacion['id_publicacion']; ?>">

                            <button type="submit" class="boton-eliminar-publicacion">
                                Eliminar
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            </article>

        <?php endwhile; ?>

    </section>
</main>


<?php require_once 'componentes/footer.php'; ?>

</body>

</html>