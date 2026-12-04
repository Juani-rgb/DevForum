<?php

session_start();

require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/componentes/flash.php';
require_once __DIR__ . '/componentes/verificar-sesion.php';

if (!isset($_SESSION["id_usuario"])) {

    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = trim($_POST["titulo"]);
    $contenido = trim($_POST["contenido"]);
    $categoria = $_POST["categoria"];

    if (empty($titulo) || empty($contenido) || empty($categoria)) {

        echo "Todos los campos son obligatorios.";
    } else {

        $id_usuario = $_SESSION["id_usuario"];

        $sql = "INSERT INTO publicaciones 
            (titulo, contenido, fecha_creacion, id_usuario, id_categoria)
            VALUES (?, ?, NOW(), ?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssii",
            $titulo,
            $contenido,
            $id_usuario,
            $categoria
        );

        if (mysqli_stmt_execute($stmt)) {
            guardarFlash("¡Publicación creada correctamente!");
            header("Location: index.php");
            exit;
        } else {
            echo "Error al crear la publicación.";
        }
    }
}


$sqlCategorias = "SELECT id_categoria, nombre
                  FROM categorias
                  ORDER BY nombre ASC";

$resultadoCategorias = mysqli_query($conexion, $sqlCategorias);

if (!$resultadoCategorias) {
    exit("No se pudieron cargar las categorías.");
}

?>

<?php require_once 'componentes/header.php'; ?>


<main>

    <div class="formulario-contenedor">

        <h2>Crear publicación</h2>

        <form action="" method="POST" class="formulario">

            <label>Título:</label>
            <input type="text" name="titulo" required>

            <label>Contenido:</label>
            <textarea name="contenido" required></textarea>

            <label>Categoría:</label>
            <select name="categoria" required>

                <option value="">Seleccionar categoría</option>

                <?php while ($categoria = mysqli_fetch_assoc($resultadoCategorias)): ?>

                    <option value="<?php echo (int)$categoria["id_categoria"]; ?>">
                        <?php echo htmlspecialchars($categoria["nombre"]); ?>
                    </option>

                <?php endwhile; ?>

            </select>

            <button type="submit">Publicar</button>

        </form>

    </div>

</main>

<?php require_once 'componentes/footer.php'; ?>

</body>

</html>