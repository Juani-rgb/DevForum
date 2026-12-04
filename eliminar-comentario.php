<?php

require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/componentes/flash.php';
require_once __DIR__ . '/componentes/verificar-sesion.php';


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: " . BASE_URL . "/index.php");
    exit;

}

$idComentario = filter_input(
    INPUT_POST,
    "id_comentario",
    FILTER_VALIDATE_INT
);

if (!$idComentario || $idComentario <= 0) {

    guardarFlash("El comentario seleccionado no es válido.");

    header("Location: " . BASE_URL . "/index.php");
    exit;

}


$sql = "SELECT id_usuario, id_publicacion
        FROM comentarios
        WHERE id_comentario = ? AND eliminado = 0";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $idComentario);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$comentario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);


if (!$comentario) {

    guardarFlash("El comentario no existe o ya fue eliminado.");

    header("Location: " . BASE_URL . "/index.php");
    exit;

}


$esAdmin = ($_SESSION["rol"] === "admin");

$esAutor = (
    (int)$comentario["id_usuario"] === (int)$_SESSION["id_usuario"]
);

if (!$esAdmin && !$esAutor) {

    http_response_code(403);

    exit("No tenés permiso para eliminar este comentario.");

}


$idPublicacion = (int)$comentario["id_publicacion"];

if ($esAdmin) {

    $sqlEliminar = "UPDATE comentarios
                    SET eliminado = 1
                    WHERE id_comentario = ? AND eliminado = 0";

    $stmtEliminar = mysqli_prepare($conexion, $sqlEliminar);

    mysqli_stmt_bind_param($stmtEliminar, "i", $idComentario);

} else {

    $sqlEliminar = "UPDATE comentarios
                    SET eliminado = 1
                    WHERE id_comentario = ?
                    AND id_usuario = ?
                    AND eliminado = 0";

    $stmtEliminar = mysqli_prepare($conexion, $sqlEliminar);

    mysqli_stmt_bind_param(
        $stmtEliminar,
        "ii",
        $idComentario,
        $_SESSION["id_usuario"]
    );

}

if (mysqli_stmt_execute($stmtEliminar)) {

    if (mysqli_stmt_affected_rows($stmtEliminar) > 0) {

        guardarFlash("El comentario fue eliminado correctamente.");

    } else {

        guardarFlash("No se pudo eliminar el comentario.");

    }

} else {

    guardarFlash("Ocurrió un error al eliminar el comentario.");

}

mysqli_stmt_close($stmtEliminar);


header("Location: " . BASE_URL . "/ver-publicacion.php?id=" . $idPublicacion);
exit;

?>