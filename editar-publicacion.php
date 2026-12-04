<?php

require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/componentes/flash.php';
require_once __DIR__ . '/componentes/verificar-sesion.php';

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php");
    exit;
}


$sql = "SELECT id_publicacion, id_usuario, titulo, contenido, id_categoria
        FROM publicaciones
        WHERE id_publicacion = ? AND eliminado = 0";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$publicacion = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (!$publicacion) {
    http_response_code(404);
    exit("La publicación no existe.");
}


if (
    (int)$publicacion["id_usuario"] !== (int)$_SESSION["id_usuario"]
    && $_SESSION["rol"] !== "admin"
) {
    http_response_code(403);
    exit("No tenés permiso para editar esta publicación.");
}

$titulo = $publicacion["titulo"];
$contenido = $publicacion["contenido"];
$idCategoria = (int)$publicacion["id_categoria"];
$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = trim($_POST["titulo"] ?? "");
    $contenido = trim($_POST["contenido"] ?? "");
    $idCategoria = filter_var(
        $_POST["categoria"] ?? "",
        FILTER_VALIDATE_INT
    );

    if (
        empty($titulo) ||
        empty($contenido) ||
        !$idCategoria ||
        $idCategoria <= 0
    ) {

        $error = "Todos los campos son obligatorios.";

    } else {

     
        $sqlCategoria = "SELECT id_categoria
                         FROM categorias
                         WHERE id_categoria = ?";

        $stmtCategoria = mysqli_prepare($conexion, $sqlCategoria);
        mysqli_stmt_bind_param($stmtCategoria, "i", $idCategoria);
        mysqli_stmt_execute($stmtCategoria);

        $resultadoCategoria = mysqli_stmt_get_result($stmtCategoria);
        $categoriaExiste = mysqli_fetch_assoc($resultadoCategoria);

        mysqli_stmt_close($stmtCategoria);

        if (!$categoriaExiste) {

            $error = "La categoría seleccionada no existe.";

        } else {

            $sqlUpdate = "UPDATE publicaciones
                          SET titulo = ?, contenido = ?, id_categoria = ?
                          WHERE id_publicacion = ? AND eliminado = 0";

            $stmtUpdate = mysqli_prepare($conexion, $sqlUpdate);

            mysqli_stmt_bind_param(
                $stmtUpdate,
                "ssii",
                $titulo,
                $contenido,
                $idCategoria,
                $id
            );

            if (mysqli_stmt_execute($stmtUpdate)) {

                guardarFlash("¡Publicación modificada correctamente!");

                header("Location: ver-publicacion.php?id=" . $id);
                exit;

            } else {

                $error = "No se pudo modificar la publicación.";

            }

            mysqli_stmt_close($stmtUpdate);
        }
    }
}

$sqlCategorias = "SELECT id_categoria, nombre FROM categorias ORDER BY nombre";

$resultadoCategorias = mysqli_query($conexion, $sqlCategorias);

?>

<?php require_once 'componentes/header.php'; ?>

<main>

    <div class="formulario-contenedor">

        <h2>Editar publicación</h2>

        <?php if (!empty($error)): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" class="formulario">

            <label>Título:</label>

            <input
                type="text"
                name="titulo"
                value="<?php echo htmlspecialchars($titulo); ?>"
                required
            >

            <label>Contenido:</label>

            <textarea name="contenido" required><?php
                echo htmlspecialchars($contenido);
            ?></textarea>

            <label>Categoría:</label>

            <select name="categoria" required>

                <?php while ($categoria = mysqli_fetch_assoc($resultadoCategorias)): ?>

                    <option
                        value="<?php echo (int)$categoria["id_categoria"]; ?>"
                        <?php if ($idCategoria === (int)$categoria["id_categoria"]) echo "selected"; ?>
                    >
                        <?php echo htmlspecialchars($categoria["nombre"]); ?>
                    </option>

                <?php endwhile; ?>

            </select>

           <button type="submit" class="boton-guardar">
                Guardar cambios
            </button>

        </form>

        <a href="ver-publicacion.php?id=<?php echo (int)$id; ?>"
            class="boton-publicar volver-publicacion">
            ← Volver a la publicación
        </a>

    </div>

</main>

<?php require_once 'componentes/footer.php'; ?>

</body>
</html>